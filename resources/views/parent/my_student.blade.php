@extends('layouts.app')

@section('style')
<style>
    body {
        background: #f4f6f9;
    }

    .student-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: 0.3s ease;
    }

    .student-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 14px 35px rgba(0,0,0,0.12);
    }

    .student-card .card-header {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        color: #fff;
        font-weight: 600;
        font-size: 18px;
        padding: 18px 24px;
        border-radius: 16px 16px 0 0;
    }

    .student-table th {
        background: #f8f9fc;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        color: #6c757d;
        white-space: nowrap;
    }

    .student-table td,
    .student-table th {
        padding: 12px 14px;
        vertical-align: middle;
        text-align: center;
    }

    .student-avatar {
        height: 50px;
        width: 50px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #4e73df;
    }

    .action-btn {
        margin: 2px;
        border-radius: 20px;
        padding: 4px 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-subject { background: linear-gradient(135deg, #36b9cc, #1cc88a); color: #fff; }
    .btn-exam { background: linear-gradient(135deg, #4e73df, #6f42c1); color: #fff; }
    .btn-result { background: linear-gradient(135deg, #1cc88a, #17a673); color: #fff; }
    .btn-calendar { background: linear-gradient(135deg, #f6c23e, #f4b619); color: #fff; }
    .btn-attendance { background: linear-gradient(135deg, #20c997, #17a2b8); color: #fff; }
    .btn-homework { background: linear-gradient(135deg, #fd7e14, #f76707); color: #fff; }
    .btn-submitted { background: linear-gradient(135deg, #e83e8c, #d63384); color: #fff; }
    .btn-fees { background: linear-gradient(135deg, #28a745, #20c997); color: #fff; }
    .btn-chat { background: linear-gradient(135deg, #6f42c1, #4e73df); color: #fff; }
    .btn-teacher { background: linear-gradient(135deg, #fd7e14, #f4b619); color: #fff; }

    .action-btn:hover {
        opacity: 0.9;
        color: #fff;
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-title">My Student</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @include('_message')

            <div class="card student-card">
                <div class="card-header">
                    <i class="fas fa-user-graduate mr-2"></i> Student List
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table student-table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Profile</th>
                                    <th>Student</th>
                                    <th>Parent</th>
                                    <th>Email</th>
                                    <th>Admission</th>
                                    <th>Class</th>
                                    <th>Gender</th>
                                    <th>DOB</th>
                                    <th>Mobile</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($getRecord as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if($value->getProfile())
                                            <img src="{{ $value->getProfile() }}" class="student-avatar">
                                        @endif
                                    </td>
                                    <td>{{ $value->name }} {{ $value->last_name }}</td>
                                    <td>{{ $value->parent_name }} {{ $value->parent_last_name }}</td>
                                    <td>{{ $value->email }}</td>
                                    <td>{{ $value->admission_number }}</td>
                                    <td>{{ $value->class_name }}</td>
                                    <td>{{ $value->gender }}</td>
                                    <td>{{ $value->date_of_birth ? date('d-m-Y', strtotime($value->date_of_birth)) : '-' }}</td>
                                    <td>{{ $value->mobile_number }}</td>
                                    <td style="min-width:280px;">
                                        <a href="{{url('parent/my_student/subject/' . $value->id)}}" class="btn action-btn btn-subject">Subject</a>
                                        <a href="{{url('parent/my_student/exam_timetable/' . $value->id)}}" class="btn action-btn btn-exam">Exam</a>
                                        <a href="{{url('parent/my_student/my_exam_result/' . $value->id)}}" class="btn action-btn btn-result">Result</a>
                                        <a href="{{url('parent/my_student/my_calendar/' . $value->id)}}" class="btn action-btn btn-calendar">Calendar</a>
                                        <a href="{{url('parent/my_student/attendance/' . $value->id)}}" class="btn action-btn btn-attendance">Attendance</a>
                                        <a href="{{url('parent/my_student/homework/' . $value->id)}}" class="btn action-btn btn-homework">Homework</a>
                                        <a href="{{url('parent/my_student/submitted_homework/' . $value->id)}}" class="btn action-btn btn-submitted">Submitted</a>
                                        <a href="{{url('parent/my_student/fees_collection/' . $value->id)}}" class="btn action-btn btn-fees">Fees</a>
                                        <a href="{{url('parent/my_student/my_teacher/' . $value->id)}}" class="btn action-btn btn-teacher">Teacher</a>
                                        <a href="{{ url('chat?receiver_id=' . base64_encode($value->id)) }}"class="btn action-btn btn-chat">Send Message</a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </section>
</div>
@endsection
