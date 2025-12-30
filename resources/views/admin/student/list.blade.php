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
                <i class="fas fa-user-graduate"></i>
                Student List
                <span class="text-muted">(Total: {{ $getRecord->total() }})</span>
            </h1>

            <a href="{{ url('admin/student/add') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Student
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
                        <i class="fas fa-search mr-2"></i> Search Student
                    </h3>
                </div>

                <form method="get" action="">
                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-2 col-6 mb-2">
                                <label class="font-weight-bold">First Name</label>
                                <input type="text" name="name" value="{{ Request::get('name') }}" class="form-control" placeholder="First Name">
                            </div>

                            <div class="col-md-2 col-6 mb-2">
                                <label class="font-weight-bold">Last Name</label>
                                <input type="text" name="last_name" value="{{ Request::get('last_name') }}" class="form-control" placeholder="Last Name">
                            </div>

                            <div class="col-md-2 col-6 mb-2">
                                <label class="font-weight-bold">Email</label>
                                <input type="text" name="email" value="{{ Request::get('email') }}" class="form-control" placeholder="Email">
                            </div>

                            <div class="col-md-2 col-6 mb-2">
                                <label class="font-weight-bold">Admission No</label>
                                <input type="text" name="admission_number" value="{{ Request::get('admission_number') }}" class="form-control" placeholder="Admission Number">
                            </div>

                            <div class="col-md-2 col-6 mb-2">
                                <label class="font-weight-bold">Roll Number</label>
                                <input type="text" name="roll_number" value="{{ Request::get('roll_number') }}" class="form-control" placeholder="Roll Number">
                            </div>

                            <div class="col-md-2 col-6 mb-2">
                                <label class="font-weight-bold">Class</label>
                                <input type="text" name="class_name" value="{{ Request::get('class_name') }}" class="form-control" placeholder="Class">
                            </div>

                            <div class="col-md-2 col-6 mb-2">
                                <label class="font-weight-bold">Gender</label>
                                <select class="form-control" name="gender">
                                    <option value="">Select</option>
                                    <option value="Male"   {{ Request::get('gender')=='Male'?'selected':'' }}>Male</option>
                                    <option value="Female" {{ Request::get('gender')=='Female'?'selected':'' }}>Female</option>
                                    <option value="Other"  {{ Request::get('gender')=='Other'?'selected':'' }}>Other</option>
                                </select>
                            </div>

                            <div class="col-md-2 col-6 mb-2">
                                <label class="font-weight-bold">Mobile</label>
                                <input type="text" name="mobile_number" value="{{ Request::get('mobile_number') }}" class="form-control" placeholder="Mobile">
                            </div>

                            <div class="col-md-2 col-6 mb-2">
                                <label class="font-weight-bold">Status</label>
                                <select class="form-control" name="status">
                                    <option value="">Select</option>
                                    <option value="0" {{ Request::get('status')=='0'?'selected':'' }}>Active</option>
                                    <option value="1" {{ Request::get('status')=='1'?'selected':'' }}>Inactive</option>
                                </select>
                            </div>

                            <div class="col-md-2 col-6 mb-2">
                                <label class="font-weight-bold">Admission Date</label>
                                <input type="date" name="admission_date" value="{{ Request::get('admission_date') }}" class="form-control">
                            </div>

                            <div class="col-md-2 col-6 mb-2">
                                <label class="font-weight-bold">Created Date</label>
                                <input type="date" name="date" value="{{ Request::get('date') }}" class="form-control">
                            </div>

                            <div class="col-md-2 col-12 mb-2 d-flex align-items-end">
                                <button class="btn btn-primary mr-2" type="submit">
                                    <i class="fas fa-search"></i> Search
                                </button>
                                <a href="{{ url('admin/student/list') }}" class="btn btn-secondary">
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
                        <i class="fas fa-user-graduate"></i> Student List
                    </h3>
                </div>

                <div class="card-body p-0 tableFixHead">
                    <table class="table table-striped table-bordered mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Profile</th>
                                <th>Name</th>
                                <th>Parent</th>
                                <th>Email</th>
                                <th>Admission No</th>
                                <th>Roll No</th>
                                <th>Class</th>
                                <th>Gender</th>
                                <th>Date of Birth</th>
                                <th>Mobile</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($getRecord as $value)
                                <tr>
                                    <td>{{ $getRecord->firstItem() + $loop->index }}</td>

                                    <td>
                                        @if ($value->getProfile())
                                            <img src="{{ $value->getProfile() }}" style="height:50px;width:50px;border-radius:50%;">
                                        @endif
                                    </td>

                                    <td>{{ $value->name }} {{ $value->last_name }}</td>
                                    <td>{{ $value->parent_name }} {{ $value->parent_last_name }}</td>
                                    <td>{{ $value->email }}</td>
                                    <td>{{ $value->admission_number }}</td>
                                    <td>{{ $value->roll_number }}</td>
                                    <td>{{ $value->class_name }}</td>
                                    <td>{{ $value->gender }}</td>

                                    <td>
                                        @if ($value->date_of_birth)
                                            {{ date('d-m-Y', strtotime($value->date_of_birth)) }}
                                        @endif
                                    </td>

                                    <td>{{ $value->mobile_number }}</td>
                                    <td>{{ $value->status == 0 ? 'Active' : 'Inactive' }}</td>
                                    <td>{{ date('d-m-Y H:i A', strtotime($value->created_at)) }}</td>

                                    <td style="min-width:140px;">
                                        <a href="{{ url('admin/student/edit/' . $value->id) }}"
                                           class="btn btn-sm btn-primary">Edit</a>

                                        <a href="{{ url('admin/student/delete/' . $value->id) }}"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Delete student?')">Delete</a>

                                        <a href="{{ url('chat?receiver_id=' . base64_encode($value->id)) }}"
                                           class="btn btn-sm btn-success">Message</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>

                    <div class="p-2 float-right">
                        {{ $getRecord->appends(Request::except('page'))->links() }}
                    </div>
                </div>
            </div>

            <!-- MOBILE VIEW -->
            <div class="col-12 d-block d-md-none">

                @foreach($getRecord as $value)
                    <div class="mobile-card">

                        <div class="label">Student Name</div>
                        <div class="value">{{ $value->name }} {{ $value->last_name }}</div>

                        <div class="label">Parent</div>
                        <div class="value">{{ $value->parent_name }} {{ $value->parent_last_name }}</div>

                        <div class="label">Class</div>
                        <div class="value">{{ $value->class_name }}</div>

                        <div class="label">Email</div>
                        <div class="value">{{ $value->email }}</div>

                        <div class="label">Mobile</div>
                        <div class="value">{{ $value->mobile_number }}</div>

                        <div class="label">Admission No</div>
                        <div class="value">{{ $value->admission_number }}</div>

                        <div class="label">Roll Number</div>
                        <div class="value">{{ $value->roll_number }}</div>

                        <div class="label">Status</div>
                        <div class="value">{{ $value->status == 0 ? 'Active' : 'Inactive' }}</div>

                       <div class="mobile-actions">
                            <a href="{{url('admin/student/edit/'.$value->id)}}"
                            class="btn btn-sm btn-outline-primary me-3 mb-3">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <a href="{{url('admin/student/delete/'.$value->id)}}"
                            onclick="return confirm('Delete Student?')"
                            class="btn btn-sm btn-outline-danger me-3 mb-3">
                                <i class="fas fa-trash"></i> Delete
                            </a>

                            <a href="{{ url('chat?receiver_id=' . base64_encode($value->id)) }}"
                            class="btn btn-sm btn-outline-success mb-3">
                                <i class="fas fa-comments"></i> Message
                            </a>

                        </div>

                    </div>
                @endforeach

            </div>

        </div>
    </section>

</div>

@endsection
