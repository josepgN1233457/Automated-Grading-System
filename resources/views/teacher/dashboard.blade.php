@extends('layouts.app')
@section('content')

<!-- AOS -->
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<link href="{{ url('public/dist/css/admindashboard.css') }}" rel="stylesheet" type="text/css">


<div class="content-wrapper">

    <!-- Header -->
    <div class="content-header">
        <div class="container-fluid">
            <h1 class="font-weight-bold">Dashboard</h1>
        </div>
    </div>

    <!-- Content -->
    <section class="content">
        <div class="container-fluid">

            <div class="row">

                @php
                    $today = date('Y-m-d');

                    $cards = [



                        // 5. Total Student
                        [
                            'title' => 'Total Student',
                            'value' => $TotalStudent,
                            'icon'  => 'fas fa-user-graduate',
                            'url'   => 'teacher/my_student',
                            'color' => 'neon-green'
                        ],



                        // 7. Total Exam
                        [
                            'title' => 'Total Notice Board',
                            'value' => $TotalNoticeBoard,
                            'icon'  => 'fas fa-file-alt',
                            'url'   => 'teacher/my_notice_board',
                            'color' => 'neon-blue'
                        ],

                        // 8. Total Class
                        [
                            'title' => 'Total Class',
                            'value' => $TotalClass,
                            'icon'  => 'fas fa-school',
                            'url'   => 'teacher/my_class_subject',
                            'color' => 'neon-pink'
                        ],

                        // 9. Total Subject
                        [
                            'title' => 'Total Subject',
                            'value' => $TotalSubject,
                            'icon'  => 'fas fa-book',
                            'url'   => 'teacher/my_class_subject',
                            'color' => 'neon-green'
                        ],
                    ];
                @endphp


                @foreach ($cards as $card)
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4" data-aos="fade-up">
                    <div class="dashboard-card {{ $card['color'] }}">

                        <div class="inner">
                            <h3>{{ $card['value'] }}</h3>
                            <p>{{ $card['title'] }}</p>
                        </div>

                        <div class="icon">
                            <i class="{{ $card['icon'] }}"></i>
                        </div>

                        <a href="{{ url($card['url']) }}" class="small-box-footer">
                            View Details <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
                @endforeach

            </div>

        </div>
    </section>

</div>


<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init({ duration: 700, once: true });</script>

@endsection

