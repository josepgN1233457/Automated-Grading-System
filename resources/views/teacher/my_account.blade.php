@extends('layouts.app')

@section('style')
<style>
    body { background: #f4f6f9; }

    .profile-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        overflow: hidden;
    }

    .profile-card .card-header {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        color: #fff;
        font-weight: 600;
        font-size: 20px;
        padding: 20px;
        text-align: center;
    }

    .profile-avatar {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        border: 4px solid #4e73df;
        object-fit: cover;
        margin-bottom: 10px;
    }

    .submit-btn {
        background: linear-gradient(135deg, #36b9cc, #1cc88a);
        border: none;
        border-radius: 25px;
        padding: 10px 30px;
        font-size: 16px;
        font-weight: 600;
        color: #fff;
    }

    .form-group label {
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid text-center">
            <h1>My Account</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid d-flex justify-content-center">
            <div class="col-md-10">

                @include('_message')

                <div class="card profile-card">
                    <div class="card-header">
                        <i class="fas fa-user mr-2"></i> Update Profile
                    </div>

                    <form method="post" enctype="multipart/form-data">
                        {{ csrf_field() }}

                        <div class="card-body">

                            <div class="text-center mb-4">
                                @if(!empty($getRecord->getProfile()))
                                    <img src="{{ $getRecord->getProfile() }}" class="profile-avatar">
                                @endif
                            </div>

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>First Name *</label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name', $getRecord->name) }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Last Name *</label>
                                    <input type="text" class="form-control" name="last_name" value="{{ old('last_name', $getRecord->last_name) }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Gender *</label>
                                    <select class="form-control" name="gender">
                                        <option value="">Select</option>
                                        <option value="Male" {{ old('gender', $getRecord->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('gender', $getRecord->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                        <option value="Other" {{ old('gender', $getRecord->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Date of Birth *</label>
                                    <input type="date" class="form-control" name="date_of_birth" value="{{ old('date_of_birth', $getRecord->date_of_birth) }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Mobile *</label>
                                    <input type="text" class="form-control" name="mobile_number" value="{{ old('mobile_number', $getRecord->mobile_number) }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Marital Status *</label>
                                    <input type="text" class="form-control" name="marital_status" value="{{ old('marital_status', $getRecord->marital_status) }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Profile Picture</label>
                                    <input type="file" class="form-control" name="profile_pic">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Email *</label>
                                    <input type="email" class="form-control" name="email" value="{{ old('email', $getRecord->email) }}">
                                </div>

                                <div class="form-group col-md-12">
                                    <label>Current Address *</label>
                                    <textarea class="form-control" name="address">{{ old('address', $getRecord->address) }}</textarea>
                                </div>

                                <div class="form-group col-md-12">
                                    <label>Permanent Address *</label>
                                    <textarea class="form-control" name="permanent_address">{{ old('permanent_address', $getRecord->permanent_address) }}</textarea>
                                </div>

                                <div class="form-group col-md-12">
                                    <label>Qualification *</label>
                                    <textarea class="form-control" name="qualification">{{ old('qualification', $getRecord->qualification) }}</textarea>
                                </div>

                                <div class="form-group col-md-12">
                                    <label>Work Experience *</label>
                                    <textarea class="form-control" name="work_experience">{{ old('work_experience', $getRecord->work_experience) }}</textarea>
                                </div>

                            </div>

                        </div>

                        <div class="card-footer text-center">
                            <button type="submit" class="submit-btn">
                                <i class="fas fa-save mr-1"></i> Save Changes
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </section>
</div>
@endsection
