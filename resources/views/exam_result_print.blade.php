<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Print Exam Result</title>


  <!-- Content Wrapper. Contains page content -->


   <link href="{{ url('public/dist/css/resultprint.css') }}" rel="stylesheet">


</head>

<body>

<div class="page">

    <!-- HEADER -->
    <div class="header-box">
        <img src="{{$getSetting->getLogo()}}">
        <div class="school-name">{!! $getSetting->school_name !!}</div>
        <div class="subtitle">Official Examination Result</div>
    </div>




    <!-- STUDENT INFO -->
    <div class="section-title">Student Information</div>

    <table class="info-grid">
        <tr>
            <td class="label">Name of Student:</td>
            <td class="value">{{$getStudent->name}} {{$getStudent->last_name}}</td>
        </tr>
        <tr>
            <td class="label">Admission No.:</td>
            <td class="value">{{$getStudent->admission_number}}</td>
        </tr>
        <tr>
            <td class="label">Class:</td>
            <td class="value">{{$getClass->class_name}}</td>
        </tr>
        <tr>
            <td class="label">Term:</td>
            <td class="value">{{$getExam->name}}</td>
        </tr>
    </table>

    <div class="photo-box">
        <img src="{{$getStudent->getProfileDirect()}}">
        <div class="gender-text"><b>Gender:</b> {{$getStudent->gender}}</div>
    </div>




    <!-- EXAM RESULTS -->
    <div class="section-title">Exam Performance</div>

    <table class="marks-table">
        <thead>
            <tr>
                <th>Subject</th>
                <th>Class Work</th>
                <th>Test Work</th>
                <th>Home Work</th>
                <th>Exam</th>
                <th>Total Score</th>
                <th>Passing Marks</th>
                <th>Full Marks</th>
                <th>Result</th>
            </tr>
        </thead>

        <tbody>
            @php
                $total_score = 0;
                $full_marks = 0;
                $result_validation = 0;
            @endphp

            @foreach($getExamMark as $exam)
                @php
                    $total_score += $exam['total_score'];
                    $full_marks += $exam['full_marks'];
                @endphp
                <tr>
                    <td>{{$exam['subject_name']}}</td>
                    <td>{{$exam['class_work']}}</td>
                    <td>{{$exam['test_work']}}</td>
                    <td>{{$exam['home_work']}}</td>
                    <td>{{$exam['exam']}}</td>
                    <td>{{$exam['total_score']}}</td>
                    <td>{{$exam['passing_mark']}}</td>
                    <td>{{$exam['full_marks']}}</td>
                    <td>
                        @if($exam['total_score'] >= $exam['passing_mark'])
                            <span class="pass">Pass</span>
                        @else
                            @php $result_validation = 1; @endphp
                            <span class="fail">Fail</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>

        <tfoot>
            <tr>
                <td colspan="3" style="font-weight:bold;">
                    Grand Total: {{$total_score}} / {{$full_marks}}
                </td>
                <td colspan="3" style="font-weight:bold;">
                    @php
                        $percentage = ($total_score * 100) / $full_marks;
                        $getGrade = \App\Models\MarksGradeModel::getGrade($percentage);
                    @endphp
                    Percentage: {{ round($percentage, 2) }}%
                </td>
                <td colspan="3" style="font-weight:bold;">
                    Grade: {{$getGrade}} |
                    Result:
                    @if($result_validation == 0)
                        <span class="pass">Pass</span>
                    @else
                        <span class="fail">Fail</span>
                    @endif
                </td>
            </tr>
        </tfoot>
    </table>



    <!-- DESCRIPTION -->
    <div class="footer-box">
        {!! $getSetting->exam_description !!}
    </div>



    <!-- SIGNATURE -->
    <div class="signature-box">
        <div>
            <strong>Signature:</strong>
            <div class="signature-line"></div>
        </div>
    </div>

</div>

<script>
    window.print();
</script>

</body>
</html>
