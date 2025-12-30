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

                        // 1. All Time Received Payment
                        [
                            'title' => 'All Time Received Payment',
                            'value' => '$'. number_format($TotalFees, 2),
                            'icon'  => 'ion ion-bag',
                            'url'   => 'admin/fees_collection/collect_fees_report',
                            'color' => 'neon-blue'
                        ],

                        // 2. Today Received Payment
                        [
                            'title' => 'Today Received Payment',
                            'value' => '$' . number_format($TotalTodayFees, 2),
                            'icon'  => 'ion ion-bag',
                            'url'   => "admin/fees_collection/collect_fees_report?from_created_date=$today&to_created_date=$today",
                            'color' => 'neon-pink'
                        ],

                        // 3. Total Admin
                        [
                            'title' => 'Total Admin',
                            'value' => $TotalAdmin,
                            'icon'  => 'fas fa-user-shield',
                            'url'   => 'admin/admin/list',
                            'color' => 'neon-purple'
                        ],

                        // 4. Total Teacher
                        [
                            'title' => 'Total Teacher',
                            'value' => $TotalTeacher,
                            'icon'  => 'fas fa-chalkboard-teacher',
                            'url'   => 'admin/teacher/list',
                            'color' => 'neon-orange'
                        ],

                        // 5. Total Student
                        [
                            'title' => 'Total Student',
                            'value' => $TotalStudent,
                            'icon'  => 'fas fa-user-graduate',
                            'url'   => 'admin/student/list',
                            'color' => 'neon-green'
                        ],

                        // 6. Total Parent
                        [
                            'title' => 'Total Parent',
                            'value' => $TotalParent,
                            'icon'  => 'fas fa-users',
                            'url'   => 'admin/parent/list',
                            'color' => 'neon-yellow'
                        ],

                        // 7. Total Exam
                        [
                            'title' => 'Total Exam',
                            'value' => $TotalExam,
                            'icon'  => 'fas fa-file-alt',
                            'url'   => 'admin/examination/exam/list',
                            'color' => 'neon-blue'
                        ],

                        // 8. Total Class
                        [
                            'title' => 'Total Class',
                            'value' => $TotalClass,
                            'icon'  => 'fas fa-school',
                            'url'   => 'admin/class/list',
                            'color' => 'neon-pink'
                        ],

                        // 9. Total Subject
                        [
                            'title' => 'Total Subject',
                            'value' => $TotalSubject,
                            'icon'  => 'fas fa-book',
                            'url'   => 'admin/subject/list',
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

