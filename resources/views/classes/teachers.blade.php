@extends('layouts.frontend')
@section('content')

<style>
.section{
  padding:80px 0;
  background:#f7f9fc;
}

.section-title{
  text-align:center;
  font-size:34px;
  font-weight:700;
  margin-bottom:50px;
  color:#111827;
}

/* ===== GRID ===== */
.instructor-grid{
  display:grid;
  grid-template-columns: repeat(auto-fill, minmax(260px,1fr));
  gap:30px;
}

/* ===== CARD ===== */
.instructor-card{
  background:#ffffff;
  border-radius:22px;
  padding:26px 22px;
  box-shadow:0 10px 35px rgba(0,0,0,.08);
  display:flex;
  flex-direction:column;
  align-items:center;
  text-align:center;
  transition:.25s ease;
}

.instructor-card:hover{
  transform:translateY(-6px);
  box-shadow:0 20px 50px rgba(0,0,0,.12);
}

/* ===== AVATAR ===== */
.instructor-avatar{
  width:120px;
  height:120px;
  object-fit:cover;
  border-radius:50%;
  box-shadow:0 8px 20px rgba(0,0,0,.15);
}

/* ===== NAME ===== */
.instructor-name{
  margin-top:18px;
  font-size:20px;
  font-weight:700;
  color:#111827;
}

/* ===== ROLE ===== */
.instructor-role{
  margin-top:6px;
  font-size:14px;
  font-weight:500;
  color:#6b7280;
}

/* ===== VIEW BUTTON ===== */
.view-btn{
  margin-top:18px;
  padding:10px 24px;
  border-radius:999px;
  border:2px solid #2563eb;
  color:#2563eb;
  font-weight:600;
  text-decoration:none;
  transition:.25s ease;
}

.view-btn:hover{
  background:#2563eb;
  color:#fff;
}

/* ===== BACK BUTTON ===== */
.back-btn{
  display:inline-block;
  margin-top:40px;
  padding:12px 26px;
  background:#2563eb;
  color:#fff;
  border-radius:999px;
  font-weight:600;
  text-decoration:none;
  transition:.25s ease;
}

.back-btn:hover{
  background:#1d4ed8;
}
</style>

<section class="section">
  <div class="container">

    <h1 class="section-title">
      Teachers for {{ $class->name }}
    </h1>

    <div class="instructor-grid">
      @forelse($teachers as $teacher)
        <div class="instructor-card">
          <img src="{{ $teacher->profile_pic
              ? url('upload/profile/'.$teacher->profile_pic)
              : url('upload/profile/user.jpg') }}"
              class="instructor-avatar"
              alt="{{ $teacher->name }}">

          <div class="instructor-name">
            {{ $teacher->name }} {{ $teacher->last_name }}
          </div>

          <div class="instructor-role">
            Class Teacher
          </div>

          <a href="{{ url('teachers/'.$teacher->id) }}" class="view-btn">
            View Teacher →
          </a>
        </div>
      @empty
        <div class="empty-text">
          No teachers assigned to this class.
        </div>
      @endforelse
    </div>

    <div class="text-center">
      <a href="{{ url('classes/'.$class->id) }}" class="back-btn">
        ← Back to Class
      </a>
    </div>

  </div>
</section>

@endsection
