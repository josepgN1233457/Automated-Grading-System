@extends('layouts.app')
@section('content')

<style>
    /* ===== TABLE ===== */
    .table thead th {
        background: #f8fafc;
        font-weight: 600;
        color: #1f2937;
        border-bottom: 2px solid #e5e7eb;
    }

    .table tbody tr:hover {
        background: #f1f5f9;
    }

    /* ===== BADGE ===== */
    .badge-subject {
        padding: 6px 10px;
        border-radius: 12px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .badge-core { background: #dbeafe; color: #1d4ed8; }
    .badge-elective { background: #dcfce7; color: #166534; }

    /* ===== CARD HEADER ===== */
    .card-header {
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: #fff;
    }

    .card-header h3 {
        margin: 0;
        font-size: 1.1rem;
        font-weight: 600;
    }

    /* ===== ACTION BUTTON ===== */
    .btn-timetable {
        font-size: 0.85rem;
        padding: 6px 12px;
        border-radius: 8px;
    }

    /* ===== MOBILE VIEW ===== */
    @media(max-width:768px){
        table { display: none; }

        .mobile-card {
            background: #ffffff;
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.06);
            border-left: 4px solid #3b82f6;
        }

        .mobile-card .title {
            font-weight: 700;
            color: #1f2937;
            font-size: 1rem;
        }

        .mobile-card .label {
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 6px;
        }

        .mobile-card .value {
            font-size: 0.9rem;
            font-weight: 500;
            color: #111827;
        }
    }
</style>

<div class="content-wrapper">

    <!-- PAGE HEADER -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="mb-2">📚 My Class</h1>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section class="content">
        <div class="container-fluid">

            @include('_message')

            <div class="card">
                <div class="card-header">
                    <h3>My Class & Subject</h3>
                </div>

                <div class="card-body">

                    <!-- DESKTOP TABLE -->
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Class Name</th>
                                <th>Subject</th>
                                <th>Type</th>
                                <th>Created</th>
                                <th width="180">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($getRecord as $value)
                            <tr>
                                <td>{{ $value->class_name }}</td>
                                <td>{{ $value->subject_name }}</td>
                                <td>
                                    <span class="badge-subject
                                        {{ $value->subject_type == 'Core' ? 'badge-core' : 'badge-elective' }}">
                                        {{ $value->subject_type }}
                                    </span>
                                </td>
                                <td>{{ date('d M Y, h:i A', strtotime($value->created_at)) }}</td>
                                <td>
                                    <a href="{{ url('teacher/my_class_subject/class_timetable/'.$value->class_id.'/'.$value->subject_id) }}"
                                       class="btn btn-primary btn-timetable">
                                        <i class="fas fa-calendar-alt"></i> Timetable
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- MOBILE CARD VIEW -->
                    @foreach($getRecord as $value)
                    <div class="mobile-card d-md-none">
                        <div class="title">{{ $value->class_name }}</div>

                        <div class="label">Subject</div>
                        <div class="value">{{ $value->subject_name }}</div>

                        <div class="label">Type</div>
                        <div class="value">{{ $value->subject_type }}</div>

                        <div class="label">Created</div>
                        <div class="value">{{ date('d M Y, h:i A', strtotime($value->created_at)) }}</div>

                        <a href="{{ url('teacher/my_class_subject/class_timetable/'.$value->class_id.'/'.$value->subject_id) }}"
                           class="btn btn-primary btn-block mt-3">
                            <i class="fas fa-calendar-alt"></i> View Timetable
                        </a>
                    </div>
                    @endforeach

                </div>
            </div>

        </div>
    </section>

</div>
@endsection
