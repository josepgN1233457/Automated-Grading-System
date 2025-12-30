@extends('layouts.app')
@section('content')

<style>
    .thumb-video { height:70px; width:120px; object-fit:cover; border-radius:6px; background:#000; }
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
</style>

<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1 class="mb-2">
                <i class="fas fa-video"></i> Video List
                <span class="text-muted">(Total: {{$getRecord->total()}})</span>
            </h1>

            <a href="{{url('admin/video/add')}}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Video
            </a>
        </div>
    </section>

    <!-- CONTENT -->
    <section class="content">
        <div class="container-fluid">

            <!-- SEARCH -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title"><i class="fas fa-search"></i> Search Videos</h3>
                </div>

                <form method="get">
                    <div class="card-body row">
                        <div class="col-md-3 col-6 mb-2">
                            <label>Title</label>
                            <input type="text" name="title" class="form-control" value="{{ Request::get('title') }}">
                        </div>

                        <div class="col-md-3 col-6 mb-2">
                            <label>Date</label>
                            <input type="date" name="date" class="form-control" value="{{ Request::get('date') }}">
                        </div>

                        <div class="col-md-3 col-6 mb-2 d-flex align-items-end">
                            <button class="btn btn-primary mr-2"><i class="fas fa-search"></i> Search</button>
                            <a href="{{ url('admin/video/list') }}" class="btn btn-secondary"><i class="fas fa-undo"></i> Clear</a>
                        </div>
                    </div>
                </form>
            </div>

            @include('_message')

            <!-- DESKTOP TABLE -->
            <div class="card shadow-sm d-none d-md-block">
                <div class="card-header bg-info text-white">
                    <h3 class="card-title"><i class="fas fa-video"></i> Video List</h3>
                </div>

                <div class="card-body p-0">
                    <table class="table table-bordered mb-0">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Preview</th>
                            <th>Created</th>
                            <th>Action</th>
                        </tr>
                        </thead>

                        <tbody>
                        @foreach($getRecord as $value)
                            <tr>
                                <td>{{ $getRecord->firstItem() + $loop->index }}</td>
                                <td>{{ $value->title }}</td>
                                <td>
                                    @if($value->video)
                                        <video src="{{ url('upload/video/'.$value->video) }}" class="thumb-video" controls muted></video>
                                    @endif
                                </td>
                                <td>{{ optional($value->created_at)->format('d-m-Y H:i A') }}</td>
                                <td>
                                    <a href="{{ url('admin/video/edit/'.$value->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <a href="{{ url('admin/video/delete/'.$value->id) }}" class="btn btn-sm btn-danger"
                                       onclick="return confirm('Delete this video?')">Delete</a>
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

            <!-- MOBILE -->
            <div class="d-block d-md-none mt-2">
                @foreach($getRecord as $value)
                    <div class="mobile-card">
                        <div class="label">Title</div>
                        <div class="value">{{ $value->title }}</div>

                        <div class="label">Preview</div>
                        <div class="value">
                            @if($value->video)
                                <video src="{{ url('upload/video/'.$value->video) }}" controls style="width:100%;border-radius:6px;"></video>
                            @endif
                        </div>

                        <div class="label">Created</div>
                        <div class="value">{{ optional($value->created_at)->format('d-m-Y H:i A') }}</div>

                        <div class="mobile-actions">
                            <a href="{{ url('admin/video/edit/'.$value->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="{{ url('admin/video/delete/'.$value->id) }}" class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Delete this video?')">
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
