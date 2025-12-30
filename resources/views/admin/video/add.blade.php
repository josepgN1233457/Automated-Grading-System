@extends('layouts.app')
@section('content')

<style>
/* ===================== CYAN / CRAYON THEME ===================== */
.page-header-title {
    font-weight: 700;
    font-size: 28px;
    color: #00838f;
}

.video-card {
    border: none;
    border-radius: 20px;
    background: #ffffff;
    box-shadow: 0px 8px 25px rgba(0, 188, 212, 0.25);
    transition: 0.3s ease-in-out;
}
.video-card:hover {
    transform: translateY(-4px);
    box-shadow: 0px 16px 30px rgba(0, 188, 212, 0.40);
}

.video-card .card-header {
    background: linear-gradient(135deg, #00bcd4, #26c6da, #4dd0e1);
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
    transition: 0.2s;
}
.form-control:focus {
    border-color: #00acc1;
    box-shadow: 0 0 8px rgba(0, 172, 193, 0.40);
}

label {
    font-weight: 600;
    margin-bottom: 6px;
    color: #00838f;
}

.btn-primary {
    background: linear-gradient(135deg, #00bcd4, #26c6da);
    border: none;
    border-radius: 10px;
    padding: 12px 20px;
    font-size: 16px;
    font-weight: 600;
    transition: 0.3s;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #0097a7, #00bcd4);
    transform: translateY(-2px);
}
</style>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">🎬 Add New Video</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-12">

                    @include('_message')

                    <div class="card video-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Video Information</h3>
                        </div>

                        <form method="post" action="{{ url('admin/video/insert') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="card-body">
                                <div class="row">

                                    <!-- Title -->
                                    <div class="form-group col-md-12">
                                        <label>Video Title</label>
                                        <input type="text" class="form-control" name="title"
                                               value="{{ old('title') }}" placeholder="Enter video title" required>
                                    </div>

                                    <!-- Video File -->
                                    <div class="form-group col-md-12">
                                        <label>Upload Video</label>
                                        <input type="file" class="form-control" name="video" required>
                                        <small class="text-muted">
                                            Allowed: MP4, MOV, AVI, WEBM | Max size: 50MB
                                        </small>
                                    </div>

                                </div>
                            </div>

                            <div class="card-footer text-end">
                                <button class="btn btn-primary px-4">Save Video</button>
                            </div>

                        </form>

                    </div>

                </div>
            </div>

        </div>
    </section>

</div>

@endsection
