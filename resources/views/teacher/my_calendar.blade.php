@extends('layouts.app')

@section('style')
<style>
/* ===== PAGE TITLE ===== */
.page-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: #1f2937;
}

/* ===== CALENDAR CARD ===== */
.calendar-card {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(6px);
    border-radius: 18px;
    padding: 26px 22px 22px;
    margin-top: 15px;
    margin-bottom: 30px;
    box-shadow: 0 18px 40px rgba(0,0,0,0.08);
}

/* ===== LEGEND ===== */
.calendar-legend {
    display: flex;
    gap: 18px;
    margin-bottom: 22px;
    align-items: center;
}

.legend-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #374151;
}

.legend-dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
}

.legend-class {
    background: linear-gradient(135deg, #38bdf8, #2563eb);
}

.legend-exam {
    background: linear-gradient(135deg, #ef4444, #dc2626);
}

/* ===== FULLCALENDAR ===== */
.fc {
    font-family: 'Inter', system-ui, -apple-system;
}

.fc-toolbar {
    margin-top: 10px !important;
    margin-bottom: 28px !important;
}

.fc-toolbar-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: #111827;
    margin: 0 20px;
}

.fc-toolbar-chunk {
    display: flex;
    align-items: center;
    gap: 12px;
}

.fc-button {
    background: #e5e7eb !important;
    color: #1f2937 !important;
    border: none !important;
    border-radius: 10px !important;
    padding: 6px 14px !important;
    font-weight: 600;
}

.fc-button-active {
    background: #2563eb !important;
    color: #fff !important;
}

/* ===== CALENDAR GRID ===== */
#calendar {
    padding-top: 10px;
}

.fc-daygrid-day {
    min-height: 110px;
}

.fc-daygrid-day-frame {
    padding: 8px;
}

.fc-daygrid-event {
    white-space: normal;
    margin-top: 5px;
}

/* ===== EVENTS ===== */
.fc-event {
    border-radius: 10px;
    padding: 4px 8px;
    font-size: 0.75rem;
    font-weight: 600;
    border: none;
    cursor: pointer;
}

.fc-event:hover {
    opacity: 0.95;
    transform: scale(1.02);
}

/* ===== EVENT COLORS ===== */
.event-class {
    background: linear-gradient(135deg, #38bdf8, #2563eb);
    color: #fff;
}

.event-exam {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff;
}

/* ===== TOOLTIP ===== */
.fc-tooltip {
    position: absolute;
    z-index: 9999;
    background: #111827;
    color: #fff;
    padding: 10px 12px;
    border-radius: 10px;
    font-size: 0.75rem;
    line-height: 1.4;
    max-width: 260px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.25);
    pointer-events: none;
}

/* ===== MOBILE ===== */
@media(max-width:768px){
    .calendar-card {
        padding: 14px;
    }

    .calendar-legend {
        flex-wrap: wrap;
        gap: 10px;
    }

    .fc-toolbar {
        flex-direction: column;
        gap: 12px;
    }
}
</style>
@endsection


@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-title">📅 My Calendar</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            @include('_message')

            <div class="calendar-card">

                <!-- LEGEND -->
                <div class="calendar-legend">
                    <div class="legend-item">
                        <span class="legend-dot legend-class"></span> Class
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot legend-exam"></span> Exam
                    </div>
                </div>

                <div id="calendar"></div>
            </div>
        </div>
    </section>
</div>
@endsection



@section('script')

<script src="{{ url('public/dist/fullcalendar/index.global.js') }}"></script>
<script type="text/javascript">
    var events = new Array();
    @foreach($getClassTimetable as $value)

            events.push({
                title: 'Class : {{ $value->class_name }} - {{$value->subject_name}}',
                daysOfWeek: '{{ $value->fullcalendar_day  }}',
                startTime: '{{ $value->start_time  }}',
                endTime: '{{ $value->end_time  }}'
            });
        @endforeach

    @foreach($getExamTimetable as $exam)

    events.push({
    title: 'Exam : {{ $exam->class_name }} - {{ $exam->exam_name }} - {{ $exam->subject_name }} {{ date('h:i A',strtotime($exam->start_time)) }} to {{ date('h:i A',strtotime($exam->end_time)) }}',
    start: '{{ $exam->exam_date }}',
    end: '{{ $exam->exam_date }}',
    color: 'red',
    url: '{{ url('teacher/my_exam_timetable') }}'
});
@endforeach





    var calendarID = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarID, {
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
        },
        initialDate: '<?=date('Y-m-d')?>',
        navLinks: true,
        editable: false,
        events: events,
        //initialView: 'dayGridMonth',
        eventMouseEnter: function(info) {

    let tooltip = document.createElement('div');
    tooltip.className = 'fc-tooltip';
    tooltip.innerHTML = info.event.title;

    document.body.appendChild(tooltip);

    info.el._tooltip = tooltip;
},

eventMouseMove: function(info) {

    let tooltip = info.el._tooltip;
    if (tooltip) {
        tooltip.style.top = (info.jsEvent.pageY + 15) + 'px';
        tooltip.style.left = (info.jsEvent.pageX + 15) + 'px';
    }
},

eventMouseLeave: function(info) {

    if (info.el._tooltip) {
        info.el._tooltip.remove();
        info.el._tooltip = null;
    }
},

    });

    calendar.render();


</script>



@endsection
