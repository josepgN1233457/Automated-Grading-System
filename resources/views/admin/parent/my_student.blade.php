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
                <i class="fas fa-user-graduate"></i>
                Parent Student List
                <small class="text-muted">({{ $getParent->name }} {{ $getParent->last_name }})</small>
            </h1>

            <a href="{{ url('admin/parent/my-student/' . $parent_id) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>
    </section>

    <!-- CONTENT -->
    <section class="content">
        <div class="container-fluid">

            <!-- SEARCH BOX (styled to match Parent List design) -->
            <div class="row">
                <div class="col-12">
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
                                        <input type="text" name="name" class="form-control"
                                               value="{{ Request::get('name') }}" placeholder="FirstName">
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

                                    <div class="col-md-3 col-12 mb-2 d-flex align-items-end">
                                        <button class="btn btn-primary mr-2" type="submit">
                                            <i class="fas fa-search"></i> Search
                                        </button>

                                        <a href="{{ url('admin/parent/my-student/' . $parent_id) }}" class="btn btn-secondary">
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

            <!-- SEARCH RESULTS (if any) - styled like Parent List -->
            @if(!empty($getSearchStudent))
            <div class="row">
                <div class="col-12 d-none d-md-block">
                    <div class="card shadow-sm mb-3">
                        <div class="card-header bg-info text-white">
                            <h3 class="card-title">
                                <i class="fas fa-list"></i> Search Results
                            </h3>
                        </div>

                        <div class="card-body p-0 tableFixHead">
                            <table class="table table-striped table-bordered mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Profile Pic</th>
                                        <th>Student Name</th>
                                        <th>Email</th>
                                        <th>Parent Name</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($getSearchStudent as $value)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if (!empty($value->getProfile()))
                                                <img src="{{ $value->getProfile() }}" style="height:50px;width:50px;border-radius:50%;">
                                            @endif
                                        </td>
                                        <td>{{ $value->name }} {{ $value->last_name }}</td>
                                        <td>{{ $value->email }}</td>
                                        <td>{{ $value->parent_name }}</td>
                                        <td>{{ date('d-m-Y H:i A',strtotime($value->created_at)) }}</td>
                                        <td style="min-width:50px;">
                                            <a href="{{ url('admin/parent/assign_student_parent/' . $value->id . '/' . $parent_id) }}" class="btn btn-sm btn-primary">Add Student to parent</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="p-2 float-right">
                                {{-- If $getSearchStudent is paginated and you want links, uncomment below --}}
                                {{-- {!! $getSearchStudent->appends(Request::except('page'))->links() !!} --}}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile view for search results -->
                <div class="col-12 d-block d-md-none">
                    @foreach($getSearchStudent as $value)
                        <div class="mobile-card">
                            <div class="label">Student Name</div>
                            <div class="value">{{ $value->name }} {{ $value->last_name }}</div>

                            <div class="label">Email</div>
                            <div class="value">{{ $value->email }}</div>

                            <div class="label">Parent Name</div>
                            <div class="value">{{ $value->parent_name }}</div>

                            <div class="label">Created Date</div>
                            <div class="value">{{ date('d-m-Y H:i A',strtotime($value->created_at)) }}</div>

                            <div class="mobile-actions">
                                <a href="{{ url('admin/parent/assign_student_parent/' . $value->id . '/' . $parent_id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-user-plus"></i> Add to Parent
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- ASSIGNED STUDENTS (main list) - styled like Parent List -->
            <div class="row">
                <div class="col-12 d-none d-md-block">
                    <div class="card shadow-sm">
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
                                        <th>Profile Pic</th>
                                        <th>Student Name</th>
                                        <th>Email</th>
                                        <th>Parent Name</th>
                                        <th>Created Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($getRecord as $value)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if (!empty($value->getProfile()))
                                                <img src="{{ $value->getProfile() }}" style="height:50px;width:50px;border-radius:50%;">
                                            @endif
                                        </td>
                                        <td>{{ $value->name }} {{ $value->last_name }}</td>
                                        <td>{{ $value->email }}</td>
                                        <td>{{ $value->parent_name }}</td>
                                        <td>{{ date('d-m-Y H:i A',strtotime($value->created_at)) }}</td>
                                        <td style="min-width:50px;">
                                            <a href="{{ url('admin/parent/assign_student_parent_delete/' . $value->id) }}" class="btn btn-sm btn-danger">Delete</a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="p-2 float-right">

                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile view for assigned students -->
                <div class="col-12 d-block d-md-none">
                    @foreach($getRecord as $value)
                        <div class="mobile-card">
                            <div class="label">Student Name</div>
                            <div class="value">{{ $value->name }} {{ $value->last_name }}</div>

                            <div class="label">Email</div>
                            <div class="value">{{ $value->email }}</div>

                            <div class="label">Parent Name</div>
                            <div class="value">{{ $value->parent_name }}</div>

                            <div class="label">Created Date</div>
                            <div class="value">{{ date('d-m-Y H:i A',strtotime($value->created_at)) }}</div>

                            <div class="mobile-actions">
                                <a href="{{ url('admin/parent/assign_student_parent_delete/' . $value->id) }}"
                                   onclick="return confirm('Are you sure?')"
                                   class="btn btn-sm btn-outline-danger">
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
