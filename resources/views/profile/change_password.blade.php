@extends('layouts.app')

@section('style')
<style>
    /* ===================== RED SECURITY THEME ===================== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #b71c1c;
    }

    .security-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0px 8px 25px rgba(211, 47, 47, 0.25);
        transition: 0.3s ease-in-out;
    }
    .security-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 30px rgba(211, 47, 47, 0.40);
    }

    .security-card .card-header {
        background: linear-gradient(135deg, #c62828, #d32f2f, #ef5350);
        color: white !important;
        border-radius: 20px 20px 0 0;
        padding: 25px 20px;
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #b71c1c;
    }

    .form-control {
        height: 48px;
        border-radius: 10px;
        border: 1px solid #ffcdd2;
        padding-left: 15px;
        font-size: 15px;
        transition: 0.2s ease;
    }

    .form-control:focus {
        border-color: #d32f2f;
        box-shadow: 0 0 8px rgba(211, 47, 47, 0.40);
    }

    .btn-primary {
        background: linear-gradient(135deg, #c62828, #d32f2f);
        border: none;
        border-radius: 10px;
        padding: 12px 26px;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #b71c1c, #c62828);
        transform: translateY(-2px);
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <!-- Page Header -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">🔐 Change Password</h1>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-12">

                    @include('_message')

                    <div class="card security-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Update Account Security</h3>
                        </div>

                        <form method="POST" action="">
                            {{ csrf_field() }}

                            <div class="card-body">

                                <!-- Old Password -->
                                <div class="form-group">
                                    <label>Old Password <span class="text-danger">*</span></label>
                                    <input type="password"
                                           class="form-control"
                                           name="old_password"
                                           required
                                           placeholder="Enter current password">
                                </div>

                                <!-- New Password -->
                                <div class="form-group">
                                    <label>New Password <span class="text-danger">*</span></label>
                                    <input type="password"
                                           class="form-control"
                                           name="new_password"
                                           required
                                           placeholder="Enter new password">
                                </div>

                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary">
                                    Update Password
                                </button>
                            </div>

                        </form>

                    </div><!-- security-card -->

                </div>
            </div>

        </div>
    </section>
</div>
@endsection
