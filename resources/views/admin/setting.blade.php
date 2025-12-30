@extends('layouts.app')

@section('style')
<style>
    /* ===================== SYSTEM / SETTINGS THEME ===================== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #1f2933;
    }

    .settings-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0px 8px 25px rgba(55, 65, 81, 0.25);
        transition: 0.3s ease-in-out;
    }
    .settings-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 30px rgba(55, 65, 81, 0.40);
    }

    .settings-card .card-header {
        background: linear-gradient(135deg, #374151, #4b5563, #6b7280);
        color: white !important;
        border-radius: 20px 20px 0 0;
        padding: 25px 20px;
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #1f2933;
    }

    .form-control {
        height: 48px;
        border-radius: 10px;
        border: 1px solid #d1d5db;
        padding-left: 15px;
        font-size: 15px;
        transition: 0.2s ease;
    }

    textarea.form-control {
        height: 120px;
    }

    .form-control:focus {
        border-color: #4b5563;
        box-shadow: 0 0 8px rgba(75, 85, 99, 0.40);
    }

    .preview-img {
        margin-top: 10px;
        height: 50px;
        width: auto;
        border-radius: 6px;
        background: #f9fafb;
        padding: 5px;
        border: 1px solid #e5e7eb;
    }

    .btn-primary {
        background: linear-gradient(135deg, #374151, #4b5563);
        border: none;
        border-radius: 10px;
        padding: 12px 26px;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #1f2933, #374151);
        transform: translateY(-2px);
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <!-- Page Header -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">⚙️ System Settings</h1>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-12">

                    @include('_message')

                    <div class="card settings-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Application Configuration</h3>
                        </div>

                        <form method="POST" action="" enctype="multipart/form-data">
                            {{ csrf_field() }}

                            <div class="card-body">

                                <!-- Payment Settings -->
                                <div class="form-group">
                                    <label>Paypal Business Email</label>
                                    <input type="email"
                                           class="form-control"
                                           name="paypal_email"
                                           value="{{ $getRecord->paypal_email }}">
                                </div>

                                <div class="form-group">
                                    <label>Stripe Public Key</label>
                                    <input type="text"
                                           class="form-control"
                                           name="stripe_key"
                                           value="{{ $getRecord->stripe_key }}">
                                </div>

                                <div class="form-group">
                                    <label>Stripe Secret Key</label>
                                    <input type="text"
                                           class="form-control"
                                           name="stripe_secret"
                                           value="{{ $getRecord->stripe_secret }}">
                                </div>

                                <!-- Branding -->
                                <div class="form-group">
                                    <label>Logo</label>
                                    <input type="file"
                                           class="form-control"
                                           name="logo">
                                    @if(!empty($getRecord->getLogo()))
                                        <img src="{{ $getRecord->getLogo() }}"
                                             class="preview-img">
                                    @endif
                                </div>

                                <div class="form-group">
                                    <label>Favicon Icon</label>
                                    <input type="file"
                                           class="form-control"
                                           name="fevicon_icon">
                                    @if(!empty($getRecord->getFevicon()))
                                        <img src="{{ $getRecord->getFevicon() }}"
                                             class="preview-img">
                                    @endif
                                </div>

                                <!-- School Info -->
                                <div class="form-group">
                                    <label>School Name</label>
                                    <input type="text"
                                           class="form-control"
                                           name="school_name"
                                           value="{{ $getRecord->school_name }}">
                                </div>

                                <div class="form-group">
                                    <label>Exam Description</label>
                                    <textarea class="form-control"
                                              name="exam_description">{{ $getRecord->exam_description }}</textarea>
                                </div>

                                <h4>Contact Information</h4>

                                <div class="form-group">
                                    <label>Contact Email</label>
                                    <input type="email" name="contact_email"
                                        value="{{ $getRecord->contact_email }}"
                                        class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>Contact Phone</label>
                                    <input type="text" name="contact_phone"
                                        value="{{ $getRecord->contact_phone }}"
                                        class="form-control">
                                </div>

                                <div class="form-group">
                                    <label>Google Map Iframe</label>
                                    <textarea name="contact_map_iframe"
                                            class="form-control"
                                            rows="4">{{ $getRecord->contact_map_iframe }}</textarea>
                                    <small>Paste full iframe code here</small>
                                </div>

                                <div class="form-group">
                                    <label>School Address</label>
                                    <textarea name="address" class="form-control" rows="3"
                                        placeholder="Enter full school address">{{ $getRecord->address }}</textarea>
                                </div>
                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary">
                                    Save Settings
                                </button>
                            </div>

                        </form>

                    </div><!-- settings-card -->

                </div>
            </div>

        </div>
    </section>
</div>
@endsection
