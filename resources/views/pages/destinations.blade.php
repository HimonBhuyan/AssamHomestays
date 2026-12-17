@extends('layouts.app')

@section('title', 'Destinations in Assam — Assam Homestays')

@section('content')
  <section class="explore-hero">
    <div class="container">
      <h1>Explore Top Destinations in Assam</h1>
      <p>From wildlife sanctuaries and river islands to misty hills and heritage towns.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="destinations-grid">
        @foreach($destinations as $i => $d)
          <a href="{{ route('explore', ['where' => $d['name']]) }}" class="dest-card reveal-up delay-{{ $i % 4 }}">
            <img src="{{ asset($d['image']) }}" alt="{{ $d['name'] }}" loading="lazy" />
            <div class="dest-overlay">
              <h3>{{ $d['name'] }}</h3>
              <span>{{ $d['subtitle'] }}</span>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </section>
@endsection
