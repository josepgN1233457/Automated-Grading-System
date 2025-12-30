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
    font-size: .82rem;
    padding: .35rem .6rem;
    margin-top: 8px;
}

.desc-col {
    max-width: 300px;
    white-space: normal;
    word-break: break-word;
}

@media(max-width:768px){
    .card-body{ padding:10px!important; }
}
</style>

<div class="content-wrapper">

<!-- HEADER -->
<section class="content-header">
    <div class="container-fluid">
        <h1>
            <i class="fas fa-envelope-open-text"></i>
            Contact Reports
        </h1>
    </div>
</section>

<!-- MAIN CONTENT -->
<section class="content">
<div class="container-fluid">

<!-- SEARCH BOX -->
<div class="card shadow-sm mb-3">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title">
            <i class="fas fa-search mr-2"></i> Search Contact Reports
        </h3>
    </div>

    <form method="get" action="">
        <div class="card-body">
            <div class="row">

                <div class="col-md-3 col-12 mb-2">
                    <label class="font-weight-bold">Name</label>
                    <input type="text" name="name" value="{{ Request::get('name') }}" class="form-control">
                </div>

                <div class="col-md-3 col-12 mb-2">
                    <label class="font-weight-bold">Email</label>
                    <input type="text" name="email" value="{{ Request::get('email') }}" class="form-control">
                </div>

                <div class="col-md-2 col-12 mb-2">
                    <label class="font-weight-bold">Status</label>
                    <select name="status" class="form-control">
                        <option value="">All</option>
                        <option value="0" {{ Request::get('status') === '0' ? 'selected' : '' }}>Pending</option>
                        <option value="1" {{ Request::get('status') === '1' ? 'selected' : '' }}>Resolved</option>
                    </select>
                </div>

                <div class="col-md-2 col-12 mb-2">
                    <label class="font-weight-bold">Created Date</label>
                    <input type="date" name="date" value="{{ Request::get('date') }}" class="form-control">
                </div>

                <div class="col-md-2 col-12 mb-2 d-flex align-items-end">
                    <button class="btn btn-primary mr-2" type="submit">
                        <i class="fas fa-search"></i> Search
                    </button>

                    <a href="{{ url('admin/contact-messages') }}" class="btn btn-secondary">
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
    <div class="card-body p-0 tableFixHead">

        <table class="table table-striped table-bordered mb-0">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Class</th>
                    <th>Status</th>
                    <th>Created Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            @foreach($getRecord as $key => $msg)
                <tr>
                    <td>{{ $getRecord->firstItem() + $key }}</td>
                    <td>{{ $msg->name }}</td>
                    <td>{{ $msg->email }}</td>
                    <td>{{ $msg->phone }}</td>
                    <td>{{ $msg->class_name ?? 'N/A' }}</td>
                    <td>
                        @if($msg->status == 1)
                            <span class="badge badge-success">Resolved</span>
                        @else
                            <span class="badge badge-warning">Pending</span>
                        @endif
                    </td>
                    <td>{{ date('d-m-Y H:i A', strtotime($msg->created_at)) }}</td>
                    <td>
                        @if($msg->status == 0)
                            <a href="{{ url('admin/contact-messages/resolve/'.$msg->id) }}"
                               onclick="return confirm('Mark this report as resolved?')"
                               class="btn btn-sm btn-success">
                                Resolve
                            </a>
                        @else
                            —
                        @endif
                    </td>
                </tr>

                <tr>
                    <td colspan="8" class="desc-col">
                        <strong>Message:</strong><br>
                        {{ $msg->message }}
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

<!-- MOBILE CARD VIEW -->
<div class="d-block d-md-none">

@foreach($getRecord as $msg)
    <div class="mobile-card">

        <div class="label">Name</div>
        <div class="value">{{ $msg->name }}</div>

        <div class="label">Email</div>
        <div class="value">{{ $msg->email }}</div>

        <div class="label">Phone</div>
        <div class="value">{{ $msg->phone }}</div>

        <div class="label">Class</div>
        <div class="value">{{ $msg->class_name ?? 'N/A' }}</div>

        <div class="label">Status</div>
        <div class="value">{{ $msg->status == 1 ? 'Resolved' : 'Pending' }}</div>

        <div class="label">Created Date</div>
        <div class="value">{{ date('d-m-Y', strtotime($msg->created_at)) }}</div>

        <div class="label">Message</div>
        <div class="value">{{ $msg->message }}</div>

        @if($msg->status == 0)
        <div class="mobile-actions">
            <a href="{{ url('admin/contact-messages/resolve/'.$msg->id) }}"
               onclick="return confirm('Mark this report as resolved?')"
               class="btn btn-outline-success btn-sm">
                Resolve
            </a>
        </div>
        @endif

    </div>
@endforeach

</div>

</div>
</section>

</div>

@endsection
