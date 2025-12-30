@extends('layouts.app')
@section('content')

<style>
    /* ===================== PURPLE THEME STYLE ===================== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #4a148c;
    }

    .student-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0px 8px 25px rgba(106, 27, 154, 0.15);
        transition: 0.3s ease-in-out;
    }
    .student-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 32px rgba(106, 27, 154, 0.25);
    }

    .student-card .card-header {
        background: linear-gradient(135deg, #6a1b9a, #8e24aa, #ab47bc);
        color: white !important;
        border-radius: 20px 20px 0 0;
        padding: 25px 20px;
    }

    .form-control {
        height: 48px;
        border-radius: 10px;
        border: 1px solid #d1c4e9;
        font-size: 15px;
        padding-left: 15px;
        transition: 0.2s ease;
    }
    .form-control:focus {
        border-color: #8e24aa;
        box-shadow: 0 0 8px rgba(142, 36, 170, 0.4);
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #4a148c;
    }

    .btn-primary {
        background: linear-gradient(135deg, #6a1b9a, #8e24aa);
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #4a148c, #6a1b9a);
        transform: translateY(-2px);
    }

    hr {
        border-top: 2px solid #f3e5f5;
    }

    .current-profile-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #8e24aa;
        margin-top: 10px;
    }
</style>


<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">💜 Edit Student</h1>
        </div>
    </section>


    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">

                <div class="col-md-12">
                    <div class="card student-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Update Student Details</h3>
                        </div>

                        <form method="post" action="" enctype="multipart/form-data">
                            {{ csrf_field() }}

                            <div class="card-body">
                                <div class="row">

                                    <!-- FIRST NAME -->
                                    <div class="form-group col-md-6">
                                        <label>First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control"
                                               name="name"
                                               value="{{ old('name', $getRecord->name) }}"
                                               required>
                                        <div class="text-danger small">{{$errors->first('name')}}</div>
                                    </div>

                                    <!-- LAST NAME -->
                                    <div class="form-group col-md-6">
                                        <label>Last Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control"
                                               name="last_name"
                                               value="{{ old('last_name', $getRecord->last_name) }}"
                                               required>
                                        <div class="text-danger small">{{$errors->first('last_name')}}</div>
                                    </div>

                                    <!-- Admission Number -->
                                    <div class="form-group col-md-6">
                                        <label>Admission Number <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control"
                                               name="admission_number"
                                               value="{{ old('admission_number', $getRecord->admission_number) }}"
                                               required>
                                        <div class="text-danger small">{{$errors->first('admission_number')}}</div>
                                    </div>

                                    <!-- Roll Number -->
                                    <div class="form-group col-md-6">
                                        <label>Roll Number <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control"
                                               name="roll_number"
                                               value="{{ old('roll_number', $getRecord->roll_number) }}"
                                               required>
                                        <div class="text-danger small">{{$errors->first('roll_number')}}</div>
                                    </div>

                                    <!-- Class -->
                                    <div class="form-group col-md-6">
                                        <label>Class <span class="text-danger">*</span></label>
                                        <select class="form-control" name="class_id" required>
                                            <option value="">Select Class</option>
                                            @foreach($getClass as $value)
                                                <option {{ old('class_id', $getRecord->class_id) == $value->id ? 'selected' : '' }}
                                                        value="{{ $value->id }}">
                                                    {{ $value->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="text-danger small">{{$errors->first('class_id')}}</div>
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
                                    </div>

                                    <!-- Date of Birth -->
                                    <div class="form-group col-md-6">
                                        <label>Date of Birth <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control"
                                               name="date_of_birth"
                                               value="{{ old('date_of_birth', $getRecord->date_of_birth) }}"
                                               required>
                                        <div class="text-danger small">{{$errors->first('date_of_birth')}}</div>
                                    </div>

                                    <!-- Mobile Number -->
                                    <div class="form-group col-md-6">
                                        <label>Mobile Number <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control"
                                               name="mobile_number"
                                               value="{{ old('mobile_number', $getRecord->mobile_number) }}"
                                               placeholder="Mobile Number">
                                        <div class="text-danger small">{{$errors->first('mobile_number')}}</div>
                                    </div>

                                    <!-- Profile Picture -->
                                    <div class="form-group col-md-6">
                                        <label>Profile Picture <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control" name="profile_pic">
                                        <div class="text-danger small">{{$errors->first('profile_pic')}}</div>

                                        @if(!empty($getRecord->getProfile()))
                                            <p class="mt-2 mb-1"><strong>Current Picture:</strong></p>
                                            <img src="{{ $getRecord->getProfile() }}" class="current-profile-img">
                                        @endif
                                    </div>

                                    <!-- Status -->
                                    <div class="form-group col-md-6">
                                        <label>Status <span class="text-danger">*</span></label>
                                        <select class="form-control" name="status">
                                            <option value="">Select Status</option>
                                            <option {{ old('status', $getRecord->status) == 0 ? 'selected' : '' }} value="0">Active</option>
                                            <option {{ old('status', $getRecord->status) == 1 ? 'selected' : '' }} value="1">Inactive</option>
                                        </select>
                                    </div>

                                </div> <!-- end row -->

                                <hr>

                                <!-- Email -->
                                <div class="form-group">
                                    <label>Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control"
                                           name="email"
                                           value="{{ old('email', $getRecord->email) }}"
                                           placeholder="Email" required>
                                    <div class="text-danger small">{{$errors->first('email')}}</div>
                                </div>

                                <!-- Password -->
                                <div class="form-group">
                                    <label>Password <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control"
                                           name="password"
                                           placeholder="Enter new password if you want to change it">
                                </div>

                            </div> <!-- card body -->

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                            </div>

                        </form>

                    </div> <!-- card -->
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
