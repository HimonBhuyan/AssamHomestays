@extends('layouts.app')

@section('title', 'Become a Host — Register & Verify Your Property')

@section('content')
  <section class="explore-hero">
    <div class="container">
      <h1>Become a Host on Assam Homestays</h1>
      <p>Register your homestay, cottage, or tea estate bungalow and get verified to welcome travellers.</p>
    </div>
  </section>

  <section class="section">
    <div class="container" style="display:grid;grid-template-columns:1fr 1.1fr;gap:36px;align-items:start;">
      <div>
        <h2 style="font-family:var(--font-serif);font-size:1.8rem;margin-bottom:12px;">How Verification Works</h2>
        <p style="color:var(--text-muted);margin-bottom:24px;">We verify every property to ensure authentic Assamese hospitality, safety, and direct host connections.</p>

        <div style="display:flex;flex-direction:column;gap:16px;">
          <div class="feature-item">
            <div class="feature-icon"><i data-lucide="file-text"></i></div>
            <h4>1. Submit Property Details</h4>
            <p>Share your homestay name, location in Assam, property type, and contact number.</p>
          </div>
          <div class="feature-item">
            <div class="feature-icon"><i data-lucide="shield-check"></i></div>
            <h4>2. Quick Quality Verification</h4>
            <p>Our Assam Homestays team reviews your listing and verifies host details within 24 hours.</p>
          </div>
          <div class="feature-item">
            <div class="feature-icon"><i data-lucide="check-circle-2"></i></div>
            <h4>3. Go Live &amp; Receive Direct Enquiries</h4>
            <p>Once verified, travellers can discover your stay and contact you directly with zero middleman fees.</p>
          </div>
        </div>
      </div>

      <div class="dash-card" style="padding:28px;">
        <h3 style="font-family:var(--font-serif);font-size:1.4rem;margin-bottom:6px;">Register Your Property</h3>
        <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:16px;">Fill in the details below to start your verification.</p>

        <form action="{{ route('become-a-host.store') }}" method="POST" class="modal-form" style="margin-top:0;">
          @csrf
          <input type="text" name="host_name" placeholder="Host Full Name" required />
          <input type="text" name="property_name" placeholder="Property Name (e.g. Kaziranga Bamboo Cottage)" required />
          <input type="text" name="location" placeholder="Location (e.g. Kaziranga, Majuli, Jorhat)" required />
          <select name="property_type" required style="padding:11px 14px;border:1px solid var(--border);border-radius:10px;font-family:inherit;background:#fff;">
            <option value="">Select Property Type</option>
            <option value="Homestay">Homestay</option>
            <option value="Cottage">Cottage</option>
            <option value="Villa">Villa</option>
            <option value="Farm Stay">Farm Stay</option>
            <option value="Heritage Stay">Heritage Stay</option>
          </select>
          <input type="tel" name="phone" placeholder="Phone / WhatsApp Number" required />
          <textarea name="notes" rows="3" placeholder="Tell us about your rooms, views, or local experiences (optional)"></textarea>
          <button type="submit" class="btn btn-primary w-full">Submit for Verification</button>
        </form>
      </div>
    </div>
  </section>
@endsection
