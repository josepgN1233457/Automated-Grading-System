@extends('layouts.app')
@section('content')

<style>
    /* ===================== BLUE EXAM THEME ===================== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #0d47a1;
    }

    .grade-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0px 8px 25px rgba(33, 150, 243, 0.20);
        transition: 0.3s ease-in-out;
    }
    .grade-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 30px rgba(33, 150, 243, 0.35);
    }

    .grade-card .card-header {
        background: linear-gradient(135deg, #1565c0, #1e88e5, #42a5f5);
        color: white !important;
        border-radius: 20px 20px 0 0;
        padding: 25px 20px;
    }

    .form-control {
        height: 48px;
        border-radius: 10px;
        border: 1px solid #bbdefb;
        padding-left: 15px;
        font-size: 15px;
        transition: 0.2s ease;
    }

    .form-control:focus {
        border-color: #1e88e5;
        box-shadow: 0 0 8px rgba(30, 136, 229, 0.40);
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #0d47a1;
    }

    .btn-primary {
        background: linear-gradient(135deg, #1565c0, #1e88e5);
        border: none;
        border-radius: 10px;
        padding: 12px 24px;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #0d47a1, #1565c0);
        transform: translateY(-2px);
    }
</style>

<div class="content-wrapper">

    <!-- Page Header -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">✏️ Edit Marks Grade</h1>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-12">

                    <div class="card grade-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Update Grade Information</h3>
                        </div>

                        <form method="POST"
                              action="{{ url('admin/examination/marks_grade/edit/'.$getRecord->id) }}">
                            {{ csrf_field() }}

                            <div class="card-body">

                                <!-- Grade Name -->
                                <div class="form-group">
                                    <label>Grade Name <span class="text-danger">*</span></label>
                                    <input type="text"
                                           class="form-control"
                                           name="name"
                                           value="{{ $getRecord->name }}"
                                           required
                                           placeholder="e.g. A, B+, C">
                                </div>

                                <!-- Percent From -->
                                <div class="form-group">
                                    <label>Percent From <span class="text-danger">*</span></label>
                                    <input type="number"
                                           class="form-control"
                                           name="percent_from"
                                           value="{{ $getRecord->percent_from }}"
                                           required
                                           placeholder="e.g. 80">
                                </div>

                                <!-- Percent To -->
                                <div class="form-group">
                                    <label>Percent To <span class="text-danger">*</span></label>
                                    <input type="number"
                                           class="form-control"
                                           name="percent_to"
                                           value="{{ $getRecord->percent_to }}"
                                           required
                                           placeholder="e.g. 100">
                                </div>

                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary">
                                    Update
                                </button>
                            </div>

                        </form>

                    </div><!-- grade-card -->

                </div>
            </div>

        </div>
    </section>

</div>

@endsection
