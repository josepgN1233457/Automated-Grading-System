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

    .mobile-card {
        background: #eef7ff;
        border-radius: 12px;
        padding: 12px;
        margin-bottom: 12px;
        box-shadow: 0 6px 18px rgba(12,56,100,0.06);
        border-left: 4px solid #bfe3ff;
    }
    .mobile-card .label {
        font-weight: 600;
        color: #1b4965;
        font-size: 0.85rem;
        margin-top: 6px;
    }
    .mobile-card .value {
        font-size: 0.98rem;
        margin-bottom: 6px;
    }
    .mobile-actions .btn {
        font-size: 0.82rem;
        padding: .35rem .6rem;
        margin-right: 6px;
        margin-top: 8px;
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
                <i class="fas fa-file-alt"></i>
                Exam List
                <span class="text-muted">(Total: {{ $getRecord->total() }})</span>
            </h1>

            <a href="{{ url('admin/examination/exam/add') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Exam
            </a>

        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section class="content">
        <div class="container-fluid">

            <!-- SEARCH BOX -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-search mr-2"></i> Search Exam
                    </h3>
                </div>

                <form method="get" action="">
                    <div class="card-body">

                        <div class="row">

                            <!-- Exam Name -->
                            <div class="col-md-3 col-12 mb-2">
                                <label class="font-weight-bold">Name</label>
                                <input type="text" name="name" value="{{ Request::get('name') }}"
                                       class="form-control" placeholder="Name">
                            </div>

                            <!-- Date -->
                            <div class="col-md-3 col-12 mb-2">
                                <label class="font-weight-bold">Created Date</label>
                                <input type="date" name="date" value="{{ Request::get('date') }}"
                                       class="form-control">
                            </div>

                            <!-- Buttons -->
                            <div class="col-md-3 col-12 mb-2 d-flex align-items-end">
                                <button class="btn btn-primary mr-2" type="submit">
                                    <i class="fas fa-search"></i> Search
                                </button>

                                <a href="{{ url('admin/examination/exam/list') }}" class="btn btn-secondary">
                                    <i class="fas fa-undo"></i> Clear
                                </a>
                            </div>

                        </div>

                    </div>
                </form>
            </div>

            @include('_message')

            <!-- DESKTOP TABLE -->
            <div class="card shadow-sm d-none d-md-block">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">
                        <i class="fas fa-file-alt"></i> Exam List
                    </h3>
                </div>

                <div class="card-body p-0 tableFixHead">

                    <table class="table table-striped table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Exam Name</th>
                                <th>Note</th>
                                <th>Created By</th>
                                <th>Created Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($getRecord as $value)
                                <tr>
                                    <td>{{ $getRecord->firstItem() + $loop->index }}</td>
                                    <td>{{ $value->name }}</td>
                                    <td>{{ $value->note }}</td>
                                    <td>{{ $value->created_name }}</td>
                                    <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>

                                    <td>
                                        <a href="{{ url('admin/examination/exam/edit/' . $value->id) }}"
                                           class="btn btn-sm btn-primary">Edit</a>

                                        <a href="{{ url('admin/examination/exam/delete/' . $value->id) }}"
                                           onclick="return confirm('Are you sure?')"
                                           class="btn btn-sm btn-danger">Delete</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>

                    <div class="p-2 float-right">
                        {!! $getRecord->appends(Request::except('page'))->links() !!}
                    </div>

                </div>
            </div>

            <!-- MOBILE CARDS -->
            <div class="col-12 d-block d-md-none">

                @foreach($getRecord as $value)
                    <div class="mobile-card">

                        <div class="label">Exam Name</div>
                        <div class="value">{{ $value->name }}</div>

                        <div class="label">Note</div>
                        <div class="value">{{ $value->note }}</div>

                        <div class="label">Created By</div>
                        <div class="value">{{ $value->created_name }}</div>

                        <div class="label">Created Date</div>
                        <div class="value">{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</div>

                        <div class="mobile-actions">

                            <a href="{{ url('admin/examination/exam/edit/' . $value->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <a href="{{ url('admin/examination/exam/delete/' . $value->id) }}"
                               onclick="return confirm('Are you sure?')"
                               class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i> Delete
                            </a>

                        </div>

                    </div>
                @endforeach

            </div>

        </div>
    </section>

</div>

@endsection
