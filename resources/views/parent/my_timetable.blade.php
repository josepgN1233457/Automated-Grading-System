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
    }

    .timetable-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: 0.3s ease;
        margin-bottom: 25px;
    }

    .timetable-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }

    .timetable-card .card-header {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        color: #fff;
        font-weight: 600;
        font-size: 18px;
        padding: 18px 24px;
        border-radius: 16px 16px 0 0;
    }

    .timetable-table th {
        background: #f8f9fc;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        color: #6c757d;
    }

    .timetable-table td,
    .timetable-table th {
        padding: 14px 16px;
        vertical-align: middle;
    }

    .timetable-table tbody tr:hover {
        background-color: #f1f4ff;
    }

    .badge-room {
        background: #e3f2fd;
        color: #1565c0;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .timetable-table td,
        .timetable-table th {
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
                My Timetable — {{ $getClass->name }} / {{ $getSubject->name }}
                <span>({{ $getStudent->name }} {{ $getStudent->last_name }})</span>
            </h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card timetable-card">
                <div class="card-header">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    {{ $getClass->name }} - {{ $getSubject->name }}
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table timetable-table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Week</th>
                                    <th>Start</th>
                                    <th>End</th>
                                    <th>Room</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($getRecord as $valueW)
                                <tr>
                                    <td><strong>{{ $valueW['week_name'] }}</strong></td>
                                    <td>{{ !empty($valueW['start_time']) ? date('h:i A', strtotime($valueW['start_time'])) : '-' }}</td>
                                    <td>{{ !empty($valueW['end_time']) ? date('h:i A', strtotime($valueW['end_time'])) : '-' }}</td>
                                    <td>
                                        @if(!empty($valueW['room_number']))
                                            <span class="badge-room">{{ $valueW['room_number'] }}</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted p-4">No timetable found</td>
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
