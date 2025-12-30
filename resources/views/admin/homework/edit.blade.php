@extends('layouts.app')

@section('style')
<style>
    /* ===================== TEAL HOMEWORK THEME ===================== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #004d40;
    }

    .homework-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0px 8px 25px rgba(0, 150, 136, 0.25);
        transition: 0.3s ease-in-out;
    }
    .homework-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 30px rgba(0, 150, 136, 0.40);
    }

    .homework-card .card-header {
        background: linear-gradient(135deg, #00695c, #00897b, #4db6ac);
        color: white !important;
        border-radius: 20px 20px 0 0;
        padding: 25px 20px;
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #004d40;
    }

    .form-control {
        height: 48px;
        border-radius: 10px;
        border: 1px solid #b2dfdb;
        padding-left: 15px;
        font-size: 15px;
        transition: 0.2s ease;
    }

    textarea.form-control {
        height: 200px;
    }

    .form-control:focus {
        border-color: #00897b;
        box-shadow: 0 0 8px rgba(0, 137, 123, 0.40);
    }

    .btn-primary {
        background: linear-gradient(135deg, #00695c, #00897b);
        border: none;
        border-radius: 10px;
        padding: 12px 26px;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #004d40, #00695c);
        transform: translateY(-2px);
    }

    .download-btn {
        margin-top: 10px;
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <!-- Page Header -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">✏️ Edit Homework</h1>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-12">

                    <div class="card homework-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Update Homework Information</h3>
                        </div>

                        <form method="POST" action="" enctype="multipart/form-data">
                            {{ csrf_field() }}

                            <div class="card-body">

                                <!-- Class -->
                                <div class="form-group">
                                    <label>Class <span class="text-danger">*</span></label>
                                    <select class="form-control" id="getClass" name="class_id" required>
                                        <option value="">Select Class</option>
                                        @foreach($getClass as $class)
                                            <option value="{{ $class->id }}"
                                                {{ $getRecord->class_id == $class->id ? 'selected' : '' }}>
                                                {{ $class->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Subject -->
                                <div class="form-group">
                                    <label>Subject <span class="text-danger">*</span></label>
                                    <select class="form-control" name="subject_id" id="getSubject" required>
                                        <option value="">Select Subject</option>
                                        @foreach($getSubject as $subject)
                                            <option value="{{ $subject->subject_id }}"
                                                {{ $getRecord->subject_id == $subject->subject_id ? 'selected' : '' }}>
                                                {{ $subject->subject_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Homework Date -->
                                <div class="form-group">
                                    <label>Homework Date <span class="text-danger">*</span></label>
                                    <input type="date"
                                           class="form-control"
                                           name="homework_date"
                                           value="{{ $getRecord->homework_date }}"
                                           required>
                                </div>

                                <!-- Submission Date -->
                                <div class="form-group">
                                    <label>Submission Date <span class="text-danger">*</span></label>
                                    <input type="date"
                                           class="form-control"
                                           name="submission_date"
                                           value="{{ $getRecord->submission_date }}"
                                           required>
                                </div>

                                <!-- Document -->
                                <div class="form-group">
                                    <label>Document</label>
                                    <input type="file"
                                           class="form-control"
                                           name="document_file">

                                    @if(!empty($getRecord->getDocument()))
                                        <a href="{{ $getRecord->getDocument() }}"
                                           class="btn btn-primary download-btn"
                                           download>
                                            Download Current Document
                                        </a>
                                    @endif
                                </div>

                                <!-- Description -->
                                <div class="form-group">
                                    <label>Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control"
                                              name="description">{{ $getRecord->description }}</textarea>
                                </div>

                                <!-- Rubric -->
                                <div class="form-group">
                                    <label>Rubric <span class="text-danger">*</span></label>
                                    <select class="form-control" name="rubric_id" required>
                                        <option value="">Select Rubric</option>
                                        @foreach($rubrics as $rubric)
                                            <option value="{{ $rubric->id }}"
                                                {{ $getRecord->rubric_id == $rubric->id ? 'selected' : '' }}>
                                                {{ $rubric->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary">
                                    Update
                                </button>
                            </div>

                        </form>

                    </div><!-- homework-card -->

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

    // Summernote
    $('textarea[name="description"]').summernote({
        height: 200
    });

    // Load subject by class
    $('#getClass').change(function () {
        var class_id = $(this).val();

        $.ajax({
            type: "POST",
            url: "{{ url('admin/ajax_get_subject') }}",
            data: {
                _token: "{{ csrf_token() }}",
                class_id: class_id
            },
            dataType: "json",
            success: function (data) {
                $('#getSubject').html(data.success);
            }
        });
    });

});
</script>
@endsection
