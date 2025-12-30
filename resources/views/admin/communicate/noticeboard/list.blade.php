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
        .card-body { padding:10px!important; }
    }
</style>

<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid d-flex justify-content-between align-items-center">

            <h1 class="mb-2">
                <i class="fas fa-bullhorn"></i> Notice Board
            </h1>

            <a href="{{ url('admin/communicate/notice_board/add') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Notice
            </a>

        </div>
    </section>

    <!-- MAIN SECTION -->
    <section class="content">
        <div class="container-fluid">

            <!-- SEARCH BOX -->
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-search mr-2"></i> Search Notice Board
                    </h3>
                </div>

                <form method="get" action="">
                    <div class="card-body">
                        <div class="row">

                            <!-- Title -->
                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">Title</label>
                                <input type="text" name="title" class="form-control"
                                       value="{{ Request::get('title') }}" placeholder="Title">
                            </div>

                            <!-- Notice Date From -->
                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">Notice Date From</label>
                                <input type="date" name="notice_date_from" class="form-control"
                                       value="{{ Request::get('notice_date_from') }}">
                            </div>

                            <!-- Notice Date To -->
                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">Notice Date To</label>
                                <input type="date" name="notice_date_to" class="form-control"
                                       value="{{ Request::get('notice_date_to') }}">
                            </div>

                            <!-- Publish Date From -->
                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">Publish Date From</label>
                                <input type="date" name="publish_date_from" class="form-control"
                                       value="{{ Request::get('publish_date_from') }}">
                            </div>

                            <!-- Publish Date To -->
                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">Publish Date To</label>
                                <input type="date" name="publish_date_to" class="form-control"
                                       value="{{ Request::get('publish_date_to') }}">
                            </div>

                            <!-- Message To -->
                            <div class="col-md-2 col-12 mb-2">
                                <label class="font-weight-bold">Message To</label>
                                <select class="form-control" name="message_to">
                                    <option value="">Select</option>
                                    <option value="2" {{ Request::get('message_to') == '2' ? 'selected' : '' }}>Teacher</option>
                                    <option value="3" {{ Request::get('message_to') == '3' ? 'selected' : '' }}>Student</option>
                                    <option value="4" {{ Request::get('message_to') == '4' ? 'selected' : '' }}>Parent</option>
                                </select>
                            </div>

                            <!-- Buttons -->
                            <div class="col-md-3 col-12 mb-2 d-flex align-items-end">
                                <button class="btn btn-primary mr-2">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <a href="{{ url('admin/communicate/notice_board/list') }}" class="btn btn-secondary">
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
                    <h3 class="card-title"><i class="fas fa-list"></i> Notice Board</h3>
                </div>

                <div class="card-body p-0 tableFixHead">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Table Image</th>
                                <th>Event Image</th>
                                <th>Title</th>
                                <th>Notice Date</th>
                                <th>Publish Date</th>
                                <th>Message To</th>
                                <th>Created By</th>
                                <th>Created Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($getRecord as $value)
                                <tr>
                                    <td>{{ $getRecord->firstItem() + $loop->index }}</td>
                                    <td>
                                        @if(!empty($value->getTableImage()))
                                            <img src="{{ $value->getTableImage() }}"
                                                style="height:50px;width:50px;border-radius:6px;object-fit:cover;">
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>

                                    <!-- EVENT IMAGE -->
                                    <td>
                                        @if(!empty($value->getEventImage()))
                                            <img src="{{ $value->getEventImage() }}"
                                                style="height:50px;width:80px;border-radius:6px;object-fit:cover;">
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>{{ $value->title }}</td>
                                    <td>{{ date('d-m-Y', strtotime($value->notice_date)) }}</td>
                                    <td>{{ date('d-m-Y', strtotime($value->publish_date)) }}</td>

                                    <td>
                                        @foreach ($value->getMessage as $msg)
                                            <div>
                                                @if ($msg->message_to == 2) Teacher @endif
                                                @if ($msg->message_to == 3) Student @endif
                                                @if ($msg->message_to == 4) Parent  @endif
                                            </div>
                                        @endforeach
                                    </td>

                                    <td>{{ $value->created_by_name }}</td>
                                    <td>{{ date('d-m-Y', strtotime($value->created_at)) }}</td>

                                    <td>
                                        <a href="{{ url('admin/communicate/notice_board/edit/' . $value->id) }}"
                                           class="btn btn-sm btn-primary">
                                           <i class="fas fa-edit"></i>Edit
                                        </a>

                                        <a href="{{ url('admin/communicate/notice_board/delete/' . $value->id) }}"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Are you sure?')">
                                           <i class="fas fa-trash"></i>Delete
                                        </a>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-danger">Record not found</td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>

                    <div class="p-2 float-right">
                        {!! $getRecord->appends(Request::except('page'))->links() !!}
                    </div>
                </div>
            </div>

            <!-- MOBILE VIEW -->
            <div class="d-block d-md-none">

                @forelse ($getRecord as $value)
                    <div class="mobile-card">

                        <div class="label">Title</div>
                        <div class="value">{{ $value->title }}</div>

                        @if(!empty($value->getEventImage()))
                            <div class="mb-2">
                                <img src="{{ $value->getEventImage() }}"
                                    style="width:100%;max-height:160px;object-fit:cover;border-radius:10px;">
                            </div>
                        @endif

                        @if(!empty($value->getTableImage()))
                            <div class="mb-2">
                                <img src="{{ $value->getTableImage() }}"
                                    style="width:80px;height:80px;object-fit:cover;border-radius:8px;">
                            </div>
                        @endif

                        <div class="label">Notice Date</div>
                        <div class="value">{{ date('d-m-Y', strtotime($value->notice_date)) }}</div>

                        <div class="label">Publish Date</div>
                        <div class="value">{{ date('d-m-Y', strtotime($value->publish_date)) }}</div>

                        <div class="label">Message To</div>
                        <div class="value">
                            @foreach ($value->getMessage as $msg)
                                @if ($msg->message_to == 2) Teacher <br>
                                @elseif ($msg->message_to == 3) Student <br>
                                @else Parent <br>
                                @endif
                            @endforeach
                        </div>

                        <div class="label">Created By</div>
                        <div class="value">{{ $value->created_by_name }}</div>

                        <div class="label">Created Date</div>
                        <div class="value">{{ date('d-m-Y', strtotime($value->created_at)) }}</div>

                        <div class="mt-2">
                            <a href="{{ url('admin/communicate/notice_board/edit/' . $value->id) }}"
                               class="btn btn-sm btn-outline-primary">
                               <i class="fas fa-edit"></i> Edit
                            </a>

                            <a href="{{ url('admin/communicate/notice_board/delete/' . $value->id) }}"
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('Are you sure?')">
                               <i class="fas fa-trash"></i> Delete
                            </a>
                        </div>

                    </div>
                @empty
                    <div class="mobile-card text-center text-danger">
                        No records found
                    </div>
                @endforelse

            </div>

        </div>
    </section>

</div>

@endsection
