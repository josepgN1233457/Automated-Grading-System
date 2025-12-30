@extends('layouts.app')

@section('style')
<style>
    body {
        background: #f4f6f9;
    }

    .page-title {
        font-size: 26px;
        font-weight: 700;
        color: #2c3e50;
    }

    .homework-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: 0.3s ease;
        margin-bottom: 25px;
    }

    .homework-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }

    .homework-card .card-header {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        color: #fff;
        font-weight: 600;
        font-size: 18px;
        padding: 18px 24px;
        border-radius: 16px 16px 0 0;
    }

    .homework-table th {
        background: #f8f9fc;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        color: #6c757d;
        white-space: nowrap;
    }

    .homework-table td,
    .homework-table th {
        padding: 12px 14px;
        vertical-align: middle;
    }

    .homework-table tbody tr:hover {
        background-color: #f1f4ff;
    }

    .btn-download {
        background: linear-gradient(135deg, #f6c23e, #f4b619);
        border: none;
        color: #fff;
        border-radius: 20px;
        padding: 6px 14px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-download:hover {
        opacity: 0.9;
        color: #fff;
    }

    @media (max-width: 768px) {
        .homework-table td,
        .homework-table th {
            font-size: 12px;
            padding: 8px;
        }
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-title">My Submitted Homework</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- Search -->
            <div class="card homework-card">
                <div class="card-header">
                    <i class="fas fa-search mr-2"></i> Search Submitted Homework
                </div>

                <form method="get">
                    <div class="card-body">
                        <div class="row">

                            <div class="form-group col-md-2">
                                <label>Class</label>
                                <input type="text" class="form-control" name="class_name" value="{{ Request::get('class_name') }}">
                            </div>

                            <div class="form-group col-md-2">
                                <label>Subject</label>
                                <input type="text" class="form-control" name="subject_name" value="{{ Request::get('subject_name') }}">
                            </div>

                            <div class="form-group col-md-2">
                                <label>From Homework</label>
                                <input type="date" class="form-control" name="from_homework_date" value="{{ Request::get('from_homework_date') }}">
                            </div>

                            <div class="form-group col-md-2">
                                <label>To Homework</label>
                                <input type="date" class="form-control" name="to_homework_date" value="{{ Request::get('to_homework_date') }}">
                            </div>

                            <div class="form-group col-md-2">
                                <label>From Submission</label>
                                <input type="date" class="form-control" name="from_submission_date" value="{{ Request::get('from_submission_date') }}">
                            </div>

                            <div class="form-group col-md-2">
                                <label>To Submission</label>
                                <input type="date" class="form-control" name="to_submission_date" value="{{ Request::get('to_submission_date') }}">
                            </div>

                            <div class="form-group col-md-2">
                                <label>From Created</label>
                                <input type="date" class="form-control" name="from_created_date" value="{{ Request::get('from_created_date') }}">
                            </div>

                            <div class="form-group col-md-2">
                                <label>To Created</label>
                                <input type="date" class="form-control" name="to_created_date" value="{{ Request::get('to_created_date') }}">
                            </div>

                            <div class="form-group col-md-2">
                                <label>From Submitted</label>
                                <input type="date" class="form-control" name="from_submitted_created_date" value="{{ Request::get('from_submitted_created_date') }}">
                            </div>

                            <div class="form-group col-md-2">
                                <label>To Submitted</label>
                                <input type="date" class="form-control" name="to_submitted_created_date" value="{{ Request::get('to_submitted_created_date') }}">
                            </div>

                            <div class="form-group col-md-2 d-flex align-items-end">
                                <button class="btn btn-primary mr-2" type="submit">Search</button>
                                <a href="{{ url('student/my_submitted_homework') }}" class="btn btn-secondary">Clear</a>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            @include('_message')

            <!-- Submitted Homework List -->
            <div class="card homework-card">
                <div class="card-header">
                    <i class="fas fa-list mr-2"></i> Homework Submitted List
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table homework-table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Class</th>
                                    <th>Subject</th>
                                    <th>Homework</th>
                                    <th>Due</th>
                                    <th>File</th>
                                    <th>Description</th>
                                    <th>Created</th>
                                    <th>Submitted File</th>
                                    <th>Submitted Desc</th>
                                    <th>Submitted Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($getRecord as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $value->class_name }}</td>
                                    <td>{{ $value->subject_name }}</td>
                                    <td>{{ date('d-m-Y', strtotime($value->getHomework->homework_date)) }}</td>
                                    <td>{{ date('d-m-Y', strtotime($value->getHomework->submission_date)) }}</td>
                                    <td>
                                        @if($value->getHomework->getDocument())
                                            <a href="{{ $value->getHomework->getDocument() }}" class="btn btn-download" download>Download</a>
                                        @endif
                                    </td>
                                    <td>{!! $value->getHomework->description !!}</td>
                                    <td>{{ date('d-m-Y', strtotime($value->getHomework->created_at)) }}</td>
                                    <td>
                                        @if($value->getDocument())
                                            <a href="{{ $value->getDocument() }}" class="btn btn-download" download>Download</a>
                                        @endif
                                    </td>
                                    <td>{!! $value->description !!}</td>
                                    <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted p-4">No records found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
