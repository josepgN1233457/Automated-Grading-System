@extends('layouts.app')
@section('content')

<style>
.notice-row {
    background: #ffffff;
    border-radius: 10px;
    padding: 16px 20px;
    margin-bottom: 12px;
    box-shadow: 0 6px 18px rgba(12,56,100,0.06);
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.notice-left {
    max-width: 75%;
}
.notice-title {
    font-weight: 600;
    font-size: 1.05rem;
    color: #1b4965;
}
.notice-desc {
    font-size: 0.92rem;
    color: #555;
    margin-top: 4px;
}
.notice-date {
    font-size: 0.85rem;
    color: #888;
    margin-top: 6px;
}
.notice-actions .btn {
    margin-left: 6px;
}
@media(max-width:768px){
    .notice-row {
        flex-direction: column;
        align-items: flex-start;
    }
    .notice-left {
        max-width: 100%;
    }
    .notice-actions {
        margin-top: 10px;
    }
}
</style>

<div class="content-wrapper">

<!-- HEADER -->
<section class="content-header">
    <div class="container-fluid">
        <h1>
            <i class="fas fa-bullhorn"></i> My Student Notice Board
        </h1>
    </div>
</section>

<!-- CONTENT -->
<section class="content">
<div class="container-fluid">

@include('_message')

<!-- 🔍 SEARCH (KEEP YOUR LOGIC) -->
<div class="card shadow-sm mb-3">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title">
            <i class="fas fa-search mr-2"></i> Search Notice Board
        </h3>
    </div>

    <form method="get" action="">
        <div class="card-body">
            <div class="row">

                <div class="col-md-4 col-12 mb-2">
                    <label class="font-weight-bold">Title</label>
                    <input type="text"
                           name="title"
                           value="{{ Request::get('title') }}"
                           class="form-control"
                           placeholder="Search by title">
                </div>

                <div class="col-md-3 col-12 mb-2">
                    <label class="font-weight-bold">Notice Date From</label>
                    <input type="date"
                           name="notice_date_from"
                           value="{{ Request::get('notice_date_from') }}"
                           class="form-control">
                </div>

                <div class="col-md-3 col-12 mb-2">
                    <label class="font-weight-bold">Notice Date To</label>
                    <input type="date"
                           name="notice_date_to"
                           value="{{ Request::get('notice_date_to') }}"
                           class="form-control">
                </div>

                <div class="col-md-2 col-12 mb-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>

<!-- 📋 NOTICE LIST -->
@forelse($getRecord as $value)
<div class="notice-row">

    <!-- LEFT -->
    <div class="notice-left">
        <div class="notice-title">
            {{ $value->title }}
        </div>

        <div class="notice-desc">
            {{ \Illuminate\Support\Str::words(strip_tags($value->message), 25, '...') }}
        </div>

        <div class="notice-date">
            📅 {{ date('d M Y', strtotime($value->notice_date)) }}
        </div>
    </div>

    <!-- RIGHT -->
    <div class="notice-actions">
        <a href="{{ url('notice-board/view/'.$value->id) }}"
           class="btn btn-sm btn-outline-primary">
            <i class="fas fa-eye"></i> View
        </a>
    </div>

</div>
@empty
<div class="alert alert-warning text-center">
    No notices found
</div>
@endforelse

<!-- PAGINATION -->
<div class="float-right mt-3">
    {!! $getRecord->appends(Request::except('page'))->links() !!}
</div>

</div>
</section>

</div>
@endsection
