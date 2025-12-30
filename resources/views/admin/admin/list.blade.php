@extends('layouts.app')
@section('content')

<style>
    .desc-box {
        max-width: 100%;
        max-height: 80px;
        overflow-y: auto;
        white-space: normal;
        word-break: break-word;
        padding: 6px;
        border-radius: 6px;
        background: #f8f9fa;
    }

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
        margin-top: 8px;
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
            <h1 class="mb-2">👤 Admin List <span class="text-muted">(Total: {{$getRecord->total()}})</span></h1>
            <a href="{{url('admin/admin/add')}}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Admin
            </a>
        </div>
    </section>

    <!-- CONTENT -->
    <section class="content">
        <div class="container-fluid">

            <!-- SEARCH BOX -->
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-primary text-white">
                            <h3 class="card-title"><i class="fas fa-search mr-2"></i> Search Admin</h3>
                        </div>

                        <form method="get" action="">
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">Name</label>
                                        <input type="text" class="form-control" name="name"
                                               value="{{ Request::get('name') }}" placeholder="Name">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">Email</label>
                                        <input type="text" class="form-control" name="email"
                                               value="{{ Request::get('email') }}" placeholder="Email">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2">
                                        <label class="font-weight-bold">Date</label>
                                        <input type="date" class="form-control" name="date"
                                               value="{{ Request::get('date') }}">
                                    </div>

                                    <div class="col-12 col-sm-6 col-md-3 mb-2 d-flex align-items-end">
                                        <button class="btn btn-primary mr-2" type="submit">
                                            <i class="fas fa-search"></i> Search
                                        </button>
                                        <a href="{{url('admin/admin/list')}}" class="btn btn-secondary">
                                            <i class="fas fa-undo"></i> Clear
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @include('_message')

            <!-- DESKTOP TABLE -->
            <div class="row">
                <div class="col-12 d-none d-md-block">
                    <div class="card shadow-sm">
                        <div class="card-header bg-info text-white">
                            <h3 class="card-title"><i class="fas fa-list"></i> Admin List</h3>
                        </div>

                        <div class="card-body p-0 tableFixHead">
                            <table class="table table-striped table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Profile</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($getRecord as $value)
                                        <tr>
                                            <td>{{ $getRecord->firstItem() + $loop->index }}</td>

                                            <td>
                                                @if (!empty($value->getProfileDirect()))
                                                    <img src="{{ $value->getProfileDirect() }}"
                                                         style="height: 50px; width: 50px; border-radius: 50px;">
                                                @endif
                                            </td>

                                            <td>{{ $value->name }}</td>
                                            <td>{{ $value->email }}</td>
                                            <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>

                                            <td>
                                                <a href="{{url('admin/admin/edit/' .$value->id)}}"
                                                   class="btn btn-sm btn-primary">Edit</a>

                                                <a href="{{url('admin/admin/delete/' .$value->id)}}"
                                                   class="btn btn-sm btn-danger">Delete</a>

                                                <a href="{{ url('chat?receiver_id=' . base64_encode($value->id)) }}"
                                                   class="btn btn-sm btn-success">Send Message</a>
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
                </div>

                <!-- MOBILE CARD LIST -->
                <div class="col-12 d-block d-md-none">
                    @foreach($getRecord as $value)
                        <div class="mobile-card">

                            <div class="d-flex justify-content-between">
                                <div>
                                    <div class="label">ID</div>
                                    <div class="value">{{ $value->id }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="label">Created</div>
                                    <div class="value">{{ date('d-m-Y', strtotime($value->created_at)) }}</div>
                                </div>
                            </div>

                            <div class="label">Profile</div>
                            <div class="value">
                                @if (!empty($value->getProfileDirect()))
                                    <img src="{{ $value->getProfileDirect() }}" style="height:60px;width:60px;border-radius:50%;">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </div>

                            <div class="label">Name</div>
                            <div class="value">{{ $value->name }}</div>

                            <div class="label">Email</div>
                            <div class="value">{{ $value->email }}</div>

                            <div class="mobile-actions">
                                <a href="{{url('admin/admin/edit/' .$value->id)}}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <a href="{{url('admin/admin/delete/' .$value->id)}}"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i> Delete
                                </a>

                                <a href="{{ url('chat?receiver_id=' . base64_encode($value->id)) }}"
                                   class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-comments"></i> Message
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </section>
</div>

@endsection
