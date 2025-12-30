<header class="site-header">
  <div class="container header-inner">

    <div class="logo">
      <a href="{{ url('/') }}" class="logo-text">
      🎓 {{ $setting->school_name ?? 'Southern University College' }}
    </a>
    </div>

    <nav class="main-nav">
      <ul>
        <li><a href="{{ url('classes') }}">Classes</a></li>
        <li><a href="{{ url('teachers') }}">Teachers</a></li>
        <li><a href="{{ url('subjects') }}">Subjects</a></li>
        <li><a href="{{ url('contact-us') }}">Contact Us</a></li>
        <li><a href="{{ url('about-us') }}">About Us</a></li>
      </ul>
    </nav>

    <div class="header-cta">
      <a href="{{ url('login') }}" class="btn-primary">Login</a>
    </div>

  </div>
</header>
