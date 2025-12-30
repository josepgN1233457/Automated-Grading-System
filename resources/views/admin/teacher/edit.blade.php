@extends('layouts.app')
@section('content')

<style>
    /* ===================== ORANGE THEME ===================== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #e65100;
    }

    .teacher-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0px 8px 25px rgba(255, 171, 64, 0.25);
        transition: 0.3s ease-in-out;
    }
    .teacher-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 32px rgba(255, 137, 33, 0.35);
    }

    .teacher-card .card-header {
        background: linear-gradient(135deg, #ef6c00, #fb8c00, #ffa726);
        color: white !important;
        border-radius: 20px 20px 0 0;
        padding: 25px 20px;
    }

    .form-control, textarea {
        height: 48px;
        border-radius: 10px;
        border: 1px solid #ffe0b2;
        padding-left: 15px;
        font-size: 15px;
        transition: 0.25s;
    }
    textarea {
        height: auto;
        min-height: 90px;
    }
    .form-control:focus, textarea:focus {
        border-color: #fb8c00;
        box-shadow: 0 0 8px rgba(255, 152, 0, 0.4);
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #e65100;
    }

    .btn-primary {
        background: linear-gradient(135deg, #ef6c00, #fb8c00);
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #e65100, #ef6c00);
        transform: translateY(-2px);
    }

    hr {
        border-top: 2px solid #ffe0b2;
    }

    .current-profile-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fb8c00;
        margin-top: 10px;
    }
</style>


<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">🟧 Edit Teacher</h1>
        </div>
    </section>


    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">

                <div class="col-md-12">
                    <div class="card teacher-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Update Teacher Details</h3>
                        </div>

                        <form method="post" action="" enctype="multipart/form-data">
                            {{ csrf_field() }}

                            <div class="card-body">

                                <div class="row">

                                    <!-- First Name -->
                                    <div class="form-group col-md-6">
                                        <label>First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name"
                                               value="{{ old('name', $getRecord->name) }}" required>
                                        <div class="text-danger small">{{ $errors->first('name') }}</div>
                                    </div>

                                    <!-- Last Name -->
                                    <div class="form-group col-md-6">
                                        <label>Last Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="last_name"
                                               value="{{ old('last_name', $getRecord->last_name) }}" required>
                                        <div class="text-danger small">{{ $errors->first('last_name') }}</div>
                                    </div>

                                    <!-- Gender -->
                                    <div class="form-group col-md-6">
                                        <label>Gender <span class="text-danger">*</span></label>
                                        <select class="form-control" name="gender" required>
                                            <option value="">Select Gender</option>
                                            <option {{ old('gender', $getRecord->gender) == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option {{ old('gender', $getRecord->gender) == 'Female' ? 'selected' : '' }}>Female</option>
                                            <option {{ old('gender', $getRecord->gender) == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        <div class="text-danger small">{{ $errors->first('gender') }}</div>
                                    </div>

                                    <!-- Date of Birth -->
                                    <div class="form-group col-md-6">
                                        <label>Date of Birth <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="date_of_birth"
                                               value="{{ old('date_of_birth', $getRecord->date_of_birth) }}" required>
                                        <div class="text-danger small">{{ $errors->first('date_of_birth') }}</div>
                                    </div>

                                    <!-- Admission Date -->
                                    <div class="form-group col-md-6">
                                        <label>Date of Joining <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="admission_date"
                                               value="{{ old('admission_date', $getRecord->admission_date) }}" required>
                                        <div class="text-danger small">{{ $errors->first('admission_date') }}</div>
                                    </div>

                                    <!-- Mobile Number -->
                                    <div class="form-group col-md-6">
                                        <label>Mobile Number <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="mobile_number"
                                               value="{{ old('mobile_number', $getRecord->mobile_number) }}" placeholder="Mobile Number">
                                        <div class="text-danger small">{{ $errors->first('mobile_number') }}</div>
                                    </div>

                                    <!-- Marital Status -->
                                    <div class="form-group col-md-6">
                                        <label>Marital Status <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="marital_status"
                                               value="{{ old('marital_status', $getRecord->marital_status) }}" placeholder="Marital Status">
                                        <div class="text-danger small">{{ $errors->first('marital_status') }}</div>
                                    </div>

                                    <!-- Profile Picture -->
                                    <div class="form-group col-md-6">
                                        <label>Profile Picture <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control" name="profile_pic">
                                        <div class="text-danger small">{{ $errors->first('profile_pic') }}</div>

                                        @if(!empty($getRecord->getProfile()))
                                            <p class="mt-2 mb-1"><strong>Current Picture:</strong></p>
                                            <img src="{{ $getRecord->getProfile() }}" class="current-profile-img">
                                        @endif
                                    </div>

                                    <!-- Current Address -->
                                    <div class="form-group col-md-6">
                                        <label>Current Address <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="address"
                                                  placeholder="Current Address">{{ old('address', $getRecord->address) }}</textarea>
                                        <div class="text-danger small">{{ $errors->first('address') }}</div>
                                    </div>

                                    <!-- Permanent Address -->
                                    <div class="form-group col-md-6">
                                        <label>Permanent Address <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="permanent_address"
                                                  placeholder="Permanent Address">{{ old('permanent_address', $getRecord->permanent_address) }}</textarea>
                                        <div class="text-danger small">{{ $errors->first('permanent_address') }}</div>
                                    </div>

                                    <!-- Qualification -->
                                    <div class="form-group col-md-6">
                                        <label>Qualification <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="qualification"
                                                  placeholder="Qualification">{{ old('qualification', $getRecord->qualification) }}</textarea>
                                        <div class="text-danger small">{{ $errors->first('qualification') }}</div>
                                    </div>

                                    <!-- Work Experience -->
                                    <div class="form-group col-md-6">
                                        <label>Work Experience <span class="text-danger">*</span></label>
                                        <textarea class="form-control" name="work_experience"
                                                  placeholder="Work Experience">{{ old('work_experience', $getRecord->work_experience) }}</textarea>
                                        <div class="text-danger small">{{ $errors->first('work_experience') }}</div>
                                    </div>

                                    <!-- Note -->
                                    <div class="form-group col-md-6">
                                        <label>Note</label>
                                        <textarea class="form-control" name="note"
                                                  placeholder="Additional Notes">{{ old('note', $getRecord->note) }}</textarea>
                                        <div class="text-danger small">{{ $errors->first('note') }}</div>
                                    </div>

                                    <!-- Status -->
                                    <div class="form-group col-md-6">
                                        <label>Status <span class="text-danger">*</span></label>
                                        <select class="form-control" name="status" required>
                                            <option value="">Select Status</option>
                                            <option {{ old('status', $getRecord->status) == 0 ? 'selected' : '' }} value="0">Active</option>
                                            <option {{ old('status', $getRecord->status) == 1 ? 'selected' : '' }} value="1">Inactive</option>
                                        </select>
                                    </div>

                                </div> <!-- row end -->

                                <hr>

                                <!-- Email -->
                                <div class="form-group">
                                    <label>Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control"
                                           name="email"
                                           value="{{ old('email', $getRecord->email) }}" required>
                                    <div class="text-danger small">{{ $errors->first('email') }}</div>
                                </div>

                                <!-- Password -->
                                <div class="form-group">
                                    <label>Password <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="password"
                                           placeholder="Enter new password to update">
                                </div>

                            </div> <!-- card body -->

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                            </div>

                        </form>

                    </div> <!-- card end -->
                </div>

            </div>
        </div>
    </section>

</div>
<script>
    document.getElementById("profileInput").addEventListener("change", function(event){
        const preview = document.getElementById("profilePreview");
        preview.src = URL.createObjectURL(event.target.files[0]);
        preview.style.display = "block";
    });
</script>
@endsection
