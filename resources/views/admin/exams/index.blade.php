{{-- resources/views/admin/exams/index.blade.php --}}
@extends('admin.layouts.app')
@section('title', 'Exams')
@section('page-title', 'Exams')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-journal-text me-2"></i>Exams</span>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.exams.export-csv') }}" class="btn btn-sm btn-outline-success">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i>CSV
            </a>
            <a href="{{ route('admin.exams.export-pdf') }}" class="btn btn-sm btn-outline-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i>PDF
            </a>
            <a href="{{ route('admin.exams.create') }}" class="btn btn-accent btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Add Exam
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table data-table table-hover w-100">
                <thead class="table-light">
                    <tr>
                        <th>Sl No</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th>Full Marks</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($exams as $i => $exam)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td>{{ ($exam->classInfo->name ?? '-') . ($exam->classInfo->board->name ? ' (' . $exam->classInfo->board->name . ')' : '') }}</td>
                        <td>{{ $exam->subject->name ?? '-' }}</td>
                       <td>{{ $exam->exam_date?->format('d M Y') }}</td>
                        <td>{{ $exam->full_marks }}</td>
                        <td>
                            <span
                                class="badge {{ $exam->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                {{ $exam->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.exams.marks', $exam->id) }}"
                                    class="btn btn-sm btn-outline-success" title="Enter Marks">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="{{ route('admin.exams.view-marks', $exam->id) }}"
                                    class="btn btn-sm btn-outline-info" title="View Marks">
                                    <i class="bi bi-table"></i>
                                </a>
                                <a href="{{ route('admin.exams.edit', $exam->id) }}"
                                    class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <!-- <form method="POST" action="{{ route('admin.exams.destroy', $exam->id) }}"
                                    class="d-inline" onsubmit="return confirm('Delete this exam?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form> -->
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection