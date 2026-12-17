<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Assam Homestays — Find Your Place in Assam')</title>
  <meta name="description"
    content="Discover beautiful homestays, authentic local experiences, and the warmth of Northeast India." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
    rel="stylesheet" />
  <script src="https://unpkg.com/lucide@latest"></script>
  <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}" />
</head>

<body>
  <!-- ================= LOADING SCREEN ================= -->
  <div class="page-loader" id="pageLoader" aria-hidden="true">
    <div class="page-loader-inner">
      <div class="page-loader-emblem">
        <span class="loader-ring"></span>
        <span class="brand-icon"><i data-lucide="mountain-snow"></i></span>
      </div>
      <div class="page-loader-title">Assam <strong>Homestays</strong></div>
      <div class="page-loader-tagline">Tea Gardens · River Islands · Warm Hosts</div>
      <div class="page-loader-bar"><span></span></div>
    </div>
  </div>

  <!-- ================= NAVBAR ================= -->
  <header class="navbar" id="navbar">
    <div class="container navbar-inner">
      <a href="{{ route('home') }}" class="brand">
        <span class="brand-icon"><i data-lucide="mountain-snow"></i></span>
        <span class="brand-text">Assam <strong>Homestays</strong></span>
      </a>

      <nav class="nav-links" id="navLinks">
        <a href="{{ route('explore') }}">Explore Stays</a>
        <a href="{{ route('destinations') }}">Destinations</a>
        <a href="{{ route('experiences') }}">Experiences</a>
        <a href="{{ route('how-it-works') }}">How It Works</a>
        <a href="{{ route('become-a-host') }}">Become a Host</a>
      </nav>

      <div class="nav-actions">
        <button class="btn btn-outline btn-sm" id="loginBtn">Login</button>
        <a href="{{ route('explore') }}" class="btn btn-primary btn-sm">
          Explore Stays <i data-lucide="arrow-right"></i>
        </a>
        <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle Menu">
          <i data-lucide="menu"></i>
        </button>
      </div>
    </div>

    <div class="mobile-drawer" id="mobileDrawer">
      <a href="{{ route('explore') }}">Explore Stays</a>
      <a href="{{ route('destinations') }}">Destinations</a>
      <a href="{{ route('experiences') }}">Experiences</a>
      <a href="{{ route('how-it-works') }}">How It Works</a>
      <a href="{{ route('become-a-host') }}">Become a Host</a>
      <div class="mobile-drawer-actions">
        <button class="btn btn-outline w-full" id="mobileLoginBtn">Login</button>
        <a href="{{ route('explore') }}" class="btn btn-primary w-full">Explore Stays</a>
      </div>
    </div>
  </header>

  @yield('content')

  @if(!request()->routeIs('host.dashboard'))
    <footer class="footer" id="mainFooter">
      <div class="container footer-grid">
        <div class="footer-brand">
          <a href="{{ route('home') }}" class="brand">
            <span class="brand-icon"><i data-lucide="mountain-snow"></i></span>
            <span class="brand-text">Assam <strong>Homestays</strong></span>
          </a>
          <p>Connecting travellers with authentic Assamese homes, tea estates, river islands, and warm local hosts.</p>
        </div>
        <div>
          <h4>Destinations</h4>
          <ul>
            <li><a href="{{ route('explore', ['where' => 'Guwahati']) }}">Guwahati</a></li>
            <li><a href="{{ route('explore', ['where' => 'Kaziranga']) }}">Kaziranga</a></li>
            <li><a href="{{ route('explore', ['where' => 'Majuli']) }}">Majuli</a></li>
            <li><a href="{{ route('explore', ['where' => 'Haflong']) }}">Haflong</a></li>
          </ul>
        </div>
        <div>
          <h4>Company</h4>
          <ul>
            <li><a href="{{ route('home') }}#how-it-works">How It Works</a></li>
            <li><a href="{{ route('home') }}#experiences">Experiences</a></li>
            <li><a href="{{ route('host.dashboard') }}">Become a Host</a></li>
            <li><a href="{{ route('explore') }}">Explore Stays</a></li>
          </ul>
        </div>
        <div>
          <h4>Contact</h4>
          <ul>
            <li>hello@assamhomestays.com</li>
            <li>+91 98640 00000</li>
            <li>Guwahati, Assam, India</li>
          </ul>
        </div>
      </div>
      <div class="container footer-bottom">
        <p>© 2026 Assam Homestays (www.assamhomestays.com). All rights reserved.</p>
      </div>
    </footer>
  @endif

  <!-- Login Modal -->
  <div class="modal-backdrop" id="loginModal">
    <div class="modal-card">
      <button class="modal-close" data-close-modal="loginModal"><i data-lucide="x"></i></button>
      <h3>Welcome Back</h3>
      <p>Sign in to manage your bookings, saved stays, or host dashboard.</p>
      <form id="loginForm" class="modal-form">
        <input type="email" placeholder="Email Address" required />
        <input type="password" placeholder="Password" required />
        <button type="submit" class="btn btn-primary w-full">Sign In</button>
      </form>
    </div>
  </div>

  <!-- Mobile Sticky Bottom Bar -->
  @if(!request()->routeIs('host.dashboard') && !request()->routeIs('admin.dashboard'))
  <nav class="mobile-bottom-bar" aria-label="Mobile Quick Navigation">
    <a href="{{ route('explore') }}" class="{{ request()->routeIs('explore') ? 'active' : '' }}">
      <i data-lucide="search"></i><span>Explore</span>
    </a>
    <a href="{{ route('destinations') }}" class="{{ request()->routeIs('destinations') ? 'active' : '' }}">
      <i data-lucide="map-pin"></i><span>Destinations</span>
    </a>
    <a href="{{ route('experiences') }}" class="{{ request()->routeIs('experiences') ? 'active' : '' }}">
      <i data-lucide="compass"></i><span>Experiences</span>
    </a>
    <a href="{{ route('become-a-host') }}" class="{{ request()->routeIs('become-a-host') ? 'active' : '' }}">
      <i data-lucide="home"></i><span>Host</span>
    </a>
  </nav>
  @endif

  <!-- Toast -->
  <div class="toast {{ session('success') ? 'show' : '' }}" id="toast">{{ session('success') }}</div>

  <script>
    document.addEventListener("DOMContentLoaded", () => {
      lucide.createIcons();

      // Scroll-down reveal animations
      const reveals = document.querySelectorAll(".reveal-up");
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add("in-view");
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12 });
      reveals.forEach(el => observer.observe(el));

      // Mobile menu
      const mobileDrawer = document.getElementById("mobileDrawer");
      document.getElementById("mobileMenuBtn")?.addEventListener("click", () => {
        mobileDrawer.classList.toggle("open");
      });

      // Login modal
      document.getElementById("loginBtn")?.addEventListener("click", () => {
        document.getElementById("loginModal").classList.add("open");
      });
      document.getElementById("mobileLoginBtn")?.addEventListener("click", () => {
        mobileDrawer.classList.remove("open");
        document.getElementById("loginModal").classList.add("open");
      });
      document.querySelectorAll("[data-close-modal]").forEach(btn => {
        btn.addEventListener("click", () => {
          document.getElementById(btn.getAttribute("data-close-modal")).classList.remove("open");
        });
      });

      const toast = document.getElementById("toast");
      if (toast.classList.contains("show")) {
        setTimeout(() => toast.classList.remove("show"), 3500);
      }
    });
  </script>
  <script>
    (function () {
      const loader = document.getElementById('pageLoader');
      if (!loader) return;
      const hideLoader = () => loader.classList.add('hidden');
      window.addEventListener('load', () => setTimeout(hideLoader, 250));
      setTimeout(hideLoader, 2000);
    })();
  </script>
  @stack('scripts')
</body>

</html>