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

    .thumb-img { height:70px; width:120px; object-fit:cover; border-radius:6px; }
    .thumb-bg { height:70px; width:160px; object-fit:cover; border-radius:6px; }
</style>

<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <h1 class="mb-2">
                <i class="fas fa-images"></i> Slide List
                <span class="text-muted">(Total: {{$getRecord->total()}})</span>
            </h1>

            <a href="{{url('admin/slide/add')}}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Slide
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
                            <h3 class="card-title">
                                <i class="fas fa-search mr-2"></i> Search Slides
                            </h3>
                        </div>

                        <form method="get" action="">
                            <div class="card-body">

                                <div class="row">
                                    <div class="col-md-3 col-6 mb-2">
                                        <label class="font-weight-bold">Title / Name</label>
                                        <input type="text" name="name" class="form-control"
                                               value="{{ Request::get('name') }}" placeholder="Title or Name">
                                    </div>

                                    <div class="col-md-3 col-6 mb-2">
                                        <label class="font-weight-bold">Created Date</label>
                                        <input type="date" name="date" class="form-control"
                                               value="{{ Request::get('date') }}">
                                    </div>

                                    <div class="col-md-3 col-6 mb-2">
                                        <label class="font-weight-bold">Has Foreground Image</label>
                                        <select class="form-control" name="has_image">
                                            <option value="">Any</option>
                                            <option value="1" {{ Request::get('has_image')=='1'?'selected':'' }}>Yes</option>
                                            <option value="0" {{ Request::get('has_image')=='0'?'selected':'' }}>No</option>
                                        </select>
                                    </div>

                                    <div class="col-md-3 col-6 mb-2 d-flex align-items-end">
                                        <button class="btn btn-primary mr-2" type="submit">
                                            <i class="fas fa-search"></i> Search
                                        </button>

                                        <a href="{{ url('admin/slide/list') }}" class="btn btn-secondary">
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
                            <h3 class="card-title">
                                <i class="fas fa-images"></i> Slide List
                            </h3>
                        </div>

                        <div class="card-body p-0 tableFixHead">

                            <table class="table table-striped table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th style="width:170px;">Background</th>
                                        <th style="width:140px;">Image</th>
                                        <th>Link</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($getRecord as $value)
                                        <tr>
                                            <td>{{ $getRecord->firstItem() + $loop->index }}</td>
                                            <td style="max-width:220px;">{{ $value->name }}<br>
                                                <small class="text-muted">{{ $value->button_text }}</small>
                                            </td>
                                            <td>
                                                <div class="desc-box">{{ \Illuminate\Support\Str::limit($value->description, 200) }}</div>
                                            </td>
                                            <td>
                                                @if ($value->background_image)
                                                    <img src="{{ url('upload/slider/'.$value->background_image) }}" class="thumb-bg" alt="background">
                                                @endif
                                            </td>
                                            <td>
                                                @if ($value->image)
                                                    <img src="{{ url('upload/slider/'.$value->image) }}" class="thumb-img" alt="image">
                                                @endif
                                            </td>
                                            <td>
                                                @if($value->link)
                                                    <a href="{{ $value->link }}" target="_blank">{{ \Illuminate\Support\Str::limit($value->link,40) }}</a>
                                                @endif
                                            </td>

                                            <td>{{ optional($value->created_at)->format('d-m-Y H:i A') }}</td>

                                            <td>
                                                <a href="{{url('admin/slide/edit/'.$value->id)}}" class="btn btn-sm btn-primary">Edit</a>

                                                <a href="{{url('admin/slide/delete/'.$value->id)}}"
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

                </div>

                <!-- MOBILE CARD VIEW -->
                <div class="col-12 d-block d-md-none">

                    @foreach($getRecord as $value)
                        <div class="mobile-card">

                            <div class="label">Title</div>
                            <div class="value">{{ $value->name }}</div>

                            <div class="label">Description</div>
                            <div class="value">{{ \Illuminate\Support\Str::limit($value->description,120) }}</div>

                            <div class="label">Background</div>
                            <div class="value">
                                @if ($value->background_image)
                                    <img src="{{ url('upload/slider/'.$value->background_image) }}" style="width:100%;border-radius:6px;">
                                @endif
                            </div>

                            <div class="label">Image</div>
                            <div class="value">
                                @if ($value->image)
                                    <img src="{{ url('upload/slider/'.$value->image) }}" style="width:120px;border-radius:6px;">
                                @endif
                            </div>

                            <div class="label">Link</div>
                            <div class="value">{{ $value->link ? \Illuminate\Support\Str::limit($value->link,60) : '-' }}</div>

                            <div class="label">Created</div>
                            <div class="value">{{ optional($value->created_at)->format('d-m-Y H:i A') }}</div>

                            <div class="mobile-actions">

                                <a href="{{url('admin/slide/edit/'.$value->id)}}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <a href="{{url('admin/slide/delete/'.$value->id)}}" onclick="return confirm('Are you sure?')" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i> Delete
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
