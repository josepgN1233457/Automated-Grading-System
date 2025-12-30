@extends('layouts.app')

@section('content')
<style> /* keep your styles unchanged */ </style>

<div class="content-wrapper">
<section class="content-header">
    <div class="container-fluid d-flex justify-content-between align-items-center">
        <h1 class="mb-2">📋 My Rubrics</h1>
        <a href="{{ url('teacher/rubric/add') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Rubric
        </a>
    </div>
</section>

<section class="content">
<div class="container-fluid">

<div class="card shadow-sm">
<div class="card-header bg-info text-white">
    <h3 class="card-title">Rubric Records</h3>
</div>

<div class="card-body p-0 tableFixHead">
<table class="table table-striped table-bordered mb-0">
<thead>
<tr>
    <th>#</th>
    <th>Rubric Name</th>
    <th width="180">Action</th>
</tr>
</thead>
<tbody>
@forelse($rubrics as $index => $r)
<tr>
    <td>{{ $index + 1 }}</td>
    <td>{{ $r->name }}</td>
    <td>
        <a href="{{ url('teacher/rubric/edit/'.$r->id) }}" class="btn btn-sm btn-primary">Edit</a>
        <a href="{{ url('teacher/rubric/delete/'.$r->id) }}"
           onclick="return confirm('Delete rubric?')"
           class="btn btn-sm btn-danger">Delete</a>
    </td>
</tr>
@empty
<tr>
    <td colspan="3" class="text-center text-muted">No rubric found</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>

</div>
</section>
</div>
@endsection
