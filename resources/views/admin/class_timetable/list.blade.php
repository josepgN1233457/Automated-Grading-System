@extends('layouts.app')
@section('content')

<style>
    .tableFixHead {
        overflow-y: auto;
        max-height: 500px;
    }
    .tableFixHead thead th {
        position: sticky;
        top: 0;
        background: #fff;
        z-index: 2;
    }

    @media(max-width:768px){
        .card-body{ padding:10px!important; }
    }
</style>

<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">

            <h1 class="mb-2">
                <i class="fas fa-calendar-alt"></i> Class Timetable List
            </h1>

        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section class="content">
        <div class="container-fluid">

            @include('_message')

            <!-- SEARCH BOX -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-search mr-2"></i> Search Class Timetable
                    </h3>
                </div>

                <form method="get" action="">
                    <div class="card-body">

                        <div class="row">

                            <!-- Class -->
                            <div class="col-md-3 col-12 mb-2">
                                <label class="font-weight-bold">Class Name</label>
                                <select name="class_id" class="form-control getClass" require>
                                    <option value="">Select</option>
                                    @foreach($getClass as $class)
                                        <option
                                            value="{{ $class->id }}"
                                            {{ Request::get('class_id') == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Subject -->
                            <div class="col-md-3 col-12 mb-2">
                                <label class="font-weight-bold">Subject Name</label>
                                <select name="subject_id" class="form-control getSubject" require>
                                    <option value="">Select</option>
                                    @if(!empty($getSubject))
                                        @foreach($getSubject as $subject)
                                            <option
                                                value="{{ $subject->subject_id }}"
                                                {{ Request::get('subject_id') == $subject->id ? 'selected' : '' }}>
                                                {{ $subject->subject_name }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            <!-- Buttons -->
                            <div class="col-md-3 col-12 mb-2 d-flex align-items-end">
                                <button class="btn btn-primary mr-2" type="submit">
                                    <i class="fas fa-search"></i> Search
                                </button>

                                <a href="{{ url('admin/class_timetable/list') }}" class="btn btn-secondary">
                                    <i class="fas fa-undo"></i> Clear
                                </a>
                            </div>

                        </div>

                    </div>
                </form>
            </div>

            <!-- SHOW TIMETABLE ONLY WHEN FILTER SELECTED -->
            @if(Request::get('class_id') && Request::get('subject_id'))

            <form method="post" action="{{ url('admin/class_timetable/add') }}">
                @csrf

                <input type="hidden" name="subject_id" value="{{ Request::get('subject_id') }}">
                <input type="hidden" name="class_id" value="{{ Request::get('class_id') }}">

                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h3 class="card-title">
                            <i class="fas fa-calendar-week"></i> Class Timetable
                        </h3>
                    </div>

                    <div class="card-body p-0 tableFixHead">

                        <table class="table table-striped table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Week</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Room Number</th>
                                </tr>
                            </thead>

                            <tbody>
                                @php $i = 1; @endphp

                                @foreach($week as $value)
                                    <tr>
                                        <td>
                                            <input type="hidden" name="timetable[{{ $i }}][week_id]" value="{{ $value['week_id'] }}">
                                            {{ $value['week_name'] }}
                                        </td>

                                        <td>
                                            <input type="time" name="timetable[{{ $i }}][start_time]"
                                                   value="{{ $value['start_time'] }}" class="form-control">
                                        </td>

                                        <td>
                                            <input type="time" name="timetable[{{ $i }}][end_time]"
                                                   value="{{ $value['end_time'] }}" class="form-control">
                                        </td>

                                        <td>
                                            <input type="text" name="timetable[{{ $i }}][room_number]"
                                                   value="{{ $value['room_number'] }}" class="form-control">
                                        </td>
                                    </tr>

                                    @php $i++; @endphp
                                @endforeach
                            </tbody>

                        </table>

                        <div class="text-center p-3">
                            <button class="btn btn-primary">Submit</button>
                        </div>

                    </div>
                </div>

            </form>

            @endif

        </div>
    </section>

</div>
@endsection

@section('script')
<script>
    $('.getClass').change(function () {
        var class_id = $(this).val();

        $.ajax({
            url: "{{ url('admin/class_timetable/get_subject') }}",
            type: "POST",
            data: {
                "_token": "{{ csrf_token() }}",
                class_id: class_id
            },
            dataType: "json",
            success: function (response) {
                $('.getSubject').html(response.html);
            }
        });
    });
</script>
@endsection
