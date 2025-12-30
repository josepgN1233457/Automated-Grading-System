@extends('layouts.app')

@section('style')
<style>
    body {
        background: linear-gradient(135deg, #e3f2fd, #fce4ec);
    }

    .page-title {
        font-size: 28px;
        font-weight: 800;
        background: linear-gradient(90deg, #4e73df, #1cc88a, #f6c23e);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .calendar-card {
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        padding: 25px;
        background: linear-gradient(135deg, #ffffff, #f8f9ff);
    }

    .fc-toolbar-title {
        font-size: 22px;
        font-weight: 700;
        color: #4e73df;
    }

    .fc-button {
        border-radius: 20px !important;
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        border: none;
        color: #fff;
    }

    .fc-button:hover {
        opacity: 0.9;
    }

    .fc-daygrid-event {
        border-radius: 12px;
        padding: 4px 6px;
        font-size: 12px;
        font-weight: 600;
        color: #fff;
        transition: 0.3s ease;
    }

    .fc-daygrid-event:hover {
        transform: scale(1.05);
        box-shadow: 0 6px 15px rgba(0,0,0,0.25);
    }

    .event-class {
        background: linear-gradient(135deg, #42a5f5, #478ed1);
    }

    .event-exam {
        background: linear-gradient(135deg, #ef5350, #e53935);
    }

    .fc-day-today {
        background: rgba(255, 235, 59, 0.2) !important;
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-title">My Calendar <span>({{ $getStudent->name }} {{ $getStudent->last_name }})</span></h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="calendar-card">
                <div id="calendar"></div>
            </div>
        </div>
    </section>

</div>
@endsection

@section('script')
<script src="{{ url('public/dist/fullcalendar/index.global.js') }}"></script>

<script>
    var events = [];

    @foreach($getMyTimetable as $value)
        @foreach($value['week'] as $week)
            events.push({
                title: '{{ $value['name'] }}',
                daysOfWeek: [{{ $week['fullcalendar_day'] }}],
                startTime: '{{ $week['start_time'] }}',
                endTime: '{{ $week['end_time'] }}',
                classNames: ['event-class']
            });
        @endforeach
    @endforeach

    @foreach($getExamTimetable as $valueE)
        @foreach($valueE['exam'] as $exam)
            events.push({
                title: '{{ $valueE['name'] }}: {{ $exam['subject_name'] }} ({{ date("h:i A", strtotime($exam['start_time'])) }} - {{ date("h:i A", strtotime($exam['end_time'])) }})',
                start: '{{ $exam['exam_date'] }}',
                end: '{{ $exam['exam_date'] }}',
                classNames: ['event-exam'],
                url: '{{ url('student/my_exam_timetable') }}'
            });
        @endforeach
    @endforeach

    var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
        },
        initialDate: '{{ date("Y-m-d") }}',
        navLinks: true,
        editable: false,
        height: 'auto',
        events: events
    });

    calendar.render();
</script>
@endsection
