<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentParent;
use App\Models\StudentFee;
use App\Models\Classes;
use App\Models\Board;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['classInfo', 'board'])
            ->latest()->get();
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        $classes = Classes::where('is_active', 1)->with('board')->get();
        $boards = Board::where('is_active', 1)->get();
        $nextId = Student::generateStudentId();
        return view('admin.students.create', compact('classes', 'boards', 'nextId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|unique:students,email',
            'mobile' => 'required|string|max:15',
            'password' => 'required|min:6',
            'dob' => 'nullable|date',
            'school_name' => 'nullable|string|max:255',
            'class_id' => 'required|exists:classes,id',
            'board_id' => 'required|exists:boards,id',
            'joining_date' => 'required|date',
            'photo' => 'nullable|image|max:2048',
            'progress_report' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'monthly_fees' => 'required|numeric|min:0',
            'student_type' => 'required|in:New,Old',
        ]);

        $data = $request->only('name', 'email', 'mobile', 'dob', 'school_name', 'class_id', 'board_id', 'joining_date', 'monthly_fees', 'student_type', 'is_active');
        $data['password'] = Hash::make($request->password);
        $data['student_id'] = Student::generateStudentId();
        $data['slug'] = Str::slug($request->name . '-' . uniqid());

        // Auto roll_no per class
        $maxRoll = Student::where('class_id', $request->class_id)->max('roll_no');
        $data['roll_no'] = ($maxRoll ?? 0) + 1;

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->handleFileUpload($request->file('photo'), 'students/photos');
        }
    
        if ($request->hasFile('progress_report')) {
            $data['progress_report'] = $this->handleFileUpload($request->file('progress_report'), 'students/progress_reports');
        }

        $student = Student::create($data);

        // Parent info
        if ($request->filled('father_name') || $request->filled('mother_name')) {
            StudentParent::create([
                'student_id' => $student->id,
                'father_name' => $request->father_name,
                'father_mobile' => $request->father_mobile,
                'mother_name' => $request->mother_name,
                'mother_mobile' => $request->mother_mobile,
                'address' => $request->address,
                'slug' => Str::slug('sp-' . uniqid()),
            ]);
        }

        return redirect()->route('admin.students.index')
            ->with('success', "Student created. ID: {$data['student_id']} | Roll No: {$data['roll_no']}");
    }

    public function show(Student $student)
    {
        $student->load(['classInfo', 'board', 'parent', 'fees', 'attendances.attendance', 'examMarks.exam', 'materials.material']);
        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $classes = Classes::where('is_active', 1)->with('board')->get();
        $boards = Board::where('is_active', 1)->get();
        $student->load('parent');
        return view('admin.students.edit', compact('student', 'classes', 'boards'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email|unique:students,email,' . $student->id,
            'mobile' => 'required|string|max:15',
            'class_id' => 'required|exists:classes,id',
            'board_id' => 'required|exists:boards,id',
            'joining_date' => 'required|date',
            'photo' => 'nullable|image|max:2048',
            'progress_report' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'monthly_fees' => 'required|numeric|min:0',
            'student_type' => 'required|in:New,Old',
        ]);

        $data = $request->only('name', 'email', 'mobile', 'dob', 'school_name', 'class_id', 'board_id', 'joining_date', 'monthly_fees', 'student_type', 'is_active');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        if ($request->hasFile('photo')) {
            if ($student->photo) {
                $this->deleteFilePair($student->photo);
            }
            $data['photo'] = $this->handleFileUpload($request->file('photo'), 'students/photos');
        }

        if ($request->hasFile('progress_report')) {
            if ($student->progress_report) {
                $this->deleteFilePair($student->progress_report);
            }
            $data['progress_report'] = $this->handleFileUpload($request->file('progress_report'), 'students/progress_reports');
        }
        $student->update($data);

        // Update parent
        $parentData = [
            'father_name' => $request->father_name,
            'father_mobile' => $request->father_mobile,
            'mother_name' => $request->mother_name,
            'mother_mobile' => $request->mother_mobile,
            'address' => $request->address,
        ];
        if ($student->parent) {
            $student->parent->update($parentData);
        }
        else {
            StudentParent::create(array_merge($parentData, [
                'student_id' => $student->id,
                'slug' => Str::slug('sp-' . uniqid()),
            ]));
        }

        return redirect()->route('admin.students.index')->with('success', 'Student updated.');
    }

    public function destroy(Student $student)
    {
        // Delete files
        if ($student->photo) {
            $this->deleteFilePair($student->photo);
        }
        if ($student->progress_report) {
            $this->deleteFilePair($student->progress_report);
        }

        $student->delete();
        return redirect()->route('admin.students.index')->with('success', 'Student removed.');
    }

    public function feeHistory(Student $student)
    {
        $fees = StudentFee::where('student_id', $student->id)->latest()->get();
        return view('admin.students.fee-history', compact('student', 'fees'));
    }

    /**
     * Helper to upload to BOTH storage/app/public and public/storage
     * to bypass symlink issues in production/shared hosting.
     */
    private function handleFileUpload($file, $folder)
    {
        // 1. Upload to storage/app/public (standard)
        $path = $file->store($folder, 'public');

        // 2. Upload/Copy to public/storage manually
        try {
            $publicPath = public_path('storage/' . $folder);
            if (!File::exists($publicPath)) {
                File::makeDirectory($publicPath, 0755, true);
            }
            
            // Extract filename from the path returned by store()
            $filename = basename($path);
            File::copy(storage_path('app/public/' . $path), $publicPath . '/' . $filename);
        } catch (\Exception $e) {
            // Silent fail for public copy if it errors, but main storage is done
            \Log::error("Failed to copy file to public/storage: " . $e->getMessage());
        }

        return $path;
    }

    /**
     * Helper to delete from BOTH locations
     */
    private function deleteFilePair($relativePath)
    {
        // Delete from storage/app/public
        Storage::disk('public')->delete($relativePath);

        // Delete from public/storage
        try {
            $publicFilePath = public_path('storage/' . $relativePath);
            if (File::exists($publicFilePath)) {
                File::delete($publicFilePath);
            }
        } catch (\Exception $e) {
            \Log::error("Failed to delete file from public/storage: " . $e->getMessage());
        }
    }
}
