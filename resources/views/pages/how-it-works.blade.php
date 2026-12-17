@extends('layouts.app')

@section('title', 'How It Works — Assam Homestays')

@section('content')
  <section class="explore-hero">
    <div class="container">
      <h1>How Assam Homestays Works</h1>
      <p>Simple, direct, and transparent booking with verified local Assamese hosts.</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="features-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 48px;">
        <div class="feature-item reveal-up">
          <div class="feature-icon"><i data-lucide="search"></i></div>
          <h4>1. Discover &amp; Filter</h4>
          <p>Browse handpicked homestays across Guwahati, Kaziranga, Majuli, Haflong, and tea estates.</p>
        </div>
        <div class="feature-item reveal-up delay-1">
          <div class="feature-icon"><i data-lucide="message-circle"></i></div>
          <h4>2. Connect Direct with Hosts</h4>
          <p>Enquire via WhatsApp or our enquiry form directly with the property owner—zero middleman fees.</p>
        </div>
        <div class="feature-item reveal-up delay-2">
          <div class="feature-icon"><i data-lucide="sparkles"></i></div>
          <h4>3. Experience Assam</h4>
          <p>Enjoy authentic home-cooked Assamese meals, local stories, and warm Northeast Indian hospitality.</p>
        </div>
      </div>

      <div class="host-cta-banner reveal-up">
        <div class="host-cta-content">
          <h3>Ready to explore Assam?</h3>
          <p>Find your perfect riverside cottage, tea garden bungalow, or heritage home today.</p>
        </div>
        <a href="{{ route('explore') }}" class="btn btn-white">
          Explore Stays <i data-lucide="arrow-right"></i>
        </a>
      </div>
    </div>
  </section>
@endsection
