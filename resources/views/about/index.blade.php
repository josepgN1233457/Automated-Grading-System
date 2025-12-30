@extends('layouts.frontend')
@section('content')

<style>
    body {
        background: linear-gradient(180deg, #f5f7fb, #eef2f7);
    }

    .about-wrapper {
        padding: 60px 15px;
    }

    .about-card {
        border: none;
        border-radius: 22px;
        background: #ffffff;
        box-shadow: 0 20px 45px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .about-header {
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: white;
        padding: 35px 30px;
        text-align: center;
    }

    .about-header h2 {
        margin: 0;
        font-size: 30px;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .about-body {
        padding: 45px 40px;
    }

    .about-image {
        max-height: 320px;
        width: 100%;
        object-fit: cover;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
    }

    .about-text {
        font-size: 16px;
        line-height: 1.8;
        color: #374151;
    }

    .about-divider {
        height: 4px;
        width: 80px;
        margin: 20px auto 0;
        background: linear-gradient(90deg, #2563eb, #06b6d4);
        border-radius: 2px;
    }

    @media (max-width: 768px) {
        .about-body {
            padding: 30px 22px;
        }

        .about-header h2 {
            font-size: 24px;
        }
    }
</style>

<div class="about-wrapper">
    <div class="container">
        <div class="card about-card">

            <div class="about-header">
                <h2>{{ $about->school_name ?? 'Our School' }}</h2>
                <div class="about-divider"></div>
            </div>

            <div class="about-body">
                <div class="row align-items-center g-4">

                    {{-- Image Column --}}
                    @if($about && $about->getImage())
                        <div class="col-md-5">
                            <img src="{{ $about->getImage() }}"
                                 class="about-image"
                                 alt="School Image">
                        </div>
                    @endif

                    {{-- Text Column --}}
                    <div class="{{ ($about && $about->getImage()) ? 'col-md-7' : 'col-12' }}">
                        <div class="about-text">
                            {!! $about->description !!}
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
