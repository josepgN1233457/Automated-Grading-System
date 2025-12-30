@extends('layouts.app')
@section('content')

<style>
    .review-table th {
        background: #f8f9fa;
        font-weight: 600;
        white-space: nowrap;
    }

    .review-table td {
        vertical-align: middle;
    }

    .score-input {
        width: 90px;
    }

    .action-inline {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    @media(max-width:768px){
        .score-input {
            width: 100%;
        }
    }
</style>

<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="mb-3">
                <i class="fas fa-robot"></i>
                AI Grading Review
            </h1>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section class="content">
        <div class="container-fluid">

            @php
                $sections = collect($submission->ai_sections ?? []);
            @endphp

            <!-- REVIEW CARD -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">
                        <i class="fas fa-clipboard-check"></i>
                        Rubric-Based AI Evaluation
                    </h3>
                </div>

                <form method="POST"
                      action="{{ url('admin/homework/approve-grade/'.$submission->id) }}">
                    @csrf

                    <div class="card-body p-0">
                        <table class="table table-bordered table-striped mb-0 review-table">
                            <thead>
                                <tr>
                                    <th width="180">Criterion</th>
                                    <th width="90">AI Score</th>
                                    <th width="90">Confidence</th>
                                    <th>AI Comment</th>
                                    <th width="120">Teacher Score</th>
                                </tr>
                            </thead>

                            <tbody>
                            @foreach($rubric as $r)
                                @php
                                    $s = collect($sections->get($r['key'], []));
                                @endphp
                                <tr>
                                    <td>
                                        <strong>{{ $r['title'] }}</strong><br>
                                        <small class="text-muted">
                                            Max {{ $r['max'] }}
                                        </small>
                                    </td>

                                    <td>
                                        {{ $s->get('score', '-') }}
                                    </td>

                                    <td>
                                        {{ $s->has('confidence') ? round($s->get('confidence') * 100).'%' : '-' }}
                                    </td>

                                    <td>
                                        {{ $s->get('explanation', 'Not detected in document') }}
                                    </td>

                                    <td>
                                        <input type="number"
                                               name="teacher_score[{{ $r['key'] }}]"
                                               class="form-control score-input"
                                               min="0"
                                               max="{{ $r['max'] }}"
                                               value="{{ $s->get('teacher_score', $s->get('score')) }}">
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="card-footer text-right">
                        <button class="btn btn-success">
                            <i class="fas fa-check-circle"></i>
                            Approve Final Grade
                        </button>
                    </div>
                </form>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="action-inline">

                        <a href="{{ url('admin/homework/accreditation-export/'.$submission->id) }}"
                           class="btn btn-outline-primary">
                            <i class="fas fa-file-pdf"></i>
                            Download Accreditation PDF
                        </a>

                        <form method="POST"
                              action="{{ url('admin/homework/delete-ai-grade/'.$submission->id) }}"
                              onsubmit="return confirm('Delete AI grade? This cannot be undone.')">
                            @csrf
                            <button class="btn btn-danger">
                                <i class="fas fa-trash"></i>
                                Delete AI Grade
                            </button>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
