{{-- resources/views/admin/homework/homework_report.blade.php --}}
@extends('layouts.app')

@section('content')
<style>
    /* Shared */
    .desc-box {
        max-width: 100%;
        max-height: 80px;
        overflow-y: auto;
        white-space: normal;
        word-break: break-word;
        padding: 6px;
        border-radius: 6px;
        background: #f8f9fa;
    }

    .tableFixHead {
        overflow-y: auto;
        max-height: 500px;
    }
    .tableFixHead thead th {
        position: sticky;
        top: 0;
        background: #fff;
        z-index: 2;
    }

    /* Mobile card – iPhone style with slight blue tint (option C) */
    .mobile-card {
        background: #eef7ff; /* slight blue tint */
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 12px;
        box-shadow: 0 6px 18px rgba(12,56,100,0.06);
        border-left: 4px solid #bfe3ff;
    }
    .mobile-card .label {
        font-weight: 600;
        font-size: 0.85rem;
        color: #1b4965;
        margin-top: 6px;
    }
    .mobile-card .value {
        font-size: 0.98rem;
        margin-bottom: 6px;
    }

    .mobile-actions .btn {
        font-size: 0.82rem;
        padding: .35rem .6rem;
        margin-right: 6px;
        margin-top: 8px;
    }

    /* Small tweaks for table on smaller screens */
    @media (max-width: 767.98px) {
        .card-body { padding: 10px !important; }
        .table th, .table td { white-space: nowrap; font-size: 14px; }
    }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1 class="mb-2">📘 Homework Report</h1>
            <a href="{{ url('admin/homework/homework/add') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Homework
            </a>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- SEARCH CARD (responsive columns) -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title"><i class="fas fa-search mr-2"></i>Search Homework Report</h3>
                        </div>

                        <form method="get" action="">
                            <div class="card-body">
                                <div class="row">
                                    <!-- Responsive classes: phone = full width, sm = 6, md+ = 3 or 2 -->
                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">Student First Name</label>
                                        <input type="text" class="form-control" name="first_name"
                                               value="{{ Request::get('first_name') }}" placeholder="First Name">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">Student Last Name</label>
                                        <input type="text" class="form-control" name="last_name"
                                               value="{{ Request::get('last_name') }}" placeholder="Last Name">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">Class</label>
                                        <input type="text" class="form-control" name="class_name"
                                               value="{{ Request::get('class_name') }}" placeholder="Class">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">Subject</label>
                                        <input type="text" class="form-control" name="subject_name"
                                               value="{{ Request::get('subject_name') }}" placeholder="Subject">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">From Homework Date</label>
                                        <input type="date" class="form-control" name="from_homework_date"
                                               value="{{ Request::get('from_homework_date') }}">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">To Homework Date</label>
                                        <input type="date" class="form-control" name="to_homework_date"
                                               value="{{ Request::get('to_homework_date') }}">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">From Submission Date</label>
                                        <input type="date" class="form-control" name="from_submission_date"
                                               value="{{ Request::get('from_submission_date') }}">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">To Submission Date</label>
                                        <input type="date" class="form-control" name="to_submission_date"
                                               value="{{ Request::get('to_submission_date') }}">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">From Created Date</label>
                                        <input type="date" class="form-control" name="from_created_date"
                                               value="{{ Request::get('from_created_date') }}">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">To Created Date</label>
                                        <input type="date" class="form-control" name="to_created_date"
                                               value="{{ Request::get('to_created_date') }}">
                                    </div>

                                    <div class="col-12 mt-2">
                                        <button class="btn btn-primary" type="submit">
                                            <i class="fas fa-search"></i> Search
                                        </button>
                                        <a href="{{ url('admin/homework/homework_report') }}" class="btn btn-secondary">
                                            <i class="fas fa-undo"></i> Clear
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

            <!-- TABLE: visible on md and up -->
            <div class="row">
                <div class="col-12 d-none d-md-block">
                    <div class="card shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h3 class="card-title"><i class="fas fa-list"></i> Homework Report List</h3>
                        </div>
                        <div class="card-body p-0 tableFixHead">
                            <table class="table table-striped table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Student Name</th>
                                        <th>Class</th>
                                        <th>Subject</th>
                                        <th>Homework Date</th>
                                        <th>Submission Date</th>
                                        <th>Document</th>
                                        <th>Description</th>
                                        <th>Created Date</th>
                                        <th>Submitted Document</th>
                                        <th>Submitted Description</th>
                                        <th>Submitted Created Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($getRecord as $value)
                                        <tr>
                                            <td>{{ $value->id }}</td>
                                            <td>{{ $value->first_name }} {{ $value->last_name }}</td>
                                            <td>{{ $value->class_name }}</td>
                                            <td>{{ $value->subject_name }}</td>
                                            <td>{{ date('d-m-Y', strtotime($value->getHomework->homework_date)) }}</td>
                                            <td>{{ date('d-m-Y', strtotime($value->getHomework->submission_date)) }}</td>
                                            <td>
                                                @if($value->getHomework->getDocument())
                                                    <a href="{{ $value->getHomework->getDocument() }}" class="btn btn-sm btn-primary" download>
                                                        <i class="fas fa-download"></i> Download
                                                    </a>
                                                @endif
                                            </td>
                                            <td><div class="desc-box">{!! $value->getHomework->description !!}</div></td>
                                            <td>{{ date('d-m-Y', strtotime($value->getHomework->created_at)) }}</td>
                                            <td>
                                                @if($value->getDocument())
                                                    <a href="{{ $value->getDocument() }}" class="btn btn-sm btn-success" download>
                                                        <i class="fas fa-download"></i> File
                                                    </a>
                                                @endif
                                            </td>
                                            <td><div class="desc-box">{!! $value->description !!}</div></td>
                                            <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center text-muted"><i>No records found</i></td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- MOBILE CARDS: visible on small screens -->
                <div class="col-12 d-block d-md-none">
                    <div class="mb-3">
                        @forelse($getRecord as $value)
                            <div class="mobile-card">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="label">#</div>
                                        <div class="value">{{ $value->id }}</div>
                                    </div>
                                    <div class="text-right">
                                        <div class="label">Created</div>
                                        <div class="value">{{ date('d-m-Y', strtotime($value->created_at)) }}</div>
                                    </div>
                                </div>

                                <div class="label">Student</div>
                                <div class="value">{{ $value->first_name }} {{ $value->last_name }}</div>

                                <div class="label">Class</div>
                                <div class="value">{{ $value->class_name }}</div>

                                <div class="label">Subject</div>
                                <div class="value">{{ $value->subject_name }}</div>

                                <div class="label">Homework Date</div>
                                <div class="value">{{ date('d-m-Y', strtotime($value->getHomework->homework_date)) }}</div>

                                <div class="label">Submission Date</div>
                                <div class="value">{{ date('d-m-Y', strtotime($value->getHomework->submission_date)) }}</div>

                                <div class="label">Description</div>
                                <div class="value">
                                    <div class="desc-box">{!! \Illuminate\Support\Str::limit(strip_tags($value->getHomework->description), 300) !!}</div>
                                </div>

                                <div class="label">Submitted Description</div>
                                <div class="value">
                                    <div class="desc-box">{!! \Illuminate\Support\Str::limit(strip_tags($value->description), 300) !!}</div>
                                </div>

                                <div class="label">Documents</div>
                                <div class="value">
                                    @if($value->getHomework->getDocument())
                                        <a href="{{ $value->getHomework->getDocument() }}" class="btn btn-sm btn-primary" download>
                                            <i class="fas fa-download"></i> Homework File
                                        </a>
                                    @endif

                                    @if($value->getDocument())
                                        <a href="{{ $value->getDocument() }}" class="btn btn-sm btn-success" download>
                                            <i class="fas fa-download"></i> Submitted File
                                        </a>
                                    @endif
                                </div>

                                <div class="mobile-actions mt-2">
                                    <!-- ACTIONS (mobile) -->
                                    <a href="{{ url('admin/homework/homework/edit/' . $value->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="{{ url('admin/homework/homework/delete/' . $value->id) }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                    <a href="{{ url('admin/homework/homework/submitted/' . $value->id) }}" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-check"></i> Submitted
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="mobile-card text-center text-muted">
                                <div class="value">No records found</div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
