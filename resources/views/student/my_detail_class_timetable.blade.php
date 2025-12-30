@extends('layouts.app')

@section('content')
<style>
    body {
        background: #f4f6f9;
    }

    .page-title {
        font-size: 26px;
        font-weight: 700;
        color: #2c3e50;
    }

    .timetable-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        margin-bottom: 30px;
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
        text-transform: uppercase;
        font-size: 12px;
        color: #6c757d;
        position: sticky;
        top: 0;
        z-index: 1;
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
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .timetable-card .card-header {
            font-size: 16px;
        }

        .timetable-table td,
        .timetable-table th {
            font-size: 13px;
            padding: 10px;
        }
    }

</style>
<div class="content-wrapper">

    <section class="content-header">
        <h1>{{ $subject->name }} Timetable</h1>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="card timetable-card">

                <div class="card-header">
                    {{ $subject->name }}
                </div>

                <div class="card-body p-0">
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
                            @forelse($week as $w)
                                <tr>
                                    <td>{{ $w['week_name'] }}</td>
                                    <td>{{ $w['start_time'] ? date('h:i A', strtotime($w['start_time'])) : '-' }}</td>
                                    <td>{{ $w['end_time'] ? date('h:i A', strtotime($w['end_time'])) : '-' }}</td>
                                    <td>{{ $w['room_number'] ?: '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        No timetable available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </section>
</div>
@endsection
