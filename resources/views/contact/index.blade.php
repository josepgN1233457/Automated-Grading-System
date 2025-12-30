@extends('layouts.frontend')
@section('content')

<style>
/* ===== PAGE ===== */
.contact-page{
  max-width:1200px;
  margin:60px auto;
  padding:0 20px;
}

/* ===== HEADER ===== */
.contact-header{
  text-align:center;
  margin-bottom:50px;
}

.contact-header h2{
  font-size:32px;
  font-weight:700;
  margin-bottom:10px;
}

.contact-header p{
  color:#666;
  font-size:16px;
}

/* ===== LAYOUT ===== */
.contact-layout{
  display:grid;
  grid-template-columns:1.2fr 1fr;
  gap:50px;
}

/* ===== CARD ===== */
.contact-card{
  background:#fff;
  border-radius:18px;
  padding:40px;
  box-shadow:0 12px 30px rgba(0,0,0,.08);
}

/* ===== FORM ===== */
.form-group{
  margin-bottom:18px;
}

.form-group label{
  display:block;
  font-weight:600;
  margin-bottom:6px;
}

.form-control{
  width:100%;
  padding:12px;
  border-radius:10px;
  border:1px solid #ccc;
}

.form-control:focus{
  outline:none;
  border-color:#0d6efd;
}

.submit-btn{
  margin-top:10px;
  background:#0d6efd;
  color:#fff;
  padding:14px 28px;
  border-radius:999px;
  border:none;
  font-weight:600;
}

/* ===== INFO ===== */
.contact-info-item{
  margin-bottom:18px;
  font-size:15px;
}

.contact-info-item strong{
  display:block;
  color:#333;
  margin-bottom:4px;
}

.map-box{
  margin-top:25px;
  border-radius:14px;
  overflow:hidden;
  border:1px solid #eee;
}

/* ===== ALERT ===== */
.alert-success{
  background:#e6f7ef;
  color:#1e9d5a;
  padding:12px 18px;
  border-radius:10px;
  margin-bottom:20px;
}
</style>


<div class="contact-page">

  <!-- HEADER -->
  <div class="contact-header">
    <h2>Contact Us</h2>
    <p>If you encounter any issues or have questions, please contact us using the form below.</p>
  </div>

  @if(session('success'))
    <div class="alert-success">
      {{ session('success') }}
    </div>
  @endif

  <!-- CONTENT -->
  <div class="contact-layout">

    <!-- FORM CARD -->
    <div class="contact-card">
      <h3 style="margin-bottom:25px;">Send Us a Message</h3>

      <form method="POST" action="{{ url('contact-us') }}">
        @csrf

        <div class="form-group">
          <label>Your Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Email Address</label>
          <input type="email" name="email" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Phone Number</label>
          <input type="text" name="phone" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Related Class</label>
          <select name="class_id" class="form-control" required>
            <option value="">Select Class</option>
            @foreach($classes as $class)
              <option value="{{ $class->id }}">{{ $class->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label>Message</label>
          <textarea name="message" rows="5" class="form-control" required></textarea>
        </div>

        <button class="submit-btn">Submit Report</button>
      </form>
    </div>

    <!-- INFO CARD -->
    <div class="contact-card">
      <h3 style="margin-bottom:25px;">Contact Information</h3>

      <div class="contact-info-item">
        <strong>Phone</strong>
        {{ $setting->contact_phone }}
      </div>

      <div class="contact-info-item">
        <strong>Email</strong>
        {{ $setting->contact_email }}
      </div>

      <div class="map-box">
        {!! $setting->contact_map_iframe !!}
      </div>
    </div>

  </div>

</div>

@endsection
