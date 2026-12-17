@extends('layouts.app')

@section('title', 'Explore Stays in Assam — Assam Homestays')

@section('content')
  <section class="explore-hero">
    <div class="container">
      <h1>Explore Stays in Assam</h1>
      <p>Discover homestays, nature retreats and unique stays across Assam.</p>

      <form class="search-bar search-bar-compact" action="{{ route('explore') }}" method="GET">
        <div class="search-field">
          <i data-lucide="map-pin"></i>
          <div>
            <label for="exploreWhere">Where to?</label>
            <input type="text" id="exploreWhere" name="where" value="{{ $where }}" placeholder="All Assam" />
          </div>
        </div>
        <div class="search-divider"></div>
        <div class="search-field">
          <i data-lucide="calendar"></i>
          <div>
            <label for="exploreCheckIn">Check-in</label>
            <input type="text" id="exploreCheckIn" name="checkin" placeholder="Add date"
              onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" />
          </div>
        </div>
        <div class="search-divider"></div>
        <div class="search-field">
          <i data-lucide="calendar"></i>
          <div>
            <label for="exploreCheckOut">Check-out</label>
            <input type="text" id="exploreCheckOut" name="checkout" placeholder="Add date"
              onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" />
          </div>
        </div>
        <button type="submit" class="btn btn-primary search-submit">
          <i data-lucide="search"></i>
        </button>
      </form>
    </div>
  </section>

  <section class="section">
    <div class="container explore-layout">
      <aside class="filters-sidebar" id="filtersSidebar">
        <div class="filters-header">
          <h3>Filters</h3>
          <a href="{{ route('explore') }}" class="link-btn-sm">Reset</a>
        </div>
        <div class="filter-group">
          <h4>Property Type</h4>
          <p style="font-size:0.84rem;color:var(--text-muted);">Showing {{ count($stays) }} verified stays{{ $where ? " in \"$where\"" : '' }}.</p>
        </div>
      </aside>

      <div class="explore-results">
        <div class="results-toolbar">
          <div class="results-count"><strong>{{ count($stays) }}</strong> stays in Assam</div>
        </div>

        <div class="stays-grid explore-grid">
          @forelse($stays as $stay)
            <a href="{{ route('stays.show', $stay['id']) }}" class="stay-card reveal-up">
              <div class="stay-img-wrap">
                <img src="{{ asset($stay['image']) }}" alt="{{ $stay['title'] }}" loading="lazy" />
                <div class="rating-badge">
                  <span class="star">★</span> {{ $stay['rating'] }} <span>({{ $stay['reviews'] }})</span>
                </div>
              </div>
              <div class="stay-body">
                <h3>{{ $stay['title'] }}</h3>
                <div class="stay-loc"><i data-lucide="map-pin" style="width:14px;height:14px;"></i> {{ $stay['location'] }}</div>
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
          @empty
            <div style="grid-column:1/-1;text-align:center;padding:48px 20px;">
              <h3>No stays found</h3>
              <p style="color:var(--text-muted);margin-top:6px;">Try searching another destination in Assam.</p>
            </div>
          @endforelse
        </div>
      </div>
    </div>
  </section>
@endsection
