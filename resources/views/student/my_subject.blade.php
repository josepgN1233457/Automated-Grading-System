@extends('layouts.app')

@section('style')
<style>
    body {
        background: #f4f6f9;
    }

    .page-title {
        font-size: 26px;
        font-weight: 700;
        color: #2c3e50;
    }

    .subject-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }

    .subject-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }

    .subject-card .card-header {
        background: linear-gradient(135deg, #36b9cc, #1cc88a);
        color: #fff;
        font-weight: 600;
        font-size: 18px;
        padding: 18px 24px;
        border-radius: 16px 16px 0 0;
    }

    .subject-table th {
        background: #f8f9fc;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 12px;
        color: #6c757d;
    }

    .subject-table td,
    .subject-table th {
        padding: 14px 16px;
        vertical-align: middle;
    }

    .subject-table tbody tr:hover {
        background-color: #f1f4ff;
    }

    .badge-type {
        background: #e8f5e9;
        color: #2e7d32;
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .subject-card .card-header {
            font-size: 16px;
        }

        .subject-table td,
        .subject-table th {
            font-size: 13px;
            padding: 10px;
        }
    }
</style>
@endsection

@section('content')
<div class="content-wrapper">

    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="page-title">My Subject</h1>
                </div>
            </div>
        </div>
    </section>

    <!-- Main -->
    <section class="content">
        <div class="container-fluid">

            @include('_message')

            <div class="card subject-card">
                <div class="card-header">
                    <i class="fas fa-book mr-2"></i> My Subject List
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table subject-table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Subject Name</th>
                                    <th>Subject Type</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($getRecord as $value)
                                <tr>
                                    <td>{{ $value->subject_name }}</td>
                                    <td>
                                        <span class="badge-type">{{ $value->subject_type }}</span>
                                    </td>
                                </tr>
                                @endforeach

                                @if($getRecord->isEmpty())
                                <tr>
                                    <td colspan="2" class="text-center text-muted p-4">
                                        No subjects assigned.
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </section>
</div>
@endsection
