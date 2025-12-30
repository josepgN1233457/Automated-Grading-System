@extends('layouts.app')
@section('content')

<style>
/* ===== CLASS TITLE ===== */
.class-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: #1f2937;
    margin: 25px 0 15px;
}

/* ===== EXAM CARD ===== */
.exam-card {
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.06);
    margin-bottom: 25px;
}

.exam-card .card-header {
    background: linear-gradient(135deg, #2563eb, #3b82f6);
    color: #fff;
    border-radius: 12px 12px 0 0;
}

.exam-card .card-header h3 {
    font-size: 1rem;
    font-weight: 600;
    margin: 0;
}

/* ===== TABLE ===== */
.exam-table thead th {
    background: #f8fafc;
    font-size: 0.8rem;
    font-weight: 600;
    color: #374151;
    white-space: nowrap;
}

.exam-table td {
    font-size: 0.85rem;
    vertical-align: middle;
}

.exam-table tbody tr:hover {
    background: #f1f5f9;
}

/* ===== BADGES ===== */
.badge-room {
    background: #e0f2fe;
    color: #0369a1;
    padding: 4px 8px;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 600;
}

/* ===== MOBILE ===== */
@media(max-width:768px){
    .exam-table { display: none; }

    .subject-card {
        background: #fff;
        border-radius: 14px;
        padding: 14px;
        margin-bottom: 14px;
        box-shadow: 0 6px 18px rgba(0,0,0,0.06);
        border-left: 4px solid #3b82f6;
    }

    .subject-card .title {
        font-weight: 700;
        font-size: 1rem;
        margin-bottom: 6px;
    }

    .subject-card .info {
        font-size: 0.8rem;
        color: #475569;
        margin-bottom: 4px;
    }
}
</style>

<div class="content-wrapper">

    <!-- PAGE HEADER -->
    <section class="content-header">
        <div class="container-fluid">
            <h1>📝 My Exam Timetable</h1>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section class="content">
        <div class="container-fluid">

            @include('_message')

            @foreach($getRecord as $value)

                <!-- CLASS TITLE -->
                <div class="class-title">
                    Class: <span class="text-primary">{{ $value['class_name'] }}</span>
                </div>

                @foreach($value['exam'] as $exam)

                    <div class="card exam-card">
                        <div class="card-header">
                            <h3>
                                <i class="fas fa-file-alt"></i>
                                Exam: {{ $exam['exam_name'] }}
                            </h3>
                        </div>

                        <div class="card-body p-0">

                            <!-- DESKTOP TABLE -->
                            <div class="table-responsive">
                                <table class="table exam-table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Subject</th>
                                            <th>Day</th>
                                            <th>Date</th>
                                            <th>Start</th>
                                            <th>End</th>
                                            <th>Room</th>
                                            <th>Full</th>
                                            <th>Pass</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($exam['subject'] as $valueS)
                                        <tr>
                                            <td><strong>{{ $valueS['subject_name'] }}</strong></td>
                                            <td>{{ date('l', strtotime($valueS['exam_date'])) }}</td>
                                            <td>{{ date('d M Y', strtotime($valueS['exam_date'])) }}</td>
                                            <td>{{ date('h:i A', strtotime($valueS['start_time'])) }}</td>
                                            <td>{{ date('h:i A', strtotime($valueS['end_time'])) }}</td>
                                            <td>
                                                <span class="badge-room">
                                                    {{ $valueS['room_number'] }}
                                                </span>
                                            </td>
                                            <td>{{ $valueS['full_marks'] }}</td>
                                            <td>{{ $valueS['passing_mark'] }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- MOBILE CARD VIEW -->
                            @foreach($exam['subject'] as $valueS)
                            <div class="subject-card d-md-none">
                                <div class="title">{{ $valueS['subject_name'] }}</div>
                                <div class="info">📅 {{ date('l, d M Y', strtotime($valueS['exam_date'])) }}</div>
                                <div class="info">⏰ {{ date('h:i A', strtotime($valueS['start_time'])) }} - {{ date('h:i A', strtotime($valueS['end_time'])) }}</div>
                                <div class="info">🏫 Room: {{ $valueS['room_number'] }}</div>
                                <div class="info">📝 Marks: {{ $valueS['full_marks'] }} / Pass {{ $valueS['passing_mark'] }}</div>
                            </div>
                            @endforeach

                        </div>
                    </div>

                @endforeach
            @endforeach

        </div>
    </section>
</div>
@endsection
