@extends('layouts.app')
@section('content')

<style>
    /* ===================== GREEN THEME ===================== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #1b5e20;
    }

    .class-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0px 8px 25px rgba(56, 142, 60, 0.20);
        transition: 0.3s ease;
    }
    .class-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 30px rgba(67, 160, 71, 0.30);
    }

    .class-card .card-header {
        background: linear-gradient(135deg, #2e7d32, #43a047, #66bb6a);
        color: white !important;
        border-radius: 20px 20px 0 0;
        padding: 25px 20px;
    }

    .form-control {
        height: 48px;
        border-radius: 10px;
        border: 1px solid #c8e6c9;
        padding-left: 15px;
        font-size: 15px;
        transition: 0.25s;
    }

    .form-control:focus {
        border-color: #43a047;
        box-shadow: 0 0 8px rgba(76, 175, 80, 0.4);
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #1b5e20;
    }

    .btn-primary {
        background: linear-gradient(135deg, #2e7d32, #43a047);
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #1b5e20, #2e7d32);
        transform: translateY(-2px);
    }
    .current-profile-img
     {
        width: 150px;     /* adjust size */
        height: 150px;    /* keep consistent shape */
        object-fit: cover;
        border-radius: 10px;
        margin-top: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

</style>


<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">💚 Edit Class</h1>
        </div>
    </section>


    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-12">

                    <div class="card class-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Update Class Details</h3>
                        </div>

                        <form method="POST" action="" enctype="multipart/form-data">
                            {{ csrf_field() }}

                            <div class="card-body">

                                <!-- Class Name -->
                                <div class="form-group">
                                    <label>Class Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control"
                                           value="{{ $getRecord->name }}"
                                           name="name"
                                           required placeholder="Class Name">
                                </div>

                                <div class="form-group mb-3">
                                    <label>Profile Picture <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" name="profile_pic" id="profileInput">
                                    <div class="text-danger small">{{ $errors->first('profile_pic') }}</div>

                                    <!-- Show current profile -->
                                    @if(!empty($getRecord->getProfile()))
                                        <p class="mt-2 mb-1"><strong>Current Profile Picture:</strong></p>
                                        <img src="{{ $getRecord->getProfile() }}" class="current-profile-img">
                                    @endif

                                    <!-- New preview -->
                                    <img id="profilePreview" class="profile-preview">
                                </div>

                                <div class="form-group">
                                    <label>Description<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control"
                                           value="{{ $getRecord->description }}"
                                           name="description"
                                           required placeholder="Description">
                                </div>

                                <!-- Amount -->
                                <div class="form-group">
                                    <label>Amount ($) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control"
                                           value="{{ $getRecord->amount }}"
                                           name="amount"
                                           required placeholder="Amount">
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label>Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-control">
                                        <option {{ $getRecord->status == 0 ? 'selected' : '' }} value="0">Active</option>
                                        <option {{ $getRecord->status == 1 ? 'selected' : '' }} value="1">Inactive</option>
                                    </select>
                                </div>

                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary px-4">Update</button>
                            </div>

                        </form>

                    </div><!-- class-card -->

                </div>
            </div>

        </div>
    </section>

</div>

@endsection
