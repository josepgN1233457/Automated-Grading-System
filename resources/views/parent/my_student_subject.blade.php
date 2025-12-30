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

    .page-title span {
        font-size: 16px;
        font-weight: 600;
        color: #4e73df;
        margin-left: 8px;
    }

    .subject-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: 0.3s ease;
    }

    .subject-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }

    .subject-card .card-header {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        color: #fff;
        font-weight: 600;
        font-size: 18px;
        padding: 18px 24px;
        border-radius: 16px 16px 0 0;
    }

    .subject-table th {
        background: #f8f9fc;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        color: #6c757d;
    }

    .subject-table td,
    .subject-table th {
        padding: 14px 16px;
        vertical-align: middle;
    }

    .subject-table tbody tr:hover {
        background-color: #f1f4ff;
    }

    .btn-timetable {
        background: linear-gradient(135deg, #36b9cc, #1cc88a);
        border: none;
        color: #fff;
        border-radius: 20px;
        padding: 6px 14px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-timetable:hover {
        opacity: 0.9;
        color: #fff;
    }

    @media (max-width: 768px) {
        .subject-table td,
        .subject-table th {
            font-size: 13px;
            padding: 10px;
        }
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-title">
                My Student Subject
                <span>{{ $getUser->name }} {{ $getUser->last_name }}</span>
            </h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @include('_message')

            <div class="card subject-card">
                <div class="card-header">
                    <i class="fas fa-book mr-2"></i> Subject List
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table subject-table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Subject Name</th>
                                    <th>Subject Type</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($getRecord as $value)
                                <tr>
                                    <td>{{ $value->subject_name }}</td>
                                    <td>{{ $value->subject_type }}</td>
                                    <td>
                                        <a href="{{ url('parent/my_student/subject/class_timetable/'.$value->class_id.'/'.$value->subject_id.'/'.$getUser->id) }}"
                                           class="btn btn-timetable">
                                            <i class="fas fa-calendar-alt mr-1"></i> My Class Timetable
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted p-4">No subjects found</td>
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
