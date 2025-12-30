@extends('layouts.app')
@section('content')

<style>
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
        overflow: hidden;
    }

    .admin-card:hover {
        transform: translateY(-3px);
        box-shadow: 0px 14px 28px rgba(0,0,0,0.12);
    }

    .admin-card .card-header {
        background: linear-gradient(135deg, #4c6ef5, #15aabf);
        color: white;
        padding: 25px 20px;
    }

    .admin-card .card-header h3 {
        margin: 0;
        font-weight: 700;
        font-size: 20px;
    }

    .form-control {
        height: 48px;
        border-radius: 10px;
        font-size: 15px;
        padding-left: 15px;
        border: 1px solid #cbd5e0;
    }

    textarea.form-control {
        height: auto;
        padding-top: 12px;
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
        padding: 10px 22px;
        font-size: 15px;
        font-weight: 600;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #364fc7, #0b7285);
        transform: translateY(-1px);
    }

    .image-preview {
        height: 120px;
        border-radius: 12px;
        border: 3px solid #4c6ef5;
        margin-top: 10px;
    }
</style>

<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">
                <i class="fas fa-info-circle"></i> About School
            </h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">

            @include('_message')

            <div class="row justify-content-center">
                <div class="col-md-9">

                    <div class="card admin-card">

                        <div class="card-header">
                            <h3>Edit School Information</h3>
                        </div>

                        <form method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="card-body">

                                <div class="form-group mb-3">
                                    <label>School Name</label>
                                    <input type="text"
                                           class="form-control"
                                           name="school_name"
                                           value="{{ $about->school_name ?? '' }}"
                                           required>
                                </div>

                                <div class="form-group mb-3">
                                    <label>School Image</label>
                                    <input type="file" class="form-control" name="image">

                                    @if(!empty($about) && $about->getImage())
                                        <img src="{{ $about->getImage() }}"
                                             class="image-preview">
                                    @endif
                                </div>

                                <div class="form-group mb-3">
                                    <label>Description</label>
                                    <textarea name="description"
                                              id="about-textarea"
                                              class="form-control"
                                              style="height:300px;">{{ $about->description ?? '' }}</textarea>
                                </div>

                            </div>

                            <div class="card-footer text-end">
                                <button class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save
                                </button>
                            </div>

                        </form>

                    </div>

                </div>
            </div>

        </div>
    </section>

</div>

@endsection


@section('script')
<script src="{{ url('public/dist/plugins/summernote/summernote-bs4.min.js') }}"></script>
<script>
    $('#about-textarea').summernote({
        height: 250
    });
</script>
@endsection
