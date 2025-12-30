@extends('layouts.frontend')
@section('content')

<style>
/* ===== SECTION ===== */
.section{
  padding:80px 0;
  background:#f7f9fc;
}

.section-title{
  text-align:center;
  font-size:36px;
  font-weight:700;
  margin-bottom:50px;
  color:#111827;
}

/* ===== GRID ===== */
.teacher-grid{
  display:grid;
  grid-template-columns: repeat(auto-fill, minmax(320px,1fr));
  gap:32px;
}

/* ===== CARD ===== */
.teacher-card{
  background:#ffffff;
  border-radius:22px;
  padding:20px;
  box-shadow:0 12px 40px rgba(0,0,0,.08);
  display:flex;
  flex-direction:column;
  height:100%;
  transition:transform .25s ease, box-shadow .25s ease;
}

.teacher-card:hover{
  transform:translateY(-6px);
  box-shadow:0 20px 55px rgba(0,0,0,.12);
}

/* ===== IMAGE ===== */
.teacher-card img{
  width:100%;
  height:400px;
  object-fit:cover;
  border-radius:18px;
}

/* ===== NAME ===== */
.teacher-name{
  font-size:22px;
  font-weight:700;
  margin-top:18px;
  color:#111827;
}

/* ===== TAGS ===== */
.teacher-tags{
  display:flex;
  gap:10px;
  flex-wrap:wrap;
  margin:12px 0;
}

.teacher-tag{
  background:#eef2f7;
  padding:6px 14px;
  border-radius:999px;
  font-size:13px;
  font-weight:500;
  color:#374151;
}

/* ===== DESCRIPTION ===== */
.teacher-desc{
  font-size:14px;
  color:#4b5563;
  line-height:1.7;
  margin-top:4px;
  flex-grow:1;
}

/* ===== BUTTON ===== */
.teacher-btn{
  margin-top:22px;
  border:2px solid #ef4444;
  color:#ef4444;
  padding:14px;
  border-radius:999px;
  text-align:center;
  font-weight:600;
  letter-spacing:.2px;
  transition:.25s ease;
  text-decoration:none;
}

.teacher-btn:hover{
  background:#ef4444;
  color:#fff;
}

/* ===== RESPONSIVE ===== */
@media(max-width:768px){
  .section-title{ font-size:28px; }
}
</style>

<section class="section">
  <div class="container">

    <h1 class="section-title">Our Teachers</h1>

    <div class="teacher-grid">

      @foreach($teachers as $teacher)
      <div class="teacher-card">

        <img src="{{ $teacher->getProfileDirect() }}" alt="{{ $teacher->name }}">

        <div class="teacher-name">
          {{ $teacher->name }} {{ $teacher->last_name }}
        </div>

        <div class="teacher-tags">
          @if($teacher->qualification)
            <span class="teacher-tag">{{ $teacher->qualification }}</span>
          @endif

          @if($teacher->work_experience)
            <span class="teacher-tag">{{ $teacher->work_experience }} years experience</span>
          @endif
        </div>

        <div class="teacher-desc">
          {{ Str::limit($teacher->note, 120) }}
        </div>

        @if($teacher->classes->count())
        <div class="teacher-tags">
          @foreach($teacher->classes as $class)
            <span class="teacher-tag">{{ $class->name }}</span>
          @endforeach
        </div>
        @endif

        <a href="{{ url('teachers/'.$teacher->id) }}" class="teacher-btn">
          View Teacher →
        </a>

      </div>
      @endforeach

    </div>

  </div>
</section>

@endsection
