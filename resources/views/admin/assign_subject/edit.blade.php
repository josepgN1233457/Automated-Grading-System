@extends('layouts.app')
@section('content')

<style>
    /* ===================== EMERALD GREEN THEME ===================== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #1b5e20;
    }

    .assign-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0px 8px 25px rgba(76, 175, 80, 0.25);
        transition: 0.3s ease-in-out;
    }
    .assign-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 38px rgba(46, 125, 50, 0.35);
    }

    .assign-card .card-header {
        background: linear-gradient(135deg, #1b5e20, #2e7d32, #43a047);
        color: white;
        border-radius: 20px 20px 0 0;
        padding: 25px;
    }

    .form-control {
        height: 48px;
        border-radius: 10px;
        border: 1px solid #c8e6c9;
        font-size: 15px;
        padding-left: 15px;
        transition: 0.25s;
    }

    .form-control:focus {
        border-color: #2e7d32;
        box-shadow: 0 0 8px rgba(76, 175, 80, 0.40);
    }

    label {
        font-weight: 600;
        color: #1b5e20;
    }

    /* Checkbox Styling */
    .subject-checkbox label {
        font-weight: normal !important;
        color: #1b5e20;
        cursor: pointer;
    }

    .subject-checkbox input[type="checkbox"] {
        transform: scale(1.2);
        margin-right: 8px;
        accent-color: #2e7d32;
    }

    /* Button */
    .btn-primary {
        background: linear-gradient(135deg, #1b5e20, #2e7d32);
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: 16px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #114c17, #1b5e20);
        transform: translateY(-2px);
    }
</style>


<div class="content-wrapper">

    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">💚 Edit Assign Subject</h1>
        </div>
    </section>


    <section class="content">
        <div class="container-fluid">

            <div class="row justify-content-center">
                <div class="col-md-12">

                    <div class="card assign-card">

                        <div class="card-header">
                            <h3 class="card-title mb-0">Update Assigned Subjects</h3>
                        </div>

                        <form method="post" action="">
                            {{ csrf_field() }}

                            <div class="card-body">

                                <!-- Class Name -->
                                <div class="form-group">
                                    <label>Class Name <span class="text-danger">*</span></label>
                                    <select name="class_id" class="form-control" required>
                                        <option value="">Select</option>
                                        @foreach($getClass as $class)
                                            <option {{ $getRecord->class_id == $class->id ? 'selected' : '' }}
                                                value="{{ $class->id }}">
                                                {{ $class->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Subject List with Checked Values -->
                                <div class="form-group subject-checkbox">
                                    <label>Subject Name <span class="text-danger">*</span></label>

                                    @foreach($getSubject as $subject)
                                        @php
                                            $checked = "";
                                        @endphp

                                        @foreach($getAssignSubjectID as $subjectAssign)
                                            @if($subjectAssign->subject_id == $subject->id)
                                                @php $checked = "checked"; @endphp
                                            @endif
                                        @endforeach

                                        <div>
                                            <label>
                                                <input type="checkbox" {{ $checked }}
                                                       value="{{ $subject->id }}"
                                                       name="subject_id[]">
                                                {{ $subject->name }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label>Status <span class="text-danger">*</span></label>
                                    <select name="status" class="form-control">
                                        <option {{ $getRecord->status == 0 ? 'selected' : '' }} value="0">Active</option>
                                        <option {{ $getRecord->status == 1 ? 'selected' : '' }} value="1">Inactive</option>
                                    </select>
                                </div>

                            </div>

                            <div class="card-footer text-end">
                                <button type="submit" class="btn btn-primary px-4">Update</button>
                            </div>

                        </form>

                    </div><!-- assign-card -->
                </div>
            </div>

        </div>
    </section>

</div>

@endsection
