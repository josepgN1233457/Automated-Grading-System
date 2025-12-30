@extends('layouts.app')

@section('style')
<style>
    /* ===================== PROFILE / ACCOUNT THEME ===================== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #263238;
    }

    .profile-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0px 8px 25px rgba(96, 125, 139, 0.25);
        transition: 0.3s ease-in-out;
    }
    .profile-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 30px rgba(96, 125, 139, 0.40);
    }

    .profile-card .card-header {
        background: linear-gradient(135deg, #37474f, #546e7a, #78909c);
        color: white !important;
        border-radius: 20px 20px 0 0;
        padding: 25px 20px;
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #263238;
    }

    .form-control {
        height: 48px;
        border-radius: 10px;
        border: 1px solid #cfd8dc;
        padding-left: 15px;
        font-size: 15px;
        transition: 0.2s ease;
    }

    .form-control:focus {
        border-color: #546e7a;
        box-shadow: 0 0 8px rgba(84, 110, 122, 0.40);
    }

    .btn-primary {
        background: linear-gradient(135deg, #37474f, #546e7a);
        border: none;
        border-radius: 10px;
        padding: 12px 26px;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #263238, #37474f);
        transform: translateY(-2px);
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <!-- Page Header -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">👤 My Account</h1>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-12">

                    @include('_message')

                    <div class="card profile-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Profile Information</h3>
                        </div>

                        <form method="POST" action="">
                            {{ csrf_field() }}

                            <div class="card-body">

                                <!-- Name -->
                                <div class="form-group">
                                    <label>Name <span class="text-danger">*</span></label>
                                    <input type="text"
                                           class="form-control"
                                           name="name"
                                           value="{{ old('name', $getRecord->name) }}"
                                           required
                                           placeholder="Full Name">
                                </div>

                                <!-- Email -->
                                <div class="form-group">
                                    <label>Email Address <span class="text-danger">*</span></label>
                                    <input type="email"
                                           class="form-control"
                                           name="email"
                                           value="{{ old('email', $getRecord->email) }}"
                                           required
                                           placeholder="Email address">
                                    @if($errors->has('email'))
                                        <div class="text-danger mt-1">
                                            {{ $errors->first('email') }}
                                        </div>
                                    @endif
                                </div>

                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary">
                                    Update Profile
                                </button>
                            </div>

                        </form>

                    </div><!-- profile-card -->

                </div>
            </div>

        </div>
    </section>
</div>
@endsection
