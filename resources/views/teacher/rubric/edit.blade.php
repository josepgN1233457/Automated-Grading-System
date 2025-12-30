@extends('layouts.app')

@section('style')
<style>
    .page-header-title { font-weight:700; font-size:28px; color:#1a237e; }
    .rubric-card { border:none; border-radius:20px; background:#fff; box-shadow:0 8px 25px rgba(63,81,181,.25); }
    .rubric-card .card-header { background:linear-gradient(135deg,#283593,#3f51b5,#7986cb); color:#fff; border-radius:20px 20px 0 0; padding:25px 20px; }
    .form-control { height:46px; border-radius:10px; border:1px solid #c5cae9; padding-left:14px; }
    .drag-handle { cursor:grab; font-size:18px; color:#3f51b5; text-align:center; width:40px; }
</style>
@endsection

@section('content')
<div class="content-wrapper">
<section class="content-header">
    <div class="container-fluid">
        <h1 class="page-header-title">✏️ Edit Rubric</h1>
    </div>
</section>

<section class="content">
<div class="container-fluid">

<form method="POST" action="{{ url('teacher/rubric/update/'.$rubric->id) }}">
@csrf

<div class="card rubric-card">

<div class="card-header">
    <h3 class="card-title mb-0">Update Rubric Criteria</h3>
</div>

<div class="card-body">

<div class="form-group mb-3">
    <label>Rubric Name</label>
    <input type="text" name="name" value="{{ $rubric->name }}" class="form-control" required>
</div>

<div class="table-responsive">
<table class="table table-bordered">
<thead>
<tr>
    <th width="5%">↕</th>
    <th width="60%">Criteria Title</th>
    <th width="20%">Max Marks</th>
    <th width="5%">🗑</th>
</tr>
</thead>

<tbody id="sortable">
@foreach($rubric->items as $item)
<tr data-id="{{ $item->id }}">
    <td class="drag-handle">☰</td>
    <td>
        <input name="items[{{ $item->id }}][title]" value="{{ $item->title }}" class="form-control" required>
    </td>
    <td>
        <input name="items[{{ $item->id }}][max]" value="{{ $item->max }}" type="number" min="1" class="form-control" required>
    </td>
    <td class="text-center">
        <a href="{{ url('admin/rubric/item/delete/'.$item->id) }}"
           onclick="return confirm('Delete row?')"
           class="btn btn-sm btn-danger">🗑</a>
    </td>
</tr>
@endforeach
</tbody>
</table>
</div>

<button type="button" class="btn btn-secondary mt-2" onclick="addRow()">+ Add Row</button>

</div>

<div class="card-footer text-end">
    <button class="btn btn-primary">Update Rubric</button>
</div>

</div>
</form>

</div>
</section>
</div>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

<script>
let newIndex = 0;

function addRow() {
    document.getElementById('sortable').insertAdjacentHTML('beforeend', `
        <tr>
            <td class="drag-handle">☰</td>
            <td><input name="new_items[${newIndex}][title]" class="form-control" placeholder="Criteria title"></td>
            <td><input name="new_items[${newIndex}][max]" type="number" class="form-control" placeholder="Max marks"></td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)">🗑</button>
            </td>
        </tr>
    `);
    newIndex++;
}

function removeRow(btn) {
    btn.closest('tr').remove();
}

new Sortable(document.getElementById('sortable'), {
    animation: 150,
    handle: '.drag-handle',
    onEnd() {
        let order = [];
        document.querySelectorAll('#sortable tr[data-id]').forEach(tr => {
            order.push(tr.dataset.id);
        });

        fetch("{{ url('teacher/rubric/reorder') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ order })
        });
    }
});
</script>
@endsection
