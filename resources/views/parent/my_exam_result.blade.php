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
        font-size: 16px;
        font-weight: 600;
        color: #4e73df;
        margin-left: 8px;
    }

    .exam-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: 0.3s ease;
        margin-bottom: 30px;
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
    }

    .exam-table td,
    .exam-table th {
        padding: 12px 14px;
        vertical-align: middle;
        text-align: center;
    }

    .exam-table td:first-child {
        text-align: left;
        font-weight: 500;
    }

    .badge-pass {
        background: #e8f5e9;
        color: #2e7d32;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .badge-fail {
        background: #ffebee;
        color: #c62828;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .summary-row {
        background: #f1f4ff;
        font-weight: 600;
    }

    .btn-print {
        background: linear-gradient(135deg, #36b9cc, #1cc88a);
        border: none;
        color: #fff;
        border-radius: 20px;
        padding: 6px 14px;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-print:hover {
        opacity: 0.9;
        color: #fff;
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
                My Exam Result
                <span>({{ $getStudent->name }} {{ $getStudent->last_name }})</span>
            </h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @include('_message')

            @foreach($getRecord as $value)
            <div class="card exam-card">

                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-file-alt mr-2"></i> {{ $value['exam_name'] }}</span>
                    <a target="_blank"
                       href="{{ url('parent/my_exam_result/print?exam_id='.$value['exam_id'].'&student_id='.$getStudent->id) }}"
                       class="btn btn-print">
                        <i class="fas fa-print mr-1"></i> Print
                    </a>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table exam-table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Class</th>
                                    <th>Homework</th>
                                    <th>Test</th>
                                    <th>Exam</th>
                                    <th>Total</th>
                                    <th>Full</th>
                                    <th>Pass</th>
                                    <th>Result</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $total_score = 0;
                                    $full_marks = 0;
                                    $result_validation = 0;
                                @endphp

                                @foreach($value['subject'] as $exam)
                                    @php
                                        $total_score += $exam['total_score'];
                                        $full_marks += $exam['full_marks'];
                                    @endphp

                                    <tr>
                                        <td>{{ $exam['subject_name'] }}</td>
                                        <td>{{ $exam['class_work'] }}</td>
                                        <td>{{ $exam['home_work'] }}</td>
                                        <td>{{ $exam['test_work'] }}</td>
                                        <td>{{ $exam['exam'] }}</td>
                                        <td>{{ $exam['total_score'] }}</td>
                                        <td>{{ $exam['full_marks'] }}</td>
                                        <td>{{ $exam['passing_mark'] }}</td>
                                        <td>
                                            @if($exam['total_score'] >= $exam['passing_mark'])
                                                <span class="badge-pass">Pass</span>
                                            @else
                                                @php $result_validation = 1; @endphp
                                                <span class="badge-fail">Fail</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach

                                @php
                                    $percentage = ($total_score * 100) / $full_marks;
                                    $getGrade = \App\Models\MarksGradeModel::getGrade($percentage);
                                @endphp

                                <tr class="summary-row">
                                    <td colspan="2">Grand Total: {{ $total_score }} / {{ $full_marks }}</td>
                                    <td colspan="2">Percentage: {{ round($percentage, 2) }}%</td>
                                    <td colspan="2">Grade: {{ $getGrade }}</td>
                                    <td colspan="3">
                                        Result:
                                        @if($result_validation == 0)
                                            <span class="badge-pass">Pass</span>
                                        @else
                                            <span class="badge-fail">Fail</span>
                                        @endif
                                    </td>
                                </tr>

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
