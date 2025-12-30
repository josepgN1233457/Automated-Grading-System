@extends('layouts.frontend')
@section('content')
<section class="section">
  <div class="container">
    <h1 class="section-title">All Classes</h1>

    <div class="class-grid">
      @forelse($classes as $class)
        <div class="class-card">
          <img src="{{ $class->getProfileDirect() }}">

          <div class="class-body">
            <h3 class="class-title">{{ $class->name }}</h3>

            @if(!empty($class->description))
              <p class="class-desc">
                {{ Str::limit($class->description, 80) }}
              </p>
            @endif

            <div style="margin-top:20px;">
                <a href="{{ url('classes/'.$class->id) }}" class="btn-primary">
                    View Subjects
                </a>

                <a href="{{ url('classes/'.$class->id.'/teachers') }}" class="btn-primary">
                    View Teachers
                </a>
            </div>
          </div>
        </div>
      @empty
        <p>No classes available.</p>
      @endforelse
    </div>

  </div>
</section>

@endsection
