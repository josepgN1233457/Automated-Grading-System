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
    }
    .mobile-card .value {
        font-size: 0.98rem;
        margin-bottom: 6px;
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
                <i class="fas fa-graduation-cap"></i> Marks Grade
            </h1>

            <a href="{{ url('admin/examination/marks_grade/add') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Marks Grade
            </a>

        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section class="content">
        <div class="container-fluid">

            @include('_message')

            <!-- DESKTOP TABLE -->
            <div class="card shadow-sm d-none d-md-block">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title">
                        <i class="fas fa-list"></i> Marks Grade List
                    </h3>
                </div>

                <div class="card-body p-0 tableFixHead">
                    <table class="table table-striped table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Grade Name</th>
                                <th>Percent From</th>
                                <th>Percent To</th>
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
                                    <td>{{ $value->percent_from }}%</td>
                                    <td>{{ $value->percent_to }}%</td>
                                    <td>{{ $value->created_name }}</td>
                                    <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>
                                    <td>
                                        <a href="{{ url('admin/examination/marks_grade/edit/' . $value->id) }}"
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <a href="{{ url('admin/examination/marks_grade/delete/' . $value->id) }}"
                                           onclick="return confirm('Are you sure?')"
                                           class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>

            <!-- MOBILE CARDS -->
            <div class="d-block d-md-none">
                @foreach($getRecord as $value)
                    <div class="mobile-card">

                        <div class="label">Grade Name</div>
                        <div class="value">{{ $value->name }}</div>

                        <div class="label">Percent From</div>
                        <div class="value">{{ $value->percent_from }}%</div>

                        <div class="label">Percent To</div>
                        <div class="value">{{ $value->percent_to }}%</div>

                        <div class="label">Created By</div>
                        <div class="value">{{ $value->created_name }}</div>

                        <div class="label">Created Date</div>
                        <div class="value">{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</div>

                        <div class="mt-2">
                            <a href="{{ url('admin/examination/marks_grade/edit/' . $value->id) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <a href="{{ url('admin/examination/marks_grade/delete/' . $value->id) }}"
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
