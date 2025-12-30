@extends('layouts.app')

@section('style')
<style>
    body {
        background: #f4f6f9;
    }

    .submit-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.1);
        margin-top: 30px;
    }

    .submit-card .card-header {
        background: linear-gradient(135deg, #4e73df, #1cc88a);
        color: #fff;
        font-weight: 600;
        font-size: 20px;
        padding: 20px;
        border-radius: 16px 16px 0 0;
        text-align: center;
    }

    .submit-card .card-body {
        padding: 30px;
    }

    .file-upload {
        border: 2px dashed #4e73df;
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        cursor: pointer;
        background: #f8f9ff;
        transition: 0.3s;
    }

    .file-upload:hover {
        background: #eef2ff;
    }

    .file-upload input {
        display: none;
    }

    .submit-btn {
        background: linear-gradient(135deg, #36b9cc, #1cc88a);
        border: none;
        border-radius: 25px;
        padding: 10px 30px;
        font-size: 16px;
        font-weight: 600;
        color: #fff;
        transition: 0.3s;
    }

    .submit-btn:hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-title text-center">Submit My Homework</h1>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid d-flex justify-content-center">
            <div class="col-md-8">

                <div class="card submit-card">
                    <div class="card-header">
                        <i class="fas fa-upload mr-2"></i> Upload Your Homework
                    </div>

                    <form method="post" enctype="multipart/form-data">
                        {{ csrf_field() }}

                        <div class="card-body">

                            <label class="file-upload mb-4">
                                <i class="fas fa-cloud-upload-alt fa-2x mb-2"></i><br>
                                <strong>Click to select file</strong>
                                <span class="text-muted d-block">(PDF, DOCX, ZIP, Images)</span>
                                <input type="file" name="document_file">
                            </label>

                            <div class="form-group">
                                <label>Description <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="description"></textarea>
                            </div>

                        </div>

                        <div class="card-footer text-center">
                            <button type="submit" class="submit-btn">
                                <i class="fas fa-paper-plane mr-1"></i> Submit Homework
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </section>
</div>
@endsection

@section('script')
<script src="{{ url('public/plugins/summernote/summernote-bs4.min.js') }}"></script>

<script>
$(function () {
    $('textarea[name="description"]').summernote({
        height: 220,
        placeholder: 'Write your homework description here...'
    });
});
</script>
@endsection
