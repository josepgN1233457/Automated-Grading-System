@extends('layouts.frontend')
@section('content')

<style>
/* ================= PAGE BASE ================= */
body{
  background:#f8fafc;
  font-family:Poppins,sans-serif;
}

/* ================= CLASS HEADER ================= */
.class-header{
  background:#ffffff;
  border-radius:16px;
  padding:40px;
  box-shadow:0 12px 35px rgba(0,0,0,.06);
  margin-top: 40px;
  margin-bottom:60px;
}


/* Grid layout */
.class-header-grid{
  display:grid;
  grid-template-columns: 420px 1fr; /* image | text */
  gap:40px;
  align-items:center;
}

/* Image */
.class-image img{
  width:100%;
  border-radius:14px;
  object-fit:cover;
}

/* Text */
.class-info h1{
  font-size:2.2rem;
  font-weight:700;
  margin-bottom:14px;
}

.class-desc{
  font-size:1rem;
  color:#475569;
  line-height:1.7;
  margin-bottom:18px;
}

.class-fee{
  font-size:1.05rem;
  font-weight:600;
  color:#06b6d4;
}

/* ================= RESPONSIVE ================= */
@media(max-width:992px){
  .class-header-grid{
    grid-template-columns:1fr;
  }

  .class-image{
    text-align:center;
  }

  .class-image img{
    max-width:420px;
  }
}


/* ================= SUBJECT SECTION ================= */
.subject-section{
  max-width: 1100px;   /* 🔑 controls how far cards spread */
  margin: 0 auto;
}

.subject-title-main{
  text-align:center;
  font-size:1.9rem;
  font-weight:700;
  margin-bottom:40px;
}

/* ================= SUBJECT GRID ================= */
.subject-grid{
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 320px));
  justify-content: center;  /* 🔑 keeps cards together */
  gap: 32px;                /* reduce space */
}

/* ================= SUBJECT CARD ================= */
.subject-card{
  background:#ffffff;
  border-radius:16px;
  padding:22px;
  text-align:center;
  box-shadow:0 14px 40px rgba(0,0,0,.08);
  transition:all .35s ease;
}

.subject-card:hover{
  transform:translateY(-8px);
  box-shadow:0 24px 60px rgba(6,182,212,.25);
}

.subject-image img{
  width:100%;
  height:170px;
  object-fit:cover;
  border-radius:12px;
  margin-bottom:18px;
}

.subject-card h3{
  font-size:1.15rem;
  font-weight:600;
  margin-bottom:6px;
}

.subject-card p{
  font-size:.9rem;
  color:#64748b;
  margin-bottom:16px;
}

/* ================= BUTTON ================= */
.subject-btn{
  display:inline-block;
  padding:9px 22px;
  border-radius:20px;
  background:#06b6d4;
  color:#fff;
  text-decoration:none;
  font-size:.85rem;
  font-weight:600;
}

.subject-btn:hover{
  background:#0891b2;
}

/* ================= BACK TO HOME BUTTON ================= */
.back-home-wrap{
  display:flex;
  justify-content:center;
  margin-top:60px;
}

.back-home-btn{
  background:#e5e7eb;
  color:#0f172a;
  padding:10px 26px;
  border-radius:999px;
  text-decoration:none;
  font-weight:600;
  transition:all .3s ease;
}

.back-home-btn:hover{
  background:#06b6d4;
  color:#fff;
}
/* ================= FLIP CARD ================= */
.subject-card{
  perspective:1200px;
}

.subject-inner{
  position:relative;
  width:100%;
  height:100%;
  min-height:320px;
  transition:transform .7s ease;
  transform-style:preserve-3d;
}

.subject-card:hover .subject-inner{
  transform:rotateY(180deg);
}

.subject-face{
  position:absolute;
  inset:0;
  backface-visibility:hidden;
  border-radius:16px;
  display:flex;
  flex-direction:column;
  align-items:center;
  justify-content:center;
  padding:22px;
}

.subject-front{
  background:#ffffff;
}

.subject-back{
  background:#f8fafc;
  transform:rotateY(180deg);
  text-align:center;
}

.subject-desc-hover{
  font-size:.9rem;
  color:#475569;
  margin:14px 0 20px;
}



</style>


<div class="container py-5">

  {{-- CLASS INFO --}}
<div class="class-header">

  <div class="class-header-grid">

    {{-- LEFT: IMAGE --}}
    <div class="class-image">
      @if(!empty($class->getProfileDirect()))
        <img src="{{ $class->getProfileDirect() }}"
             alt="{{ $class->name }}">
      @endif
    </div>

    {{-- RIGHT: DETAILS --}}
    <div class="class-info">
      <h1>{{ $class->name }}</h1>

      <p class="class-desc">
        {{ $class->description }}
      </p>

      <div class="class-fee">
        Fee: ${{ number_format($class->amount, 2) }}
      </div>
    </div>

  </div>

</div>

  {{-- SUBJECT LIST --}}
  <section class="subject-section">

    <h2 class="subject-title-main">
      Subjects in {{ $class->name }}
    </h2>

    <div class="subject-grid">

      @forelse($subjects as $subject)
        <div class="subject-card">

        <div class="subject-inner">

            {{-- FRONT --}}
            <div class="subject-face subject-front">
            <div class="subject-image">
                @if(!empty($subject->subject_image))
                <img src="{{ asset('upload/subject/'.$subject->subject_image) }}"
                    alt="{{ $subject->subject_name }}">
                @endif
            </div>

            <h3>{{ $subject->subject_name }}</h3>
            <p>{{ $subject->subject_type }}</p>
            </div>

            {{-- BACK --}}
            <div class="subject-face subject-back">
            <h3>{{ $subject->subject_name }}</h3>

            <p class="subject-desc-hover">
                {{ \Illuminate\Support\Str::words($subject->subject_description ?? 'This subject focuses on core concepts and practical understanding.', 10) }}
            </p>

            <a href="{{ url('subject/'.$subject->subject_id) }}" class="subject-btn">
  View Subject
</a>
            </div>

        </div>

        </div>
      @empty
        <p class="text-center text-muted">No subjects available.</p>
      @endforelse

    </div>

  </section>

<div class="back-home-wrap">
  <a href="{{ url('/') }}" class="back-home-btn">
    ← Back to Home
  </a>
</div>

</div>

@endsection
