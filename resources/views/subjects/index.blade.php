@extends('layouts.frontend')
@section('content')

<style>
.subject-page{
  max-width:1200px;
  margin:60px auto;
  padding:0 20px;
}

.subject-title{
  text-align:center;
  font-size:28px;
  font-weight:700;
  margin-bottom:40px;
}

/* GRID */
.subject-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill, minmax(280px, 1fr));
  gap:30px;
}

/* CARD */
.subject-card{
  background:#fff;
  border-radius:16px;
  overflow:hidden;
  box-shadow:0 10px 30px rgba(0,0,0,.08);
  transition:.25s;
}

.subject-card:hover{
  transform:translateY(-4px);
}

/* IMAGE */
.subject-image{
  width:100%;
  height:180px;
  object-fit:cover;
}

/* BODY */
.subject-body{
  padding:20px;
}

.subject-name{
  font-size:18px;
  font-weight:700;
  margin-bottom:6px;
}

.subject-desc{
  font-size:14px;
  color:#555;
  line-height:1.6;
  margin-bottom:14px;
}

/* BUTTON */
.subject-btn{
  display:inline-block;
  padding:10px 18px;
  background:#0dcaf0;
  color:#fff;
  border-radius:999px;
  font-weight:600;
  text-decoration:none;
}
</style>


<div class="subject-page">

  <div class="subject-title">All Subjects</div>

  <div class="subject-grid">
    @foreach($subjects as $subject)
      <div class="subject-card">

        <img
          src="{{ $subject->getProfileDirect() }}"
          class="subject-image"
        >

        <div class="subject-body">
          <div class="subject-name">{{ $subject->name }}</div>

          <div class="subject-desc">
            {{ Str::limit($subject->description, 90) }}
          </div>

          {{-- Optional button --}}
          <a href="{{ url('subject/'.$subject->id) }}" class="subject-btn">View Subject</a>
        </div>

      </div>
    @endforeach
  </div>

</div>

</body>
</html>
