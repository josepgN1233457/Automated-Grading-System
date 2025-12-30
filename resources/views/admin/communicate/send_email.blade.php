@extends('layouts.app')

@section('style')
<link rel="stylesheet" href="{{ url('public/plugins/select2/css/select2.min.css') }}">

<style>
    /* ===================== PURPLE COMMUNICATION THEME ===================== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #4a148c;
    }

    .mail-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0px 8px 25px rgba(156, 39, 176, 0.20);
        transition: 0.3s ease-in-out;
    }
    .mail-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 30px rgba(156, 39, 176, 0.35);
    }

    .mail-card .card-header {
        background: linear-gradient(135deg, #6a1b9a, #8e24aa, #ab47bc);
        color: white !important;
        border-radius: 20px 20px 0 0;
        padding: 25px 20px;
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #4a148c;
    }

    .form-control,
    .select2-container .select2-selection--single {
        height: 48px;
        border-radius: 10px;
        border: 1px solid #e1bee7;
        padding-left: 15px;
        font-size: 15px;
        transition: 0.2s ease;
    }

    .form-control:focus {
        border-color: #8e24aa;
        box-shadow: 0 0 8px rgba(142, 36, 170, 0.40);
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 46px;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 46px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #6a1b9a, #8e24aa);
        border: none;
        border-radius: 10px;
        padding: 12px 26px;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #4a148c, #6a1b9a);
        transform: translateY(-2px);
    }

    .checkbox-inline label {
        margin-right: 30px;
        font-weight: 500;
        cursor: pointer;
    }

    .image-upload-box {
        border: 2px dashed #ce93d8;
        border-radius: 12px;
        padding: 16px;
        text-align: center;
        cursor: pointer;
        transition: 0.3s;
    }
    .image-upload-box:hover {
        background: #f3e5f5;
    }
    .preview-img {
        margin-top: 12px;
        max-width: 100%;
        border-radius: 10px;
        display: none;
    }
    .preview-img.small {
        max-width: 200px;
    }

</style>
@endsection

@section('content')
<div class="content-wrapper">

    <!-- Page Header -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">📧 Send Email</h1>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-12">

                    <div class="card mail-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Compose Message</h3>
                        </div>

                        <form method="POST" action="" enctype="multipart/form-data">

                            {{ csrf_field() }}

                            <div class="card-body">

                                <!-- Subject -->
                                <div class="form-group">
                                    <label>Subject <span class="text-danger">*</span></label>
                                    <input type="text"
                                           class="form-control"
                                           name="subject"
                                           required
                                           placeholder="Email subject">
                                </div>

                                <!-- User -->
                                <div class="form-group">
                                    <label>User (Student / Parent / Teacher)</label>
                                    <select name="user_id"
                                            class="form-control select2"
                                            style="width: 100%;">
                                        <option value="">Select User</option>
                                    </select>
                                </div>

                                <!-- Message To -->
                                <div class="form-group">
                                    <label style="display:block;">Message To</label>
                                    <label class="mr-4">
                                        <input type="checkbox" value="3" name="message_to[]"> Student
                                    </label>
                                    <label class="mr-4">
                                        <input type="checkbox" value="4" name="message_to[]"> Parent
                                    </label>
                                    <label>
                                        <input type="checkbox" value="2" name="message_to[]"> Teacher
                                    </label>
                                </div>

                                <!-- Message -->
                                <div class="form-group">
                                    <label>Message</label>
                                    <textarea id="compose-textarea"
                                              name="message"
                                              class="form-control"
                                              style="height:300px"></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Event Image (Banner)</label>

                                    <div class="image-upload-box">
                                        <input type="file"
                                            name="event_image"
                                            id="eventImageInput"
                                            class="form-control"
                                            accept="image/*">
                                        <small class="text-muted">
                                            Recommended: wide image (banner style)
                                        </small>

                                        <img id="eventImagePreview" class="preview-img">
                                    </div>
                                </div>

                                <!-- TABLE IMAGE -->
                                <div class="form-group">
                                    <label>Table Image (Optional)</label>

                                    <div class="image-upload-box">
                                        <input type="file"
                                            name="table_image"
                                            id="tableImageInput"
                                            class="form-control"
                                            accept="image/*">
                                        <small class="text-muted">
                                            Small supporting image
                                        </small>

                                        <img id="tableImagePreview" class="preview-img small">
                                    </div>
                                </div>

                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary">
                                    Send Email
                                </button>
                            </div>

                        </form>

                    </div><!-- mail-card -->

                </div>
            </div>

        </div>
    </section>
</div>
@endsection

@section('script')
<script src="{{ url('public/plugins/summernote/summernote-bs4.min.js') }}"></script>
<script src="{{ url('public/plugins/select2/js/select2.full.min.js') }}"></script>

<script>
$(function () {

    $('.select2').select2({
        ajax: {
            url: '{{ url('admin/communicate/search_user') }}',
            dataType: 'json',
            delay: 250,
            data: function (data) {
                return {
                    search: data.term,
                };
            },
            processResults: function (response) {
                return {
                    results: response
                };
            },
            cache: true
        }
    });

    $('#compose-textarea').summernote({
        height: 200
    });

});

function previewImage(input, previewId) {
    const file = input.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (e) {
        const img = document.getElementById(previewId);
        img.src = e.target.result;
        img.style.display = 'block';
    };
    reader.readAsDataURL(file);
}

$('#eventImageInput').on('change', function () {
    previewImage(this, 'eventImagePreview');
});

$('#tableImageInput').on('change', function () {
    previewImage(this, 'tableImagePreview');
});
</script>
@endsection
