@extends('layouts.app')

@section('title', $stay['title'] . ' — Assam Homestays')

@section('content')
  <div class="container detail-container">
    <div class="detail-breadcrumb">
      <a href="{{ route('explore') }}" class="link-btn"><i data-lucide="arrow-left"></i> Back to results</a>
      <div style="display:flex;gap:10px;">
        <button type="button" class="btn btn-outline btn-sm" onclick="navigator.clipboard?.writeText(window.location.href);"><i data-lucide="share-2"></i> Share</button>
      </div>
    </div>

    <div class="detail-title-row">
      <h1>{{ $stay['title'] }}</h1>
      <p style="color:var(--text-muted);">
        <i data-lucide="map-pin" style="width:15px;height:15px;display:inline;vertical-align:middle;"></i> {{ $stay['location'] }}
        &nbsp;•&nbsp; ★ <strong>{{ $stay['rating'] }}</strong> ({{ $stay['reviews'] }} reviews)
        &nbsp;•&nbsp; <span class="badge-soft">Verified Property</span>
      </p>
    </div>

    <div class="detail-gallery">
      @foreach($stay['gallery'] as $index => $img)
        <img src="{{ asset($img) }}" alt="{{ $stay['title'] }}" class="{{ $index === 0 ? 'gallery-main' : '' }}" />
      @endforeach
    </div>

    <div class="detail-body-grid">
      <div>
        <div class="detail-tabs" id="detailTabs">
          <button type="button" class="detail-tab active" data-tab="overview">Overview</button>
          <button type="button" class="detail-tab" data-tab="amenities">Amenities</button>
          <button type="button" class="detail-tab" data-tab="reviews">Reviews ({{ $stay['reviews'] }})</button>
          <button type="button" class="detail-tab" data-tab="location">Location</button>
        </div>

        <!-- Overview -->
        <section id="tab-overview" class="tab-panel active" style="margin-bottom:32px;">
          <h3>About this stay</h3>
          <p style="color:var(--text-muted);margin:10px 0 20px;">{{ $stay['description'] }}</p>

          <div style="display:flex;gap:20px;flex-wrap:wrap;padding:16px;background:var(--surface);border:1px solid var(--border);border-radius:12px;margin-bottom:24px;">
            <span><strong>Entire {{ $stay['type'] }}</strong></span>
            <span>• {{ $stay['guests'] }} Guests</span>
            <span>• {{ $stay['rooms'] }} Bedrooms</span>
            <span>• {{ $stay['bathrooms'] }} Bathrooms</span>
            <span>• Check-in: 1:00 PM</span>
            <span>• Check-out: 11:00 AM</span>
          </div>

          <!-- Meet Your Host -->
          <div class="dash-card" style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
            <div class="user-avatar" style="width:52px;height:52px;font-size:1.1rem;">RS</div>
            <div style="flex:1;min-width:200px;">
              <h4 style="margin-bottom:2px;">Hosted by Ritu Saikia <span class="badge-soft" style="margin-left:6px;">Superhost</span></h4>
              <p style="font-size:0.85rem;color:var(--text-muted);">Speaks Assamese, English, Hindi • Responds within 1 hour</p>
            </div>
            <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('enquiryModal').classList.add('open')">Message Host</button>
          </div>
        </section>

        <!-- Amenities -->
        <section id="tab-amenities" class="tab-panel" style="display:none;margin-bottom:36px;">
          <h3>Top Amenities</h3>
          <div class="amenities-list">
            @foreach($stay['amenities'] as $amenity)
              <div class="amenity-chip">
                <i data-lucide="check-circle-2" style="width:16px;height:16px;color:var(--primary);"></i> {{ $amenity }}
              </div>
            @endforeach
          </div>
        </section>

        <!-- Reviews -->
        <section id="tab-reviews" class="tab-panel" style="display:none;margin-bottom:36px;">
          <h3 style="margin-bottom:16px;">Guest Reviews (★ {{ $stay['rating'] }})</h3>
          <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
            <div class="testimonial-card">
              <div class="testimonial-stars">★★★★★</div>
              <p>"Spotless rooms, serene surroundings, and the home-cooked Assamese thali was the highlight of our trip."</p>
              <div class="testimonial-author">
                <div class="booking-avatar">AD</div>
                <div><strong>Arindam Das</strong><span>December 2026</span></div>
              </div>
            </div>
            <div class="testimonial-card">
              <div class="testimonial-stars">★★★★★</div>
              <p>"The host helped us plan our entire local itinerary. Truly felt like a home away from home."</p>
              <div class="testimonial-author">
                <div class="booking-avatar">PS</div>
                <div><strong>Priya Sharma</strong><span>November 2026</span></div>
              </div>
            </div>
          </div>
        </section>

        <!-- Location -->
        <section id="tab-location" class="tab-panel" style="display:none;">
          <h3 style="margin-bottom:10px;">Location &amp; Getting Around</h3>
          <p style="color:var(--text-muted);font-size:0.92rem;margin-bottom:14px;">Located in {{ $stay['location'] }} — peaceful, green, and easily accessible by cab or local transport.</p>
          <div class="dash-card" style="padding:0;overflow:hidden;border-radius:14px;">
            <iframe
              title="Location Map"
              width="100%"
              height="240"
              style="border:0;display:block;"
              loading="lazy"
              src="https://maps.google.com/maps?q={{ urlencode($stay['location']) }}&t=&z=12&ie=UTF8&iwloc=&output=embed">
            </iframe>
          </div>
        </section>
      </div>

      <!-- Sticky Booking Card with Live Price Calculator -->
      <aside class="booking-card">
        <div class="booking-price">₹{{ number_format($stay['price']) }} <span>/ night</span></div>
        <div class="booking-inputs">
          <div>
            <label style="font-size:0.75rem;font-weight:600;">Check-in</label>
            <input type="date" id="calcCheckIn" value="2026-12-12" />
          </div>
          <div>
            <label style="font-size:0.75rem;font-weight:600;">Check-out</label>
            <input type="date" id="calcCheckOut" value="2026-12-14" />
          </div>
        </div>
        <div style="background:var(--bg);padding:12px;border-radius:10px;margin-bottom:14px;font-size:0.86rem;">
          <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
            <span id="calcNightsLabel">₹{{ number_format($stay['price']) }} × 2 nights</span>
            <strong id="calcTotal">₹{{ number_format($stay['price'] * 2) }}</strong>
          </div>
          <div style="display:flex;justify-content:space-between;color:var(--text-muted);font-size:0.8rem;">
            <span>Platform / Middleman Fee</span>
            <span>₹0 (Direct)</span>
          </div>
        </div>

        <a href="https://wa.me/919864000000?text=Hi!%20I%20would%20like%20to%20enquire%20about%20{{ urlencode($stay['title']) }}" target="_blank" class="btn btn-primary w-full" style="margin-bottom:10px;">
          <i data-lucide="message-circle"></i> Enquire / Book on WhatsApp
        </a>
        <button type="button" class="btn btn-outline w-full" onclick="document.getElementById('enquiryModal').classList.add('open')">
          Or, Send an Enquiry
        </button>
        <div class="booking-guarantees">
          <span>✓ Free cancellation (as per host policy)</span>
          <span>✓ Direct with host — zero middleman fees</span>
          <span>✓ Secure &amp; verified Assam Homestays property</span>
        </div>
      </aside>
    </div>
  </div>

  <!-- Enquiry Modal -->
  <div class="modal-backdrop" id="enquiryModal">
    <div class="modal-card">
      <button class="modal-close" data-close-modal="enquiryModal"><i data-lucide="x"></i></button>
      <h3>Send an Enquiry</h3>
      <p>{{ $stay['title'] }}</p>
      <form action="{{ route('enquiry.store') }}" method="POST" class="modal-form">
        @csrf
        <input type="text" name="name" placeholder="Your Full Name" required />
        <input type="email" name="email" placeholder="Email Address" required />
        <input type="tel" name="phone" placeholder="Phone / WhatsApp Number" required />
        <textarea name="message" rows="3" placeholder="Any special requests or questions for the host?" required></textarea>
        <button type="submit" class="btn btn-primary w-full">Send Enquiry to Host</button>
      </form>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  const nightRate = {{ $stay['price'] }};
  const checkInEl = document.getElementById('calcCheckIn');
  const checkOutEl = document.getElementById('calcCheckOut');

  function updatePrice() {
    const d1 = new Date(checkInEl.value);
    const d2 = new Date(checkOutEl.value);
    const diff = Math.max(1, Math.round((d2 - d1) / (1000 * 60 * 60 * 24)) || 1);
    document.getElementById('calcNightsLabel').textContent = `₹${nightRate.toLocaleString('en-IN')} × ${diff} night${diff > 1 ? 's' : ''}`;
    document.getElementById('calcTotal').textContent = `₹${(nightRate * diff).toLocaleString('en-IN')}`;
  }

  checkInEl.addEventListener('change', updatePrice);
  checkOutEl.addEventListener('change', updatePrice);

  // In-place Tab Switching (no scroll)
  document.querySelectorAll('#detailTabs .detail-tab').forEach(tab => {
    tab.addEventListener('click', () => {
      document.querySelectorAll('#detailTabs .detail-tab').forEach(t => t.classList.remove('active'));
      document.querySelectorAll('.tab-panel').forEach(p => p.style.display = 'none');
      tab.classList.add('active');
      document.getElementById('tab-' + tab.dataset.tab).style.display = 'block';
    });
  });
</script>
@endpush
