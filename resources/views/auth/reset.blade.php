<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reset Password</title>

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<!-- Font Awesome -->
<link rel="stylesheet" href="{{ url('public/plugins/fontawesome-free/css/all.min.css')}}">

<style>
/* ============ RESET ============ */
*{
  box-sizing:border-box;
  font-family:'Poppins',sans-serif;
}

/* ============ BACKGROUND ============ */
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

/* ============ CARD ============ */
.reset-card{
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

.reset-title{
  text-align:center;
  font-size:26px;
  font-weight:700;
  margin-bottom:6px;
}

.reset-sub{
  text-align:center;
  font-size:14px;
  opacity:.85;
  margin-bottom:26px;
}

/* ============ INPUT ============ */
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
  color:rgba(255,255,255,.75);
}

.form-group i{
  position:absolute;
  right:14px;
  top:50%;
  transform:translateY(-50%);
  opacity:.8;
  cursor:pointer;
}

/* ============ BUTTON ============ */
.btn-reset{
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

.btn-reset:hover{
  transform:translateY(-2px);
  box-shadow:0 12px 30px rgba(0,0,0,.35);
}

/* ============ ERROR ============ */
.password-error{
  font-size:12px;
  color:#fecaca;
  display:none;
  margin-top:-12px;
  margin-bottom:16px;
}

/* ============ LINKS ============ */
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
</style>
</head>

<body>

<div class="reset-card">
  <div class="reset-title">Reset Password</div>
  <div class="reset-sub">Create a new secure password</div>

  @include('_message')

  <form method="post" onsubmit="return validatePassword()">
    {{ csrf_field() }}

    <div class="form-group">
      <input type="password" id="password" name="password" required placeholder="New password">
      <i class="fas fa-eye" onclick="togglePassword('password',this)"></i>
    </div>

    <div class="form-group">
      <input type="password" id="cpassword" name="cpassword" required placeholder="Confirm password">
      <i class="fas fa-eye" onclick="togglePassword('cpassword',this)"></i>
    </div>

    <div class="password-error" id="passError">
      Passwords do not match
    </div>

    <button type="submit" class="btn-reset">
      Reset Password
    </button>
  </form>

  <div class="extra-links">
    <a href="{{ url('login') }}">← Back to Login</a>
  </div>
</div>

<script>
function togglePassword(id,icon){
  const input = document.getElementById(id);
  if(input.type === "password"){
    input.type = "text";
    icon.classList.replace("fa-eye","fa-eye-slash");
  }else{
    input.type = "password";
    icon.classList.replace("fa-eye-slash","fa-eye");
  }
}

function validatePassword(){
  const p1 = document.getElementById("password").value;
  const p2 = document.getElementById("cpassword").value;
  if(p1 !== p2){
    document.getElementById("passError").style.display="block";
    return false;
  }
  return true;
}
</script>

</body>
</html>
