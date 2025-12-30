@extends('layouts.app')

@section('style')
<style>
.page-title {
    font-weight: 700;
    font-size: 26px;
    color: #2c3e50;
}

/* Card */
.timetable-card {
    border-radius: 14px;
    overflow: hidden;
    border: none;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
}

/* Card header */
.timetable-card .card-header {
    background: linear-gradient(135deg, #1abc9c, #16a085);
    color: white;
    font-weight: 600;
    font-size: 18px;
}

/* Table wrapper for mobile scroll */
.table-wrapper {
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

/* Table */
.timetable-table {
    min-width: 600px;
}

.timetable-table thead th {
    background: #f4f6f9;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
    position: sticky;
    top: 0;
    z-index: 1;
}

.timetable-table tbody tr:hover {
    background-color: rgba(26, 188, 156, 0.05);
}

/* Week badge */
.week-badge {
    background: #ecf0f1;
    color: #2c3e50;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 13px;
}

/* Empty */
.empty-row {
    text-align: center;
    color: #999;
    padding: 25px;
}

/* Mobile tweaks */
@media(max-width:768px){
    .page-title {
        font-size: 20px;
    }
    .timetable-card .card-header {
        font-size: 16px;
        padding: 12px 14px;
    }
    .timetable-table th,
    .timetable-table td {
        font-size: 13px;
        padding: 8px 10px;
    }
}
</style>
@endsection


@section('content')
<div class="content-wrapper">

    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-title">
                My Timetable — {{$getClass->name}} ({{$getSubject->name}})
            </h1>
        </div>
    </section>

    <!-- Content -->
    <section class="content">
        <div class="container-fluid">

            <div class="card timetable-card">
                <div class="card-header">
                    {{$getClass->name}} — {{$getSubject->name}}
                </div>

                <div class="card-body p-0 table-wrapper">
                    <table class="table table-striped timetable-table mb-0">
                        <thead>
                            <tr>
                                <th>Week</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Room Number</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(count($getRecord) > 0)
                                @foreach($getRecord as $valueW)
                                    <tr>
                                        <th>
                                            <span class="week-badge">
                                                {{$valueW['week_name']}}
                                            </span>
                                        </th>
                                        <td>
                                            {{ !empty($valueW['start_time']) ? date('h:i A', strtotime($valueW['start_time'])) : '-' }}
                                        </td>
                                        <td>
                                            {{ !empty($valueW['end_time']) ? date('h:i A', strtotime($valueW['end_time'])) : '-' }}
                                        </td>
                                        <td>
                                            {{ $valueW['room_number'] ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="empty-row">
                                        No timetable records found.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </section>

</div>
@endsection
