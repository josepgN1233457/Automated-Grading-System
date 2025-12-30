@extends('layouts.app')
@section('content')

<style>
    .tableFixHead {
        overflow-y: auto;
        max-height: 520px;
    }
    .tableFixHead thead th {
        position: sticky;
        top: 0;
        background: #f8f9fa;
        z-index: 2;
        font-weight: 600;
    }

    /* === ACTION BUTTON FIX === */
    .action-inline {
        display: flex;
        align-items: center;
        gap: 6px; /* control space between buttons */
    }

    .action-inline form {
        margin: 0;
    }

    .action-btn {
        min-width: 95px;
        height: 32px;
        padding: 4px 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        white-space: nowrap;
    }

    .action-btn i {
        margin-right: 4px;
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
                <i class="fas fa-book"></i>
                Homework
            </h1>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section class="content">
        <div class="container-fluid">

            <!-- SEARCH CARD -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-search mr-2"></i> Search Homework
                    </h3>
                </div>

                <form method="get" action="">
                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">Student First Name</label>
                                <input type="text" class="form-control"
                                       name="first_name"
                                       value="{{ Request::get('first_name') }}"
                                       placeholder="First Name">
                            </div>

                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">Student Last Name</label>
                                <input type="text" class="form-control"
                                       name="last_name"
                                       value="{{ Request::get('last_name') }}"
                                       placeholder="Last Name">
                            </div>

                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">From Created Date</label>
                                <input type="date" class="form-control"
                                       name="from_created_date"
                                       value="{{ Request::get('from_created_date') }}">
                            </div>

                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">To Created Date</label>
                                <input type="date" class="form-control"
                                       name="to_created_date"
                                       value="{{ Request::get('to_created_date') }}">
                            </div>

                            <div class="col-md-2 col-12 mb-2 d-flex align-items-end">
                                <button class="btn btn-primary mr-2" type="submit">
                                    <i class="fas fa-search"></i> Search
                                </button>

                                <a href="{{ url('admin/homework/homework/submitted/'.$homework_id) }}"
                                   class="btn btn-secondary">
                                    <i class="fas fa-undo"></i> Clear
                                </a>
                            </div>

                        </div>
                    </div>
                </form>
            </div>

            @include('_message')

            <!-- HOMEWORK TABLE -->
            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">
                        <i class="fas fa-file-alt"></i> Homework Submissions
                    </h3>
                </div>

                <div class="card-body p-0 tableFixHead">
                    <table class="table table-striped table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Student Name</th>
                                <th>Document</th>
                                <th>Description</th>
                                <th>Created Date</th>
                                <th>AI Score</th>
                                <th width="220">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                        @forelse($getRecord as $value)
                            <tr>
                                <td>{{ $value->id }}</td>
                                <td>{{ $value->first_name }} {{ $value->last_name }}</td>

                                <td>
                                    @if(!empty($value->getDocument()))
                                        <a href="{{ $value->getDocument() }}"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    @endif
                                </td>

                                <td>{!! $value->description !!}</td>
                                <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>

                                <td>
                                    @if($value->ai_graded)
                                        <span class="badge badge-success">
                                            {{ $value->final_score ?? $value->ai_score }}/100
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">
                                            Not graded
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @if(!$value->ai_graded)
                                        <a href="{{ url('admin/homework/ai-grade/'.$value->id) }}"
                                           class="btn btn-warning btn-sm action-btn"
                                           onclick="return confirm('Run AI grading for this submission?')">
                                            <i class="fas fa-robot"></i> AI Grade
                                        </a>
                                    @else
                                        <div class="action-inline">

                                            <a href="{{ url('admin/homework/ai-grade-view/'.$value->id) }}"
                                               class="btn btn-info btn-sm action-btn">
                                                <i class="fas fa-eye"></i> View AI
                                            </a>

                                            <form method="POST"
                                                  action="{{ url('admin/homework/delete-ai-grade/'.$value->id) }}"
                                                  onsubmit="return confirm('Delete AI grade? This cannot be undone.')">
                                                @csrf
                                                <button class="btn btn-danger btn-sm action-btn">
                                                    <i class="fas fa-trash"></i> Delete AI
                                                </button>
                                            </form>

                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    No homework submissions found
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
