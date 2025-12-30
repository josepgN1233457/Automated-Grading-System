@extends('layouts.app')
@section('content')

<style>
    /* ====== CUSTOM FORM DESIGN ====== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #2d3748;
    }

    .admin-card {
        border: none;
        border-radius: 18px;
        background: #ffffff;
        box-shadow: 0px 8px 20px rgba(0,0,0,0.08);
        transition: 0.3s ease;
    }
    .admin-card:hover {
        transform: translateY(-3px);
        box-shadow: 0px 14px 28px rgba(0,0,0,0.12);
    }

    .admin-card .card-header {
        background: linear-gradient(135deg, #4c6ef5, #15aabf);
        color: white !important;
        border-radius: 18px 18px 0 0;
        padding: 25px 20px;
    }

    .form-control {
        height: 48px;
        border-radius: 10px;
        font-size: 15px;
        padding-left: 15px;
        border: 1px solid #cbd5e0;
        transition: 0.2s;
    }
    .form-control:focus {
        border-color: #4c6ef5;
        box-shadow: 0 0 5px rgba(76,110,245,0.4);
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #2d3748;
    }

    .btn-primary {
        background: linear-gradient(135deg, #4c6ef5, #15aabf);
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #364fc7, #0b7285);
        transform: translateY(-2px);
    }

    /* Image preview */
    .profile-preview {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #4c6ef5;
        display: none;
        margin-top: 15px;
    }
</style>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">➕ Add New Admin</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-8">

                    <div class="card admin-card">
                        <div class="card-header">
                            <h3 class="card-title mb-0">Admin Information</h3>
                        </div>

                        <form method="POST" action="" enctype="multipart/form-data">
                            {{ csrf_field() }}

                            <div class="card-body">

                                <!-- NAME -->
                                <div class="form-group mb-3">
                                    <label>Name</label>
                                    <input type="text" class="form-control" name="name"
                                           value="{{ old('name') }}" required placeholder="Enter full name">
                                </div>

                                <!-- EMAIL -->
                                <div class="form-group mb-3">
                                    <label>Email Address</label>
                                    <input type="email" class="form-control" name="email"
                                           value="{{ old('email') }}" required placeholder="example@mail.com">
                                    <div class="text-danger small">{{ $errors->first('email') }}</div>
                                </div>

                                <!-- PASSWORD -->
                                <div class="form-group mb-3">
                                    <label>Password</label>
                                    <input type="password" class="form-control" name="password" required placeholder="Enter password">
                                </div>

                                <!-- PROFILE PIC -->
                                <div class="form-group mb-3">
                                    <label>Profile Picture <span class="text-danger">*</span></label>
                                    <input type="file" class="form-control" name="profile_pic" id="profileInput">
                                    <div class="text-danger small">{{ $errors->first('profile_pic') }}</div>

                                    <img id="profilePreview" class="profile-preview">
                                </div>

                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary px-4">Submit</button>
                            </div>

                        </form>
                    </div>

                </div>
            </div>

        </div>
    </section>

</div>

{{-- ===== IMAGE PREVIEW SCRIPT ===== --}}
<script>
    document.getElementById("profileInput").addEventListener("change", function(event){
        const preview = document.getElementById("profilePreview");
        preview.src = URL.createObjectURL(event.target.files[0]);
        preview.style.display = "block";
    });
</script>

@endsection
