<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Orchid IVY — Luxury Living, Sector 51 Gurugram</title>
  <style>
    /* ─── RESET & BASE ─────────────────────────────────── */
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
    :root {
      --gold: #c9a84c;
      --gold-light: #e8c96b;
      --dark: #0a0a0a;
      --dark2: #111111;
      --white: #ffffff;
      --off-white: #f5f0e8;
      --gray: #888;
      --transition: 0.85s cubic-bezier(0.77, 0, 0.175, 1);
    }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'Georgia', serif;
      background: var(--dark);
      color: var(--white);
      overflow-x: hidden;
      cursor: default;
    }

    /* ─── LOADER ───────────────────────────────────────── */
    #loader {
      position: fixed; inset: 0; background: var(--dark);
      display: flex; align-items: center; justify-content: center;
      z-index: 9999; transition: opacity 0.6s ease, visibility 0.6s ease;
    }
    #loader.hide { opacity: 0; visibility: hidden; }
    .loader-logo {
      font-size: 2rem; letter-spacing: 0.4em; color: var(--gold);
      text-transform: uppercase; font-weight: 300;
      animation: pulse 1.5s ease-in-out infinite;
    }
    @keyframes pulse { 0%,100%{opacity:0.3} 50%{opacity:1} }

    /* ─── NAV ──────────────────────────────────────────── */
    nav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
      padding: 0 5vw;
      display: flex; align-items: center; justify-content: space-between;
      height: 80px;
      transition: background 0.4s ease, backdrop-filter 0.4s ease, box-shadow 0.4s;
    }
    nav.scrolled {
      background: rgba(10,10,10,0.92);
      backdrop-filter: blur(12px);
      box-shadow: 0 1px 0 rgba(201,168,76,0.2);
    }
    .nav-logo img {
      height: 52px; object-fit: contain;
      filter: brightness(1.1);
    }
    .nav-logo {
      text-decoration: none;
      display: flex; align-items: center; gap: 12px;
    }
    .nav-logo span {
      font-size: 1.1rem; letter-spacing: 0.25em; color: var(--gold);
      text-transform: uppercase; font-weight: 300;
    }
    .nav-links {
      display: flex; gap: 2.5rem; list-style: none;
    }
    .nav-links a {
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      font-size: 0.78rem;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      font-family: 'Helvetica Neue', sans-serif;
      font-weight: 400;
      position: relative;
      padding-bottom: 4px;
      transition: color 0.3s;
    }
    .nav-links a::after {
      content: '';
      position: absolute; bottom: 0; left: 0; width: 0; height: 1px;
      background: var(--gold);
      transition: width 0.3s ease;
    }
    .nav-links a:hover, .nav-links a.active {
      color: var(--gold);
    }
    .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }

    /* Hamburger */
    .hamburger {
      display: none; flex-direction: column; gap: 5px;
      cursor: pointer; padding: 8px;
    }
    .hamburger span {
      display: block; width: 26px; height: 1.5px;
      background: var(--white); transition: all 0.3s;
    }
    .hamburger.open span:nth-child(1) { transform: translateY(6.5px) rotate(45deg); }
    .hamburger.open span:nth-child(2) { opacity: 0; }
    .hamburger.open span:nth-child(3) { transform: translateY(-6.5px) rotate(-45deg); }

    .mobile-menu {
      position: fixed; inset: 0; background: var(--dark2);
      z-index: 999; display: flex; align-items: center; justify-content: center;
      flex-direction: column; gap: 2rem;
      opacity: 0; visibility: hidden;
      transition: opacity 0.4s, visibility 0.4s;
    }
    .mobile-menu.open { opacity: 1; visibility: visible; }
    .mobile-menu a {
      color: var(--white); text-decoration: none;
      font-size: 1.6rem; letter-spacing: 0.2em; text-transform: uppercase;
      font-weight: 300; transition: color 0.3s;
    }
    .mobile-menu a:hover { color: var(--gold); }

    /* ─── PAGE SYSTEM ──────────────────────────────────── */
    .page {
      position: fixed; inset: 0;
      overflow-y: auto; overflow-x: hidden;
      opacity: 0; visibility: hidden;
      z-index: 1;
      -webkit-overflow-scrolling: touch;
    }
    .page.active {
      opacity: 1; visibility: visible;
    }
    .page.exit {
      opacity: 0; visibility: hidden; pointer-events: none;
    }

    /* ─── CURTAIN TRANSITION ───────────────────────────── */
    #curtain {
      position: fixed; inset: 0;
      background: var(--gold);
      transform: scaleY(0); transform-origin: bottom;
      z-index: 800;
      transition: transform 0.5s cubic-bezier(0.77,0,0.175,1);
    }
    #curtain.in { transform: scaleY(1); transform-origin: bottom; }
    #curtain.out { transform: scaleY(0); transform-origin: top; }

    /* ─── HERO / HOME PAGE ─────────────────────────────── */
    #page-home {
      height: 100vh; min-height: 100vh;
      position: relative; overflow: hidden;
    }
    #page-home.active { position: relative; }

    .hero-video-wrap {
      position: absolute; inset: 0; overflow: hidden;
    }
    .hero-video-wrap video {
      position: absolute;
      top: 50%; left: 50%;
      width: 100vw; height: 56.25vw;
      min-height: 100vh; min-width: 177.77vh;
      transform: translate(-50%, -50%);
      object-fit: cover;
      pointer-events: none;
    }

    .hero-overlay {
      position: absolute; inset: 0;
      background: linear-gradient(
        to bottom,
        rgba(0,0,0,0.45) 0%,
        rgba(0,0,0,0.25) 40%,
        rgba(0,0,0,0.75) 100%
      );
    }

    .hero-content {
      position: relative; z-index: 10;
      height: 100vh;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      text-align: center;
      padding: 0 2rem;
    }

    .hero-tagline {
      font-family: 'Helvetica Neue', sans-serif;
      font-size: 0.7rem; letter-spacing: 0.5em;
      color: var(--gold); text-transform: uppercase;
      margin-bottom: 1.5rem;
      opacity: 0; animation: fadeUp 1s 0.8s forwards;
    }
    .hero-title {
      font-size: clamp(2.8rem, 7vw, 7rem);
      font-weight: 300; line-height: 1.05;
      letter-spacing: 0.02em;
      margin-bottom: 1rem;
      opacity: 0; animation: fadeUp 1s 1s forwards;
    }
    .hero-title em {
      font-style: italic; color: var(--gold-light);
    }
    .hero-subtitle {
      font-size: clamp(1rem, 2vw, 1.4rem);
      color: rgba(255,255,255,0.7);
      font-weight: 300; letter-spacing: 0.1em;
      margin-bottom: 3rem;
      opacity: 0; animation: fadeUp 1s 1.2s forwards;
    }
    .hero-cta {
      display: flex; gap: 1.5rem; justify-content: center; flex-wrap: wrap;
      opacity: 0; animation: fadeUp 1s 1.4s forwards;
    }
    .btn-primary {
      padding: 14px 38px;
      background: var(--gold);
      color: var(--dark);
      font-family: 'Helvetica Neue', sans-serif;
      font-size: 0.72rem; letter-spacing: 0.25em; text-transform: uppercase;
      font-weight: 600; text-decoration: none; border: none; cursor: pointer;
      transition: background 0.3s, transform 0.2s;
      display: inline-block;
    }
    .btn-primary:hover { background: var(--gold-light); transform: translateY(-2px); }
    .btn-outline {
      padding: 13px 38px;
      border: 1px solid rgba(255,255,255,0.5);
      color: var(--white);
      font-family: 'Helvetica Neue', sans-serif;
      font-size: 0.72rem; letter-spacing: 0.25em; text-transform: uppercase;
      font-weight: 400; text-decoration: none; cursor: pointer;
      transition: border-color 0.3s, color 0.3s, transform 0.2s;
      display: inline-block; background: transparent;
    }
    .btn-outline:hover { border-color: var(--gold); color: var(--gold); transform: translateY(-2px); }

    .hero-scroll {
      position: absolute; bottom: 2.5rem; left: 50%; transform: translateX(-50%);
      display: flex; flex-direction: column; align-items: center; gap: 8px;
      opacity: 0; animation: fadeIn 1s 2s forwards;
      cursor: pointer;
    }
    .hero-scroll span {
      font-size: 0.6rem; letter-spacing: 0.35em; color: rgba(255,255,255,0.5);
      text-transform: uppercase;
    }
    .scroll-line {
      width: 1px; height: 50px;
      background: linear-gradient(to bottom, var(--gold), transparent);
      animation: scrollDrop 2s ease-in-out infinite;
    }
    @keyframes scrollDrop {
      0%,100%{transform:scaleY(0.5);opacity:0.5}
      50%{transform:scaleY(1);opacity:1}
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
      from { opacity: 0; } to { opacity: 1; }
    }

    /* ─── STATS BAR ────────────────────────────────────── */
    .stats-bar {
      position: absolute; bottom: 0; left: 0; right: 0;
      background: rgba(0,0,0,0.6);
      backdrop-filter: blur(10px);
      border-top: 1px solid rgba(201,168,76,0.2);
      display: flex; justify-content: center; gap: 0;
      z-index: 10;
    }
    .stat-item {
      flex: 1; max-width: 200px;
      padding: 1.2rem 1rem;
      text-align: center;
      border-right: 1px solid rgba(255,255,255,0.08);
    }
    .stat-item:last-child { border-right: none; }
    .stat-num {
      font-size: 1.5rem; color: var(--gold); font-weight: 300;
      display: block; margin-bottom: 2px;
    }
    .stat-label {
      font-size: 0.6rem; letter-spacing: 0.2em;
      color: rgba(255,255,255,0.5); text-transform: uppercase;
      font-family: 'Helvetica Neue', sans-serif;
    }

    /* ─── INTERIOR PAGES ───────────────────────────────── */
    .inner-page {
      min-height: 100%;
      padding-top: 80px;
      background: var(--dark2);
    }

    /* Home page fills its fixed container */
    #page-home {
      overflow: hidden;
    }

    /* Section header */
    .section-header {
      text-align: center;
      padding: 5rem 5vw 3rem;
    }
    .section-eyebrow {
      font-size: 0.65rem; letter-spacing: 0.5em;
      color: var(--gold); text-transform: uppercase;
      font-family: 'Helvetica Neue', sans-serif;
      margin-bottom: 1rem; display: block;
    }
    .section-title {
      font-size: clamp(2rem, 4vw, 3.5rem);
      font-weight: 300; line-height: 1.15;
    }
    .section-line {
      width: 50px; height: 1px;
      background: var(--gold); margin: 1.5rem auto 0;
    }

    /* ─── ABOUT PAGE ───────────────────────────────────── */
    .about-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0; min-height: 60vh;
    }
    .about-img-col {
      position: relative; overflow: hidden;
    }
    .about-img-col img {
      width: 100%; height: 100%; object-fit: cover;
      transition: transform 0.8s ease;
    }
    .about-img-col:hover img { transform: scale(1.04); }
    .about-text-col {
      padding: 5vw 6vw;
      display: flex; flex-direction: column; justify-content: center;
      background: #0d0d0d;
    }
    .about-text-col p {
      color: rgba(255,255,255,0.7);
      line-height: 1.9; font-weight: 300;
      font-size: 1rem; margin-bottom: 1.5rem;
    }
    .about-pillars {
      margin-top: 2rem;
      display: flex; flex-direction: column; gap: 0.7rem;
    }
    .pillar {
      display: flex; align-items: center; gap: 1rem;
      padding: 0.8rem 0;
      border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .pillar-dot {
      width: 6px; height: 6px; background: var(--gold);
      border-radius: 50%; flex-shrink: 0;
    }
    .pillar span {
      font-size: 0.85rem; color: rgba(255,255,255,0.65);
      font-family: 'Helvetica Neue', sans-serif; letter-spacing: 0.05em;
    }

    /* ─── HIGHLIGHTS PAGE ──────────────────────────────── */
    .highlights-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 1px; background: rgba(201,168,76,0.1);
      margin: 0 5vw 4rem;
    }
    .highlight-card {
      background: #0d0d0d;
      padding: 3rem 2.5rem;
      text-align: center;
      transition: background 0.3s;
    }
    .highlight-card:hover { background: #131008; }
    .highlight-icon {
      width: 56px; height: 56px;
      border: 1px solid rgba(201,168,76,0.4);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 1.5rem;
      font-size: 1.4rem;
      color: var(--gold);
    }
    .highlight-title {
      font-size: 1rem; font-weight: 400; margin-bottom: 0.6rem;
      letter-spacing: 0.05em;
    }
    .highlight-desc {
      font-size: 0.82rem; color: rgba(255,255,255,0.5);
      font-family: 'Helvetica Neue', sans-serif; line-height: 1.6;
    }

    /* ─── FLOOR PLANS ──────────────────────────────────── */
    .plans-grid {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 2px; margin: 0 5vw 4rem; background: rgba(201,168,76,0.1);
    }
    .plan-card {
      background: #0d0d0d;
      overflow: hidden;
    }
    .plan-img {
      position: relative; overflow: hidden; height: 320px;
    }
    .plan-img img {
      width: 100%; height: 100%; object-fit: cover;
      transition: transform 0.6s ease;
    }
    .plan-card:hover .plan-img img { transform: scale(1.05); }
    .plan-badge {
      position: absolute; top: 1.5rem; left: 1.5rem;
      background: var(--gold); color: var(--dark);
      font-family: 'Helvetica Neue', sans-serif;
      font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase;
      padding: 5px 14px; font-weight: 600;
    }
    .plan-info {
      padding: 2.5rem;
    }
    .plan-info h3 {
      font-size: 1.6rem; font-weight: 300; margin-bottom: 0.5rem;
    }
    .plan-info p {
      color: rgba(255,255,255,0.5); font-size: 0.85rem;
      font-family: 'Helvetica Neue', sans-serif; margin-bottom: 1.5rem;
    }
    .plan-features {
      display: flex; flex-wrap: wrap; gap: 0.5rem; margin-bottom: 2rem;
    }
    .plan-feat-tag {
      border: 1px solid rgba(201,168,76,0.3);
      color: var(--gold-light);
      font-family: 'Helvetica Neue', sans-serif;
      font-size: 0.65rem; letter-spacing: 0.15em; text-transform: uppercase;
      padding: 5px 12px;
    }

    /* ─── GALLERY PAGE ─────────────────────────────────── */
    .gallery-masonry {
      columns: 3; gap: 3px;
      margin: 0 5vw 4rem;
    }
    .gallery-item {
      break-inside: avoid; margin-bottom: 3px;
      overflow: hidden; position: relative;
    }
    .gallery-item img {
      width: 100%; display: block;
      transition: transform 0.5s ease, filter 0.5s;
    }
    .gallery-item:hover img { transform: scale(1.04); filter: brightness(1.1); }
    .gallery-item-overlay {
      position: absolute; inset: 0;
      background: rgba(0,0,0,0); transition: background 0.3s;
      display: flex; align-items: center; justify-content: center;
    }
    .gallery-item:hover .gallery-item-overlay { background: rgba(201,168,76,0.08); }

    /* ─── LOCATION PAGE ────────────────────────────────── */
    .location-wrap {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 0; margin: 0 5vw 4rem;
    }
    .map-container {
      position: relative;
      min-height: 450px; overflow: hidden;
    }
    .map-container iframe {
      width: 100%; height: 100%; min-height: 450px;
      border: none; filter: grayscale(0.7) invert(0.9) contrast(1.1);
    }
    .map-marker-overlay {
      position: absolute; top: 50%; left: 50%;
      transform: translate(-50%, -100%);
      display: flex; flex-direction: column; align-items: center;
      pointer-events: none; z-index: 5;
    }
    .map-pin-ring {
      position: absolute; bottom: 6px; left: 50%;
      width: 46px; height: 46px;
      transform: translateX(-50%);
      border-radius: 50%;
      background: rgba(201,168,76,0.4);
      animation: pinPulse 2s ease-out infinite;
    }
    @keyframes pinPulse {
      0% { transform: translateX(-50%) scale(0.4); opacity: 0.8; }
      100% { transform: translateX(-50%) scale(1.6); opacity: 0; }
    }
    .map-pin {
      position: relative;
      width: 30px; height: 30px;
      background: var(--gold);
      border-radius: 50% 50% 50% 0;
      transform: rotate(-45deg);
      box-shadow: 0 3px 12px rgba(0,0,0,0.6);
    }
    .map-pin::after {
      content: '';
      position: absolute; top: 50%; left: 50%;
      width: 10px; height: 10px;
      background: var(--dark);
      border-radius: 50%;
      transform: translate(-50%,-50%);
    }
    .map-marker-label {
      margin-top: 10px;
      background: var(--gold);
      color: var(--dark);
      font-family: 'Helvetica Neue', sans-serif;
      font-size: 0.68rem; font-weight: 700; letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 5px 14px;
      white-space: nowrap;
      box-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }
    .location-details {
      background: #0d0d0d; padding: 4rem 3rem;
      display: flex; flex-direction: column; justify-content: center;
    }
    .location-details h3 {
      font-size: 1.8rem; font-weight: 300; margin-bottom: 0.5rem;
    }
    .location-details .gold-text { color: var(--gold); }
    .location-details p {
      color: rgba(255,255,255,0.6); font-size: 0.9rem;
      line-height: 1.8; margin: 1rem 0 2rem;
      font-family: 'Helvetica Neue', sans-serif;
    }
    .location-highlights {
      display: flex; flex-direction: column; gap: 1rem;
    }
    .loc-item {
      display: flex; align-items: center; gap: 1.2rem;
      padding: 0.8rem 0;
      border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .loc-dist {
      font-size: 1.1rem; color: var(--gold);
      min-width: 55px; font-weight: 300;
    }
    .loc-name {
      font-size: 0.85rem; color: rgba(255,255,255,0.7);
      font-family: 'Helvetica Neue', sans-serif;
    }

    /* ─── CONTACT PAGE ─────────────────────────────────── */
    .contact-wrap {
      display: grid; grid-template-columns: 1fr 1fr;
      gap: 0; margin: 0 5vw 4rem;
    }
    .contact-info {
      background: linear-gradient(135deg, #131008, #0a0a0a);
      padding: 4rem 3rem;
      border: 1px solid rgba(201,168,76,0.1);
    }
    .contact-info h3 { font-size: 1.6rem; font-weight: 300; margin-bottom: 2rem; }
    .contact-detail {
      display: flex; align-items: flex-start; gap: 1.2rem;
      margin-bottom: 2rem;
    }
    .contact-icon {
      width: 40px; height: 40px;
      border: 1px solid rgba(201,168,76,0.3);
      display: flex; align-items: center; justify-content: center;
      color: var(--gold); flex-shrink: 0; font-size: 1rem;
    }
    .contact-detail-text p {
      font-size: 0.75rem; letter-spacing: 0.15em; text-transform: uppercase;
      color: var(--gold); margin-bottom: 0.3rem;
      font-family: 'Helvetica Neue', sans-serif;
    }
    .contact-detail-text span {
      color: rgba(255,255,255,0.7); font-size: 0.9rem;
      font-family: 'Helvetica Neue', sans-serif; line-height: 1.6;
    }
    .contact-form {
      background: #0d0d0d; padding: 4rem 3rem;
    }
    .contact-form h3 { font-size: 1.6rem; font-weight: 300; margin-bottom: 2rem; }
    .form-group { margin-bottom: 1.5rem; }
    .form-group label {
      display: block; margin-bottom: 0.5rem;
      font-size: 0.65rem; letter-spacing: 0.2em; text-transform: uppercase;
      color: rgba(255,255,255,0.5); font-family: 'Helvetica Neue', sans-serif;
    }
    .form-group input, .form-group textarea, .form-group select {
      width: 100%; background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.1);
      color: var(--white); padding: 12px 16px;
      font-family: 'Helvetica Neue', sans-serif; font-size: 0.9rem;
      outline: none;
      transition: border-color 0.3s;
    }
    .form-group input:focus, .form-group textarea:focus {
      border-color: var(--gold);
    }
    .form-group textarea { height: 120px; resize: none; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

    /* ─── FOOTER ───────────────────────────────────────── */
    footer {
      background: #050505;
      border-top: 1px solid rgba(201,168,76,0.15);
      padding: 3rem 5vw;
      text-align: center;
    }
    footer img { height: 44px; object-fit: contain; margin-bottom: 1rem; }
    footer p {
      font-size: 0.72rem; color: rgba(255,255,255,0.3);
      font-family: 'Helvetica Neue', sans-serif; letter-spacing: 0.05em;
    }
    .footer-rera {
      margin-top: 0.5rem;
      font-size: 0.68rem; color: rgba(201,168,76,0.4);
      font-family: 'Helvetica Neue', sans-serif;
    }
    .social-links {
      display: flex; gap: 1rem; justify-content: center; margin: 1.2rem 0;
    }
    .social-links a {
      width: 38px; height: 38px;
      border: 1px solid rgba(255,255,255,0.15);
      display: flex; align-items: center; justify-content: center;
      color: rgba(255,255,255,0.5); text-decoration: none; font-size: 0.85rem;
      transition: border-color 0.3s, color 0.3s;
    }
    .social-links a:hover { border-color: var(--gold); color: var(--gold); }

    /* ─── PLAN LIGHTBOX ────────────────────────────────── */
    .plan-lightbox {
      position: fixed; inset: 0; z-index: 2000;
      background: rgba(0,0,0,0.94);
      display: flex; align-items: center; justify-content: center;
      padding: 4vw;
      opacity: 0; visibility: hidden;
      transition: opacity 0.3s ease, visibility 0.3s ease;
    }
    .plan-lightbox.open { opacity: 1; visibility: visible; }
    .plan-lightbox img {
      max-width: 95vw; max-height: 90vh;
      object-fit: contain;
      box-shadow: 0 0 60px rgba(0,0,0,0.6);
    }
    .plan-lightbox-close {
      position: absolute; top: 20px; right: 28px;
      width: 44px; height: 44px;
      display: flex; align-items: center; justify-content: center;
      border: 1px solid rgba(255,255,255,0.3);
      color: var(--white); font-size: 1.4rem;
      cursor: pointer; background: rgba(0,0,0,0.4);
      transition: border-color 0.3s, color 0.3s;
    }
    .plan-lightbox-close:hover { border-color: var(--gold); color: var(--gold); }

    /* ─── SCROLL ANIMATIONS ────────────────────────────── */
    .reveal {
      opacity: 0; transform: translateY(30px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .reveal.visible { opacity: 1; transform: translateY(0); }
    .reveal-delay-1 { transition-delay: 0.1s; }
    .reveal-delay-2 { transition-delay: 0.2s; }
    .reveal-delay-3 { transition-delay: 0.3s; }
    .reveal-delay-4 { transition-delay: 0.4s; }

    /* ─── RESPONSIVE ───────────────────────────────────── */
    @media (max-width: 900px) {
      .nav-links { display: none; }
      .hamburger { display: flex; }
      .about-grid, .plans-grid, .location-wrap, .contact-wrap { grid-template-columns: 1fr; }
      .gallery-masonry { columns: 2; }
      .stats-bar { flex-wrap: wrap; }
      .stat-item { min-width: 50%; border-bottom: 1px solid rgba(255,255,255,0.08); }
      .form-row { grid-template-columns: 1fr; }
    }
    @media (max-width: 560px) {
      .gallery-masonry { columns: 1; }
      .hero-title { font-size: 2.4rem; }
      .highlights-grid { grid-template-columns: 1fr; }
    }
  </style>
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
    <video autoplay muted loop playsinline style="filter:brightness(0.4) contrast(1.1) saturate(0.85)">
      <source src="https://videos.pexels.com/video-files/3195394/3195394-uhd_2560_1440_25fps.mp4" type="video/mp4" />
    </video>
  </div>
  <div class="hero-overlay"></div>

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

    <div class="gallery-masonry" style="margin-top:4rem">
      <div class="gallery-item reveal"><img src="images/gallery/3d%20view%20STREET%201%20AUG-edit.png" alt="3D View - Street" loading="lazy" /><div class="gallery-item-overlay"></div></div>
      <div class="gallery-item reveal reveal-delay-1"><img src="images/gallery/3d%20view%20STREET%201%20AUG.jpg" alt="3D View - Street" loading="lazy" /><div class="gallery-item-overlay"></div></div>
      <div class="gallery-item reveal reveal-delay-2"><img src="images/gallery/Balcony%20View%20copy.png" alt="Balcony View" loading="lazy" /><div class="gallery-item-overlay"></div></div>
      <div class="gallery-item reveal"><img src="images/gallery/Balcony%20View.jpg" alt="Balcony View" loading="lazy" /><div class="gallery-item-overlay"></div></div>
      <div class="gallery-item reveal reveal-delay-1"><img src="images/gallery/Bedroom%202.jpg" alt="Bedroom" loading="lazy" /><div class="gallery-item-overlay"></div></div>
      <div class="gallery-item reveal reveal-delay-2"><img src="images/gallery/Entrance%20Gate%20copyeee.png" alt="Entrance Gate" loading="lazy" /><div class="gallery-item-overlay"></div></div>
      <div class="gallery-item reveal"><img src="images/gallery/Entrance%20Gate.jpg" alt="Entrance Gate" loading="lazy" /><div class="gallery-item-overlay"></div></div>
      <div class="gallery-item reveal reveal-delay-1"><img src="images/gallery/Front%20Elevation%20View.jpg" alt="Front Elevation View" loading="lazy" /><div class="gallery-item-overlay"></div></div>
      <div class="gallery-item reveal reveal-delay-2"><img src="images/gallery/Kids%20Bedroom.jpg" alt="Kids Bedroom" loading="lazy" /><div class="gallery-item-overlay"></div></div>
      <div class="gallery-item reveal"><img src="images/gallery/Living%20%26%20Diining.jpg" alt="Living & Dining" loading="lazy" /><div class="gallery-item-overlay"></div></div>
      <div class="gallery-item reveal reveal-delay-1"><img src="images/gallery/M%20Bedroom.jpg" alt="Master Bedroom" loading="lazy" /><div class="gallery-item-overlay"></div></div>
      <div class="gallery-item reveal reveal-delay-2"><img src="images/gallery/Road%20Side%20View%20color%20correction.jpg" alt="Road Side View" loading="lazy" /><div class="gallery-item-overlay"></div></div>
      <div class="gallery-item reveal"><img src="images/gallery/Road%20Side%20View-Edit.jpg" alt="Road Side View" loading="lazy" /><div class="gallery-item-overlay"></div></div>
      <div class="gallery-item reveal reveal-delay-1"><img src="images/gallery/Road%20Side%20View.jpg" alt="Road Side View" loading="lazy" /><div class="gallery-item-overlay"></div></div>
      <div class="gallery-item reveal reveal-delay-2"><img src="images/gallery/Terrace%20View_With%20people.jpg" alt="Terrace View" loading="lazy" /><div class="gallery-item-overlay"></div></div>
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
        <div class="map-marker-overlay">
          <div class="map-pin-ring"></div>
          <div class="map-pin"></div>
          <div class="map-marker-label">Orchid IVY Floors</div>
        </div>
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
