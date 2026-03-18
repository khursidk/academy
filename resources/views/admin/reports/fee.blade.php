@extends('admin.layouts.app')
@section('title', 'Fee Report')
@section('page-title', 'Fee Collection Report')

@section('content')

<style>
    .report-card {
        border: 0;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.06);
    }

    .summary-card {
        border-radius: 18px;
        padding: 22px;
        min-height: 125px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.08);
        transition: all 0.25s ease;
    }

    .summary-card:hover {
        transform: translateY(-4px);
    }

    .summary-card .icon-wrap {
        position: absolute;
        top: 18px;
        right: 18px;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: rgba(255,255,255,0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .summary-title {
        font-size: 13px;
        font-weight: 500;
        opacity: 0.9;
        margin-bottom: 8px;
    }

    .summary-value {
        font-size: 30px;
        font-weight: 700;
        line-height: 1.1;
    }

    .summary-note {
        font-size: 12px;
        margin-top: 8px;
        opacity: 0.85;
    }

    .filter-card,
    .progress-card,
    .table-card {
        border: 0;
        border-radius: 18px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
    }

    .filter-title,
    .section-title {
        font-size: 15px;
        font-weight: 700;
        color: #344054;
        margin-bottom: 16px;
    }

    .filter-card .form-label {
        font-size: 12px;
        font-weight: 600;
        color: #475467;
        margin-bottom: 6px;
    }

    .filter-card .form-select,
    .filter-card .form-control {
        border-radius: 12px;
        border: 1px solid #d0d5dd;
        padding: 10px 12px;
    }

    .filter-actions {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
    }

    .progress-wrapper {
        background: #f2f4f7;
        border-radius: 999px;
        overflow: hidden;
        height: 22px;
    }

    .progress-bar {
        font-size: 12px;
        font-weight: 600;
    }

    .custom-table thead th {
        background: #f8fafc;
        color: #344054;
        font-size: 13px;
        font-weight: 700;
        padding: 14px 12px;
        border-bottom: 1px solid #eaecf0;
        white-space: nowrap;
    }

    .custom-table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
        font-size: 14px;
        color: #344054;
    }

    .custom-table tbody tr:hover {
        background: #f9fafb;
    }

    .amount-text {
        font-weight: 700;
        color: #101828;
    }

    .receipt-badge {
        background: #eef2ff;
        color: #4338ca;
        font-weight: 600;
        padding: 7px 10px;
        border-radius: 999px;
    }

    .status-pill {
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .badge-paid {
        background: #ecfdf3;
        color: #027a48;
    }

    .badge-due {
        background: #fffaeb;
        color: #b54708;
    }

    .badge-overdue {
        background: #fef3f2;
        color: #b42318;
    }

    .export-btn {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }

    .empty-report {
        padding: 30px;
        text-align: center;
        color: #667085;
    }

    @media (max-width: 576px) {
        .summary-value {
            font-size: 22px;
        }

        .summary-card {
            min-height: 110px;
            padding: 16px;
        }

        .filter-actions {
            justify-content: flex-start;
        }
    }
</style>

<!-- Analytics Summary Row 1 -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="summary-card text-white" style="background:linear-gradient(135deg,#10b981,#059669);">
            <div class="icon-wrap"><i class="bi bi-cash-stack"></i></div>
            <div class="summary-title">Total Fees Collected</div>
            <div class="summary-value">₹{{ number_format($totalCollected) }}</div>
            <div class="summary-note">Total payments received</div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="summary-card text-white" style="background:linear-gradient(135deg,#2dd4bf,#14b8a6);">
            <div class="icon-wrap"><i class="bi bi-wallet2"></i></div>
            <div class="summary-title">Total Cash Collected</div>
            <div class="summary-value">₹{{ number_format($totalCash) }}</div>
            <div class="summary-note">Hard cash payments</div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="summary-card text-white" style="background:linear-gradient(135deg,#38bdf8,#0ea5e9);">
            <div class="icon-wrap"><i class="bi bi-globe"></i></div>
            <div class="summary-title">Total Online Collected</div>
            <div class="summary-value">₹{{ number_format($totalOnline) }}</div>
            <div class="summary-note">UPI & Bank transfers</div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="summary-card text-white" style="background:linear-gradient(135deg,#f59e0b,#d97706);">
            <div class="icon-wrap"><i class="bi bi-clock-history"></i></div>
            <div class="summary-title">Pending Balance</div>
            <div class="summary-value">₹{{ number_format($totalPending) }}</div>
            <div class="summary-note">Regular outstanding dues</div>
        </div>
    </div>
</div>

<!-- Analytics Summary Row 2 -->
<div class="row g-3 mb-4">
    <div class="col-12 col-md-6">
        <div class="summary-card text-white" style="background:linear-gradient(135deg,#6366f1,#8b5cf6);">
            <div class="icon-wrap"><i class="bi bi-graph-up-arrow"></i></div>
            <div class="summary-title">Estimated Total Revenue</div>
            <div class="summary-value">₹{{ number_format($totalRevenue) }}</div>
            <div class="summary-note">Combined month-wise expected</div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="summary-card text-white" style="background:linear-gradient(135deg,#ef4444,#dc2626);">
            <div class="icon-wrap"><i class="bi bi-exclamation-triangle"></i></div>
            <div class="summary-title">Critical Overdue</div>
            <div class="summary-value">₹{{ number_format($globalOverdueAmount) }}</div>
            <div class="summary-note">
                <i class="bi bi-clock-history me-1"></i>{{ $globalOverdueCount }} Students > 10 Days
            </div>
        </div>
    </div>
</div>

@php
    $collectionPercent = $totalRevenue > 0 ? ($totalCollected / $totalRevenue) * 100 : 0;
@endphp

<!-- Progress -->
<div class="card progress-card mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <div class="section-title mb-1">Collection Efficiency</div>
                <small class="text-muted">Target ₹{{ number_format($totalRevenue) }}</small>
            </div>
            <span class="fw-bold fs-5 text-success">{{ number_format($collectionPercent, 1) }}%</span>
        </div>

        <div class="progress-wrapper">
            <div class="progress d-flex" style="height: 22px; background: transparent;">
                <div class="progress-bar bg-success progress-bar-striped progress-bar-animated"
                    role="progressbar"
                    style="width: {{ $collectionPercent }}%"
                    aria-valuenow="{{ $collectionPercent }}"
                    aria-valuemin="0"
                    aria-valuemax="100">
                    Paid
                </div>
                <div class="progress-bar bg-warning text-dark"
                    role="progressbar"
                    style="width: {{ max(0, 100 - $collectionPercent) }}%"
                    aria-valuenow="{{ max(0, 100 - $collectionPercent) }}"
                    aria-valuemin="0"
                    aria-valuemax="100">
                    Pending
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card filter-card mb-4">
    <div class="card-body p-4">
        <div class="filter-title"><i class="bi bi-funnel me-2"></i>Filter Fee Report</div>

        <form method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-3">
                <label class="form-label">Class</label>
                <select name="class_id" class="form-select">
                    <option value="">All Classes</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->name }} {{ $c->board ? ' ('.$c->board->name.')' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="Paid" {{ request('status')=='Paid' ? 'selected':'' }}>Paid</option>
                    <option value="Due" {{ request('status')=='Due' ? 'selected':'' }}>Due</option>
                    <option value="Overdue" {{ request('status')=='Overdue' ? 'selected':'' }}>Overdue</option>
                </select>
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label">From</label>
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
            </div>

            <div class="col-6 col-md-2">
                <label class="form-label">To</label>
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
            </div>

            <div class="col-6 col-md-3">
                <div class="filter-actions">
                    <button class="btn btn-accent">
                        <i class="bi bi-search me-1"></i>Filter
                    </button>

                    <a href="{{ route('admin.reports.fee') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                    </a>

                    <a href="{{ route('admin.reports.export-csv', array_merge(['type'=>'fee'], request()->query())) }}"
                        class="btn btn-outline-success export-btn" title="Export CSV">
                        <i class="bi bi-file-earmark-spreadsheet"></i>
                    </a>

                    <a href="{{ route('admin.reports.export-pdf', array_merge(['type'=>'fee'], request()->query())) }}"
                        class="btn btn-outline-danger export-btn" title="Export PDF">
                        <i class="bi bi-file-earmark-pdf"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card table-card">
    <div class="card-header bg-white border-0 pt-4 px-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h6 class="mb-0 fw-bold">Fee Collection Entries</h6>
                <small class="text-muted">Detailed list of all fee transactions</small>
            </div>
            <span class="badge bg-light text-dark border">{{ $fees->count() }} Records</span>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table custom-table table-hover w-100 mb-0">
                <thead>
                    <tr>
                        <th>Sl No</th>
                        <th>Receipt No</th>
                        <th>Student</th>
                        <th>Mode</th>
                        <th class="text-success">Cash Amount</th>
                        <th class="text-primary">Online Amount</th>
                        <th>Payment Date</th>
                        <th>Due Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fees as $i => $fee)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <span class="receipt-badge">{{ $fee->receipt_no }}</span>
                            </td>
                            <td>{{ $fee->student->name ?? '-' }}</td>
                            <td>
                                <small class="text-muted fw-bold">{{ $fee->payment_mode ?? '-' }}</small>
                            </td>
                            <td class="amount-text text-success">
                                {!! $fee->payment_mode === 'Cash' ? '₹' . number_format($fee->amount) : '<span class="text-muted">-</span>' !!}
                            </td>
                            <td class="amount-text text-primary">
                                {!! in_array($fee->payment_mode, ['UPI', 'Bank']) ? '₹' . number_format($fee->amount) : '<span class="text-muted">-</span>' !!}
                            </td>
                            <td>{{ $fee->payment_date ? \Carbon\Carbon::parse($fee->payment_date)->format('d M Y') : '-' }}</td>
                            <td>{{ $fee->due_date ? \Carbon\Carbon::parse($fee->due_date)->format('d M Y') : '-' }}</td>
                            <td>
                                <span class="status-pill {{ $fee->status === 'Paid' ? 'badge-paid' : ($fee->status === 'Due' ? 'badge-due' : 'badge-overdue') }}">
                                    {{ $fee->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="empty-report">
                                <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                No fee records found for the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection