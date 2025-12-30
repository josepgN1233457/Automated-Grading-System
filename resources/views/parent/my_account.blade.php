@extends('layouts.app')

@section('style')
<style>
    body {
        background: linear-gradient(180deg, #f4f6fb, #eef2f7);
    }

    .page-title {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        letter-spacing: -0.5px;
    }

    .page-subtitle {
        font-size: 14px;
        color: #4f46e5;
        font-weight: 600;
        margin-left: 8px;
    }

    .account-card {
        background: linear-gradient(180deg, #ffffff, #f9fbff);
        border-radius: 18px;
        border: none;
        box-shadow: 0 15px 40px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .account-card .card-header {
        background: linear-gradient(135deg, #4f46e5, #06b6d4);
        color: #fff;
        padding: 22px 28px;
        font-size: 18px;
        font-weight: 700;
    }

    .account-card label {
        font-weight: 600;
        font-size: 13px;
        color: #374151;
    }

    .form-control {
        border-radius: 10px;
        border: 1px solid #dbeafe;
        padding: 10px 14px;
        font-size: 14px;
    }

    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
    }

    .profile-preview {
        margin-top: 10px;
        border-radius: 14px;
        border: 1px solid #dbeafe;
        padding: 5px;
        background: #fff;
    }

    .btn-save {
        background: linear-gradient(135deg, #6366f1, #06b6d4);
        border: none;
        color: #fff;
        padding: 12px 26px;
        font-size: 14px;
        font-weight: 700;
        border-radius: 999px;
        box-shadow: 0 6px 20px rgba(99,102,241,0.35);
    }

    .btn-save:hover {
        opacity: 0.9;
    }

    .divider {
        margin: 30px 0;
        height: 1px;
        background: linear-gradient(to right, transparent, #c7d2fe, transparent);
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-title">
                My Account
                <span class="page-subtitle">Manage your personal information</span>
            </h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @include('_message')

            <div class="card account-card">
                <div class="card-header">
                    <i class="fas fa-user-cog mr-2"></i> Account Settings
                </div>

                <form method="post" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="card-body">
                        <div class="row">

                            <div class="form-group col-md-6">
                                <label>First Name *</label>
                                <input type="text" class="form-control" name="name"
                                       value="{{ old('name', $getRecord->name) }}" required>
                                <small class="text-danger">{{ $errors->first('name') }}</small>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Last Name *</label>
                                <input type="text" class="form-control" name="last_name"
                                       value="{{ old('last_name', $getRecord->last_name) }}" required>
                                <small class="text-danger">{{ $errors->first('last_name') }}</small>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Gender *</label>
                                <select class="form-control" name="gender" required>
                                    <option value="">Select</option>
                                    <option value="Male" {{ old('gender', $getRecord->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender', $getRecord->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender', $getRecord->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                                <small class="text-danger">{{ $errors->first('gender') }}</small>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Mobile Number *</label>
                                <input type="text" class="form-control" name="mobile_number"
                                       value="{{ old('mobile_number', $getRecord->mobile_number) }}">
                                <small class="text-danger">{{ $errors->first('mobile_number') }}</small>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Profile Picture</label>
                                <input type="file" class="form-control" name="profile_pic">
                                <small class="text-danger">{{ $errors->first('profile_pic') }}</small>
                                @if(!empty($getRecord->getProfile()))
                                    <img src="{{ $getRecord->getProfile() }}" class="profile-preview" width="110">
                                @endif
                            </div>

                            <div class="form-group col-md-6">
                                <label>Occupation</label>
                                <input type="text" class="form-control" name="occupation"
                                       value="{{ old('occupation', $getRecord->occupation) }}">
                                <small class="text-danger">{{ $errors->first('occupation') }}</small>
                            </div>

                            <div class="form-group col-md-6">
                                <label>Address</label>
                                <input type="text" class="form-control" name="address"
                                       value="{{ old('address', $getRecord->address) }}">
                                <small class="text-danger">{{ $errors->first('address') }}</small>
                            </div>

                        </div>

                        <div class="divider"></div>

                        <div class="form-group col-md-6 px-0">
                            <label>Email *</label>
                            <input type="email" class="form-control" name="email"
                                   value="{{ old('email', $getRecord->email) }}" required>
                            <small class="text-danger">{{ $errors->first('email') }}</small>
                        </div>

                    </div>

                    <div class="card-footer bg-transparent border-0 text-right">
                        <button type="submit" class="btn btn-save">
                            <i class="fas fa-save mr-1"></i> Save Changes
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </section>
</div>
@endsection
