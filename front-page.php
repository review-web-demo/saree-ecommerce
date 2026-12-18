<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PrashalTech — Handwoven Indian Sarees</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Archivo:ital,wdth,wght@0,62..125,400..900;1,62..125,700..900&family=Cormorant+Garamond:ital,wght@0,300;0,500;1,300&family=Manrope:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    @property --lx { syntax: '<length>'; inherits: true; initial-value: 50vw; }
    @property --ly { syntax: '<length>'; inherits: true; initial-value: 50vh; }
    @property --lw { syntax: '<length>'; inherits: true; initial-value: 420px; }
    @property --lh { syntax: '<length>'; inherits: true; initial-value: 420px; }
    @property --wd { syntax: '<number>'; inherits: true; initial-value: 0.3; }

    :root {
      --cream: #efece6;
      --cream-card: #f7f4ee;
      --ink: #25231f;
      --mute: #7d776d;
      --leaf: #1f3a2b;
      --brass: #b89a63;
      --crimson: #8f1d27;
      --night: #0d0c0a;
      --curtain: #070707;
      --dark-text: #f4efe6;
      --dark-eyebrow: #cdbf9f;
      --font-display: 'Cormorant Garamond', Georgia, serif;
      --font-ui: 'Manrope', system-ui, sans-serif;
      --font-rack: 'Archivo', system-ui, sans-serif;
    }

    *, *::before, *::after {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html, body {
      background-color: var(--cream);
      color: var(--ink);
      font-family: var(--font-ui);
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      overflow-x: clip;
    }

    :focus-visible {
      outline: 2px solid var(--brass);
      outline-offset: 3px;
    }

    /* Intro Curtain */
    .curtain {
      position: fixed;
      inset: 0;
      z-index: 200;
      background-color: var(--curtain);
      pointer-events: none;
      will-change: transform;
    }

    /* Global Fixed Navigation */
    .site-nav {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 120;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 18px 36px;
      color: var(--ink);
      font-size: 13px;
      font-weight: 500;
      letter-spacing: 0.04em;
      transition: color 0.35s ease, background-color 0.35s ease, backdrop-filter 0.35s ease;
    }

    .site-nav.is-scrolled-light {
      background: rgba(239, 236, 230, 0.85);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(37, 35, 31, 0.08);
    }

    .site-nav.is-dark {
      color: var(--dark-text);
      text-shadow: 0 1px 10px rgba(0, 0, 0, 0.55);
      background: transparent;
      backdrop-filter: none;
      border-bottom-color: transparent;
    }

    .nav-brand {
      font-family: var(--font-display);
      font-weight: 500;
      font-size: 23px;
      letter-spacing: 0.18em;
      text-decoration: none;
      color: inherit;
      flex-shrink: 0;
      text-transform: uppercase;
    }

    .nav-links {
      display: flex;
      align-items: center;
      justify-content: space-evenly;
      flex: 1;
      max-width: 720px;
      margin: 0 auto;
      padding: 0 24px;
    }

    .nav-links a {
      text-decoration: none;
      color: inherit;
      padding: 4px 8px;
      opacity: 0.85;
      transition: opacity 0.2s ease;
    }

    .nav-links a:hover { opacity: 1; }

    .nav-actions {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-shrink: 0;
    }

    .pill-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      height: 36px;
      padding: 0 16px;
      border-radius: 999px;
      border: 1px solid currentColor;
      background: rgba(255, 255, 255, 0.08);
      backdrop-filter: blur(10px);
      font: inherit;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.04em;
      color: inherit;
      cursor: pointer;
      transition: background-color 0.22s ease, color 0.22s ease;
    }

    .pill-btn:hover {
      background: var(--ink);
      color: var(--cream);
      border-color: var(--ink);
    }

    .site-nav.is-dark .pill-btn {
      background: rgba(10, 10, 12, 0.38);
      border-color: rgba(244, 239, 230, 0.55);
    }

    .site-nav.is-dark .pill-btn:hover {
      background: var(--dark-text);
      color: var(--night);
      border-color: var(--dark-text);
    }

    .bag-count {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 18px;
      height: 18px;
      padding: 0 5px;
      border-radius: 999px;
      background: var(--brass);
      color: var(--night);
      font-size: 11px;
      font-weight: 700;
    }

    /* =======================================================
       SECTION 1: NIRA-STYLE SCROLL STORYTELLING
       ======================================================= */
    .story-track { position: relative; height: 480vh; }

    .story-viewport {
      position: sticky;
      top: 0;
      width: 100%;
      height: 100vh;
      overflow: hidden;
    }

    .stage {
      position: absolute;
      left: 50%;
      top: 50%;
      transform: translate(-50%, -50%);
      width: max(100vw, calc(100vh * 1.791));
      aspect-ratio: 1456 / 813;
      container-type: size;
      background-color: var(--cream);
      overflow: hidden;
    }

    .layer { position: absolute; inset: 0; pointer-events: none; }
    .layer > img { display: block; width: 100%; height: 100%; object-fit: cover; user-select: none; }

    .layer-courtyard { z-index: 1; }
    .layer-courtyard > img { transform-origin: top center; transform: scale(1.08); }

    .layer-watermark {
      z-index: 3;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      padding-top: 11cqh;
      user-select: none;
    }

    .watermark-text {
      font-family: var(--font-display);
      font-weight: 300;
      font-size: 17cqh;
      line-height: 0.9;
      letter-spacing: 0.14em;
      color: rgba(45, 38, 30, 0.14);
      display: flex;
      text-transform: uppercase;
    }

    .watermark-letter { display: inline-block; opacity: 0; will-change: transform, opacity; }

    .layer-badges { z-index: 4; }
    .craft-badge {
      position: absolute;
      width: 15cqh;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      transform: translate(-50%, -50%) scale(0);
      opacity: 0;
    }
    .craft-badge img {
      width: 9.5cqh;
      height: 9.5cqh;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 1cqh;
      box-shadow: 0 0.8cqh 2cqh rgba(37, 35, 31, 0.16);
      border: 0.25cqh solid rgba(184, 154, 99, 0.5);
    }
    .craft-name { font-size: 1.6cqh; font-weight: 600; color: var(--ink); }
    .craft-line { font-size: 1.3cqh; color: var(--mute); margin-top: 0.25cqh; }

    .layer-reviews { z-index: 5; }
    .reviews-col {
      position: absolute;
      left: 11.5cqw;
      top: 21cqh;
      width: 28cqw;
      display: flex;
      flex-direction: column;
      gap: 4.5cqh;
    }
    .review-card { display: flex; align-items: flex-start; gap: 1.8cqh; opacity: 0; }
    .review-initial {
      width: 5.2cqh; height: 5.2cqh; border-radius: 50%; flex-shrink: 0;
      display: flex; align-items: center; justify-content: center;
      color: var(--dark-text); font-family: var(--font-display); font-weight: 300; font-size: 2.6cqh;
    }
    .review-title { font-size: 1.65cqh; font-weight: 600; color: var(--ink); }
    .review-author { font-size: 1.3cqh; font-weight: 500; color: var(--mute); }
    .review-quote { font-size: 1.45cqh; line-height: 1.45; color: var(--ink); margin-top: 0.35cqh; }

    .layer-boutique { z-index: 6; background-color: var(--night); clip-path: inset(100% 0 0 0); }
    .layer-boutique::after {
      content: ""; position: absolute; inset: 0;
      background: linear-gradient(to bottom, rgba(0, 0, 0, 0.5) 0%, rgba(0, 0, 0, 0.05) 58%);
    }

    .layer-final { z-index: 7; display: flex; flex-direction: column; align-items: center; padding-top: 10cqh; text-align: center; pointer-events: auto; }
    .final-copy { display: flex; flex-direction: column; align-items: center; opacity: 0; }
    .final-eyebrow { font-size: 1.35cqh; font-weight: 500; text-transform: uppercase; letter-spacing: 0.24em; color: var(--dark-eyebrow); margin-bottom: 1.6cqh; }
    .final-heading { font-family: var(--font-display); font-weight: 300; font-size: 7.4cqh; line-height: 1.02; color: var(--dark-text); margin-bottom: 3cqh; }
    .final-heading em { font-style: italic; }
    .final-pill {
      display: inline-flex; align-items: center; justify-content: center;
      height: 5.4cqh; padding: 0 3.6cqh; border-radius: 999px;
      background-color: var(--dark-text); color: var(--ink);
      font-family: var(--font-ui); font-size: 1.55cqh; font-weight: 600; letter-spacing: 0.04em;
      border: none; cursor: pointer; transition: background-color 0.25s ease, transform 0.25s ease;
    }
    .final-pill:hover { background-color: var(--dark-eyebrow); transform: translateY(-1px); }

    .contact-shadow {
      position: absolute; z-index: 8;
      left: calc(var(--sx, 0.5) * 100%); top: calc(var(--sy, 0.82) * 100%);
      width: calc(var(--sh, 0.52) * 48cqh); height: 1.8cqh;
      transform: translate(-50%, -50%);
      background: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.48) 0%, rgba(0, 0, 0, 0) 72%);
      pointer-events: none; opacity: 0;
    }

    .hero-saree {
      position: absolute; z-index: 9;
      left: calc(var(--sx, 0.5) * 100%); top: calc(var(--sy, 0.42) * 100%);
      height: calc(var(--sh, 0.52) * 100cqh);
      aspect-ratio: 3 / 4; transform: translate(-50%, -100%);
      border-radius: 999px 999px 1.6cqh 1.6cqh;
      overflow: hidden;
      border: 0.28cqh solid rgba(205, 191, 159, 0.6);
      box-shadow: 0 2.4cqh 4.8cqh rgba(0, 0, 0, 0.36);
      pointer-events: none; opacity: 0;
    }
    .hero-saree img { display: block; width: 100%; height: 100%; object-fit: cover; object-position: center top; }

    .story-footer {
      position: absolute; bottom: 0; left: 0; right: 0; z-index: 20;
      display: flex; align-items: center; justify-content: space-between;
      padding: 20px 36px; color: var(--ink); font-size: 12px; font-weight: 500;
      letter-spacing: 0.05em; pointer-events: none; transition: color 0.35s ease;
    }
    .story-footer.is-dark { color: var(--dark-text); }

    /* =======================================================
       SECTION 2: INTERACTIVE SHOWROOM RAIL
       ======================================================= */
    .showroom-section {
      position: relative; width: 100%; height: 100vh; min-height: 680px;
      background-color: #141312; overflow: hidden; color: #f6f1e8;
      user-select: none; touch-action: pan-y;
    }

    .sr-wall { position: absolute; inset: 0 0 40px 0; background: url('<?php echo esc_url( get_template_directory_uri() ); ?>/img/wall.webp') center bottom / cover no-repeat; pointer-events: none; }
    .sr-darkness {
      position: absolute; inset: 0 0 40px 0; background: rgba(9, 8, 8, 0.82); pointer-events: none;
      transition: --lx 0.9s cubic-bezier(0.65,0,0.25,1), --ly 0.9s cubic-bezier(0.65,0,0.25,1),
                  --lw 0.9s cubic-bezier(0.65,0,0.25,1), --lh 0.9s cubic-bezier(0.65,0,0.25,1),
                  --wd 0.9s cubic-bezier(0.65,0,0.25,1);
      -webkit-mask-image:
        radial-gradient(ellipse var(--lw) var(--lh) at var(--lx) var(--ly), rgba(0,0,0,0) 0%, rgba(0,0,0,0.05) 28%, rgba(0,0,0,0.28) 52%, rgba(0,0,0,0.66) 76%, rgba(0,0,0,1) 100%),
        radial-gradient(ellipse var(--ww, 760px) var(--wh, 460px) at 50% var(--wy, 42%), rgba(0,0,0,var(--wd)) 0%, rgba(0,0,0,calc(var(--wd)*0.5 + 0.5)) 60%, rgba(0,0,0,1) 100%);
      -webkit-mask-composite: source-in;
      mask-image:
        radial-gradient(ellipse var(--lw) var(--lh) at var(--lx) var(--ly), rgba(0,0,0,0) 0%, rgba(0,0,0,0.05) 28%, rgba(0,0,0,0.28) 52%, rgba(0,0,0,0.66) 76%, rgba(0,0,0,1) 100%),
        radial-gradient(ellipse var(--ww, 760px) var(--wh, 460px) at 50% var(--wy, 42%), rgba(0,0,0,var(--wd)) 0%, rgba(0,0,0,calc(var(--wd)*0.5 + 0.5)) 60%, rgba(0,0,0,1) 100%);
      mask-composite: intersect;
    }
    .sr-keylight {
      position: absolute; inset: 0 0 40px 0; pointer-events: none; mix-blend-mode: soft-light;
      background: radial-gradient(ellipse calc(var(--lw)*0.9) calc(var(--lh)*0.9) at var(--lx) var(--ly), rgba(255,212,150,0.72) 0%, transparent 75%);
    }
    .sr-beam-wrap { position: absolute; inset: 0 0 40px 0; pointer-events: none; filter: blur(18px); mix-blend-mode: screen; }
    .sr-beam {
      position: absolute; top: -60px; left: var(--lx); width: var(--lw); height: calc(var(--ly) + 60px);
      transform: translateX(-50%); clip-path: polygon(43% 0, 57% 0, 100% 100%, 0 100%);
      background: linear-gradient(to bottom, rgba(255,236,200,0.34), transparent);
    }
    .sr-dust { position: absolute; inset: 0 0 40px 0; pointer-events: none; mix-blend-mode: screen; }
    .sr-vignette {
      position: absolute; inset: 0 0 40px 0; z-index: 40; pointer-events: none;
      background: linear-gradient(to bottom, rgba(8,7,6,0.6) 0%, transparent 18%),
                  linear-gradient(to top, rgba(8,7,6,0.7) 0%, transparent 16%),
                  radial-gradient(ellipse 80% 80% at 50% 50%, transparent 55%, rgba(6,5,5,0.65) 100%);
    }

    .sr-top-bar {
      position: absolute; top: 72px; left: 36px; right: 36px; z-index: 50;
      display: flex; align-items: center; justify-content: space-between; pointer-events: none;
    }
    .sr-label {
      font-family: var(--font-rack); font-size: 12px; font-weight: 700; letter-spacing: 0.14em;
      text-transform: uppercase; color: var(--dark-eyebrow); transition: opacity 0.35s ease;
    }
    .sr-close-btn { pointer-events: auto; opacity: 0; visibility: hidden; transform: translateY(-6px); transition: all 0.3s ease; }
    .showroom-section.is-detail .sr-close-btn { opacity: 1; visibility: visible; transform: translateY(0); }
    .showroom-section.is-detail .sr-label { opacity: 0; }

    .sr-rail {
      position: absolute; left: 50%; transform: translateX(-50%); height: 10px; z-index: 35; border-radius: 999px;
      background: linear-gradient(to bottom, #ffffff 0%, #c4c8cd 35%, #8b9097 70%, #d8dbdf 100%);
      box-shadow: 0 6px 14px rgba(0,0,0,0.65); pointer-events: none;
      transition: opacity 0.45s ease, transform 0.55s cubic-bezier(0.65,0,0.25,1);
    }
    .sr-rail::before, .sr-rail::after {
      content: ""; position: absolute; top: 50%; width: 12px; height: 22px; transform: translateY(-50%);
      border-radius: 4px; background: linear-gradient(to right, #e5e8ec, #7a7f87); box-shadow: 0 4px 10px rgba(0,0,0,0.6);
    }
    .sr-rail::before { left: -6px; }
    .sr-rail::after { right: -6px; }
    .showroom-section.is-detail .sr-rail { opacity: 0; transform: translate(-50%, -28px); }

    .sr-stage { position: absolute; inset: 0 0 40px 0; z-index: 25; }
    .rack-item {
      position: absolute; top: 0; left: 0; transform-origin: top center; cursor: pointer;
      transition: transform 0.55s cubic-bezier(0.65,0,0.25,1), filter 0.7s cubic-bezier(0.65,0,0.25,1), opacity 0.7s cubic-bezier(0.65,0,0.25,1);
    }
    .showroom-section.is-transitioning .rack-item {
      transition: transform 0.95s cubic-bezier(0.65,0,0.25,1), filter 0.95s cubic-bezier(0.65,0,0.25,1), opacity 0.95s cubic-bezier(0.65,0,0.25,1);
    }
    .rack-item.no-anim { transition: none !important; }
    .rack-persp { position: relative; width: 100%; height: 100%; perspective: 1800px; }
    .face-side, .face-front-wrap {
      position: absolute; top: 0; left: 50%; height: 100%;
      transform-origin: center center; backface-visibility: hidden;
      display: flex; justify-content: center; align-items: flex-start;
    }
    .face-side { transform: translateX(-50%) rotateY(0deg); transition: transform 0.22s ease-in; }
    .face-front-wrap { transform: translateX(-50%) rotateY(90deg); transition: transform 0.36s ease-out 0.18s; transform-origin: 50% 0%; }
    .rack-item.is-flipped .face-side { transform: translateX(-50%) rotateY(-90deg); transition: transform 0.22s ease-in; }
    .rack-item.is-flipped .face-front-wrap { transform: translateX(-50%) rotateY(0deg); transition: transform 0.36s ease-out 0.2s; }
    .rack-item img {
      display: block; height: 100%; width: auto; max-width: none;
      filter: drop-shadow(0 36px 26px rgba(0,0,0,0.58)) drop-shadow(0 4px 4px rgba(0,0,0,0.32));
      pointer-events: none;
    }
    .face-front-next { position: absolute; top: 0; left: 50%; transform: translateX(-50%); opacity: 0; }
    .face-model-card {
      position: absolute; top: 0; left: 50%; transform: translateX(-50%);
      height: 100%; aspect-ratio: 3 / 4; border-radius: 12px; overflow: hidden;
      box-shadow: 0 28px 50px rgba(0,0,0,0.65); border: 1px solid rgba(244,239,230,0.22);
      opacity: 0; pointer-events: none; transition: opacity 0.35s ease;
    }
    .face-model-card.is-visible { opacity: 1; }
    .face-model-card img { width: 100%; height: 100%; object-fit: cover; filter: none; }

    @keyframes shoveSwing {
      0%   { transform: translateX(-50%) rotateY(0deg); }
      9%   { transform: translateX(calc(-50% - 20px)) rotate(9.5deg) skewX(-4deg); filter: blur(1.6px) brightness(1.18); }
      29%  { transform: translateX(calc(-50% + 7px)) rotate(-5.5deg) skewX(1.5deg); filter: none; }
      47%  { transform: translateX(calc(-50% - 3px)) rotate(3deg); }
      65%  { transform: translateX(-50%) rotate(-1.4deg); }
      83%  { transform: translateX(-50%) rotate(0.55deg); }
      100% { transform: translateX(-50%) rotate(0deg); }
    }
    .face-front-wrap.is-shoving { animation: shoveSwing 1.05s cubic-bezier(0.35, 0, 0.25, 1) forwards; }

    .sr-rack-caption {
      position: absolute; left: 50%; transform: translateX(-50%); z-index: 45;
      text-align: center; display: flex; flex-direction: column; align-items: center; gap: 14px;
      transition: opacity 0.35s ease, transform 0.35s ease;
    }
    .showroom-section.is-detail .sr-rack-caption { opacity: 0; pointer-events: none; transform: translate(-50%, 10px); }
    .sr-caption-text { font-size: 14px; font-weight: 500; letter-spacing: 0.03em; color: #f6f1e8; text-shadow: 0 2px 12px rgba(0,0,0,0.8); }

    .sr-tags { position: absolute; z-index: 48; display: flex; gap: 9px; align-items: flex-start; pointer-events: none; opacity: 0; transition: opacity 0.3s ease; }
    .showroom-section.is-detail .sr-tags { opacity: 1; pointer-events: auto; }
    .hang-tag { position: relative; display: flex; flex-direction: column; align-items: center; background: none; border: none; cursor: pointer; padding: 0; transform-origin: top center; opacity: 0; transition: transform 0.25s ease; }
    .hang-tag:hover { transform: rotate(-6deg); }
    .hang-tag-string { width: 1.5px; background: rgba(244,239,230,0.65); }
    .hang-tag-body {
      position: relative; width: 36px; min-height: 96px; padding: 18px 0 12px;
      clip-path: polygon(24% 0, 76% 0, 100% 12%, 100% 100%, 0 100%, 0 12%);
      display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 20px rgba(0,0,0,0.5);
    }
    .hang-tag-body::before { content: ""; position: absolute; top: 6px; left: 50%; width: 6px; height: 6px; transform: translateX(-50%); border-radius: 50%; background: #141312; }
    .hang-tag-label { writing-mode: vertical-rl; text-orientation: mixed; font-family: var(--font-rack); font-size: 12px; font-weight: 800; letter-spacing: 0.08em; text-transform: uppercase; }
    .hang-tag-active-bar { width: 22px; height: 3px; border-radius: 2px; background: var(--dark-text); margin-top: 6px; opacity: 0; transition: opacity 0.2s ease; }
    .hang-tag.is-active .hang-tag-active-bar { opacity: 1; }

    @keyframes tagPendulum {
      0%   { opacity: 0; transform: translateY(-26px) rotate(6deg); }
      25%  { opacity: 1; transform: translateY(0) rotate(-3.5deg); }
      55%  { opacity: 1; transform: translateY(0) rotate(1.5deg); }
      100% { opacity: 1; transform: translateY(0) rotate(0deg); }
    }
    .hang-tag.is-dropping { animation: tagPendulum 0.95s cubic-bezier(0.25,0.8,0.35,1) forwards; }

    @keyframes tagFlick { 0%{transform:rotate(0)} 20%{transform:rotate(-14deg)} 50%{transform:rotate(8deg)} 75%{transform:rotate(-3deg)} 100%{transform:rotate(0)} }
    .hang-tag.is-flicking { animation: tagFlick 0.8s ease-out; }

    .sr-detail-info {
      position: absolute; left: 50%; transform: translateX(-50%) translateY(14px); z-index: 48;
      width: min(580px, 92vw); display: flex; flex-direction: column; align-items: center; text-align: center;
      gap: 10px; opacity: 0; pointer-events: none; transition: opacity 0.4s ease, transform 0.4s ease;
    }
    .showroom-section.is-detail .sr-detail-info.is-visible { opacity: 1; pointer-events: auto; transform: translateX(-50%) translateY(0); }
    .detail-title { font-family: var(--font-rack); font-size: clamp(20px, 2.5vw, 30px); font-weight: 850; font-stretch: 115%; text-transform: uppercase; letter-spacing: 0.04em; text-shadow: 0 2px 14px rgba(0,0,0,0.8); }
    .detail-meta { font-size: 14px; font-weight: 600; color: var(--dark-eyebrow); }
    .detail-controls-row { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 10px; margin-top: 2px; }
    .seg-pill { display: inline-flex; border-radius: 999px; border: 1px solid rgba(246,241,232,0.35); background: rgba(10,10,12,0.45); padding: 3px; }
    .seg-btn { background: none; border: none; color: rgba(246,241,232,0.72); font-family: var(--font-rack); font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; padding: 6px 12px; border-radius: 999px; cursor: pointer; }
    .seg-btn.is-active { background: var(--dark-text); color: var(--night); }

    .size-chips { display: flex; gap: 6px; flex-wrap: wrap; justify-content: center; }
    .size-chips.is-shaking { animation: shakeRow 0.38s ease; }
    @keyframes shakeRow { 0%,100%{transform:translateX(0)} 25%{transform:translateX(-6px)} 50%{transform:translateX(6px)} 75%{transform:translateX(-4px)} }
    .size-chip {
      min-width: 44px; height: 36px; padding: 0 10px; border-radius: 8px;
      border: 1px solid rgba(246,241,232,0.35); background: rgba(10,10,12,0.45); color: var(--dark-text);
      font-family: var(--font-rack); font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.18s ease;
    }
    .size-chip.is-selected { background: var(--dark-text); color: var(--night); border-color: var(--dark-text); }
    .size-chip:disabled { opacity: 0.4; border-style: dashed; text-decoration: line-through; cursor: not-allowed; }

    .add-bag-btn {
      height: 44px; padding: 0 28px; border-radius: 999px; border: none;
      background: var(--crimson); color: #fff; font-family: var(--font-rack); font-size: 13px; font-weight: 800;
      letter-spacing: 0.08em; text-transform: uppercase; cursor: pointer;
      box-shadow: 0 8px 20px rgba(143,29,39,0.45); transition: transform 0.18s ease, background-color 0.2s ease;
    }
    .add-bag-btn:hover { background: #ab2430; transform: translateY(-1px); }
    .detail-hint { font-size: 12px; min-height: 16px; color: rgba(246,241,232,0.72); }
    .detail-hint.is-error { color: #ff8e8e; font-weight: 600; }

    .sr-arrow {
      position: absolute; z-index: 49; width: 46px; height: 46px; border-radius: 50%;
      border: 1px solid rgba(246,241,232,0.45); background: rgba(10,10,12,0.45); backdrop-filter: blur(8px);
      color: var(--dark-text); font-size: 18px; cursor: pointer; display: flex; align-items: center; justify-content: center;
      opacity: 0; pointer-events: none; transition: opacity 0.3s ease, background-color 0.2s ease;
    }
    .sr-arrow:hover { background: var(--dark-text); color: var(--night); }
    .showroom-section.is-detail .sr-arrow { opacity: 1; pointer-events: auto; }

    .sr-ticker {
      position: absolute; bottom: 0; left: 0; right: 0; height: 40px; z-index: 60;
      background: var(--leaf); color: var(--dark-text); display: flex; align-items: center; overflow: hidden;
      border-top: 1px solid rgba(205,191,159,0.25);
    }
    .ticker-track { display: flex; width: max-content; animation: tickerLoop 36s linear infinite; }
    .ticker-run { flex: none; font-family: var(--font-rack); font-style: italic; font-weight: 800; font-size: 13px; letter-spacing: 0.12em; text-transform: uppercase; white-space: nowrap; padding-right: 28px; }
    @keyframes tickerLoop { from { transform: translateX(0); } to { transform: translateX(-50%); } }

    /* =======================================================
       SECTION 3: TRUST STRIP
       ======================================================= */
    .trust-strip {
      background: var(--night);
      color: var(--dark-eyebrow);
      border-top: 1px solid rgba(205, 191, 159, 0.14);
      padding: 22px 36px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-around;
      gap: 18px 32px;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.12em;
      text-transform: uppercase;
    }

    /* =======================================================
       SECTION 4: E-COMMERCE COLLECTION GRID (WITH MODEL PHOTOS)
       ======================================================= */
    .collection-section {
      padding: 96px 36px;
      max-width: 1320px;
      margin: 0 auto;
    }

    .sec-head {
      display: flex;
      flex-wrap: wrap;
      align-items: flex-end;
      justify-content: space-between;
      gap: 24px;
      margin-bottom: 42px;
    }

    .sec-eyebrow {
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--mute);
      margin-bottom: 10px;
    }

    .sec-title {
      font-family: var(--font-display);
      font-weight: 300;
      font-size: clamp(36px, 4.5vw, 56px);
      line-height: 1.05;
    }

    .sec-title em { font-style: italic; }

    .filter-bar {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }

    .filter-pill {
      height: 36px;
      padding: 0 16px;
      border-radius: 999px;
      border: 1px solid rgba(37, 35, 31, 0.2);
      background: transparent;
      color: var(--ink);
      font-family: var(--font-ui);
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
    }

    .filter-pill:hover { border-color: var(--ink); }
    .filter-pill.is-active {
      background: var(--ink);
      color: var(--cream);
      border-color: var(--ink);
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 32px 24px;
    }

    .p-card {
      background: var(--cream-card);
      border-radius: 14px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      border: 1px solid rgba(37, 35, 31, 0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .p-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 18px 36px rgba(37, 35, 31, 0.09);
    }

    .p-media {
      position: relative;
      aspect-ratio: 3 / 4;
      background: #e6e1d7;
      overflow: hidden;
    }

    .p-media img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.55s ease;
    }

    .p-media.is-hanger img {
      object-fit: contain;
      padding: 20px;
    }

    .p-card:hover .p-media img {
      transform: scale(1.04);
    }

    .p-badges {
      position: absolute;
      top: 12px;
      left: 12px;
      display: flex;
      gap: 6px;
    }

    .p-tag {
      background: rgba(13, 12, 10, 0.72);
      backdrop-filter: blur(6px);
      color: var(--dark-text);
      font-size: 10px;
      font-weight: 600;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      padding: 5px 10px;
      border-radius: 999px;
    }

    .p-wish {
      position: absolute;
      top: 12px;
      right: 12px;
      width: 34px;
      height: 34px;
      border-radius: 50%;
      border: none;
      background: rgba(255, 255, 255, 0.85);
      color: var(--ink);
      font-size: 16px;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: transform 0.2s ease, color 0.2s ease;
    }

    .p-wish.is-wished { color: var(--crimson); transform: scale(1.08); }

    .p-view-switch {
      position: absolute;
      bottom: 12px;
      left: 12px;
      display: flex;
      gap: 4px;
      background: rgba(13, 12, 10, 0.68);
      backdrop-filter: blur(6px);
      padding: 3px;
      border-radius: 999px;
    }

    .p-view-btn {
      background: none;
      border: none;
      color: rgba(244, 239, 230, 0.78);
      font-size: 10px;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 999px;
      cursor: pointer;
    }

    .p-view-btn.is-active {
      background: var(--dark-text);
      color: var(--ink);
    }

    .p-body {
      padding: 18px;
      display: flex;
      flex-direction: column;
      gap: 8px;
      flex: 1;
    }

    .p-cluster {
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--mute);
    }

    .p-name {
      font-family: var(--font-display);
      font-size: 24px;
      font-weight: 500;
      line-height: 1.15;
    }

    .p-price-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-top: 2px;
    }

    .p-price { font-size: 15px; font-weight: 600; }

    .p-swatches { display: flex; gap: 6px; }
    .p-dot {
      width: 14px;
      height: 14px;
      border-radius: 50%;
      border: 1px solid rgba(0, 0, 0, 0.2);
    }

    .p-actions {
      display: flex;
      gap: 8px;
      margin-top: auto;
      padding-top: 10px;
    }

    .p-btn-outline {
      flex: 1;
      height: 38px;
      border-radius: 999px;
      border: 1px solid rgba(37, 35, 31, 0.25);
      background: transparent;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .p-btn-outline:hover { border-color: var(--ink); background: rgba(37, 35, 31, 0.05); }

    .p-btn-solid {
      flex: 1.2;
      height: 38px;
      border-radius: 999px;
      border: none;
      background: var(--ink);
      color: var(--cream);
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }
    .p-btn-solid:hover { background: var(--leaf); }

    /* =======================================================
       SECTION 5: MEET THE LOOM & VIDEO CONCIERGE
       ======================================================= */
    .heritage-section {
      background: var(--leaf);
      color: var(--dark-text);
      padding: 88px 36px;
    }

    .heritage-inner {
      max-width: 1220px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1.1fr 0.9fr;
      gap: 48px;
      align-items: center;
    }

    .heritage-img {
      border-radius: 14px;
      overflow: hidden;
      aspect-ratio: 4 / 3;
      box-shadow: 0 24px 48px rgba(0, 0, 0, 0.35);
    }

    .heritage-img img { width: 100%; height: 100%; object-fit: cover; }

    .heritage-copy h2 {
      font-family: var(--font-display);
      font-weight: 300;
      font-size: clamp(34px, 4vw, 52px);
      line-height: 1.08;
      margin: 12px 0 18px;
    }

    .heritage-copy p {
      font-size: 15px;
      line-height: 1.7;
      color: rgba(244, 239, 230, 0.84);
      margin-bottom: 24px;
    }

    .concierge-box {
      background: rgba(13, 12, 10, 0.35);
      border: 1px solid rgba(205, 191, 159, 0.28);
      border-radius: 12px;
      padding: 20px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
    }

    .concierge-btn {
      height: 40px;
      padding: 0 20px;
      border-radius: 999px;
      border: none;
      background: var(--dark-eyebrow);
      color: var(--night);
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.05em;
      cursor: pointer;
    }

    .concierge-status {
      width: 100%;
      font-size: 12px;
      color: var(--dark-eyebrow);
      display: none;
    }

    /* =======================================================
       PREMIUM FULL-SCREEN PRODUCT DETAIL SCREEN (PDP)
       ======================================================= */
    .qv-scrim {
      position: fixed;
      inset: 0;
      z-index: 230;
      background: var(--cream);
      color: var(--ink);
      overflow-y: auto;
      opacity: 0;
      visibility: hidden;
      transform: translateY(24px);
      transition: opacity 0.35s ease, transform 0.35s cubic-bezier(0.25, 0.8, 0.25, 1), visibility 0.35s ease;
    }

    .qv-scrim.is-open { opacity: 1; visibility: visible; transform: translateY(0); }

    .pdp-topbar {
      position: sticky;
      top: 0;
      z-index: 20;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 16px 36px;
      background: rgba(239, 236, 230, 0.92);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(37, 35, 31, 0.08);
    }

    .pdp-back {
      background: none;
      border: none;
      font: inherit;
      font-size: 13px;
      font-weight: 600;
      color: var(--ink);
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .pdp-crumb {
      font-size: 12px;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--mute);
    }

    .qv-close {
      height: 36px;
      padding: 0 16px;
      border-radius: 999px;
      border: 1px solid rgba(37, 35, 31, 0.25);
      background: transparent;
      cursor: pointer;
      font-size: 12px;
      font-weight: 600;
    }

    .pdp-layout {
      max-width: 1280px;
      margin: 0 auto;
      padding: 36px;
      display: grid;
      grid-template-columns: 1.05fr 0.95fr;
      gap: 48px;
      align-items: start;
    }

    .pdp-gallery {
      position: sticky;
      top: 86px;
      display: grid;
      grid-template-columns: 78px 1fr;
      gap: 14px;
    }

    .pdp-thumbs {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .pdp-thumb {
      aspect-ratio: 3 / 4;
      border-radius: 8px;
      overflow: hidden;
      border: 2px solid transparent;
      background: #e5dfd5;
      cursor: pointer;
      padding: 0;
      transition: border-color 0.2s ease, opacity 0.2s ease;
      opacity: 0.68;
    }

    .pdp-thumb.is-active { border-color: var(--ink); opacity: 1; }
    .pdp-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }

    .qv-media {
      background: #e5dfd5;
      border-radius: 14px;
      aspect-ratio: 3 / 4;
      overflow: hidden;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .qv-media img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.45s ease, filter 0.3s ease;
    }

    .qv-media.is-hanger img { object-fit: contain; padding: 28px; }
    .qv-media.is-pallu img { object-fit: contain; padding: 28px; transform: scale(1.45); transform-origin: 50% 62%; }

    .qv-content {
      display: flex;
      flex-direction: column;
      gap: 18px;
      padding-bottom: 40px;
    }

    .qv-title { font-family: var(--font-display); font-size: clamp(34px, 3.8vw, 48px); font-weight: 500; line-height: 1.05; }
    .qv-price-wrap { display: flex; align-items: baseline; gap: 12px; }
    .qv-price { font-size: 22px; font-weight: 600; }
    .qv-tax { font-size: 12px; color: var(--mute); }

    .pdp-section-label {
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--mute);
      margin-bottom: 8px;
    }

    .pdp-swatches { display: flex; gap: 10px; flex-wrap: wrap; }
    .pdp-swatch-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      height: 36px;
      padding: 0 12px 0 8px;
      border-radius: 999px;
      border: 1px solid rgba(37, 35, 31, 0.2);
      background: #fff;
      font: inherit;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
    }
    .pdp-swatch-btn.is-active { border-color: var(--ink); background: var(--ink); color: var(--cream); }
    .pdp-swatch-dot { width: 16px; height: 16px; border-radius: 50%; border: 1px solid rgba(0,0,0,0.18); }

    .pdp-sizes { display: flex; gap: 8px; flex-wrap: wrap; }
    .pdp-size-btn {
      min-width: 52px;
      height: 38px;
      padding: 0 12px;
      border-radius: 8px;
      border: 1px solid rgba(37, 35, 31, 0.22);
      background: #fff;
      font: inherit;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
    }
    .pdp-size-btn.is-active { background: var(--ink); color: var(--cream); border-color: var(--ink); }
    .pdp-size-btn:disabled { opacity: 0.4; text-decoration: line-through; border-style: dashed; cursor: not-allowed; }

    .qv-addon {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 14px;
      border-radius: 10px;
      background: rgba(37, 35, 31, 0.05);
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
    }

    .pdp-cta-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .pdp-buy-btn {
      height: 48px;
      border-radius: 999px;
      border: none;
      background: var(--crimson);
      color: #fff;
      font: inherit;
      font-size: 13px;
      font-weight: 600;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      cursor: pointer;
    }
    .pdp-buy-btn:hover { background: #ab2430; }

    .qv-pincode { display: flex; gap: 8px; }
    .qv-pincode input {
      flex: 1; height: 40px; padding: 0 12px; border-radius: 8px;
      border: 1px solid rgba(37, 35, 31, 0.22); background: #fff; font: inherit; font-size: 13px;
    }
    .qv-pincode button {
      height: 40px; padding: 0 18px; border-radius: 8px; border: none;
      background: var(--ink); color: var(--cream); font-size: 12px; font-weight: 600; cursor: pointer;
    }
    .qv-pin-msg { font-size: 12px; color: var(--leaf); font-weight: 600; min-height: 16px; margin-top: 6px; }

    .pdp-accordions { border-top: 1px solid rgba(37, 35, 31, 0.14); margin-top: 6px; }
    .pdp-acc { border-bottom: 1px solid rgba(37, 35, 31, 0.14); }
    .pdp-acc summary {
      list-style: none;
      padding: 14px 0;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .pdp-acc p { font-size: 13px; line-height: 1.6; color: var(--mute); padding-bottom: 14px; }

    .pdp-related {
      max-width: 1280px;
      margin: 0 auto;
      padding: 24px 36px 64px;
      border-top: 1px solid rgba(37, 35, 31, 0.1);
    }
    .pdp-related-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
      margin-top: 18px;
    }
    .pdp-rel-card {
      background: var(--cream-card);
      border-radius: 10px;
      overflow: hidden;
      cursor: pointer;
      border: 1px solid rgba(37,35,31,0.08);
      transition: transform 0.25s ease;
    }
    .pdp-rel-card:hover { transform: translateY(-3px); }
    .pdp-rel-card img { width: 100%; aspect-ratio: 3/4; object-fit: cover; display: block; background: #e5dfd5; }
    .pdp-rel-info { padding: 12px; font-size: 13px; }
    .pdp-rel-info strong { display: block; font-family: var(--font-display); font-size: 18px; }

    @media (max-width: 860px) {
      .pdp-layout { grid-template-columns: 1fr; padding: 20px; gap: 28px; }
      .pdp-gallery { position: static; grid-template-columns: 1fr; }
      .pdp-thumbs { flex-direction: row; order: 2; }
      .pdp-thumb { width: 64px; }
      .pdp-related-grid { grid-template-columns: repeat(2, 1fr); }
    }

    /* =======================================================
       BAG & CHECKOUT DRAWER
       ======================================================= */
    .bag-scrim {
      position: fixed; inset: 0; z-index: 240;
      background: rgba(8, 7, 6, 0.62); backdrop-filter: blur(4px);
      opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease;
    }
    .bag-scrim.is-open { opacity: 1; visibility: visible; }

    .bag-drawer {
      position: fixed; top: 0; right: 0; bottom: 0; z-index: 250;
      width: min(420px, 94vw); background: var(--cream); color: var(--ink);
      display: flex; flex-direction: column; padding: 26px;
      transform: translateX(100%); visibility: hidden;
      box-shadow: -12px 0 40px rgba(0, 0, 0, 0.35);
      transition: transform 0.35s cubic-bezier(0.25, 0.8, 0.25, 1), visibility 0.35s ease;
    }
    .bag-drawer.is-open { transform: translateX(0); visibility: visible; }

    .bag-head { display: flex; align-items: center; justify-content: space-between; padding-bottom: 14px; border-bottom: 1px solid rgba(37, 35, 31, 0.14); }
    .bag-head h2 { font-family: var(--font-display); font-size: 26px; font-weight: 500; }
    .bag-close { background: none; border: 1px solid rgba(37, 35, 31, 0.25); border-radius: 999px; padding: 6px 14px; font-size: 12px; font-weight: 600; cursor: pointer; }

    .bag-items { flex: 1; overflow-y: auto; padding: 16px 0; display: flex; flex-direction: column; gap: 12px; }
    .bag-empty { color: var(--mute); font-size: 14px; text-align: center; margin-top: 40px; }
    .bag-item { display: flex; align-items: center; gap: 12px; padding: 10px; background: rgba(255, 255, 255, 0.6); border-radius: 10px; }
    .bag-item img { width: 46px; height: 64px; object-fit: cover; border-radius: 6px; }
    .bag-item-info { flex: 1; }
    .bag-item-name { font-size: 14px; font-weight: 600; }
    .bag-item-sub { font-size: 12px; color: var(--mute); margin-top: 2px; }
    .bag-item-price { font-size: 13px; font-weight: 600; margin-top: 4px; }
    .bag-remove { background: none; border: none; font-size: 18px; color: var(--mute); cursor: pointer; padding: 4px 8px; }

    .coupon-row { display: flex; gap: 8px; margin-bottom: 10px; }
    .coupon-row input { flex: 1; height: 36px; padding: 0 10px; border-radius: 8px; border: 1px solid rgba(37,35,31,0.2); font: inherit; font-size: 12px; }
    .coupon-row button { height: 36px; padding: 0 14px; border-radius: 8px; border: none; background: var(--ink); color: var(--cream); font-size: 11px; font-weight: 600; cursor: pointer; }

    .bag-foot { padding-top: 14px; border-top: 1px solid rgba(37, 35, 31, 0.14); display: flex; flex-direction: column; gap: 10px; }
    .bag-subtotal { display: flex; justify-content: space-between; font-size: 15px; font-weight: 600; }
    .bag-checkout { height: 46px; border-radius: 999px; border: none; background: var(--ink); color: var(--cream); font-weight: 600; font-size: 13px; letter-spacing: 0.06em; text-transform: uppercase; cursor: pointer; }
    .bag-checkout:hover { background: var(--leaf); }

    .checkout-form { display: none; flex-direction: column; gap: 10px; padding: 14px 0; overflow-y: auto; flex: 1; }
    .checkout-form.is-active { display: flex; }
    .checkout-form input, .checkout-form select {
      height: 40px; padding: 0 12px; border-radius: 8px; border: 1px solid rgba(37,35,31,0.22); font: inherit; font-size: 13px; background: #fff;
    }
    .checkout-success { display: none; text-align: center; padding: 40px 16px; flex: 1; }
    .checkout-success.is-active { display: block; }

    /* =======================================================
       FOOTER
       ======================================================= */
    .ecom-footer {
      background: var(--night);
      color: var(--dark-text);
      padding: 64px 36px 32px;
      border-top: 1px solid rgba(205, 191, 159, 0.16);
    }

    .footer-grid {
      max-width: 1220px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1.5fr 1fr 1fr 1.2fr;
      gap: 36px;
      padding-bottom: 42px;
      border-bottom: 1px solid rgba(244, 239, 230, 0.12);
    }

    .footer-brand { font-family: var(--font-display); font-size: 28px; letter-spacing: 0.14em; text-transform: uppercase; margin-bottom: 12px; }
    .footer-col h4 { font-size: 12px; text-transform: uppercase; letter-spacing: 0.14em; color: var(--dark-eyebrow); margin-bottom: 14px; }
    .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 8px; font-size: 13px; color: rgba(244,239,230,0.75); }
    .footer-news { display: flex; gap: 8px; margin-top: 10px; }
    .footer-news input { flex: 1; height: 38px; padding: 0 12px; border-radius: 999px; border: 1px solid rgba(244,239,230,0.28); background: transparent; color: var(--dark-text); font-size: 12px; }
    .footer-news button { height: 38px; padding: 0 16px; border-radius: 999px; border: none; background: var(--dark-eyebrow); color: var(--night); font-size: 12px; font-weight: 700; cursor: pointer; }
    .footer-bottom { max-width: 1220px; margin: 22px auto 0; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 12px; font-size: 12px; color: rgba(244,239,230,0.55); }

    @media (max-width: 900px) {
      .heritage-inner { grid-template-columns: 1fr; }
      .qv-modal { grid-template-columns: 1fr; }
      .footer-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 760px) {
      .nav-links { display: none; }
      .site-nav { padding: 14px 20px; }
      .collection-section { padding: 64px 20px; }
      .footer-grid { grid-template-columns: 1fr; }
    }
    @media (prefers-reduced-motion: reduce) {
      .ticker-track { animation: none; }
      .sr-dust, .sr-beam-wrap { display: none; }
    }
  </style>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
  <div class="curtain" id="curtain" aria-hidden="true"></div>

  <header class="site-nav" id="siteNav">
    <a href="#story" class="nav-brand">PrashalTech</a>
    <nav class="nav-links" aria-label="Primary">
      <a href="#story" data-jump="0">Story</a>
      <a href="#showroom">Showroom</a>
      <a href="#collection">Collection</a>
      <a href="#heritage">Heritage</a>
      <a href="#contact">Contact</a>
    </nav>
    <div class="nav-actions">
      <button type="button" class="pill-btn" id="openBagBtn">
        <span>Bag</span>
        <span class="bag-count" id="bagCount">0</span>
      </button>
    </div>
  </header>

  <!-- SECTION 1: NIRA-STYLE SCROLL STORYTELLING -->
  <section class="story-track" id="story">
    <div class="story-viewport">
      <div class="stage" id="storyStage">
        <div class="layer layer-courtyard" id="layerCourtyard">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/scene-courtyard.webp" alt="Indian heritage stone courtyard at dawn">
        </div>
        <div class="layer layer-watermark" id="layerWatermark" aria-hidden="true">
          <div class="watermark-text" id="watermarkText"></div>
        </div>
        <div class="layer layer-badges" id="layerBadges">
          <div class="craft-badge" style="left: 31%; top: 31%;">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/badge-banarasi.webp" alt="Banarasi Kadhwa Zari weave">
            <span class="craft-name">Banarasi Silk</span>
            <span class="craft-line">Kadhwa zari brocade</span>
          </div>
          <div class="craft-badge" style="left: 50%; top: 17%;">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/badge-kanjivaram.webp" alt="Kanjivaram temple border silk">
            <span class="craft-name">Kanjivaram</span>
            <span class="craft-line">Pure mulberry silk</span>
          </div>
          <div class="craft-badge" style="left: 69%; top: 31%;">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/badge-chanderi.webp" alt="Chanderi sheer silk-cotton">
            <span class="craft-name">Chanderi</span>
            <span class="craft-line">Featherlight sheen</span>
          </div>
          <div class="craft-badge" style="left: 28%; top: 64%;">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/badge-organza.webp" alt="Hand-painted floral Organza">
            <span class="craft-name">Organza</span>
            <span class="craft-line">Translucent floral drape</span>
          </div>
          <div class="craft-badge" style="left: 72%; top: 64%;">
            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/badge-paithani.webp" alt="Paithani lotus pallu">
            <span class="craft-name">Paithani</span>
            <span class="craft-line">Handwoven lotus pallu</span>
          </div>
        </div>
        <div class="layer layer-reviews" id="layerReviews">
          <div class="reviews-col">
            <article class="review-card">
              <div class="review-initial" style="background-color: #8a6f4e;" aria-hidden="true">A</div>
              <div>
                <h3 class="review-title">"Heirloom-grade zari"</h3>
                <span class="review-author">— Ananya R., Mumbai</span>
                <p class="review-quote">"The Banarasi drape falls like liquid gold. Every pleat stays crisp all evening."</p>
              </div>
            </article>
            <article class="review-card">
              <div class="review-initial" style="background-color: #3f5a46;" aria-hidden="true">K</div>
              <div>
                <h3 class="review-title">"Light as a whisper"</h3>
                <span class="review-author">— Kavya M., Bengaluru</span>
                <p class="review-quote">"I wore the Chanderi for six hours straight—zero heaviness, pure grace."</p>
              </div>
            </article>
            <article class="review-card">
              <div class="review-initial" style="background-color: #9b5a4a;" aria-hidden="true">R</div>
              <div>
                <h3 class="review-title">"Real weaver artistry"</h3>
                <span class="review-author">— Riya S., Delhi</span>
                <p class="review-quote">"The Paithani pallu looks like a museum textile. Worth every rupee."</p>
              </div>
            </article>
          </div>
        </div>
        <div class="layer layer-boutique" id="layerBoutique">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/scene-boutique.webp" alt="Dark luxury saree boutique with walnut pedestal">
        </div>
        <div class="layer layer-final">
          <div class="final-copy" id="finalCopy">
            <span class="final-eyebrow">Handwoven in Varanasi &amp; Kanchipuram</span>
            <h2 class="final-heading">Woven slow.<br><em>Draped for life.</em></h2>
            <button type="button" class="final-pill" id="toShowroomBtn">Enter the Saree Rail ↓</button>
          </div>
        </div>
        <div class="contact-shadow" id="contactShadow" aria-hidden="true"></div>
        <div class="hero-saree" id="heroSaree">
          <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/banarasi_model.webp" alt="Model wearing PrashalTech Crimson Banarasi Silk Saree">
        </div>
      </div>
      <footer class="story-footer" id="storyFooter">
        <span>PrashalTech Handloom Collective · 6.2 m with blouse</span>
        <span id="storyFooterRight">Scroll</span>
      </footer>
    </div>
  </section>

  <!-- SECTION 2: INTERACTIVE SHOWROOM RAIL -->
  <section class="showroom-section" id="showroom" aria-label="PrashalTech Saree Showroom">
    <div class="sr-wall"></div>
    <div class="sr-darkness" id="srDarkness"></div>
    <div class="sr-keylight"></div>
    <div class="sr-beam-wrap"><div class="sr-beam"></div></div>
    <canvas class="sr-dust" id="srDust"></canvas>
    <div class="sr-vignette"></div>

    <div class="sr-top-bar">
      <span class="sr-label">PrashalTech Atelier · 5 Signature Weaves</span>
      <button type="button" class="pill-btn sr-close-btn" id="srCloseBtn">Close ✕</button>
    </div>

    <div class="sr-rail" id="srRail"></div>
    <div class="sr-stage" id="srStage"></div>
    <div class="sr-tags" id="srTags"></div>

    <div class="sr-rack-caption" id="srRackCaption">
      <p class="sr-caption-text" id="srCaptionText">Hover a saree to turn it · click to try it on</p>
      <button type="button" class="pill-btn" id="browseFirstBtn">Browse the rail</button>
    </div>

    <div class="sr-detail-info" id="srDetailInfo">
      <h2 class="detail-title" id="detailTitle">Banarasi Silk</h2>
      <div class="detail-meta" id="detailMeta">₹18,500 · Crimson Zari</div>
      <div class="detail-controls-row">
        <div class="seg-pill" role="group" aria-label="View angle">
          <button type="button" class="seg-btn is-active" data-view="front">Front</button>
          <button type="button" class="seg-btn" data-view="pallu">Pallu</button>
          <button type="button" class="seg-btn" data-view="model">On Model</button>
        </div>
        <div class="size-chips" id="sizeChips"></div>
      </div>
      <button type="button" class="add-bag-btn" id="addBagBtn">Add to bag — ₹18,500</button>
      <div class="detail-hint" id="detailHint">Pick a blouse / drape option</div>
    </div>

    <button type="button" class="sr-arrow" id="prevSareeBtn" aria-label="Previous saree">←</button>
    <button type="button" class="sr-arrow" id="nextSareeBtn" aria-label="Next saree">→</button>

    <div class="sr-ticker" aria-hidden="true">
      <div class="ticker-track">
        <span class="ticker-run">PrashalTech Atelier • Banarasi Silk • Kanjivaram • Chanderi • Organza • Paithani • Handwoven in India •</span>
        <span class="ticker-run">PrashalTech Atelier • Banarasi Silk • Kanjivaram • Chanderi • Organza • Paithani • Handwoven in India •</span>
      </div>
    </div>
  </section>

  <!-- SECTION 3: TRUST STRIP -->
  <div class="trust-strip">
    <span>Silk Mark Certified</span>
    <span>Direct From Master Weavers</span>
    <span>Free Pan-India Shipping</span>
    <span>7-Day Easy Exchange</span>
    <span>1-on-1 Video Styling</span>
  </div>

  <!-- SECTION 4: E-COMMERCE COLLECTION GRID (WITH MODEL LOOKS) -->
  <section class="collection-section" id="collection">
    <div class="sec-head">
      <div>
        <div class="sec-eyebrow">Editorial Lookbook &amp; Shop</div>
        <h2 class="sec-title">Draped on <em>Muse</em> &amp; Loom</h2>
      </div>
      <div class="filter-bar" id="filterBar">
        <button type="button" class="filter-pill is-active" data-filter="all">All Weaves</button>
        <button type="button" class="filter-pill" data-filter="banarasi">Banarasi</button>
        <button type="button" class="filter-pill" data-filter="kanjivaram">Kanjivaram</button>
        <button type="button" class="filter-pill" data-filter="chanderi">Chanderi</button>
        <button type="button" class="filter-pill" data-filter="organza">Organza</button>
        <button type="button" class="filter-pill" data-filter="paithani">Paithani</button>
      </div>
    </div>
    <div class="product-grid" id="productGrid"></div>
  </section>

  <!-- SECTION 5: MEET THE LOOM & VIDEO CONCIERGE -->
  <section class="heritage-section" id="heritage">
    <div class="heritage-inner">
      <div class="heritage-img">
        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/scene-courtyard.webp" alt="PrashalTech Indian Handloom Heritage">
      </div>
      <div class="heritage-copy">
        <div class="sec-eyebrow" style="color: var(--dark-eyebrow);">Artisan Provenance</div>
        <h2>180 hours on a single pitloom.</h2>
        <p>Every PrashalTech saree is woven directly with master karigars across Varanasi, Kanchipuram, Chanderi, and Yeola. From pure mulberry silk yarn dyeing to hand-knotted kadhwa motifs, no two drapes are identical.</p>
        <div class="concierge-box">
          <div>
            <strong style="display:block; font-size:15px;">Live Video Saree Draping</strong>
            <span style="font-size:13px; color:rgba(244,239,230,0.75);">See the zari sheen &amp; fall on a 15-min WhatsApp video call.</span>
          </div>
          <button type="button" class="concierge-btn" id="bookCallBtn">Book Video Styling</button>
          <span class="concierge-status" id="conciergeStatus">Request received! Our stylist will message you with available slots.</span>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="ecom-footer" id="contact">
    <div class="footer-grid">
      <div>
        <div class="footer-brand">PrashalTech</div>
        <p style="font-size:13px; line-height:1.65; color:rgba(244,239,230,0.7);">
          Contemporary heirloom sarees crafted with India's finest handloom clusters.
        </p>
      </div>
      <div class="footer-col">
        <h4>Weaves</h4>
        <ul>
          <li>Banarasi Kadhwa Silk</li>
          <li>Kanjivaram Temple</li>
          <li>Chanderi Tissue</li>
          <li>Floral Organza</li>
          <li>Yeola Paithani</li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Client Care</h4>
        <ul>
          <li>Silk Care &amp; Dry Clean</li>
          <li>Fall &amp; Pico Finishing</li>
          <li>Shipping &amp; 7-Day Returns</li>
          <li>hello@prashaltech.in</li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Private Loom Drops</h4>
        <p style="font-size:12px; color:rgba(244,239,230,0.7);">Get early access to limited single-piece weaves.</p>
        <form class="footer-news" id="newsForm">
          <input type="email" placeholder="Your email" required aria-label="Email for newsletter">
          <button type="submit">Join</button>
        </form>
        <p id="newsMsg" style="font-size:12px; color:var(--dark-eyebrow); margin-top:8px;"></p>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© 2026 PrashalTech. All UI/UX Rights Reserved.</span>
      <span>Use code <strong>PRASHAL10</strong> at checkout for 10% off.</span>
    </div>
  </footer>

  <!-- PREMIUM FULL-SCREEN PRODUCT SCREEN (PDP) -->
  <div class="qv-scrim" id="qvScrim" aria-hidden="true">
    <div class="pdp-topbar">
      <button type="button" class="pdp-back" id="pdpBackBtn">← Back to Collection</button>
      <span class="pdp-crumb" id="pdpCrumb">PrashalTech / Saree</span>
      <button type="button" class="qv-close" id="qvClose" aria-label="Close product screen">Close ✕</button>
    </div>

    <div class="pdp-layout" role="dialog" aria-modal="true" aria-labelledby="qvTitle">
      <div class="pdp-gallery">
        <div class="pdp-thumbs" id="pdpThumbs"></div>
        <div class="qv-media" id="qvMedia"><img id="qvImg" src="" alt=""></div>
      </div>

      <div class="qv-content">
        <div class="p-cluster" id="qvCluster"></div>
        <h1 class="qv-title" id="qvTitle"></h1>
        <div class="qv-price-wrap">
          <div class="qv-price" id="qvPrice"></div>
          <span class="qv-tax">Inclusive of all taxes · Free pan-India shipping</span>
        </div>
        <p style="font-size:14px; line-height:1.65; color:var(--mute);" id="qvDesc"></p>

        <div>
          <div class="pdp-section-label">Colourway</div>
          <div class="pdp-swatches" id="pdpSwatches"></div>
        </div>

        <div>
          <div class="pdp-section-label">Blouse &amp; Drape Option</div>
          <div class="pdp-sizes" id="pdpSizes"></div>
        </div>

        <label class="qv-addon">
          <input type="checkbox" id="qvFallPico">
          <span>Add Hand-Stitched Fall &amp; Pico Finishing (+ ₹250)</span>
        </label>

        <div class="pdp-cta-row">
          <button type="button" class="p-btn-solid" style="height:48px; font-size:13px;" id="qvAddBtn">Add to Bag</button>
          <button type="button" class="pdp-buy-btn" id="pdpBuyBtn">Buy Now</button>
        </div>

        <div>
          <div class="pdp-section-label">Delivery &amp; COD Availability</div>
          <div class="qv-pincode">
            <input type="text" id="qvPinInput" maxlength="6" placeholder="Enter 6-digit pincode (e.g. 400001)">
            <button type="button" id="qvPinBtn">Check</button>
          </div>
          <div class="qv-pin-msg" id="qvPinMsg"></div>
        </div>

        <div class="pdp-accordions">
          <details class="pdp-acc" open>
            <summary>Weave &amp; Specifications <span>+</span></summary>
            <p id="pdpSpecText">5.5m handwoven saree + 0.8m matching unstitched blouse piece. Certified Silk Mark purity.</p>
          </details>
          <details class="pdp-acc">
            <summary>Silk Care &amp; Storage <span>+</span></summary>
            <p>Dry clean only. Store folded in pure breathable muslin cloth away from direct sunlight and moisture.</p>
          </details>
          <details class="pdp-acc">
            <summary>Shipping &amp; 7-Day Exchange <span>+</span></summary>
            <p>Dispatched within 24 hours in a keepsake cotton saree bag. 7-day easy exchange on unworn drapes.</p>
          </details>
        </div>
      </div>
    </div>

    <div class="pdp-related">
      <div class="sec-eyebrow">More From The Loom</div>
      <h3 style="font-family:var(--font-display); font-size:28px; font-weight:300;">Continue Exploring</h3>
      <div class="pdp-related-grid" id="pdpRelatedGrid"></div>
    </div>
  </div>

  <!-- BAG & CHECKOUT DRAWER -->
  <div class="bag-scrim" id="bagScrim"></div>
  <aside class="bag-drawer" id="bagDrawer" aria-label="Shopping Bag">
    <div class="bag-head">
      <h2 id="bagDrawerTitle">Your Bag</h2>
      <button type="button" class="bag-close" id="closeBagBtn">Close ✕</button>
    </div>

    <div class="bag-items" id="bagItems"></div>

    <div class="checkout-form" id="checkoutForm">
      <input type="text" id="coName" placeholder="Full Name" required>
      <input type="tel" id="coPhone" placeholder="Phone / WhatsApp Number" required>
      <input type="text" id="coAddr" placeholder="Delivery Address & Pincode" required>
      <select id="coPay" aria-label="Payment method">
        <option value="UPI / GPay">UPI / Google Pay / PhonePe</option>
        <option value="Card">Credit / Debit Card</option>
        <option value="COD">Cash on Delivery</option>
      </select>
      <button type="button" class="bag-checkout" id="placeOrderBtn">Place Order</button>
      <button type="button" class="p-btn-outline" id="backToBagBtn">← Back to Bag</button>
    </div>

    <div class="checkout-success" id="checkoutSuccess">
      <h3 style="font-family:var(--font-display); font-size:30px; margin-bottom:8px;">Order Confirmed</h3>
      <p style="font-size:13px; color:var(--mute); margin-bottom:16px;" id="orderRefText"></p>
      <button type="button" class="bag-checkout" style="width:100%;" id="continueShopBtn">Continue Shopping</button>
    </div>

    <div class="bag-foot" id="bagFoot">
      <div class="coupon-row">
        <input type="text" id="couponInput" placeholder="Coupon code (try PRASHAL10)">
        <button type="button" id="applyCouponBtn">Apply</button>
      </div>
      <div class="bag-subtotal">
        <span>Total</span>
        <span id="bagSubtotal">₹0</span>
      </div>
      <button type="button" class="bag-checkout" id="checkoutBtn">Proceed to Checkout</button>
    </div>
  </aside>

  <script>
    (() => {
      const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const clamp = (v, min = 0, max = 1) => Math.min(max, Math.max(min, v));
      const lerp = (a, b, t) => a + (b - a) * t;
      const prog = (t, s, e) => clamp((t - s) / (e - s));
      const easeOutExpo = (x) => (x >= 1 ? 1 : 1 - Math.pow(2, -10 * x));
      const easeOutQuart = (x) => 1 - Math.pow(1 - x, 4);
      const easeInOutQuart = (x) => (x < 0.5 ? 8 * x * x * x * x : 1 - Math.pow(-2 * x + 2, 4) / 2);
      const easeOutBack = (x) => { const c1 = 1.70158, c3 = c1 + 1; return 1 + c3 * Math.pow(x - 1, 3) + c1 * Math.pow(x - 1, 2); };

      const siteNav = document.getElementById('siteNav');
      const showroomEl = document.getElementById('showroom');
      const storyTrack = document.getElementById('story');

      document.querySelectorAll('[data-jump]').forEach((a) => {
        a.addEventListener('click', (e) => {
          e.preventDefault();
          const p = parseFloat(a.dataset.jump);
          const maxScroll = storyTrack.offsetHeight - window.innerHeight;
          window.scrollTo({ top: p * maxScroll, behavior: reducedMotion ? 'auto' : 'smooth' });
        });
      });

      document.getElementById('toShowroomBtn').addEventListener('click', () => {
        showroomEl.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth' });
      });

      /* =======================================================
         SECTION 1: SCROLL STORYTELLING LOOP
         ======================================================= */
      const curtain = document.getElementById('curtain');
      const wmContainer = document.getElementById('watermarkText');
      'PRASHALTECH'.split('').forEach((ch) => {
        const sp = document.createElement('span');
        sp.className = 'watermark-letter';
        sp.textContent = ch;
        wmContainer.appendChild(sp);
      });
      const wmLetters = document.querySelectorAll('.watermark-letter');
      const layerCourtyard = document.getElementById('layerCourtyard');
      const layerWatermark = document.getElementById('layerWatermark');
      const craftBadges = document.querySelectorAll('.craft-badge');
      const reviewCards = document.querySelectorAll('.review-card');
      const layerBoutique = document.getElementById('layerBoutique');
      const finalCopy = document.getElementById('finalCopy');
      const heroSaree = document.getElementById('heroSaree');
      const contactShadow = document.getElementById('contactShadow');
      const storyFooter = document.getElementById('storyFooter');
      const storyFooterRight = document.getElementById('storyFooterRight');

      const KF = {
        drop:     { x: 0.5,  y: 0.44,  h: 0.48 },
        hero:     { x: 0.5,  y: 0.815, h: 0.48 },
        craft:    { x: 0.5,  y: 0.96,  h: 0.68 },
        reviews:  { x: 0.64, y: 0.85,  h: 0.56 },
        boutique: { x: 0.5,  y: 0.835, h: 0.45 }
      };

      let storyStart = null;
      let introT = reducedMotion ? 2.4 : 0;
      let sm = 0;
      const getStoryP = () => {
        const max = storyTrack.offsetHeight - window.innerHeight;
        return max <= 0 ? 0 : clamp(window.scrollY / max);
      };
      if (reducedMotion) sm = getStoryP();

      const renderStory = (now) => {
        if (storyStart === null) storyStart = now;
        if (reducedMotion) { introT = 2.4; sm = getStoryP(); }
        else { introT = clamp((now - storyStart) / 1000, 0, 2.4); sm += (getStoryP() - sm) * 0.08; }
        const t = introT + sm * 10;

        curtain.style.transform = `translateY(${-easeOutExpo(prog(t, 0, 1.0)) * 100}%)`;
        wmLetters.forEach((el, i) => {
          const pl = easeOutQuart(prog(t, 0.25 + i * 0.06, 1.15 + i * 0.06));
          el.style.transform = `translateY(${(1 - pl) * 14}cqh)`;
          el.style.opacity = pl;
        });

        const pCraft = easeInOutQuart(prog(t, 2.4, 3.7));
        layerCourtyard.style.opacity = 1 - pCraft;
        layerWatermark.style.opacity = 1 - pCraft;

        const pBadgesOut = easeInOutQuart(prog(t, 5.2, 5.8));
        craftBadges.forEach((b, i) => {
          const pIn = prog(t, 3.45 + i * 0.16, 4.0 + i * 0.16);
          b.style.transform = `translate(-50%, -50%) scale(${easeOutBack(pIn) * (1 - pBadgesOut)})`;
          b.style.opacity = clamp(pIn * 2) * (1 - pBadgesOut);
        });

        const pRevMove = easeInOutQuart(prog(t, 5.2, 6.6));
        const pRevOut = prog(t, 8.0, 8.6);
        reviewCards.forEach((c, i) => {
          const pIn = easeOutQuart(prog(t, 6.3 + i * 0.2, 7.0 + i * 0.2));
          c.style.transform = `translateX(${(1 - pIn) * -3}cqh)`;
          c.style.opacity = pIn * (1 - pRevOut);
        });

        const pBout = prog(t, 8.2, 9.7);
        const pBoutEase = easeInOutQuart(pBout);
        layerBoutique.style.clipPath = `inset(${(1 - pBout) * 100}% 0 0 0)`;

        const pFinal = easeOutQuart(prog(t, 9.5, 10.6));
        finalCopy.style.transform = `translateY(${(1 - pFinal) * 2.5}cqh)`;
        finalCopy.style.opacity = pFinal;
        finalCopy.style.pointerEvents = pFinal > 0.1 ? 'auto' : 'none';

        // Smart Nav Contrast across Story -> Showroom -> Collection -> Heritage -> Footer
        const srRect = showroomEl.getBoundingClientRect();
        const inShowroom = srRect.top < 70 && srRect.bottom > 70;
        const inHeritage = document.getElementById('heritage').getBoundingClientRect().top < 70 && document.getElementById('heritage').getBoundingClientRect().bottom > 70;
        const inFooter = document.getElementById('contact').getBoundingClientRect().top < 70;
        const isLightSection = srRect.bottom <= 70 && !inHeritage && !inFooter;
        const isDarkNav = (pBout > 0.55 && srRect.top >= 70) || inShowroom || inHeritage || inFooter;

        siteNav.classList.toggle('is-dark', isDarkNav);
        siteNav.classList.toggle('is-scrolled-light', isLightSection);
        storyFooter.classList.toggle('is-dark', pBout > 0.55);
        storyFooterRight.textContent = pBout > 0.55 ? 'Free pan-India shipping' : 'Scroll';

        const pDrop = easeOutQuart(prog(t, 0.4, 1.5));
        heroSaree.style.opacity = prog(t, 0.4, 0.85);
        let sx = lerp(KF.drop.x, KF.hero.x, pDrop);
        let sy = lerp(KF.drop.y, KF.hero.y, pDrop);
        let sh = lerp(KF.drop.h, KF.hero.h, pDrop);
        if (t > 2.4) { sx = lerp(sx, KF.craft.x, pCraft); sy = lerp(sy, KF.craft.y, pCraft); sh = lerp(sh, KF.craft.h, pCraft); }
        if (t > 5.2) { sx = lerp(sx, KF.reviews.x, pRevMove); sy = lerp(sy, KF.reviews.y, pRevMove); sh = lerp(sh, KF.reviews.h, pRevMove); }
        if (t > 8.2) { sx = lerp(sx, KF.boutique.x, pBoutEase); sy = lerp(sy, KF.boutique.y, pBoutEase); sh = lerp(sh, KF.boutique.h, pBoutEase); }

        heroSaree.style.setProperty('--sx', sx); heroSaree.style.setProperty('--sy', sy); heroSaree.style.setProperty('--sh', sh);
        contactShadow.style.setProperty('--sx', sx); contactShadow.style.setProperty('--sy', sy); contactShadow.style.setProperty('--sh', sh);
        contactShadow.style.opacity = clamp((prog(t, 1.05, 1.5) * (1 - prog(t, 2.4, 2.9))) + prog(t, 9.1, 9.7));

        requestAnimationFrame(renderStory);
      };
      requestAnimationFrame(renderStory);

      /* =======================================================
         DATA: 5 SIGNATURE WEAVES + MODEL PHOTOS
         ======================================================= */
      const MANIFEST = {
        banarasi_front: [443, 1000], banarasi_side: [124, 1000],
        kanjivaram_front: [489, 1000], kanjivaram_side: [137, 1000],
        chanderi_front: [460, 1000], chanderi_side: [129, 1000],
        organza_front: [460, 1000], organza_side: [129, 1000],
        paithani_front: [392, 1000], paithani_side: [110, 1000]
      };

      const SAREES = [
        {
          id: 'banarasi', name: 'Banarasi Silk', price: 18500, cluster: 'Varanasi · 180 hrs', occasion: 'Bridal',
          modelImg: '<?php echo esc_url( get_template_directory_uri() ); ?>/img/banarasi_model.webp',
          desc: 'Pure katan mulberry silk handwoven in Varanasi with real kadhwa zari floral jaal and rich brocade pallu.',
          colours: [
            { id: 'crimson', label: 'Crimson Zari', short: 'Crimson', hex: '#8f1d27', text: '#f6f1e8', filter: 'none', soldOut: ['XL'] },
            { id: 'navy', label: 'Royal Navy', short: 'Navy', hex: '#1b2a4c', text: '#f6f1e8', filter: 'hue-rotate(215deg) saturate(0.92)', soldOut: [] },
            { id: 'emerald', label: 'Emerald Brocade', short: 'Emerald', hex: '#1d4a33', text: '#f6f1e8', filter: 'hue-rotate(135deg) saturate(0.9)', soldOut: ['XS'] }
          ]
        },
        {
          id: 'kanjivaram', name: 'Kanjivaram Temple', price: 24900, cluster: 'Kanchipuram · 210 hrs', occasion: 'Bridal',
          modelImg: '<?php echo esc_url( get_template_directory_uri() ); ?>/img/kanjivaram_model.webp',
          desc: 'Three-ply twisted mulberry silk with traditional korvai temple border and antique gold zari.',
          colours: [
            { id: 'emerald', label: 'Temple Emerald', short: 'Emerald', hex: '#194a36', text: '#f6f1e8', filter: 'none', soldOut: [] },
            { id: 'maroon', label: 'Kumkum Maroon', short: 'Maroon', hex: '#6d1b28', text: '#f6f1e8', filter: 'hue-rotate(210deg) saturate(1.1)', soldOut: ['M'] },
            { id: 'gold', label: 'Kora Gold', short: 'Gold', hex: '#b89a63', text: '#141312', filter: 'hue-rotate(-75deg) saturate(0.95) brightness(1.08)', soldOut: ['XL'] }
          ]
        },
        {
          id: 'chanderi', name: 'Chanderi Zari', price: 9800, cluster: 'Chanderi · 95 hrs', occasion: 'Festive',
          modelImg: '<?php echo esc_url( get_template_directory_uri() ); ?>/img/chanderi_model.webp',
          desc: 'Featherlight silk-cotton blend with delicate coin butis and sheer luminous drape for effortless daytime grace.',
          colours: [
            { id: 'ivory', label: 'Warm Ivory', short: 'Ivory', hex: '#ebe3d3', text: '#25231f', filter: 'none', soldOut: [] },
            { id: 'rose', label: 'Dusty Rose', short: 'Rose', hex: '#d8a6ae', text: '#25231f', filter: 'hue-rotate(-25deg) saturate(1.35)', soldOut: ['S'] },
            { id: 'sage', label: 'Misty Sage', short: 'Sage', hex: '#9fb09e', text: '#141312', filter: 'hue-rotate(75deg) saturate(1.15)', soldOut: [] }
          ]
        },
        {
          id: 'organza', name: 'Floral Organza', price: 11400, cluster: 'Jaipur Atelier · 70 hrs', occasion: 'Cocktail',
          modelImg: '<?php echo esc_url( get_template_directory_uri() ); ?>/img/organza_model.webp',
          desc: 'Translucent pure silk organza finished with hand-painted botanicals and a fine silver-gold scalloped border.',
          colours: [
            { id: 'blush', label: 'Blush Pink', short: 'Blush', hex: '#f0b8c5', text: '#4a1b2a', filter: 'none', soldOut: [] },
            { id: 'lavender', label: 'Soft Lavender', short: 'Lilac', hex: '#c8b4dc', text: '#281c38', filter: 'hue-rotate(-45deg) saturate(0.95)', soldOut: ['L'] },
            { id: 'mint', label: 'Pistachio Mint', short: 'Mint', hex: '#b9d8c4', text: '#173322', filter: 'hue-rotate(140deg) saturate(0.85)', soldOut: [] }
          ]
        },
        {
          id: 'paithani', name: 'Royal Paithani', price: 28500, cluster: 'Yeola · 260 hrs', occasion: 'Bridal',
          modelImg: null,
          desc: 'Heirloom tapestry-woven Paithani silk featuring hand-interlocked lotus motifs and muniya parrot border.',
          colours: [
            { id: 'peacock', label: 'Peacock Purple', short: 'Peacock', hex: '#4c2368', text: '#f6f1e8', filter: 'none', soldOut: [] },
            { id: 'magenta', label: 'Rani Magenta', short: 'Rani', hex: '#a61c5a', text: '#f6f1e8', filter: 'hue-rotate(48deg) saturate(1.1)', soldOut: ['XS'] },
            { id: 'teal', label: 'Morpankhi Teal', short: 'Teal', hex: '#145a64', text: '#f6f1e8', filter: 'hue-rotate(-95deg) saturate(0.95)', soldOut: [] }
          ]
        }
      ];

      const SIZES = ['Unstitched', 'XS', 'S', 'M', 'L', 'XL'];
      const formatINR = (n) => '₹' + n.toLocaleString('en-IN');

      /* =======================================================
         SECTION 2: INTERACTIVE SHOWROOM RAIL
         ======================================================= */
      const srStage = document.getElementById('srStage');
      const srRail = document.getElementById('srRail');
      const srDarkness = document.getElementById('srDarkness');
      const srCaptionText = document.getElementById('srCaptionText');
      const srRackCaption = document.getElementById('srRackCaption');
      const srTags = document.getElementById('srTags');
      const srDetailInfo = document.getElementById('srDetailInfo');
      const detailTitle = document.getElementById('detailTitle');
      const detailMeta = document.getElementById('detailMeta');
      const sizeChips = document.getElementById('sizeChips');
      const addBagBtn = document.getElementById('addBagBtn');
      const detailHint = document.getElementById('detailHint');
      const srCloseBtn = document.getElementById('srCloseBtn');
      const prevBtn = document.getElementById('prevSareeBtn');
      const nextBtn = document.getElementById('nextSareeBtn');

      const chosenColourIdx = SAREES.map(() => 0);
      let hoveredIdx = -1;
      let activeIdx = -1;
      let selectedSize = null;
      let currentView = 'front';
      let isShoving = false;

      const itemEls = SAREES.map((saree, idx) => {
        const box = document.createElement('div');
        box.className = 'rack-item';
        box.tabIndex = 0;
        box.setAttribute('role', 'button');
        box.setAttribute('aria-label', `${saree.name}, ${formatINR(saree.price)}`);

        const persp = document.createElement('div');
        persp.className = 'rack-persp';

        const sideFace = document.createElement('div');
        sideFace.className = 'face-side';
        const sideImg = document.createElement('img');
        sideImg.src = `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${saree.id}_side.webp`;
        sideImg.alt = '';
        sideFace.appendChild(sideImg);

        const frontWrap = document.createElement('div');
        frontWrap.className = 'face-front-wrap';
        const frontBase = document.createElement('img');
        frontBase.src = `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${saree.id}_front.webp`;
        frontBase.alt = saree.name;
        const frontNext = document.createElement('img');
        frontNext.src = `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${saree.id}_front.webp`;
        frontNext.alt = '';
        frontNext.className = 'face-front-next';

        const modelCard = document.createElement('div');
        modelCard.className = 'face-model-card';
        const modelImg = document.createElement('img');
        modelImg.src = saree.modelImg || `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${saree.id}_front.webp`;
        modelImg.alt = `${saree.name} worn by model`;
        modelCard.appendChild(modelImg);

        frontWrap.appendChild(frontBase);
        frontWrap.appendChild(frontNext);
        frontWrap.appendChild(modelCard);
        persp.appendChild(sideFace);
        persp.appendChild(frontWrap);
        box.appendChild(persp);
        srStage.appendChild(box);

        box.addEventListener('focus', () => { if (activeIdx === -1) { hoveredIdx = idx; layoutShowroom(); } });
        box.addEventListener('blur', () => { if (activeIdx === -1 && hoveredIdx === idx) { hoveredIdx = -1; layoutShowroom(); } });
        box.addEventListener('keydown', (e) => { if ((e.key === 'Enter' || e.key === ' ') && activeIdx === -1) { e.preventDefault(); openDetail(idx); } });
        return { box, sideFace, sideImg, frontWrap, frontBase, frontNext, modelCard };
      });

      let geom = {};
      const computeGeom = () => {
        const W = showroomEl.clientWidth;
        const H = showroomEl.clientHeight - 40;
        const narrow = W < 720;
        const top = narrow ? 105 : 112;
        const infoH = narrow ? 255 : 210;
        const HO = Math.max(210, Math.min(540, H - top - infoH - 12));
        const HR = Math.max(200, Math.min(440, 0.48 * H, H - 250));
        const railY = Math.max(115, Math.min(0.25 * H, H - HR - 135));
        geom = { W, H, narrow, top, infoH, HO, HR, railY };
      };

      const setSpotlight = (lx, ly, lw, lh, wy, ww, wh, wd) => {
        srDarkness.style.setProperty('--lx', `${lx}px`);
        srDarkness.style.setProperty('--ly', `${ly}px`);
        srDarkness.style.setProperty('--lw', `${lw}px`);
        srDarkness.style.setProperty('--lh', `${lh}px`);
        srDarkness.style.setProperty('--wy', `${wy}px`);
        srDarkness.style.setProperty('--ww', `${ww}px`);
        srDarkness.style.setProperty('--wh', `${wh}px`);
        srDarkness.style.setProperty('--wd', wd);
      };

      let prevOffsets = null;
      const layoutShowroom = () => {
        computeGeom();
        const { W, narrow, top, HO, HR, railY } = geom;
        const scaleRack = HR / HO;

        if (activeIdx === -1) {
          showroomEl.classList.remove('is-detail');
          const slots = SAREES.map((s, i) => ((MANIFEST[i === hoveredIdx ? `${s.id}_front` : `${s.id}_side`][0] / 1000) * HR) + (i === hoveredIdx ? 34 : 18));
          const rawTotal = slots.reduce((a, b) => a + b, 0);
          const compress = rawTotal > Math.min(W - 28, 1140) ? Math.min(W - 28, 1140) / rawTotal : 1;
          const totalW = rawTotal * compress;
          let curX = (W - totalW) / 2;
          const centers = slots.map((sw) => { const w = sw * compress; const c = curX + w / 2; curX += w; return c; });

          srRail.style.top = `${railY - 5}px`;
          srRail.style.width = `${Math.min(W - 24, Math.max(totalW + 200, 0.56 * W))}px`;
          const halfRack = Math.max(1, totalW / 2);

          SAREES.forEach((_, i) => {
            const el = itemEls[i];
            const boxW = 0.8 * HO;
            el.box.style.width = `${boxW}px`; el.box.style.height = `${HO}px`;
            el.box.classList.remove('no-anim');
            el.box.style.transform = `translate(${centers[i] - boxW / 2}px, ${railY - 3}px) scale(${scaleRack})`;
            el.box.style.opacity = 1; el.box.style.zIndex = i === hoveredIdx ? 32 : 26;
            const d = Math.abs(centers[i] - W / 2) / halfRack;
            const falloff = 1 - 0.24 * d * d;
            el.box.style.filter = `brightness(${hoveredIdx === -1 ? 0.96 * falloff : (i === hoveredIdx ? 1.08 : 0.62 * falloff)})`;
            el.box.classList.toggle('is-flipped', i === hoveredIdx);
            el.modelCard.classList.remove('is-visible');
            const col = SAREES[i].colours[chosenColourIdx[i]];
            el.frontBase.style.filter = col.filter; el.sideImg.style.filter = col.filter;
          });

          srRackCaption.style.top = `${railY + HR + 24}px`;
          srCaptionText.textContent = hoveredIdx !== -1
            ? `${SAREES[hoveredIdx].name} — ${SAREES[hoveredIdx].colours[chosenColourIdx[hoveredIdx]].label}  ${formatINR(SAREES[hoveredIdx].price)}`
            : 'Hover a saree to turn it · click to try it on';

          if (hoveredIdx !== -1) setSpotlight(centers[hoveredIdx], railY + 0.44 * HR, 1.25 * slots[hoveredIdx] * compress + 110, 0.92 * HR, railY + 0.45 * HR, 0.62 * totalW + 120, 0.95 * HR, 0.55);
          else setSpotlight(W / 2, railY + 0.42 * HR, 0.56 * totalW + 110, 0.95 * HR, railY + 0.45 * HR, 0.62 * totalW + 120, 0.95 * HR, 0.3);
          prevOffsets = null;
        } else {
          showroomEl.classList.add('is-detail');
          const activeSaree = SAREES[activeIdx];
          const frontW = (MANIFEST[`${activeSaree.id}_front`][0] / 1000) * HO;
          const tagsW = activeSaree.colours.length * 45 + 24;
          const cx = Math.min(W / 2, W - frontW / 2 - tagsW - 20);
          const spacing = Math.max(140, Math.min(0.22 * W, 320));
          const n = SAREES.length;
          const nextOffsets = [];

          SAREES.forEach((_, i) => {
            const el = itemEls[i];
            const boxW = 0.8 * HO;
            el.box.style.width = `${boxW}px`; el.box.style.height = `${HO}px`;
            let offset = i - activeIdx;
            if (offset > n / 2) offset -= n;
            if (offset < -n / 2) offset += n;
            nextOffsets[i] = offset;
            el.box.classList.toggle('no-anim', Boolean(prevOffsets && Math.abs(offset - prevOffsets[i]) > 1.5));

            if (i === activeIdx) {
              el.box.style.transform = `translate(${cx - boxW / 2}px, ${top}px) scale(1)`;
              el.box.style.filter = 'brightness(1.04)'; el.box.style.opacity = 1; el.box.style.zIndex = 34;
              el.box.classList.add('is-flipped');
            } else {
              el.box.style.transform = `translate(${cx + offset * spacing - boxW / 2}px, ${top + 0.03 * HO}px) scale(0.92)`;
              el.box.style.filter = `blur(${narrow ? 7 : 11}px) brightness(0.42)`; el.box.style.opacity = 0.72; el.box.style.zIndex = 24;
              el.box.classList.remove('is-flipped');
              el.modelCard.classList.remove('is-visible');
            }
          });
          prevOffsets = nextOffsets;
          srTags.style.left = `${cx + frontW / 2 + 18}px`; srTags.style.top = `${top + 0.03 * HO}px`;
          srDetailInfo.style.top = `${top + HO + 14}px`;
          if (narrow) {
            prevBtn.style.left = `${cx + frontW / 2 + 18}px`; prevBtn.style.top = `${top + HO - 54}px`;
            nextBtn.style.left = `${cx + frontW / 2 + 74}px`; nextBtn.style.top = `${top + HO - 54}px`;
          } else {
            prevBtn.style.left = `${Math.max(24, cx - frontW / 2 - 110)}px`; prevBtn.style.top = `${top + HO * 0.45}px`;
            nextBtn.style.left = `${Math.min(W - 70, cx + frontW / 2 + tagsW + 40)}px`; nextBtn.style.top = `${top + HO * 0.45}px`;
          }
          setSpotlight(cx, top + 0.46 * HO, 1.35 * frontW + 140, 0.95 * HO, top + 0.46 * HO, W * 0.8, HO, 1);
        }
      };

      const buildDetailUI = (idx) => {
        const s = SAREES[idx];
        const colIdx = chosenColourIdx[idx];
        const col = s.colours[colIdx];
        detailTitle.textContent = s.name;
        detailMeta.textContent = `${formatINR(s.price)} · ${col.label}`;
        addBagBtn.textContent = `Add to bag — ${formatINR(s.price)}`;
        detailHint.textContent = 'Pick a blouse / drape option';
        detailHint.classList.remove('is-error');

        srTags.innerHTML = '';
        s.colours.forEach((c, ci) => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'hang-tag is-dropping' + (ci === colIdx ? ' is-active' : '');
          btn.style.animationDelay = `${0.48 + ci * 0.09}s`;
          btn.innerHTML = `<div class="hang-tag-string" style="height:${[30,50,40][ci%3]}px"></div><div class="hang-tag-body" style="background:${c.hex};color:${c.text}"><span class="hang-tag-label">${c.short}</span></div><div class="hang-tag-active-bar"></div>`;
          btn.addEventListener('click', () => selectColour(idx, ci, btn));
          srTags.appendChild(btn);
        });

        sizeChips.innerHTML = '';
        selectedSize = null;
        SIZES.forEach((sz) => {
          const b = document.createElement('button');
          b.type = 'button'; b.className = 'size-chip'; b.textContent = sz;
          b.disabled = col.soldOut.includes(sz);
          b.addEventListener('click', () => {
            selectedSize = sz;
            sizeChips.querySelectorAll('.size-chip').forEach((x) => x.classList.toggle('is-selected', x === b));
            detailHint.textContent = `${sz} selected`; detailHint.classList.remove('is-error');
          });
          sizeChips.appendChild(b);
        });

        currentView = 'front';
        document.querySelectorAll('.seg-btn').forEach((b) => {
          b.classList.toggle('is-active', b.dataset.view === 'front');
          if (b.dataset.view === 'model') b.style.display = s.modelImg ? 'inline-block' : 'none';
        });
        itemEls[idx].frontBase.style.transform = 'scale(1)';
        itemEls[idx].modelCard.classList.remove('is-visible');
      };

      const selectColour = (idx, ci, tagBtn) => {
        if (isShoving || chosenColourIdx[idx] === ci) return;
        isShoving = true; chosenColourIdx[idx] = ci;
        const s = SAREES[idx], col = s.colours[ci], el = itemEls[idx];
        detailMeta.textContent = `${formatINR(s.price)} · ${col.label}`;
        srTags.querySelectorAll('.hang-tag').forEach((t, i) => t.classList.toggle('is-active', i === ci));
        tagBtn.classList.remove('is-dropping', 'is-flicking'); void tagBtn.offsetWidth; tagBtn.classList.add('is-flicking');
        sizeChips.querySelectorAll('.size-chip').forEach((b) => {
          const isOut = col.soldOut.includes(b.textContent); b.disabled = isOut;
          if (isOut && b.classList.contains('is-selected')) { b.classList.remove('is-selected'); selectedSize = null; }
        });

        if (reducedMotion) { el.frontBase.style.filter = col.filter; el.sideImg.style.filter = col.filter; isShoving = false; return; }
        el.frontNext.style.filter = col.filter;
        el.frontWrap.classList.remove('is-shoving'); void el.frontWrap.offsetWidth; el.frontWrap.classList.add('is-shoving');
        setTimeout(() => { el.frontNext.style.opacity = 1; el.frontBase.style.opacity = 0; }, 40);
        setTimeout(() => {
          el.frontBase.style.filter = col.filter; el.sideImg.style.filter = col.filter;
          el.frontBase.style.opacity = 1; el.frontNext.style.opacity = 0; el.frontWrap.classList.remove('is-shoving'); isShoving = false;
        }, 1050);
      };

      const openDetail = (idx) => {
        showroomEl.classList.add('is-transitioning'); activeIdx = idx; hoveredIdx = -1;
        buildDetailUI(idx); layoutShowroom();
        setTimeout(() => { srDetailInfo.classList.add('is-visible'); showroomEl.classList.remove('is-transitioning'); }, 450);
      };
      const closeDetail = () => {
        if (activeIdx === -1) return;
        showroomEl.classList.add('is-transitioning'); srDetailInfo.classList.remove('is-visible'); activeIdx = -1; layoutShowroom();
        setTimeout(() => showroomEl.classList.remove('is-transitioning'), 800);
      };
      const stepDetail = (dir) => {
        if (activeIdx === -1) return;
        srDetailInfo.classList.remove('is-visible'); showroomEl.classList.add('is-transitioning');
        activeIdx = (activeIdx + dir + SAREES.length) % SAREES.length; layoutShowroom();
        setTimeout(() => { buildDetailUI(activeIdx); srDetailInfo.classList.add('is-visible'); showroomEl.classList.remove('is-transitioning'); }, 430);
      };

      document.querySelectorAll('.seg-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
          if (activeIdx === -1) return;
          const view = btn.dataset.view;
          if (view === currentView) return;
          currentView = view;
          document.querySelectorAll('.seg-btn').forEach((b) => b.classList.toggle('is-active', b === btn));
          const el = itemEls[activeIdx];
          el.frontWrap.style.transition = 'transform 0.26s ease-in';
          el.frontWrap.style.transform = 'translateX(-50%) rotateY(90deg)';
          setTimeout(() => {
            el.modelCard.classList.toggle('is-visible', view === 'model');
            el.frontBase.style.transformOrigin = '50% 62%';
            el.frontBase.style.transform = view === 'pallu' ? 'scale(1.42)' : 'scale(1)';
            el.frontWrap.style.transition = 'transform 0.4s ease-out';
            el.frontWrap.style.transform = 'translateX(-50%) rotateY(0deg)';
          }, 260);
        });
      });

      srStage.addEventListener('pointermove', (e) => {
        if (activeIdx !== -1 || e.pointerType === 'touch') return;
        const rect = srStage.getBoundingClientRect();
        const px = e.clientX - rect.left, py = e.clientY - rect.top;
        if (py < geom.railY - 14 || py > geom.railY + geom.HR) { if (hoveredIdx !== -1) { hoveredIdx = -1; layoutShowroom(); } return; }
        let best = -1, bestDist = Infinity;
        itemEls.forEach((el, i) => { const r = el.box.getBoundingClientRect(); const d = Math.abs(px - (r.left - rect.left + r.width / 2)); if (d < 46 && d < bestDist) { bestDist = d; best = i; } });
        if (best !== hoveredIdx) { hoveredIdx = best; layoutShowroom(); }
      });
      srStage.addEventListener('pointerleave', () => { if (activeIdx === -1 && hoveredIdx !== -1) { hoveredIdx = -1; layoutShowroom(); } });
      srStage.addEventListener('click', (e) => {
        if (activeIdx !== -1) return;
        if (hoveredIdx !== -1) { openDetail(hoveredIdx); return; }
        const rect = srStage.getBoundingClientRect(), px = e.clientX - rect.left;
        let best = 0, bestDist = Infinity;
        itemEls.forEach((el, i) => { const r = el.box.getBoundingClientRect(); const d = Math.abs(px - (r.left - rect.left + r.width / 2)); if (d < bestDist) { bestDist = d; best = i; } });
        openDetail(best);
      });

      document.getElementById('browseFirstBtn').addEventListener('click', () => openDetail(0));
      srCloseBtn.addEventListener('click', closeDetail);
      prevBtn.addEventListener('click', () => stepDetail(-1));
      nextBtn.addEventListener('click', () => stepDetail(1));
      window.addEventListener('resize', layoutShowroom);
      layoutShowroom();

      /* Dust Canvas */
      if (!reducedMotion) {
        const dustCanvas = document.getElementById('srDust'), ctx = dustCanvas.getContext('2d'), motes = [];
        const initDust = () => {
          dustCanvas.width = showroomEl.clientWidth; dustCanvas.height = showroomEl.clientHeight - 40; motes.length = 0;
          for (let i = 0; i < Math.min(90, Math.floor(dustCanvas.width / 14)); i++) {
            motes.push({ x: Math.random() * dustCanvas.width, y: Math.random() * dustCanvas.height, r: 0.6 + Math.random() * 1.4, vy: 0.15 + Math.random() * 0.3, phase: Math.random() * Math.PI * 2 });
          }
        };
        initDust(); window.addEventListener('resize', initDust);
        const drawDust = (ts) => {
          ctx.clearRect(0, 0, dustCanvas.width, dustCanvas.height);
          const lx = parseFloat(getComputedStyle(srDarkness).getPropertyValue('--lx')) || dustCanvas.width / 2;
          const lw = parseFloat(getComputedStyle(srDarkness).getPropertyValue('--lw')) || 400;
          motes.forEach((m) => {
            m.y -= m.vy; if (m.y < -5) m.y = dustCanvas.height + 5;
            const sway = Math.sin(ts * 0.001 + m.phase) * 10;
            const alpha = clamp(1 - Math.abs((m.x + sway) - lx) / (lw * 0.55)) * (0.25 + 0.35 * Math.sin(ts * 0.003 + m.phase));
            if (alpha > 0.02) { ctx.fillStyle = `rgba(255,236,200,${alpha})`; ctx.beginPath(); ctx.arc(m.x + sway, m.y, m.r, 0, Math.PI * 2); ctx.fill(); }
          });
          requestAnimationFrame(drawDust);
        };
        requestAnimationFrame(drawDust);
      }

      /* =======================================================
         SECTION 4: E-COMMERCE COLLECTION GRID & QUICK VIEW
         ======================================================= */
      const productGrid = document.getElementById('productGrid');
      const filterBar = document.getElementById('filterBar');
      const wishlist = new Set();

      const renderCollection = (filter = 'all') => {
        productGrid.innerHTML = '';
        const list = filter === 'all' ? SAREES : SAREES.filter((s) => s.id === filter);
        list.forEach((s) => {
          const card = document.createElement('article');
          card.className = 'p-card';
          const hasModel = Boolean(s.modelImg);
          const defaultSrc = hasModel ? s.modelImg : `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${s.id}_front.webp`;

          card.innerHTML = `
            <div class="p-media ${hasModel ? '' : 'is-hanger'}">
              <img src="${defaultSrc}" alt="${s.name}">
              <div class="p-badges"><span class="p-tag">${s.occasion}</span></div>
              <button type="button" class="p-wish ${wishlist.has(s.id) ? 'is-wished' : ''}" aria-label="Save to wishlist">♥</button>
              ${hasModel ? `
              <div class="p-view-switch">
                <button type="button" class="p-view-btn is-active" data-mode="model">Model</button>
                <button type="button" class="p-view-btn" data-mode="hanger">Hanger</button>
              </div>` : ''}
            </div>
            <div class="p-body">
              <div class="p-cluster">${s.cluster}</div>
              <h3 class="p-name">${s.name}</h3>
              <div class="p-price-row">
                <span class="p-price">${formatINR(s.price)}</span>
                <div class="p-swatches">${s.colours.map((c) => `<span class="p-dot" style="background:${c.hex}" title="${c.label}"></span>`).join('')}</div>
              </div>
              <div class="p-actions">
                <button type="button" class="p-btn-outline" data-qv="${s.id}">View Product</button>
                <button type="button" class="p-btn-solid" data-add="${s.id}">Add to Bag</button>
              </div>
            </div>
          `;

          card.querySelector('.p-media img').style.cursor = 'pointer';
          card.querySelector('.p-media img').addEventListener('click', () => openQuickView(s));
          card.querySelector('.p-name').style.cursor = 'pointer';
          card.querySelector('.p-name').addEventListener('click', () => openQuickView(s));

          card.querySelector('.p-wish').addEventListener('click', (e) => {
            if (wishlist.has(s.id)) wishlist.delete(s.id); else wishlist.add(s.id);
            e.currentTarget.classList.toggle('is-wished', wishlist.has(s.id));
          });

          if (hasModel) {
            const media = card.querySelector('.p-media');
            const img = media.querySelector('img');
            card.querySelectorAll('.p-view-btn').forEach((vb) => {
              vb.addEventListener('click', () => {
                card.querySelectorAll('.p-view-btn').forEach((x) => x.classList.toggle('is-active', x === vb));
                const isHanger = vb.dataset.mode === 'hanger';
                media.classList.toggle('is-hanger', isHanger);
                img.src = isHanger ? `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${s.id}_front.webp` : s.modelImg;
              });
            });
          }

          card.querySelector('[data-qv]').addEventListener('click', () => openQuickView(s));
          card.querySelector('[data-add]').addEventListener('click', () => {
            addItemToBag({ id: s.id, name: s.name, colour: s.colours[0].label, filter: 'none', size: 'Unstitched', price: s.price, img: s.modelImg || `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${s.id}_front.webp` });
            toggleBag(true);
          });

          productGrid.appendChild(card);
        });
      };

      filterBar.querySelectorAll('.filter-pill').forEach((pill) => {
        pill.addEventListener('click', () => {
          filterBar.querySelectorAll('.filter-pill').forEach((x) => x.classList.toggle('is-active', x === pill));
          renderCollection(pill.dataset.filter);
        });
      });
      renderCollection('all');

      /* Full-Screen Product Detail Screen (PDP) */
      const qvScrim = document.getElementById('qvScrim');
      const qvMedia = document.getElementById('qvMedia');
      const qvImg = document.getElementById('qvImg');
      const pdpThumbs = document.getElementById('pdpThumbs');
      const pdpSwatches = document.getElementById('pdpSwatches');
      const pdpSizes = document.getElementById('pdpSizes');
      const qvFallPico = document.getElementById('qvFallPico');
      const qvPinMsg = document.getElementById('qvPinMsg');
      const pdpRelatedGrid = document.getElementById('pdpRelatedGrid');
      let qvSaree = null;
      let pdpColourIdx = 0;
      let pdpSize = 'Unstitched';

      const setPdpGalleryMode = (mode, s, col) => {
        qvMedia.classList.remove('is-hanger', 'is-pallu');
        if (mode === 'model' && s.modelImg) {
          qvImg.src = s.modelImg;
          qvImg.style.filter = 'none';
        } else if (mode === 'pallu') {
          qvImg.src = `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${s.id}_front.webp`;
          qvImg.style.filter = col.filter;
          qvMedia.classList.add('is-pallu');
        } else {
          qvImg.src = `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${s.id}_front.webp`;
          qvImg.style.filter = col.filter;
          qvMedia.classList.add('is-hanger');
        }
      };

      const openQuickView = (s) => {
        qvSaree = s;
        pdpColourIdx = 0;
        pdpSize = 'Unstitched';
        const col = s.colours[0];

        document.getElementById('pdpCrumb').textContent = `PrashalTech / ${s.name}`;
        document.getElementById('qvCluster').textContent = `${s.cluster} · ${s.occasion}`;
        document.getElementById('qvTitle').textContent = s.name;
        document.getElementById('qvPrice').textContent = formatINR(s.price);
        document.getElementById('qvDesc').textContent = s.desc;
        document.getElementById('pdpSpecText').textContent = `${s.desc} Length: 5.5m saree + 0.8m unstitched blouse piece.`;
        qvFallPico.checked = false;
        qvPinMsg.textContent = '';

        // Gallery thumbnails
        const modes = s.modelImg
          ? [{ k: 'model', src: s.modelImg, lbl: 'Model look' }, { k: 'hanger', src: `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${s.id}_front.webp`, lbl: 'Full drape' }, { k: 'pallu', src: `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${s.id}_front.webp`, lbl: 'Pallu detail' }]
          : [{ k: 'hanger', src: `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${s.id}_front.webp`, lbl: 'Full drape' }, { k: 'pallu', src: `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${s.id}_front.webp`, lbl: 'Pallu detail' }];
        pdpThumbs.innerHTML = '';
        modes.forEach((m, mi) => {
          const b = document.createElement('button');
          b.type = 'button';
          b.className = 'pdp-thumb' + (mi === 0 ? ' is-active' : '');
          b.setAttribute('aria-label', m.lbl);
          b.innerHTML = `<img src="${m.src}" alt="${m.lbl}">`;
          b.addEventListener('click', () => {
            pdpThumbs.querySelectorAll('.pdp-thumb').forEach((x) => x.classList.toggle('is-active', x === b));
            setPdpGalleryMode(m.k, s, s.colours[pdpColourIdx]);
          });
          pdpThumbs.appendChild(b);
        });
        setPdpGalleryMode(modes[0].k, s, col);

        // Colour swatches
        pdpSwatches.innerHTML = '';
        s.colours.forEach((c, ci) => {
          const b = document.createElement('button');
          b.type = 'button';
          b.className = 'pdp-swatch-btn' + (ci === 0 ? ' is-active' : '');
          b.innerHTML = `<span class="pdp-swatch-dot" style="background:${c.hex}"></span><span>${c.label}</span>`;
          b.addEventListener('click', () => {
            pdpColourIdx = ci;
            pdpSwatches.querySelectorAll('.pdp-swatch-btn').forEach((x) => x.classList.toggle('is-active', x === b));
            const activeMode = pdpThumbs.querySelector('.pdp-thumb.is-active');
            const idxMode = Array.from(pdpThumbs.children).indexOf(activeMode);
            setPdpGalleryMode(modes[Math.max(0, idxMode)].k, s, c);
            renderPdpSizes(s, c);
          });
          pdpSwatches.appendChild(b);
        });

        const renderPdpSizes = (sareeObj, colourObj) => {
          pdpSizes.innerHTML = '';
          SIZES.forEach((sz) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'pdp-size-btn' + (sz === pdpSize ? ' is-active' : '');
            b.textContent = sz;
            b.disabled = colourObj.soldOut.includes(sz);
            b.addEventListener('click', () => {
              pdpSize = sz;
              pdpSizes.querySelectorAll('.pdp-size-btn').forEach((x) => x.classList.toggle('is-active', x === b));
            });
            pdpSizes.appendChild(b);
          });
        };
        renderPdpSizes(s, col);

        // Related sarees
        pdpRelatedGrid.innerHTML = '';
        SAREES.filter((r) => r.id !== s.id).forEach((rel) => {
          const rc = document.createElement('div');
          rc.className = 'pdp-rel-card';
          rc.innerHTML = `<img src="${rel.modelImg || `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${rel.id}_front.webp`}" alt="${rel.name}"><div class="pdp-rel-info"><strong>${rel.name}</strong><span>${formatINR(rel.price)}</span></div>`;
          rc.addEventListener('click', () => openQuickView(rel));
          pdpRelatedGrid.appendChild(rc);
        });

        qvScrim.scrollTop = 0;
        qvScrim.classList.add('is-open');
      };

      const closeQuickView = () => qvScrim.classList.remove('is-open');
      document.getElementById('qvClose').addEventListener('click', closeQuickView);
      document.getElementById('pdpBackBtn').addEventListener('click', closeQuickView);

      document.getElementById('qvPinBtn').addEventListener('click', () => {
        const pin = document.getElementById('qvPinInput').value.trim();
        qvPinMsg.textContent = /^\d{6}$/.test(pin)
          ? `Delivers to ${pin} in 3–5 business days · COD & UPI available`
          : 'Please enter a valid 6-digit Indian pincode.';
      });

      const addPdpToBag = (openCheckout = false) => {
        if (!qvSaree) return;
        const extra = qvFallPico.checked ? 250 : 0;
        const col = qvSaree.colours[pdpColourIdx];
        addItemToBag({
          id: qvSaree.id,
          name: qvSaree.name + (extra ? ' (+ Fall & Pico)' : ''),
          colour: col.label,
          filter: col.filter,
          size: pdpSize || 'Unstitched',
          price: qvSaree.price + extra,
          img: qvSaree.modelImg || `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${qvSaree.id}_front.webp`
        });
        closeQuickView();
        toggleBag(true);
        if (openCheckout) setDrawerStep('checkout');
      };

      document.getElementById('qvAddBtn').addEventListener('click', () => addPdpToBag(false));
      document.getElementById('pdpBuyBtn').addEventListener('click', () => addPdpToBag(true));

      /* Concierge & Newsletter */
      document.getElementById('bookCallBtn').addEventListener('click', () => {
        document.getElementById('conciergeStatus').style.display = 'block';
      });
      document.getElementById('newsForm').addEventListener('submit', (e) => {
        e.preventDefault();
        document.getElementById('newsMsg').textContent = 'Thank you — you are on the private loom list.';
        e.target.reset();
      });

      /* =======================================================
         BAG & FULL CHECKOUT FLOW
         ======================================================= */
      const bagDrawer = document.getElementById('bagDrawer');
      const bagScrim = document.getElementById('bagScrim');
      const bagCountEl = document.getElementById('bagCount');
      const bagItemsEl = document.getElementById('bagItems');
      const bagSubtotalEl = document.getElementById('bagSubtotal');
      const bagFoot = document.getElementById('bagFoot');
      const checkoutForm = document.getElementById('checkoutForm');
      const checkoutSuccess = document.getElementById('checkoutSuccess');
      const bagDrawerTitle = document.getElementById('bagDrawerTitle');

      let bag = [];
      let discountPct = 0;
      try { bag = JSON.parse(localStorage.getItem('prashaltech_bag') || '[]'); } catch { bag = []; }
      const saveBag = () => { try { localStorage.setItem('prashaltech_bag', JSON.stringify(bag)); } catch {} };

      const addItemToBag = (item) => {
        bag.push(item); saveBag(); renderBag();
      };

      const renderBag = () => {
        bagCountEl.textContent = bag.length;
        if (bag.length === 0) {
          bagItemsEl.innerHTML = '<p class="bag-empty">Your bag is empty. Explore the showroom rail or collection.</p>';
          bagSubtotalEl.textContent = '₹0';
          return;
        }
        let sum = 0;
        bagItemsEl.innerHTML = '';
        bag.forEach((item, idx) => {
          sum += item.price;
          const row = document.createElement('div');
          row.className = 'bag-item';
          row.innerHTML = `
            <img src="${item.img || `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${item.id}_front.webp`}" alt="${item.name}">
            <div class="bag-item-info">
              <div class="bag-item-name">${item.name}</div>
              <div class="bag-item-sub">${item.colour} · ${item.size}</div>
              <div class="bag-item-price">${formatINR(item.price)}</div>
            </div>
            <button type="button" class="bag-remove" aria-label="Remove item">×</button>
          `;
          row.querySelector('.bag-remove').addEventListener('click', () => { bag.splice(idx, 1); saveBag(); renderBag(); });
          bagItemsEl.appendChild(row);
        });
        const finalSum = Math.round(sum * (1 - discountPct));
        bagSubtotalEl.textContent = discountPct > 0 ? `${formatINR(finalSum)} (10% off)` : formatINR(sum);
      };

      const setDrawerStep = (step) => {
        bagItemsEl.style.display = step === 'bag' ? 'flex' : 'none';
        bagFoot.style.display = step === 'bag' ? 'flex' : 'none';
        checkoutForm.classList.toggle('is-active', step === 'checkout');
        checkoutSuccess.classList.toggle('is-active', step === 'success');
        bagDrawerTitle.textContent = step === 'bag' ? 'Your Bag' : step === 'checkout' ? 'Checkout' : 'Thank You';
      };

      const toggleBag = (open) => {
        bagDrawer.classList.toggle('is-open', open);
        bagScrim.classList.toggle('is-open', open);
        if (open) setDrawerStep('bag');
      };

      document.getElementById('openBagBtn').addEventListener('click', () => toggleBag(true));
      document.getElementById('closeBagBtn').addEventListener('click', () => toggleBag(false));
      bagScrim.addEventListener('click', () => toggleBag(false));

      document.getElementById('applyCouponBtn').addEventListener('click', () => {
        const code = document.getElementById('couponInput').value.trim().toUpperCase();
        discountPct = code === 'PRASHAL10' ? 0.1 : 0;
        renderBag();
      });

      document.getElementById('checkoutBtn').addEventListener('click', () => {
        if (bag.length > 0) setDrawerStep('checkout');
      });
      document.getElementById('backToBagBtn').addEventListener('click', () => setDrawerStep('bag'));

      document.getElementById('placeOrderBtn').addEventListener('click', () => {
        const ref = 'PT-2026-' + Math.floor(1000 + Math.random() * 9000);
        document.getElementById('orderRefText').textContent = `Order #${ref} placed via ${document.getElementById('coPay').value}. Confirmation sent to ${document.getElementById('coPhone').value || 'your WhatsApp'}.`;
        bag = []; discountPct = 0; saveBag(); renderBag();
        setDrawerStep('success');
      });

      document.getElementById('continueShopBtn').addEventListener('click', () => toggleBag(false));

      addBagBtn.addEventListener('click', () => {
        if (activeIdx === -1) return;
        if (!selectedSize) {
          detailHint.textContent = 'Pick a blouse / drape option first';
          detailHint.classList.add('is-error');
          sizeChips.classList.remove('is-shaking'); void sizeChips.offsetWidth; sizeChips.classList.add('is-shaking');
          return;
        }
        const s = SAREES[activeIdx], col = s.colours[chosenColourIdx[activeIdx]];
        addItemToBag({ id: s.id, name: s.name, colour: col.label, filter: col.filter, size: selectedSize, price: s.price, img: s.modelImg || `<?php echo esc_url( get_template_directory_uri() ); ?>/img/${s.id}_front.webp` });
        const orig = `Add to bag — ${formatINR(s.price)}`;
        addBagBtn.textContent = `Added — ${col.short}, ${selectedSize}`;
        setTimeout(() => { addBagBtn.textContent = orig; }, 1600);
      });

      window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
          if (qvScrim.classList.contains('is-open')) qvScrim.classList.remove('is-open');
          else if (bagDrawer.classList.contains('is-open')) toggleBag(false);
          else closeDetail();
        }
        if (activeIdx !== -1) {
          if (e.key === 'ArrowLeft') stepDetail(-1);
          if (e.key === 'ArrowRight') stepDetail(1);
        }
      });

      renderBag();
    })();
  </script>
<?php wp_footer(); ?>
</body>
</html>
