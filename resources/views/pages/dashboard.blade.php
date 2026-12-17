@extends('layouts.app')

@section('title', 'Host Dashboard — Assam Homestays')

@section('content')
  <div class="dashboard-layout">
    <aside class="dash-sidebar">
      <div class="dash-brand">
        <i data-lucide="mountain-snow"></i>
        <span>Host Portal</span>
      </div>
      <nav class="dash-nav">
        <button class="dash-nav-item active"><i data-lucide="layout-dashboard"></i> Overview</button>
        <button class="dash-nav-item"><i data-lucide="home"></i> My Properties</button>
        <button class="dash-nav-item"><i data-lucide="calendar-check"></i> Bookings</button>
        <button class="dash-nav-item"><i data-lucide="message-square"></i> Enquiries</button>
        <button class="dash-nav-item"><i data-lucide="indian-rupee"></i> Earnings</button>
        <button class="dash-nav-item"><i data-lucide="star"></i> Reviews</button>
      </nav>
      <div class="dash-sidebar-footer">
        <a href="{{ route('home') }}" class="dash-nav-item"><i data-lucide="arrow-left"></i> Back to Website</a>
      </div>
    </aside>

    <div class="dash-main">
      <header class="dash-topbar">
        <div>
          <h2>Host Dashboard</h2>
          <p>Welcome back, Ritu Saikia! Here's how your properties are doing.</p>
        </div>
        <div class="dash-user">
          <div class="user-avatar">RS</div>
        </div>
      </header>

      <div class="kpi-grid">
        <div class="kpi-card">
          <span class="kpi-label">Total Bookings</span>
          <strong class="kpi-value">28</strong>
          <span class="kpi-trend positive">↑ +27% this month</span>
        </div>
        <div class="kpi-card">
          <span class="kpi-label">Total Earnings</span>
          <strong class="kpi-value">₹1,24,500</strong>
          <span class="kpi-trend positive">↑ +34% this month</span>
        </div>
        <div class="kpi-card">
          <span class="kpi-label">Property Views</span>
          <strong class="kpi-value">5,840</strong>
          <span class="kpi-trend positive">↑ +18% this month</span>
        </div>
        <div class="kpi-card">
          <span class="kpi-label">Avg. Rating</span>
          <strong class="kpi-value">4.8 ★</strong>
          <span class="kpi-trend">Based on 124 reviews</span>
        </div>
      </div>

      <div class="dash-grid-2">
        <div class="dash-card">
          <div class="dash-card-header">
            <h3>Bookings Overview</h3>
            <span class="badge-soft">December 2026</span>
          </div>
          <div class="chart-container">
            <svg viewBox="0 0 500 180" class="bookings-chart">
              <defs>
                <linearGradient id="chartGrad" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="0%" stop-color="#1B4332" stop-opacity="0.25" />
                  <stop offset="100%" stop-color="#1B4332" stop-opacity="0.0" />
                </linearGradient>
              </defs>
              <path d="M20,140 Q80,110 130,120 T240,85 T350,60 T480,35 L480,160 L20,160 Z" fill="url(#chartGrad)" />
              <path d="M20,140 Q80,110 130,120 T240,85 T350,60 T480,35" fill="none" stroke="#1B4332" stroke-width="3" stroke-linecap="round" />
              <circle cx="240" cy="85" r="5" fill="#1B4332" />
              <circle cx="350" cy="60" r="5" fill="#1B4332" />
              <circle cx="480" cy="35" r="5" fill="#1B4332" />
            </svg>
          </div>
        </div>

        <div class="dash-card">
          <div class="dash-card-header">
            <h3>Upcoming Bookings</h3>
          </div>
          <div class="bookings-list">
            <div class="booking-row">
              <div class="booking-avatar">AD</div>
              <div class="booking-info">
                <strong>Arindam Das</strong>
                <span>12 – 14 Dec • 2 Guests</span>
              </div>
              <span class="status-badge confirmed">Confirmed</span>
            </div>
            <div class="booking-row">
              <div class="booking-avatar">PS</div>
              <div class="booking-info">
                <strong>Priya Sharma</strong>
                <span>16 – 18 Dec • 4 Guests</span>
              </div>
              <span class="status-badge confirmed">Confirmed</span>
            </div>
            <div class="booking-row">
              <div class="booking-avatar">RM</div>
              <div class="booking-info">
                <strong>Rohan Mehta</strong>
                <span>20 – 22 Dec • 3 Guests</span>
              </div>
              <span class="status-badge pending">Pending</span>
            </div>
          </div>
        </div>
      </div>

      <div class="dash-card">
        <div class="dash-card-header">
          <h3>My Properties ({{ count($properties) }})</h3>
        </div>
        <div class="dash-properties-grid">
          @foreach($properties as $prop)
            <a href="{{ route('stays.show', $prop['id']) }}" class="stay-card">
              <div class="stay-img-wrap">
                <img src="{{ asset($prop['image']) }}" alt="{{ $prop['title'] }}" />
                <span class="rating-badge" style="background:#D8F3DC;color:#1B4332;">Active</span>
              </div>
              <div class="stay-body">
                <h3>{{ $prop['title'] }}</h3>
                <div class="stay-loc">{{ $prop['location'] }}</div>
                <div class="stay-footer">
                  <div class="stay-price"><strong>₹{{ number_format($prop['price']) }}</strong> <span>/ night</span></div>
                </div>
              </div>
            </a>
          @endforeach
        </div>
      </div>
    </div>
  </div>
@endsection
