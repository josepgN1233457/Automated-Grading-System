@extends('layouts.app')

@section('style')
<style>
    /* ===================== INDIGO RUBRIC THEME ===================== */
    .page-header-title {
        font-weight: 700;
        font-size: 28px;
        color: #1a237e;
    }

    .rubric-card {
        border: none;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0px 8px 25px rgba(63, 81, 181, 0.25);
        transition: 0.3s ease-in-out;
    }
    .rubric-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 30px rgba(63, 81, 181, 0.40);
    }

    .rubric-card .card-header {
        background: linear-gradient(135deg, #283593, #3f51b5, #7986cb);
        color: white !important;
        border-radius: 20px 20px 0 0;
        padding: 25px 20px;
    }

    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #1a237e;
    }

    .form-control {
        height: 46px;
        border-radius: 10px;
        border: 1px solid #c5cae9;
        padding-left: 14px;
        font-size: 15px;
        transition: 0.2s ease;
    }

    .form-control:focus {
        border-color: #3f51b5;
        box-shadow: 0 0 8px rgba(63, 81, 181, 0.40);
    }

    table.table th {
        background: #e8eaf6;
        color: #1a237e;
        font-weight: 600;
    }

    table.table td {
        vertical-align: middle;
    }

    .btn-secondary {
        border-radius: 10px;
        padding: 10px 18px;
        font-weight: 600;
    }

    .btn-success {
        border-radius: 10px;
        padding: 12px 26px;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <!-- Page Header -->
    <section class="content-header">
        <div class="container-fluid">
            <h1 class="page-header-title">📊 Add Rubric</h1>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">

            <form method="POST" action="{{ url('teacher/rubric/insert') }}">

                @csrf

                <div class="card rubric-card">

                    <div class="card-header">
                        <h3 class="card-title mb-0">Rubric Definition</h3>
                    </div>

                    <div class="card-body">

                        <!-- Rubric Name -->
                        <div class="form-group">
                            <label>Rubric Name <span class="text-danger">*</span></label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   required
                                   placeholder="e.g. Project Evaluation Rubric">
                        </div>

                        <!-- Rubric Items -->
                        <div class="table-responsive">
                            <table class="table table-bordered mt-3">
                                <thead>
                                    <tr>
                                        <th width="70%">Criteria Title</th>
                                        <th width="30%">Max Marks</th>
                                    </tr>
                                </thead>
                                <tbody id="items">
                                    <tr>
                                        <td>
                                            <input name="items[0][title]"
                                                   class="form-control"
                                                   required
                                                   placeholder="e.g. Introduction & Background">
                                        </td>
                                        <td>
                                            <input name="items[0][max]"
                                                   type="number"
                                                   class="form-control"
                                                   required
                                                   placeholder="e.g. 10">
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">🗑</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Add Row -->
                        <button type="button"
                                class="btn btn-secondary"
                                onclick="addRow()">
                            + Add Row
                        </button>

                    </div>

                    <div class="card-footer text-end">
                        <button class="btn btn-success">
                            Save Rubric
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </section>
</div>

<script>
let i = 1;

function addRow() {
    document.getElementById('items').insertAdjacentHTML('beforeend', `
        <tr>
            <td>
                <input name="items[${i}][title]"
                       class="form-control"
                       placeholder="Criteria title">
            </td>
            <td>
                <input name="items[${i}][max]"
                       type="number"
                       class="form-control"
                       placeholder="Max marks">
            </td>
            <td class="text-center">
                <button type="button"
                        class="btn btn-sm btn-danger"
                        onclick="removeRow(this)">🗑</button>
            </td>
        </tr>
    `);
    i++;
}

function removeRow(btn) {
    btn.closest('tr').remove();
}
</script>

@endsection
