@extends('layouts.app')
@section('content')

<style>
    /* ===================== CYAN THEME ===================== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #006064;
    }

    .parent-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0px 8px 25px rgba(0, 151, 167, 0.20);
        transition: 0.3s ease-in-out;
    }
    .parent-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 30px rgba(0, 151, 167, 0.30);
    }

    .parent-card .card-header {
        background: linear-gradient(135deg, #00838f, #00acc1, #26c6da);
        color: white !important;
        border-radius: 20px 20px 0 0;
        padding: 25px 20px;
    }

    .form-control {
        height: 48px;
        border-radius: 10px;
        border: 1px solid #b2ebf2;
        font-size: 15px;
        padding-left: 15px;
        transition: 0.2s ease;
    }
    textarea {
        border-radius: 10px;
        border: 1px solid #b2ebf2;
        padding: 10px;
        font-size: 15px;
    }
    .form-control:focus,
    textarea:focus {
        border-color: #00acc1;
        box-shadow: 0 0 8px rgba(0, 188, 212, 0.40);
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #006064;
    }

    .btn-primary {
        background: linear-gradient(135deg, #00838f, #00acc1);
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #006064, #00838f);
        transform: translateY(-2px);
    }

    hr {
        border-top: 2px solid #e0f7fa;
    }
</style>


<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">🔹 Add New Parent</h1>
        </div>
    </section>


    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-12">

                    <div class="card parent-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Parent Registration Form</h3>
                        </div>

                        <form method="post" action="" enctype="multipart/form-data">
                            {{ csrf_field() }}

                            <div class="card-body">
                                <div class="row">

                                    <!-- First Name -->
                                    <div class="form-group col-md-6">
                                        <label>First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name"
                                               value="{{ old('name') }}" placeholder="First Name" required>
                                        <div class="text-danger small">{{ $errors->first('name') }}</div>
                                    </div>

                                    <!-- Last Name -->
                                    <div class="form-group col-md-6">
                                        <label>Last Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="last_name"
                                               value="{{ old('last_name') }}" placeholder="Last Name" required>
                                        <div class="text-danger small">{{ $errors->first('last_name') }}</div>
                                    </div>

                                    <!-- Gender -->
                                    <div class="form-group col-md-6">
                                        <label>Gender <span class="text-danger">*</span></label>
                                        <select class="form-control" name="gender" required>
                                            <option value="">Select Gender</option>
                                            <option {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                            <option {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        <div class="text-danger small">{{ $errors->first('gender') }}</div>
                                    </div>

                                    <!-- Mobile Number -->
                                    <div class="form-group col-md-6">
                                        <label>Mobile Number <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="mobile_number"
                                               value="{{ old('mobile_number') }}" placeholder="Mobile Number">
                                        <div class="text-danger small">{{ $errors->first('mobile_number') }}</div>
                                    </div>

                                    <!-- Profile Picture -->
                                    <div class="form-group col-md-6">
                                        <label>Profile Picture <span class="text-danger">*</span></label>
                                        <input type="file" class="form-control" name="profile_pic">
                                        <div class="text-danger small">{{ $errors->first('profile_pic') }}</div>
                                    </div>

                                    <!-- Occupation -->
                                    <div class="form-group col-md-6">
                                        <label>Occupation <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="occupation"
                                               value="{{ old('occupation') }}" placeholder="Occupation">
                                        <div class="text-danger small">{{ $errors->first('occupation') }}</div>
                                    </div>

                                    <!-- Address -->
                                    <div class="form-group col-md-6">
                                        <label>Address <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="address"
                                               value="{{ old('address') }}" placeholder="Address">
                                        <div class="text-danger small">{{ $errors->first('address') }}</div>
                                    </div>

                                    <!-- Status -->
                                    <div class="form-group col-md-6">
                                        <label>Status <span class="text-danger">*</span></label>
                                        <select class="form-control" name="status" required>
                                            <option value="">Select Status</option>
                                            <option {{ old('status') == 0 ? 'selected' : '' }} value="0">Active</option>
                                            <option {{ old('status') == 1 ? 'selected' : '' }} value="1">Inactive</option>
                                        </select>
                                    </div>

                                </div><!-- row end -->

                                <hr>

                                <!-- Email -->
                                <div class="form-group">
                                    <label>Email Address <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email"
                                           value="{{ old('email') }}" placeholder="Email">
                                    <div class="text-danger small">{{ $errors->first('email') }}</div>
                                </div>

                                <!-- Password -->
                                <div class="form-group">
                                    <label>Password <span class="text-danger">*</span></label>
                                    <input type="password" class="form-control" name="password"
                                           placeholder="Password" required>
                                </div>

                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary px-4">Submit</button>
                            </div>

                        </form>

                    </div><!-- parent-card -->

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
