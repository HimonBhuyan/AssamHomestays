@extends('layouts.app')

@section('content')
  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-bg hero-carousel" id="heroCarousel">
      <img src="{{ asset('assets/images/hero-assam.jpg') }}" alt="Assam Tea Garden Homestay" class="hero-slide active" />
      <img src="{{ asset('assets/images/stay-brahmaputra.jpg') }}" alt="Brahmaputra River Sunset Stay" class="hero-slide" />
      <img src="{{ asset('assets/images/stay-kaziranga.jpg') }}" alt="Kaziranga Eco Retreat" class="hero-slide" />
      <img src="{{ asset('assets/images/stay-majuli.jpg') }}" alt="Majuli Heritage Chang Ghar" class="hero-slide" />
      <div class="hero-overlay"></div>
    </div>

    <div class="hero-dots" id="heroDots" aria-label="Hero slide indicators">
      <button type="button" class="hero-dot active" data-slide="0" aria-label="Slide 1"></button>
      <button type="button" class="hero-dot" data-slide="1" aria-label="Slide 2"></button>
      <button type="button" class="hero-dot" data-slide="2" aria-label="Slide 3"></button>
      <button type="button" class="hero-dot" data-slide="3" aria-label="Slide 4"></button>
    </div>

    <div class="container hero-content">
      <div class="hero-text reveal-up">
        <span class="hero-badge"><i data-lucide="sparkles"></i> Authentic Northeast India</span>
        <h1>Find Your Place<br />in Assam.</h1>
        <p>Discover beautiful homestays, authentic local experiences and the warmth of Northeast India.</p>
      </div>

      <form class="search-bar reveal-up delay-1" action="{{ route('explore') }}" method="GET">
        <div class="search-field">
          <i data-lucide="map-pin"></i>
          <div>
            <label for="heroWhere">Where to?</label>
            <input type="text" id="heroWhere" name="where" placeholder="Search destination (e.g. Kaziranga)"
              list="assam-destinations" />
            <datalist id="assam-destinations">
              <option value="Guwahati"></option>
              <option value="Kaziranga"></option>
              <option value="Majuli"></option>
              <option value="Haflong"></option>
              <option value="Sivasagar"></option>
              <option value="Tezpur"></option>
              <option value="Jorhat"></option>
            </datalist>
          </div>
        </div>
        <div class="search-divider"></div>
        <div class="search-field">
          <i data-lucide="calendar"></i>
          <div>
            <label for="heroCheckIn">Check-in</label>
            <input type="text" id="heroCheckIn" name="checkin" placeholder="Add date"
              onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" />
          </div>
        </div>
        <div class="search-divider"></div>
        <div class="search-field">
          <i data-lucide="calendar"></i>
          <div>
            <label for="heroCheckOut">Check-out</label>
            <input type="text" id="heroCheckOut" name="checkout" placeholder="Add date"
              onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" />
          </div>
        </div>
        <div class="search-divider"></div>
        <div class="search-field">
          <i data-lucide="users"></i>
          <div>
            <label for="heroGuests">Guests</label>
            <select id="heroGuests" name="guests">
              <option value="1">1 Guest</option>
              <option value="2" selected>2 Guests</option>
              <option value="4">4 Guests</option>
              <option value="6">6+ Guests</option>
            </select>
          </div>
        </div>
        <button type="submit" class="btn btn-primary search-submit">
          <i data-lucide="search"></i> Search Stays
        </button>
      </form>

      <div class="popular-pills reveal-up delay-2">
        <span>Popular:</span>
        @foreach(['Guwahati', 'Kaziranga', 'Majuli', 'Haflong', 'Sivasagar'] as $dest)
          <a href="{{ route('explore', ['where' => $dest]) }}" class="pill">{{ $dest }}</a>
        @endforeach
      </div>

      <a href="#destinations" class="scroll-indicator" aria-label="Scroll down">
        <span>Scroll to explore</span>
        <i data-lucide="chevron-down"></i>
      </a>

      <!-- Hero Trust Cluster -->
      <div class="hero-trust reveal-up delay-2">
        <div class="trust-stat"><strong>50+</strong><span>Verified Stays</span></div>
        <div class="trust-divider"></div>
        <div class="trust-stat"><strong>4.8 ★</strong><span>Guest Rating</span></div>
        <div class="trust-divider"></div>
        <div class="trust-stat"><strong>0%</strong><span>Middleman Fee</span></div>
      </div>
    </div>
  </section>

  <!-- Moving Assam Highlights Marquee -->
  <div class="assam-marquee-strip" aria-hidden="true">
    <div class="assam-marquee-track">
      <div class="assam-marquee-group">
        <span><i data-lucide="leaf"></i> Tea Garden Estates</span>
        <span><i data-lucide="waves"></i> Brahmaputra River Stays</span>
        <span><i data-lucide="binoculars"></i> Kaziranga Wildlife Safaris</span>
        <span><i data-lucide="compass"></i> Majuli Island Heritage</span>
        <span><i data-lucide="utensils"></i> Authentic Assamese Cuisine</span>
        <span><i data-lucide="heart-handshake"></i> Direct Local Hosts</span>
        <span><i data-lucide="sparkles"></i> Handloom &amp; Bihu Culture</span>
      </div>
      <div class="assam-marquee-group">
        <span><i data-lucide="leaf"></i> Tea Garden Estates</span>
        <span><i data-lucide="waves"></i> Brahmaputra River Stays</span>
        <span><i data-lucide="binoculars"></i> Kaziranga Wildlife Safaris</span>
        <span><i data-lucide="compass"></i> Majuli Island Heritage</span>
        <span><i data-lucide="utensils"></i> Authentic Assamese Cuisine</span>
        <span><i data-lucide="heart-handshake"></i> Direct Local Hosts</span>
        <span><i data-lucide="sparkles"></i> Handloom &amp; Bihu Culture</span>
      </div>
    </div>
  </div>

  <!-- Explore Top Destinations -->
  <section class="section" id="destinations">
    <div class="container">
      <div class="section-header reveal-up">
        <div>
          <span class="section-eyebrow">CURATED REGIONS</span>
          <h2>Explore Top Destinations</h2>
          <p>From wildlife and river islands to tea gardens and hidden hills, discover Assam's most loved destinations.
          </p>
        </div>
        <a href="{{ route('explore') }}" class="link-btn">View All Destinations <i data-lucide="arrow-right"></i></a>
      </div>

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

  <!-- Handpicked Homestays -->
  <section class="section section-alt" id="featured-stays">
    <div class="container">
      <div class="section-header reveal-up">
        <div>
          <span class="section-eyebrow">HANDPICKED HOMES</span>
          <h2>Handpicked Homestays in Assam</h2>
          <p>Stay at unique homes, run by warm and welcoming local hosts.</p>
        </div>
        <a href="{{ route('explore') }}" class="link-btn">View All Stays <i data-lucide="arrow-right"></i></a>
      </div>

      <div class="stays-grid">
        @foreach($stays as $stay)
          <a href="{{ route('stays.show', $stay['id']) }}" class="stay-card reveal-up">
            <div class="stay-img-wrap">
              <img src="{{ asset($stay['image']) }}" alt="{{ $stay['title'] }}" loading="lazy" />
              <div class="rating-badge">
                <span class="star">★</span> {{ $stay['rating'] }} <span>({{ $stay['reviews'] }})</span>
              </div>
            </div>
            <div class="stay-body">
              <h3>{{ $stay['title'] }}</h3>
              <div class="stay-loc"><i data-lucide="map-pin" style="width:14px;height:14px;"></i> {{ $stay['location'] }}
              </div>
              <div class="stay-meta">
                <span>{{ $stay['rooms'] }} Rooms</span>
                <span>• {{ $stay['guests'] }} Guests</span>
                <span>• {{ $stay['tag'] }}</span>
              </div>
              <div class="stay-footer">
                <div class="stay-price">
                  <strong>₹{{ number_format($stay['price']) }}</strong> <span>/ night</span>
                </div>
                <span class="stay-arrow"><i data-lucide="arrow-right" style="width:16px;height:16px;"></i></span>
              </div>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  <!-- What's Your Stay Mood? -->
  <section class="section">
    <div class="container">
      <div class="section-header reveal-up">
        <div>
          <span class="section-eyebrow">YOUR PLANS, YOUR PLACE</span>
          <h2>What’s your stay mood?</h2>
          <p>Pick a vibe and we’ll match you with the right Assamese homestay.</p>
        </div>
      </div>

      <div class="mood-grid">
        <a href="{{ route('explore', ['where' => 'Guwahati']) }}" class="mood-card reveal-up">
          <div class="mood-icon"><i data-lucide="waves"></i></div>
          <h4>Riverside &amp; Quiet</h4>
          <p>Wake up to calm Brahmaputra views</p>
        </a>
        <a href="{{ route('explore', ['where' => 'Jorhat']) }}" class="mood-card reveal-up delay-1">
          <div class="mood-icon"><i data-lucide="coffee"></i></div>
          <h4>Tea Estate Mornings</h4>
          <p>Misty gardens &amp; heritage bungalows</p>
        </a>
        <a href="{{ route('explore', ['where' => 'Kaziranga']) }}" class="mood-card reveal-up delay-2">
          <div class="mood-icon"><i data-lucide="binoculars"></i></div>
          <h4>Wildlife &amp; Safari</h4>
          <p>Eco-retreats near national parks</p>
        </a>
        <a href="{{ route('explore', ['where' => 'Majuli']) }}" class="mood-card reveal-up delay-3">
          <div class="mood-icon"><i data-lucide="sparkles"></i></div>
          <h4>Cultural &amp; Village</h4>
          <p>Island life, Satras &amp; handloom</p>
        </a>
        <a href="{{ route('explore', ['where' => 'Haflong']) }}" class="mood-card reveal-up delay-4">
          <div class="mood-icon"><i data-lucide="mountain"></i></div>
          <h4>Misty Hills</h4>
          <p>Cool mountain air &amp; valley decks</p>
        </a>
      </div>
    </div>
  </section>

  <!-- Discover Authentic Assam Experiences -->
  <section class="section" id="experiences">
    <div class="container">
      <div class="section-header reveal-up">
        <div>
          <h2>Discover Authentic Assam Experiences</h2>
          <p>More than a stay — explore nature, culture and local life with curated experiences &amp; video stories.</p>
        </div>
      </div>

      <div class="experiences-grid">
        @foreach($experiences as $idx => $exp)
          <div class="exp-card reveal-up delay-{{ $idx % 4 }}">
            <img src="{{ asset($exp['image']) }}" alt="{{ $exp['title'] }}" loading="lazy" />
            <div class="exp-overlay">
              <span>{{ $exp['title'] }}</span>
              <div class="exp-play"><i data-lucide="play" style="width:14px;height:14px;"></i></div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Guest Stories / Testimonials -->
  <section class="section section-alt">
    <div class="container">
      <div class="section-header reveal-up">
        <div>
          <span class="section-eyebrow">TRAVELLER STORIES</span>
          <h2>Loved by Guests Across India</h2>
          <p>Real experiences from travellers who chose local Assamese hospitality.</p>
        </div>
      </div>

      <div class="testimonials-grid">
        <div class="testimonial-card reveal-up">
          <div class="testimonial-stars">★★★★★</div>
          <p>"Waking up to mist over the Jorhat tea gardens and having home-cooked Assamese breakfast on the veranda was unforgettable."</p>
          <div class="testimonial-author">
            <div class="booking-avatar">AN</div>
            <div><strong>Ananya Nair</strong><span>Bengaluru • Tea Garden Homestay</span></div>
          </div>
        </div>
        <div class="testimonial-card reveal-up delay-1">
          <div class="testimonial-stars">★★★★★</div>
          <p>"Booking directly with the host saved us fees and our Majuli host arranged a private Satra tour and sunset boat ride."</p>
          <div class="testimonial-author">
            <div class="booking-avatar">VK</div>
            <div><strong>Vikram Kapoor</strong><span>Delhi • Majuli Heritage Home</span></div>
          </div>
        </div>
        <div class="testimonial-card reveal-up delay-2">
          <div class="testimonial-stars">★★★★★</div>
          <p>"Peaceful Brahmaputra views right from our wooden deck. Easily the cleanest and warmest homestay we've visited in Northeast India."</p>
          <div class="testimonial-author">
            <div class="booking-avatar">SM</div>
            <div><strong>Sneha Mukherjee</strong><span>Kolkata • Brahmaputra Riverside Stay</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Why Choose Assam Homestays -->
  <section class="section section-alt" id="how-it-works">
    <div class="container">
      <div class="section-header reveal-up">
        <div>
          <h2>Why Choose Assam Homestays?</h2>
          <p>Every stay is verified for comfort, authenticity, and genuine Assamese hospitality.</p>
        </div>
      </div>

      <div class="features-grid">
        <div class="feature-item reveal-up">
          <div class="feature-icon"><i data-lucide="home"></i></div>
          <h4>Authentic Stays</h4>
          <p>Handpicked local homes across Assam, from river islands to tea estates.</p>
        </div>
        <div class="feature-item reveal-up delay-1">
          <div class="feature-icon"><i data-lucide="message-circle"></i></div>
          <h4>Direct with Hosts</h4>
          <p>Connect and plan directly with property owners with zero hidden fees.</p>
        </div>
        <div class="feature-item reveal-up delay-2">
          <div class="feature-icon"><i data-lucide="compass"></i></div>
          <h4>Explore More</h4>
          <p>Discover hidden gems, local cuisine, and trails beyond usual routes.</p>
        </div>
        <div class="feature-item reveal-up delay-3">
          <div class="feature-icon"><i data-lucide="heart-handshake"></i></div>
          <h4>Support Communities</h4>
          <p>Your stay directly empowers local families and rural communities.</p>
        </div>
        <div class="feature-item reveal-up delay-4">
          <div class="feature-icon"><i data-lucide="leaf"></i></div>
          <h4>Experience Assam</h4>
          <p>Immerse in nature, Bihu culture, handloom, and genuine hospitality.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Become a Host CTA -->
  <section class="section">
    <div class="container">
      <div class="host-cta-banner reveal-up">
        <div class="host-cta-content">
          <h3>Have a beautiful place to share?</h3>
          <p>List your homestay on Assam Homestays and reach travellers looking for authentic stays and local experiences.
          </p>
        </div>
        <a href="{{ route('host.dashboard') }}" class="btn btn-white">
          List Your Property <i data-lucide="arrow-right"></i>
        </a>
      </div>
    </div>
  </section>
@endsection

@push('scripts')
<script>
  document.addEventListener("DOMContentLoaded", () => {
    const slides = document.querySelectorAll("#heroCarousel .hero-slide");
    const dots = document.querySelectorAll("#heroDots .hero-dot");
    let current = 0;

    function goToSlide(idx) {
      slides[current].classList.remove("active");
      dots[current].classList.remove("active");
      current = idx;
      slides[current].classList.add("active");
      dots[current].classList.add("active");
    }

    dots.forEach(dot => {
      dot.addEventListener("click", () => goToSlide(Number(dot.dataset.slide)));
    });

    setInterval(() => {
      goToSlide((current + 1) % slides.length);
    }, 5000);
  });
</script>
@endpush