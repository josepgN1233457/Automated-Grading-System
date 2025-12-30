@extends('layouts.app')
@section('content')

<style>
/* ===== TABLE ===== */
.table thead th {
    background: #f8fafc;
    font-weight: 600;
    font-size: 0.85rem;
    color: #1f2937;
    white-space: nowrap;
}

.table tbody tr:hover {
    background: #f1f5f9;
}

.table td {
    vertical-align: middle;
    font-size: 0.85rem;
}

/* ===== AVATAR ===== */
.avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e5e7eb;
}

/* ===== CARD HEADER ===== */
.card-header {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    color: #fff;
}

.card-header h3 {
    margin: 0;
    font-size: 1.05rem;
    font-weight: 600;
}

/* ===== ACTION BUTTON ===== */
.btn-message {
    font-size: 0.75rem;
    padding: 6px 10px;
    border-radius: 8px;
}

/* ===== MOBILE VIEW ===== */
@media(max-width:768px){
    table { display: none; }

    .student-card {
        background: #fff;
        border-radius: 14px;
        padding: 14px;
        margin-bottom: 14px;
        box-shadow: 0 8px 22px rgba(0,0,0,0.06);
        border-left: 4px solid #3b82f6;
    }

    .student-card .name {
        font-weight: 700;
        color: #1f2937;
        font-size: 1rem;
        margin-bottom: 4px;
    }

    .student-card .info {
        font-size: 0.8rem;
        color: #475569;
        margin-bottom: 3px;
    }

    .student-card .label {
        font-size: 0.7rem;
        color: #64748b;
        margin-top: 6px;
    }
}
</style>

<div class="content-wrapper">

    <!-- PAGE HEADER -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="mb-2">👨‍🎓 My Student List</h1>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section class="content">
        <div class="container-fluid">

            @include('_message')

            <div class="card">
                <div class="card-header">
                    <h3>Student List</h3>
                </div>

                <div class="card-body p-0">

                    <!-- DESKTOP TABLE -->
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Student</th>
                                    <th>Email</th>
                                    <th>Admission No</th>
                                    <th>Roll</th>
                                    <th>Class</th>
                                    <th>Gender</th>
                                    <th>DOB</th>
                                    <th>Mobile</th>
                                    <th>Admission</th>
                                    <th>Created</th>
                                    <th width="110">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($getRecord as $value)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td class="text-left">
                                        <div class="d-flex align-items-center">
                                            @if($value->getProfile())
                                                <img src="{{ $value->getProfile() }}" class="avatar mr-2">
                                            @else
                                                <img src="{{ asset('images/default-avatar.png') }}" class="avatar mr-2">
                                            @endif
                                            <div>
                                                <strong>{{ $value->name }} {{ $value->last_name }}</strong><br>
                                                <small class="text-muted">{{ $value->class_name }}</small>
                                            </div>
                                        </div>
                                    </td>

                                    <td>{{ $value->email }}</td>
                                    <td>{{ $value->admission_number }}</td>
                                    <td>{{ $value->roll_number }}</td>
                                    <td>{{ $value->class_name }}</td>
                                    <td>{{ $value->gender }}</td>

                                    <td>
                                        @if($value->date_of_birth)
                                            {{ date('d M Y', strtotime($value->date_of_birth)) }}
                                        @endif
                                    </td>

                                    <td>{{ $value->mobile_number }}</td>

                                    <td>
                                        @if($value->admission_date)
                                            {{ date('d M Y', strtotime($value->admission_date)) }}
                                        @endif
                                    </td>

                                    <td>{{ date('d M Y, h:i A', strtotime($value->created_at)) }}</td>

                                    <td>
                                        <a href="{{ url('chat?receiver_id=' . base64_encode($value->id)) }}"
                                           class="btn btn-danger btn-message">
                                            <i class="fas fa-comment-dots"></i> Message
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- MOBILE CARD VIEW -->
                    @foreach($getRecord as $value)
                    <div class="student-card d-md-none">
                        <div class="name">{{ $value->name }} {{ $value->last_name }}</div>
                        <div class="info">Class: {{ $value->class_name }}</div>
                        <div class="info">Email: {{ $value->email }}</div>
                        <div class="info">Mobile: {{ $value->mobile_number }}</div>

                        <a href="{{ url('chat?receiver_id=' . base64_encode($value->id)) }}"
                           class="btn btn-danger btn-block mt-3">
                            <i class="fas fa-comment-dots"></i> Send Message
                        </a>
                    </div>
                    @endforeach

                    <div class="p-3 float-right">
                        {{ $getRecord->links() }}
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>
@endsection
