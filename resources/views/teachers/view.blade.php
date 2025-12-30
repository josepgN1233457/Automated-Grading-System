@extends('layouts.frontend')
@section('content')
<title>{{ $teacher->name }} | Lecturer Profile</title>



<style>
.teacher-page{
  max-width:1100px;
  margin:60px auto;
  padding:0 20px;
}

/* ===== CARD ===== */
.teacher-card{
  display:grid;
  grid-template-columns:260px 1fr;
  gap:40px;
  background:#fff;
  border-radius:18px;
  padding:36px;
  box-shadow:0 12px 32px rgba(0,0,0,.08);
}

/* ===== LEFT ===== */
.teacher-left{
  text-align:center;
}

.teacher-photo{
  width:160px;
  height:160px;
  border-radius:50%;
  object-fit:cover;
  margin-bottom:16px;
}

.teacher-name{
  font-size:22px;
  font-weight:700;
  margin-bottom:4px;
}

.teacher-email{
  font-size:14px;
  color:#666;
  margin-bottom:10px;
}

/* status + classes inline */
.teacher-meta{
  display:flex;
  justify-content:center;
  align-items:center;
  gap:8px;
  flex-wrap:wrap;
  margin-bottom:16px;
}

.teacher-status{
  padding:6px 14px;
  border-radius:999px;
  background:#e6f7ef;
  color:#1e9d5a;
  font-size:13px;
  font-weight:600;
}

.class-pill{
  padding:6px 14px;
  border-radius:999px;
  background:#f2f4f7;
  font-size:13px;
  font-weight:500;
}

.back-link{
  display:inline-block;
  margin-top:20px;
  font-weight:600;
  color:#0d6efd;
  text-decoration:none;
}

/* ===== RIGHT ===== */
.teacher-right{
  display:flex;
  flex-direction:column;
  gap:28px;
}

.section-title{
  font-size:20px;
  font-weight:700;
  margin-bottom:12px;
}

/* ===== TABLE ===== */
.info-table{
  width:100%;
  border-collapse:collapse;
}

.info-table tr{
  border-bottom:1px solid #eee;
}

.info-table th{
  text-align:left;
  width:220px;
  padding:10px 0;
  font-weight:600;
  color:#555;
}

.info-table td{
  padding:10px 0;
  color:#222;
}

/* ===== DESCRIPTION ===== */
.teacher-description{
  font-size:15px;
  line-height:1.9;
  color:#333;
}
</style>


<div class="teacher-page">

  <div class="teacher-card">

    <!-- LEFT -->
    <div class="teacher-left">
      <img src="{{ $teacher->getProfileDirect() }}" class="teacher-photo">

      <div class="teacher-name">
        {{ $teacher->name }} {{ $teacher->last_name }}
      </div>

      <div class="teacher-email">
        {{ $teacher->email }}
      </div>

      <!-- STATUS + CLASSES INLINE -->
      <div class="teacher-meta">
        <span class="teacher-status">
          {{ $teacher->status == 0 ? 'Active Lecturer' : 'Inactive' }}
        </span>

        @foreach($classes as $class)
          <span class="class-pill">{{ $class->name }}</span>
        @endforeach
      </div>

      <a href="{{ url('teachers') }}" class="back-link">
        ← Back to Teachers
      </a>
    </div>

    <!-- RIGHT -->
    <div class="teacher-right">

      <!-- INFO TABLE -->
      <div>
        <div class="section-title">Lecturer Information</div>

        <table class="info-table">
          <tr>
            <th>Admission Date</th>
            <td>{{ $teacher->admission_date }}</td>
          </tr>
          <tr>
            <th>Qualification</th>
            <td>{{ $teacher->qualification }}</td>
          </tr>
          <tr>
            <th>Work Experience</th>
            <td>{{ $teacher->work_experience }}</td>
          </tr>
          <tr>
            <th>Email</th>
            <td>{{ $teacher->email }}</td>
          </tr>
        </table>
      </div>

      <!-- ABOUT -->
      <div>
        <div class="section-title">About the Lecturer</div>

        <div class="teacher-description">
          {!! nl2br(e($teacher->note)) !!}
        </div>
      </div>

    </div>

  </div>

</div>

</body>
</html>
