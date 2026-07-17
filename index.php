<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Orchid IVY — Luxury Living, Sector 51 Gurugram</title>
  <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<!-- LOADER -->
<div id="loader">
  <div class="loader-logo">Orchid IVY</div>
</div>

<!-- CURTAIN -->
<div id="curtain"></div>

<!-- PLAN LIGHTBOX -->
<div class="plan-lightbox" id="planLightbox" onclick="if(event.target===this)closePlanLightbox()">
  <div class="plan-lightbox-close" onclick="closePlanLightbox()">&times;</div>
  <img id="planLightboxImg" src="" alt="Full Floor Plan" />
</div>

<!-- NAV -->
<nav id="navbar">
  <a class="nav-logo" href="#" onclick="navigateTo('home',this);return false;">
    <img src="https://orchidivyfloors.com/images/logo1.png" alt="Orchid IVY" onerror="this.style.display='none'" />
  </a>
  <ul class="nav-links" id="navLinks">
    <li><a href="#" class="active" data-page="home"   onclick="navigateTo('home',this);return false;">Home</a></li>
    <li><a href="#" data-page="about"      onclick="navigateTo('about',this);return false;">About</a></li>
    <li><a href="#" data-page="highlights" onclick="navigateTo('highlights',this);return false;">Highlights</a></li>
    <li><a href="#" data-page="plans"      onclick="navigateTo('plans',this);return false;">Floor Plans</a></li>
    <li><a href="#" data-page="gallery"    onclick="navigateTo('gallery',this);return false;">Gallery</a></li>
    <li><a href="#" data-page="location"   onclick="navigateTo('location',this);return false;">Location</a></li>
    <li><a href="#" data-page="partners"   onclick="navigateTo('partners',this);return false;">Channel Partners</a></li>
    <li><a href="#" data-page="contact"    onclick="navigateTo('contact',this);return false;">Contact</a></li>
  </ul>
  <div class="hamburger" id="hamburger" onclick="toggleMenu()">
    <span></span><span></span><span></span>
  </div>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
  <a href="#" onclick="navigateTo('home',this);toggleMenu();return false;">Home</a>
  <a href="#" onclick="navigateTo('about',this);toggleMenu();return false;">About</a>
  <a href="#" onclick="navigateTo('highlights',this);toggleMenu();return false;">Highlights</a>
  <a href="#" onclick="navigateTo('plans',this);toggleMenu();return false;">Floor Plans</a>
  <a href="#" onclick="navigateTo('gallery',this);toggleMenu();return false;">Gallery</a>
  <a href="#" onclick="navigateTo('location',this);toggleMenu();return false;">Location</a>
  <a href="#" onclick="navigateTo('partners',this);toggleMenu();return false;">Channel Partners</a>
  <a href="#" onclick="navigateTo('contact',this);toggleMenu();return false;">Contact</a>
</div>

<!-- ═══════════════════════════════════════════ -->
<!-- PAGE: HOME -->
<!-- ═══════════════════════════════════════════ -->
<div class="page active" id="page-home">
  <!-- VIDEO BACKGROUND -->
  <div class="hero-video-wrap">
    <video id="heroVideo" autoplay loop playsinline poster="images/about-us-page.jpeg" style="filter:brightness(0.4) contrast(1.1) saturate(0.85)">
      <source src="images/hero.mp4" type="video/mp4" />
    </video>
  </div>
  <div class="hero-mute-toggle" id="heroMuteToggle" onclick="toggleHeroSound()" title="Unmute video">🔇</div>

  <!-- HERO CONTENT -->
  <div class="hero-content">
    <span class="hero-tagline">Premium 3 &amp; 4 BHK Residences | Sector 51, Gurugram</span>
    <h1 class="hero-title">Where You Are<br><em>The Center</em></h1>
    <p class="hero-subtitle">A home designed around the way your life flows</p>
    <div class="hero-cta">
      <a href="#" class="btn-primary" onclick="navigateTo('contact',this);return false;">Book a Visit</a>
      <a href="#" class="btn-outline" onclick="navigateTo('plans',this);return false;">View Floor Plans</a>
    </div>
  </div>

  <!-- SCROLL INDICATOR -->
  <div class="hero-scroll" onclick="navigateTo('about',null)">
    <div class="scroll-line"></div>
    <span>Explore</span>
  </div>

  <!-- STATS BAR -->
  <div class="stats-bar">
    <div class="stat-item">
      <span class="stat-num">3 & 4</span>
      <span class="stat-label">BHK + Study</span>
    </div>
    <div class="stat-item">
      <span class="stat-num">1</span>
      <span class="stat-label">Lift per 4 Homes</span>
    </div>
    <div class="stat-item">
      <span class="stat-num">2</span>
      <span class="stat-label">Car Parkings</span>
    </div>
    <div class="stat-item">
      <span class="stat-num">HRERA</span>
      <span class="stat-label">Approved Project</span>
    </div>
    <div class="stat-item">
      <span class="stat-num">AC</span>
      <span class="stat-label">Air Conditioned Homes</span>
    </div>
  </div>
</div>

<!-- ═══════════════════════════════════════════ -->
<!-- PAGE: ABOUT -->
<!-- ═══════════════════════════════════════════ -->
<div class="page" id="page-about">
  <div class="inner-page">

    <!-- ABOUT HERO BANNER -->
    <div style="position:relative;height:55vh;min-height:360px;overflow:hidden;display:flex;align-items:center;justify-content:center;text-align:center;">
      <img src="images/about-banner.jpeg"
           style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center"
           onerror="this.src='https://orchidivyfloors.com/images/about-image-2.jpg'" alt="" />
      <div style="position:absolute;inset:0;background:linear-gradient(to bottom,rgba(0,0,0,0.3) 0%,rgba(0,0,0,0.55) 100%)"></div>
      <div style="position:relative;z-index:2;padding:0 5vw">
        <span class="section-eyebrow reveal" style="display:block;margin-bottom:1rem">Introduction to Project</span>
        <h1 style="font-size:clamp(2rem,5vw,4rem);font-weight:300;line-height:1.15" class="reveal reveal-delay-1">
          Life Feels Different When<br>Everything Revolves Around <em style="color:var(--gold-light)">You</em>
        </h1>
      </div>
    </div>

    <!-- SECTION 1: ABOUT THE PROJECT -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;margin-top:2px" class="about-grid">
      <div class="about-text-col">
        <span class="section-eyebrow reveal" style="text-align:left">About The Project</span>
        <h2 style="font-size:clamp(1.6rem,3vw,2.6rem);font-weight:300;line-height:1.2;margin-bottom:1.5rem" class="reveal reveal-delay-1">
          Some Homes Ask You to Adjust.<br>This One Has Already <em style="color:var(--gold-light)">Adjusted to You</em>
        </h2>
        <p class="reveal reveal-delay-2" style="color:rgba(255,255,255,0.68);line-height:1.9;font-weight:300;font-size:0.97rem;margin-bottom:1.2rem">
          Thoughtfully planned spaces. A connected neighbourhood. Everyday conveniences within easy reach.
        </p>
        <p class="reveal reveal-delay-2" style="color:rgba(255,255,255,0.68);line-height:1.9;font-weight:300;font-size:0.97rem">
          Because when you're at the center, life simply feels effortless.
        </p>

        <!-- KEY STATS -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:1px;background:rgba(201,168,76,0.12);margin-top:2.5rem" class="reveal reveal-delay-3">
          <div style="background:#0d0d0d;padding:1.4rem 1.2rem;text-align:center">
            <span style="display:block;font-size:1.8rem;color:var(--gold);font-weight:300">40+</span>
            <span style="font-size:0.65rem;letter-spacing:0.2em;text-transform:uppercase;color:rgba(255,255,255,0.45);font-family:'Helvetica Neue',sans-serif">Years of Legacy</span>
          </div>
          <div style="background:#0d0d0d;padding:1.4rem 1.2rem;text-align:center">
            <span style="display:block;font-size:1.8rem;color:var(--gold);font-weight:300">7</span>
            <span style="font-size:0.65rem;letter-spacing:0.2em;text-transform:uppercase;color:rgba(255,255,255,0.45);font-family:'Helvetica Neue',sans-serif">Generations</span>
          </div>
          <div style="background:#0d0d0d;padding:1.4rem 1.2rem;text-align:center">
            <span style="display:block;font-size:1.8rem;color:var(--gold);font-weight:300">3.5 & 4.5</span>
            <span style="font-size:0.65rem;letter-spacing:0.2em;text-transform:uppercase;color:rgba(255,255,255,0.45);font-family:'Helvetica Neue',sans-serif">BHK Options</span>
          </div>
          <div style="background:#0d0d0d;padding:1.4rem 1.2rem;text-align:center">
            <span style="display:block;font-size:1.8rem;color:var(--gold);font-weight:300">HRERA</span>
            <span style="font-size:0.65rem;letter-spacing:0.2em;text-transform:uppercase;color:rgba(255,255,255,0.45);font-family:'Helvetica Neue',sans-serif">Approved</span>
          </div>
        </div>
      </div>
      <div class="about-img-col reveal">
        <img src="images/about-us-page.jpeg" alt="Orchid IVY Project" loading="lazy"
             onerror="this.src='https://orchidivyfloors.com/images/about-1.jpg'" />
      </div>
    </div>

    <!-- SECTION 2: OUR VISION (full-width dark) -->
    <div style="background:#060606;padding:5rem 8vw;margin-top:2px">
      <div style="max-width:900px;margin:0 auto;text-align:center">
        <span class="section-eyebrow reveal" style="display:block;margin-bottom:1rem">Our Philosophy</span>
        <h2 style="font-size:clamp(1.8rem,3.5vw,3rem);font-weight:300;margin-bottom:3rem" class="reveal reveal-delay-1">
          A Home That Puts <em style="color:var(--gold-light)">You First</em>
        </h2>
        <div class="section-line" style="margin:0 auto 3rem"></div>
      </div>

      <!-- Vision cards grid -->
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1px;background:rgba(201,168,76,0.1);max-width:1100px;margin:0 auto">
        <div style="background:#0a0a0a;padding:2.5rem 2rem" class="reveal">
          <div style="font-size:1.5rem;margin-bottom:1rem">🏗️</div>
          <h4 style="font-size:0.9rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:0.8rem;font-family:'Helvetica Neue',sans-serif;font-weight:500">Unique Pricing Model</h4>
          <p style="font-size:0.85rem;color:rgba(255,255,255,0.55);line-height:1.8;font-family:'Helvetica Neue',sans-serif">Per-floor pricing model for high-end living spaces providing an unparalleled community experience.</p>
        </div>
        <div style="background:#0a0a0a;padding:2.5rem 2rem" class="reveal reveal-delay-1">
          <div style="font-size:1.5rem;margin-bottom:1rem">🌿</div>
          <h4 style="font-size:0.9rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:0.8rem;font-family:'Helvetica Neue',sans-serif;font-weight:500">Lush Green Design</h4>
          <p style="font-size:0.85rem;color:rgba(255,255,255,0.55);line-height:1.8;font-family:'Helvetica Neue',sans-serif">Boundary fences covered with natural plants, granite cobblestone pathways, and exceptional lighting.</p>
        </div>
        <div style="background:#0a0a0a;padding:2.5rem 2rem" class="reveal reveal-delay-2">
          <div style="font-size:1.5rem;margin-bottom:1rem">🔋</div>
          <h4 style="font-size:0.9rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:0.8rem;font-family:'Helvetica Neue',sans-serif;font-weight:500">EV Charging Ready</h4>
          <p style="font-size:0.85rem;color:rgba(255,255,255,0.55);line-height:1.8;font-family:'Helvetica Neue',sans-serif">Parking spaces equipped with car charging stations for electric vehicles — future ready.</p>
        </div>
        <div style="background:#0a0a0a;padding:2.5rem 2rem" class="reveal reveal-delay-3">
          <div style="font-size:1.5rem;margin-bottom:1rem">🛡️</div>
          <h4 style="font-size:0.9rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:0.8rem;font-family:'Helvetica Neue',sans-serif;font-weight:500">Integrated Security</h4>
          <p style="font-size:0.85rem;color:rgba(255,255,255,0.55);line-height:1.8;font-family:'Helvetica Neue',sans-serif">Biometric entries, guest registries, and controlled access for all community areas inside the project.</p>
        </div>
        <div style="background:#0a0a0a;padding:2.5rem 2rem" class="reveal">
          <div style="font-size:1.5rem;margin-bottom:1rem">🏠</div>
          <h4 style="font-size:0.9rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:0.8rem;font-family:'Helvetica Neue',sans-serif;font-weight:500">End-to-End Balconies</h4>
          <p style="font-size:0.85rem;color:rgba(255,255,255,0.55);line-height:1.8;font-family:'Helvetica Neue',sans-serif">Each home features end-to-end balconies, a common terrace area, and free dedicated basement rooms.</p>
        </div>
        <div style="background:#0a0a0a;padding:2.5rem 2rem" class="reveal reveal-delay-1">
          <div style="font-size:1.5rem;margin-bottom:1rem">♻️</div>
          <h4 style="font-size:0.9rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:0.8rem;font-family:'Helvetica Neue',sans-serif;font-weight:500">Zero Waste Design</h4>
          <p style="font-size:0.85rem;color:rgba(255,255,255,0.55);line-height:1.8;font-family:'Helvetica Neue',sans-serif">Efficient space planning resulting in zero-circulation wastage, built with latest sustainable technologies.</p>
        </div>
      </div>

      <!-- Long vision para -->
      <div style="max-width:820px;margin:4rem auto 0;text-align:center" class="reveal">
        <p style="color:rgba(255,255,255,0.5);line-height:2;font-size:0.95rem;font-family:'Helvetica Neue',sans-serif;font-style:italic;border-left:2px solid var(--gold);padding-left:1.5rem;text-align:left">
          Every detail begins with one thought — not the building, not the amenities, but you. From spacious layouts to seamless connectivity, every experience is designed to make everyday living feel naturally complete.
        </p>
      </div>
    </div>

    <!-- SECTION 3: LEGACY / COMPANY -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:0;margin-top:2px" class="about-grid">
      <div class="about-img-col reveal" style="min-height:400px">
        <img src="https://orchidivyfloors.com/images/about-1.jpg" alt="Orchid Legacy" loading="lazy" />
      </div>
      <div class="about-text-col">
        <span class="section-eyebrow reveal" style="text-align:left">About Us</span>
        <h2 style="font-size:clamp(1.6rem,3vw,2.4rem);font-weight:300;line-height:1.25;margin-bottom:1.5rem" class="reveal reveal-delay-1">
          Four Decades of<br><em style="color:var(--gold-light)">People-First Design</em>
        </h2>
        <p class="reveal reveal-delay-2" style="color:rgba(255,255,255,0.68);line-height:1.9;font-weight:300;font-size:0.95rem;margin-bottom:1rem">
          For over four decades, Orchid has been shaping spaces that put people first.
        </p>
        <p class="reveal reveal-delay-2" style="color:rgba(255,255,255,0.68);line-height:1.9;font-weight:300;font-size:0.95rem;margin-bottom:2rem">
          Driven by thoughtful design, quality craftsmanship and a vision for better living, every Orchid development is created to inspire today and endure for generations.
        </p>
        <div class="about-pillars reveal reveal-delay-3">
          <div class="pillar"><div class="pillar-dot"></div><span>Landmark Projects at Prime Locations</span></div>
          <div class="pillar"><div class="pillar-dot"></div><span>Numerous Happy Families &amp; Clients</span></div>
          <div class="pillar"><div class="pillar-dot"></div><span>Innovative Designs &amp; Modern Facilities</span></div>
          <div class="pillar"><div class="pillar-dot"></div><span>Promise of Quality &amp; On-Time Delivery</span></div>
          <div class="pillar"><div class="pillar-dot"></div><span>Customer Centric Approach</span></div>
          <div class="pillar"><div class="pillar-dot"></div><span>Stringent Safety Practices</span></div>
        </div>
      </div>
    </div>

    <!-- IMAGE STRIP -->
    <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:2px;margin-top:2px">
      <div style="overflow:hidden;height:140px"><img src="https://orchidivyfloors.com/images/about-1.jpg" style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'" /></div>
      <div style="overflow:hidden;height:140px"><img src="https://orchidivyfloors.com/images/about-2.jpg" style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'" /></div>
      <div style="overflow:hidden;height:140px"><img src="https://orchidivyfloors.com/images/about-3.jpg" style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'" /></div>
      <div style="overflow:hidden;height:140px"><img src="https://orchidivyfloors.com/images/about-4.jpg" style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'" /></div>
      <div style="overflow:hidden;height:140px"><img src="https://orchidivyfloors.com/images/about-5.jpg" style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'" /></div>
      <div style="overflow:hidden;height:140px"><img src="https://orchidivyfloors.com/images/about-6.jpg" style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'" /></div>
      <div style="overflow:hidden;height:140px"><img src="https://orchidivyfloors.com/images/about-7.jpg" style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s" onmouseover="this.style.transform='scale(1.08)'" onmouseout="this.style.transform='scale(1)'" /></div>
    </div>

    <!-- CTA -->
    <div style="background:#060606;padding:4rem 5vw;text-align:center">
      <p class="reveal" style="color:rgba(255,255,255,0.5);font-family:'Helvetica Neue',sans-serif;margin-bottom:1.5rem;font-size:0.9rem">
        Come See What It Feels Like to Be at the Center
      </p>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap" class="reveal reveal-delay-1">
        <a href="#" class="btn-primary" onclick="navigateTo('contact',this);return false;">Schedule a Visit</a>
        <a href="#" class="btn-outline" onclick="navigateTo('plans',this);return false;">View Floor Plans</a>
      </div>
    </div>

    <footer>
      <p style="max-width:520px;margin:0 auto 1.5rem;font-size:0.85rem;color:rgba(255,255,255,0.45);font-family:'Helvetica Neue',sans-serif;font-weight:300;line-height:1.8;letter-spacing:0.02em">Because home should never feel like a compromise. When space, privacy, convenience and connection come together, life naturally finds its center. And so do you.</p>
      <img src="https://orchidivyfloors.com/images/logo1.png" alt="Orchid IVY" onerror="this.style.display='none'" />
      <p>© 2026 Orchid IVY — Orchid Infrastructure Developers Pvt. Ltd.</p>
      <p class="footer-rera">HRERA Reg. No. 72 of 2022 | 121 of 2022 | www.haryanarera.gov.in</p>
    </footer>
  </div>
</div>

<!-- ═══════════════════════════════════════════ -->
<!-- PAGE: HIGHLIGHTS -->
<!-- ═══════════════════════════════════════════ -->
<div class="page" id="page-highlights">
  <div class="inner-page">

    <!-- HIGHLIGHTS HERO BANNER -->
    <div style="position:relative;height:55vh;min-height:360px;overflow:hidden;display:flex;align-items:center;justify-content:center;text-align:center;">
      <img src="images/highlight-banner.jpeg"
           style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center"
           alt="" />
      <div style="position:absolute;inset:0;background:linear-gradient(to bottom,rgba(0,0,0,0.3) 0%,rgba(0,0,0,0.55) 100%)"></div>
      <div style="position:relative;z-index:2;padding:0 5vw">
        <span class="section-eyebrow reveal" style="display:block;margin-bottom:1rem">Amenities</span>
        <h1 style="font-size:clamp(2rem,5vw,4rem);font-weight:300;line-height:1.15" class="reveal reveal-delay-1">
          Everything Designed <em style="color:var(--gold-light)">Around You</em>
        </h1>
        <p class="reveal reveal-delay-2" style="margin-top:1rem;color:rgba(255,255,255,0.6);font-family:'Helvetica Neue',sans-serif;font-size:0.95rem;letter-spacing:0.05em">
          to make everyday life simpler
        </p>
      </div>
    </div>

    <div class="highlights-grid" style="margin-top:4rem">
      <div class="highlight-card reveal">
        <div class="highlight-icon">🏘️</div>
        <div class="highlight-title">Low-Rise Community</div>
        <div class="highlight-desc">A low-rise community designed for privacy, space and a close-knit neighbourhood feel.</div>
      </div>
      <div class="highlight-card reveal reveal-delay-1">
        <div class="highlight-icon">🏡</div>
        <div class="highlight-title">Private Terrace Space</div>
        <div class="highlight-desc">Exclusive private terrace for each home — your own outdoor sanctuary.</div>
      </div>
      <div class="highlight-card reveal reveal-delay-2">
        <div class="highlight-icon">📚</div>
        <div class="highlight-title">Additional Study Room</div>
        <div class="highlight-desc">A dedicated study room built into every home for work, learning or quiet time.</div>
      </div>
      <div class="highlight-card reveal reveal-delay-3">
        <div class="highlight-icon">❄️</div>
        <div class="highlight-title">Air-Conditioned Homes</div>
        <div class="highlight-desc">Fully air conditioned homes for year-round comfort in every room.</div>
      </div>
      <div class="highlight-card reveal">
        <div class="highlight-icon">🍳</div>
        <div class="highlight-title">Modular Kitchen</div>
        <div class="highlight-desc">Premium modular kitchens with utility areas designed for modern lifestyles.</div>
      </div>
      <div class="highlight-card reveal reveal-delay-1">
        <div class="highlight-icon">🔐</div>
        <div class="highlight-title">Biometric Access</div>
        <div class="highlight-desc">Controlled access with advanced biometric security for complete peace of mind.</div>
      </div>
      <div class="highlight-card reveal reveal-delay-2">
        <div class="highlight-icon">🔋</div>
        <div class="highlight-title">EV Charging Provision</div>
        <div class="highlight-desc">Parking spaces equipped with EV charging provision — future ready.</div>
      </div>
      <div class="highlight-card reveal reveal-delay-3">
        <div class="highlight-icon">📦</div>
        <div class="highlight-title">Basement Utility Area</div>
        <div class="highlight-desc">A dedicated utility area in the basement for every home.</div>
      </div>
      <div class="highlight-card reveal">
        <div class="highlight-icon">👨‍👩‍👧</div>
        <div class="highlight-title">Separate Staff Room</div>
        <div class="highlight-desc">A separate staff room in the basement for comfortable modern living.</div>
      </div>
      <div class="highlight-card reveal reveal-delay-1">
        <div class="highlight-icon">🚗</div>
        <div class="highlight-title">2 Car Parkings</div>
        <div class="highlight-desc">2 dedicated car parking spaces with every home.</div>
      </div>
    </div>
    <footer>
      <p style="max-width:520px;margin:0 auto 1.5rem;font-size:0.85rem;color:rgba(255,255,255,0.45);font-family:'Helvetica Neue',sans-serif;font-weight:300;line-height:1.8;letter-spacing:0.02em">Because home should never feel like a compromise. When space, privacy, convenience and connection come together, life naturally finds its center. And so do you.</p>
      <img src="https://orchidivyfloors.com/images/logo1.png" alt="Orchid IVY" onerror="this.style.display='none'" />
      <p>© 2026 Orchid IVY — All Rights Reserved</p>
      <p class="footer-rera">HRERA Reg. No. 72 of 2022 | 121 of 2022</p>
    </footer>
  </div>
</div>

<!-- ═══════════════════════════════════════════ -->
<!-- PAGE: FLOOR PLANS -->
<!-- ═══════════════════════════════════════════ -->
<div class="page" id="page-plans">
  <div class="inner-page">
    <!-- FLOOR PLANS HERO BANNER -->
    <div style="position:relative;height:55vh;min-height:360px;overflow:hidden;display:flex;align-items:center;justify-content:center;text-align:center;">
      <img src="images/highlight-banner.jpeg"
           style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center"
           alt="" />
      <div style="position:absolute;inset:0;background:linear-gradient(to bottom,rgba(0,0,0,0.3) 0%,rgba(0,0,0,0.55) 100%)"></div>
      <div style="position:relative;z-index:2;padding:0 5vw">
        <span class="section-eyebrow reveal" style="display:block;margin-bottom:1rem">Residences</span>
        <h1 style="font-size:clamp(2rem,5vw,4rem);font-weight:300;line-height:1.15" class="reveal reveal-delay-1">
          Floor <em style="color:var(--gold-light)">Plans</em>
        </h1>
      </div>
    </div>

    <div class="plans-grid" style="margin-top:4rem">
      <div class="plan-card reveal">
        <div class="plan-img" style="cursor:zoom-in" onclick="openPlanLightbox('https://orchidivyfloors.com/images/3BHK-big.jpg')">
          <img src="https://orchidivyfloors.com/images/3BHK-floor.jpg" alt="3BHK Floor Plan" loading="lazy" />
          <span class="plan-badge">3 BHK</span>
        </div>
        <div class="plan-info">
          <h3>3BHK + Study</h3>
          <p>With additional allocated common area in basement and private terrace.</p>
          <div class="plan-features">
            <span class="plan-feat-tag">3 Bedrooms</span>
            <span class="plan-feat-tag">Study Room</span>
            <span class="plan-feat-tag">Basement</span>
            <span class="plan-feat-tag">Private Terrace</span>
          </div>
          <a href="#" class="btn-primary" onclick="openPlanLightbox('https://orchidivyfloors.com/images/3BHK-big.jpg');return false;">View Full Plan</a>
        </div>
      </div>
      <div class="plan-card reveal reveal-delay-2">
        <div class="plan-img" style="cursor:zoom-in" onclick="openPlanLightbox('https://orchidivyfloors.com/images/4BHK-big.jpg')">
          <img src="https://orchidivyfloors.com/images/4BHK-floor.jpg" alt="4BHK Floor Plan" loading="lazy" />
          <span class="plan-badge">4 BHK</span>
        </div>
        <div class="plan-info">
          <h3>4BHK + Study</h3>
          <p>With additional allocated common area in basement and private terrace.</p>
          <div class="plan-features">
            <span class="plan-feat-tag">4 Bedrooms</span>
            <span class="plan-feat-tag">Study Room</span>
            <span class="plan-feat-tag">Basement</span>
            <span class="plan-feat-tag">Private Terrace</span>
          </div>
          <a href="#" class="btn-primary" onclick="openPlanLightbox('https://orchidivyfloors.com/images/4BHK-big.jpg');return false;">View Full Plan</a>
        </div>
      </div>
    </div>
    <!-- Brochure CTA -->
    <div style="text-align:center;padding:2rem 0 4rem;display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
      <a href="https://orchidivyfloors.com/images/OrchidIvy-Mini-brochure-webview.pdf" target="_blank" class="btn-primary">Download Brochure</a>
      <a href="https://orchidivyfloors.com/images/application-form.pdf" target="_blank" class="btn-outline">Application Form</a>
    </div>
    <footer>
      <p style="max-width:520px;margin:0 auto 1.5rem;font-size:0.85rem;color:rgba(255,255,255,0.45);font-family:'Helvetica Neue',sans-serif;font-weight:300;line-height:1.8;letter-spacing:0.02em">Because home should never feel like a compromise. When space, privacy, convenience and connection come together, life naturally finds its center. And so do you.</p>
      <img src="https://orchidivyfloors.com/images/logo1.png" alt="Orchid IVY" onerror="this.style.display='none'" />
      <p>© 2026 Orchid IVY — All Rights Reserved</p>
      <p class="footer-rera">HRERA Reg. No. 72 of 2022 | 121 of 2022</p>
    </footer>
  </div>
</div>

<!-- ═══════════════════════════════════════════ -->
<!-- PAGE: GALLERY -->
<!-- ═══════════════════════════════════════════ -->
<div class="page" id="page-gallery">
  <div class="inner-page">
    <!-- GALLERY HERO BANNER -->
    <div style="position:relative;height:55vh;min-height:360px;overflow:hidden;display:flex;align-items:center;justify-content:center;text-align:center;">
      <img src="images/highlight-banner.jpeg"
           style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center"
           alt="" />
      <div style="position:absolute;inset:0;background:linear-gradient(to bottom,rgba(0,0,0,0.3) 0%,rgba(0,0,0,0.55) 100%)"></div>
      <div style="position:relative;z-index:2;padding:0 5vw">
        <span class="section-eyebrow reveal" style="display:block;margin-bottom:1rem">Visual Tour</span>
        <h1 style="font-size:clamp(2rem,5vw,4rem);font-weight:300;line-height:1.15" class="reveal reveal-delay-1">
          Gallery
        </h1>
      </div>
    </div>

    <div class="gallery-slider reveal" style="margin-top:4rem">
      <div class="gallery-slider-track" id="galleryTrack">
        <div class="gallery-slide"><img src="images/gallery/3d%20view%20STREET%201%20AUG-edit.png" alt="3D View - Street" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">3D View — Street</div></div>
        <div class="gallery-slide"><img src="images/gallery/3d%20view%20STREET%201%20AUG.jpg" alt="3D View - Street" loading="lazy" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">3D View — Street</div></div>
        <div class="gallery-slide"><img src="images/gallery/Balcony%20View%20copy.png" alt="Balcony View" loading="lazy" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">Balcony View</div></div>
        <div class="gallery-slide"><img src="images/gallery/Balcony%20View.jpg" alt="Balcony View" loading="lazy" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">Balcony View</div></div>
        <div class="gallery-slide"><img src="images/gallery/Bedroom%202.jpg" alt="Bedroom" loading="lazy" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">Bedroom</div></div>
        <div class="gallery-slide"><img src="images/gallery/Entrance%20Gate%20copyeee.png" alt="Entrance Gate" loading="lazy" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">Entrance Gate</div></div>
        <div class="gallery-slide"><img src="images/gallery/Entrance%20Gate.jpg" alt="Entrance Gate" loading="lazy" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">Entrance Gate</div></div>
        <div class="gallery-slide"><img src="images/gallery/Front%20Elevation%20View.jpg" alt="Front Elevation View" loading="lazy" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">Front Elevation View</div></div>
        <div class="gallery-slide"><img src="images/gallery/Kids%20Bedroom.jpg" alt="Kids Bedroom" loading="lazy" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">Kids Bedroom</div></div>
        <div class="gallery-slide"><img src="images/gallery/Living%20%26%20Diining.jpg" alt="Living & Dining" loading="lazy" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">Living &amp; Dining</div></div>
        <div class="gallery-slide"><img src="images/gallery/M%20Bedroom.jpg" alt="Master Bedroom" loading="lazy" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">Master Bedroom</div></div>
        <div class="gallery-slide"><img src="images/gallery/Road%20Side%20View%20color%20correction.jpg" alt="Road Side View" loading="lazy" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">Road Side View</div></div>
        <div class="gallery-slide"><img src="images/gallery/Road%20Side%20View-Edit.jpg" alt="Road Side View" loading="lazy" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">Road Side View</div></div>
        <div class="gallery-slide"><img src="images/gallery/Road%20Side%20View.jpg" alt="Road Side View" loading="lazy" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">Road Side View</div></div>
        <div class="gallery-slide"><img src="images/gallery/Terrace%20View_With%20people.jpg" alt="Terrace View" loading="lazy" onclick="openPlanLightbox(this.src)" /><div class="gallery-slide-caption">Terrace View</div></div>
      </div>
      <div class="gallery-arrow prev" onclick="prevGallerySlide()">&#8249;</div>
      <div class="gallery-arrow next" onclick="nextGallerySlide()">&#8250;</div>
    </div>
    <div class="gallery-thumbs" id="galleryThumbs">
      <div class="gallery-thumb active" onclick="goToGallerySlide(0)"><img src="images/gallery/3d%20view%20STREET%201%20AUG-edit.png" alt="" /></div>
      <div class="gallery-thumb" onclick="goToGallerySlide(1)"><img src="images/gallery/3d%20view%20STREET%201%20AUG.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-thumb" onclick="goToGallerySlide(2)"><img src="images/gallery/Balcony%20View%20copy.png" alt="" loading="lazy" /></div>
      <div class="gallery-thumb" onclick="goToGallerySlide(3)"><img src="images/gallery/Balcony%20View.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-thumb" onclick="goToGallerySlide(4)"><img src="images/gallery/Bedroom%202.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-thumb" onclick="goToGallerySlide(5)"><img src="images/gallery/Entrance%20Gate%20copyeee.png" alt="" loading="lazy" /></div>
      <div class="gallery-thumb" onclick="goToGallerySlide(6)"><img src="images/gallery/Entrance%20Gate.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-thumb" onclick="goToGallerySlide(7)"><img src="images/gallery/Front%20Elevation%20View.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-thumb" onclick="goToGallerySlide(8)"><img src="images/gallery/Kids%20Bedroom.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-thumb" onclick="goToGallerySlide(9)"><img src="images/gallery/Living%20%26%20Diining.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-thumb" onclick="goToGallerySlide(10)"><img src="images/gallery/M%20Bedroom.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-thumb" onclick="goToGallerySlide(11)"><img src="images/gallery/Road%20Side%20View%20color%20correction.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-thumb" onclick="goToGallerySlide(12)"><img src="images/gallery/Road%20Side%20View-Edit.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-thumb" onclick="goToGallerySlide(13)"><img src="images/gallery/Road%20Side%20View.jpg" alt="" loading="lazy" /></div>
      <div class="gallery-thumb" onclick="goToGallerySlide(14)"><img src="images/gallery/Terrace%20View_With%20people.jpg" alt="" loading="lazy" /></div>
    </div>
    <!-- Walkthrough CTA -->
    <div style="text-align:center;padding:2rem 0 4rem">
      <a href="https://www.youtube.com/watch?v=gGrappTyJNM" target="_blank" class="btn-primary">▶ Watch Full Walkthrough</a>
    </div>
    <footer>
      <p style="max-width:520px;margin:0 auto 1.5rem;font-size:0.85rem;color:rgba(255,255,255,0.45);font-family:'Helvetica Neue',sans-serif;font-weight:300;line-height:1.8;letter-spacing:0.02em">Because home should never feel like a compromise. When space, privacy, convenience and connection come together, life naturally finds its center. And so do you.</p>
      <img src="https://orchidivyfloors.com/images/logo1.png" alt="Orchid IVY" onerror="this.style.display='none'" />
      <p>© 2026 Orchid IVY — All Rights Reserved</p>
    </footer>
  </div>
</div>

<!-- ═══════════════════════════════════════════ -->
<!-- PAGE: LOCATION -->
<!-- ═══════════════════════════════════════════ -->
<div class="page" id="page-location">
  <div class="inner-page">
    <!-- LOCATION HERO BANNER -->
    <div style="position:relative;height:55vh;min-height:360px;overflow:hidden;display:flex;align-items:center;justify-content:center;text-align:center;">
      <img src="images/highlight-banner.jpeg"
           style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center"
           alt="" />
      <div style="position:absolute;inset:0;background:linear-gradient(to bottom,rgba(0,0,0,0.3) 0%,rgba(0,0,0,0.55) 100%)"></div>
      <div style="position:relative;z-index:2;padding:0 5vw">
        <span class="section-eyebrow reveal" style="display:block;margin-bottom:1rem">Location Advantage</span>
        <h1 style="font-size:clamp(2rem,5vw,4rem);font-weight:300;line-height:1.15" class="reveal reveal-delay-1">
          Where Life is <em style="color:var(--gold-light)">Already Around</em>
        </h1>
      </div>
    </div>

    <div class="location-wrap" style="margin-top:4rem">
      <div class="map-container reveal">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3508.99!2d77.0641238!3d28.4302098!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d19d2da8f43e5%3A0xdcc607356404269b!2sOrchid%20IVY%20Floors!5e0!3m2!1sen!2sin!4v1720000000000!5m2!1sen!2sin"
          allowfullscreen loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
      <div class="location-details">
        <span class="section-eyebrow reveal" style="text-align:left">Address</span>
        <h3 class="reveal reveal-delay-1">Sector 51,<br><span class="gold-text">Gurugram, Haryana</span></h3>
        <p class="reveal reveal-delay-2">Everything that matters is already around the corner, so less time is spent commuting and more time is spent living.</p>
        <div class="about-pillars reveal reveal-delay-3" style="margin-top:0;margin-bottom:2rem">
          <div class="pillar"><div class="pillar-dot"></div><span>Top Schools</span></div>
          <div class="pillar"><div class="pillar-dot"></div><span>Multi-Speciality Healthcare</span></div>
          <div class="pillar"><div class="pillar-dot"></div><span>High-End Retail</span></div>
          <div class="pillar"><div class="pillar-dot"></div><span>Business Districts</span></div>
          <div class="pillar"><div class="pillar-dot"></div><span>Eateries &amp; Bars</span></div>
          <div class="pillar"><div class="pillar-dot"></div><span>Banks</span></div>
        </div>
        <span class="section-eyebrow reveal" style="text-align:left">Connectivity</span>
        <div class="location-highlights reveal reveal-delay-3" style="margin-top:1rem">
          <div class="loc-item">
            <span class="loc-dist" style="font-size:0.75rem">Easy Access</span>
            <span class="loc-name">Golf Course Road, Golf Course Extension Road &amp; Southern Peripheral Road</span>
          </div>
          <div class="loc-item">
            <span class="loc-dist" style="font-size:0.75rem">Close By</span>
            <span class="loc-name">Udhyog Vihar &amp; DLF Cyber City</span>
          </div>
          <div class="loc-item">
            <span class="loc-dist">6 km</span>
            <span class="loc-name">Huda City Centre Metro Station</span>
          </div>
          <div class="loc-item">
            <span class="loc-dist">7 km</span>
            <span class="loc-name">Sikandarpur Metro Station</span>
          </div>
          <div class="loc-item">
            <span class="loc-dist">13 km</span>
            <span class="loc-name">Gurugram Railway Station</span>
          </div>
          <div class="loc-item">
            <span class="loc-dist">19 km</span>
            <span class="loc-name">Indira Gandhi International Airport</span>
          </div>
        </div>
      </div>
    </div>
    <footer>
      <p style="max-width:520px;margin:0 auto 1.5rem;font-size:0.85rem;color:rgba(255,255,255,0.45);font-family:'Helvetica Neue',sans-serif;font-weight:300;line-height:1.8;letter-spacing:0.02em">Because home should never feel like a compromise. When space, privacy, convenience and connection come together, life naturally finds its center. And so do you.</p>
      <img src="https://orchidivyfloors.com/images/logo1.png" alt="Orchid IVY" onerror="this.style.display='none'" />
      <p>© 2026 Orchid IVY — All Rights Reserved</p>
      <p class="footer-rera">HRERA Reg. No. 72 of 2022 | 121 of 2022</p>
    </footer>
  </div>
</div>

<!-- ═══════════════════════════════════════════ -->
<!-- PAGE: CHANNEL PARTNERS -->
<!-- ═══════════════════════════════════════════ -->
<div class="page" id="page-partners">
  <div class="inner-page">
    <!-- PARTNERS HERO BANNER -->
    <div style="position:relative;height:55vh;min-height:360px;overflow:hidden;display:flex;align-items:center;justify-content:center;text-align:center;">
      <img src="images/highlight-banner.jpeg"
           style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center"
           alt="" />
      <div style="position:absolute;inset:0;background:linear-gradient(to bottom,rgba(0,0,0,0.3) 0%,rgba(0,0,0,0.55) 100%)"></div>
      <div style="position:relative;z-index:2;padding:0 5vw">
        <span class="section-eyebrow reveal" style="display:block;margin-bottom:1rem">Partner With Us</span>
        <h1 style="font-size:clamp(2rem,5vw,4rem);font-weight:300;line-height:1.15" class="reveal reveal-delay-1">
          Grow Together <em style="color:var(--gold-light)">with Orchid IVY</em>
        </h1>
        <p class="reveal reveal-delay-2" style="margin:1.2rem auto 0;max-width:560px;color:rgba(255,255,255,0.7);font-family:'Helvetica Neue',sans-serif;font-size:0.95rem;line-height:1.7">
          Join our exclusive channel partner network and earn industry-leading commissions on luxury apartment sales in Sector 51, Gurugram.
        </p>
        <div style="margin-top:2rem" class="reveal reveal-delay-3">
          <a href="#" class="btn-primary" onclick="document.getElementById('partner-form').scrollIntoView({behavior:'smooth'});return false;">Register Now</a>
        </div>
      </div>
    </div>

    <!-- WHY PARTNER WITH US -->
    <div style="text-align:center;padding:5rem 5vw 1rem">
      <span class="section-eyebrow reveal" style="display:block;margin-bottom:1rem">Why Partner With Us</span>
      <h2 style="font-size:clamp(1.8rem,3.5vw,3rem);font-weight:300" class="reveal reveal-delay-1">
        Reasons Partners <em style="color:var(--gold-light)">Trust Orchid IVY</em>
      </h2>
    </div>
    <div class="highlights-grid">
      <div class="highlight-card reveal">
        <div class="highlight-icon">📜</div>
        <div class="highlight-title">RERA Certified Project</div>
        <div class="highlight-desc">Full legal compliance — your clients buy with complete confidence.</div>
      </div>
      <div class="highlight-card reveal reveal-delay-1">
        <div class="highlight-icon">📍</div>
        <div class="highlight-title">Premium Location</div>
        <div class="highlight-desc">Sector 51, Gurugram — one of Haryana's most sought-after addresses.</div>
      </div>
      <div class="highlight-card reveal reveal-delay-2">
        <div class="highlight-icon">☎️</div>
        <div class="highlight-title">24/7 Partner Helpline</div>
        <div class="highlight-desc">We're always a call away to support your client queries.</div>
      </div>
    </div>

    <!-- BENEFITS THAT SET US APART -->
    <div style="background:#060606;padding:5rem 8vw;margin-top:3rem">
      <div style="max-width:900px;margin:0 auto;text-align:center">
        <span class="section-eyebrow reveal" style="display:block;margin-bottom:1rem">Benefits That Set Us Apart</span>
        <h2 style="font-size:clamp(1.8rem,3.5vw,3rem);font-weight:300;margin-bottom:3rem" class="reveal reveal-delay-1">
          Everything You Need <em style="color:var(--gold-light)">to Succeed</em>
        </h2>
      </div>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:1px;background:rgba(201,168,76,0.1);max-width:1100px;margin:0 auto">
        <div style="background:#0a0a0a;padding:2.5rem 2rem" class="reveal">
          <div style="font-size:1.5rem;margin-bottom:1rem">📢</div>
          <h4 style="font-size:0.9rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:0.8rem;font-family:'Helvetica Neue',sans-serif;font-weight:500">Marketing Support</h4>
          <p style="font-size:0.85rem;color:rgba(255,255,255,0.55);line-height:1.8;font-family:'Helvetica Neue',sans-serif">Brochures, digital assets and site visit support to help you close faster.</p>
        </div>
        <div style="background:#0a0a0a;padding:2.5rem 2rem" class="reveal reveal-delay-1">
          <div style="font-size:1.5rem;margin-bottom:1rem">🔑</div>
          <h4 style="font-size:0.9rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:0.8rem;font-family:'Helvetica Neue',sans-serif;font-weight:500">Exclusive Inventory Access</h4>
          <p style="font-size:0.85rem;color:rgba(255,255,255,0.55);line-height:1.8;font-family:'Helvetica Neue',sans-serif">Priority access to premium units before they go to the general market.</p>
        </div>
        <div style="background:#0a0a0a;padding:2.5rem 2rem" class="reveal reveal-delay-2">
          <div style="font-size:1.5rem;margin-bottom:1rem">🤝</div>
          <h4 style="font-size:0.9rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:0.8rem;font-family:'Helvetica Neue',sans-serif;font-weight:500">Dedicated Support</h4>
          <p style="font-size:0.85rem;color:rgba(255,255,255,0.55);line-height:1.8;font-family:'Helvetica Neue',sans-serif">A dedicated partner success team to help you at every stage of the sale.</p>
        </div>
        <div style="background:#0a0a0a;padding:2.5rem 2rem" class="reveal reveal-delay-3">
          <div style="font-size:1.5rem;margin-bottom:1rem">🏆</div>
          <h4 style="font-size:0.9rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--gold);margin-bottom:0.8rem;font-family:'Helvetica Neue',sans-serif;font-weight:500">Recognition &amp; Rewards</h4>
          <p style="font-size:0.85rem;color:rgba(255,255,255,0.55);line-height:1.8;font-family:'Helvetica Neue',sans-serif">Top performing partners are featured and celebrated every year.</p>
        </div>
      </div>
    </div>

    <!-- REGISTRATION FORM -->
    <div id="partner-form" class="contact-wrap" style="margin-top:4rem">
      <div class="contact-info reveal">
        <h3>Become a Channel Partner</h3>
        <p style="color:rgba(255,255,255,0.6);font-size:0.9rem;line-height:1.8;font-family:'Helvetica Neue',sans-serif;margin:-1rem 0 2rem">Fill in your details below and our partner team will reach out within 24 hours to onboard you.</p>
        <div class="contact-detail">
          <div class="contact-icon">📞</div>
          <div class="contact-detail-text">
            <p>Phone</p>
            <span>9310088044<br>0124-4590000</span>
          </div>
        </div>
        <div class="contact-detail">
          <div class="contact-icon">✉️</div>
          <div class="contact-detail-text">
            <p>Email</p>
            <span>marketing@oidpl.com</span>
          </div>
        </div>
        <div class="contact-detail">
          <div class="contact-icon">📍</div>
          <div class="contact-detail-text">
            <p>Address</p>
            <span>Sector 51 Rd, Orchid IVY,<br>Sector 51, Gurugram, Haryana 122018</span>
          </div>
        </div>
      </div>
      <div class="contact-form reveal reveal-delay-2">
        <h3>🤝 Register as Channel Partner</h3>
        <form onsubmit="handleForm(event)">
          <div class="form-row">
            <div class="form-group">
              <label>Full Name *</label>
              <input type="text" required placeholder="Your name" />
            </div>
            <div class="form-group">
              <label>Mobile Number *</label>
              <input type="tel" required placeholder="+91 XXXXXXXXXX" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Email Address</label>
              <input type="email" placeholder="your@email.com" />
            </div>
            <div class="form-group">
              <label>Company / Firm Name</label>
              <input type="text" placeholder="Your agency name" />
            </div>
          </div>
          <div class="form-group">
            <label>City</label>
            <input type="text" placeholder="Your city" />
          </div>
          <div class="form-group">
            <label>Message</label>
            <textarea placeholder="Tell us about your experience or requirements..."></textarea>
          </div>
          <button type="submit" class="btn-primary" style="width:100%;font-size:0.75rem;padding:16px">Register Now</button>
          <div class="form-success-msg" style="display:none;margin-top:1rem;color:var(--gold);font-family:'Helvetica Neue',sans-serif;font-size:0.85rem;text-align:center">✓ Thank you! Our team will reach out within 24 hours.</div>
        </form>
      </div>
    </div>

    <footer>
      <p style="max-width:520px;margin:0 auto 1.5rem;font-size:0.85rem;color:rgba(255,255,255,0.45);font-family:'Helvetica Neue',sans-serif;font-weight:300;line-height:1.8;letter-spacing:0.02em">Because home should never feel like a compromise. When space, privacy, convenience and connection come together, life naturally finds its center. And so do you.</p>
      <img src="https://orchidivyfloors.com/images/logo1.png" alt="Orchid IVY" onerror="this.style.display='none'" />
      <p>© 2026 Orchid IVY — All Rights Reserved</p>
      <p class="footer-rera">HRERA Reg. No. 72 of 2022 | 121 of 2022</p>
    </footer>
  </div>
</div>

<!-- ═══════════════════════════════════════════ -->
<!-- PAGE: CONTACT -->
<!-- ═══════════════════════════════════════════ -->
<div class="page" id="page-contact">
  <div class="inner-page">
    <!-- CONTACT HERO BANNER -->
    <div style="position:relative;height:55vh;min-height:360px;overflow:hidden;display:flex;align-items:center;justify-content:center;text-align:center;">
      <img src="images/highlight-banner.jpeg"
           style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center"
           alt="" />
      <div style="position:absolute;inset:0;background:linear-gradient(to bottom,rgba(0,0,0,0.3) 0%,rgba(0,0,0,0.55) 100%)"></div>
      <div style="position:relative;z-index:2;padding:0 5vw">
        <span class="section-eyebrow reveal" style="display:block;margin-bottom:1rem">Get in Touch</span>
        <h1 style="font-size:clamp(2rem,5vw,4rem);font-weight:300;line-height:1.15" class="reveal reveal-delay-1">
          Contact <em style="color:var(--gold-light)">Us</em>
        </h1>
      </div>
    </div>

    <div class="contact-wrap" style="margin-top:4rem">
      <div class="contact-info reveal">
        <h3>Let's Start a Conversation</h3>
        <div class="contact-detail">
          <div class="contact-icon">📞</div>
          <div class="contact-detail-text">
            <p>Phone</p>
            <span>9310088044<br>0124-4590000</span>
          </div>
        </div>
        <div class="contact-detail">
          <div class="contact-icon">✉️</div>
          <div class="contact-detail-text">
            <p>Email</p>
            <span>marketing@oidpl.com</span>
          </div>
        </div>
        <div class="contact-detail">
          <div class="contact-icon">📍</div>
          <div class="contact-detail-text">
            <p>Address</p>
            <span>Sector 51 Rd, Orchid IVY,<br>Sector 51, Gurugram, Haryana 122018</span>
          </div>
        </div>
        <div style="margin-top:2rem">
          <a href="https://orchidivyfloors.com/images/application-form.pdf" target="_blank" class="btn-primary" style="display:inline-block">Download Application Form</a>
        </div>
        <div class="social-links" style="margin-top:2rem;justify-content:flex-start">
          <a href="https://www.facebook.com/Orchidgurgaon" target="_blank" title="Facebook">f</a>
          <a href="https://www.instagram.com/oidpl_/" target="_blank" title="Instagram">in</a>
        </div>
      </div>
      <div class="contact-form reveal reveal-delay-2">
        <h3>Send Us a Message</h3>
        <form onsubmit="handleForm(event)">
          <div class="form-row">
            <div class="form-group">
              <label>Full Name *</label>
              <input type="text" required placeholder="Your name" />
            </div>
            <div class="form-group">
              <label>Mobile Number *</label>
              <input type="tel" required placeholder="+91 XXXXXXXXXX" />
            </div>
          </div>
          <div class="form-group">
            <label>Email Address</label>
            <input type="email" placeholder="your@email.com" />
          </div>
          <div class="form-group">
            <label>Interested In</label>
            <select style="background:#111;border:1px solid rgba(255,255,255,0.1);color:#fff;padding:12px 16px;width:100%;font-family:'Helvetica Neue',sans-serif;font-size:0.9rem;outline:none;appearance:none">
              <option>3 BHK + Study</option>
              <option>4 BHK + Study</option>
              <option>General Enquiry</option>
            </select>
          </div>
          <div class="form-group">
            <label>Message</label>
            <textarea placeholder="Tell us about your requirements..."></textarea>
          </div>
          <button type="submit" class="btn-primary" style="width:100%;font-size:0.75rem;padding:16px">Send Message</button>
          <div class="form-success-msg" style="display:none;margin-top:1rem;color:var(--gold);font-family:'Helvetica Neue',sans-serif;font-size:0.85rem;text-align:center">✓ Thank you! We'll be in touch soon.</div>
        </form>
      </div>
    </div>
    <footer>
      <p style="max-width:520px;margin:0 auto 1.5rem;font-size:0.85rem;color:rgba(255,255,255,0.45);font-family:'Helvetica Neue',sans-serif;font-weight:300;line-height:1.8;letter-spacing:0.02em">Because home should never feel like a compromise. When space, privacy, convenience and connection come together, life naturally finds its center. And so do you.</p>
      <img src="https://orchidivyfloors.com/images/logo1.png" alt="Orchid IVY" onerror="this.style.display='none'" />
      <div class="social-links">
        <a href="https://www.facebook.com/Orchidgurgaon" target="_blank">f</a>
        <a href="https://www.instagram.com/oidpl_/" target="_blank">in</a>
      </div>
      <p>© 2026 Orchid IVY — Orchid Infrastructure Developers Pvt. Ltd.</p>
      <p class="footer-rera">HRERA Reg. No. 72 of 2022 — Dated 01-08-2022 and 121 of 2022 — Dated 13-12-2022<br>(www.haryanarera.gov.in)</p>
    </footer>
  </div>
</div>

<script>
  /* ── GLOBALS ── */
  let currentPage = 'home';
  let isTransitioning = false;
  const curtain = document.getElementById('curtain');
  const navbar  = document.getElementById('navbar');

  /* ── LOADER ── */
  window.addEventListener('load', () => {
    setTimeout(() => {
      document.getElementById('loader').classList.add('hide');
    }, 1200);
  });

  /* ── NAV SCROLL ── */
  // For home page: listen to #page-home scroll
  document.getElementById('page-home').addEventListener('scroll', function() {
    if (currentPage === 'home') {
      navbar.classList.toggle('scrolled', this.scrollTop > 40);
    }
  }, { passive: true });

  // For inner pages: always show solid nav
  function updateNavBg() {
    if (currentPage !== 'home') {
      navbar.classList.add('scrolled');
    } else {
      const homeScroll = document.getElementById('page-home').scrollTop;
      navbar.classList.toggle('scrolled', homeScroll > 40);
    }
  }

  /* ── PAGE NAVIGATION ── */
  function navigateTo(page, triggerEl) {
    if (page === currentPage || isTransitioning) return;
    isTransitioning = true;

    // Update nav active state
    document.querySelectorAll('.nav-links a').forEach(a => {
      a.classList.toggle('active', a.dataset.page === page);
    });

    // Phase 1: curtain slides UP (covers screen)
    curtain.className = 'in';
    curtain.style.transition = 'transform 0.45s cubic-bezier(0.77,0,0.175,1)';

    setTimeout(() => {
      const outPage = document.getElementById('page-' + currentPage);
      const inPage  = document.getElementById('page-' + page);

      // 1. Reset scroll BEFORE activating (page is still hidden)
      inPage.scrollTop = 0;

      // 2. Instantly show all reveal elements — no transition, no flash
      inPage.querySelectorAll('.reveal').forEach(el => {
        el.style.cssText += ';transition:none!important;opacity:1!important;transform:translateY(0)!important';
        el.classList.add('visible');
      });

      // 3. Swap pages
      outPage.classList.remove('active');
      outPage.classList.add('exit');
      inPage.classList.remove('exit');
      inPage.classList.add('active');

      // Pause/resume hero video so its audio doesn't keep playing off-screen
      const heroVideo = document.getElementById('heroVideo');
      if (heroVideo) {
        if (outPage.id === 'page-home') heroVideo.pause();
        if (inPage.id === 'page-home') heroVideo.play().catch(() => {});
      }

      setTimeout(() => { outPage.classList.remove('exit'); }, 100);

      currentPage = page;
      updateNavBg();

      // 4. Curtain slides DOWN — content is already fully visible underneath
      setTimeout(() => {
        curtain.className = 'out';
        curtain.style.transition = 'transform 0.5s cubic-bezier(0.77,0,0.175,1)';
        setTimeout(() => {
          curtain.className = '';
          isTransitioning = false;
          setupScrollReveal(inPage);
        }, 520);
      }, 80);

    }, 460);
  }

  /* ── SCROLL REVEAL: re-enable transitions for below-fold after page loads ── */
  function setupScrollReveal(container) {
    container.querySelectorAll('.reveal').forEach(el => {
      const rect = el.getBoundingClientRect();
      if (rect.top >= window.innerHeight) {
        // Below fold: reset + animate on scroll
        el.style.transition = '';
        el.style.opacity = '';
        el.style.transform = '';
        el.classList.remove('visible');
        const obs = new IntersectionObserver((entries) => {
          entries.forEach(e => {
            if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); }
          });
        }, { threshold: 0.08 });
        obs.observe(el);
      } else {
        // In viewport: keep inline styles (already visible, no flash)
        el.style.transition = '';
      }
    });
  }

  // Home page on load — instant visible, no transition
  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('#page-home .reveal').forEach(el => {
      el.style.transition = 'none';
      el.style.opacity = '1';
      el.style.transform = 'none';
      el.classList.add('visible');
    });
    updateNavBg();
  });

  // Inner pages scroll → keep nav solid
  document.querySelectorAll('.page').forEach(pg => {
    pg.addEventListener('scroll', () => {
      if (pg.id !== 'page-home') navbar.classList.add('scrolled');
      setupScrollReveal(pg);
    }, { passive: true });
  });

  /* ── PLAN LIGHTBOX ── */
  function openPlanLightbox(src) {
    document.getElementById('planLightboxImg').src = src;
    document.getElementById('planLightbox').classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closePlanLightbox() {
    document.getElementById('planLightbox').classList.remove('open');
    document.body.style.overflow = '';
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closePlanLightbox();
  });

  /* ── GALLERY SLIDER ── */
  let gallerySlideIndex = 0;
  let galleryAutoplayTimer;
  function goToGallerySlide(i) {
    const track = document.getElementById('galleryTrack');
    const n = track.children.length;
    gallerySlideIndex = (i + n) % n;
    track.style.transform = 'translateX(-' + (gallerySlideIndex * 100) + '%)';
    document.querySelectorAll('#galleryThumbs .gallery-thumb').forEach((t, idx) => {
      t.classList.toggle('active', idx === gallerySlideIndex);
    });
    startGalleryAutoplay();
  }
  function nextGallerySlide() { goToGallerySlide(gallerySlideIndex + 1); }
  function prevGallerySlide() { goToGallerySlide(gallerySlideIndex - 1); }
  function startGalleryAutoplay() {
    clearInterval(galleryAutoplayTimer);
    galleryAutoplayTimer = setInterval(nextGallerySlide, 4000);
  }
  const gallerySlider = document.querySelector('.gallery-slider');
  if (gallerySlider) {
    gallerySlider.addEventListener('mouseenter', () => clearInterval(galleryAutoplayTimer));
    gallerySlider.addEventListener('mouseleave', startGalleryAutoplay);
  }
  startGalleryAutoplay();

  /* ── HERO VIDEO SOUND ── */
  function setMuteBtnState(muted) {
    const btn = document.getElementById('heroMuteToggle');
    btn.textContent = muted ? '🔇' : '🔊';
    btn.title = muted ? 'Unmute video' : 'Mute video';
  }
  function toggleHeroSound() {
    const video = document.getElementById('heroVideo');
    video.muted = !video.muted;
    setMuteBtnState(video.muted);
  }
  // Try autoplaying with sound; if the browser blocks it, fall back to muted autoplay.
  (function initHeroSound() {
    const video = document.getElementById('heroVideo');
    video.play().then(() => {
      setMuteBtnState(video.muted);
    }).catch(() => {
      video.muted = true;
      setMuteBtnState(true);
      video.play();
    });
  })();

  // Browsers block audible autoplay before any user interaction; as soon as
  // the visitor interacts with the page at all, turn the sound on for them
  // instead of requiring them to find and click the mute button.
  function unmuteHeroOnFirstInteraction() {
    const video = document.getElementById('heroVideo');
    if (video && video.muted) {
      video.muted = false;
      if (currentPage === 'home') video.play().catch(() => {});
      setMuteBtnState(video.muted);
    }
  }
  ['click', 'touchstart', 'keydown'].forEach(evt => {
    document.addEventListener(evt, unmuteHeroOnFirstInteraction, { once: true });
  });

  /* ── MOBILE MENU ── */
  function toggleMenu() {
    const h = document.getElementById('hamburger');
    const m = document.getElementById('mobileMenu');
    h.classList.toggle('open');
    m.classList.toggle('open');
  }

  /* ── FORM ── */
  function handleForm(e) {
    e.preventDefault();
    const msg = e.target.querySelector('.form-success-msg');
    msg.style.display = 'block';
    e.target.reset();
    setTimeout(() => {
      msg.style.display = 'none';
    }, 4000);
  }
</script>
</body>
</html>
