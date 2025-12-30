@extends('layouts.app')

@section('style')
<style>
    body { background: #f4f6f9; }

    .page-title {
        font-size: 26px;
        font-weight: 700;
        color: #2c3e50;
    }

    .page-title span {
        font-size: 15px;
        font-weight: 600;
        color: #1f6fd6;
        margin-left: 6px;
    }

    .submitted-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }

    .submitted-card .card-header {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        color: #fff;
        font-weight: 600;
        font-size: 18px;
        padding: 18px 24px;
        border-radius: 16px 16px 0 0;
    }

    .submitted-table th {
        background: #f8f9fc;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        color: #6c757d;
        text-align: center;
    }

    .submitted-table td {
        padding: 12px 14px;
        text-align: center;
        vertical-align: middle;
    }

    .submitted-table td:nth-child(7),
    .submitted-table td:nth-child(10) {
        text-align: left;
    }

    .date-badge {
        background: #eef3ff;
        color: #1f6fd6;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-download {
        background: linear-gradient(135deg, #36b9cc, #1cc88a);
        border: none;
        color: #fff;
        border-radius: 20px;
        padding: 5px 14px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-download:hover {
        opacity: 0.9;
        color: #fff;
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-title">
                My Student Submitted Homework
                <span>({{ $getStudent->name }} {{ $getStudent->last_name }})</span>
            </h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <!-- Search -->
            <div class="card submitted-card">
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
                                <a href="{{ url('parent/my_student/submitted_homework/'.$getStudent->id) }}" class="btn btn-secondary">Clear</a>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            <!-- List -->
            <div class="card submitted-card">
                <div class="card-header">
                    <i class="fas fa-book mr-2"></i> Submitted Homework List
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table submitted-table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Class</th>
                                    <th>Subject</th>
                                    <th>Homework Date</th>
                                    <th>Submission Date</th>
                                    <th>Homework Doc</th>
                                    <th>Homework Desc</th>
                                    <th>Created</th>
                                    <th>Student Doc</th>
                                    <th>Student Desc</th>
                                    <th>Submitted</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($getRecord as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $value->class_name }}</td>
                                    <td>{{ $value->subject_name }}</td>
                                    <td><span class="date-badge">{{ date('d-m-Y', strtotime($value->getHomework->homework_date)) }}</span></td>
                                    <td><span class="date-badge">{{ date('d-m-Y', strtotime($value->getHomework->submission_date)) }}</span></td>
                                    <td>
                                        @if(!empty($value->getHomework->getDocument()))
                                            <a href="{{ $value->getHomework->getDocument() }}" class="btn btn-download" download>Download</a>
                                        @endif
                                    </td>
                                    <td>{!! $value->getHomework->description !!}</td>
                                    <td>{{ date('d-m-Y', strtotime($value->getHomework->created_at)) }}</td>
                                    <td>
                                        @if(!empty($value->getDocument()))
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
