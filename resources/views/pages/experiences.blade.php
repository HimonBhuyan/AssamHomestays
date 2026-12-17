@extends('layouts.app')

@section('title', 'Authentic Assam Experiences — Assam Homestays')

@section('content')
  <section class="explore-hero">
    <div class="container">
      <h1>Discover Authentic Assam Experiences</h1>
      <p>More than a stay — explore tea gardens, wildlife safaris, village life, and river adventures.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="stays-grid" style="grid-template-columns: repeat(3, 1fr);">
        @foreach($experiences as $idx => $exp)
          <article class="stay-card reveal-up delay-{{ $idx % 4 }}">
            <div class="stay-img-wrap">
              <img src="{{ asset($exp['image']) }}" alt="{{ $exp['title'] }}" loading="lazy" />
              <div class="rating-badge">Story • {{ $exp['duration'] }}</div>
            </div>
            <div class="stay-body">
              <h3>{{ $exp['title'] }}</h3>
              <p style="font-size:0.88rem;color:var(--text-muted);margin:8px 0 14px;">{{ $exp['summary'] }}</p>
              <a href="{{ route('explore') }}" class="link-btn">Find Stays Nearby <i data-lucide="arrow-right"></i></a>
            </div>
          </article>
        @endforeach
      </div>
    </div>
  </section>
@endsection
