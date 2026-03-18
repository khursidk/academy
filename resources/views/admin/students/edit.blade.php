@extends('admin.layouts.app')
@section('title', 'Edit Student')
@section('page-title', 'Edit Student')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-pencil me-2"></i>Edit Student – <strong>{{ $student->student_id }}</strong></span>
        <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.students.update', $student->id) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-medium">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $student->name) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Mobile <span class="text-danger">*</span></label>
                    <input type="text" name="mobile" class="form-control" value="{{ old('mobile', $student->mobile) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $student->email) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Date of Birth</label>
                    <input type="date" name="dob" class="form-control" value="{{ old('dob', $student->dob) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Board <span class="text-danger">*</span></label>
                    <select name="board_id" class="form-select" required>
                        @foreach($boards as $b)
                        <option value="{{ $b->id }}" {{ $student->board_id == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Class <span class="text-danger">*</span></label>
                    <select name="class_id" id="class_id" class="form-select" required>
                        @foreach($classes as $c)
                        <option value="{{ $c->id }}" data-board="{{ $c->board_id }}" data-fee="{{ $c->monthly_fee }}" {{ $student->class_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Monthly Fees <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="monthly_fees" id="monthly_fees" class="form-control" value="{{ old('monthly_fees', $student->monthly_fees) }}" required readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Joining Date <span class="text-danger">*</span></label>
                    <input type="date" name="joining_date" class="form-control" value="{{ old('joining_date', $student->joining_date) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Student Type<span class="text-danger">*</span></label>
                    <select name="student_type" class="form-select @error('student_type') is-invalid @enderror" required>
                        <option value="New" {{ old('student_type', $student->student_type) == 'New' ? 'selected' : '' }}>New Student</option>
                        <option value="Old" {{ old('student_type', $student->student_type) == 'Old' ? 'selected' : '' }}>Old Student</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Status</label>
                    <select name="is_active" class="form-select">
                        <option value="1" {{ $student->is_active ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ !$student->is_active ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">New Password <small class="text-muted">(leave blank to keep)</small></label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="col-md-8">
                    <label class="form-label fw-medium">School Name</label>
                    <input type="text" name="school_name" class="form-control" value="{{ old('school_name', $student->school_name) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">New Photo</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                    @if($student->photo)
                        <div class="mt-2"><a href="{{ asset('storage/' . $student->photo) }}" target="_blank" class="small">View Current Photo</a></div>
                    @endif
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Progress Report <small class="text-muted">(Upload new to replace)</small></label>
                    <input type="file" name="progress_report" class="form-control" accept=".pdf,image/*">
                    @if($student->progress_report)
                        <div class="mt-2"><a href="{{ asset('storage/' . $student->progress_report) }}" target="_blank" class="small">View Current Report</a></div>
                    @endif
                </div>
                <div class="col-12"><hr class="my-1"><h6 class="text-muted fw-semibold">Parent Details</h6></div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Father's Name</label>
                    <input type="text" name="father_name" class="form-control" value="{{ old('father_name', $student->parent->father_name ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Guardian's Mobile</label>
                    <input type="text" name="father_mobile" class="form-control" value="{{ old('father_mobile', $student->parent->father_mobile ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-medium">Mother's Name</label>
                    <input type="text" name="mother_name" class="form-control" value="{{ old('mother_name', $student->parent->mother_name ?? '') }}">
                </div>
               
                    <input type="text" name="mother_mobile" class="form-control" value="{{ old('mother_mobile', $student->parent->mother_mobile ?? '') }}" hidden>
               
                <div class="col-md-8">
                    <label class="form-label fw-medium">Address</label>
                    <textarea name="address" class="form-control" rows="2">{{ old('address', $student->parent->address ?? '') }}</textarea>
                </div>
                <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-accent px-4"><i class="bi bi-check-lg me-2"></i>Update Student</button>
                    <a href="{{ route('admin.students.index') }}" class="btn btn-light ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const boardSelect = document.querySelector('select[name="board_id"]');
    const classSelect = document.getElementById('class_id');
    const classOptions = Array.from(classSelect.querySelectorAll('option'));
    const monthlyFeesInput = document.getElementById('monthly_fees');

    function filterClasses() {
        const selectedBoardId = boardSelect.value;

        classOptions.forEach(option => {
            if (!selectedBoardId || option.dataset.board === selectedBoardId) {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
                if (classSelect.value === option.value) {
                    classSelect.value = '';
                }
            }
        });
        
    }

    function updateFees() {
        const selectedOption = classSelect.options[classSelect.selectedIndex];
        if (selectedOption && selectedOption.dataset.fee) {
            monthlyFeesInput.value = selectedOption.dataset.fee;
        } else {
            monthlyFeesInput.value = 0;
        }
    }

    boardSelect.addEventListener('change', filterClasses);
    
    // Only update fees on manual class change to avoid overriding current DB value on load
    classSelect.addEventListener('change', updateFees);

    // Initial run to filter but NOT update fee
    filterClasses();
});
</script>
@endsection
