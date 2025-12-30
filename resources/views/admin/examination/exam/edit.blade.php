@extends('layouts.app')
@section('content')

<style>
    /* ===================== ORANGE EXAM THEME ===================== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #e65100;
    }

    .exam-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0px 8px 25px rgba(255, 152, 0, 0.25);
        transition: 0.3s ease-in-out;
    }
    .exam-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 30px rgba(255, 152, 0, 0.40);
    }

    .exam-card .card-header {
        background: linear-gradient(135deg, #ef6c00, #fb8c00, #ffb74d);
        color: white !important;
        border-radius: 20px 20px 0 0;
        padding: 25px 20px;
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #e65100;
    }

    .form-control {
        height: 48px;
        border-radius: 10px;
        border: 1px solid #ffe0b2;
        padding-left: 15px;
        font-size: 15px;
        transition: 0.2s ease;
    }

    textarea.form-control {
        height: 120px;
    }

    .form-control:focus {
        border-color: #fb8c00;
        box-shadow: 0 0 8px rgba(251, 140, 0, 0.40);
    }

    .btn-primary {
        background: linear-gradient(135deg, #ef6c00, #fb8c00);
        border: none;
        border-radius: 10px;
        padding: 12px 26px;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #e65100, #ef6c00);
        transform: translateY(-2px);
    }

</style>

<div class="content-wrapper">

    <!-- Page Header -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">✏️ Edit Exam</h1>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-12">

                    <div class="card exam-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Update Exam Information</h3>
                        </div>

                        <form method="POST" action="">
                            {{ csrf_field() }}

                            <div class="card-body">

                                <!-- Exam Name -->
                                <div class="form-group">
                                    <label>Exam Name <span class="text-danger">*</span></label>
                                    <input type="text"
                                           class="form-control"
                                           name="name"
                                           value="{{ $getRecord->name }}"
                                           required
                                           placeholder="e.g. Midterm Examination">
                                </div>

                                <!-- Note -->
                                <div class="form-group">
                                    <label>Note</label>
                                    <textarea name="note"
                                              class="form-control"
                                              placeholder="Optional notes about this exam">{{ $getRecord->note }}</textarea>
                                </div>

                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary">
                                    Update
                                </button>
                            </div>

                        </form>

                    </div><!-- exam-card -->

                </div>
            </div>

        </div>
    </section>
</div>

@endsection
