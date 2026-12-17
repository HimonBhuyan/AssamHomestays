/* ==========================================================================
   Assam Homestays — Interactive Application Logic
   ========================================================================== */

document.addEventListener("DOMContentLoaded", () => {
  lucide.createIcons();

  const savedStays = new Set(JSON.parse(localStorage.getItem("assam_saved") || "[]"));
  let currentFilterDest = "";

  // ---------------- Navigation & View Switching ----------------
  const views = document.querySelectorAll(".page-view");
  const footer = document.getElementById("mainFooter");
  const mobileDrawer = document.getElementById("mobileDrawer");

  function showView(viewName, scrollTarget = null) {
    views.forEach(v => v.classList.remove("active"));
    const target = document.getElementById(`view-${viewName}`);
    if (target) target.classList.add("active");

    footer.style.display = viewName === "dashboard" ? "none" : "block";
    mobileDrawer.classList.remove("open");

    if (scrollTarget) {
      setTimeout(() => {
        const el = document.getElementById(scrollTarget);
        if (el) el.scrollIntoView({ behavior: "smooth" });
      }, 60);
    } else {
      window.scrollTo({ top: 0, behavior: "smooth" });
    }

    if (viewName === "explore") renderExploreStays();
    if (viewName === "dashboard") renderDashboardProperties();
    observeReveals();
    lucide.createIcons();
  }

  document.addEventListener("click", (e) => {
    const navBtn = e.target.closest("[data-nav]");
    if (navBtn) {
      e.preventDefault();
      const view = navBtn.getAttribute("data-nav");
      const scroll = navBtn.getAttribute("data-scroll");
      showView(view, scroll);
    }

    const destLink = e.target.closest("[data-dest-link]");
    if (destLink) {
      e.preventDefault();
      currentFilterDest = destLink.getAttribute("data-dest-link");
      document.getElementById("exploreWhere").value = currentFilterDest;
      showView("explore");
    }
  });

  // Mobile Menu Toggle
  document.getElementById("mobileMenuBtn").addEventListener("click", () => {
    mobileDrawer.classList.toggle("open");
  });

  // ---------------- Scroll-Down Reveal Animations ----------------
  function observeReveals() {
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
  }

  // ---------------- Toast Helper ----------------
  function showToast(msg) {
    const toast = document.getElementById("toast");
    toast.textContent = msg;
    toast.classList.add("show");
    setTimeout(() => toast.classList.remove("show"), 3000);
  }

  // ---------------- Render Destinations ----------------
  const destinationsGrid = document.getElementById("destinationsGrid");
  destinationsGrid.innerHTML = DESTINATIONS.map((d, i) => `
    <div class="dest-card reveal-up delay-${i % 4}" data-dest-card="${d.name}">
      <img src="${d.image}" alt="${d.name}" loading="lazy" />
      <div class="dest-overlay">
        <h3>${d.name}</h3>
        <span>${d.subtitle}</span>
      </div>
    </div>
  `).join("");

  destinationsGrid.addEventListener("click", (e) => {
    const card = e.target.closest("[data-dest-card]");
    if (!card) return;
    currentFilterDest = card.getAttribute("data-dest-card");
    document.getElementById("exploreWhere").value = currentFilterDest;
    showView("explore");
  });

  // ---------------- Render Stay Card HTML ----------------
  function createStayCard(stay) {
    const isSaved = savedStays.has(stay.id);
    return `
      <article class="stay-card reveal-up" data-stay-id="${stay.id}">
        <div class="stay-img-wrap">
          <img src="${stay.image}" alt="${stay.title}" loading="lazy" />
          <div class="rating-badge">
            <span class="star">★</span> ${stay.rating} <span>(${stay.reviews})</span>
          </div>
          <button type="button" class="wishlist-btn ${isSaved ? "saved" : ""}" data-wishlist="${stay.id}" aria-label="Save stay">
            <i data-lucide="heart"></i>
          </button>
        </div>
        <div class="stay-body">
          <h3>${stay.title}</h3>
          <div class="stay-loc"><i data-lucide="map-pin" style="width:14px;height:14px;"></i> ${stay.location}</div>
          <div class="stay-meta">
            <span>${stay.rooms} Rooms</span>
            <span>• ${stay.guests} Guests</span>
            <span>• ${stay.tag}</span>
          </div>
          <div class="stay-footer">
            <div class="stay-price">
              <strong>₹${stay.price.toLocaleString("en-IN")}</strong> <span>/ night</span>
            </div>
            <span class="stay-arrow"><i data-lucide="arrow-right" style="width:16px;height:16px;"></i></span>
          </div>
        </div>
      </article>
    `;
  }

  // Render Featured Stays on Home
  document.getElementById("featuredStaysGrid").innerHTML = STAYS.slice(0, 4).map(createStayCard).join("");

  // ---------------- Render Experiences ----------------
  const experiencesGrid = document.getElementById("experiencesGrid");
  experiencesGrid.innerHTML = EXPERIENCES.map((exp, idx) => `
    <div class="exp-card reveal-up delay-${idx % 4}" data-exp-idx="${idx}">
      <img src="${exp.image}" alt="${exp.title}" loading="lazy" />
      <div class="exp-overlay">
        <span>${exp.title}</span>
        <div class="exp-play"><i data-lucide="play" style="width:14px;height:14px;"></i></div>
      </div>
    </div>
  `).join("");

  experiencesGrid.addEventListener("click", (e) => {
    const card = e.target.closest("[data-exp-idx]");
    if (!card) return;
    const exp = EXPERIENCES[card.getAttribute("data-exp-idx")];
    document.getElementById("experienceModalBody").innerHTML = `
      <img src="${exp.image}" alt="${exp.title}" style="width:100%;height:280px;object-fit:cover;border-radius:12px;margin-bottom:16px;" />
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
        <h3 style="font-family:var(--font-serif);font-size:1.5rem;">${exp.title}</h3>
        <span class="badge-soft">Story • ${exp.duration}</span>
      </div>
      <p style="color:var(--text-muted);margin-bottom:16px;">${exp.summary}</p>
      <button class="btn btn-primary" onclick="document.getElementById('experienceModal').classList.remove('open')">Explore Stays Nearby</button>
    `;
    document.getElementById("experienceModal").classList.add("open");
  });

  // ---------------- Wishlist & Stay Detail Clicks ----------------
  document.addEventListener("click", (e) => {
    const wishBtn = e.target.closest("[data-wishlist]");
    if (wishBtn) {
      e.stopPropagation();
      const id = Number(wishBtn.getAttribute("data-wishlist"));
      if (savedStays.has(id)) {
        savedStays.delete(id);
        wishBtn.classList.remove("saved");
        showToast("Removed from saved stays");
      } else {
        savedStays.add(id);
        wishBtn.classList.add("saved");
        showToast("Saved to your wishlist!");
      }
      localStorage.setItem("assam_saved", JSON.stringify([...savedStays]));
      return;
    }

    const stayCard = e.target.closest("[data-stay-id]");
    if (stayCard) {
      const id = Number(stayCard.getAttribute("data-stay-id"));
      openStayDetail(id);
    }
  });

  // ---------------- Search Forms & Popular Pills ----------------
  document.querySelectorAll(".popular-pills .pill").forEach(pill => {
    pill.addEventListener("click", () => {
      const dest = pill.getAttribute("data-dest");
      document.getElementById("heroWhere").value = dest;
      currentFilterDest = dest;
      document.getElementById("exploreWhere").value = dest;
      showView("explore");
    });
  });

  document.getElementById("heroSearchForm").addEventListener("submit", (e) => {
    e.preventDefault();
    currentFilterDest = document.getElementById("heroWhere").value.trim();
    document.getElementById("exploreWhere").value = currentFilterDest;
    showView("explore");
  });

  document.getElementById("exploreSearchForm").addEventListener("submit", (e) => {
    e.preventDefault();
    currentFilterDest = document.getElementById("exploreWhere").value.trim();
    renderExploreStays();
  });

  // ---------------- Explore Filters & Sorting ----------------
  const priceRangeInput = document.getElementById("priceRangeInput");
  const priceRangeVal = document.getElementById("priceRangeVal");
  const sortSelect = document.getElementById("sortSelect");
  const ratingFilter = document.getElementById("ratingFilter");

  priceRangeInput.addEventListener("input", () => {
    priceRangeVal.textContent = Number(priceRangeInput.value).toLocaleString("en-IN");
    renderExploreStays();
  });

  document.querySelectorAll('input[name="propType"], input[name="amenity"]').forEach(cb => {
    cb.addEventListener("change", renderExploreStays);
  });

  ratingFilter.addEventListener("change", renderExploreStays);
  sortSelect.addEventListener("change", renderExploreStays);

  document.getElementById("resetFiltersBtn").addEventListener("click", () => {
    currentFilterDest = "";
    document.getElementById("exploreWhere").value = "";
    priceRangeInput.value = 10000;
    priceRangeVal.textContent = "10,000";
    document.querySelectorAll('input[name="propType"]').forEach(cb => cb.checked = true);
    document.querySelectorAll('input[name="amenity"]').forEach(cb => cb.checked = false);
    ratingFilter.checked = false;
    sortSelect.value = "popular";
    renderExploreStays();
  });

  document.getElementById("mobileFilterToggle").addEventListener("click", () => {
    document.getElementById("filtersSidebar").classList.toggle("open");
  });

  function renderExploreStays() {
    const maxPrice = Number(priceRangeInput.value);
    const selectedTypes = [...document.querySelectorAll('input[name="propType"]:checked')].map(c => c.value);
    const selectedAmenities = [...document.querySelectorAll('input[name="amenity"]:checked')].map(c => c.value);
    const minRating = ratingFilter.checked ? 4.5 : 0;
    const query = currentFilterDest.toLowerCase();

    let filtered = STAYS.filter(s => {
      const matchDest = !query || s.destination.toLowerCase().includes(query) || s.location.toLowerCase().includes(query) || s.title.toLowerCase().includes(query);
      const matchPrice = s.price <= maxPrice;
      const matchType = selectedTypes.includes(s.type);
      const matchRating = s.rating >= minRating;
      const matchAmenities = selectedAmenities.every(a => s.amenities.includes(a));
      return matchDest && matchPrice && matchType && matchRating && matchAmenities;
    });

    const sortBy = sortSelect.value;
    if (sortBy === "price-asc") filtered.sort((a, b) => a.price - b.price);
    if (sortBy === "price-desc") filtered.sort((a, b) => b.price - a.price);
    if (sortBy === "rating") filtered.sort((a, b) => b.rating - a.rating);

    document.getElementById("resultsCount").textContent = filtered.length;
    const grid = document.getElementById("exploreStaysGrid");

    if (filtered.length === 0) {
      grid.innerHTML = `<div style="grid-column:1/-1;text-align:center;padding:48px 20px;">
        <h3>No stays match your filters</h3>
        <p style="color:var(--text-muted);margin-top:6px;">Try adjusting your price range or clearing filters.</p>
      </div>`;
    } else {
      grid.innerHTML = filtered.map(createStayCard).join("");
    }
    observeReveals();
    lucide.createIcons();
  }

  // ---------------- Stay Detail Page ----------------
  function openStayDetail(id) {
    const stay = STAYS.find(s => s.id === id) || STAYS[0];
    const container = document.getElementById("stayDetailContent");

    container.innerHTML = `
      <div class="detail-breadcrumb">
        <button class="link-btn" data-nav="explore"><i data-lucide="arrow-left"></i> Back to results</button>
        <div style="display:flex;gap:10px;">
          <button class="btn btn-outline btn-sm" onclick="navigator.clipboard?.writeText(window.location.href);"><i data-lucide="share-2"></i> Share</button>
          <button class="btn btn-outline btn-sm" data-wishlist="${stay.id}"><i data-lucide="heart"></i> Save</button>
        </div>
      </div>

      <div class="detail-title-row">
        <h1>${stay.title}</h1>
        <p style="color:var(--text-muted);">
          <i data-lucide="map-pin" style="width:15px;height:15px;display:inline;vertical-align:middle;"></i> ${stay.location}
          &nbsp;•&nbsp; ★ <strong>${stay.rating}</strong> (${stay.reviews} reviews)
        </p>
      </div>

      <div class="detail-gallery">
        <img src="${stay.gallery[0]}" alt="${stay.title}" class="gallery-main" />
        <img src="${stay.gallery[1]}" alt="View 2" />
        <img src="${stay.gallery[2]}" alt="View 3" />
        <img src="${stay.gallery[3]}" alt="View 4" />
        <img src="${stay.gallery[4]}" alt="View 5" />
      </div>

      <div class="detail-body-grid">
        <div>
          <div class="detail-tabs">
            <button class="detail-tab active">Overview</button>
            <button class="detail-tab">Amenities</button>
            <button class="detail-tab">Reviews</button>
            <button class="detail-tab">Location</button>
          </div>

          <h3>About this stay</h3>
          <p style="color:var(--text-muted);margin:10px 0 20px;">${stay.description}</p>

          <div style="display:flex;gap:20px;flex-wrap:wrap;padding:16px;background:var(--surface);border:1px solid var(--border);border-radius:12px;margin-bottom:24px;">
            <span><strong>Entire ${stay.type}</strong></span>
            <span>• ${stay.guests} Guests</span>
            <span>• ${stay.rooms} Bedrooms</span>
            <span>• ${stay.bathrooms} Bathrooms</span>
          </div>

          <h3>Top Amenities</h3>
          <div class="amenities-list">
            ${stay.amenities.map(a => `<div class="amenity-chip"><i data-lucide="check-circle-2" style="width:16px;height:16px;color:var(--primary);"></i> ${a}</div>`).join("")}
          </div>
        </div>

        <aside class="booking-card">
          <div class="booking-price">₹${stay.price.toLocaleString("en-IN")} <span>/ night</span></div>
          <div class="booking-inputs">
            <div>
              <label style="font-size:0.75rem;font-weight:600;">Check-in</label>
              <input type="date" value="2026-12-12" />
            </div>
            <div>
              <label style="font-size:0.75rem;font-weight:600;">Check-out</label>
              <input type="date" value="2026-12-14" />
            </div>
          </div>
          <div style="margin-bottom:16px;">
            <label style="font-size:0.75rem;font-weight:600;display:block;margin-bottom:4px;">Guests</label>
            <select style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;">
              <option>2 Guests</option>
              <option>4 Guests</option>
              <option>6 Guests</option>
            </select>
          </div>
          <a href="https://wa.me/919864000000?text=Hi!%20I%20would%20like%20to%20enquire%20about%20${encodeURIComponent(stay.title)}" target="_blank" class="btn btn-primary w-full" style="margin-bottom:10px;">
            <i data-lucide="message-circle"></i> Enquire / Book on WhatsApp
          </a>
          <button type="button" class="btn btn-outline w-full" id="openEnquiryBtn">
            Or, Send an Enquiry
          </button>
          <div class="booking-guarantees">
            <span>✓ Free cancellation (as per host policy)</span>
            <span>✓ Direct with host — zero middleman fees</span>
            <span>✓ Secure &amp; verified Assam Homestays property</span>
          </div>
        </aside>
      </div>
    `;

    document.getElementById("openEnquiryBtn").addEventListener("click", () => {
      document.getElementById("enquiryStayName").textContent = stay.title;
      document.getElementById("enquiryModal").classList.add("open");
    });

    showView("detail");
  }

  // ---------------- Host Dashboard Properties ----------------
  function renderDashboardProperties() {
    const grid = document.getElementById("dashPropertiesGrid");
    grid.innerHTML = STAYS.slice(0, 3).map(s => `
      <div class="stay-card" data-stay-id="${s.id}">
        <div class="stay-img-wrap">
          <img src="${s.image}" alt="${s.title}" />
          <span class="rating-badge" style="background:#D8F3DC;color:#1B4332;">Active</span>
        </div>
        <div class="stay-body">
          <h3>${s.title}</h3>
          <div class="stay-loc">${s.location}</div>
          <div class="stay-footer">
            <div class="stay-price"><strong>₹${s.price.toLocaleString("en-IN")}</strong> <span>/ night</span></div>
          </div>
        </div>
      </div>
    `).join("");
  }

  // ---------------- Modals ----------------
  document.getElementById("loginBtn").addEventListener("click", () => {
    document.getElementById("loginModal").classList.add("open");
  });
  document.getElementById("mobileLoginBtn").addEventListener("click", () => {
    mobileDrawer.classList.remove("open");
    document.getElementById("loginModal").classList.add("open");
  });

  document.querySelectorAll("[data-close-modal]").forEach(btn => {
    btn.addEventListener("click", () => {
      document.getElementById(btn.getAttribute("data-close-modal")).classList.remove("open");
    });
  });

  document.getElementById("enquiryForm").addEventListener("submit", (e) => {
    e.preventDefault();
    document.getElementById("enquiryModal").classList.remove("open");
    showToast("Enquiry sent! The host will contact you shortly.");
    e.target.reset();
  });

  document.getElementById("loginForm").addEventListener("submit", (e) => {
    e.preventDefault();
    document.getElementById("loginModal").classList.remove("open");
    showToast("Signed in successfully!");
  });

  // Initial reveal observation
  observeReveals();
});
