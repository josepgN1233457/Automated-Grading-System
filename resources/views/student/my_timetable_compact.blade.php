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
@endsection

@section('content')
<div class="content-wrapper">

    {{-- Page Header --}}
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="page-title">My Timetable</h1>
                </div>
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <section class="content">
        <div class="container-fluid">

            @forelse($records as $rec)
                <div class="card timetable-card">

                    {{-- Card Header --}}
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>
                            <i class="fas fa-book mr-2"></i> {{ $rec['subject'] }}
                        </span>

                        <a href="{{ route('student.my_detail_class_timetable', $rec['subject_id']) }}"
                           class="btn btn-sm btn-light">
                            View
                        </a>
                    </div>

                    {{-- Card Body --}}
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table timetable-table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Week</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>Room</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rec['slots'] as $slot)
                                        <tr>
                                            <td><strong>{{ $slot->week_name }}</strong></td>
                                            <td>{{ date('h:i A', strtotime($slot->start_time)) }}</td>
                                            <td>{{ date('h:i A', strtotime($slot->end_time)) }}</td>
                                            <td>
                                                <span class="badge-room">
                                                    {{ $slot->room_number ?? '-' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            @empty
                <div class="alert alert-info text-center">
                    No timetable available.
                </div>
            @endforelse

        </div>
    </section>

</div>
@endsection
