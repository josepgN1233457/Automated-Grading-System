@extends('layouts.app')
@section('content')

<style>
    /* Page background */
    .content-wrapper {
        background: #f4f6f9;
    }

    /* Document layout */
    .notice-document {
        background: #ffffff;
        max-width: 900px;
        padding: 40px 50px;
        margin: 20px 0;
        border-radius: 6px;
    }

    .notice-document * {
        text-align: left !important;
    }

    .notice-title {
        font-size: 26px;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .notice-meta {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .notice-message {
        font-size: 15px;
        line-height: 1.8;
        margin-top: 20px;
    }

    .notice-image {
        width: 100%;
        max-width: 700px;
        margin: 20px 0;
        border-radius: 8px;
        display: block;
    }

    .notice-table-image {
        width: 100%;
        margin-top: 30px;
        border-radius: 6px;
    }

    .notice-footer {
        margin-top: 50px;
        padding-top: 20px;
        border-top: 1px solid #ddd;
    }

    .notice-footer img {
        height: 60px;
        margin-bottom: 10px;
    }

    .notice-footer h5 {
        margin: 5px 0;
        font-weight: 600;
    }

    .notice-footer p {
        margin: 0;
        color: #555;
        font-size: 14px;
    }

</style>

<div class="content-wrapper">

    <!-- HEADER -->
    <section class="content-header">
        <div class="container-fluid">
            <h1>
                <i class="fas fa-file-alt"></i> Notice Details
            </h1>
        </div>
    </section>

    <!-- CONTENT -->
    <section class="content">
        <div class="container-fluid">

            <div class="notice-document">

                {{-- TITLE --}}
                <div class="notice-title">
                    {{ $notice->title }}
                </div>

                {{-- META --}}
                <div class="notice-meta">
                    📅 Notice Date:
                    <strong>{{ date('d M Y', strtotime($notice->notice_date)) }}</strong>
                </div>

                {{-- EVENT IMAGE --}}
                @if(!empty($notice->getEventImage()))
                    <img src="{{ $notice->getEventImage() }}" class="notice-image">
                @endif

                {{-- MESSAGE --}}
                <div class="notice-message">
                    {!! $notice->message !!}
                </div>

                {{-- TABLE IMAGE --}}
                @if(!empty($notice->getTableImage()))
                    <img src="{{ $notice->getTableImage() }}" class="notice-table-image">
                @endif

                {{-- FOOTER (SCHOOL INFO FROM SETTING) --}}
                <div class="notice-footer">
                    @if(!empty($setting->logo))
                        <img src="{{ url('upload/setting/'.$setting->logo) }}">
                    @endif

                    <h5>{{ $setting->school_name }}</h5>
                    <p>{{ $setting->address }}</p>
                </div>

                {{-- BACK BUTTON --}}
                <a href="{{ url()->previous() }}" class="btn btn-secondary mt-4">
                    <i class="fas fa-arrow-left"></i> Back
                </a>

            </div>

        </div>
    </section>

</div>
@endsection
