@extends('layouts.frontend')

@section('title', 'EduLaunch')

@section('content')

@php
    use App\Models\SlideModel;
    $slides = SlideModel::getSlides();
@endphp

{{-- ================= HERO SLIDER ================= --}}
@if(isset($slides) && $slides->count())
<div class="swiper hero-swiper">
    <div class="swiper-wrapper">

        @foreach($slides as $s)
        <div class="swiper-slide">
            <section class="hero-clean"
                style="background-image:url('{{ $s->background_image ? url('upload/slider/'.$s->background_image) : '' }}')">

                <div class="hero-clean-overlay"></div>

                <div class="container hero-clean-grid">
                    <div class="hero-clean-text">
                        <h1>{{ $s->name }}</h1>
                        <p>{{ $s->description }}</p>

                        @if($s->link)
                            <a href="{{ $s->link }}" class="btn-cyan">View</a>
                        @endif
                    </div>

                    @if($s->image)
                    <div class="hero-clean-media">
                        <img src="{{ url('upload/slider/'.$s->image) }}" alt="Slide image">
                    </div>
                    @endif
                </div>

            </section>
        </div>
        @endforeach

    </div>
</div>
@endif


{{-- ================= STATISTICS ================= --}}
<section class="stats-section">
    <div class="container stats-grid">
        <div class="stat-item">
            <div class="stat-number">{{ $TotalClass }}</div>
            <div class="stat-label">Classes</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $TotalSubject }}</div>
            <div class="stat-label">Subjects</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $TotalTeacher }}</div>
            <div class="stat-label">Teachers</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">{{ $TotalStudent }}</div>
            <div class="stat-label">Students</div>
        </div>
    </div>
</section>


{{-- ================= CLASSES ================= --}}
<section id="classes" class="section">
    <div class="container">
        <h2 class="section-title">Our Classes</h2>

        <div class="class-grid">
            @foreach($classes->take(3) as $class)
            <div class="class-card">
                <img src="{{ $class->getProfileDirect() }}" alt="{{ $class->name }}">
                <div class="class-body">
                    <h3 class="class-title">{{ $class->name }}</h3>
                    <p class="class-desc">{{ $class->amount }}</p>
                    <a href="{{ url('classes/'.$class->id) }}" class="class-link">
                        View Class →
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ================= WHY US ================= --}}
<section class="why-us section">
    <div class="container">
        <h2 class="section-title">Why Study With Us</h2>

        <div class="features-grid">
            <div class="feature-box">
                <div class="feature-icon">📚</div>
                <h3>Comprehensive Curriculum</h3>
                <p>Structured courses designed by experts.</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon">🧾</div>
                <h3>Certifications</h3>
                <p>Receive certificates after completion.</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon">🔒</div>
                <h3>Secure Platform</h3>
                <p>Privacy-first and secure architecture.</p>
            </div>

            <div class="feature-box">
                <div class="feature-icon">⚡</div>
                <h3>Fast & Scalable</h3>
                <p>Optimized for performance and growth.</p>
            </div>
        </div>
    </div>
</section>


{{-- ================= FEATURED COURSES ================= --}}
<section id="courses" class="section bg-soft">
    <div class="container">
        <h2 class="section-title">Featured Courses</h2>

        <div class="swiper course-slider">
            <div class="swiper-wrapper">
                @foreach($subjects->take(6) as $subject)
                <div class="swiper-slide">
                    <div class="course-card">
                        <img src="{{ $subject->getProfileDirect() }}" alt="{{ $subject->name }}">
                        <div class="course-body">
                            <span class="course-type">{{ $subject->type }}</span>
                            <h3 class="course-title">{{ $subject->name }}</h3>
                            <p class="course-desc">
                                @foreach($subject->classes as $cls)
                                    {{ $cls->class_name }}@if(!$loop->last), @endif
                                @endforeach
                            </p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>


{{-- ================= INSTRUCTORS ================= --}}
<section id="instructors" class="section instructor-section">
    <div class="container">
        <h2 class="section-title">Community Experts</h2>

        <div class="swiper instructor-slider">
            <div class="swiper-wrapper">
                @foreach($instructors as $teacher)
                <div class="swiper-slide">
                    <div class="instructor-card">
                        <img src="{{ $teacher->getProfileDirect() }}" class="instructor-avatar">
                        <div class="instructor-name">
                            {{ $teacher->name }} {{ $teacher->last_name }}
                        </div>
                        <div class="instructor-role">
                            @foreach($teacher->classes as $class)
                                {{ $class->name }}@if(!$loop->last), @endif
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>

@endsection


@section('script')
<script>
new Swiper('.hero-swiper', {
    loop: true,
    autoplay: { delay: 5000, disableOnInteraction: false },
    speed: 900
});

new Swiper('.course-slider', {
    slidesPerView: 3,
    spaceBetween: 30,
    centeredSlides: true,
    loop: true,
    autoplay: { delay: 3000, disableOnInteraction: false },
    navigation: {
        nextEl: '.course-slider .swiper-button-next',
        prevEl: '.course-slider .swiper-button-prev'
    },
    breakpoints: {
        0: { slidesPerView: 1, centeredSlides: true },
        768: { slidesPerView: 2, centeredSlides: false },
        1024: { slidesPerView: 3, centeredSlides: true }
    }
});

new Swiper('.instructor-slider', {
    slidesPerView: 4,
    spaceBetween: 30,
    loop: true,
    autoplay: { delay: 3500, disableOnInteraction: false },
    navigation: {
        nextEl: '.instructor-slider .swiper-button-next',
        prevEl: '.instructor-slider .swiper-button-prev'
    },
    breakpoints: {
        0: { slidesPerView: 1 },
        576: { slidesPerView: 2 },
        992: { slidesPerView: 4 }
    }
});
</script>
@endsection
