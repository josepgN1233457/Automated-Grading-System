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
        font-size: 0.85rem;
        color: #1b4965;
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
        margin-top: 6px;
    }

    @media (max-width: 767.98px) {
        .card-body { padding: 10px !important; }
        .table th, .table td { white-space: nowrap; font-size: 14px; }
    }
</style>

<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1 class="mb-2">📋 Rubric List</h1>
            <a href="{{ url('admin/rubric/add') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Rubric
            </a>
        </div>
    </section>

    <!-- CONTENT -->
    <section class="content">
        <div class="container-fluid">

            <!-- DESKTOP TABLE -->
            <div class="row d-none d-md-block">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h3 class="card-title">
                                <i class="fas fa-list mr-1"></i> Rubric Records
                            </h3>
                        </div>

                        <div class="card-body p-0 tableFixHead">
                            <table class="table table-striped table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Rubric Name</th>
                                        <th width="180">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($rubrics as $index => $r)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $r->name }}</td>
                                            <td>
                                                <a href="{{ url('admin/rubric/edit/'.$r->id) }}"
                                                   class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>

                                                <a href="{{ url('admin/rubric/delete/'.$r->id) }}"
                                                   onclick="return confirm('Delete rubric?')"
                                                   class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Delete
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">
                                                <i>No rubric found</i>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>

            <!-- MOBILE CARDS -->
            <div class="row d-block d-md-none">
                <div class="col-12">
                    @forelse($rubrics as $r)
                        <div class="mobile-card">
                            <div class="label">Rubric Name</div>
                            <div class="value">{{ $r->name }}</div>

                            <div class="mobile-actions">
                                <a href="{{ url('admin/rubric/edit/'.$r->id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <a href="{{ url('admin/rubric/delete/'.$r->id) }}"
                                   onclick="return confirm('Delete rubric?')"
                                   class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="mobile-card text-center text-muted">
                            No rubric found
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </section>
</div>
@endsection
