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
            <h1 class="mb-2">
                <i class="fas fa-chalkboard-teacher"></i> Teacher List
                <span class="text-muted">(Total: {{$getRecord->total()}})</span>
            </h1>
            <a href="{{url('admin/teacher/add')}}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Teacher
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
                                <i class="fas fa-search mr-2"></i> Search Teacher
                            </h3>
                        </div>

                        <form method="get" action="">
                            <div class="card-body">
                                <div class="row">

                                    <div class="col-md-2 col-6 mb-2">
                                        <label class="font-weight-bold">First Name</label>
                                        <input type="text" name="name" class="form-control"
                                               value="{{ Request::get('name') }}" placeholder="First Name">
                                    </div>

                                    <div class="col-md-2 col-6 mb-2">
                                        <label class="font-weight-bold">Last Name</label>
                                        <input type="text" name="last_name" class="form-control"
                                               value="{{ Request::get('last_name') }}" placeholder="Last Name">
                                    </div>

                                    <div class="col-md-2 col-6 mb-2">
                                        <label class="font-weight-bold">Email</label>
                                        <input type="text" name="email" class="form-control"
                                               value="{{ Request::get('email') }}" placeholder="Email">
                                    </div>

                                    <div class="col-md-2 col-6 mb-2">
                                        <label class="font-weight-bold">Gender</label>
                                        <select class="form-control" name="gender">
                                            <option value="">Select Gender</option>
                                            <option value="Male" {{ Request::get('gender')=='Male'?'selected':'' }}>Male</option>
                                            <option value="Female" {{ Request::get('gender')=='Female'?'selected':'' }}>Female</option>
                                            <option value="Other" {{ Request::get('gender')=='Other'?'selected':'' }}>Other</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2 col-6 mb-2">
                                        <label class="font-weight-bold">Marital Status</label>
                                        <input type="text" name="marital_status" class="form-control"
                                               value="{{ Request::get('marital_status') }}" placeholder="Marital Status">
                                    </div>

                                    <div class="col-md-2 col-6 mb-2">
                                        <label class="font-weight-bold">Current Address</label>
                                        <input type="text" name="address" class="form-control"
                                               value="{{ Request::get('address') }}" placeholder="Address">
                                    </div>

                                    <div class="col-md-2 col-6 mb-2">
                                        <label class="font-weight-bold">Mobile Number</label>
                                        <input type="text" name="mobile_number" class="form-control"
                                               value="{{ Request::get('mobile_number') }}" placeholder="Mobile Number">
                                    </div>

                                    <div class="col-md-2 col-6 mb-2">
                                        <label class="font-weight-bold">Status</label>
                                        <select class="form-control" name="status">
                                            <option value="">Select Status</option>
                                            <option value="0" {{ Request::get('status')=='0'?'selected':'' }}>Active</option>
                                            <option value="1" {{ Request::get('status')=='1'?'selected':'' }}>Inactive</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2 col-6 mb-2">
                                        <label class="font-weight-bold">Date of Joining</label>
                                        <input type="date" name="admission_date" class="form-control"
                                               value="{{ Request::get('admission_date') }}">
                                    </div>

                                    <div class="col-md-2 col-6 mb-2">
                                        <label class="font-weight-bold">Created Date</label>
                                        <input type="date" name="date" class="form-control"
                                               value="{{ Request::get('date') }}">
                                    </div>

                                    <div class="col-md-2 col-12 mb-2 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary mr-2">
                                            <i class="fas fa-search"></i> Search
                                        </button>
                                        <a href="{{ url('admin/teacher/list') }}" class="btn btn-secondary">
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
                                <i class="fas fa-chalkboard-teacher"></i> Teacher List
                            </h3>
                        </div>

                        <div class="card-body p-0 tableFixHead">
                            <table class="table table-striped table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Profile</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Gender</th>
                                        <th>Date of Birth</th>
                                        <th>Joining Date</th>
                                        <th>Mobile</th>
                                        <th>Address</th>
                                        <th>Qualification</th>
                                        <th>Experience</th>
                                        <th>Status</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($getRecord as $value)
                                        <tr>
                                            <td>{{ $getRecord->firstItem() + $loop->index }}</td>

                                            <td>
                                                @if (!empty($value->getProfile()))
                                                    <img src="{{ $value->getProfile() }}"
                                                         style="height:50px;width:50px;border-radius:50%;">
                                                @endif
                                            </td>

                                            <td>{{ $value->name }} {{ $value->last_name }}</td>
                                            <td>{{ $value->email }}</td>
                                            <td>{{ $value->gender }}</td>

                                            <td>
                                                @if($value->date_of_birth)
                                                    {{ date('d-m-Y', strtotime($value->date_of_birth)) }}
                                                @endif
                                            </td>

                                            <td>
                                                @if($value->admission_date)
                                                    {{ date('d-m-Y', strtotime($value->admission_date)) }}
                                                @endif
                                            </td>

                                            <td>{{ $value->mobile_number }}</td>
                                            <td>{{ $value->address }}</td>
                                            <td>{{ $value->qualification }}</td>
                                            <td>{{ $value->work_experience }}</td>

                                            <td>{{ $value->status == 0 ? 'Active' : 'Inactive' }}</td>

                                            <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>

                                            <td>
                                                <a href="{{url('admin/teacher/edit/' .$value->id)}}"
                                                   class="btn btn-sm btn-primary">Edit</a>

                                                <a href="{{url('admin/teacher/delete/' .$value->id)}}"
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Are you sure?')">Delete</a>

                                                <a href="{{ url('chat?receiver_id=' . base64_encode($value->id)) }}"
                                                   class="btn btn-sm btn-success">Message</a>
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

                <!-- MOBILE LIST -->
                <div class="col-12 d-block d-md-none">
                    @foreach($getRecord as $value)
                        <div class="mobile-card">

                            <div class="label">Name</div>
                            <div class="value">{{ $value->name }} {{ $value->last_name }}</div>

                            <div class="label">Email</div>
                            <div class="value">{{ $value->email }}</div>

                            <div class="label">Mobile</div>
                            <div class="value">{{ $value->mobile_number }}</div>

                            <div class="label">Gender</div>
                            <div class="value">{{ $value->gender }}</div>

                            <div class="label">Address</div>
                            <div class="value">{{ $value->address }}</div>

                            <div class="mobile-actions mt-2">
                                <a href="{{url('admin/teacher/edit/' .$value->id)}}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <a href="{{url('admin/teacher/delete/' .$value->id)}}"
                                   onclick="return confirm('Are you sure?')"
                                   class="btn btn-sm btn-outline-danger">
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
