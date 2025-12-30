<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="{{ url('public/plugins/fontawesome-free/css/all.min.css')}}">

<style>
/* ================== RESET ================== */
*{
  box-sizing:border-box;
  font-family:'Poppins',sans-serif;
}

/* ================== BACKGROUND ================== */
body{
  margin:0;
  height:100vh;
  background:linear-gradient(120deg,#06b6d4,#6366f1,#9333ea);
  background-size:300% 300%;
  animation:gradientMove 10s ease infinite;
  display:flex;
  justify-content:center;
  align-items:center;
}

@keyframes gradientMove{
  0%{background-position:0% 50%}
  50%{background-position:100% 50%}
  100%{background-position:0% 50%}
}

/* ================== LOGIN CARD ================== */
.login-card{
  width:380px;
  background:rgba(255,255,255,.18);
  backdrop-filter:blur(18px);
  border-radius:18px;
  padding:40px 32px;
  box-shadow:0 25px 60px rgba(0,0,0,.25);
  animation:cardIn .8s ease forwards;
  color:#fff;
}

@keyframes cardIn{
  from{opacity:0;transform:translateY(30px)}
  to{opacity:1;transform:none}
}

.login-title{
  text-align:center;
  font-size:28px;
  font-weight:700;
  margin-bottom:6px;
}

.login-sub{
  text-align:center;
  font-size:14px;
  opacity:.85;
  margin-bottom:28px;
}

/* ================== INPUT ================== */
.form-group{
  position:relative;
  margin-bottom:22px;
}

.form-group input{
  width:100%;
  padding:14px 44px 14px 14px;
  border-radius:12px;
  border:none;
  outline:none;
  background:rgba(255,255,255,.2);
  color:#fff;
  font-size:14px;
}

.form-group input::placeholder{
  color:rgba(255,255,255,.7);
}

.form-group i{
  position:absolute;
  right:14px;
  top:50%;
  transform:translateY(-50%);
  opacity:.8;
}

/* ================== REMEMBER ================== */
.remember{
  display:flex;
  align-items:center;
  gap:8px;
  font-size:13px;
  margin-bottom:22px;
}

/* ================== BUTTON ================== */
.btn-login{
  width:100%;
  padding:14px;
  border:none;
  border-radius:14px;
  background:linear-gradient(135deg,#22d3ee,#6366f1);
  color:#fff;
  font-weight:600;
  cursor:pointer;
  transition:.3s ease;
}

.btn-login:hover{
  transform:translateY(-2px);
  box-shadow:0 12px 30px rgba(0,0,0,.35);
}

/* ================== LINKS ================== */
.extra-links{
  text-align:center;
  margin-top:18px;
}

.extra-links a{
  color:#e0e7ff;
  font-size:13px;
  text-decoration:none;
}

.extra-links a:hover{
  text-decoration:underline;
}

/* ================== MOBILE ================== */
@media(max-width:480px){
  .login-card{width:90%}
}
</style>
</head>

<body>

<div class="login-card">
  <div class="login-title">Welcome Back</div>
  <div class="login-sub">Sign in to continue</div>

  @include('_message')

  <form action="{{ url('login') }}" method="post">
    {{ csrf_field() }}

    <div class="form-group">
      <input type="email" name="email" required placeholder="Email address">
      <i class="fas fa-envelope"></i>
    </div>

    <div class="form-group">
      <input type="password" name="password" required placeholder="Password">
      <i class="fas fa-lock"></i>
    </div>

    <div class="remember">
      <input type="checkbox" name="remember" id="remember">
      <label for="remember">Remember me</label>
    </div>

    <button type="submit" class="btn-login">
      Sign In
    </button>
  </form>

  <div class="extra-links">
    <a href="{{ url('forgot-password') }}">Forgot your password?</a>
  </div>
</div>

</body>
</html>
