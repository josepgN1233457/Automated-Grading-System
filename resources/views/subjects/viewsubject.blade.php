@extends('layouts.frontend')
@section('content')

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">


<style>
body{
  background:#f8fafc;
  font-family:Poppins,sans-serif;
}

/* SUBJECT CONTAINER */
.subject-wrapper{
  background:#fff;
  border-radius:16px;
  padding:36px;
  box-shadow:0 12px 30px rgba(0,0,0,.06);
  margin-top: 40px;
  margin-bottom:60px;
}

/* IMAGE */
.subject-image{
  display:flex;
  justify-content:center;
}

.subject-image img{
  max-width:420px;      /* ⬅ controls size */
  width:100%;
  height:260px;         /* ⬅ fixed visual height */
  object-fit:cover;
  border-radius:14px;
  box-shadow:0 10px 25px rgba(0,0,0,.12);
}

/* CONTENT */
.subject-content h1{
  font-size:2.1rem;
  font-weight:700;
  margin-bottom:10px;
}

.subject-type{
  font-size:.9rem;
  color:#06b6d4;
  font-weight:600;
  margin-bottom:14px;
}

.subject-desc{
  color:#64748b;
  line-height:1.7;
  font-size:1rem;
}

/* BACK BUTTON */
.back-btn{
  display:inline-flex;
  align-items:center;
  gap:8px;
  margin-top:40px;
  padding:10px 26px;
  border-radius:22px;
  background:#06b6d4;
  color:#fff;
  text-decoration:none;
  font-weight:600;
}

.back-btn:hover{
  background:#0891b2;
}
</style>


<div class="container py-5">

<div class="subject-wrapper">
  <div class="row align-items-center subject-inner">

  {{-- IMAGE LEFT --}}
  <div class="col-md-5 order-2 order-md-1 subject-image">
    @if(!empty($subject->getProfileDirect()))
      <img src="{{ $subject->getProfileDirect() }}" alt="{{ $subject->name }}">
    @else
      <img src="{{ asset('images/default-subject.jpg') }}">
    @endif
  </div>

  {{-- CONTENT RIGHT --}}
  <div class="col-md-7 order-1 order-md-2 subject-content">
    <h1>{{ $subject->name }}</h1>

    <div class="subject-type">
      {{ $subject->type }}
    </div>

    <div class="subject-desc">
      {{ $subject->description }}
    </div>

    <a href="{{ url()->previous() }}" class="back-btn">
      ← Back
    </a>
  </div>

</div>

  </div>

</div>

</body>
</html>
