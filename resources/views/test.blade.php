<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>EduLaunch</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<!-- Swiper -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css">

<!-- Your CSS -->
<link rel="stylesheet" href="{{ url('public/dist/css/edulaunch.css') }}">
</head>

<body>
@php
use App\Models\SlideModel;
$slides = SlideModel::getSlides();
@endphp
<!-- ================= NAVBAR ================= -->
<header class="site-header">
  <div class="container header-inner">

    <!-- LOGO -->
    <div class="logo">
      <a href="{{ url('/') }}" class="logo-text">🎓 {{ $setting->school_name ?? 'Southern University College' }}</a>
    </div>

    <!-- NAV LINKS -->
    <nav class="main-nav">
      <ul>
        <li><a href="{{ url('classes') }}">Classes</a></li>
         <li><a href="{{ url('teachers') }}">Teachers</a></li>
        <li><a href="{{ url('subjects') }}">Subjects</a></li>
        <li><a href="{{ url('contact-us') }}">Contact Us</a></li>
        <li><a href="{{ url('about-us') }}">About Us</a></li>

      </ul>
    </nav>

    <!-- LOGIN -->
    <div class="header-cta">
      <a href="{{ url('login') }}" class="btn-primary">Login</a>
    </div>

  </div>
</header>

<!-- ================= HERO SLIDER ================= -->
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

<!-- ================= STATISTICS ================= -->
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

<!-- ================= CLASSES ================= -->
<section id="classes" class="section">
  <div class="container">
    <h2 class="section-title">Our Classes</h2>

    <div class="class-grid">
      @foreach($classes->take(3) as $class)
      <div class="class-card">
        <img src="{{ $class->getProfileDirect() }}">
        <div class="class-body">
          <h3 class="class-title">{{ $class->name }}</h3>
          <p class="class-desc">{{ $class->amount }}</p>
          <a href="{{ url('classes/'.$class->id) }}" class="class-link">View Class →</a>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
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
<!-- ================= FEATURED COURSES ================= -->
<section id="courses" class="section bg-soft">
  <div class="container">
    <h2 class="section-title">Featured Courses</h2>

    <div class="swiper course-slider">
      <div class="swiper-wrapper">
        @foreach($subjects->take(6) as $subject)
        <div class="swiper-slide">
          <div class="course-card">
            <img src="{{ $subject->getProfileDirect() }}">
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

<!-- ================= INSTRUCTORS ================= -->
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

<!-- ================= SCRIPTS ================= -->
<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>

<script>

new Swiper('.hero-swiper',{
  loop:true,
  autoplay:{delay:5000, disableOnInteraction:false},
  speed:900
});

new Swiper('.course-slider', {
  slidesPerView: 3,          // MUST be odd number
  spaceBetween: 30,
  centeredSlides: true,      // ⭐ REQUIRED
  loop: true,
  speed: 800,

  autoplay: {
    delay: 3000,
    disableOnInteraction: false
  },

  navigation: {
    nextEl: '.course-slider .swiper-button-next',
    prevEl: '.course-slider .swiper-button-prev'
  },

  breakpoints: {
    0: {
      slidesPerView: 1,
      centeredSlides: true
    },
    768: {
      slidesPerView: 2,      // ⚠️ 2 is OK on tablet
      centeredSlides: false  // disable centering here
    },
    1024: {
      slidesPerView: 3,
      centeredSlides: true   // re-enable centering
    }
  }
});

new Swiper('.instructor-slider',{
  slidesPerView:4,
  spaceBetween:30,
  loop:true,
  autoplay:{delay:3500, disableOnInteraction:false},
  navigation:{nextEl:'.instructor-slider .swiper-button-next', prevEl:'.instructor-slider .swiper-button-prev'},
  breakpoints:{0:{slidesPerView:1},576:{slidesPerView:2},992:{slidesPerView:4}}
});
</script>

</body>
</html>
