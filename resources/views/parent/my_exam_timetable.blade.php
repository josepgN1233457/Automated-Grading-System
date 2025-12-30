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
        font-size: 15px;
        font-weight: 600;
        color: #4e73df;
        margin-left: 6px;
    }

    .exam-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: 0.3s ease;
        margin-bottom: 25px;
    }

    .exam-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }

    .exam-card .card-header {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        color: #fff;
        font-weight: 600;
        font-size: 18px;
        padding: 18px 24px;
        border-radius: 16px 16px 0 0;
    }

    .exam-table th {
        background: #f8f9fc;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        color: #6c757d;
        text-align: center;
    }

    .exam-table td {
        padding: 12px 14px;
        vertical-align: middle;
        text-align: center;
    }

    .exam-table td:first-child {
        text-align: left;
        font-weight: 500;
    }

    .badge-room {
        background: #e3f2fd;
        color: #1565c0;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .exam-table td,
        .exam-table th {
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
            <h1 class="page-title">
                Exam Timetable
                <span>({{ $getStudent->name }} {{ $getStudent->last_name }})</span>
            </h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @include('_message')

            @foreach($getRecord as $value)
            <div class="card exam-card">

                <div class="card-header">
                    <i class="fas fa-calendar-alt mr-2"></i> {{ $value['name'] }}
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table exam-table table-striped mb-0">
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
                                @forelse($value['exam'] as $valueS)
                                <tr>
                                    <td>{{ $valueS['subject_name'] }}</td>
                                    <td>{{ date('l', strtotime($valueS['exam_date'])) }}</td>
                                    <td>{{ date('d-m-Y', strtotime($valueS['exam_date'])) }}</td>
                                    <td>{{ date('h:i A', strtotime($valueS['start_time'])) }}</td>
                                    <td>{{ date('h:i A', strtotime($valueS['end_time'])) }}</td>
                                    <td>
                                        @if(!empty($valueS['room_number']))
                                            <span class="badge-room">{{ $valueS['room_number'] }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $valueS['full_marks'] }}</td>
                                    <td>{{ $valueS['passing_mark'] }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted p-4">No exam timetable available</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            @endforeach

        </div>
    </section>
</div>
@endsection
