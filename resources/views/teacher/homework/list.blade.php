@extends('layouts.app')

@section('content')
<style>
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

    .mobile-card {
        background: #eef7ff;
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

    @media (max-width: 767.98px) {
        .card-body { padding: 10px !important; }
        .table th, .table td { white-space: nowrap; font-size: 14px; }
    }
</style>

<div class="content-wrapper">
    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1 class="mb-2">📘 Homework</h1>
            <a href="{{ url('teacher/homework/homework/add') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Homework
            </a>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            {{-- SEARCH --}}
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-search mr-2"></i> Search Homework
                    </h3>
                </div>

                <form method="get">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-2">
                                <label>Class</label>
                                <input type="text" class="form-control" name="class_name"
                                       value="{{ Request::get('class_name') }}">
                            </div>

                            <div class="col-md-3 mb-2">
                                <label>Subject</label>
                                <input type="text" class="form-control" name="subject_name"
                                       value="{{ Request::get('subject_name') }}">
                            </div>

                            <div class="col-md-3 mb-2">
                                <label>From Homework Date</label>
                                <input type="date" class="form-control" name="from_homework_date"
                                       value="{{ Request::get('from_homework_date') }}">
                            </div>

                            <div class="col-md-3 mb-2">
                                <label>To Homework Date</label>
                                <input type="date" class="form-control" name="to_homework_date"
                                       value="{{ Request::get('to_homework_date') }}">
                            </div>

                            <div class="col-md-3 mb-2">
                                <label>From Submission Date</label>
                                <input type="date" class="form-control" name="from_submission_date"
                                       value="{{ Request::get('from_submission_date') }}">
                            </div>

                            <div class="col-md-3 mb-2">
                                <label>To Submission Date</label>
                                <input type="date" class="form-control" name="to_submission_date"
                                       value="{{ Request::get('to_submission_date') }}">
                            </div>

                            <div class="col-12 mt-2">
                                <button class="btn btn-primary">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <a href="{{ url('teacher/homework/homework') }}" class="btn btn-secondary">
                                    <i class="fas fa-undo"></i> Clear
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            @include('_message')

            {{-- DESKTOP TABLE --}}
            <div class="card shadow-sm d-none d-md-block">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">
                        <i class="fas fa-list"></i> Homework List
                    </h3>
                </div>

                <div class="card-body p-0 tableFixHead">
                    <table class="table table-bordered table-striped mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Class</th>
                                <th>Subject</th>
                                <th>Homework Date</th>
                                <th>Submission Date</th>
                                <th>Document</th>
                                <th>Description</th>
                                <th>Rubric</th>
                                <th>Created Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($getRecord as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $value->class_name }}</td>
                                    <td>{{ $value->subject_name }}</td>
                                    <td>{{ date('d-m-Y', strtotime($value->homework_date)) }}</td>
                                    <td>{{ date('d-m-Y', strtotime($value->submission_date)) }}</td>
                                    <td>
                                        @if($value->getDocument())
                                            <a href="{{ $value->getDocument() }}" class="btn btn-sm btn-primary" download>
                                                <i class="fas fa-download"></i>
                                            </a>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="desc-box">{!! $value->description !!}</div>
                                    </td>
                                    <td>
                                        {{ $value->rubric->name ?? '—' }}
                                    </td>
                                    <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                    <td>
                                        <a href="{{ url('teacher/homework/homework/edit/'.$value->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <a href="{{ url('teacher/homework/homework/delete/'.$value->id) }}" class="btn btn-sm btn-danger">Delete</a>
                                        <a href="{{ url('teacher/homework/homework/submitted/'.$value->id) }}" class="btn btn-sm btn-success">Submitted</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">No records found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- MOBILE VIEW --}}
            <div class="d-block d-md-none mt-3">
                @forelse($getRecord as $value)
                    <div class="mobile-card">
                        <div class="label">Class</div>
                        <div class="value">{{ $value->class_name }}</div>

                        <div class="label">Subject</div>
                        <div class="value">{{ $value->subject_name }}</div>

                        <div class="label">Homework Date</div>
                        <div class="value">{{ date('d-m-Y', strtotime($value->homework_date)) }}</div>

                        <div class="label">Submission Date</div>
                        <div class="value">{{ date('d-m-Y', strtotime($value->submission_date)) }}</div>

                        <div class="label">Description</div>
                        <div class="desc-box">
                            {!! \Illuminate\Support\Str::limit(strip_tags($value->description), 200) !!}
                        </div>

                        <div class="mobile-actions">
                            <a href="{{ url('teacher/homework/homework/edit/'.$value->id) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                            <a href="{{ url('teacher/homework/homework/delete/'.$value->id) }}" class="btn btn-outline-danger btn-sm">Delete</a>
                            <a href="{{ url('teacher/homework/homework/submitted/'.$value->id) }}" class="btn btn-outline-success btn-sm">Submitted</a>
                        </div>
                    </div>
                @empty
                    <div class="mobile-card text-center text-muted">No records found</div>
                @endforelse
            </div>

        </div>
    </section>
</div>
@endsection
