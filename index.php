<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <title>Untitled</title>
  

</head>
<body>
<!-- partial:index.partial.html -->
<?php

header('Content-Type: text/html; charset=utf-8');

$siteTitle = 'دانشجو تایپ | خدمات دانشجویی آنلاین';

?>

<!DOCTYPE html>

<html lang="fa" dir="rtl">

<head>

  <meta charset="UTF-8">

  <meta name="viewport" content="width=device-width,initial-scale=1.0">

  <title><?= htmlspecialchars($siteTitle, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></title>

  <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;700&display=swap" rel="stylesheet">

  <style>

    /* ----- CSS اصلی (ترکیب شده و بدون حذف محتوا) ----- */

    * { box-sizing: 990px; }

    html, body { height:100 ; margin: 0; padding: 0; }

    body {

      font-family: 'Vazirmatn', Tahoma, Arial, sans-serif;

      background: #f7f7f7;

      -webkit-font-smoothing:antialiased;

      -moz-osx-font-smoothing:grayscale;

      color: #222;

    }

    .services {

      display: flex;

      flex-wrap: wrap;

      gap: 28px;

      justify-content: space-between;

      margin-bottom: 38px;

    }

    .service {

      flex: 1 1 260px;

      background: #f7f7f7;

      border-radius: 16px;

      padding: 26px 18px 18px 18px;

      text-align: center;

      box-shadow: 0 2px 10px rgba(41,215,173,0.08);

      min-width: 220px;

      margin: 0 8px;

      position: relative;

      overflow: hidden;

      z-index: 0;

    }

    .service img { width: 60px; border-radius: 12px; margin-bottom: 12px; }

    .service-title { color: #29d7ad; font-weight: bold; font-size: 1.2rem; margin-bottom: 9px; }

    .service p { color: #444; font-size: .98rem; margin-bottom: 16px; }

    .service a.rainbow-btn {

      position: relative;

      display: inline-flex;

      align-items: center;

      justify-content: center;

      font-size: 20px;

      letter-spacing: 4px;

      font-weight: 700;

      color: #ffffff;

      padding: 12px 28px;

      border-radius: 12px;

      overflow: hidden;

      z-index: 0;

      border: none;

      background: transparent;

      box-shadow: 0 10px 30px rgba(0,0,0,0.14);

      transition: transform .18s ease, box-shadow .18s ease;

      -webkit-tap-highlight-color: transparent;

    }

    .service a.rainbow-btn::before {

      content: '';

      position: absolute;

      inset: 0;

      border-radius: inherit;

      z-index: 0;

      background: linear-gradient(45deg,

        #fb0094, #00f, #0f0, #ff0, #f00,

        #fb0094, #00f, #0f0, #ff0, #f00

      );

      background-size: 400% 400%;

      filter: blur(14px) saturate(140%);

      opacity: 0.55;

      transform: scale(1.2);

      pointer-events: none;

      animation: rgb-move 8s linear infinite;

      mix-blend-mode: screen;

    }

    .service a.rainbow-btn::after {

      content: '';

      position: absolute;

      inset: 0;

      border-radius: inherit;

      z-index: 1;

      background: linear-gradient(45deg,

        rgba(251,0,148,0.95), rgba(0,0,255,0.95), rgba(0,255,0,0.95),

        rgba(255,255,0,0.95), rgba(255,0,0,0.95),

        rgba(251,0,148,0.95)

      );

      background-size: 400% 400%;

      opacity: 0.28;

      filter: saturate(120%);

      pointer-events: none;

      animation: rgb-move 8s linear infinite;

    }

    .service a.rainbow-btn > span { position: relative; z-index: 2; display: inline-block; padding: 6px 0; color: #fff; text-shadow: 0 2px 6px rgba(0,0,0,0.45); line-height: 1; }

    @keyframes rgb-move { 0% { background-position: 0% 50%; } 100% { background-position: 300% 50%; } }

    .steps-title { color: #29d7ad; text-align: center; font-size: 1.35rem; margin: 45px 0 17px; font-weight: bold; letter-spacing: .7px; }

    .steps { display:flex; flex-wrap:wrap; gap:20px; justify-content:space-between; margin-bottom:20px; }

    .step { flex:1 1 180px; background:#e3edfa; border-radius:8px; padding:22px 16px; text-align:center; box-shadow:0 2px 10px rgba(41,113,255,0.07); min-width:150px; margin:0 8px; }

    .step img { width:48px; border-radius:20%; margin-bottom:7px; }

    .step-title { color:#2b71ff; font-weight:bold; font-size:1.1rem; margin-bottom:7px; }

    .step ul { list-style:none; padding:0; text-align:right; color:#666; font-size:.96rem; margin-bottom:0; }

    .site-footer { margin-top:28px; background:#1e73be; color:#fff; text-align:center; padding:18px 12px; border-radius:12px; max-width:990px; margin-left:auto; margin-right:auto; }

    .site-footer small { opacity:.95; }

    @media (max-width:900px) {

      .main-content { padding:12px 2vw 28px 2vw; }

      .services, .steps { flex-direction: column; gap: 18px; }

      .service, .step { margin: 0; }

      .site-footer { border-radius: 10px; margin: 18px 2vw 22px 2vw; }

    }

    @media (max-width:480px) {

      .logo-border .logo-inner img { width: 80px; }

    }

    /* ----- استایل ایزوله برای هدر convert شده (پیشوند ch-) ----- */

    .converted-header header {

      position: relative;

      overflow: hidden;

      height: 280px;

      display: flex;

      align-items: center;

      justify-content: center;

      text-align: center;

      color: #000;

      background: transparent;

    }

    .converted-header #ch-bg-canvas {

      position: absolute;

      top: 0; left: 0;

      width: 100%; height: 100%;

      z-index: 0;

    }

    .converted-header .ch-header-inner {

      position: relative;

      z-index: 2;

      max-width: 1100px;

      padding: 20px;

    }

    .converted-header .ch-logo-row {

      display: flex;

      align-items: center;

      justify-content: center;

      flex-wrap: wrap;

      gap: 16px;

    }

    /* رنگین‌کمان متحرک دور لوگو */

    .converted-header .ch-logo-border {

      position: relative;

      display: inline-block;

      border-radius: 18px;

      padding: 8px; /* ضخامت حاشیه رنگی */

      background: linear-gradient(90deg,

        #ff004d, #ff8c00, #ffd300, #00c853, #00bcd4, #3b82f6, #9b59b6, #ff004d

      );

      background-size: 300% 100%;

      isolation: isolate;

      animation: ch-rgb-move 6s linear infinite;

      z-index: 2;

    }

    .converted-header .ch-logo-border::after {

      content: "";

      position: absolute;

      inset: -6px;

      border-radius: 22px;

      z-index: 1;

      filter: blur(8px) saturate(120%);

      opacity: 0.7;

      pointer-events: none;

      background: linear-gradient(90deg,

        #ff004d, #ff8c00, #ffd300, #00c853, #00bcd4, #3b82f6, #9b59b6, #ff004d

      );

      background-size: 300% 100%;

      animation: ch-rgb-move 6s linear infinite;

    }

    .converted-header .ch-logo-inner {

      position: relative;

      z-index: 3;

      display: block;

      border-radius: 12px;

      background: #ffffff;

      padding: 10px;

      box-shadow: 0 12px 30px rgba(0,0,0,0.22);

    }

    .converted-header .ch-logo-inner img {

      display: block;

      width: 120px;

      height: auto;

      border-radius: 10px;

      border: 3px solid rgba(255,255,255,0.95);

      box-shadow: 0 8px 22px rgba(0,0,0,0.28);

      margin: 0;

      background: transparent;

    }

  

    .converted-header .ch-site-title h1 {

      font-size: 2.6rem;

      font-weight: 800;

      margin: 0;

      white-space: nowrap;

      animation: ch-glow 3s ease-in-out infinite alternate;

    }

    @keyframes ch-glow {

      from { text-shadow:0 0 8px #fff,0 0 14px #ff004d,0 0 24px #ff8c00; }

      to   { text-shadow:0 0 18px #fff,0 0 28px #00c853,0 0 40px #3b82f6; }

    }

    .converted-header .ch-site-title h2 {

      font-size: 1.2rem;

      margin-top: 10px;

      color: rgba(111,60,214,0.95);

      min-height: 1.2em;

    }

    @media(max-width:768px) {

      .converted-header header { height: 220px; }

      .converted-header .ch-site-title h1 { font-size: 1.8rem; }

      .converted-header .ch-site-title h2 { font-size: 1rem; }

      .converted-header .ch-logo-inner img { width: 90px; }

    }

    /* === Button gradient style (added) === */

    .button-gradient {

      background: linear-gradient(90deg, #ff5858, #9e3cff, #3f87ff);

      background-size: 300% 300%;

      animation: gradientMove 6s linear infinite;

      color: #fff;

      padding: 12px 28px;

      border: none;

      border-radius: 30px;

      font-size: 18px;

      font-weight: bold;

      cursor: pointer;

      text-align: center;

      display: inline-block;

      box-shadow: 0 4px 10px rgba(0,0,0,0.2);

      transition: all 0.3s ease;

      text-decoration: none;

    }

    .button-gradient:hover {

      transform: scale(1.05);

      box-shadow: 0 6px 15px rgba(0,0,0,0.3);

    }

    /* حاشیه رنگی برای .service (border-like using mask) */

    .service::before {

      content: "";

      position: absolute;

      inset: 0;

      border-radius: inherit;

      padding: 2px; /* border thickness */

      background: linear-gradient(90deg,

        #ff004d, #ff8c00, #ffd300, #00c853, #00bcd4, #3b82f6, #9b59b6, #ff004d

      );

      background-size: 300% 300%;

      animation: borderFlow 6s linear infinite;

      -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);

      -webkit-mask-composite: xor;

              mask-composite: exclude;

      z-index: -1;

    }

 

    /* Underline RGB (این را می‌خواهیم بلافاصله بعد از </header> داشته باشیم) */

    :root{

      --underline-thickness: 3px;

      --glow-thickness: 10px;

      --flow-duration: 3.5s;

      --hue-duration: 67s;

      --pulse-duration: 3s;

      --pulse-min-opacity: 1.30;

      --pulse-max-opacity: 2;

      --pulse-min-blur: 9px;

      --pulse-max-blur: 16px;

      --ease: ease-in-out;

    }

    .header-underline {

      display: block;

      width: 100%;

      height: var(--glow-thickness);

      position: relative;

      background: transparent;

      pointer-events: none;

    }

    .header-underline::before{

      content: "";

      position: absolute;

      left: 0;

      right: 0;

      top: calc(var(--underline-thickness) * 0.5);

      height: calc(var(--glow-thickness) - var(--underline-thickness));

      border-radius: 999px;

      background: linear-gradient(

        90deg,

        rgb(41,215,173),

        rgb(58,215,240),

        rgb(209,122,255),

        rgb(31,179,143),

        rgb(41,215,173)

      );

      background-size: 300% 100%;

      filter: blur(var(--pulse-min-blur)) saturate(130%);

      opacity: var(--pulse-min-opacity);

      animation:

        glow-flow var(--flow-duration) linear infinite,

        glow-hue var(--hue-duration) linear infinite,

        glow-pulse var(--pulse-duration) var(--ease) infinite;

      pointer-events: none;

      will-change: opacity, filter, background-position;

    }

    .header-underline::after{

      content: "";

      position: absolute;

      left: 0;

      right: 0;

      top: 0;

      height: var(--underline-thickness);

      border-radius: 4px;

      background: linear-gradient(

        90deg,

        rgb(41,215,173) 0%,

        rgb(58,215,240) 33%,

        rgb(209,122,255) 66%,

        rgb(31,179,143) 100%

      );

      background-size: 300% 100%;

      animation: flow var(--flow-duration) linear infinite,

                 hue-rotate var(--hue-duration) linear infinite;

      pointer-events: none;

      will-change: background-position, filter;

    }

    @keyframes flow { 0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%} }

   

    @keyframes glow-flow { 0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%} }

    @keyframes glow-pulse {

      0% { opacity: var(--pulse-min-opacity); filter: blur(var(--pulse-min-blur)) saturate(120%); }

      50% { opacity: var(--pulse-max-opacity); filter: blur(var(--pulse-max-blur)) saturate(150%); }

      100% { opacity: var(--pulse-min-opacity); filter: blur(var(--pulse-min-blur)) saturate(120%); }

    }

    @media (prefers-reduced-motion: reduce) {

      .header-underline::before, .header-underline::after { animation: none; background: rgb(41,215,173); filter: none; opacity: 0.45; }

    }

    /* === بخش جدید: درباره ما با پس‌زمینه انیمیشنی و باکس مدرن (جایگزین فوتر قبلی) === */

    .about-section {

      position: relative;

      overflow: hidden;

      margin: 28px auto;

      max-width: 990px;

      border-radius: 20px;

      padding: 36px 24px;

      color: #fff;

      z-index: 1;

      background: linear-gradient(135deg, rgba(43,113,255,0.95) 0%, rgba(41,215,173,0.95) 50%, rgba(156,39,176,0.95) 100%);

      box-shadow: 0 12px 40px rgba(20,50,80,0.18);

    }

    .about-section::before {

      content: "";

      position: absolute;

      inset: -40%;

      background: radial-gradient(circle at 10% 20%, rgba(255,255,255,0.06), transparent 8%), radial-gradient(circle at 80% 80%, rgba(0,0,0,0.04), transparent 12%);

      z-index: 0;

      animation: about-bg-move 12s linear infinite;

      pointer-events: none;

      mix-blend-mode: overlay;

    }

    @keyframes about-bg-move {

      0% { transform: translateY(0) rotate(0deg) scale(1); }

      50% { transform: translateY(-6%) rotate(3deg) scale(1.03); }

      100% { transform: translateY(0) rotate(0deg) scale(1); }

    }

    .about-grid { display: flex; gap: 18px; align-items: center; justify-content: space-between; z-index: 2; position: relative; flex-wrap: wrap; }

    .about-left { display:flex; gap: 14px; align-items: center; justify-content: center; min-width: 240px; }

    .support-card {

      background: rgba(255,255,255,0.06);

      border-radius: 12px;

      padding: 12px 14px;

      display:flex;

      gap:12px;

      align-items:center;

      box-shadow: 0 8px 20px rgba(0,0,0,0.18);

      transition: transform .18s ease;

      backdrop-filter: blur(6px) saturate(120%);

    }

    .support-card:hover { transform: translateY(-6px); }

    .phone-icon {

      width: 72px;

      height: 72px;

      border-radius: 12px;

      background: linear-gradient(180deg,#fff,#ecf7ff);

      display:flex;

      align-items:center;

      justify-content:center;

      flex-direction: column;

      text-decoration: none;

      color: #0b2540;

      font-weight: 800;

      box-shadow: 0 8px 22px rgba(0,0,0,0.18);

      transform-origin: center;

      animation: phone-swing 3s ease-in-out infinite;

    }

    .phone-icon svg { width:36px; height:36px; display:block; }

    @keyframes phone-swing {

      0% { transform: translateY(0) rotate(-3deg); }

      25% { transform: translateY(-4px) rotate(2deg); }

      50% { transform: translateY(0) rotate(3deg); }

      75% { transform: translateY(-2px) rotate(-1deg); }

      100% { transform: translateY(0) rotate(-3deg); }

    }

    .tg-icon {

      width: 72px;

      height: 72px;

      border-radius: 12px;

      background: linear-gradient(180deg,#eff7ff,#e9f6ff);

      display:flex;

      align-items:center;

      justify-content:center;

      flex-direction: column;

      text-decoration: none;

      color: #0b2540;

      font-weight: 800;

      box-shadow: 0 8px 22px rgba(0,0,0,0.18);

      animation: tg-pulse 2.6s ease-in-out infinite;

    }

    .tg-icon svg { width:36px; height:36px; display:block; fill:#0088cc; }

    @keyframes tg-pulse {

      0% { transform: scale(1); filter: drop-shadow(0 6px 18px rgba(0,136,204,0.12)); }

      50% { transform: scale(1.06); filter: drop-shadow(0 10px 26px rgba(0,136,204,0.16)); }

      100% { transform: scale(1); filter: drop-shadow(0 6px 18px rgba(0,136,204,0.12)); }

    }
    
    
    
    
    
    
    
    
        .rubika-icon {

      width: 60px;

      height: 60px;

      border-radius: 12px;

      background: linear-gradient(180deg,#eff7ff,#e9f6ff);

      display:flex;

      align-items:center;

      justify-content:center;

      flex-direction: column;

      text-decoration: none;

      color: #0b2540;

      font-weight: 800;

      box-shadow: 0 8px 22px rgba(0,0,0,0.18);

      animation: rubika-pulse 2.6s ease-in-out infinite;

    }

    
    
    
    
    
    
    
    .rubika-icon svg { width:36px; height:36px; display:block; fill:#0088cc; }

    @keyframes rubika-pulse {

      0% { transform: scale(1); filter: drop-shadow(0 6px 18px rgba(0,136,204,0.12)); }

      50% { transform: scale(1.06); filter: drop-shadow(0 10px 26px rgba(0,136,204,0.16)); }

      100% { transform: scale(1); filter: drop-shadow(0 6px 18px rgba(0,136,204,0.12)); }

    }

    
    
    
    
    .about-content {

      flex: 1 1 520px;

      color: #fff;

      padding: 8px 6px;

      text-align: right;

    }

    .about-content p {

      margin: 0 0 10px 0;

      font-weight: 700;

      font-size: 1.02rem;

      line-height: 1.6;

      background: linear-gradient(90deg, rgba(255,255,255,0.98), rgba(255,255,255,0.9));

      -webkit-background-clip: text;

      background-clip: text;

      color: transparent;

    }

    .about-box {

      margin-top: 18px;

      background: rgba(255,255,255,0.06);

      border-radius: 12px;

      padding: 14px 16px;

      box-shadow: 0 10px 30px rgba(0,0,0,0.18);

      z-index: 2;

      display: flex;

      align-items: center;

      justify-content: space-between;

      gap: 12px;

      flex-wrap: wrap;

    }

    .about-box .about-box-content {

      flex: 1 1 70%;

      font-weight: 900;

      font-size: 1rem;

      color: #fff;

      direction: rtl;

      text-align: right;

      outline: none;

      border: none;

      background: transparent;

      caret-color: #fff;

    }

    .about-box .about-box-content[contenteditable]:empty:before {

      content: "متن نمونه — این قسمت قابل ویرایش است";

      color: rgba(255,255,255,0.6);

      font-weight: 700;

    }

    .modern-footer {

      margin-top: 18px;

      display: flex;

      align-items: center;

      justify-content: space-between;

      gap: 12px;

      width: 100%;

      color: rgba(255,255,255,0.95);

      font-weight: 700;

      z-index: 2;

    }

    .modern-footer .credits { font-size: .95rem; opacity: .95; }

    .modern-footer .small-links { display:flex; gap:10px; align-items:center; }

    .media-row { margin-top: 16px; display:flex; gap: 14px; align-items:center; justify-content:flex-start; flex-wrap:wrap; z-index: 2; }

    .media-item {

      display:flex;

      gap:8px;

      align-items:center;

      background: rgba(255,255,255,0.04);

      padding: 8px 12px;

      border-radius: 12px;

      min-width: 140px;

      box-shadow: 0 6px 18px rgba(0,0,0,0.12);

      color: #fff;

    }

    .media-item .label { font-weight: 800; font-size: .92rem; color: rgba(255,255,255,0.95); }

    .media-item .meta { font-weight: 700; font-size: .86rem; color: rgba(255,255,255,0.85); }

    .media-item.phone .icon-wrap {

      width:44px; height:44px; display:flex; align-items:center; justify-content:center; border-radius:10px; background: linear-gradient(180deg,#fff,#e6f7ff); color:#02263a; box-shadow: 0 8px 20px rgba(0,0,0,0.15);

      animation: phone-bounce 4s ease-in-out infinite;

    }

    @keyframes phone-bounce { 0%{transform:translateY(0)}50%{transform:translateY(-8px)}100%{transform:translateY(0)} }

    .media-item.tg .icon-wrap {

      width:44px; height:44px; display:flex; align-items:center; justify-content:center; border-radius:10px; background: linear-gradient(180deg,#ffffff,#f0fbff); box-shadow: 0 10px 26px rgba(0,0,0,0.14);

      animation: tg-rotate 6s linear infinite;

    }

    @keyframes tg-rotate { 0%{transform:rotate(0deg)}50%{transform:rotate(6deg)}100%{transform:rotate(0deg)} }

    @media (max-width:900px) {

      .main-content { padding:12px 2vw 28px 2vw; }

      .services, .steps { flex-direction: column; gap: 18px; }

      .service, .step { margin: 0; }

      .about-grid { flex-direction: column; align-items:flex-start; }

      .about-left { min-width: unset; }

    }

    
    
    
    
    
    @keyframes rubika-rotate { 0%{transform:rotate(0deg)}50%{transform:rotate(6deg)}100%{transform:rotate(0deg)} }

    @media (max-width:900px) {

      .main-content { padding:12px 2vw 28px 2vw; }

      .services, .steps { flex-direction: column; gap: 18px; }

      .service, .step { margin: 0; }

      .about-grid { flex-direction: column; align-items:flex-start; }

      .about-left { min-width: unset; }

    }

    
    
    
    
    
    
    
    
    
    @media (max-width:480px) {

      .about-header h2 { font-size: 1.6rem; }

      .phone-icon, .tg-icon { width:60px; height:60px; }

    }

    @media (prefers-reduced-motion: reduce) {

      .about-section::before, .phone-icon, .rubika-icon, .tg-icon, .media-item .icon-wrap, .support-card, .about-header h2 { animation: none; transition: none; }

    }

    /* اضافی: انیمیشن گرادیانت دکمه */

    @keyframes gradientMove { 0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%} }

  </style>

</head>

<body>

  <!-- === هدر convert شده (ایزوله شده) با لوگوی جدید شما === -->

  <div class="converted-header" aria-hidden="false">

    <header>

      <canvas id="ch-bg-canvas" aria-hidden="true"></canvas>

      <div class="ch-header-inner">

        <div class="ch-logo-row">

          <div class="ch-logo-border">

            <div class="ch-logo-inner">

              <!-- تگ img با onerror و id مشخص برای fallback و بررسی پروتکل -->

              <img id="ch-site-logo"

                   src="https://s6.uupload.ir/files/logonomy-1756073720681_9hjj.jpeg"

                   alt="لوگو سایت"

                   style="width:120px;border-radius:100px;border:3px solid rgba(255,255,255,.95);display:block"

                   onerror="this.onerror=null; this.src='https://s6.uupload.ir/files/logonomy-1756073720681_9hjj.jpeg';"

              />

            </div>

          </div>

          <div class="ch-site-title">

            <h1>دانشجو تایپ</h1>

            <h2 id="ch-typewriter" aria-live="polite"></h2>

          </div>

        </div>

      </div>

    </header>

    <!-- قرار دهید *دقیقاً بلافاصله* بعد از خط </header> -->

    <div class="header-underline rgb-underline" aria-hidden="true"></div>

  </div>

  <main class="main-content" role="main">

    <div class="services">

      <div class="service">

        <img src="https://uploadkon.ir/uploads/667929_25عکس.jpg" alt="پاورپوینت دانشجویی">

        <div class="service-title">انجام پاورپوینت دانشجویی</div>

        <p>ارائه پاورپوینت شما بی‌نظیر و منحصر به فرد خواهد بود! کارشناسان ما همیشه قالب‌های جدید و باکیفیت طراحی می‌کنند.</p>

        <a class="button-gradient" href="https://formafzar.com/form/daneshjo" target="_blank" rel="noopener noreferrer"><span>سفارش پاورپوینت</span></a>

      </div>

      <div class="service">

        <img src="https://durnevesht.com/wp-content/uploads/2020/10/سفارش-انجام-تحقیق-دانشجویی.png" alt="تحقیق دانشجویی">

        <div class="service-title">انجام تحقیق دانشجویی</div>

        <p>تحقیق دانشجویی کاملا یونیک و با منابع معتبر، توسط متخصصان و با بهترین کیفیت و قیمت مناسب انجام می‌شود.</p>

        <a class="button-gradient" href="https://formafzar.com/form/daneshjo" target="_blank" rel="noopener noreferrer"><span>سفارش تحقیق</span></a>

      </div>

      <div class="service">

        <img src="https://durnevesht.com/wp-content/uploads/2020/07/گروه-پژوهشی-دورنوشت-2-953x800.jpg" alt="ترجمه دانشجویی">

        <div class="service-title">انجام ترجمه دانشجویی</div>

        <p>ترجمه سریع و دقیق مقالات و پروژه‌ها توسط مترجمین با تجربه و پشتیبانی شبانه‌روزی.</p>

        <a class="button-gradient" href="https://formafzar.com/form/daneshjo" target="_blank" rel="noopener noreferrer"><span>سفارش ترجمه</span></a>

      </div>

    </div>

    <div class="steps-title">مراحل ثبت سفارش</div>

    <div class="steps">

      <div class="step">

        <img src="https://durnevesht.com/wp-content/uploads/2020/07/سفارش-پروژه-دانشجویی.png" alt="تکمیل فرم">

        <div class="step-title">تکمیل فرم</div>

        <ul>

          <li>کلیک بر روی ثبت سفارش</li>

          <li>ورود به صفحه فرم درخواست پروژه</li>

          <li>تکمیل دقیق فرم</li>

        </ul>

      </div>

      <div class="step">

        <img src="https://durnevesht.com/wp-content/uploads/2020/07/انجام-پروژه-سمینار.jpg" alt="بررسی پروژه">

        <div class="step-title">بررسی پروژه</div>

        <ul>

          <li>اختصاص پروژه به کارشناس متخصص</li>

          <li>بررسی و تحلیل پروژه</li>

          <li>ارسال زمان و هزینه توسط پشتیبان</li>

        </ul>

      </div>

      <div class="step">

        <img src="https://durnevesht.com/wp-content/uploads/2020/07/سایت-دورنوشت.jpg" alt="توافق نهایی">

        <div class="step-title">توافق نهایی</div>

        <ul>

          <li>توافق هزینه و زمان با مشتری</li>

          <li>پرداخت بیعانه</li>

          <li>شروع پروژه توسط مجری</li>

        </ul>

      </div>

      <div class="step">

        <img src="https://durnevesht.com/wp-content/uploads/2020/07/ثبت-سفارش-پروژه-آنلاین.png" alt="تحویل پروژه">

        <div class="step-title">تحویل پروژه</div>

        <ul>

          <li>تحویل فایل نهایی</li>

          <li>تسویه حساب کامل</li>

          <li>دریافت فایل‌های پروژه</li>

        </ul>

      </div>

    </div>

    <!-- بخش جدید درباره ما (جایگزین فوتر) -->

    <section class="about-section" aria-labelledby="about-title">

      <div class="about-header">

        <h2 id="about-title">پشتیبانی</h2>

        <div class="about-sub"> پشتیبانی 7/24 در تمامی روز های هفته </div>

      </div>

      <div>

        <strong style="font-family:IranSans">پشتیبانی 24 ساعته</strong>

        <div class="about-grid">

          <div class="about-left" aria-hidden="false">

            <div class="support-card" role="group" aria-label="ارتباط سریع">

              <a class="phone-icon" href="tel:09903414614" title="تماس با پشتیبانی: +989903414614" aria-label="تماس با پشتیبانی">

                <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

                  <path d="M6.6 10.8a15.07 15.07 0 006.6 6.6l2.2-2.2a1 1 0 011.0-.24c1.2.48 2.5.74 3.9.74a1 1 0 011 1V20a1 1 0 01-1 1C10.5 21 3 13.5 3 4A1 1 0 014 3h2.4a1 1 0 011 1c0 1.4.26 2.7.74 3.9a1 1 0 01-.24 1.02l-2.3 2.88z" />

                </svg>
                   <div style="font-size:.74rem;margin-top:6px;color:#02263a;">تماس</div>

              </a>

              <a class="tg-icon" href="https://t.me/Daneshjotype" target="_blank" rel="noopener noreferrer" title="پشتیبانی در تلگرام: @mohammdalikar" aria-label="تلگرام پشتیبانی">

                <svg viewBox="0 0 240 240" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

                  <g fill="none" fill-rule="evenodd">

                    <circle cx="120" cy="120" r="120" fill="#33A6DF"/>

                    <path d="M48 120l140-54-52 146s-22-44-33-65c-11-21-55-27-55-27z" fill="#fff"/>

                  </g>

                </svg>

                <div style="font-size:.74rem;margin-top:6px;color:#04486d;">تلگرام</div>

              </a>

      
          
          
          
          
          <a class="rubika-icon" href="https://rubika.ir/Daneshjotype" target="_blank" rel="noopener noreferrer" title="پشتیبانی در تلگرام: @mohammdalikar" aria-label="تلگرام پشتیبانی">


<svg id="rubika" data-name="rubika" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 495.37 543.04">

                  <g fill="none" fill-rule="evenodd">

                  
<path d="M246.07,0h1.76c.48,42.73-.25,128.44-.25,128.44-40.86-22.92-82-45.3-122.84-68.29q40.13-22.81,80.32-45.51c12.69-7.16,26.33-13.31,41-14.64Z" fill="#b8ce01"/><path d="M247.73,0h3C266.62,1.43,281,9,294.67,16.68Q332.91,38.25,371.05,60c-41,22.73-82.45,45.82-123.51,68.48-.35-42.73.63-85.77.15-128.5Z" fill="#7db425"/><path d="M124.77,60.11,247.61,128.4,123.92,200.66s-.06-45.85.08-68.71C123.89,108.21,124.77,60.11,124.77,60.11Z" fill="#f6a925"/><path d="M371.19,60l.35.19c-.1,42.59,0,85.18,0,127.77-.07,4.17-.11,12.77-.11,12.77L247.62,128.45S330.2,82.76,371.23,60Z" fill="#35ac9d"/><path d="M371.44,60.21c27.28,15.51,54.37,31.36,81.47,47.17,13.11,7.36,27,15.52,34.16,29.39-38.38,21.25-115.68,64-115.68,64s-.06-8.61,0-12.78q0-63.89,0-127.77Z" fill="#59d6bd"/><path d="M46.5,105c25.65-15,78.19-44.88,78.19-44.88L124,200.66S47,158.21,8.71,137C17.05,122.13,32.11,113.12,46.5,105Z" fill="#ef7414"/><path d="M247.5,128.44l123.81,72.3s-39.84,22-59.62,32.64c-21.14,12-64.09,35.82-64.09,35.82L123.94,200.66Z" fill="#fff"/><path d="M0,193C.11,174.17-.23,154.15,8.66,137,47,158.21,123.92,200.66,123.92,200.66,82.55,224.58,41.38,248.86,0,272.81,0,246.21,0,219.62,0,193Z" fill="#e74b50"/><path d="M487.07,136.77c7.54,14.1,8.64,30.5,8.22,46.19v90.11L371.41,200.76S448.69,158,487.07,136.77Z" fill="#794387"/><path d="M123.92,200.66c.19-.08,123.66,68.54,123.66,68.54s0,71.69.07,106.76c.2,11.29-.07,34.11-.07,34.11-41.27-22.78-82.32-45.76-123.6-68.54l-.07-.31V200.66Z" fill="#e4e4e4"/><path d="M0,272.81c41.35-24,82.52-48.23,123.89-72.15q-.06,70.29,0,140.56c-6.35-2.65-12.13-6.43-18.19-9.64C70.5,312.21,35.38,292.39,0,273.21v-.4Z" fill="#794387"/><path d="M371.39,200.76v86.18c-.13,18.27.46,36.47,0,54.73-41.21,22.4-123.82,68.4-123.82,68.4s.27-22.82.07-34.11c0-35.07-.07-106.76-.07-106.76Z" fill="#f1f1f1"/><path d="M371.39,200.76s123.88,72.14,123.88,72.31c-41.17,22.82-123.87,68.6-123.87,68.6h0c.46-18.26-.13-36.46,0-54.73V200.76Z" fill="#4c3683"/><path d="M0,273.21c35.36,19.21,70.43,39,105.7,58.4,6.06,3.21,11.84,7,18.19,9.64l.07.31Q67,374.79,10,408.05C6,402,4,394.86,2.53,387.8.14,376,0,364,0,352v-78.8Z" fill="#4c3683"/><path d="M495.27,273.07c.06,27.65,0,55.3,0,82.95.4,17.73-.12,36.62-9.57,52.25-34.2-20-114.33-66.6-114.33-66.6S454.1,295.89,495.27,273.07Z" fill="#e74b50"/><path d="M10,408Q67,374.72,124,341.53c-.25,46.83.08,93.67-.16,140.49q-40.35-22.75-80.49-45.86C30.82,428.76,18,420.53,10,408Z" fill="#0f68a0"/><path d="M124,341.53c41.28,22.78,82.33,45.76,123.6,68.54-41.2,24-123.7,72-123.76,71.95.24-46.82-.09-93.66.16-140.49Z" fill="#49bdca"/><path d="M371.2,341.76l.2-.09c.12,46.84-.25,93.69.19,140.53l-.31.15c-32.66-19.51-65.71-38.4-98.52-57.68-8.26-4.7-25.18-14.6-25.18-14.6S330,364.21,371.2,341.76Z" fill="#f6a925"/><path d="M371.4,341.67h0c3.65,2.49,80.13,46.62,114.33,66.6-4.86,8.3-12.56,14.39-20.32,19.84-12.52,8.42-25.88,15.47-38.9,23.05-18.31,10.35-36.5,20.91-54.92,31-.44-46.84-.07-93.69-.19-140.53Z" fill="#ef7414"/><path d="M247.58,410.07V543c-10.25-1.51-21.42-3.87-30.5-9.08C186,516.66,154.81,499.5,123.82,482,165,458,206.38,434.12,247.58,410.07Z" fill="#7db425"/><path d="M247.58,410.07s16.92,9.9,25.18,14.6c32.81,19.28,65.86,38.17,98.52,57.68q-47.79,26.44-95.57,53A62.47,62.47,0,0,1,249.84,543h-2.26Z" fill="#b8ce01"/><path d="M602.83,233.66" fill="#f1f1f1"/></svg>




                  </g>

                </svg>

                <div style="font-size:.74rem;margin-top:6px;color:#04486d;">روبیکا</div>

              </a>
          
           
              
              
              
              
          </div>
              
        </div>
              
          
          
          
          
          
          
          
          
          
          
          
          
          

          <div class="about-content" aria-live="polite">

            <p>

              ما در دانشجو تایپ متعهد به ارائه پشتیبانی صادقانه و سریع هستیم. هر سوال، سفارش یا مشکلی دارید، تنها یک تماس یا پیام تا حل آن فاصله دارید.

            </p>

            <div class="about-box" role="region" aria-label="باکس ویرایش‌پذیر">

              <div class="about-box-content" contenteditable="true" aria-multiline="true" spellcheck="true">
              </div>

            </div>

            <div class="media-row" role="list">

              <div class="media-item phone" role="listitem" aria-label="تماس سریع">

                <a class="icon-wrap" href="tel:+989903414614" title="تماس: +989903414614" aria-label="تماس تلفنی">

                  <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

                    <rect x="7" y="2" width="10" height="20" rx="2" fill="#01263a"></rect>

                    <circle cx="12" cy="19" r="0.9" fill="#9bd8ff"></circle>

                  </svg>

                </a>
                
                
                

                <div>

                  <div class="label">تماس سریع</div>

                  <div class="meta">+989903414614</div>

                </div>

              </div>
              
              
              
              
              
              
              
              
              
              
              
              
              
              

              <div class="media-item tg" role="listitem" aria-label="تلگرام">

                <a class="icon-wrap" href="https://t.me/Daneshjotype" target="_blank" rel="noopener noreferrer" title="تلگرام: @mohammdalikar" aria-label="تلگرام">

                  <svg width="22" height="22" viewBox="0 0 240 240" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">

                    <circle cx="120" cy="120" r="120" fill="#33A6DF"/>

                    <path d="M48 120l140-54-52 146s-22-44-33-65c-11-21-55-27-55-27z" fill="#fff"/>

                  </svg>

                </a>

                <div>

                  <div class="label">پشتیبانی تلگرام</div>

                  <div class="meta">@Daneshjotype</div>

                </div>

              </div>

            </div>

          </div>

        </div>

        <div class="about-box" style="margin-top:20px;">

          <div class="modern-footer">

            <div class="credits">© <?= date('Y') ?> دانشجو تایپ — همه حقوق محفوظ است.</div>

            <div class="small-links">

            </div>

          </div>

        </div>

      </div>

    </section>

  </main>

  <!-- اسکریپت‌ها (تایپ‌رایتر، پس‌زمینه ذرات، fallback تصویر، کپی باکس) — فقط یک‌بار درج شدند -->

  <script>

    // تایپ‌رایتر برای h2#ch-typewriter (ایزوله)

    (function(){

      const texts = ["تایپ فوری","تحقیق دانشجویی","ترجمه تخصصی","پاورپوینت حرفه‌ای"];

      let i = 0, j = 0, current = "", isDeleting = false;

      const speed = 100, pause = 1200;

      const typewriter = document.getElementById("ch-typewriter");

      function typeEffect() {

        if (!typewriter) return;

        if (!isDeleting && j <= texts[i].length) {

          current = texts[i].substring(0, j++);

          typewriter.textContent = current;

          setTimeout(typeEffect, speed);

        } else if (isDeleting && j >= 0) {

          current = texts[i].substring(0, j--);

          typewriter.textContent = current;

          setTimeout(typeEffect, speed / 2);

        } else {

          if (!isDeleting) { isDeleting = true; setTimeout(typeEffect, pause); }

          else { isDeleting = false; i = (i + 1) % texts.length; setTimeout(typeEffect, 300); }

        }

      }

      window.addEventListener('DOMContentLoaded', function(){ setTimeout(typeEffect, 120); });

    })();

    // پس‌زمینه ذرات (فقط canvas با id ch-bg-canvas)

    (function(){

      const canvas = document.getElementById("ch-bg-canvas");

      if(!canvas) return;

      const ctx = canvas.getContext("2d");

      let w,h,particles=[];

      function resize(){ w = canvas.width = window.innerWidth; h = canvas.height = canvas.clientHeight || canvas.offsetHeight || 280; }

      window.addEventListener("resize", resize); resize();

      class Particle{

        constructor(){

          this.x = Math.random()*w;

          this.y = Math.random()*h;

          this.r = Math.random()*3+1;

          this.dx = (Math.random()-0.5)*0.6;

          this.dy = (Math.random()-0.5)*0.6;

        }

        move(){

          this.x += this.dx; this.y += this.dy;

          if(this.x < 0 || this.x > w) this.dx *= -1;

          if(this.y < 0 || this.y > h) this.dy *= -1;

        }

        draw(){

          ctx.beginPath();

          ctx.arc(this.x, this.y, this.r, 0, Math.PI*2);

          ctx.fillStyle = "rgba(255,255,255,0.8)";

          ctx.fill();

        }

      }

      particles = [];

      for(let k=0;k<80;k++) particles.push(new Particle());

      function animate(){

        ctx.clearRect(0,0,w,h);

        let grad = ctx.createLinearGradient(0,0,w,h);

        grad.addColorStop(0,"#ff004d33");

        grad.addColorStop(1,"#3b82f633");

        ctx.fillStyle = grad;

        ctx.fillRect(0,0,w,h);

        for(let p of particles){ p.move(); p.draw(); }

        for(let a=0;a<particles.length;a++){

          for(let b=a+1;b<particles.length;b++){

            let dx = particles[a].x - particles[b].x;

            let dy = particles[a].y - particles[b].y;

            let dist = Math.sqrt(dx*dx + dy*dy);

            if(dist < 100){

              ctx.beginPath();

              ctx.moveTo(particles[a].x, particles[a].y);

              ctx.lineTo(particles[b].x, particles[b].y);

              ctx.strokeStyle = "rgba(255,255,255," + (1-dist/100) + ")";

              ctx.lineWidth = 0.5;

              ctx.stroke();

            }

          }

        }

        requestAnimationFrame(animate);

      }

      animate();

    })();

    // تلاش برای رفع مشکل پروتکل (mixed-content) و تنظیم fallback در صورت لود نشدن لوگو

    (function(){

      const img = document.getElementById('ch-site-logo');

      if(!img) return;

      function finalFallback(){

        img.onerror = null;

        img.src = '/assets/images/logo-fallback.png';

      }

      img.addEventListener('error', function handler(){

        try {

          const isPageHttps = location.protocol === 'https:';

          if(isPageHttps && img.src.indexOf('http:') === 0){

            const httpsSrc = img.src.replace(/^http:/, 'https:');

            console.info('Retrying logo with https:', httpsSrc);

            img.removeEventListener('error', handler);

            img.src = httpsSrc;

            return;

          }

        } catch(e){ /* ignore */ }

        finalFallback();

      });

    })();

    // کپی متن باکس درباره ما

    function copyAboutBox(){

      const el = document.querySelector('.about-box-content');

      if(!el) return;

      const sel = window.getSelection();

      const range = document.createRange();

      range.selectNodeContents(el);

      sel.removeAllRanges();

      sel.addRange(range);

      try {

        document.execCommand('copy');

        sel.removeAllRanges();

        alert('متن کپی شد.');

      } catch(e) {

        alert('مرورگر شما از کپی خودکار پشتیبانی نکرد. متن را به‌صورت دستی انتخاب کنید.');

      }

    }

    // ترکینگ ساده برای لینک‌های تماس

    (function(){

      document.addEventListener('click', function(e){

        const a = e.target.closest('a');

        if(!a) return;

        if(a.href && (a.href.indexOf('tel:')===0 || a.href.indexOf('t.me')!==-1)){

          console.info('support-contact: ', a.href);

        }

      });

    })();

  </script>

</body>

</html>
<!-- partial -->
  
</body>
</html>
