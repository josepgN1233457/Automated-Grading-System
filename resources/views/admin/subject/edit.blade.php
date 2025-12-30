@extends('layouts.app')
@section('content')

<style>
    /* ===================== PINK THEME ===================== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #880e4f;
    }

    .subject-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0px 8px 25px rgba(233, 30, 99, 0.20);
        transition: 0.3s ease-in-out;
    }
    .subject-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 30px rgba(233, 30, 99, 0.35);
    }

    .subject-card .card-header {
        background: linear-gradient(135deg, #ad1457, #d81b60, #ec407a);
        color: white !important;
        border-radius: 20px 20px 0 0;
        padding: 25px;
    }

    .form-control {
        height: 48px;
        border-radius: 10px;
        border: 1px solid #f8bbd0;
        padding-left: 15px;
        font-size: 15px;
        transition: 0.25s;
    }

    .form-control:focus {
        border-color: #d81b60;
        box-shadow: 0 0 8px rgba(233, 30, 99, 0.40);
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #880e4f;
    }

    .btn-primary {
        background: linear-gradient(135deg, #ad1457, #d81b60);
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #880e4f, #ad1457);
        transform: translateY(-2px);
    }
</style>


<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">🌸 Edit Subject</h1>
        </div>
    </section>


    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-12">

                    <div class="card subject-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Update Subject Details</h3>
                        </div>

                        <form method="POST" action="" enctype="multipart/form-data">
                            {{ csrf_field() }}

                            <div class="card-body">

                                <!-- Subject Name -->
                                <div class="form-group">
                                    <label>Subject Name <span class="text-danger">*</span></label>
                                    <input type="text"
                                           class="form-control"
                                           name="name"
                                           value="{{ $getRecord->name }}"
                                           required
                                           placeholder="Subject Name">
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

                                <!-- Subject Type -->
                                <div class="form-group">
                                    <label>Subject Type <span class="text-danger">*</span></label>
                                    <select name="type" class="form-control" required>
                                        <option value="">Select Type</option>
                                        <option {{ $getRecord->type == 'Theory' ? 'selected' : '' }} value="Theory">Theory</option>
                                        <option {{ $getRecord->type == 'Practical' ? 'selected' : '' }} value="Practical">Practical</option>
                                    </select>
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

                    </div><!-- subject-card -->

                </div>
            </div>
        </div>
    </section>

</div>

@endsection
