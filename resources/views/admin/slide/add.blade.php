@extends('layouts.app')
@section('content')

<style>
/* ===================== PURPLE THEME ===================== */
.page-header-title {
    font-weight: 700;
    font-size: 28px;
    color: #4a148c;
}

.slide-card {
    border: none;
    border-radius: 20px;
    background: #ffffff;
    box-shadow: 0px 8px 25px rgba(76, 0, 130, 0.20);
    transition: 0.3s ease-in-out;
}
.slide-card:hover {
    transform: translateY(-4px);
    box-shadow: 0px 16px 30px rgba(76, 0, 130, 0.30);
}

.slide-card .card-header {
    background: linear-gradient(135deg, #4a148c, #6a1b9a, #7e57c2);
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
    transition: 0.2s;
}
textarea {
    border-radius: 10px;
    border: 1px solid #d1c4e9;
    padding: 10px;
    font-size: 15px;
}
.form-control:focus,
textarea:focus {
    border-color: #7e57c2;
    box-shadow: 0 0 8px rgba(126, 87, 194, 0.40);
}

label {
    font-weight: 600;
    margin-bottom: 6px;
    color: #4a148c;
}

.btn-primary {
    background: linear-gradient(135deg, #4a148c, #6a1b9a);
    border: none;
    border-radius: 10px;
    padding: 12px 20px;
    font-size: 16px;
    font-weight: 600;
    transition: 0.3s;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #311b92, #4a148c);
    transform: translateY(-2px);
}

hr {
    border-top: 2px solid #ede7f6;
}
</style>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">✨ Add New Slide</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-12">

                    @include('_message')

                    <div class="card slide-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Slide Information</h3>
                        </div>

                        <form method="post" action="{{ url('admin/slide/insert') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="card-body">
                                <div class="row">

                                    <!-- Title -->
                                    <div class="form-group col-md-6">
                                        <label>Slide Title</label>
                                        <input type="text" class="form-control" name="name"
                                               value="{{ old('name') }}" placeholder="Slide title">
                                    </div>

                                    <!-- Button Text -->
                                    <div class="form-group col-md-6">
                                        <label>Button Text (Optional)</label>
                                        <input type="text" class="form-control" name="button_text"
                                               value="{{ old('button_text') }}" placeholder="Example: Learn More">
                                    </div>

                                    <!-- Description -->
                                    <div class="form-group col-md-12">
                                        <label>Description</label>
                                        <textarea class="form-control" rows="4" name="description"
                                                  placeholder="Enter slide description">{{ old('description') }}</textarea>
                                    </div>

                                    <!-- Link -->
                                    <div class="form-group col-md-12">
                                        <label>Button Link (Optional)</label>
                                        <input type="text" class="form-control" name="link"
                                               value="{{ old('link') }}" placeholder="https://example.com">
                                    </div>

                                    <!-- Background Image -->
                                    <div class="form-group col-md-6">
                                        <label>Background Image</label>
                                        <input type="file" class="form-control" name="background_image">
                                        <small class="text-muted">Recommended: 1920x700</small>
                                    </div>

                                    <!-- Foreground Image -->
                                    <div class="form-group col-md-6">
                                        <label>Foreground Image (Right Side)</label>
                                        <input type="file" class="form-control" name="image">
                                        <small class="text-muted">Recommended: 520x320</small>
                                    </div>

                                </div>
                            </div>

                            <div class="card-footer text-end">
                                <button class="btn btn-primary px-4">Save Slide</button>
                            </div>

                        </form>

                    </div>

                </div>
            </div>

        </div>
    </section>

</div>

@endsection
