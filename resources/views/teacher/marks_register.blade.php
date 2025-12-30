@extends('layouts.app')

@section('content')

<style>
    .tableFixHead {
        overflow-y: auto;
        max-height: 600px;
    }
    .tableFixHead thead th {
        position: sticky;
        top: 0;
        background: #fff;
        z-index: 2;
    }

    .mark-box {
        background: #f8f9fa;
        border-radius: 8px;
        padding: 12px;
    }

    .mark-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #555;
        margin-bottom: 4px;
    }

    .mark-input {
        width: 100%;
        border-radius: 6px;
        font-size: 0.95rem;
    }

    .result-box {
        background: #ffffff;
        border-left: 4px solid #17a2b8;
        padding: 10px;
        margin-top: 10px;
        font-size: 0.9rem;
    }

    @media(max-width:768px){
        .card-body{ padding:10px!important; }
    }
</style>

<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid">
            <h1><i class="fas fa-clipboard-check"></i> Mark Register</h1>
        </div>
    </section>

    <!-- CONTENT -->
    <section class="content">
        <div class="container-fluid">

            <!-- SEARCH -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-search mr-2"></i> Search Mark Register
                    </h3>
                </div>

                <form method="get">
                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-3 mb-2">
                                <label class="font-weight-bold">Exam Name</label>
                                <select class="form-control" name="exam_id" required>
                                    <option value="">Select</option>
                                    @foreach($getExam as $exam)
                                        <option value="{{ $exam->exam_id }}"
                                            {{ Request::get('exam_id') == $exam->exam_id ? 'selected' : '' }}>
                                            {{ $exam->exam_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-2">
                                <label class="font-weight-bold">Class</label>
                                <select class="form-control" name="class_id" required>
                                    <option value="">Select</option>
                                    @foreach($getClass as $class)
                                        <option value="{{ $class->class_id }}"
                                            {{ Request::get('class_id') == $class->class_id ? 'selected' : '' }}>
                                            {{ $class->class_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-2 d-flex align-items-end">
                                <button class="btn btn-primary mr-2">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <a href="{{ url('teacher/marks_register') }}" class="btn btn-secondary">
                                    <i class="fas fa-undo"></i> Clear
                                </a>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            @include('_message')

            <!-- TABLE -->
            @if(!empty($getSubject) && $getSubject->count())

            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">
                        <i class="fas fa-list"></i> Marks Register
                    </h3>
                </div>

                <div class="card-body p-0 tableFixHead">

                    <table class="table table-bordered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Student Name</th>
                                @foreach($getSubject as $subject)
                                    <th class="text-center" style="min-width:260px;">
                                        {{ $subject->subject_name }} <br>
                                        <small>
                                            ({{ $subject->subject_type }})
                                            | Pass {{ $subject->passing_mark }}
                                            | Full {{ $subject->full_marks }}
                                        </small>
                                    </th>
                                @endforeach
                                <th style="min-width:260px;">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                        @foreach($getStudent as $student)

                        <form method="post"
                              action="{{ url('teacher/submit_marks_register') }}"
                              class="SubmitForm">
                            @csrf

                            <input type="hidden" name="student_id" value="{{ $student->id }}">
                            <input type="hidden" name="exam_id" value="{{ Request::get('exam_id') }}">
                            <input type="hidden" name="class_id" value="{{ Request::get('class_id') }}">

                            <tr>
                                <td class="font-weight-bold">
                                    {{ $student->name }} {{ $student->last_name }}
                                </td>

                                @php
                                    $i = 1;
                                    $totalStudentMark = 0;
                                    $totalFullMark = 0;
                                    $totalPassingMark = 0;
                                    $failFlag = 0;
                                @endphp

                                @foreach($getSubject as $subject)
                                @php
                                    $totalFullMark += $subject->full_marks;
                                    $getMark = \App\Models\MarksRegisterModel::getMark(
                                        $student->id,
                                        Request::get('exam_id'),
                                        Request::get('class_id'),
                                        $subject->subject_id
                                    );

                                    $totalMark = 0;
                                    if($getMark){
                                        $totalMark = $getMark->class_work +
                                                     $getMark->home_work +
                                                     $getMark->test_work +
                                                     $getMark->exam;
                                    }

                                    $totalStudentMark += $totalMark;
                                    $totalPassingMark += $subject->passing_mark;
                                @endphp

                                <td>
                                    <div class="mark-box">

                                        <input type="hidden" name="mark[{{ $i }}][subject_id]" value="{{ $subject->subject_id }}">
                                        <input type="hidden" name="mark[{{ $i }}][full_marks]" value="{{ $subject->full_marks }}">
                                        <input type="hidden" name="mark[{{ $i }}][passing_mark]" value="{{ $subject->passing_mark }}">
                                        <input type="hidden" name="mark[{{ $i }}][id]" value="{{ $subject->id }}">

                                        <div class="mb-2">
                                            <label class="mark-label">Class Work</label>
                                            <input type="text" class="form-control mark-input"
                                                name="mark[{{ $i }}][class_work]"
                                                id="class_work_{{ $student->id }}{{ $subject->subject_id }}"
                                                value="{{ $getMark->class_work ?? '' }}">
                                        </div>

                                        <div class="mb-2">
                                            <label class="mark-label">Home Work</label>
                                            <input type="text" class="form-control mark-input"
                                                name="mark[{{ $i }}][home_work]"
                                                id="home_work_{{ $student->id }}{{ $subject->subject_id }}"
                                                value="{{ $getMark->home_work ?? '' }}">
                                        </div>

                                        <div class="mb-2">
                                            <label class="mark-label">Test Work</label>
                                            <input type="text" class="form-control mark-input"
                                                name="mark[{{ $i }}][test_work]"
                                                id="test_work_{{ $student->id }}{{ $subject->subject_id }}"
                                                value="{{ $getMark->test_work ?? '' }}">
                                        </div>

                                        <div class="mb-2">
                                            <label class="mark-label">Exam</label>
                                            <input type="text" class="form-control mark-input"
                                                name="mark[{{ $i }}][exam]"
                                                id="exam_{{ $student->id }}{{ $subject->subject_id }}"
                                                value="{{ $getMark->exam ?? '' }}">
                                        </div>

                                        <button type="button"
                                            class="btn btn-sm btn-outline-primary SaveSingleSubject"
                                            id="{{ $student->id }}"
                                            data-val="{{ $subject->subject_id }}"
                                            data-exam="{{ Request::get('exam_id') }}"
                                            data-schedule="{{ $subject->id }}"
                                            data-class="{{ Request::get('class_id') }}">
                                            Save
                                        </button>

                                        @if($getMark)
                                        <div class="result-box">
                                            <b>Total:</b> {{ $totalMark }} <br>
                                            <b>Passing:</b> {{ $subject->passing_mark }} <br>

                                            @if($totalMark >= $subject->passing_mark)
                                                <span class="text-success font-weight-bold">PASS</span>
                                            @else
                                                <span class="text-danger font-weight-bold">FAIL</span>
                                                @php $failFlag = 1; @endphp
                                            @endif
                                        </div>
                                        @endif

                                    </div>
                                </td>

                                @php $i++; @endphp
                                @endforeach

                                <td>
                                    <button class="btn btn-primary mb-2" type="submit">Save</button>
                                    <a class="btn btn-success mb-2" target="_blank"
                                       href="{{ url('teacher/my_exam_result/print?exam_id='.Request::get('exam_id').'&student_id='.$student->id) }}">
                                        Print
                                    </a>

                                    <hr>

                                    <b>Total:</b> {{ $totalStudentMark }} <br>
                                    <b>Full:</b> {{ $totalFullMark }} <br>
                                    <b>Passing:</b> {{ $totalPassingMark }} <br>

                                    @php
                                        $percentage = ($totalStudentMark / $totalFullMark) * 100;
                                        $grade = \App\Models\MarksGradeModel::getGrade($percentage);
                                    @endphp

                                    <b>Percentage:</b> {{ round($percentage,2) }}% <br>
                                    <b>Grade:</b> {{ $grade }} <br>

                                    @if($failFlag == 0)
                                        <span class="text-success font-weight-bold">PASS</span>
                                    @else
                                        <span class="text-danger font-weight-bold">FAIL</span>
                                    @endif
                                </td>
                            </tr>
                        </form>

                        @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
            @endif

        </div>
    </section>
</div>
@endsection

@section('script')
<script>
    // Save all
    $('.SubmitForm').submit(function(e) {
        e.preventDefault();
        $.ajax({
            type: "POST",
            url: "{{ url('teacher/submit_marks_register') }}",
            data: $(this).serialize(),
            dataType: "json",
            success: function(data) {
                alert(data.message);
            }
        });
    });

    // Save single
    $(document).on('click','.SaveSingleSubject',function(){
        var student_id = $(this).attr('id');
        var subject_id = $(this).data('val');

        $.post("{{ url('teacher/single_submit_marks_register') }}",{
            _token: "{{ csrf_token() }}",
            id: $(this).data('schedule'),
            student_id,
            subject_id,
            exam_id: $(this).data('exam'),
            class_id: $(this).data('class'),
            class_work: $('#class_work_'+student_id+subject_id).val(),
            home_work: $('#home_work_'+student_id+subject_id).val(),
            test_work: $('#test_work_'+student_id+subject_id).val(),
            exam: $('#exam_'+student_id+subject_id).val()
        },function(res){
            alert(res.message);
        },'json');
    });
</script>
@endsection
