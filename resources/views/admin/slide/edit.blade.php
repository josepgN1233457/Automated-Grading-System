@extends('layouts.app')
@section('content')

<style>
.page-header-title { font-weight: 700; font-size: 28px; color: #4a148c; }

.slide-card {
    border: none;
    border-radius: 20px;
    background: #ffffff;
    box-shadow: 0px 8px 25px rgba(76, 0, 130, 0.20);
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
}
textarea {
    border-radius: 10px;
    border: 1px solid #d1c4e9;
    padding: 10px;
}
.form-control:focus, textarea:focus {
    border-color: #7e57c2;
    box-shadow: 0 0 8px rgba(126,87,194,.40);
}
label {
    font-weight: 600;
    color:#4a148c;
}
.btn-primary {
    background: linear-gradient(135deg,#4a148c,#6a1b9a);
    border: none;
    padding:12px 20px;
    border-radius:10px;
    font-weight:600;
}
.btn-primary:hover {
    background: linear-gradient(135deg,#311b92,#4a148c);
}

.image-card {
    background: #f7f5fb;
    border-radius: 16px;
    padding: 18px;
    text-align: center;
    box-shadow: inset 0 0 0 2px #e0d7ff;
    transition: 0.2s ease;
}
.image-card:hover {
    box-shadow: inset 0 0 0 2px #7e57c2, 0 8px 20px rgba(126,87,194,.25);
}
.image-card label {
    font-size: 15px;
    margin-bottom: 10px;
    display: block;
}
.image-preview {
    width: 100%;
    height: 200px;
    background: #fff;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 2px dashed #c5b6f2;
}
.image-preview img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}
.image-upload {
    margin-top: 12px;
}
</style>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">✨ Edit Slide</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-12">

                    @include('_message')

                    <div class="card slide-card">
                        <div class="card-header">
                            <h3 class="card-title mb-0">Update Slide Details</h3>
                        </div>

                        <form method="post" action="{{ url('admin/slide/update/'.$getRecord->id) }}" enctype="multipart/form-data">
                            @csrf

                            <div class="card-body">
                                <div class="row">

                                    <div class="form-group col-md-6">
                                        <label>Slide Title</label>
                                        <input type="text" class="form-control" name="name"
                                               value="{{ old('name', $getRecord->name) }}">
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label>Button Text</label>
                                        <input type="text" class="form-control" name="button_text"
                                               value="{{ old('button_text', $getRecord->button_text) }}">
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label>Description</label>
                                        <textarea class="form-control" rows="4" name="description">{{ old('description', $getRecord->description) }}</textarea>
                                    </div>

                                    <div class="form-group col-md-12">
                                        <label>Link</label>
                                        <input type="text" class="form-control" name="link"
                                               value="{{ old('link', $getRecord->link) }}">
                                    </div>

                                    <!-- Background Image -->
                                    <div class="form-group col-md-6">
                                        <div class="image-card">
                                            <label>Background Image</label>
                                            <div class="image-preview">
                                                @if($getRecord->background_image)
                                                    <img src="{{ url('upload/slider/'.$getRecord->background_image) }}">
                                                @else
                                                    <span class="text-muted">No Image</span>
                                                @endif
                                            </div>
                                            <div class="image-upload">
                                                <input type="file" class="form-control" name="background_image">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Foreground Image -->
                                    <div class="form-group col-md-6">
                                        <div class="image-card">
                                            <label>Foreground Image</label>
                                            <div class="image-preview">
                                                @if($getRecord->image)
                                                    <img src="{{ url('upload/slider/'.$getRecord->image) }}">
                                                @else
                                                    <span class="text-muted">No Image</span>
                                                @endif
                                            </div>
                                            <div class="image-upload">
                                                <input type="file" class="form-control" name="image">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="card-footer text-end">
                                <button class="btn btn-primary px-4">Save Changes</button>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

@endsection
