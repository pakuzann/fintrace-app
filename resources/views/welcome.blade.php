<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <title>Fintrace — Trace Every Rupiah Automatically</title>
  <meta name="description" content="Hubungkan Gmail secara read-only untuk mencatat transaksi bank & e-wallet otomatis, sensor PII sebelum AI, dan audit arus kas dengan Gemini AI." />

  <!-- Inter Variable Font (opsz 14..32, wght 100..900) + JetBrains Mono for Finance HUD -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,100..900&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet" />

  <!-- Entrance animation arm script (runs before first paint, failsafe after 5s) -->
  <script>
    (function () {
      try {
        if (!window.matchMedia || !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
          var root = document.documentElement;
          root.classList.add('intro');
          setTimeout(function () {
            root.classList.remove('intro');
            root.classList.remove('intro-play');
          }, 5000);
        }
      } catch (_) {}
    })();
  </script>

  <style>
    /* =========================================================================
       1. ORBIT RIGID SCALING SYSTEM (1563 x 1006 REFERENCE) + SPACE-HUD TOKENS
       ========================================================================= */
    :root {
      --u: max(min(calc(100vw / 1563), calc(100vh / 460)), 0.80px);
      --bg: #020305;
      --ink: #ffffff;
      --ink-mark: rgba(255, 255, 255, 0.98);
      --ink-nav: rgba(255, 255, 255, 0.88);
      --ink-sub: rgba(220, 232, 244, 0.54);
      --ink-pill: rgba(235, 244, 252, 0.90);
      --ink-dark: #030508;
      --ice: #9db8d2;
      --sage: #d8e8dc;
      --hairline: rgba(214, 230, 244, 0.82);
      --glass-bg: rgba(157, 184, 210, 0.11);
      --glass-line: rgba(188, 214, 236, 0.22);
      --r-btn: calc(10 * var(--u));
      --font-sans: "InterVar", "Inter", "Helvetica Neue", Arial, system-ui, sans-serif;
      --font-mono: "JetBrains Mono", ui-monospace, SFMono-Regular, Menlo, monospace;
    }

    @supports (height: 100dvh) {
      :root {
        --u: max(min(calc(100vw / 1563), calc(100dvh / 460)), 0.80px);
      }
    }

    @supports not (width: max(1px, 1vw)) {
      :root {
        --u: calc(100vw / 1563);
      }
    }

    *, *::before, *::after {
      box-sizing: border-box;
    }

    html, body {
      height: 100%;
    }

    body {
      margin: 0;
      background: var(--bg);
      color: var(--ink);
      overflow: hidden;
      font-family: var(--font-sans);
      font-optical-sizing: none;
      font-feature-settings: "kern" 1, "calt" 1;
      -webkit-font-smoothing: antialiased;
      text-rendering: geometricPrecision;
    }

    a:focus-visible,
    button:focus-visible {
      outline: 2px solid var(--ice);
      outline-offset: 3px;
      border-radius: 6px;
    }

    .sr {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      white-space: nowrap;
      border: 0;
    }

    /* =========================================================================
       2. LAYER STRUCTURE (FRAME -> SPACE-HUD CANVAS -> VEIL -> HEADER -> HERO)
       ========================================================================= */
    .frame {
      position: fixed;
      inset: 0;
      overflow: hidden;
      background: var(--bg);
      isolation: isolate;
    }

    #spaceHudCanvas {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      display: block;
      z-index: 0;
      user-select: none;
      touch-action: manipulation;
    }

    .veil {
      position: absolute;
      inset: 0;
      z-index: 1;
      pointer-events: none;
      background: linear-gradient(
        to bottom,
        rgba(2, 3, 5, 0.42) 0%,
        rgba(2, 3, 5, 0.16) 44%,
        rgba(2, 3, 5, 0.02) 78%,
        rgba(2, 3, 5, 0.14) 100%
      );
    }

    .screen {
      position: absolute;
      top: 0;
      left: 50%;
      transform: translateX(-50%);
      width: calc(1563 * var(--u));
      height: calc(1006 * var(--u));
      z-index: 2;
      pointer-events: none;
    }

    main.hero {
      position: absolute;
      left: calc(0.9 * var(--u));
      right: calc(-0.9 * var(--u));
      top: 0;
      text-align: center;
      pointer-events: none;
    }

    main.hero a,
    main.hero button {
      pointer-events: auto;
    }

    /* =========================================================================
       3. TOP NAVIGATION BAR (header.bar) WITH OFFICIAL NEW FINTRACE LOGO
       ========================================================================= */
    header.bar {
      position: absolute;
      left: calc(50% - 495.5 * var(--u));
      top: calc(11 * var(--u));
      width: calc(983.5 * var(--u));
      height: calc(36.2 * var(--u));
      z-index: 3;
    }

    a.brand {
      position: absolute;
      left: 0;
      top: 50%;
      transform: translateY(-50%);
      display: inline-flex;
      align-items: center;
      gap: calc(9.5 * var(--u));
      color: var(--ink-mark);
      text-decoration: none;
    }

    .brand-mark {
      width: calc(23.5 * var(--u));
      height: calc(23.5 * var(--u));
      display: block;
      color: #ffffff;
      filter: drop-shadow(0 0 calc(10 * var(--u)) rgba(157, 184, 210, 0.35));
      flex-shrink: 0;
    }

    .brand-text {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
      gap: calc(1.5 * var(--u));
    }

    .brand-word {
      font-size: calc(16.8 * var(--u));
      font-weight: 640;
      font-variation-settings: 'opsz' 22;
      letter-spacing: calc(-0.22 * var(--u));
      line-height: 1;
      color: var(--ink-mark);
    }

    .brand-sub {
      font-family: var(--font-mono);
      font-size: calc(6.4 * var(--u));
      letter-spacing: calc(1.15 * var(--u));
      text-transform: uppercase;
      color: rgba(214, 228, 240, 0.56);
      line-height: 1;
    }

    nav.links {
      position: absolute;
      left: calc(312 * var(--u));
      top: 50%;
      transform: translateY(-50%);
      display: flex;
      align-items: center;
      gap: calc(24.5 * var(--u));
    }

    nav.links a {
      font-size: calc(11.9 * var(--u));
      font-weight: 450;
      font-variation-settings: 'opsz' 15;
      letter-spacing: calc(-0.24 * var(--u));
      color: var(--ink-nav);
      text-decoration: none;
      white-space: nowrap;
      position: relative;
      transition: color 0.18s ease;
    }

    nav.links a::after {
      content: '';
      position: absolute;
      left: 0;
      right: 0;
      bottom: calc(-4 * var(--u));
      height: 1px;
      background: linear-gradient(90deg, var(--ice), var(--sage));
      transform: scaleX(0);
      transform-origin: right;
      transition: transform 0.28s cubic-bezier(0.16, 1, 0.3, 1);
    }

    nav.links a:hover {
      color: #ffffff;
    }

    nav.links a:hover::after {
      transform: scaleX(1);
      transform-origin: left;
    }

    .actions {
      position: absolute;
      right: 0;
      top: 0;
      display: flex;
      align-items: center;
      gap: calc(7.8 * var(--u));
    }

    /* Shared Button Tokens */
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: calc(6 * var(--u));
      border-radius: var(--r-btn);
      text-decoration: none;
      white-space: nowrap;
      line-height: 1;
      border: 0;
      cursor: pointer;
      font-family: inherit;
      transition: background-color 0.18s ease, color 0.18s ease, border-color 0.18s ease, transform 0.2s ease;
    }

    .btn:active {
      transform: scale(0.98);
    }

    .btn svg {
      width: calc(12.2 * var(--u));
      height: calc(12.2 * var(--u));
      flex-shrink: 0;
    }

    .btn.ghost {
      background: rgba(8, 12, 18, 0.36);
      color: #ffffff;
      border: calc(1 * var(--u)) solid var(--hairline);
      backdrop-filter: blur(calc(10 * var(--u)));
      -webkit-backdrop-filter: blur(calc(10 * var(--u)));
    }

    .btn.ghost:hover {
      background: rgba(157, 184, 210, 0.16);
      border-color: #ffffff;
    }

    .btn.glass {
      background: rgba(157, 184, 210, 0.12);
      color: var(--sage);
      border: calc(1 * var(--u)) solid rgba(216, 232, 220, 0.44);
      backdrop-filter: blur(calc(10 * var(--u)));
      -webkit-backdrop-filter: blur(calc(10 * var(--u)));
    }

    .btn.glass:hover {
      background: rgba(216, 232, 220, 0.22);
      color: #ffffff;
      border-color: var(--sage);
    }

    .btn.solid {
      background: #ffffff;
      color: var(--ink-dark);
    }

    .btn.solid:hover {
      background: var(--sage);
    }

    /* Header Buttons */
    .bar .btn {
      height: calc(36.2 * var(--u));
      line-height: calc(36.2 * var(--u));
      font-size: calc(11.8 * var(--u));
      font-weight: 500;
      font-variation-settings: 'opsz' 15;
      letter-spacing: calc(-0.32 * var(--u));
      padding: 0 calc(13 * var(--u));
    }

    .bar .btn.solid {
      font-weight: 560;
    }

    /* Mobile Menu Button */
    button.menu {
      display: none;
      align-items: center;
      justify-content: center;
      width: calc(36.2 * var(--u));
      height: calc(36.2 * var(--u));
      border-radius: var(--r-btn);
      border: calc(1 * var(--u)) solid rgba(255, 255, 255, 0.35);
      background: rgba(8, 12, 18, 0.45);
      color: #ffffff;
      cursor: pointer;
      padding: 0;
      transition: background-color 0.18s ease;
    }

    button.menu:hover {
      background: rgba(255, 255, 255, 0.12);
    }

    button.menu svg {
      width: 54%;
      height: 54%;
    }

    /* Mobile Dropdown Sheet */
    nav.sheet {
      display: none;
      position: absolute;
      top: calc(100% + 9 * var(--u));
      right: 0;
      min-width: calc(220 * var(--u));
      padding: calc(10 * var(--u));
      border-radius: calc(14 * var(--u));
      background: rgba(9, 13, 20, 0.92);
      border: calc(1 * var(--u)) solid rgba(188, 214, 236, 0.18);
      backdrop-filter: blur(calc(18 * var(--u))) saturate(140%);
      -webkit-backdrop-filter: blur(calc(18 * var(--u))) saturate(140%);
      box-shadow: 0 calc(18 * var(--u)) calc(44 * var(--u)) rgba(0, 0, 0, 0.65);
      z-index: 20;
    }

    header.bar[data-open="true"] nav.sheet {
      display: block;
    }

    nav.sheet a.sheet-link {
      display: block;
      padding: calc(9 * var(--u)) calc(10 * var(--u));
      border-radius: calc(9 * var(--u));
      color: var(--ink-nav);
      text-decoration: none;
      font-size: calc(14 * var(--u));
      font-weight: 450;
      font-variation-settings: 'opsz' 15;
      letter-spacing: calc(-0.25 * var(--u));
      transition: background-color 0.16s ease, color 0.16s ease;
    }

    nav.sheet a.sheet-link:hover {
      background: rgba(157, 184, 210, 0.12);
      color: #ffffff;
    }

    nav.sheet .sheet-btns {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: calc(7 * var(--u));
      margin-top: calc(8 * var(--u));
      padding-top: calc(8 * var(--u));
      border-top: 1px solid rgba(188, 214, 236, 0.14);
    }

    nav.sheet .sheet-btns .btn {
      width: 100%;
      height: calc(36 * var(--u));
      font-size: calc(12.5 * var(--u));
      padding: 0 calc(8 * var(--u));
    }

    /* =========================================================================
       4. HERO CONTENT (EXACT ORBIT REFERENCE POSITIONING)
       ========================================================================= */
    a.pill {
      position: absolute;
      top: calc(114 * var(--u));
      left: 50%;
      transform: translateX(-50%);
      display: inline-flex;
      align-items: center;
      gap: calc(6 * var(--u));
      height: calc(23.5 * var(--u));
      padding: 0 calc(10 * var(--u)) 0 calc(4.2 * var(--u));
      border-radius: 999px;
      background: var(--glass-bg);
      border: calc(1 * var(--u)) solid var(--glass-line);
      backdrop-filter: blur(calc(10 * var(--u)));
      -webkit-backdrop-filter: blur(calc(10 * var(--u)));
      text-decoration: none;
      white-space: nowrap;
      transition: background-color 0.18s ease, border-color 0.18s ease;
    }

    a.pill:hover {
      background: rgba(157, 184, 210, 0.19);
      border-color: rgba(216, 232, 220, 0.36);
    }

    .chip {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      height: calc(15 * var(--u));
      padding: calc(1 * var(--u)) calc(8 * var(--u)) 0;
      border-radius: 999px;
      background: #ffffff;
      color: var(--ink-dark);
      font-size: calc(9.8 * var(--u));
      font-weight: 650;
      font-variation-settings: 'opsz' 14;
      letter-spacing: calc(-0.1 * var(--u));
      line-height: 1;
    }

    .pill-label {
      color: var(--ink-pill);
      font-size: calc(11.8 * var(--u));
      font-weight: 460;
      font-variation-settings: 'opsz' 15;
      letter-spacing: calc(-0.34 * var(--u));
      line-height: 1;
    }

    .pill-arrow {
      width: calc(9.5 * var(--u));
      height: calc(8 * var(--u));
      color: rgba(255, 255, 255, 0.95);
      margin-left: calc(2 * var(--u));
    }

    .hero h1 {
      position: absolute;
      left: calc(0.6 * var(--u));
      right: calc(-0.6 * var(--u));
      top: calc(154 * var(--u));
      margin: 0;
      font-size: calc(54 * var(--u));
      font-weight: 560;
      font-variation-settings: 'opsz' 32;
      line-height: calc(56 * var(--u));
      letter-spacing: calc(-0.82 * var(--u));
      color: #ffffff;
      text-shadow: 0 calc(8 * var(--u)) calc(32 * var(--u)) rgba(0, 0, 0, 0.55);
    }

    .ln {
      display: block;
      overflow: hidden;
      padding-bottom: calc(7 * var(--u));
      margin-bottom: calc(-7 * var(--u));
    }

    .ln-i {
      display: block;
    }

    .ln-accent {
      background: linear-gradient(100deg, #ffffff 15%, #c8deee 62%, #d8e8dc 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }

    .hero p.sub {
      position: absolute;
      left: 50%;
      transform: translateX(calc(-50% + 0.25 * var(--u)));
      top: calc(278 * var(--u));
      margin: 0;
      width: calc(680 * var(--u));
      font-size: calc(15.2 * var(--u));
      font-weight: 400;
      font-variation-settings: 'opsz' 20;
      line-height: calc(23.5 * var(--u));
      letter-spacing: calc(-0.08 * var(--u));
      color: var(--ink-sub);
    }

    .cta {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      top: calc(338 * var(--u));
      display: flex;
      align-items: center;
      justify-content: center;
      gap: calc(9.5 * var(--u));
    }

    .cta .btn {
      height: calc(37.5 * var(--u));
      line-height: calc(37.5 * var(--u));
      padding: 0 calc(17 * var(--u));
      font-size: calc(13 * var(--u));
      font-weight: 500;
      font-variation-settings: 'opsz' 16;
      letter-spacing: calc(-0.28 * var(--u));
    }

    .cta .btn.solid {
      font-weight: 580;
      padding: 0 calc(20 * var(--u));
    }

    /* Subtle interactive finance hint pinned bottom-center */
    .canvas-hint {
      position: fixed;
      left: 50%;
      bottom: clamp(10px, 1.8vh, 18px);
      transform: translateX(-50%);
      z-index: 3;
      pointer-events: none;
      font-family: var(--font-mono);
      font-size: clamp(9px, 0.68vw, 11px);
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: rgba(214, 228, 240, 0.48);
      white-space: nowrap;
      text-shadow: 0 2px 10px rgba(0, 0, 0, 0.9);
    }

    /* =========================================================================
       5. DOWNLOAD HUB & AUTO FACE UNLOCK PREVIEW MODAL (NON-SCROLLING OVERLAY)
       ========================================================================= */
    #downloadModal {
      position: fixed;
      inset: 0;
      z-index: 40;
      background: rgba(2, 4, 8, 0.80);
      backdrop-filter: blur(18px) saturate(140%);
      -webkit-backdrop-filter: blur(18px) saturate(140%);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: clamp(14px, 3vw, 32px);
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.28s ease;
    }

    #downloadModal.open {
      opacity: 1;
      pointer-events: auto;
    }

    .modal-card {
      width: min(820px, 100%);
      max-height: 92dvh;
      overflow-y: auto;
      border-radius: 18px;
      background: linear-gradient(160deg, rgba(15, 21, 30, 0.92), rgba(6, 9, 14, 0.97));
      border: 1px solid rgba(188, 214, 236, 0.18);
      box-shadow: 0 32px 90px rgba(0, 0, 0, 0.78), inset 0 1px 0 rgba(255, 255, 255, 0.12);
      padding: clamp(18px, 2.8vw, 30px);
      transform: translateY(14px) scale(0.985);
      transition: transform 0.34s cubic-bezier(0.16, 1, 0.3, 1);
    }

    #downloadModal.open .modal-card {
      transform: translateY(0) scale(1);
    }

    .modal-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      margin-bottom: 18px;
      padding-bottom: 14px;
      border-bottom: 1px solid rgba(188, 214, 236, 0.12);
    }

    .modal-brand {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .modal-brand svg {
      width: 28px;
      height: 28px;
      color: #ffffff;
    }

    .modal-brand h2 {
      margin: 0;
      font-size: clamp(16px, 2vw, 20px);
      font-weight: 650;
      letter-spacing: -0.02em;
      color: #ffffff;
    }

    .modal-brand span {
      display: block;
      font-family: var(--font-mono);
      font-size: 10px;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--ice);
      margin-top: 2px;
    }

    .modal-close {
      border: 1px solid rgba(188, 214, 236, 0.22);
      background: rgba(255, 255, 255, 0.05);
      color: #ffffff;
      border-radius: 999px;
      padding: 7px 14px;
      font-family: var(--font-mono);
      font-size: 11px;
      letter-spacing: 0.08em;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .modal-close:hover {
      background: #ffffff;
      color: #04060a;
    }

    .dl-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 16px;
    }

    .dl-box {
      border-radius: 14px;
      border: 1px solid rgba(188, 214, 236, 0.15);
      background: rgba(10, 14, 21, 0.68);
      padding: 18px;
      display: flex;
      flex-direction: column;
      gap: 12px;
      transition: border-color 0.25s ease, box-shadow 0.25s ease, background 0.25s ease;
    }

    .dl-box.highlighted {
      border-color: rgba(216, 232, 220, 0.62);
      background: linear-gradient(155deg, rgba(157, 184, 210, 0.14), rgba(10, 14, 21, 0.86));
      box-shadow: 0 0 0 1px rgba(216, 232, 220, 0.24), 0 16px 40px rgba(157, 184, 210, 0.12);
    }

    .dl-tag {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      align-self: flex-start;
      padding: 4px 10px;
      border-radius: 999px;
      font-family: var(--font-mono);
      font-size: 10px;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--sage);
      background: rgba(216, 232, 220, 0.10);
      border: 1px solid rgba(216, 232, 220, 0.24);
    }

    .dl-box h3 {
      margin: 0;
      font-size: 18px;
      font-weight: 640;
      color: #ffffff;
      letter-spacing: -0.02em;
    }

    .dl-box p {
      margin: 0;
      font-size: 13px;
      line-height: 1.6;
      color: rgba(220, 232, 244, 0.72);
    }

    .dl-specs {
      list-style: none;
      padding: 0;
      margin: 0;
      display: grid;
      gap: 6px;
      font-family: var(--font-mono);
      font-size: 11px;
      color: rgba(214, 228, 240, 0.82);
    }

    .dl-specs li::before {
      content: '✓ ';
      color: var(--sage);
    }

    .dl-action-btn {
      margin-top: auto;
      width: 100%;
      padding: 11px 16px;
      border-radius: 10px;
      border: 1px solid rgba(255, 255, 255, 0.24);
      background: rgba(255, 255, 255, 0.08);
      color: #ffffff;
      font-family: var(--font-sans);
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: all 0.2s ease;
    }

    .dl-box.highlighted .dl-action-btn,
    .dl-action-btn:hover {
      background: #ffffff;
      color: #030508;
      border-color: #ffffff;
    }

    /* Interactive Face Unlock Mini-Demo inside Mobile Card */
    .face-demo {
      border-radius: 10px;
      padding: 10px 12px;
      background: rgba(3, 6, 11, 0.72);
      border: 1px solid rgba(157, 184, 210, 0.22);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }

    .face-status {
      display: flex;
      align-items: center;
      gap: 9px;
      font-family: var(--font-mono);
      font-size: 11px;
      color: var(--ice);
    }

    .face-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--ice);
      box-shadow: 0 0 10px var(--ice);
      flex-shrink: 0;
    }

    .face-demo.verified .face-dot {
      background: #5be6a0;
      box-shadow: 0 0 12px #5be6a0;
    }

    .face-demo.verified .face-status {
      color: #a9f5cd;
    }

    .face-scan-btn {
      padding: 6px 10px;
      border-radius: 7px;
      border: 1px solid rgba(157, 184, 210, 0.34);
      background: rgba(157, 184, 210, 0.14);
      color: #ffffff;
      font-family: var(--font-mono);
      font-size: 10px;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      cursor: pointer;
      white-space: nowrap;
      transition: all 0.2s ease;
    }

    .face-scan-btn:hover {
      background: var(--sage);
      color: #030508;
    }

    .modal-foot {
      margin-top: 16px;
      padding-top: 12px;
      border-top: 1px solid rgba(188, 214, 236, 0.10);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      flex-wrap: wrap;
      font-family: var(--font-mono);
      font-size: 10.5px;
      color: rgba(214, 228, 240, 0.56);
    }

    .modal-foot a {
      color: var(--sage);
      text-decoration: none;
    }

    .modal-foot a:hover {
      text-decoration: underline;
    }

    /* Non-intrusive Toast */
    #toast {
      position: fixed;
      left: 50%;
      bottom: 42px;
      transform: translate(-50%, 14px);
      z-index: 60;
      padding: 10px 18px;
      border-radius: 999px;
      font-family: var(--font-mono);
      font-size: 11px;
      letter-spacing: 0.07em;
      color: #ffffff;
      background: rgba(10, 15, 22, 0.92);
      border: 1px solid rgba(216, 232, 220, 0.35);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.25s ease, transform 0.25s cubic-bezier(0.16, 1, 0.3, 1);
      white-space: nowrap;
    }

    #toast.show {
      opacity: 1;
      transform: translate(-50%, 0);
    }

    /* =========================================================================
       6. RESPONSIVE BREAKPOINTS (ORBIT SCALING SPEC)
       ========================================================================= */
    @media (max-width: 1023px) {
      :root {
        --u: calc(100vw / 900);
      }
      header.bar {
        left: 4.2vw;
        width: 91.6vw;
      }
      nav.links,
      .actions > .btn.solid {
        display: none;
      }
      button.menu {
        display: inline-flex;
      }
    }

    @media (max-width: 640px) {
      :root {
        --u: calc(100vw / 486);
      }
      header.bar {
        left: 5.2vw;
        width: 89.6vw;
      }
      .actions > .btn.ghost {
        display: none;
      }
      .hero h1 {
        top: calc(146 * var(--u));
        font-size: calc(46 * var(--u));
        line-height: calc(49 * var(--u));
      }
      .hero p.sub {
        top: calc(256 * var(--u));
        width: min(calc(440 * var(--u)), 88vw);
        font-size: calc(14.5 * var(--u));
        line-height: calc(22 * var(--u));
      }
      .cta {
        top: calc(326 * var(--u));
        flex-wrap: wrap;
        width: min(calc(430 * var(--u)), 90vw);
      }
      .cta .btn {
        padding: 0 calc(14 * var(--u));
      }
      .dl-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 380px) {
      :root {
        --u: calc(100vw / 470);
      }
    }

    @media (max-width: 1023px) and (max-height: 520px) {
      :root {
        --u: min(calc(100vw / 900), calc(100vh / 470));
      }
    }

    @media (min-aspect-ratio: 3/1) {
      .veil {
        background: linear-gradient(
          to bottom,
          rgba(2, 3, 5, 0.78) 0%,
          rgba(2, 3, 5, 0.56) 55%,
          rgba(2, 3, 5, 0.14) 100%
        );
      }
    }

    /* =========================================================================
       7. ENTRANCE ANIMATION TIMELINE (~1.69s, REMOVED AFTER PLAY)
       ========================================================================= */
    @media (prefers-reduced-motion: no-preference) {
      :root {
        --e-reveal: cubic-bezier(0.18, 0.85, 0.26, 1);
        --e-soft: cubic-bezier(0.22, 1, 0.36, 1);
        --e-nav: cubic-bezier(0.33, 1, 0.68, 1);
        --rise: calc(10 * var(--u));
        --rise-lg: calc(13 * var(--u));
      }

      .intro .brand,
      .intro .links a,
      .intro .actions > .btn,
      .intro .actions > .menu,
      .intro .pill,
      .intro .hero p.sub,
      .intro .cta .btn {
        opacity: 0;
      }

      .intro .ln-i {
        transform: translate3d(0, 115%, 0);
      }

      .intro .brand,
      .intro .pill,
      .intro .hero p.sub,
      .intro .ln-i,
      .intro .cta .btn {
        will-change: transform, opacity;
      }

      @keyframes i-rise {
        from { opacity: 0; transform: translate3d(0, var(--rise), 0); }
        to   { opacity: 1; transform: none; }
      }
      @keyframes i-rise-cy {
        from { opacity: 0; transform: translateY(-50%) translate3d(0, var(--rise), 0); }
        to   { opacity: 1; transform: translateY(-50%); }
      }
      @keyframes i-pill {
        from { opacity: 0; transform: translateX(-50%) translate3d(0, var(--rise-lg), 0) scale(0.972); }
        to   { opacity: 1; transform: translateX(-50%); }
      }
      @keyframes i-sub {
        from { opacity: 0; transform: translateX(calc(-50% + 0.25 * var(--u))) translate3d(0, var(--rise-lg), 0); }
        to   { opacity: 1; transform: translateX(calc(-50% + 0.25 * var(--u))); }
      }
      @keyframes i-btn {
        from { opacity: 0; transform: translate3d(0, var(--rise-lg), 0) scale(0.986); }
        to   { opacity: 1; transform: none; }
      }
      @keyframes i-line {
        from { transform: translate3d(0, 115%, 0); }
        to   { transform: none; }
      }

      .intro-play .brand { animation: i-rise-cy 0.62s var(--e-nav) 0s both; }
      .intro-play .links a:nth-child(1) { animation: i-rise 0.55s var(--e-nav) 0.070s both; }
      .intro-play .links a:nth-child(2) { animation: i-rise 0.55s var(--e-nav) 0.115s both; }
      .intro-play .links a:nth-child(3) { animation: i-rise 0.55s var(--e-nav) 0.160s both; }
      .intro-play .links a:nth-child(4) { animation: i-rise 0.55s var(--e-nav) 0.205s both; }
      .intro-play .links a:nth-child(5) { animation: i-rise 0.55s var(--e-nav) 0.250s both; }
      .intro-play .actions > .btn,
      .intro-play .actions > .menu { animation: i-rise 0.55s var(--e-nav) 0.215s both; }
      .intro-play .actions > .ghost { animation: i-rise 0.55s var(--e-nav) 0.160s both; }
      .intro-play .pill { animation: i-pill 0.62s var(--e-soft) 0.26s both; }
      .intro-play .ln:nth-child(1) .ln-i { animation: i-line 0.95s var(--e-reveal) 0.34s both; }
      .intro-play .ln:nth-child(2) .ln-i { animation: i-line 0.95s var(--e-reveal) 0.48s both; }
      .intro-play .hero p.sub { animation: i-sub 0.70s var(--e-soft) 0.86s both; }
      .intro-play .cta .btn:nth-child(1) { animation: i-btn 0.62s var(--e-soft) 0.98s both; }
      .intro-play .cta .btn:nth-child(2) { animation: i-btn 0.62s var(--e-soft) 1.04s both; }
      .intro-play .cta .btn:nth-child(3) { animation: i-btn 0.62s var(--e-soft) 1.10s both; }
    }

    @media (prefers-reduced-motion: reduce) {
      * {
        transition: none !important;
        animation: none !important;
      }
    }
  </style>
</head>
<body>
  <!-- Hidden Official New Fintrace Geometric Staircase-F Logo Symbol -->
  <svg aria-hidden="true" style="position:absolute;width:0;height:0;overflow:hidden">
    <defs>
      <symbol id="fintrace-logo" viewBox="0 0 100 100">
        <!-- Upper F bar with chamfered top-left corner and diagonal cut -->
        <path fill="currentColor" d="M52 6 H86 V24 H56 V33 L39 50 V19 Z" />
        <!-- Ascending 3-step staircase stem + slanted middle F bar -->
        <path fill="currentColor" d="M14 94 V76 H27 V58 H39 L56 41 H81 L70 58 H54 V76 H41 V94 Z" />
      </symbol>
      <!-- Windows Icon -->
      <symbol id="icon-windows" viewBox="0 0 24 24">
        <path fill="currentColor" d="M3 5.45 10.94 4.36v7.1H3V5.45zm0 13.1 7.94 1.09v-7.1H3v6.01zm8.9 1.22L21 21v-8.46h-9.1v7.23zm0-15.54v7.23H21V3l-9.1 1.23z"/>
      </symbol>
      <!-- Mobile Phone Icon -->
      <symbol id="icon-mobile" viewBox="0 0 24 24">
        <path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M7 2h10a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zm5 16h.01"/>
      </symbol>
      <!-- Android Robot Icon -->
      <symbol id="icon-android" viewBox="0 0 24 24">
        <path fill="currentColor" d="M17.523 15.341a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0zm-9.546 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0zm9.825-4.38 1.48-2.564a.375.375 0 0 0-.65-.375l-1.5 2.598a9.23 9.23 0 0 0-5.132-1.495 9.23 9.23 0 0 0-5.132 1.495l-1.5-2.598a.375.375 0 0 0-.65.375l1.48 2.564C4.29 12.16 2.84 14.43 2.5 17.125h19c-.34-2.695-1.79-4.965-3.698-6.164z"/>
      </symbol>
    </defs>
  </svg>

  <div class="frame">
    <!-- Layer 0: Space-HUD Void + Interactive Animated Lower-Half Finance Stage -->
    <canvas id="spaceHudCanvas" aria-label="Animasi latar Space-HUD dengan koin 3D, uang kertas Rupiah, dan grafik cashflow interaktif"></canvas>

    <!-- Layer 1: Subtle Top Readability Veil -->
    <div class="veil" aria-hidden="true"></div>

    <!-- Layer 3: Header Navigation Bar -->
    <header class="bar" id="topBar" data-open="false">
      <!-- Brand with Official New Fintrace Logo -->
      <a href="index.html" class="brand" aria-label="Fintrace — Home">
        <svg class="brand-mark" viewBox="0 0 100 100" aria-hidden="true">
          <use href="#fintrace-logo"></use>
        </svg>
        <span class="brand-text">
          <span class="brand-word">Fintrace</span>
          <span class="brand-sub">Financial Tracking</span>
        </span>
      </a>

      <!-- Primary Navigation Links -->
      <nav class="links" aria-label="Primary">
        <a href="/">Home</a>
        <a href="/demo.html">Web App</a>
        <a href="#download" data-open-download="android">Download</a>
        <a href="/about.html">About Us</a>
      </nav>

      <!-- Separate Download Buttons (Windows & Android) + Mobile Menu -->
      <div class="actions">
        <button type="button" class="btn ghost" data-open-download="windows">
          <svg aria-hidden="true"><use href="#icon-windows"></use></svg>
          <span>Windows</span>
        </button>
        <button type="button" class="btn solid" data-open-download="android">
          <svg aria-hidden="true"><use href="#icon-android"></use></svg>
          <span>Android</span>
        </button>
        <button type="button" class="menu" id="menu-btn" aria-label="Menu" aria-expanded="false" aria-controls="menu-sheet">
          <svg viewBox="0 0 20 14" fill="none" aria-hidden="true">
            <path d="M0 1h20M0 7h20M0 13h20" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
          </svg>
        </button>

        <!-- Mobile Dropdown Sheet -->
        <nav class="sheet" id="menu-sheet" aria-label="Menu">
          <a class="sheet-link" href="/">Home</a>
          <a class="sheet-link" href="/demo.html">Buka Web App</a>
          <a class="sheet-link" href="#download" data-open-download="android">Download Hub</a>
          <a class="sheet-link" href="/about.html">About Us</a>
          <div class="sheet-btns">
            <button type="button" class="btn ghost" data-open-download="windows">
              <svg aria-hidden="true"><use href="#icon-windows"></use></svg>
              <span>Windows</span>
            </button>
            <button type="button" class="btn solid" data-open-download="android">
              <svg aria-hidden="true"><use href="#icon-android"></use></svg>
              <span>Android</span>
            </button>
          </div>
        </nav>
      </div>
    </header>

    <!-- Layer 2: Fixed 1563x1006 Rigid Hero Composition -->
    <div class="screen">
      <main class="hero">
        <!-- Eyebrow Pill -->
        <a href="/demo.html" class="pill">
          <span class="chip">New</span>
          <span class="pill-label">Gmail Read-Only + Gemini AI Audit</span>
          <svg class="pill-arrow" viewBox="0 0 9.5 8" fill="none" aria-hidden="true">
            <path d="M0.7 4H8.8M5.6 0.75 8.85 4 5.6 7.25" stroke="currentColor" stroke-width="1.35" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </a>

        <!-- Two-line Mask-Reveal Headline -->
        <h1>
          <span class="ln"><span class="ln-i">Trace every Rupiah</span></span>
          <span class="ln"><span class="ln-i ln-accent">Zero manual entry</span></span>
        </h1>

        <!-- Sub-headline -->
        <p class="sub">
          Unduh Fintrace untuk Windows &amp; Android, hubungkan Gmail secara read-only, dan biarkan Gemini AI mencatat serta mengaudit arus kasmu otomatis.
        </p>

        <!-- CTA Row: Windows + Android + About Us -->
        <div class="cta">
          <button type="button" class="btn ghost" data-open-download="windows">
            <svg aria-hidden="true"><use href="#icon-windows"></use></svg>
            <span>Download Windows</span>
          </button>
          <button type="button" class="btn glass" data-open-download="android">
            <svg aria-hidden="true"><use href="#icon-android"></use></svg>
            <span>Download Android</span>
          </button>
          <a href="/about.html" class="btn solid" id="lastCtaBtn">About Us</a>
        </div>
      </main>
    </div>

    <!-- Subtle Bottom Interactive Cue -->
    <div class="canvas-hint" aria-hidden="true">KLIK KOIN ATAU UANG DI BAWAH · INTERACTIVE FINANCE STAGE</div>
  </div>

  <!-- Smoked-Glass Download Hub Modal (Windows .EXE & Android .APK + Face Unlock Sim) -->
  <div id="downloadModal" role="dialog" aria-modal="true" aria-labelledby="downloadModalTitle">
    <div class="modal-card">
      <div class="modal-head">
        <div class="modal-brand">
          <svg viewBox="0 0 100 100" aria-hidden="true">
            <use href="#fintrace-logo"></use>
          </svg>
          <div>
            <h2 id="downloadModalTitle">Download Fintrace App</h2>
            <span>Windows Desktop &amp; Android APK · Synced with Gmail &amp; Gemini AI</span>
          </div>
        </div>
        <button type="button" class="modal-close" id="closeModalBtn">ESC ✕</button>
      </div>

      <div class="dl-grid">
        <!-- Windows Card -->
        <div class="dl-box" id="cardWindows">
          <span class="dl-tag">
            <svg width="11" height="11" aria-hidden="true"><use href="#icon-windows"></use></svg>
            Desktop · Windows 10/11
          </span>
          <h3>Fintrace for Windows</h3>
          <p>Pengalaman penuh 6 modul keuangan bergaya Midday.ai + Smoked-Glass untuk audit transaksi layar lebar, ekspor CSV/PDF, dan shortcut keyboard.</p>
          <ul class="dl-specs">
            <li>Installer ringan (.EXE / Desktop App)</li>
            <li>Login 1-klik Google OAuth (gmail.readonly)</li>
            <li>Sinkronisasi otomatis Gmail tiap 3 jam</li>
          </ul>
          <button type="button" class="dl-action-btn" id="dlWindowsBtn">
            <svg width="14" height="14" aria-hidden="true"><use href="#icon-windows"></use></svg>
            <span>Download Fintrace-Setup.exe</span>
          </button>
        </div>

        <!-- Android Card -->
        <div class="dl-box" id="cardMobile">
          <span class="dl-tag">
            <svg width="12" height="12" aria-hidden="true"><use href="#icon-android"></use></svg>
            Mobile · Android 8.0+ (.APK)
          </span>
          <h3>Fintrace for Android</h3>
          <p>Tinggal install file .APK, hubungkan akun Gmail pribadimu dalam 1 ketukan, dan pantau pengeluaran serta AI Review Queue langsung dari HP.</p>
          <ul class="dl-specs">
            <li>Langsung install (.APK) tanpa setup server</li>
            <li>Auto Face Recognition Unlock bawaan HP</li>
            <li>Notifikasi budget 80% &amp; 100% real-time</li>
          </ul>

          <!-- Mini Interactive Auto Face Unlock Simulation -->
          <div class="face-demo" id="faceDemoBox">
            <div class="face-status">
              <span class="face-dot"></span>
              <span id="faceStatusText">Auto Face Unlock: Siap</span>
            </div>
            <button type="button" class="face-scan-btn" id="faceScanBtn">Tes Face ID</button>
          </div>

          <button type="button" class="dl-action-btn" id="dlMobileBtn">
            <svg width="15" height="15" aria-hidden="true"><use href="#icon-android"></use></svg>
            <span>Download Fintrace-Android.apk</span>
          </button>
        </div>
      </div>

      <div class="modal-foot">
        <span>Read-Only Gmail Access · PII Masked Before AI · SPF/DKIM Verified</span>
        <span>
          <a href="/demo.html">Buka Web App →</a> &nbsp;·&nbsp; <a href="/about.html">About Us →</a>
        </span>
      </div>
    </div>
  </div>

  <!-- Toast Notification -->
  <div id="toast" role="status" aria-live="polite"></div>

  <script>
    (function () {
      'use strict';

      /* =======================================================================
         1. ENTRANCE ANIMATION CONTROLLER (WAIT FOR FONTS, REMOVE AFTER FINISH)
         ======================================================================= */
      (function initEntrance() {
        var root = document.documentElement;
        if (!root.classList.contains('intro')) return;

        var started = false;
        function start() {
          if (started) return;
          started = true;
          root.classList.add('intro-play');
        }

        function cleanup() {
          root.classList.remove('intro');
          root.classList.remove('intro-play');
        }

        var fallbackStart = setTimeout(function () {
          requestAnimationFrame(function () {
            requestAnimationFrame(start);
          });
        }, 700);

        if (document.fonts && document.fonts.ready) {
          document.fonts.ready.then(function () {
            clearTimeout(fallbackStart);
            requestAnimationFrame(function () {
              requestAnimationFrame(start);
            });
          });
        }

        var lastBtn = document.getElementById('lastCtaBtn');
        if (lastBtn) {
          lastBtn.addEventListener('animationend', function (e) {
            if (e.target === lastBtn) cleanup();
          });
        }
        setTimeout(cleanup, 3000);
      })();

      /* =======================================================================
         2. MOBILE MENU & DOWNLOAD MODAL + FACE UNLOCK SIMULATION
         ======================================================================= */
      var bar = document.getElementById('topBar');
      var menuBtn = document.getElementById('menu-btn');
      var downloadModal = document.getElementById('downloadModal');
      var cardWindows = document.getElementById('cardWindows');
      var cardMobile = document.getElementById('cardMobile');
      var toastEl = document.getElementById('toast');
      var toastTimer = null;

      function showToast(msg) {
        toastEl.textContent = msg;
        toastEl.classList.add('show');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
          toastEl.classList.remove('show');
        }, 2500);
      }

      function setMenuOpen(open) {
        bar.dataset.open = open ? 'true' : 'false';
        menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        menuBtn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
      }
      setMenuOpen(false);

      menuBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        setMenuOpen(bar.dataset.open !== 'true');
      });

      document.addEventListener('click', function (e) {
        if (!bar.contains(e.target)) setMenuOpen(false);
      });

      function openDownloadModal(platform) {
        setMenuOpen(false);
        cardWindows.classList.toggle('highlighted', platform === 'windows');
        cardMobile.classList.toggle('highlighted', platform === 'android' || platform === 'mobile');
        downloadModal.classList.add('open');
      }

      function closeDownloadModal() {
        downloadModal.classList.remove('open');
      }

      document.querySelectorAll('[data-open-download]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
          if (btn.tagName === 'A') e.preventDefault();
          openDownloadModal(btn.getAttribute('data-open-download'));
        });
      });

      document.getElementById('closeModalBtn').addEventListener('click', closeDownloadModal);
      downloadModal.addEventListener('click', function (e) {
        if (e.target === downloadModal) closeDownloadModal();
      });

      document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
          setMenuOpen(false);
          closeDownloadModal();
        }
      });

      /**
       * Checks if the installer file exists in public/downloads/ before downloading,
       * falling back to a clear status toast during development.
       */
      function triggerInstallerDownload(fileUrl, fileName, freq, readyMsg, pendingMsg) {
        playCoinChime(freq);
        try {
          fetch(fileUrl, { method: 'HEAD' }).then(function (res) {
            if (res.ok) {
              var a = document.createElement('a');
              a.href = fileUrl;
              a.download = fileName;
              document.body.appendChild(a);
              a.click();
              document.body.removeChild(a);
              showToast(readyMsg);
            } else {
              showToast(pendingMsg);
            }
          }).catch(function () {
            showToast(pendingMsg);
          });
        } catch (_) {
          showToast(pendingMsg);
        }
      }

      document.getElementById('dlWindowsBtn').addEventListener('click', function () {
        triggerInstallerDownload(
          '/downloads/Fintrace-Setup.exe',
          'Fintrace-Setup.exe',
          740,
          'Mengunduh Fintrace-Setup.exe (Windows 10/11)...',
          'Installer Windows belum di-build. Taruh file di public/downloads/Fintrace-Setup.exe atau coba Web App.'
        );
      });

      document.getElementById('dlMobileBtn').addEventListener('click', function () {
        triggerInstallerDownload(
          '/downloads/Fintrace-Android.apk',
          'Fintrace-Android.apk',
          880,
          'Mengunduh Fintrace-Android.apk...',
          'APK Android belum di-build. Taruh file di public/downloads/Fintrace-Android.apk atau coba Web App.'
        );
      });

      // Interactive Face Unlock Simulation
      var faceDemoBox = document.getElementById('faceDemoBox');
      var faceStatusText = document.getElementById('faceStatusText');
      var faceScanBtn = document.getElementById('faceScanBtn');
      var faceScanning = false;

      faceScanBtn.addEventListener('click', function () {
        if (faceScanning) return;
        faceScanning = true;
        faceDemoBox.classList.remove('verified');
        faceStatusText.textContent = 'Memindai wajah...';
        faceScanBtn.textContent = 'Scanning';
        playCoinChime(520);

        setTimeout(function () {
          faceDemoBox.classList.add('verified');
          faceStatusText.textContent = 'Wajah Terverifikasi · Saldo Terbuka';
          faceScanBtn.textContent = 'Ulangi';
          faceScanning = false;
          playCoinChime(1040);
          showToast('Auto Face Unlock berhasil · Login instan tanpa password');
        }, 950);
      });

      /* =======================================================================
         3. SOFT WEBAUDIO CHIME FOR INTERACTIVE COINS & BANKNOTES
         ======================================================================= */
      var audioCtx = null;
      function playCoinChime(freq) {
        try {
          if (!audioCtx) {
            var Ctx = window.AudioContext || window.webkitAudioContext;
            if (!Ctx) return;
            audioCtx = new Ctx();
          }
          if (audioCtx.state === 'suspended') audioCtx.resume();
          var now = audioCtx.currentTime;
          var osc = audioCtx.createOscillator();
          var gain = audioCtx.createGain();
          osc.type = 'sine';
          osc.frequency.setValueAtTime(freq, now);
          osc.frequency.exponentialRampToValueAtTime(freq * 1.32, now + 0.08);
          gain.gain.setValueAtTime(0.045, now);
          gain.gain.exponentialRampToValueAtTime(0.0001, now + 0.22);
          osc.connect(gain);
          gain.connect(audioCtx.destination);
          osc.start(now);
          osc.stop(now + 0.22);
        } catch (_) {}
      }

      /* =======================================================================
         4. SPACE-HUD BACKGROUND + INTERACTIVE LOWER-HALF FINANCE CANVAS ENGINE
         ======================================================================= */
      var canvas = document.getElementById('spaceHudCanvas');
      var ctx = canvas.getContext('2d');
      var W = window.innerWidth;
      var H = window.innerHeight;
      var DPR = Math.min(window.devicePixelRatio || 1, 2);

      // Smooth pointer parallax
      var pointer = { x: 0, y: 0, tx: 0, ty: 0 };

      // Twinkling stars (Space-HUD matching video, about.html & explore.html)
      var STARS = Array.from({ length: 90 }, function (_, i) {
        return {
          x: ((i * 73.137) % 100) / 100,
          y: ((i * 41.913 + 11) % 100) / 100,
          r: 0.55 + ((i * 19) % 14) * 0.09,
          phase: i * 1.43,
          speed: 0.65 + ((i * 29) % 15) * 0.11
        };
      });

      // Rising ambient shimmer particles in lower finance zone
      var RISERS = Array.from({ length: 34 }, function (_, i) {
        return {
          x: ((i * 37.7 + 9) % 100) / 100,
          y: 0.52 + ((i * 23.1) % 48) / 100,
          speed: 0.022 + (i % 7) * 0.006,
          r: 1.0 + (i % 3) * 0.65,
          gold: i % 3 === 0,
          phase: i * 0.9
        };
      });

      // Interactive bursts & floating +Rp labels on click/tap
      var bursts = [];
      var floatLabels = [];
      var wavePulse = 0;

      // Dynamic hitboxes rebuilt each frame for coin/banknote clicks
      var interactiveHits = [];

      // 3D Floating Glass Rupiah Banknotes configuration
      var BANKNOTES = [
        { denom: 'Rp 100.000', tag: 'SALDO MASUK', nx: 0.22, ny: 0.72, w: 158, h: 76, rot: -0.17, bobSpd: 0.85, ph: 0.4, tone: 'crimson-ice', val: '+Rp 100.000' },
        { denom: 'Rp 50.000',  tag: 'AUTO AUDIT',  nx: 0.79, ny: 0.70, w: 154, h: 74, rot: 0.15,  bobSpd: 0.92, ph: 2.1, tone: 'cobalt-ice',  val: '+Rp 50.000' },
        { denom: 'Rp 20.000',  tag: 'CASHFLOW',    nx: 0.34, ny: 0.86, w: 136, h: 66, rot: 0.09,  bobSpd: 1.05, ph: 4.0, tone: 'sage-glass',  val: '+Rp 20.000' }
      ];

      // 3D Spinning Metallic Coins configuration
      var SPIN_COINS = [
        { symbol: 'Rp', nx: 0.14, ny: 0.83, r: 29, spinSpd: 1.35, ph: 0.2, theme: 'gold',   val: '+Rp 25.000' },
        { symbol: 'Rp', nx: 0.67, ny: 0.84, r: 27, spinSpd: 1.18, ph: 1.9, theme: 'silver', val: '+Rp 50.000' },
        { symbol: 'F',  nx: 0.88, ny: 0.81, r: 25, spinSpd: 1.52, ph: 3.4, theme: 'sage',   val: '+Rp 15.000' },
        { symbol: '$',  nx: 0.41, ny: 0.73, r: 21, spinSpd: 1.65, ph: 5.1, theme: 'gold',   val: '+$12.00' },
        { symbol: '€',  nx: 0.60, ny: 0.73, r: 20, spinSpd: 1.48, ph: 2.8, theme: 'silver', val: '+€10.00' }
      ];

      // 3D Coin Stacks near lower-center horizon
      var COIN_STACKS = [
        { nx: 0.445, ny: 0.915, count: 6, rx: 32, ry: 11, theme: 'silver', ph: 0.0, val: '+Rp 300.000' },
        { nx: 0.500, ny: 0.935, count: 9, rx: 38, ry: 13, theme: 'gold',   ph: 1.2, val: '+Rp 1.000.000', heroMark: true },
        { nx: 0.555, ny: 0.915, count: 5, rx: 31, ry: 11, theme: 'sage',   ph: 2.4, val: '+Rp 250.000' }
      ];

      function resizeCanvas() {
        W = window.innerWidth;
        H = window.innerHeight;
        DPR = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.round(W * DPR);
        canvas.height = Math.round(H * DPR);
        ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
      }

      /**
       * Draws the official Fintrace geometric staircase-F logo onto 2D canvas.
       */
      function drawFintraceLogoCanvas(c, x, y, size, color) {
        var s = size / 100;
        c.save();
        c.translate(x - size * 0.5, y - size * 0.5);
        c.scale(s, s);
        c.fillStyle = color;

        // Upper F arm
        c.beginPath();
        c.moveTo(52, 6);
        c.lineTo(86, 6);
        c.lineTo(86, 24);
        c.lineTo(56, 24);
        c.lineTo(56, 33);
        c.lineTo(39, 50);
        c.lineTo(39, 19);
        c.closePath();
        c.fill();

        // Lower staircase + slanted middle bar
        c.beginPath();
        c.moveTo(14, 94);
        c.lineTo(14, 76);
        c.lineTo(27, 76);
        c.lineTo(27, 58);
        c.lineTo(39, 58);
        c.lineTo(56, 41);
        c.lineTo(81, 41);
        c.lineTo(70, 58);
        c.lineTo(54, 58);
        c.lineTo(54, 76);
        c.lineTo(41, 76);
        c.lineTo(41, 94);
        c.closePath();
        c.fill();
        c.restore();
      }

      function drawRoundedRectPath(c, x, y, w, h, r) {
        var rad = Math.min(r, w * 0.5, h * 0.5);
        c.beginPath();
        c.moveTo(x + rad, y);
        c.lineTo(x + w - rad, y);
        c.quadraticCurveTo(x + w, y, x + w, y + rad);
        c.lineTo(x + w, y + h - rad);
        c.quadraticCurveTo(x + w, y + h, x + w - rad, y + h);
        c.lineTo(x + rad, y + h);
        c.quadraticCurveTo(x, y + h, x, y + h - rad);
        c.lineTo(x, y + rad);
        c.quadraticCurveTo(x, y, x + rad, y);
        c.closePath();
      }

      function drawStarburst(x, y, radius, alpha) {
        ctx.save();
        ctx.translate(x, y);
        var glow = ctx.createRadialGradient(0, 0, 0, 0, 0, radius * 2.2);
        glow.addColorStop(0, 'rgba(235, 246, 255, ' + alpha + ')');
        glow.addColorStop(0.45, 'rgba(157, 184, 210, ' + (alpha * 0.42) + ')');
        glow.addColorStop(1, 'rgba(157, 184, 210, 0)');
        ctx.fillStyle = glow;
        ctx.beginPath();
        ctx.arc(0, 0, radius * 2.2, 0, Math.PI * 2);
        ctx.fill();

        ctx.strokeStyle = 'rgba(244, 250, 255, ' + alpha + ')';
        ctx.lineWidth = Math.max(1, radius * 0.13);
        ctx.beginPath();
        ctx.moveTo(-radius * 1.75, 0);
        ctx.lineTo(radius * 1.75, 0);
        ctx.moveTo(0, -radius * 1.75);
        ctx.lineTo(0, radius * 1.75);
        ctx.stroke();

        ctx.strokeStyle = 'rgba(216, 232, 220, ' + (alpha * 0.52) + ')';
        ctx.lineWidth = Math.max(0.8, radius * 0.08);
        ctx.beginPath();
        ctx.moveTo(-radius * 0.82, -radius * 0.82);
        ctx.lineTo(radius * 0.82, radius * 0.82);
        ctx.moveTo(radius * 0.82, -radius * 0.82);
        ctx.lineTo(-radius * 0.82, radius * 0.82);
        ctx.stroke();
        ctx.restore();
      }

      function drawCornerRail(pts, t, phaseOffset) {
        ctx.save();
        ctx.strokeStyle = 'rgba(182, 206, 228, 0.21)';
        ctx.lineWidth = 1.15;
        ctx.beginPath();
        ctx.moveTo(pts[0][0], pts[0][1]);
        for (var i = 1; i < pts.length; i++) {
          ctx.lineTo(pts[i][0], pts[i][1]);
        }
        ctx.stroke();

        // Traveling comet pulse
        var prog = ((t * 0.21 + phaseOffset) % 1 + 1) % 1;
        var totalSegs = pts.length - 1;
        var scaled = prog * totalSegs;
        var segIdx = Math.min(totalSegs - 1, Math.floor(scaled));
        var localT = scaled - segIdx;
        var p0 = pts[segIdx];
        var p1 = pts[segIdx + 1];
        var px = p0[0] + (p1[0] - p0[0]) * localT;
        var py = p0[1] + (p1[1] - p0[1]) * localT;
        var pulseAlpha = Math.sin(prog * Math.PI);

        if (pulseAlpha > 0.05) {
          var g = ctx.createRadialGradient(px, py, 0, px, py, 24);
          g.addColorStop(0, 'rgba(238, 248, 255, ' + (pulseAlpha * 0.85) + ')');
          g.addColorStop(0.5, 'rgba(157, 184, 210, ' + (pulseAlpha * 0.34) + ')');
          g.addColorStop(1, 'rgba(157, 184, 210, 0)');
          ctx.fillStyle = g;
          ctx.beginPath();
          ctx.arc(px, py, 24, 0, Math.PI * 2);
          ctx.fill();
        }

        var bend = pts[1];
        var glint = 0.38 + 0.44 * Math.sin(t * 1.45 + phaseOffset * 6.28);
        drawStarburst(bend[0], bend[1], 7, glint);
        ctx.restore();
      }

      /* -----------------------------------------------------------------------
         4A. SPACE-HUD BACKGROUND PASS (OBSIDIAN · ICE BLUE · PALE SAGE)
         ----------------------------------------------------------------------- */
      function renderSpaceHudBase(t) {
        ctx.fillStyle = '#020305';
        ctx.fillRect(0, 0, W, H);

        // Breathing 10-second mist cycle
        var breath = Math.sin(t * 0.628);
        var iceAlpha = 0.23 + 0.10 * breath;
        var sageAlpha = 0.21 - 0.08 * breath;

        // Top-right frosted ice-blue aura
        var trX = W * (0.86 + 0.03 * Math.cos(t * 0.24)) - pointer.x * 16;
        var trY = H * (0.14 + 0.03 * Math.sin(t * 0.28)) - pointer.y * 12;
        var trG = ctx.createRadialGradient(trX, trY, 10, trX, trY, Math.max(W, H) * 0.60);
        trG.addColorStop(0, 'rgba(157, 184, 210, ' + iceAlpha + ')');
        trG.addColorStop(0.45, 'rgba(110, 148, 184, ' + (iceAlpha * 0.34) + ')');
        trG.addColorStop(1, 'rgba(2, 3, 5, 0)');
        ctx.fillStyle = trG;
        ctx.fillRect(0, 0, W, H);

        // Bottom-left pale sage-white mist
        var blX = W * (0.14 + 0.03 * Math.sin(t * 0.21)) + pointer.x * 14;
        var blY = H * (0.86 + 0.03 * Math.cos(t * 0.26)) + pointer.y * 10;
        var blG = ctx.createRadialGradient(blX, blY, 10, blX, blY, Math.max(W, H) * 0.56);
        blG.addColorStop(0, 'rgba(216, 232, 220, ' + sageAlpha + ')');
        blG.addColorStop(0.48, 'rgba(156, 190, 174, ' + (sageAlpha * 0.30) + ')');
        blG.addColorStop(1, 'rgba(2, 3, 5, 0)');
        ctx.fillStyle = blG;
        ctx.fillRect(0, 0, W, H);

        // Twinkling starfield
        for (var i = 0; i < STARS.length; i++) {
          var s = STARS[i];
          var a = 0.14 + 0.50 * (0.5 + 0.5 * Math.sin(t * s.speed + s.phase));
          ctx.fillStyle = 'rgba(232, 242, 252, ' + a + ')';
          ctx.beginPath();
          ctx.arc(s.x * W, s.y * H, s.r, 0, Math.PI * 2);
          ctx.fill();
        }

        // 5 vertical light lanes in lower-center with alternating falling beams
        var laneCount = 5;
        var laneSpan = Math.min(W * 0.34, 420);
        var laneStartX = W * 0.5 - laneSpan * 0.5;
        var laneTop = H * 0.48;
        var laneBot = H * 0.99;

        for (var j = 0; j < laneCount; j++) {
          var lx = laneStartX + (laneSpan / (laneCount - 1)) * j;
          var lineG = ctx.createLinearGradient(lx, laneTop, lx, laneBot);
          lineG.addColorStop(0, 'rgba(157, 184, 210, 0)');
          lineG.addColorStop(0.35, 'rgba(157, 184, 210, 0.16)');
          lineG.addColorStop(1, 'rgba(216, 232, 220, 0.24)');
          ctx.strokeStyle = lineG;
          ctx.lineWidth = 1;
          ctx.beginPath();
          ctx.moveTo(lx, laneTop);
          ctx.lineTo(lx, laneBot);
          ctx.stroke();

          var spd = 0.25 + (j % 2) * 0.08;
          var bp = (t * spd + j * 0.37) % 1.35;
          if (bp <= 1.0) {
            var by = laneTop + (laneBot - laneTop) * bp;
            var bLen = H * 0.14;
            var bG = ctx.createLinearGradient(lx, by - bLen, lx, by);
            bG.addColorStop(0, 'rgba(235, 246, 255, 0)');
            bG.addColorStop(0.75, 'rgba(195, 224, 246, 0.55)');
            bG.addColorStop(1, 'rgba(255, 255, 255, 0.95)');
            ctx.strokeStyle = bG;
            ctx.lineWidth = 1.7;
            ctx.beginPath();
            ctx.moveTo(lx, Math.max(laneTop, by - bLen));
            ctx.lineTo(lx, by);
            ctx.stroke();
          }
        }

        // 4 corner angled HUD circuit rails
        var m = Math.min(W, H) * 0.05;
        var arm = Math.min(W, H) * 0.135;
        var diag = arm * 0.42;
        drawCornerRail([[m, m + arm], [m, m + diag], [m + diag, m], [m + arm * 1.4, m]], t, 0.0);
        drawCornerRail([[W - m - arm * 1.4, m], [W - m - diag, m], [W - m, m + diag], [W - m, m + arm]], t, 0.25);
        drawCornerRail([[m, H - m - arm], [m, H - m - diag], [m + diag, H - m], [m + arm * 1.4, H - m]], t, 0.5);
        drawCornerRail([[W - m - arm * 1.4, H - m], [W - m - diag, H - m], [W - m, H - m - diag], [W - m, H - m - arm]], t, 0.75);
      }

      /* -----------------------------------------------------------------------
         4B. LOWER-HALF INTERACTIVE FINANCE STAGE (HORIZON, WAVES, COINS, BILLS)
         ----------------------------------------------------------------------- */
      function renderFinanceHorizonAndWaves(t) {
        var horizonY = H * (W < 640 ? 0.67 : 0.635);

        // Luminous horizon dome glow (softened for clean transparency)
        var domeG = ctx.createRadialGradient(W * 0.5, horizonY + H * 0.14, 12, W * 0.5, horizonY + H * 0.16, W * 0.52);
        domeG.addColorStop(0, 'rgba(157, 184, 210, ' + (0.14 + wavePulse * 0.10).toFixed(3) + ')');
        domeG.addColorStop(0.45, 'rgba(216, 232, 220, ' + (0.04 + wavePulse * 0.05).toFixed(3) + ')');
        domeG.addColorStop(1, 'rgba(2, 3, 5, 0)');
        ctx.fillStyle = domeG;
        ctx.fillRect(0, horizonY - H * 0.15, W, H - horizonY + H * 0.15);

        // Perspective grid floor below horizon
        ctx.save();
        ctx.beginPath();
        ctx.rect(0, horizonY, W, H - horizonY);
        ctx.clip();

        var vanishX = W * 0.5 + pointer.x * 26;
        var vanishY = horizonY - H * 0.04;
        ctx.strokeStyle = 'rgba(157, 184, 210, ' + (0.045 + wavePulse * 0.05).toFixed(3) + ')';
        ctx.lineWidth = 1;

        // Perspective radial lines
        var cols = 14;
        for (var c = -cols; c <= cols; c++) {
          var bx = W * 0.5 + c * (W * 0.11);
          ctx.beginPath();
          ctx.moveTo(vanishX, vanishY);
          ctx.lineTo(bx, H + 40);
          ctx.stroke();
        }

        // Animated scrolling horizontal perspective lines
        var rows = 7;
        for (var r = 0; r < rows; r++) {
          var frac = ((r / rows) + (t * 0.085)) % 1;
          var py = horizonY + Math.pow(frac, 2.05) * (H - horizonY);
          var alpha = (0.02 + 0.065 * frac) + wavePulse * 0.06;
          ctx.strokeStyle = 'rgba(182, 208, 228, ' + alpha.toFixed(3) + ')';
          ctx.beginPath();
          ctx.moveTo(0, py);
          ctx.lineTo(W, py);
          ctx.stroke();
        }
        ctx.restore();

        // Ultra-transparent horizon arc line (softly illuminates on Sync tap)
        var arcG = ctx.createLinearGradient(W * 0.08, horizonY, W * 0.92, horizonY);
        arcG.addColorStop(0, 'rgba(157, 184, 210, 0)');
        arcG.addColorStop(0.3, 'rgba(157, 184, 210, ' + (0.05 + wavePulse * 0.18).toFixed(3) + ')');
        arcG.addColorStop(0.5, 'rgba(232, 244, 238, ' + (0.09 + wavePulse * 0.28).toFixed(3) + ')');
        arcG.addColorStop(0.7, 'rgba(157, 184, 210, ' + (0.05 + wavePulse * 0.18).toFixed(3) + ')');
        arcG.addColorStop(1, 'rgba(157, 184, 210, 0)');
        ctx.strokeStyle = arcG;
        ctx.lineWidth = 1.1;
        ctx.beginPath();
        ctx.moveTo(W * 0.06, horizonY + 10);
        ctx.quadraticCurveTo(W * 0.5, horizonY - 12, W * 0.94, horizonY + 10);
        ctx.stroke();

        // Translucent whisper-thin cashflow waves (near-transparent by default, gentle glow on tap)
        var sageStroke = (0.065 + wavePulse * 0.22).toFixed(3);
        var sageFill = (0.012 + wavePulse * 0.035).toFixed(3);
        var iceStroke = (0.060 + wavePulse * 0.20).toFixed(3);
        var iceFill = (0.010 + wavePulse * 0.030).toFixed(3);
        drawCashflowWave(t, horizonY + H * 0.11, 20, 0.0046, 0.95, 'rgba(216, 232, 220, ' + sageStroke + ')', 'rgba(216, 232, 220, ' + sageFill + ')');
        drawCashflowWave(t, horizonY + H * 0.15, 16, 0.0058, -0.72, 'rgba(157, 184, 210, ' + iceStroke + ')', 'rgba(157, 184, 210, ' + iceFill + ')');
      }

      function drawCashflowWave(t, baseY, amp, freq, speed, strokeCol, fillCol) {
        ctx.save();
        ctx.beginPath();
        var step = Math.max(12, Math.round(W / 72));
        for (var x = 0; x <= W + step; x += step) {
          var y = baseY
            + Math.sin(x * freq + t * speed) * amp
            + Math.cos(x * freq * 0.55 - t * speed * 0.7) * (amp * 0.45);
          if (x === 0) ctx.moveTo(x, y);
          else ctx.lineTo(x, y);
        }
        ctx.strokeStyle = strokeCol;
        ctx.lineWidth = 1.35;
        ctx.stroke();

        ctx.lineTo(W + step, H);
        ctx.lineTo(0, H);
        ctx.closePath();
        ctx.fillStyle = fillCol;
        ctx.fill();
        ctx.restore();
      }

      function getCoinPalette(theme) {
        if (theme === 'gold') {
          return {
            edgeA: '#7a6337',
            edgeB: '#e6cb8e',
            edgeC: '#634f2b',
            faceA: '#f4e0b1',
            faceB: '#bfa062',
            faceC: '#7b6335',
            rim: 'rgba(255, 244, 214, 0.78)',
            ink: '#2d2210',
            glow: 'rgba(236, 204, 134, 0.28)'
          };
        }
        if (theme === 'sage') {
          return {
            edgeA: '#3d544c',
            edgeB: '#c5dfd1',
            edgeC: '#293a35',
            faceA: '#d8e8dc',
            faceB: '#85a699',
            faceC: '#3e574f',
            rim: 'rgba(232, 248, 238, 0.72)',
            ink: '#0d1a16',
            glow: 'rgba(216, 232, 220, 0.25)'
          };
        }
        return {
          edgeA: '#4c5e70',
          edgeB: '#d6e5f3',
          edgeC: '#2c3947',
          faceA: '#e4eff9',
          faceB: '#9db8d2',
          faceC: '#556d84',
          rim: 'rgba(240, 248, 255, 0.76)',
          ink: '#101b27',
          glow: 'rgba(157, 184, 210, 0.26)'
        };
      }

      function renderCoinStacks(t, sf) {
        for (var i = 0; i < COIN_STACKS.length; i++) {
          var st = COIN_STACKS[i];
          var pal = getCoinPalette(st.theme);
          var cx = st.nx * W + pointer.x * 16;
          var baseY = st.ny * H + Math.sin(t * 1.15 + st.ph) * 4 * sf + pointer.y * 8;
          var rx = st.rx * sf;
          var ry = st.ry * sf;
          var thickness = 7.2 * sf;

          // Soft ground shadow
          var shG = ctx.createRadialGradient(cx, baseY + ry * 0.7, 4, cx, baseY + ry * 0.7, rx * 1.9);
          shG.addColorStop(0, pal.glow);
          shG.addColorStop(0.55, 'rgba(2, 4, 8, 0.55)');
          shG.addColorStop(1, 'rgba(2, 4, 8, 0)');
          ctx.fillStyle = shG;
          ctx.beginPath();
          ctx.ellipse(cx, baseY + ry * 0.7, rx * 1.9, ry * 1.6, 0, 0, Math.PI * 2);
          ctx.fill();

          // Draw coins bottom-to-top
          var topCy = baseY;
          for (var c = 0; c < st.count; c++) {
            var cy = baseY - c * (thickness * 0.92);
            topCy = cy;

            // Cylindrical metallic rim
            var sideG = ctx.createLinearGradient(cx - rx, cy, cx + rx, cy);
            sideG.addColorStop(0, pal.edgeC);
            sideG.addColorStop(0.28, pal.edgeB);
            sideG.addColorStop(0.62, pal.edgeA);
            sideG.addColorStop(0.88, pal.edgeB);
            sideG.addColorStop(1, pal.edgeC);

            ctx.fillStyle = sideG;
            ctx.beginPath();
            ctx.ellipse(cx, cy + thickness, rx, ry, 0, 0, Math.PI);
            ctx.lineTo(cx - rx, cy);
            ctx.ellipse(cx, cy, rx, ry, 0, Math.PI, 0, true);
            ctx.closePath();
            ctx.fill();

            // Subtle reeded coin edge ticks
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.14)';
            ctx.lineWidth = 0.8;
            ctx.beginPath();
            ctx.moveTo(cx - rx * 0.45, cy + ry * 0.85);
            ctx.lineTo(cx - rx * 0.45, cy + ry * 0.85 + thickness * 0.7);
            ctx.moveTo(cx + rx * 0.22, cy + ry * 0.95);
            ctx.lineTo(cx + rx * 0.22, cy + ry * 0.95 + thickness * 0.7);
            ctx.stroke();

            // Top face of each coin
            var topG = ctx.createLinearGradient(cx - rx, cy - ry, cx + rx, cy + ry);
            topG.addColorStop(0, pal.faceA);
            topG.addColorStop(0.55, pal.faceB);
            topG.addColorStop(1, pal.faceC);
            ctx.fillStyle = topG;
            ctx.beginPath();
            ctx.ellipse(cx, cy, rx, ry, 0, 0, Math.PI * 2);
            ctx.fill();

            ctx.strokeStyle = pal.rim;
            ctx.lineWidth = 1;
            ctx.stroke();
          }

          // Inner engraved ring on topmost coin
          ctx.save();
          ctx.strokeStyle = 'rgba(255, 255, 255, 0.36)';
          ctx.lineWidth = 1;
          ctx.beginPath();
          ctx.ellipse(cx, topCy, rx * 0.76, ry * 0.76, 0, 0, Math.PI * 2);
          ctx.stroke();

          if (st.heroMark) {
            ctx.translate(cx, topCy);
            ctx.scale(1, ry / rx);
            drawFintraceLogoCanvas(ctx, 0, 0, rx * 0.92, pal.ink);
          } else {
            ctx.fillStyle = pal.ink;
            ctx.font = '700 ' + Math.round(11 * sf) + 'px "JetBrains Mono", monospace';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText('Rp', cx, topCy);
          }
          ctx.restore();

          interactiveHits.push({
            x: cx,
            y: (baseY + topCy) * 0.5,
            r: Math.max(rx * 1.15, (baseY - topCy) * 0.55),
            val: st.val,
            gold: st.theme === 'gold'
          });
        }
      }

      function renderSpinningCoins(t, sf) {
        for (var i = 0; i < SPIN_COINS.length; i++) {
          var coin = SPIN_COINS[i];
          var pal = getCoinPalette(coin.theme);
          var cx = coin.nx * W + pointer.x * (22 + (i % 3) * 6);
          var cy = coin.ny * H + Math.sin(t * 1.35 + coin.ph) * 9 * sf + pointer.y * 12;
          var r = coin.r * sf;
          var angle = t * coin.spinSpd + coin.ph;
          var cosA = Math.cos(angle);
          var faceW = Math.max(2.6, Math.abs(cosA) * r);
          var edgeDepth = (1 - Math.abs(cosA)) * 7.5 * sf + 2.4 * sf;
          var edgeDir = Math.sin(angle) >= 0 ? 1 : -1;

          ctx.save();
          ctx.translate(cx, cy);
          ctx.rotate(Math.sin(t * 0.8 + coin.ph) * 0.14);

          // Soft ambient aura
          var aura = ctx.createRadialGradient(0, 0, r * 0.2, 0, 0, r * 1.75);
          aura.addColorStop(0, pal.glow);
          aura.addColorStop(1, 'rgba(2, 4, 8, 0)');
          ctx.fillStyle = aura;
          ctx.beginPath();
          ctx.arc(0, 0, r * 1.75, 0, Math.PI * 2);
          ctx.fill();

          // 3D extruded coin edge
          ctx.fillStyle = pal.edgeA;
          ctx.beginPath();
          ctx.ellipse(edgeDir * edgeDepth, 0, faceW, r, 0, 0, Math.PI * 2);
          ctx.fill();

          // Coin front metallic face
          var faceG = ctx.createLinearGradient(-faceW, -r, faceW, r);
          faceG.addColorStop(0, pal.faceA);
          faceG.addColorStop(0.5, pal.faceB);
          faceG.addColorStop(1, pal.faceC);
          ctx.fillStyle = faceG;
          ctx.beginPath();
          ctx.ellipse(0, 0, faceW, r, 0, 0, Math.PI * 2);
          ctx.fill();

          ctx.strokeStyle = pal.rim;
          ctx.lineWidth = 1.25;
          ctx.stroke();

          // Inner ring & symbol when facing viewer
          if (Math.abs(cosA) > 0.24) {
            ctx.save();
            ctx.scale(Math.abs(cosA), 1);
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.38)';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.arc(0, 0, r * 0.74, 0, Math.PI * 2);
            ctx.stroke();

            if (coin.symbol === 'F') {
              drawFintraceLogoCanvas(ctx, 0, 0, r * 0.9, pal.ink);
            } else {
              ctx.fillStyle = pal.ink;
              ctx.font = '700 ' + Math.round(r * 0.66) + 'px "JetBrains Mono", monospace';
              ctx.textAlign = 'center';
              ctx.textBaseline = 'middle';
              ctx.fillText(coin.symbol, 0, 1);
            }
            ctx.restore();
          }
          ctx.restore();

          interactiveHits.push({
            x: cx,
            y: cy,
            r: r * 1.25,
            val: coin.val,
            gold: coin.theme === 'gold'
          });
        }
      }

      function renderGlassBanknotes(t, sf) {
        for (var i = 0; i < BANKNOTES.length; i++) {
          var bill = BANKNOTES[i];
          var cx = bill.nx * W + pointer.x * (26 - i * 4);
          var cy = bill.ny * H + Math.sin(t * bill.bobSpd + bill.ph) * 10 * sf + pointer.y * 14;
          var bw = bill.w * sf;
          var bh = bill.h * sf;
          var rot = bill.rot + Math.sin(t * 0.65 + bill.ph) * 0.045;

          var borderCol = 'rgba(188, 214, 236, 0.40)';
          var fillA = 'rgba(157, 184, 210, 0.16)';
          var fillB = 'rgba(10, 16, 26, 0.72)';
          var accentCol = '#d8e8dc';

          if (bill.tone === 'crimson-ice') {
            borderCol = 'rgba(238, 178, 192, 0.42)';
            fillA = 'rgba(196, 118, 144, 0.17)';
            fillB = 'rgba(16, 12, 22, 0.74)';
            accentCol = '#f4cbd6';
          } else if (bill.tone === 'cobalt-ice') {
            borderCol = 'rgba(157, 196, 235, 0.45)';
            fillA = 'rgba(110, 164, 224, 0.18)';
            fillB = 'rgba(10, 16, 28, 0.74)';
            accentCol = '#cde3fa';
          } else {
            borderCol = 'rgba(198, 228, 210, 0.42)';
            fillA = 'rgba(148, 206, 178, 0.16)';
            fillB = 'rgba(9, 18, 18, 0.74)';
            accentCol = '#d8f0e2';
          }

          ctx.save();
          ctx.translate(cx, cy);
          ctx.rotate(rot);

          // Drop shadow
          ctx.shadowColor = 'rgba(0, 0, 0, 0.52)';
          ctx.shadowBlur = 22 * sf;
          ctx.shadowOffsetY = 10 * sf;

          // Smoked-glass bill body
          var g = ctx.createLinearGradient(-bw * 0.5, -bh * 0.5, bw * 0.5, bh * 0.5);
          g.addColorStop(0, fillA);
          g.addColorStop(1, fillB);
          drawRoundedRectPath(ctx, -bw * 0.5, -bh * 0.5, bw, bh, 10 * sf);
          ctx.fillStyle = g;
          ctx.fill();

          ctx.shadowColor = 'transparent';
          ctx.strokeStyle = borderCol;
          ctx.lineWidth = 1.15;
          ctx.stroke();

          // Inner fine security frame
          drawRoundedRectPath(ctx, -bw * 0.5 + 6 * sf, -bh * 0.5 + 6 * sf, bw - 12 * sf, bh - 12 * sf, 6 * sf);
          ctx.strokeStyle = 'rgba(255, 255, 255, 0.14)';
          ctx.lineWidth = 0.85;
          ctx.stroke();

          // Animated diagonal glass sheen sweep
          ctx.save();
          drawRoundedRectPath(ctx, -bw * 0.5, -bh * 0.5, bw, bh, 10 * sf);
          ctx.clip();
          var sheenX = (((t * 0.42 + bill.ph) % 2.4) - 0.7) * bw;
          var sheenG = ctx.createLinearGradient(sheenX - 24, -bh * 0.5, sheenX + 24, bh * 0.5);
          sheenG.addColorStop(0, 'rgba(255, 255, 255, 0)');
          sheenG.addColorStop(0.5, 'rgba(255, 255, 255, 0.16)');
          sheenG.addColorStop(1, 'rgba(255, 255, 255, 0)');
          ctx.fillStyle = sheenG;
          ctx.fillRect(-bw * 0.5, -bh * 0.5, bw, bh);
          ctx.restore();

          // Official Fintrace watermark on left side of bill
          drawFintraceLogoCanvas(ctx, -bw * 0.31, 0, bh * 0.44, 'rgba(255, 255, 255, 0.34)');

          // Tag & Denomination text
          ctx.textAlign = 'right';
          ctx.fillStyle = accentCol;
          ctx.font = '600 ' + Math.round(8.5 * sf) + 'px "JetBrains Mono", monospace';
          ctx.fillText(bill.tag, bw * 0.41, -bh * 0.14);

          ctx.fillStyle = '#ffffff';
          ctx.font = '700 ' + Math.round(14.5 * sf) + 'px "Inter", sans-serif';
          ctx.fillText(bill.denom, bw * 0.41, bh * 0.19);

          ctx.restore();

          interactiveHits.push({
            x: cx,
            y: cy,
            r: Math.max(bw, bh) * 0.42,
            val: bill.val,
            gold: bill.tone === 'crimson-ice'
          });
        }
      }

      function renderFloatingTxCards(t, sf) {
        if (W < 520) return;

        var cards = [
          {
            nx: 0.25,
            ny: 0.565,
            title: '+Rp 9.500.000',
            sub: 'BCA · Gaji · SPF/DKIM ✓',
            dot: '#72e3ad',
            ph: 0.6,
            val: '+Rp 9.500.000'
          },
          {
            nx: 0.75,
            ny: 0.565,
            title: '-Rp 54.000',
            sub: 'QRIS · Kopi · Gemini AI ✓',
            dot: '#9db8d2',
            ph: 2.3,
            val: 'Auto-Categorized ✓'
          }
        ];

        for (var i = 0; i < cards.length; i++) {
          var c = cards[i];
          var cw = 186 * sf;
          var ch = 48 * sf;
          var cx = c.nx * W + pointer.x * 14;
          var cy = c.ny * H + Math.sin(t * 0.95 + c.ph) * 6 * sf + pointer.y * 8;

          ctx.save();
          ctx.translate(cx, cy);

          drawRoundedRectPath(ctx, -cw * 0.5, -ch * 0.5, cw, ch, 11 * sf);
          ctx.fillStyle = 'rgba(8, 13, 21, 0.72)';
          ctx.fill();
          ctx.strokeStyle = 'rgba(188, 214, 236, 0.24)';
          ctx.lineWidth = 1;
          ctx.stroke();

          // Status dot
          ctx.fillStyle = c.dot;
          ctx.beginPath();
          ctx.arc(-cw * 0.5 + 16 * sf, 0, 4 * sf, 0, Math.PI * 2);
          ctx.fill();

          // Text
          ctx.textAlign = 'left';
          ctx.fillStyle = '#ffffff';
          ctx.font = '600 ' + Math.round(12 * sf) + 'px "Inter", sans-serif';
          ctx.fillText(c.title, -cw * 0.5 + 29 * sf, -4 * sf);

          ctx.fillStyle = 'rgba(214, 228, 240, 0.66)';
          ctx.font = '500 ' + Math.round(8.6 * sf) + 'px "JetBrains Mono", monospace';
          ctx.fillText(c.sub, -cw * 0.5 + 29 * sf, 11 * sf);

          ctx.restore();

          interactiveHits.push({
            x: cx,
            y: cy,
            r: cw * 0.42,
            val: c.val,
            gold: i === 0
          });
        }
      }

      function renderRisingParticlesAndBursts(t, dt) {
        // Ambient rising sparkles in lower finance area
        for (var i = 0; i < RISERS.length; i++) {
          var p = RISERS[i];
          p.y -= p.speed * dt;
          if (p.y < 0.50) {
            p.y = 0.99;
            p.x = ((p.x * 100 + 23) % 94 + 3) / 100;
          }
          var fade = Math.sin(((p.y - 0.50) / 0.49) * Math.PI);
          var px = p.x * W + Math.sin(t * 1.2 + p.phase) * 10;
          var py = p.y * H;
          ctx.fillStyle = p.gold
            ? 'rgba(240, 212, 146, ' + (fade * 0.45).toFixed(3) + ')'
            : 'rgba(190, 220, 242, ' + (fade * 0.42).toFixed(3) + ')';
          ctx.beginPath();
          ctx.arc(px, py, p.r, 0, Math.PI * 2);
          ctx.fill();
        }

        // Click/tap particle bursts
        for (var b = bursts.length - 1; b >= 0; b--) {
          var bp = bursts[b];
          bp.x += bp.vx * dt;
          bp.y += bp.vy * dt;
          bp.vy += 190 * dt;
          bp.life -= dt;
          if (bp.life <= 0) {
            bursts.splice(b, 1);
            continue;
          }
          var al = bp.life / bp.maxLife;
          ctx.fillStyle = bp.gold
            ? 'rgba(246, 222, 160, ' + al.toFixed(3) + ')'
            : 'rgba(216, 238, 228, ' + al.toFixed(3) + ')';
          ctx.beginPath();
          ctx.arc(bp.x, bp.y, bp.r * al, 0, Math.PI * 2);
          ctx.fill();
        }

        // Floating +Rp / Synced ✓ feedback labels
        for (var f = floatLabels.length - 1; f >= 0; f--) {
          var fl = floatLabels[f];
          fl.y -= 42 * dt;
          fl.life -= dt;
          if (fl.life <= 0) {
            floatLabels.splice(f, 1);
            continue;
          }
          var la = Math.min(1, (fl.life / fl.maxLife) * 1.4);
          ctx.save();
          ctx.font = '600 12.5px "JetBrains Mono", monospace';
          ctx.textAlign = 'center';
          ctx.fillStyle = fl.gold
            ? 'rgba(248, 226, 168, ' + la.toFixed(3) + ')'
            : 'rgba(216, 240, 228, ' + la.toFixed(3) + ')';
          ctx.shadowColor = 'rgba(0, 0, 0, 0.85)';
          ctx.shadowBlur = 10;
          ctx.fillText(fl.text, fl.x, fl.y);
          ctx.restore();
        }
      }

      function spawnBurst(x, y, label, isGold) {
        wavePulse = 1.0;
        for (var i = 0; i < 16; i++) {
          var ang = (Math.PI * 2 * i) / 16 + Math.random() * 0.3;
          var spd = 55 + Math.random() * 115;
          bursts.push({
            x: x,
            y: y,
            vx: Math.cos(ang) * spd,
            vy: Math.sin(ang) * spd - 45,
            r: 1.8 + Math.random() * 2.2,
            life: 0.55 + Math.random() * 0.25,
            maxLife: 0.8,
            gold: isGold
          });
        }
        floatLabels.push({
          x: x,
          y: y - 10,
          text: label,
          life: 1.05,
          maxLife: 1.05,
          gold: isGold
        });
      }

      /* -----------------------------------------------------------------------
         4C. INTERACTIVE POINTER PARALLAX & CLICK / TAP SYNC TRIGGER
         ----------------------------------------------------------------------- */
      window.addEventListener('pointermove', function (e) {
        pointer.tx = (e.clientX / Math.max(W, 1) - 0.5) * 2;
        pointer.ty = (e.clientY / Math.max(H, 1) - 0.5) * 2;

        var over = false;
        for (var i = 0; i < interactiveHits.length; i++) {
          var h = interactiveHits[i];
          var dx = e.clientX - h.x;
          var dy = e.clientY - h.y;
          if (dx * dx + dy * dy <= h.r * h.r) {
            over = true;
            break;
          }
        }
        canvas.style.cursor = over ? 'pointer' : (e.clientY > H * 0.58 ? 'crosshair' : 'default');
      }, { passive: true });

      canvas.addEventListener('pointerdown', function (e) {
        if (downloadModal.classList.contains('open')) return;
        var rect = canvas.getBoundingClientRect();
        var x = e.clientX - rect.left;
        var y = e.clientY - rect.top;

        for (var i = interactiveHits.length - 1; i >= 0; i--) {
          var h = interactiveHits[i];
          var dx = x - h.x;
          var dy = y - h.y;
          if (dx * dx + dy * dy <= h.r * h.r) {
            spawnBurst(x, y, h.val, h.gold);
            playCoinChime(h.gold ? 880 : 660);
            return;
          }
        }

        // Clicking anywhere on the lower transparent finance wave triggers Synced ✓
        if (y > H * 0.56) {
          spawnBurst(x, y, 'Synced ✓', false);
          playCoinChime(580);
        }
      });

      var lastTime = performance.now();
      function animate(now) {
        requestAnimationFrame(animate);
        var dt = Math.min(0.05, Math.max(0.001, (now - lastTime) / 1000));
        lastTime = now;
        var t = now * 0.001;

        pointer.x += (pointer.tx - pointer.x) * Math.min(1, dt * 5);
        pointer.y += (pointer.ty - pointer.y) * Math.min(1, dt * 5);
        wavePulse = Math.max(0, wavePulse - dt * 1.4);
        interactiveHits.length = 0;
        var scaleFactor = Math.max(0.68, Math.min(1.12, Math.min(W / 1360, H / 760)));

        renderSpaceHudBase(t);
        renderFinanceHorizonAndWaves(t);
        renderCoinStacks(t, scaleFactor);
        renderSpinningCoins(t, scaleFactor);
        renderGlassBanknotes(t, scaleFactor);
        renderFloatingTxCards(t, scaleFactor);
        renderRisingParticlesAndBursts(t, dt);
      }

      window.addEventListener('resize', resizeCanvas);

      window.onload = function () {
        resizeCanvas();
        lastTime = performance.now();
        requestAnimationFrame(animate);
      };
    })();
  </script>
</body>
</html>