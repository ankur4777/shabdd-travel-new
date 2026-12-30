@extends('layouts.app')

{{-- Seasonal snowfall and fireworks, scoped to the homepage hero only. --}}
@push('styles')
<style>
    .st-hero .st-newyear-2027 {
        position: relative;
        max-width: 100%;
        margin: 0 0 23px;
        color: #fff;
        text-shadow: 0 2px 6px rgba(15, 23, 42, .9), 0 0 24px rgba(196, 230, 255, .4);
    }
    .st-hero .st-newyear-2027__title {
        display: flex;
        align-items: baseline;
        flex-wrap: wrap;
        column-gap: .3em;
        font-size: clamp(1.45rem, 3vw, 2.65rem);
        font-weight: 800;
        line-height: 1.15;
        letter-spacing: -.025em;
        color: #ffe4a8;
    }
    .st-hero .st-newyear-2027__words {
        display: inline-block;
        color: #ffe4a8;
        animation: st-newyear-text-color 6s ease-in-out infinite;
    }
    .st-hero .st-newyear-2027__year {
        font-size: 1.2em;
        color: #ffe2a0;
        text-shadow: 0 2px 7px rgba(15, 23, 42, .8), 0 0 20px rgba(255, 220, 138, .55);
        display: inline-block;
        transform-origin: center bottom;
        animation: st-newyear-year-glow 2.8s ease-in-out infinite alternate, st-newyear-year-float 3.6s ease-in-out infinite;
    }
    .st-hero .st-newyear-2027__tagline {
        display: block;
        margin-top: 6px;
        color: #fff;
        font-size: clamp(.8rem, 1.15vw, 1rem);
        font-weight: 600;
        line-height: 1.45;
    }
    .st-hero .st-newyear-snow {
        position: absolute;
        inset: 0;
        z-index: 0;
        overflow: hidden;
        pointer-events: none;
        background: linear-gradient(150deg, rgba(16, 36, 65, .18), transparent 65%);
    }
    .st-hero .st-newyear-snow ~ .st-hero-inner {
        position: relative;
        z-index: 1;
    }
    .st-hero .st-newyear-snow__flake {
        position: absolute;
        top: 0;
        bottom: 0;
        left: var(--x);
        width: var(--size);
        animation: st-newyear-snow-fall var(--speed) linear var(--delay) infinite;
        opacity: var(--alpha);
    }
    .st-hero .st-newyear-snow__flake::before {
        content: '';
        position: absolute;
        top: -16px;
        left: 0;
        width: var(--size);
        height: var(--size);
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 0 6px rgba(224, 242, 254, .85);
    }
    .st-hero .st-newyear-snow__flake:nth-child(7n)::before {
        content: '❄';
        width: auto;
        height: auto;
        background: transparent;
        box-shadow: none;
        color: #fff;
        font-size: 15px;
        line-height: 1;
        text-shadow: 0 0 7px rgba(225, 244, 255, .75);
    }
    .st-hero .st-newyear-fireworks {
        position: absolute;
        inset: 0;
        z-index: 0;
        overflow: hidden;
        pointer-events: none;
    }
    .st-hero .st-newyear-firework {
        position: absolute;
        left: var(--fx);
        top: var(--fy);
        width: clamp(100px, 19vw, 230px);
        aspect-ratio: 1;
        transform: translate(-50%, -50%);
        color: var(--firework-color);
    }
    .st-hero .st-newyear-firework svg {
        display: block;
        width: 100%;
        height: 100%;
        overflow: visible;
        opacity: 0;
        transform-origin: center;
        animation: st-newyear-firework-burst var(--period) ease-out var(--phase) infinite;
    }
    .st-hero .st-newyear-firework .st-newyear-firework__rays {
        stroke: currentColor;
        stroke-width: 1.5;
        stroke-linecap: round;
        fill: none;
    }
    .st-hero .st-newyear-firework .st-newyear-firework__sparks {
        fill: currentColor;
    }
    @keyframes st-newyear-firework-burst {
        0%, 5% { opacity: 0; transform: scale(.1); }
        12% { opacity: .9; transform: scale(.38); }
        24% { opacity: .8; transform: scale(.72); }
        49% { opacity: .25; transform: scale(1.05); }
        66%, 100% { opacity: 0; transform: scale(1.23); }
    }
    @keyframes st-newyear-text-color {
        0%, 100% { color: #ffe4a8; text-shadow: 0 2px 6px #172033, 0 0 18px rgba(255, 206, 110, .55); }
        33% { color: #ffb9c5; text-shadow: 0 2px 6px #172033, 0 0 18px rgba(255, 130, 160, .55); }
        66% { color: #b8e9ff; text-shadow: 0 2px 6px #172033, 0 0 18px rgba(125, 211, 252, .55); }
    }
    @keyframes st-newyear-year-float {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-3px) scale(1.035); }
    }
    @keyframes st-newyear-snow-fall {
        0% { transform: translate3d(0, -3%, 0); }
        50% { transform: translate3d(var(--drift), 50%, 0); }
        100% { transform: translate3d(0, 104%, 0); }
    }
    @keyframes st-newyear-year-glow {
        from { text-shadow: 0 2px 7px rgba(15, 23, 42, .8), 0 0 12px rgba(255, 220, 138, .3); }
        to { text-shadow: 0 2px 7px rgba(15, 23, 42, .8), 0 0 24px rgba(255, 220, 138, .7); }
    }
    @media (max-width: 575.98px) {
        .st-hero .st-newyear-2027 { margin-bottom: 16px; }
        .st-hero .st-newyear-snow__flake:nth-child(n+21) { display: none; }
        .st-hero .st-newyear-firework { width: 110px; }
        .st-hero .st-newyear-firework:nth-child(n+4) { display: none; }
    }
    @media (prefers-reduced-motion: reduce) {
        .st-hero .st-newyear-snow,
        .st-hero .st-newyear-fireworks { display: none; }
        .st-hero .st-newyear-2027__words,
        .st-hero .st-newyear-2027__year { animation: none; }
    }
</style>
@endpush

@section('content')
    <section class="st-hero" data-hero-media="video" style="--hero-image:none;">
        <!-- Switch to video background by setting data-hero-media="video" -->
        <!-- Add your image URL in --hero-image and add your video source below -->
        {{-- Seasonal video and effects display through 7 January 2027 (IST). --}}
        @php
            $newYearDate = now('Asia/Kolkata')->toDateString();
            $showNewYear2027 = $newYearDate >= '2026-12-30' && $newYearDate < '2027-01-08';
            $newYearVideo = 'images/shabdd-travels-new-year-2027-background.mp4';
            $useNewYearVideo = $showNewYear2027 && is_file(public_path($newYearVideo));
        @endphp
        <video class="st-hero-video" autoplay muted loop playsinline>
            @if($useNewYearVideo)
                <source src="{{ asset($newYearVideo) }}" type="video/mp4">
            @endif
            <source src="{{ asset('images/hero-bg-video.mp4') }}" type="video/mp4">
        </video>

        <div class="st-hero-overlay" aria-hidden="true"></div>

        @if($showNewYear2027)
            <div class="st-newyear-snow" aria-hidden="true">
                <span class="st-newyear-snow__flake" style="--x:3%;--size:3px;--speed:8s;--delay:-0s;--drift:12px;--alpha:0.45;"></span>
                <span class="st-newyear-snow__flake" style="--x:40%;--size:4px;--speed:12s;--delay:-1.9s;--drift:-19px;--alpha:0.75;"></span>
                <span class="st-newyear-snow__flake" style="--x:77%;--size:5px;--speed:16s;--delay:-3.8s;--drift:26px;--alpha:0.55;"></span>
                <span class="st-newyear-snow__flake" style="--x:15%;--size:6px;--speed:11s;--delay:-5.7s;--drift:-33px;--alpha:0.85;"></span>
                <span class="st-newyear-snow__flake" style="--x:52%;--size:7px;--speed:15s;--delay:-7.6s;--drift:40px;--alpha:0.65;"></span>
                <span class="st-newyear-snow__flake" style="--x:89%;--size:8px;--speed:10s;--delay:-9.5s;--drift:-12px;--alpha:0.45;"></span>
                <span class="st-newyear-snow__flake" style="--x:27%;--size:3px;--speed:14s;--delay:-11.4s;--drift:19px;--alpha:0.75;"></span>
                <span class="st-newyear-snow__flake" style="--x:64%;--size:4px;--speed:9s;--delay:-13.3s;--drift:-26px;--alpha:0.55;"></span>
                <span class="st-newyear-snow__flake" style="--x:2%;--size:5px;--speed:13s;--delay:-0.2s;--drift:33px;--alpha:0.85;"></span>
                <span class="st-newyear-snow__flake" style="--x:39%;--size:6px;--speed:8s;--delay:-2.1s;--drift:-40px;--alpha:0.65;"></span>
                <span class="st-newyear-snow__flake" style="--x:76%;--size:7px;--speed:12s;--delay:-4s;--drift:12px;--alpha:0.45;"></span>
                <span class="st-newyear-snow__flake" style="--x:14%;--size:8px;--speed:16s;--delay:-5.9s;--drift:-19px;--alpha:0.75;"></span>
                <span class="st-newyear-snow__flake" style="--x:51%;--size:3px;--speed:11s;--delay:-7.8s;--drift:26px;--alpha:0.55;"></span>
                <span class="st-newyear-snow__flake" style="--x:88%;--size:4px;--speed:15s;--delay:-9.7s;--drift:-33px;--alpha:0.85;"></span>
                <span class="st-newyear-snow__flake" style="--x:26%;--size:5px;--speed:10s;--delay:-11.6s;--drift:40px;--alpha:0.65;"></span>
                <span class="st-newyear-snow__flake" style="--x:63%;--size:6px;--speed:14s;--delay:-13.5s;--drift:-12px;--alpha:0.45;"></span>
                <span class="st-newyear-snow__flake" style="--x:1%;--size:7px;--speed:9s;--delay:-0.4s;--drift:19px;--alpha:0.75;"></span>
                <span class="st-newyear-snow__flake" style="--x:38%;--size:8px;--speed:13s;--delay:-2.3s;--drift:-26px;--alpha:0.55;"></span>
                <span class="st-newyear-snow__flake" style="--x:75%;--size:3px;--speed:8s;--delay:-4.2s;--drift:33px;--alpha:0.85;"></span>
                <span class="st-newyear-snow__flake" style="--x:13%;--size:4px;--speed:12s;--delay:-6.1s;--drift:-40px;--alpha:0.65;"></span>
                <span class="st-newyear-snow__flake" style="--x:50%;--size:5px;--speed:16s;--delay:-8s;--drift:12px;--alpha:0.45;"></span>
                <span class="st-newyear-snow__flake" style="--x:87%;--size:6px;--speed:11s;--delay:-9.9s;--drift:-19px;--alpha:0.75;"></span>
                <span class="st-newyear-snow__flake" style="--x:25%;--size:7px;--speed:15s;--delay:-11.8s;--drift:26px;--alpha:0.55;"></span>
                <span class="st-newyear-snow__flake" style="--x:62%;--size:8px;--speed:10s;--delay:-13.7s;--drift:-33px;--alpha:0.85;"></span>
                <span class="st-newyear-snow__flake" style="--x:0%;--size:3px;--speed:14s;--delay:-0.6s;--drift:40px;--alpha:0.65;"></span>
                <span class="st-newyear-snow__flake" style="--x:37%;--size:4px;--speed:9s;--delay:-2.5s;--drift:-12px;--alpha:0.45;"></span>
                <span class="st-newyear-snow__flake" style="--x:74%;--size:5px;--speed:13s;--delay:-4.4s;--drift:19px;--alpha:0.75;"></span>
                <span class="st-newyear-snow__flake" style="--x:12%;--size:6px;--speed:8s;--delay:-6.3s;--drift:-26px;--alpha:0.55;"></span>
                <span class="st-newyear-snow__flake" style="--x:49%;--size:7px;--speed:12s;--delay:-8.2s;--drift:33px;--alpha:0.85;"></span>
                <span class="st-newyear-snow__flake" style="--x:86%;--size:8px;--speed:16s;--delay:-10.1s;--drift:-40px;--alpha:0.65;"></span>
                <span class="st-newyear-snow__flake" style="--x:24%;--size:3px;--speed:11s;--delay:-12s;--drift:12px;--alpha:0.45;"></span>
                <span class="st-newyear-snow__flake" style="--x:61%;--size:4px;--speed:15s;--delay:-13.9s;--drift:-19px;--alpha:0.75;"></span>
                <span class="st-newyear-snow__flake" style="--x:98%;--size:5px;--speed:10s;--delay:-0.8s;--drift:26px;--alpha:0.55;"></span>
                <span class="st-newyear-snow__flake" style="--x:36%;--size:6px;--speed:14s;--delay:-2.7s;--drift:-33px;--alpha:0.85;"></span>
                <span class="st-newyear-snow__flake" style="--x:73%;--size:7px;--speed:9s;--delay:-4.6s;--drift:40px;--alpha:0.65;"></span>
            </div>
            <div class="st-newyear-fireworks" aria-hidden="true">
                <span class="st-newyear-firework" style="--fx:12%;--fy:13%;--firework-color:#ffd166;--period:6.8s;--phase:-1s;"><svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><path class="st-newyear-firework__rays" d="M63.00 50.00 L80.00 50.00 M64.78 56.12 L81.41 63.01 M63.44 63.44 L76.87 76.87 M54.97 62.01 L66.07 88.80 M50.00 66.00 L50.00 80.00 M42.73 67.55 L36.99 81.41 M40.81 59.19 L23.13 76.87 M35.22 56.12 L11.20 66.07 M31.00 50.00 L20.00 50.00 M37.99 45.03 L18.59 36.99 M38.69 38.69 L23.13 23.13 M42.73 32.45 L33.93 11.20 M50.00 37.00 L50.00 20.00 M56.12 35.22 L63.01 18.59 M63.44 36.56 L76.87 23.13 M62.01 45.03 L88.80 33.93"/><g class="st-newyear-firework__sparks"><circle cx="92.79" cy="54.29" r="1.45"/><circle cx="89.65" cy="71.29" r="0.85"/><circle cx="79.75" cy="86.39" r="0.85"/><circle cx="62.41" cy="91.17" r="1.45"/><circle cx="45.51" cy="94.78" r="0.85"/><circle cx="27.77" cy="91.41" r="0.85"/><circle cx="16.71" cy="77.22" r="1.45"/><circle cx="6.91" cy="62.98" r="0.85"/><circle cx="3.23" cy="45.31" r="0.85"/><circle cx="12.11" cy="29.66" r="1.45"/><circle cx="21.52" cy="15.16" r="0.85"/><circle cx="36.44" cy="5.00" r="0.85"/><circle cx="54.29" cy="7.21" r="1.45"/><circle cx="71.29" cy="10.35" r="0.85"/><circle cx="86.39" cy="20.25" r="0.85"/><circle cx="91.17" cy="37.59" r="1.45"/></g></svg></span>
                <span class="st-newyear-firework" style="--fx:83%;--fy:10%;--firework-color:#fda4af;--period:7.9s;--phase:-4.1s;"><svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><path class="st-newyear-firework__rays" d="M62.89 51.69 L79.75 53.89 M63.86 57.99 L79.46 66.97 M61.58 65.06 L73.16 80.13 M53.38 62.55 L60.91 90.56 M47.93 65.86 L46.11 79.75 M40.51 66.46 L33.03 79.46 M39.69 57.92 L19.87 73.16 M34.55 54.16 L9.44 60.91 M31.16 47.54 L20.25 46.11 M38.74 43.51 L20.54 33.03 M40.25 37.32 L26.84 19.87 M45.07 31.65 L39.09 9.44 M51.69 37.11 L53.89 20.25 M57.99 36.14 L66.97 20.54 M65.06 38.42 L80.13 26.84 M62.55 46.62 L90.56 39.09"/><g class="st-newyear-firework__sparks"><circle cx="91.87" cy="59.80" r="1.45"/><circle cx="86.55" cy="76.25" r="0.85"/><circle cx="74.78" cy="89.94" r="0.85"/><circle cx="56.97" cy="92.43" r="1.45"/><circle cx="39.74" cy="93.81" r="0.85"/><circle cx="22.59" cy="88.18" r="0.85"/><circle cx="13.46" cy="72.67" r="1.45"/><circle cx="5.59" cy="57.29" r="0.85"/><circle cx="4.24" cy="39.29" r="0.85"/><circle cx="15.07" cy="24.92" r="1.45"/><circle cx="26.27" cy="11.76" r="0.85"/><circle cx="42.39" cy="3.62" r="0.85"/><circle cx="59.80" cy="8.13" r="1.45"/><circle cx="76.25" cy="13.45" r="0.85"/><circle cx="89.94" cy="25.22" r="0.85"/><circle cx="92.43" cy="43.03" r="1.45"/></g></svg></span>
                <span class="st-newyear-firework" style="--fx:48%;--fy:11%;--firework-color:#bae6fd;--period:8.4s;--phase:-2.6s;"><svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><path class="st-newyear-firework__rays" d="M63.00 50.00 L80.00 50.00 M64.78 56.12 L81.41 63.01 M63.44 63.44 L76.87 76.87 M54.97 62.01 L66.07 88.80 M50.00 66.00 L50.00 80.00 M42.73 67.55 L36.99 81.41 M40.81 59.19 L23.13 76.87 M35.22 56.12 L11.20 66.07 M31.00 50.00 L20.00 50.00 M37.99 45.03 L18.59 36.99 M38.69 38.69 L23.13 23.13 M42.73 32.45 L33.93 11.20 M50.00 37.00 L50.00 20.00 M56.12 35.22 L63.01 18.59 M63.44 36.56 L76.87 23.13 M62.01 45.03 L88.80 33.93"/><g class="st-newyear-firework__sparks"><circle cx="92.79" cy="54.29" r="1.45"/><circle cx="89.65" cy="71.29" r="0.85"/><circle cx="79.75" cy="86.39" r="0.85"/><circle cx="62.41" cy="91.17" r="1.45"/><circle cx="45.51" cy="94.78" r="0.85"/><circle cx="27.77" cy="91.41" r="0.85"/><circle cx="16.71" cy="77.22" r="1.45"/><circle cx="6.91" cy="62.98" r="0.85"/><circle cx="3.23" cy="45.31" r="0.85"/><circle cx="12.11" cy="29.66" r="1.45"/><circle cx="21.52" cy="15.16" r="0.85"/><circle cx="36.44" cy="5.00" r="0.85"/><circle cx="54.29" cy="7.21" r="1.45"/><circle cx="71.29" cy="10.35" r="0.85"/><circle cx="86.39" cy="20.25" r="0.85"/><circle cx="91.17" cy="37.59" r="1.45"/></g></svg></span>
                <span class="st-newyear-firework" style="--fx:94%;--fy:67%;--firework-color:#ffe4a8;--period:9.2s;--phase:-5.4s;"><svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><path class="st-newyear-firework__rays" d="M62.89 51.69 L79.75 53.89 M63.86 57.99 L79.46 66.97 M61.58 65.06 L73.16 80.13 M53.38 62.55 L60.91 90.56 M47.93 65.86 L46.11 79.75 M40.51 66.46 L33.03 79.46 M39.69 57.92 L19.87 73.16 M34.55 54.16 L9.44 60.91 M31.16 47.54 L20.25 46.11 M38.74 43.51 L20.54 33.03 M40.25 37.32 L26.84 19.87 M45.07 31.65 L39.09 9.44 M51.69 37.11 L53.89 20.25 M57.99 36.14 L66.97 20.54 M65.06 38.42 L80.13 26.84 M62.55 46.62 L90.56 39.09"/><g class="st-newyear-firework__sparks"><circle cx="91.87" cy="59.80" r="1.45"/><circle cx="86.55" cy="76.25" r="0.85"/><circle cx="74.78" cy="89.94" r="0.85"/><circle cx="56.97" cy="92.43" r="1.45"/><circle cx="39.74" cy="93.81" r="0.85"/><circle cx="22.59" cy="88.18" r="0.85"/><circle cx="13.46" cy="72.67" r="1.45"/><circle cx="5.59" cy="57.29" r="0.85"/><circle cx="4.24" cy="39.29" r="0.85"/><circle cx="15.07" cy="24.92" r="1.45"/><circle cx="26.27" cy="11.76" r="0.85"/><circle cx="42.39" cy="3.62" r="0.85"/><circle cx="59.80" cy="8.13" r="1.45"/><circle cx="76.25" cy="13.45" r="0.85"/><circle cx="89.94" cy="25.22" r="0.85"/><circle cx="92.43" cy="43.03" r="1.45"/></g></svg></span>
                <span class="st-newyear-firework" style="--fx:7%;--fy:74%;--firework-color:#ddd6fe;--period:8.7s;--phase:-7s;"><svg viewBox="0 0 100 100" aria-hidden="true" focusable="false"><path class="st-newyear-firework__rays" d="M63.00 50.00 L80.00 50.00 M64.78 56.12 L81.41 63.01 M63.44 63.44 L76.87 76.87 M54.97 62.01 L66.07 88.80 M50.00 66.00 L50.00 80.00 M42.73 67.55 L36.99 81.41 M40.81 59.19 L23.13 76.87 M35.22 56.12 L11.20 66.07 M31.00 50.00 L20.00 50.00 M37.99 45.03 L18.59 36.99 M38.69 38.69 L23.13 23.13 M42.73 32.45 L33.93 11.20 M50.00 37.00 L50.00 20.00 M56.12 35.22 L63.01 18.59 M63.44 36.56 L76.87 23.13 M62.01 45.03 L88.80 33.93"/><g class="st-newyear-firework__sparks"><circle cx="92.79" cy="54.29" r="1.45"/><circle cx="89.65" cy="71.29" r="0.85"/><circle cx="79.75" cy="86.39" r="0.85"/><circle cx="62.41" cy="91.17" r="1.45"/><circle cx="45.51" cy="94.78" r="0.85"/><circle cx="27.77" cy="91.41" r="0.85"/><circle cx="16.71" cy="77.22" r="1.45"/><circle cx="6.91" cy="62.98" r="0.85"/><circle cx="3.23" cy="45.31" r="0.85"/><circle cx="12.11" cy="29.66" r="1.45"/><circle cx="21.52" cy="15.16" r="0.85"/><circle cx="36.44" cy="5.00" r="0.85"/><circle cx="54.29" cy="7.21" r="1.45"/><circle cx="71.29" cy="10.35" r="0.85"/><circle cx="86.39" cy="20.25" r="0.85"/><circle cx="91.17" cy="37.59" r="1.45"/></g></svg></span>
            </div>
        @endif

        <div class="container st-hero-inner">
            <div class="st-hero-copy">
                @if($showNewYear2027)
                    <div class="st-newyear-2027">
                        <strong class="st-newyear-2027__title"><span class="st-newyear-2027__words">Happy New Year</span> <span class="st-newyear-2027__year">2027</span></strong>
                        <span class="st-newyear-2027__tagline">New year. New destinations. New memories.</span>
                    </div>
                @endif

                <h1 class="st-hero-title">
                    Explore The World<br>With SHABDD
                </h1>

                <p class="st-hero-text">
                    Customized travel experiences for unforgettable journeys. Discover hidden gems,
                    meet local experts, and create memories that last a lifetime.
                </p>

                <div class="st-hero-actions">
                    <a href="{{ route('packages.index') }}" class="btn st-hero-btn st-hero-btn-primary">Explore Tours</a>
                    <a href="{{ route('contact') }}" class="btn st-hero-btn st-hero-btn-outline">Customize Trip</a>
                </div>
            </div>

            <div class="st-hero-card">
                <h2 class="st-hero-card-title">Plan Your Journey</h2>

                <form action="#" method="get" class="st-hero-form">
                    <div class="st-field-group">
                        <label class="st-field-label" for="hero-destination">Destination</label>
                        <input id="hero-destination" type="text" class="form-control st-field-control"
                            placeholder="Where do you want to go?">
                    </div>

                    <div class="st-hero-form-row">
                        <div class="st-field-group">
                            <label class="st-field-label" for="hero-budget">Budget</label>
                            <select id="hero-budget" class="form-select st-field-control">
                                <option>Any Budget</option>
                                <option>Under 25,000</option>
                                <option>25,000 - 50,000</option>
                                <option>50,000 - 1,00,000</option>
                                <option>Luxury 1,00,000+</option>
                            </select>
                        </div>

                        <div class="st-field-group">
                            <label class="st-field-label" for="hero-duration">Duration</label>
                            <select id="hero-duration" class="form-select st-field-control">
                                <option>Any Duration</option>
                                <option>2 - 4 Days</option>
                                <option>5 - 7 Days</option>
                                <option>8 - 12 Days</option>
                                <option>12+ Days</option>
                            </select>
                        </div>
                    </div>

                    <div class="st-field-group">
                        <label class="st-field-label" for="hero-date">Travel Date</label>
                        <div class="st-date-field">
                            <input id="hero-date" type="date" min="{{ now('Asia/Kolkata')->toDateString() }}" class="form-control st-field-control">
                          
                            </span>
                        </div>
                    </div>

                    <button type="submit" class="btn st-hero-search-btn">Search Tours</button>
                </form>
            </div>
        </div>
    </section>

    <section id="offers" class="st-offers-slider-section" aria-label="Tourist offers">
        <div class="container">
            <div class="st-offers-rail-shell" data-offers-slider>
                <button class="st-offers-nav st-offers-nav--prev" type="button" data-offers-prev
                    aria-label="Previous offer">
                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                </button>

                <div class="st-offers-track" data-offers-track tabindex="0">
                    <div class="st-offers-strip" data-offers-strip>
                        <a class="st-offers-card st-offers-card--orange" href="{{ route('packages.index') }}"
                            style="--offer-image: url('{{ asset('images/packages-image/Amazon.webp') }}');">
                            <span class="st-offers-art st-offers-art--loop" aria-hidden="true"></span>
                            <span class="st-offers-art st-offers-art--dash" aria-hidden="true"></span>
                            <span class="st-offers-copy">
                                <span class="st-offers-code">Enjoy 15% Off</span>
                                <h2>Your long-awaited Japan trip!</h2>
                                <span class="st-offers-brand"><svg class="travel-inline-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 22s7-7 7-13a7 7 0 0 0-14 0c0 6 7 13 7 13Z"/><circle cx="12" cy="9" r="2.5"/></svg> shabdd travel</span>
                            </span>
                            <span class="st-offers-photo" aria-hidden="true"></span>
                        </a>

                        <a class="st-offers-card st-offers-card--purple" href="{{ route('packages.index') }}"
                            style="--offer-image: url('{{ asset('images/packages-image/Taiwan.jpg') }}');">
                            <span class="st-offers-art st-offers-art--spark" aria-hidden="true"></span>
                            <span class="st-offers-art st-offers-art--trail" aria-hidden="true"></span>
                            <span class="st-offers-copy">
                                <span class="st-offers-code">Enjoy 15% Off</span>
                                <h2>Your long-awaited Taiwan trip!</h2>
                                <span class="st-offers-brand"><svg class="travel-inline-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 22s7-7 7-13a7 7 0 0 0-14 0c0 6 7 13 7 13Z"/><circle cx="12" cy="9" r="2.5"/></svg> shabdd travel</span>
                            </span>
                            <span class="st-offers-photo" aria-hidden="true"></span>
                        </a>

                        <a class="st-offers-card st-offers-card--mint" href="{{ route('destinations.index') }}"
                            style="--offer-image: url('{{ asset('images/packages-image/Korea.webp') }}');">
                            <span class="st-offers-art st-offers-art--spark" aria-hidden="true"></span>
                            <span class="st-offers-art st-offers-art--orb" aria-hidden="true"></span>
                            <span class="st-offers-copy">
                                <span class="st-offers-code">Use Code: KOREA50</span>
                                <h2>Celebrate with a trip to Korea!</h2>
                                <span class="st-offers-brand"><svg class="travel-inline-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 22s7-7 7-13a7 7 0 0 0-14 0c0 6 7 13 7 13Z"/><circle cx="12" cy="9" r="2.5"/></svg> shabdd travel</span>
                            </span>
                            <span class="st-offers-photo" aria-hidden="true"></span>
                        </a>

                        <a class="st-offers-card st-offers-card--sunset" href="{{ route('packages.index') }}"
                            style="--offer-image: url('{{ asset('images/packages-image/Familiy.webp') }}');">
                            <span class="st-offers-art st-offers-art--loop" aria-hidden="true"></span>
                            <span class="st-offers-art st-offers-art--dash" aria-hidden="true"></span>
                            <span class="st-offers-copy">
                                <span class="st-offers-code">Weekend Deal</span>
                                <h2>Plan your next family escape!</h2>
                                <span class="st-offers-brand"><svg class="travel-inline-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 22s7-7 7-13a7 7 0 0 0-14 0c0 6 7 13 7 13Z"/><circle cx="12" cy="9" r="2.5"/></svg> shabdd travel</span>
                            </span>
                            <span class="st-offers-photo" aria-hidden="true"></span>
                        </a>
                    </div>
                </div>

                <button class="st-offers-nav st-offers-nav--next" type="button" data-offers-next
                    aria-label="Next offer">
                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </section>

    {{--
    ============================================================
    SECTION: Explore Destinations by Theme
    FILE: resources/views/partials/explore-themes.blade.php
    INCLUDE: @include('partials.explore-themes') in your page
    ============================================================
    --}}

    <section class="st-themes-section">
        <div class="st-themes-wrapper">

            {{-- ── Section Header ── --}}
            <div class="st-themes-header">
                <div class="st-themes-header-left">
                    <h2 class="st-themes-title">Pick Your Perfect Escape</h2>
                </div>
                <div class="st-themes-header-right">
                    <span class="bi bi-star-fill text-warning"></span>Trusted by 10,000+
                    <a class="st-themes-phone-number">Travelers Worldwide</a>
                </div>
            </div>

            {{-- ── Slider Track Container ── --}}
            <div class="st-themes-slider-outer" id="themesSliderOuter">

                {{-- Left Arrow (hidden on first load) --}}
                <button class="st-themes-arrow st-themes-arrow-left" id="themesArrowLeft" aria-label="Scroll left"
                    style="display:none;">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </button>

                {{-- Card Track --}}
                <div class="st-themes-track" id="themesTrack">

                    {{-- Card 1: Honeymoon --}}
                    <a href="{{ route('destinations.index', ['travel_style' => 'honeymoon']) }}" class="st-theme-card"
                        data-theme="honeymoon">
                        <div class="st-theme-card-img"
                            style="background-image: url('{{ asset('images/perfect/honeymoon.jpg') }}'); background-size: cover; background-position: center;">
                        </div>
                        <div class="st-theme-card-body">
                            <span class="st-theme-name">Honeymoon / Romantic</span>
                            <span class="st-theme-count">60+ destinations</span>
                        </div>
                    </a>

                    {{-- Card 2: Family --}}
                    <a href="{{ route('destinations.index', ['travel_style' => 'family']) }}" class="st-theme-card"
                        data-theme="family">

                         <div class="st-theme-card-img"
                            style="background-image: url('{{ asset('images/perfect/Family.jpg') }}'); background-size: cover; background-position: center;">
                        </div>
                        
                        <div class="st-theme-card-body">
                            <span class="st-theme-name">Family</span>
                            <span class="st-theme-count">70+ destinations</span>
                        </div>
                    </a>

                    {{-- Card 3: Friends / Group --}}
                    <a href="{{ route('destinations.index', ['travel_style' => 'friends']) }}" class="st-theme-card"
                        data-theme="friends">

                       <div class="st-theme-card-img"
                            style="background-image: url('{{ asset('images/perfect/friend.jpg') }}'); background-size: cover; background-position: center;">
                        </div>

                        <div class="st-theme-card-body">
                            <span class="st-theme-name">Friends / Group</span>
                            <span class="st-theme-count">10+ destinations</span>
                        </div>
                    </a>

                    {{-- Card 4: Solo --}}
                    <a href="{{ route('destinations.index', ['travel_style' => 'solo']) }}" class="st-theme-card"
                        data-theme="solo">
                        
                         <div class="st-theme-card-img"
                            style="background-image: url('{{ asset('images/perfect/Solo.jpg') }}'); background-size: cover; background-position: center;">
                        </div>
                      
                        <div class="st-theme-card-body">
                            <span class="st-theme-name">Solo</span>
                            <span class="st-theme-count">130+ destinations</span>
                        </div>
                    </a>

                    {{-- Card 5: Adventure --}}
                    <a href="{{ route('destinations.index', ['travel_style' => 'adventure']) }}" class="st-theme-card"
                        data-theme="adventure">

                       <div class="st-theme-card-img"
                            style="background-image: url('{{ asset('images/perfect/Advanture.jpg') }}'); background-size: cover; background-position: center;">
                        </div>
                        
                        <div class="st-theme-card-body">
                            <span class="st-theme-name">Adventure</span>
                            <span class="st-theme-count">30+ destinations</span>
                        </div>
                    </a>

                    {{-- Card 6: Nature --}}
                    <a href="{{ route('destinations.index', ['travel_style' => 'nature']) }}" class="st-theme-card"
                        data-theme="nature">
                      
                         <div class="st-theme-card-img"
                            style="background-image: url('{{ asset('/images/perfect/nature.avif') }}'); background-size: cover; background-position: center;">
                        </div>

                        <div class="st-theme-card-body">
                            <span class="st-theme-name">Nature</span>
                            <span class="st-theme-count">100+ destinations</span>
                        </div>
                    </a>

                    {{-- Card 7: Religious --}}
                    <a href="{{ route('destinations.index', ['travel_style' => 'religious']) }}" class="st-theme-card"
                        data-theme="religious">
                      
                       <div class="st-theme-card-img"
                            style="background-image: url('{{ asset('images/perfect/Religious.jpg') }}'); background-size: cover; background-position: center;">
                        </div>

                        <div class="st-theme-card-body">
                            <span class="st-theme-name">Religious</span>
                            <span class="st-theme-count">60+ destinations</span>
                        </div>
                    </a>

                    {{-- Card 8: Wildlife --}}
                    <a href="{{ route('destinations.index', ['travel_style' => 'wildlife']) }}" class="st-theme-card"
                        data-theme="wildlife">

                         <div class="st-theme-card-img"
                            style="background-image: url('{{ asset('images/perfect/Wild.jpg') }}'); background-size: cover; background-position: center;">
                        </div>
                        
                        <div class="st-theme-card-body">
                            <span class="st-theme-name">Wildlife</span>
                            <span class="st-theme-count">20+ destinations</span>
                        </div>
                    </a>

                    {{-- Card 9: Water Activities --}}
                    <a href="{{ route('destinations.index', ['travel_style' => 'water activities']) }}"
                        class="st-theme-card" data-theme="water">
                      
                         <div class="st-theme-card-img"
                            style="background-image: url('{{ asset('images/perfect/Water.jpg') }}'); background-size: cover; background-position: center;">
                        </div>
                      
                        <div class="st-theme-card-body">
                            <span class="st-theme-name">Water Activities</span>
                            <span class="st-theme-count">20+ destinations</span>
                        </div>
                    </a>

                    {{-- Card 10: Corporate Tour --}}
                    <a href="{{ route('destinations.index', ['travel_style' => 'corporate tour']) }}"
                        class="st-theme-card" data-theme="corporate-tour">
                      
                      
                         <div class="st-theme-card-img"
                            style="background-image: url('{{ asset('images/perfect/Corporate.jpg') }}'); background-size: cover; background-position: center;">
                        </div>

                        <div class="st-theme-card-body">
                            <span class="st-theme-name">Corporate Tour</span>
                            <span class="st-theme-count">20+ destinations</span>
                        </div>
                    </a>

                    {{-- "View All" end card --}}
                    <div class="st-theme-card st-theme-viewall" id="themeViewAllCard">
                        <div class="st-theme-card-img st-theme-viewall-inner">
                            <div class="st-viewall-plus">
                                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" />
                                    <path d="M12 8v8M8 12h8" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" />
                                </svg>
                            </div>
                            <p class="st-viewall-text">Explore 130+<br>destinations<br>worldwide</p>
                        </div>
                        <div class="st-theme-card-body">
                            <a href="{{ route('destinations.index') }}" class="st-viewall-btn">View All</a>
                        </div>
                    </div>

                </div>{{-- /st-themes-track --}}

                {{-- Right Arrow --}}
                <button class="st-themes-arrow st-themes-arrow-right" id="themesArrowRight" aria-label="Scroll right">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </button>

            </div>{{-- /st-themes-slider-outer --}}
        </div>
    </section>


    {{--
    ============================================================
    SECTION: Recommended Destinations Card Slider
    FILE: resources/views/partials/recommended-destinations.blade.php
    INCLUDE: @include('partials.recommended-destinations') in your page
    CSS: paste recommended-destinations.css into your main stylesheet
    ============================================================
    --}}

    <section class="rd-section">
        <div class="rd-container rd-container--trending">

            {{-- ── Section Header ── --}}
            <div class="rd-header">
                <div class="rd-header-left">
                    <p class="rd-eyebrow">Trending Now</p>
                    <h2 class="rd-title">Trending Destinations</h2>
                    <p class="rd-subtitle">Fast-moving getaways that are topping the charts this week.</p>
                </div>
                <div class="rd-header-right">
                    <div class="rd-nav-btns">
                        <button class="rd-nav-btn" id="rdPrev" aria-label="Previous">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>
                        <button class="rd-nav-btn" id="rdNext" aria-label="Next">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                    <a href="{{ route('destinations.index', ['category' => 'Trending']) }}" class="rd-view-all-link">View all <span
                            aria-hidden="true">→</span></a>
                </div>
            </div>

            {{-- ── Slider Track ── --}}
            <div class="rd-slider-outer">
                <div class="rd-track" id="rdTrack">
                    @forelse ($destinations as $destination)
                        <article class="rd-card"
                            style="--rd-card-bg: url('{{ $destination->image_url ? asset('storage/' . $destination->image_url) : asset('images/himachal.jpg') }}');">
                            <a href="{{ route('destinations.show', $destination) }}" class="rd-card-full-link"
                                aria-label="Explore {{ $destination->name }}"></a>
                            
                            <div class="rd-card-img"></div>
                            <div class="rd-card-overlay"></div>
                            <div class="rd-card-badge {{ $destination->badge_class }}">
                                {{ $destination->badge_label ?: 'Trending' }}
                            </div>
                            <button class="rd-wishlist" aria-label="Save {{ $destination->name }}" title="Save {{ $destination->name }} to wishlist" data-saved="false">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path
                                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"
                                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </button>
                            <div class="rd-card-body">
                                <div class="rd-card-rating">
                                    <svg viewBox="0 0 24 24" fill="currentColor" width="13" height="13">
                                        <path
                                            d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                    </svg>
                                    {{ number_format((float) $destination->rating, 1) }}
                                </div>
                                <div class="rd-card-info">
                                    <div class="rd-card-location">
                                        <svg viewBox="0 0 24 24" fill="none" width="13" height="13">
                                            <circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="1.6" />
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"
                                                stroke="currentColor" stroke-width="1.6" />
                                        </svg>
                                        <span class="rd-tag">{{ $destination->country }}</span>
                                        @if(!empty($destination->ideal_days))
                                            <span class="rd-tag">{{ $destination->ideal_days }} Days</span>
                                        @endif
                                        @if(!empty($destination->travel_styles) && is_array($destination->travel_styles))
                                            <span class="rd-tag">{{ $destination->travel_styles[0] ?? '' }}</span>
                                        @endif
                                    </div>
                                    <h3 class="rd-card-name">{{ $destination->name }}</h3>
                                    @if (!empty($destination->tags))
                                        <div class="rd-card-tags">
                                            @foreach (array_slice($destination->tags, 0, 3) as $tag)
                                                <span class="rd-tag">{{ $tag }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                    <div class="rd-card-footer">
                                        <div class="rd-price-block">
                                            <span class="rd-price-from">From</span>
                                            <span
                                                class="rd-price-from">{{ $destination->home_price_label ?? ($destination->price_from ? '₹' . number_format($destination->price_from) : '') }}</span>
                                            <span class="rd-price">&nbsp;</span>
                                            <span class="rd-price-per">{{ $destination->price_unit ?? '' }}</span>
                                        </div>
                                        <a href="{{ route('destinations.show', $destination) }}" class="rd-card-btn">Explore
                                            <span>→</span></a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <article class="rd-card" style="--rd-card-bg: linear-gradient(160deg,#64748b,#1e293b);">
                            <div class="rd-card-img"></div>
                            <div class="rd-card-overlay"></div>
                            <div class="rd-card-body">
                                <div class="rd-card-info">
                                    <h3 class="rd-card-name">No destinations yet</h3>
                                    <div class="rd-card-footer">
                                        <a href="{{ route('destinations.index') }}" class="rd-card-btn">View all
                                            <span>→</span></a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforelse

                </div>{{-- /rd-track --}}
            </div>{{-- /rd-slider-outer --}}

            {{-- ── Dots ── --}}
            <div class="rd-dots" id="rdDots" aria-hidden="true"></div>

        </div>{{-- /rd-container --}}
    </section>

    {{-- ── Styles ── --}}
    @if($trendingPackages->isNotEmpty())
        <section class="hp-trending-packages" aria-labelledby="hpTrendingPackagesTitle">
            <div class="hp-trending-packages__shell">
                <div class="hp-trending-packages__header">
                    <div>
                        <p class="hp-trending-packages__eyebrow">Trending Packages</p>
                        <h2 id="hpTrendingPackagesTitle">Popular trips</h2>
                        <p>Explore the perfect travel package</p>
                    </div>
                    <a href="{{ route('packages.index') }}" class="hp-trending-packages__view">
                        View all <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                <div class="hp-trending-packages__grid">
                    @foreach($trendingPackages as $package)
                        <article class="hp-trending-package-card">
                            <a href="{{ $package['url'] }}" class="hp-trending-package-card__media">
                                <img src="{{ $package['image'] }}" alt="{{ $package['title'] }}" loading="lazy">
                                <span class="hp-trending-package-card__badge">{{ $package['category'] }}</span>
                                <span class="hp-trending-package-card__rating">
                                    <i class="bi bi-star-fill" aria-hidden="true"></i>
                                    {{ $package['rating'] }}
                                </span>
                            </a>

                            <div class="hp-trending-package-card__body">
                                <div class="hp-trending-package-card__meta">
                                    <span>{{ \App\Support\PackageCatalog::duration($package['duration'], null) }}</span>
                                    <span>{{ \App\Support\PackageCatalog::displayLocation($package['location']) }}</span>
                                </div>
                                <h3><a href="{{ $package['url'] }}">{{ $package['title'] }}</a></h3>
                                <p>{{ $package['feature'] }}</p>
                                <div class="hp-trending-package-card__footer">
                                    <div>
                                        @if($package['old_price'] > 0)
                                            <del>&#8377;{{ number_format($package['old_price']) }}</del>
                                        @endif
                                        <strong>{!! $package['price'] > 0 ? '&#8377;' . number_format($package['price']) : 'On Request' !!}</strong>
                                        <span>Per couple</span>
                                    </div>
                                    <a href="{{ $package['url'] }}">View Details</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>


<a href="{{ route('packages.index') }}" class="hp-trending-packages__view-view-all-mobile">
                        View all <span aria-hidden="true">&rarr;</span>
                    </a>
                
            </div>

            


        </section>
    @endif

    <style>
        .hp-trending-packages {
            width: 100%;
            padding: 10px 16px 54px;
            background: #fff;
            font-family: "Manrope", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .hp-trending-packages__shell {
            width: min(100%, 1320px);
            margin: 0 auto;
        }

        .hp-trending-packages__header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 22px;
        }

        .hp-trending-packages__eyebrow {
            margin: 0 0 6px;
            color: #f97316;
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .08em;
            text-transform: uppercase;
        }

        .hp-trending-packages__header h2 {
            margin: 0;
            color: #101828;
            font-size: clamp(1.45rem, 2.6vw, 2.25rem);
            font-weight: 900;
            line-height: 1.08;
        }

        .hp-trending-packages__header p:last-child {
            max-width: 620px;
            margin: 8px 0 0;
            color: #667085;
            font-size: .98rem;
            line-height: 1.6;
        }

        .hp-trending-packages__view {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex: 0 0 auto;
            color: #0f172a;
            font-weight: 800;
            text-decoration: none;
        }

        .hp-trending-packages__grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 20px;
        }

        .hp-trending-package-card {
            display: flex;
            flex-direction: column;
            height: 100%;
            overflow: hidden;
            border: 1px solid rgba(15, 23, 42, .08);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 18px 40px rgba(15, 23, 42, .06);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .hp-trending-package-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 22px 45px rgba(15, 23, 42, .12);
        }

        .hp-trending-package-card__media {
            position: relative;
            display: block;
            aspect-ratio: 4 / 3;
            overflow: hidden;
            color: inherit;
            text-decoration: none;
        }

        .hp-trending-package-card__media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .35s ease;
        }

        .hp-trending-package-card:hover .hp-trending-package-card__media img {
            transform: scale(1.05);
        }

        .hp-trending-package-card__badge,
        .hp-trending-package-card__rating {
            position: absolute;
            top: 14px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            min-height: 32px;
            padding: 5px 6px;
            border-radius: 999px;
            background: rgba(255, 255, 255, .96);
            color: #0f172a;
            font-size: .66rem;
            font-weight: 800;
            box-shadow: 0 10px 24px rgba(15, 23, 42, .08);
        }

        .hp-trending-package-card__badge {
            left: 12px;
        }

        .hp-trending-package-card__rating {
            right: 12px;
        }

        .hp-trending-package-card__rating i {
            color: #f59e0b;
        }

        .hp-trending-package-card__body {
            display: flex;
            flex: 1;
            flex-direction: column;
            padding: 20px;
        }

        .hp-trending-package-card__meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
        }

        .hp-trending-package-card__meta span {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            color: #475467;
            font-size: .6rem;
            font-weight: 600;
            padding: 4px 7px;
            border: 1px solid rgba(148, 163, 184, .2);
            border-radius: 999px;
            background: #f8fafc;
        }

        .hp-trending-package-card__meta i {
            color: #2563eb;
            font-size: .75rem;
        }

        .hp-trending-package-card__body h3 {
            margin: 0 0 10px;
            font-size: 1rem;
            font-weight: 900;
            line-height: 1.25;
        }

        .hp-trending-package-card__body h3 a {
            color: #dc2626;
            text-decoration: none;
            font-size: 1.04rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .hp-trending-package-card__body p {
            display: -webkit-box;
            margin: 0;
            overflow: hidden;
            color: #334155;
            font-size: .88rem;
            line-height: 1.6;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .hp-trending-package-card__footer {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 12px;
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid rgba(148, 163, 184, .16);
        }

        .hp-trending-package-card__footer div {
            display: grid;
            gap: 2px;
        }

        .hp-trending-package-card__footer del,
        .hp-trending-package-card__footer span {
            color: #64748b;
            font-size: .75rem;
            font-weight: 700;
        }

        .hp-trending-package-card__footer strong {
            color: #16a34a;
            font-size: 1.1rem;
            font-weight: 900;
        }

        .hp-trending-package-card__footer > a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 36px;
            padding: 8px 12px;
            border: 1px solid #2563eb;
            border-radius: 10px;
            color: #2563eb;
            font-size: .8rem;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
            transition: background .2s ease, color .2s ease, border-color .2s ease;
        }

        .hp-trending-package-card__footer > a:hover {
            background: #2563eb;
            color: #fff;
            border-color: #2563eb;
        }


        .hp-trending-packages__view-view-all-mobile{
            display:none;
        }
        @media (max-width: 1199px) {
            .hp-trending-packages__grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 991px) {
            .hp-trending-packages__grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

        }

        /* Centre a single remaining card without widening it on the two-column layout. */
        @media (min-width: 768px) and (max-width: 991px) {
            .hp-trending-packages__grid > .hp-trending-package-card:last-child:nth-child(odd) {
                grid-column: 1 / -1;
                width: calc((100% - 20px) / 2);
                justify-self: center;
            }
        }

        @media (max-width: 767px) {
            .hp-trending-packages {
                padding-inline: 12px;
            }

            .hp-trending-packages__header {
                align-items: flex-start;
                flex-direction: column;
            }

            .hp-trending-packages__grid {
                grid-template-columns: 1fr;
            }

            .hp-trending-package-card__body {
                min-height: 0;
            }

            
            .hp-trending-packages__view{
                display: none;
            }

            .hp-trending-packages__view-view-all-mobile{
                display:block;
               width:fit-content;
                  margin:0px auto;
            align-items: center;
            gap: 8px;
            flex: 0 0 auto;
            color: #0f172a;
            font-weight: 800;
            text-decoration: none;
            margin-top: 12px;
            }
        }

        /* ═══════════════════════════════════════════════
                                                                                           SECTION WRAPPER
                                                                                        ════════════════════════════════════════════════*/
        .st-themes-section {
            width: min(100% - 24px, 1320px);
            margin: 0 auto 48px;
            font-family: "Manrope", "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ═══════════════════════════════════════════════
                                                                                           HEADER ROW
                                                                                        ════════════════════════════════════════════════*/
        .st-themes-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .st-themes-title {
            margin: 0;
            font-size: clamp(1.25rem, 2.2vw, 1.65rem);
            font-weight: 800;
            color: #0f1115;
            letter-spacing: -.01em;
        }

        .st-themes-header-right {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .st-themes-phone-icon {
            width: 20px;
            height: 20px;
            color: #0f9d88;
            flex-shrink: 0;
        }

        .st-themes-phone-text {
            font-size: 13.5px;
            font-weight: 700;
            color: #444;
        }

        .st-themes-phone-number {
            font-size: 14.5px;
            font-weight: 900;
            color: #ff3b30;
            text-decoration: none;
            letter-spacing: .01em;
            transition: color .2s;
        }

        .st-themes-phone-number:hover {
            color: #0a7a68;
        }

        /* ═══════════════════════════════════════════════
                                                                                           SLIDER OUTER  (the visible window + arrows)
                                                                                        ════════════════════════════════════════════════*/
        .st-themes-slider-outer {
            position: relative;
            display: flex;
            align-items: center;
            gap: 0;
        }

        /* ═══════════════════════════════════════════════
                                                                                           ARROW BUTTONS
                                                                                        ════════════════════════════════════════════════*/
        .st-themes-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-60%);
            /* slightly above center (label below image) */
            z-index: 10;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1.5px solid rgba(17, 17, 17, .12);
            background: #fff;
            box-shadow: 0 6px 20px rgba(17, 17, 17, .12);
            color: #111;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s;
            flex-shrink: 0;
        }

        .st-themes-arrow:hover {
            border-color: rgba(255, 59, 48, .3);
            box-shadow: 0 10px 28px rgba(17, 17, 17, .16);
            transform: translateY(-60%) scale(1.06);
        }

        .st-themes-arrow svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .st-themes-arrow-left {
            left: -20px;
        }

        .st-themes-arrow-right {
            right: -20px;
        }

        /* ═══════════════════════════════════════════════
                                                                                           TRACK  (the scrolling row of cards)
                                                                                        ════════════════════════════════════════════════*/
        .st-themes-track {
            display: flex;
            gap: 14px;
            overflow: hidden;
            /* JS controls visibility via transform */
            width: 100%;
            /* We use CSS transform on the inner to slide, not scroll */
            cursor: grab;
            touch-action: pan-y;
            user-select: none;
        }

        .st-themes-track.is-dragging {
            cursor: grabbing;
        }

        /* Inner wrapper created by JS to hold all cards and translate */
        .st-themes-track-inner {
            display: flex;
            gap: 14px;
            transition: transform .42s cubic-bezier(.4, 0, .2, 1);
            will-change: transform;
        }

        .st-themes-track.is-dragging .st-themes-track-inner {
            transition: none;
        }

        /* ═══════════════════════════════════════════════
                                                                                           INDIVIDUAL THEME CARD
                                                                                        ════════════════════════════════════════════════*/
        .st-theme-card {
            flex: 0 0 auto;
            width: 176px;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            transition: transform .25s ease;
        }

        .st-theme-card:hover {
            transform: translateY(-4px);
        }

        .st-theme-card-img {
            width: 100%;
            aspect-ratio: 3 / 4;
            border-radius: 16px;
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .st-theme-card-img svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .st-theme-card-body {
            margin-top: 10px;
            display: flex;
            flex-direction: column;
            gap: 3px;
            padding: 0 2px;
        }

        .st-theme-name {
            font-size: 14.5px;
            font-weight: 800;
            color: #0f1115;
            line-height: 1.25;
        }

        .st-theme-count {
            font-size: 12px;
            font-weight: 600;
            color: rgba(42, 42, 42, .55);
        }

        /* ═══════════════════════════════════════════════
                                                                                           VIEW ALL CARD
                                                                                        ════════════════════════════════════════════════*/
        .st-theme-viewall .st-theme-card-img {
            background: #fff !important;
            border: 1.5px dashed rgba(17, 17, 17, .16);
            border-radius: 16px;
            flex-direction: column;
            gap: 12px;
        }

        .st-theme-viewall-inner {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 12px;
        }

        .st-viewall-plus {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 1.5px solid rgba(17, 17, 17, .18);
            color: rgba(17, 17, 17, .35);
        }

        .st-viewall-plus svg {
            width: 26px;
            height: 26px;
        }

        .st-viewall-text {
            margin: 0;
            font-size: 13px;
            font-weight: 700;
            color: rgba(42, 42, 42, .55);
            text-align: center;
            line-height: 1.5;
        }

        .st-viewall-btn {
            display: inline-block;
            padding: 10px 26px;
            border-radius: 10px;
            background: var(--brand-primary, #ff3b30);
            color: #fff;
            font-size: 13.5px;
            font-weight: 800;
            text-decoration: none;
            text-align: center;
            letter-spacing: .02em;
            transition: filter .2s, transform .2s;
            box-shadow: 0 10px 24px rgba(255, 59, 48, .25);
        }

        .st-viewall-btn:hover {
            filter: brightness(1.08);
            transform: translateY(-2px);
            color: #fff;
        }

        /* ═══════════════════════════════════════════════
                                                                                           RESPONSIVE
                                                                                        ════════════════════════════════════════════════*/
        @media (max-width: 767.98px) {
            .st-themes-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .st-theme-card {
                width: 148px;
            }

            .st-themes-arrow {
                width: 36px;
                height: 36px;
            }

            .st-themes-arrow-left {
                left: -16px;
            }

            .st-themes-arrow-right {
                right: -16px;
            }
        }

        @media (max-width: 479.98px) {
            .st-theme-card {
                width: 132px;
            }

            .st-themes-phone-text {
                display: none;
            }
        }
    </style>

    {{-- ── JavaScript ── --}}
    <script>
        (function () {
            /* ─── Config ──────────────────────────── */
            const CARD_WIDTH_REM_APPROX = 176; // matches CSS width in px (approx)
            const GAP = 14;                    // matches CSS gap in px
            const VISIBLE_COUNT_DEFAULT = 6;   // cards visible at once on large screens

            /* ─── DOM refs ───────────────────────── */
            const track = document.getElementById('themesTrack');
            const arrowLeft = document.getElementById('themesArrowLeft');
            const arrowRight = document.getElementById('themesArrowRight');
            const viewAllCard = document.getElementById('themeViewAllCard');

            if (!track || !arrowLeft || !arrowRight) return;

            /* ─── Wrap cards in a translatable inner div ─────── */
            const inner = document.createElement('div');
            inner.className = 'st-themes-track-inner';
            while (track.firstChild) inner.appendChild(track.firstChild);
            track.appendChild(inner);

            /* ─── State ──────────────────────────── */
            const allCards = Array.from(inner.children); // includes view-all card
            const totalCards = allCards.length;           // e.g. 10 (9 theme + 1 viewall)
            let currentIndex = 0;                         // leftmost visible card index

            /* ─── Helpers ────────────────────────── */
            function getCardStep() {
                // Actual rendered width of one card + gap
                const cardEl = allCards[0];
                if (!cardEl) return CARD_WIDTH_REM_APPROX + GAP;
                const style = window.getComputedStyle(cardEl);
                return cardEl.offsetWidth + parseInt(style.marginRight || 0) + GAP;
            }

            function getVisibleCount() {
                const trackW = track.offsetWidth;
                const step = getCardStep();
                return Math.max(1, Math.floor(trackW / step));
            }

            function maxIndex() {
                // The view-all card is at the last position; we stop when it is fully visible
                return Math.max(0, totalCards - getVisibleCount());
            }

            function applyTransform() {
                const step = getCardStep();
                inner.style.transform = `translateX(-${currentIndex * step}px)`;
            }

            function applyOffsetTransform(offsetPx) {
                const step = getCardStep();
                inner.style.transform = `translateX(${-(currentIndex * step) + offsetPx}px)`;
            }

            function updateArrows() {
                const mi = maxIndex();
                // Left arrow: hidden when at start
                arrowLeft.style.display = currentIndex <= 0 ? 'none' : 'flex';
                // Right arrow: hidden when view-all card is fully visible (last position)
                arrowRight.style.display = currentIndex >= mi ? 'none' : 'flex';
            }

            function slideRight() {
                if (currentIndex < maxIndex()) {
                    currentIndex++;
                    applyTransform();
                    updateArrows();
                }
            }

            function slideLeft() {
                if (currentIndex > 0) {
                    currentIndex--;
                    applyTransform();
                    updateArrows();
                }
            }

            /* ─── Event listeners ────────────────── */
            arrowRight.addEventListener('click', slideRight);
            arrowLeft.addEventListener('click', slideLeft);

            // Keyboard support
            arrowRight.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); slideRight(); } });
            arrowLeft.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); slideLeft(); } });

            // Drag / swipe support for touch, pen, and mouse.
            const DRAG_THRESHOLD = 10;
            const SWIPE_THRESHOLD = 35;

            let isPointerDown = false;
            let isDragging = false;
            let activePointerId = null;
            let pointerStartX = 0;
            let pointerDeltaX = 0;
            let suppressClick = false;

            track.addEventListener('pointerdown', e => {
                if (e.pointerType === 'mouse' && e.button !== 0) return;

                isPointerDown = true;
                isDragging = false;
                activePointerId = e.pointerId;
                pointerStartX = e.clientX;
                pointerDeltaX = 0;
                suppressClick = false;
            });

            track.addEventListener('pointermove', e => {
                if (!isPointerDown || e.pointerId !== activePointerId) return;

                pointerDeltaX = e.clientX - pointerStartX;

                if (!isDragging && Math.abs(pointerDeltaX) > DRAG_THRESHOLD) {
                    isDragging = true;
                    track.classList.add('is-dragging');
                    track.setPointerCapture(e.pointerId);
                }

                if (!isDragging) return;

                e.preventDefault();
                applyOffsetTransform(pointerDeltaX);
            });

            function endDrag(e) {
                if (!isPointerDown || e.pointerId !== activePointerId) return;

                if (isDragging) {
                    const step = getCardStep();
                    const movedCards = Math.round(pointerDeltaX / step);

                    if (Math.abs(pointerDeltaX) > SWIPE_THRESHOLD) {
                        currentIndex = Math.max(0, Math.min(maxIndex(), currentIndex - movedCards));
                    }

                    track.classList.remove('is-dragging');
                    suppressClick = true;

                    if (track.hasPointerCapture(e.pointerId)) {
                        track.releasePointerCapture(e.pointerId);
                    }
                }

                isPointerDown = false;
                isDragging = false;
                activePointerId = null;
                applyTransform();
                updateArrows();
            }

            track.addEventListener('pointerup', endDrag);
            track.addEventListener('pointercancel', endDrag);
            track.addEventListener('pointerleave', endDrag);

            track.addEventListener('click', e => {
                if (!suppressClick) return;

                e.preventDefault();
                e.stopPropagation();
                suppressClick = false;
            }, true);

            // Recalculate on resize
            let resizeTimer;
            window.addEventListener('resize', () => {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(() => {
                    // Clamp index in case visible count changed
                    currentIndex = Math.min(currentIndex, maxIndex());
                    applyTransform();
                    updateArrows();
                }, 120);
            });

            /* ─── Init ───────────────────────────── */
            applyTransform();
            updateArrows();

        })();
    </script>

    {{--
    ============================================================
    SECTION: Seasonal Journeys
    FILE: resources/views/partials/seasonal-journeys.blade.php
    INCLUDE: @include('partials.seasonal-journeys') in your page
    CSS FILE: seasonal-journeys.css (add to your layout or assets)
    ============================================================
    --}}

    @if($seasonalJourneyDestinations->isNotEmpty())
    <section class="sj-section">
        <div class="container-fluid px-0">

            {{-- ── Section Header ── --}}
            <div class="sj-header">
                <h2 class="sj-title">Seasonal Journeys</h2>
                <p class="sj-subtitle">Best places to visit this season for unforgettable escapes!</p>
            </div>

            {{-- ── Bento Grid ── --}}
            @include('partials.seasonal-journeys')

        </div>
    </section>
    @endif




    {{--
    ============================================================
    SECTION: Popular Destinations Cards
    FILE: resources/views/partials/popular-destinations.blade.php
    INCLUDE: @include('partials.popular-destinations') in your page
    CSS: paste popular-destinations.css into your main stylesheet
    ============================================================
    --}}

    <section class="rd-section pd-section">
        <div class="rd-container rd-container--popular">
            <div class="rd-header pd-header">
                <div class="rd-header-left">
                    <p class="rd-eyebrow pd-eyebrow">Most Loved</p>
                    <h2 class="rd-title">Popular Destinations</h2>
                    <p class="rd-subtitle">Traveller-favourite places selected from the admin popular category.</p>
                </div>
                <div class="rd-header-right">
                    <div class="rd-nav-btns">
                        <button class="rd-nav-btn pd-nav-btn" id="pdPrev" aria-label="Previous popular destination">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>
                        <button class="rd-nav-btn pd-nav-btn" id="pdNext" aria-label="Next popular destination">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                    <a href="{{ route('destinations.index', ['category' => 'Popular']) }}"
                        class="rd-view-all-link pd-view-all-link">
                        View all <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>

            <div class="rd-slider-outer pd-slider-outer">
                <div class="rd-track pd-track" id="pdTrack">
                    @forelse ($popularDestinations as $destination)
                        <article class="rd-card pd-card"
                            style="--rd-card-bg: url('{{ $destination->image_url ? asset('storage/' . $destination->image_url) : asset('images/himachal.jpg') }}');">
                            <a href="{{ route('destinations.show', $destination) }}" class="rd-card-full-link"
                                aria-label="Explore {{ $destination->name }}"></a>
                            <div class="rd-card-img"></div>
                            <div class="rd-card-overlay pd-card-overlay"></div>
                            <div class="rd-card-badge rd-badge--bestseller pd-card-badge">
                                {{ $destination->badge_label ?: 'Popular Pick' }}
                            </div>
                            <button class="rd-wishlist pd-wishlist" aria-label="Save {{ $destination->name }}" title="Save {{ $destination->name }} to wishlist"
                                data-saved="false">
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path
                                        d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"
                                        stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                            </button>
                            <div class="rd-card-body pd-card-body">
                                <div class="pd-topline">
                                    <div class="rd-card-rating pd-card-rating">
                                        <svg viewBox="0 0 24 24" fill="currentColor" width="13" height="13">
                                            <path
                                                d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" />
                                        </svg>
                                        {{ number_format((float) $destination->rating, 1) }}
                                    </div>
                                
                                </div>
                                <div class="rd-card-info">
                                    <div class="rd-card-location">
                                        <svg viewBox="0 0 24 24" fill="none" width="13" height="13">
                                            <circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="1.6" />
                                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"
                                                stroke="currentColor" stroke-width="1.6" />
                                        </svg>
                                        <span class="rd-tag">{{ $destination->country }}</span>
                                        @if(!empty($destination->travel_styles) && is_array($destination->travel_styles))
                                            <span class="rd-tag">{{ $destination->travel_styles[0] ?? '' }}</span>
                                        @endif
                                    </div>
                                    <h3 class="rd-card-name">{{ $destination->name }}</h3>
                                    @if (!empty($destination->popular_for))
                                        <div class="rd-card-tags">
                                            @foreach (array_slice($destination->popular_for, 0, 3) as $tag)
                                                <span class="rd-tag">{{ $tag }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                    <div class="rd-card-footer">
                                        <div class="rd-price-block">
                                            
                                            <span
                                                class="rd-price">{{ $destination->home_price_label ?? ($destination->price_from ? '₹' . number_format($destination->price_from) : '') }}</span>
                                           
                                        </div>
                                        <a href="{{ route('destinations.show', $destination) }}"
                                            class="rd-card-btn pd-card-btn">
                                            Explore <span>→</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <article class="rd-card pd-card" style="--rd-card-bg: linear-gradient(160deg,#0f766e,#1f2937);">
                            <div class="rd-card-img"></div>
                            <div class="rd-card-overlay pd-card-overlay"></div>
                            <div class="rd-card-body pd-card-body">
                                <div class="rd-card-info">
                                    <h3 class="rd-card-name">No popular destinations yet</h3>
                                    <p class="pd-empty-text">Choose the Popular category in the destination admin panel to show
                                        cards here.</p>
                                    <div class="rd-card-footer">
                                        <a href="{{ route('destinations.index') }}" class="rd-card-btn pd-card-btn">
                                            View all <span>→</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforelse
                </div>
            </div>

            <div class="rd-dots pd-dots" id="pdDots" aria-hidden="true"></div>
        </div>
    </section>





    {{--
    ============================================================
    SECTION: Destination Filtering & Discovery
    FILE: resources/views/partials/destination-filter.blade.php
    INCLUDE: @include('partials.destination-filter') in your page
    CSS:
    <link rel="stylesheet" href="{{ asset('assets/css/destination-filter.css') }}">
    JS:
    <script src="{{ asset('assets/js/destination-filter.js') }}" defer></script>
    ============================================================
    --}}

    {{-- ── Mobile Filter Trigger (sticky) ── --}}
    <div class="df-mobile-filter-bar d-lg-none">
        <button class="df-mobile-filter-btn" type="button" data-bs-toggle="offcanvas" data-bs-target="#dfFilterOffcanvas"
            aria-controls="dfFilterOffcanvas" aria-label="Open destination filters" title="Open filters">
            <i class="bi bi-sliders2"></i>
            <span>Filters</span>
            <span class="df-filter-badge" id="dfMobileFilterBadge" style="display:none;">0</span>
        </button>
        <div class="df-mobile-sort-wrap">
            <select class="df-mobile-sort-select" id="dfMobileSortSelect" aria-label="Sort by" title="Sort destinations">
                <option value="popular">Most Popular</option>
                <option value="budget">Budget Friendly</option>
                <option value="luxury">Luxury</option>
                <option value="trending">Trending</option>
                <option value="duration">Duration</option>
            </select>
            <i class="bi bi-chevron-down df-mobile-sort-chevron"></i>
        </div>
    </div>

    {{-- ── Mobile Offcanvas Sidebar ── --}}
    <div class="offcanvas offcanvas-start df-offcanvas" tabindex="-1" id="dfFilterOffcanvas"
        aria-labelledby="dfFilterOffcanvasLabel">
        <div class="offcanvas-header df-offcanvas-header">
            <div>
                <h5 class="offcanvas-title df-sidebar-title" id="dfFilterOffcanvasLabel">Find Your Perfect Journey</h5>
                <p class="df-sidebar-subtitle">Filter curated travel experiences.</p>
            </div>
            <button type="button" class="df-offcanvas-close" data-bs-dismiss="offcanvas" aria-label="Close">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="offcanvas-body df-offcanvas-body">
            {{-- Mobile sidebar content inserted by JS --}}
            <div id="dfOffcanvasContent"></div>
        </div>
    </div>

    {{-- ── Main Section ── --}}
    <section class="df-section" id="dfSection">
        <div class="df-wrapper">

            {{-- ════ LEFT SIDEBAR ════ --}}
            <aside class="df-sidebar d-none d-lg-flex" id="dfSidebar" aria-label="Filter destinations">

                <div class="df-sidebar-inner">
                    {{-- Header --}}
                    <div class="df-sidebar-head">
                        <div class="df-sidebar-head-icon">
                            <i class="bi bi-compass"></i>
                        </div>
                        <div>
                            <h2 class="df-sidebar-title">Find Your Perfect Journey</h2>
                            <p class="df-sidebar-subtitle">Filter curated travel experiences based on your travel style.</p>
                        </div>
                    </div>

                    {{-- ── 1. Destination Dropdown ── --}}
                    <div class="df-filter-group" id="dfDesktopDestGroup">
                        <label class="df-filter-label" for="dfDestination">
                            <i class="bi bi-geo-alt"></i> Destination
                        </label>
                        <div class="df-select-wrap">
                            <select class="df-select" id="dfDestination" aria-label="Select destination">
                                <option value="">All Destinations</option>
                                @foreach($discoverDestinationOptions as $destinationOption)
                                    <option value="{{ $destinationOption['slug'] }}">{{ $destinationOption['name'] }}</option>
                                @endforeach
                            </select>
                            <i class="bi bi-chevron-down df-select-chevron"></i>
                        </div>
                    </div>

                    {{-- ── 2. Budget Filter (Dynamic) ── --}}
                    <div class="df-filter-group" id="dfDesktopBudgetGroup">
                        <label class="df-filter-label">
                            <i class="bi bi-currency-rupee"></i> Budget
                        </label>
                        <div class="df-budget-options" id="dfBudgetOptions" role="radiogroup" aria-label="Budget range">
                            {{-- Populated by JS --}}
                        </div>
                    </div>

                    {{-- ── 3. Duration ── --}}
                    <div class="df-filter-group">
                        <label class="df-filter-label">
                            <i class="bi bi-clock"></i> Duration
                        </label>
                        <div class="df-chip-group" id="dfDurationGroup" role="group" aria-label="Duration">
                            <button class="df-chip" data-filter="duration" data-value="weekend"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--duration-weekend" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6m10-6v6M3 11h18M7 15h3m4 0h3"/></svg> Weekend</button>
                            <button class="df-chip" data-filter="duration" data-value="3-5"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--duration-3-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6m10-6v6M3 11h18M7 15h3m4 0h3"/></svg> 3-5 Days</button>
                            <button class="df-chip" data-filter="duration" data-value="5-7"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--duration-5-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6m10-6v6M3 11h18M7 15h3m4 0h3"/></svg> 5-7 Days</button>
                            <button class="df-chip" data-filter="duration" data-value="7+"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--duration-7-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6m10-6v6M3 11h18M7 15h3m4 0h3"/></svg> 7+ Days</button>
                        </div>
                    </div>

                    {{-- ── 4. Travel Style ── --}}
                    <div class="df-filter-group">
                        <label class="df-filter-label">
                            <i class="bi bi-heart"></i> Travel Style
                        </label>
                        <div class="df-chip-group df-chip-group--wrap" id="dfStyleGroup" role="group"
                            aria-label="Travel style">
                            <button class="df-chip" data-filter="style" data-value="honeymoon"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--style-honeymoon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8L12 21l8.8-8.6a5.5 5.5 0 0 0 0-7.8Z"/></svg> Honeymoon</button>
                            <button class="df-chip" data-filter="style" data-value="adventure"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--style-adventure" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="9"/><path d="m16 8-2.5 5.5L8 16l2.5-5.5L16 8Z"/></svg> Adventure</button>
                            <button class="df-chip" data-filter="style" data-value="family"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--style-family" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2M16 5a3 3 0 0 1 0 6m2 3a5 5 0 0 1 3 4v2"/></svg> Family</button>
                            <button class="df-chip" data-filter="style" data-value="solo"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--style-solo" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="5" y="6" width="14" height="15" rx="4"/><path d="M9 6V4a3 3 0 0 1 6 0v2M8 13h8v5H8z"/></svg> Solo</button>
                            <button class="df-chip" data-filter="style" data-value="friends"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--style-friends" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m12 2 2.4 7.6L22 12l-7.6 2.4L12 22l-2.4-7.6L2 12l7.6-2.4L12 2Z"/></svg> Friends</button>
                            <button class="df-chip" data-filter="style" data-value="luxury"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--style-luxury" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m3 9 4-5h10l4 5-9 11L3 9Z M3 9h18M7 4l5 16 5-16"/></svg> Luxury</button>
                            <button class="df-chip" data-filter="style" data-value="corporate-tour"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--style-corporate-tour" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 21V7h9v14M12 21V3h9v18M1 21h22M6 11h3m-3 4h3m6-8h3m-3 4h3m-3 4h3"/></svg> Corporate Tour</button>
                        </div>
                    </div>

                    {{-- ── 5. Domestic / International ── --}}
                    <div class="df-filter-group">
                        <label class="df-filter-label">
                            <i class="bi bi-globe2"></i> Trip Type
                        </label>
                        <div class="df-toggle-pill" id="dfTripToggle" role="radiogroup" aria-label="Trip type">
                            <button class="df-toggle-btn df-toggle-btn--active" data-value="all"
                                aria-pressed="true">All</button>
                            <button class="df-toggle-btn" data-value="domestic" aria-pressed="false">Domestic</button>
                            <button class="df-toggle-btn" data-value="international"
                                aria-pressed="false">International</button>
                        </div>
                    </div>

                    {{-- ── 6. Season ── --}}
                    <div class="df-filter-group">
                        <label class="df-filter-label">
                            <i class="bi bi-sun"></i> Season
                        </label>
                        <div class="df-chip-group df-chip-group--wrap" id="dfSeasonGroup" role="group" aria-label="Season">
                            <button class="df-chip" data-filter="season" data-value="summer"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--season-summer" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M5 5l2 2m10 10 2 2M5 19l2-2M17 7l2-2"/></svg> Summer</button>
                            <button class="df-chip" data-filter="season" data-value="winter"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--season-winter" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 2v20M3.3 7l17.4 10M3.3 17 20.7 7M9 4l3 3 3-3M9 20l3-3 3 3"/></svg> Winter</button>
                            <button class="df-chip" data-filter="season" data-value="monsoon"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--season-monsoon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 15a4 4 0 1 1 1-7 6 6 0 0 1 11 2 3 3 0 0 1 0 5H5Zm2 3-1 3m6-3-1 3m6-3-1 3"/></svg> Monsoon</button>
                            <button class="df-chip" data-filter="season" data-value="december"><svg class="travel-inline-icon df-chip-option-icon df-chip-option-icon--season-december" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6m10-6v6M3 11h18M7 15h3m4 0h3"/></svg> December</button>
                        </div>
                    </div>

                    {{-- ── 7. Ratings ── --}}
                    <div class="df-filter-group">
                        <label class="df-filter-label">
                            <i class="bi bi-star"></i> Minimum Rating
                        </label>
                        <div class="df-chip-group" id="dfRatingGroup" role="radiogroup" aria-label="Minimum rating">
                            <button class="df-chip" data-filter="rating" data-value="4"><svg class="travel-inline-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-2.9-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3Z"/></svg> 4 &amp; above</button>
                            <button class="df-chip" data-filter="rating" data-value="4.5"><svg class="travel-inline-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-2.9-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3Z"/></svg> 4.5 &amp; above</button>
                        </div>
                    </div>

                    {{-- ── 8. Sort By ── --}}
                    <div class="df-filter-group">
                        <label class="df-filter-label" for="dfSort">
                            <i class="bi bi-sort-down"></i> Sort By
                        </label>
                        <div class="df-select-wrap">
                            <select class="df-select" id="dfSort" aria-label="Sort results">
                                <option value="popular">Most Popular</option>
                                <option value="budget">Budget Friendly</option>
                                <option value="luxury">Luxury</option>
                                <option value="trending">Trending</option>
                                <option value="duration">Duration</option>
                            </select>
                            <i class="bi bi-chevron-down df-select-chevron"></i>
                        </div>
                    </div>

                    {{-- ── Actions ── --}}
                    <div class="df-sidebar-actions">
                        <button class="df-btn-clear" id="dfClearFilters" type="button" aria-label="Clear all filters">
                            <i class="bi bi-x-circle"></i> Clear Filters
                        </button>
                        <button class="df-btn-search" id="dfExploreBtn" type="button">
                            <i class="bi bi-search"></i> Explore Packages
                        </button>
                    </div>

                </div>{{-- /df-sidebar-inner --}}
            </aside>

            {{-- ════ RIGHT CONTENT ════ --}}
            <div class="df-results" id="dfResults">

                {{-- Results Top Bar --}}
                <div class="df-results-topbar">
                    <div class="df-results-meta">
                        <h2 class="df-results-title">Discover Your Next Journey</h2>
                        <p class="df-results-subtitle">Handpicked journeys curated based on your travel preferences.</p>
                    </div>
                    <div class="df-results-controls">
                        <span class="df-results-count" id="dfResultsCount">{{ $discoverDestinationCards->count() }} packages found</span>
                        
                        <div class="df-active-filters" id="dfActiveFilters" aria-live="polite"></div>
                        <div class="df-view-toggle d-none d-md-flex" role="group" aria-label="View mode">
                            <button class="df-view-btn df-view-btn--active" id="dfViewGrid" aria-label="Grid view"
                                title="Grid view">
                                <i class="bi bi-grid-3x3-gap"></i>
                            </button>
                            <button class="df-view-btn" id="dfViewList" aria-label="List view" title="List view">
                                <i class="bi bi-list-ul"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Carousel Wrapper --}}
                <div class="df-carousel-wrapper">
                    {{-- Cards Carousel --}}
                    <div class="df-carousel-outer" id="dfCarouselOuter">
                        {{-- Left Arrow (hidden on first load) --}}
                        <button class="df-carousel-arrow df-carousel-arrow-left" id="dfCarouselArrowLeft"
                            aria-label="Scroll left" style="display:none;">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>

                        {{-- Cards Track --}}
                        <div class="df-cards-grid" id="dfCardsGrid" aria-live="polite" aria-label="Destination results">
                            @forelse($discoverDestinationCards as $destination)
                                <article class="df-card"
                                    data-destination="{{ $destination['slug'] }}"
                                    data-type="{{ $destination['destination_type'] }}"
                                    data-style="{{ collect($destination['travel_tags'])->map(fn ($tag) => \Illuminate\Support\Str::slug($tag))->implode(',') }}"
                                    data-season="{{ $destination['season_keys'] }}"
                                    data-duration="{{ $destination['duration_key'] }}"
                                    data-rating="{{ $destination['rating'] }}"
                                    data-price="{{ $destination['price'] }}"
                                    data-category="{{ $destination['category_key'] }}"
                                    data-detail-url="{{ $destination['url'] }}"
                                    data-tag="{{ $destination['badge']['sort_tag'] }}"
                                    style="position: relative;">
                                    <a href="{{ $destination['url'] }}" class="df-card-full-link"
                                        style="position: absolute; inset: 0; z-index: 3; border-radius: inherit; text-decoration: none;"
                                        aria-label="View details for {{ $destination['name'] }}"></a>
                                    <div class="df-card-img-wrap">
                                        <img src="{{ $destination['image'] }}"
                                            alt="{{ $destination['name'] }}, {{ $destination['location'] }}"
                                            class="df-card-img"
                                            width="280"
                                            height="373"
                                            loading="{{ $loop->iteration <= 4 ? 'eager' : 'lazy' }}"
                                            fetchpriority="{{ $loop->first ? 'high' : 'auto' }}"
                                            decoding="async">
                                        <div class="df-card-overlay"></div>
                                        <div class="df-card-badges">
                                            <span class="df-badge {{ $destination['badge']['class'] }}">{{ $destination['badge']['label'] }}</span>
                                        </div>
                                        <button class="df-wishlist-btn" aria-label="Add {{ $destination['name'] }} to wishlist" title="Add to wishlist"
                                            data-wishlisted="false">
                                            <i class="bi bi-heart"></i>
                                        </button>
                                        <div class="df-card-rating">
                                            <i class="bi bi-star-fill"></i> {{ $destination['rating'] }}
                                        </div>
                                    </div>

                                    
                                    <div class="df-card-body">
                                        <div class="df-card-header">
                                            <div>
                                                <h3 class="df-card-name">{{ $destination['name'] }}</h3>
                                                <p class="df-card-location"><i class="bi bi-geo-alt-fill"></i> {{ $destination['location'] }}</p>
                                            </div>
                                            <div class="df-card-price-block">
                                                <span class="df-price-from">From</span>
                                                <span class="df-price">{{ $destination['price_label'] }}</span>
                                            </div>
                                        </div>

                                        @if(!empty($destination['highlights'][0]))
                                            <div class="df-card-highlights">
                                                <span>
                                                    <i class="bi bi-clock"></i>
                                                    {{ $destination['highlights'][0] }}
                                                </span>
                                            </div>
                                        @endif


                                        <div class="df-card-tags">
                                            @foreach($destination['travel_tags'] as $tag)
                                                <span class="df-tag">{{ $tag }}</span>
                                            @endforeach
                                        </div>

                                        
                                        <a href="{{ $destination['url'] }}" class="df-card-btn">View Details <i class="bi bi-arrow-right"></i></a>
                                    </div>
                                </article>
                            @empty
                                <div class="alert alert-secondary mb-0 w-100">No destinations uploaded from admin yet.</div>
                            @endforelse

                        </div>{{-- /df-cards-grid --}}

                        {{-- Right Arrow --}}
                        <button class="df-carousel-arrow df-carousel-arrow-right" id="dfCarouselArrowRight"
                            aria-label="Scroll right">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M9 18l6-6-6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </button>

                    </div>{{-- /df-carousel-outer --}}

                </div>{{-- /df-carousel-wrapper --}}

                {{-- No Results State --}}
                <div class="df-no-results" id="dfNoResults" style="display:none;" aria-live="assertive">
                    <div class="df-no-results-inner">
                        <div class="df-no-results-icon"><i class="bi bi-search-heart"></i></div>
                        <h3>No destinations found</h3>
                        <p>Try adjusting your filters or clearing them to discover more destinations.</p>
                        <button class="df-btn-search" id="dfClearFiltersAlt" type="button">
                            <i class="bi bi-arrow-counterclockwise"></i> Reset Filters
                        </button>
                    </div>
                </div>


            </div>{{-- /df-results --}}
        </div>{{-- /df-wrapper --}}
        <div class="df-footer">
            <a href="{{ route('destinations.index') }}" class="df-view-all">View all destinations <span aria-hidden="true">→</span></a>
        </div>
    </section>



    {{-- ============================================================
    SECTION: Honeymoon Romantic Luxury Banner
    Add your image: style="--hb-bg: url('{{ asset('images/your-honeymoon-bg.jpg') }}')"
    ============================================================ --}}

    <section class="hb-section" style="--hb-bg: url('{{ asset('images/himachal.jpg') }}');">

        {{-- 3D floating card / content layer --}}
        <div class="hb-inner">

            {{-- Decorative floating orbs --}}
            <div class="hb-orb hb-orb--1" aria-hidden="true"></div>
            <div class="hb-orb hb-orb--2" aria-hidden="true"></div>
            <div class="hb-orb hb-orb--3" aria-hidden="true"></div>

            {{-- Floating hearts --}}
            

            {{-- 3D Content Card --}}
            <div class="hb-card">

                <div class="hb-card-glow" aria-hidden="true"></div>

                <div class="hb-card-body">

                    {{-- Pill --}}
                    <div class="hb-pill">
                        <span class="hb-pill-dot"></span>
                        Exclusive Honeymoon Packages
                    </div>

                    {{-- Headline --}}
                    <h2 class="hb-title">
                        Where Every Moment<br>
                        Becomes <em>Forever</em>
                    </h2>

                    {{-- Sub text --}}
                    <p class="hb-text">
                        Drift away on curated romantic escapes — overwater villas, candlelit sunsets,
                        and memories crafted just for two.
                    </p>

                    {{-- Stats row --}}
                    <div class="hb-stats">
                        <div class="hb-stat">
                            <span class="hb-stat-num">60+</span>
                            <span class="hb-stat-label">Destinations</span>
                        </div>
                        <div class="hb-stat-divider" aria-hidden="true"></div>
                        <div class="hb-stat">
                            <span class="hb-stat-num">5,000+</span>
                            <span class="hb-stat-label">Couples</span>
                        </div>
                        <div class="hb-stat-divider" aria-hidden="true"></div>
                        <div class="hb-stat">
                            <span class="hb-stat-num">4.9 ★</span>
                            <span class="hb-stat-label">Rating</span>
                        </div>
                    </div>

                    {{-- CTA Buttons --}}
                    <div class="hb-actions">
                        <a href="{{ route('honeymoon', ['travel_style' => 'honeymoon']) }}" class="hb-btn hb-btn--primary">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 21C12 21 4 13.5 4 8.5a8 8 0 0 1 16 0C20 13.5 12 21 12 21z"
                                    stroke="currentColor" stroke-width="1.8" />
                                <circle cx="12" cy="8.5" r="2.5" stroke="currentColor" stroke-width="1.8" />
                            </svg>
                            Explore Packages
                        </a>
                        <a href="{{route('contact')}}" class="hb-btn hb-btn--ghost">
                            Customize My Trip
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>

                </div>{{-- /hb-card-body --}}

                {{-- Right decorative visual panel --}}
                <div class="hb-card-visual" aria-hidden="true">
                    <div class="hb-visual-ring hb-visual-ring--1"></div>
                    <div class="hb-visual-ring hb-visual-ring--2"></div>
                    <div class="hb-visual-ring hb-visual-ring--3"></div>

                    <div class="hb-visual-badge hb-visual-badge--top">
                        <span class="hb-badge-icon">🌙</span>
                        <div>
                            <p class="hb-badge-title">Honeymoon Suite</p>
                            <p class="hb-badge-sub">Maldives Overwater Villa</p>
                        </div>
                    </div>

                    <div class="hb-visual-center">
                        <div class="hb-heart-3d">♥</div>
                    </div>

                    <div class="hb-visual-badge hb-visual-badge--bottom">
                        <span class="hb-badge-icon">✈️</span>
                        <div>
                            <p class="hb-badge-title">Starting ₹49,999</p>
                            <p class="hb-badge-sub">Flights + Stay Included</p>
                        </div>
                    </div>
                </div>

            </div>{{-- /hb-card --}}

        </div>{{-- /hb-inner --}}
    </section>

    {{--
    ============================================================
    SECTION: Travel Blog / Insights
    FILE: resources/views/partials/blog-section.blade.php
    INCLUDE: @include('partials.blog-section') in your page
    CSS:
    <link rel="stylesheet" href="{{ asset('assets/css/blog-section.css') }}">
    ============================================================
    --}}


    {{-- Dynamic Blog Section --}}
    @include('partials.home-blog-section')

    @php
        $homeFaqs = [
            [
                'question' => 'How do I book a tour package?',
                'answer' => 'Choose your destination, share your travel dates, and our team will help confirm the itinerary, pricing, and payment steps.',
            ],
            [
                'question' => 'Can I customize my travel plan?',
                'answer' => 'Yes. Hotels, transfers, sightseeing, trip duration, and experiences can be adjusted around your budget and travel style.',
            ],
            [
                'question' => 'Do packages include flights?',
                'answer' => 'Some packages include flights and some are land-only. The package details and our sales team will clearly mention what is included.',
            ],
            [
                'question' => 'What support do I get during the trip?',
                'answer' => 'You get assistance for bookings, itinerary coordination, and on-trip travel support so your holiday stays smooth.',
            ],
        ];
    @endphp

    <section id="faq" class="home-faq-section" aria-labelledby="homeFaqTitle" itemscope itemtype="https://schema.org/FAQPage">
        <div class="home-faq-shell">
            <div class="home-faq-copy">
                <p class="home-faq-eyebrow">FAQs</p>
                <h2 id="homeFaqTitle">General Questions<br>asked by<br>customers<span>.</span></h2>
                <div class="home-faq-support">
                    <p>Our friendly team is always here to help you with quick, clear, and reliable answers whenever needed.</p>
                    <a href="{{ route('contact') }}" class="home-faq-cta">
                        <i class="bi bi-chat-dots" aria-hidden="true"></i>
                        <span>Chat with us</span>
                    </a>
                </div>
            </div>

            <div class="home-faq-list">
                @foreach($homeFaqs as $index => $faq)
                    <details class="home-faq-item" name="home-faq" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question" @if($index === 0) open @endif>
                        <summary itemprop="name">
                            <span class="home-faq-icon" aria-hidden="true"></span>
                            <span>{{ $faq['question'] }}</span>
                        </summary>
                        <div class="home-faq-answer" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
                            <p itemprop="text">{{ $faq['answer'] }}</p>
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Premium Testimonials & Reviews --}}
@include('partials.testimonials-section')@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.home-faq-list').forEach(function (faqList) {
                faqList.querySelectorAll('.home-faq-item').forEach(function (item) {
                    const summary = item.querySelector('summary');

                    if (!summary) {
                        return;
                    }

                    summary.addEventListener('click', function (event) {
                        event.preventDefault();

                        const shouldOpen = !item.open;

                        faqList.querySelectorAll('.home-faq-item').forEach(function (openItem) {
                            if (openItem !== item) {
                                openItem.open = false;
                            }
                        });

                        item.open = shouldOpen;
                    });
                });
            });

            document.querySelectorAll('[data-offers-slider]').forEach(function (slider) {
                const track = slider.querySelector('[data-offers-track]');
                const strip = slider.querySelector('[data-offers-strip]');
                const prev = slider.querySelector('[data-offers-prev]');
                const next = slider.querySelector('[data-offers-next]');

                if (!track || !strip || !prev || !next) {
                    return;
                }

                if (strip.querySelectorAll('.st-offers-card').length <= 1) {
                    return;
                }

                let isAnimating = false;
                let isDragging = false;
                let didDrag = false;
                let preparedPrevDrag = false;
                let dragStartX = 0;
                let dragX = 0;

                const getScrollAmount = function () {
                    const card = strip.querySelector('.st-offers-card');
                    const gap = parseFloat(window.getComputedStyle(strip).columnGap || 0);

                    return card ? card.getBoundingClientRect().width + gap : track.clientWidth;
                };

                const stopAnimation = function () {
                    strip.classList.remove('is-moving');
                    strip.style.transform = 'translate3d(0, 0, 0)';
                    isAnimating = false;
                };

                strip.querySelectorAll('.st-offers-card').forEach(function (card) {
                    card.setAttribute('draggable', 'false');
                    card.addEventListener('dragstart', function (event) {
                        event.preventDefault();
                    });
                });

                const animatePrev = function () {
                    if (isAnimating || isDragging) {
                        return;
                    }

                    const cards = strip.querySelectorAll('.st-offers-card');
                    const amount = getScrollAmount();
                    const lastCard = cards[cards.length - 1];

                    isAnimating = true;
                    strip.insertBefore(lastCard, cards[0]);
                    strip.classList.remove('is-moving');
                    strip.style.transform = `translate3d(-${amount}px, 0, 0)`;

                    requestAnimationFrame(function () {
                        requestAnimationFrame(function () {
                            strip.classList.add('is-moving');
                            strip.style.transform = 'translate3d(0, 0, 0)';
                        });
                    });

                    setTimeout(stopAnimation, 450);
                };

                const animateNext = function () {
                    if (isAnimating || isDragging) {
                        return;
                    }

                    const amount = getScrollAmount();

                    isAnimating = true;
                    strip.classList.add('is-moving');
                    strip.style.transform = `translate3d(-${amount}px, 0, 0)`;

                    setTimeout(function () {
                        const firstCard = strip.querySelector('.st-offers-card');

                        if (firstCard) {
                            strip.appendChild(firstCard);
                        }

                        stopAnimation();
                    }, 450);
                };

                const cancelPreparedPrevDrag = function (withAnimation) {
                    if (!preparedPrevDrag) {
                        strip.style.transform = 'translate3d(0, 0, 0)';
                        isAnimating = false;
                        return;
                    }

                    const amount = getScrollAmount();
                    strip.classList.toggle('is-moving', withAnimation);
                    strip.style.transform = `translate3d(-${amount}px, 0, 0)`;

                    setTimeout(function () {
                        const firstCard = strip.querySelector('.st-offers-card');

                        if (firstCard) {
                            strip.appendChild(firstCard);
                        }

                        preparedPrevDrag = false;
                        stopAnimation();
                    }, withAnimation ? 450 : 0);
                };

                const finishDrag = function () {
                    const amount = getScrollAmount();
                    const threshold = Math.min(90, amount * 0.22);

                    track.classList.remove('is-dragging');
                    isDragging = false;

                    if (!didDrag || Math.abs(dragX) < threshold) {
                        isAnimating = true;
                        cancelPreparedPrevDrag(true);
                        return;
                    }

                    isAnimating = true;
                    strip.classList.add('is-moving');

                    if (dragX < 0) {
                        strip.style.transform = `translate3d(-${amount}px, 0, 0)`;

                        setTimeout(function () {
                            const firstCard = strip.querySelector('.st-offers-card');

                            if (firstCard) {
                                strip.appendChild(firstCard);
                            }

                            stopAnimation();
                        }, 450);

                        return;
                    }

                    strip.style.transform = 'translate3d(0, 0, 0)';
                    setTimeout(function () {
                        preparedPrevDrag = false;
                        stopAnimation();
                    }, 450);
                };

                prev.addEventListener('click', animatePrev);

                next.addEventListener('click', animateNext);

                track.addEventListener('pointerdown', function (event) {
                    if (isAnimating || event.button !== 0) {
                        return;
                    }

                    isDragging = true;
                    didDrag = false;
                    preparedPrevDrag = false;
                    dragStartX = event.clientX;
                    dragX = 0;
                    track.classList.add('is-dragging');
                    strip.classList.remove('is-moving');
                    strip.style.transform = 'translate3d(0, 0, 0)';
                    track.setPointerCapture(event.pointerId);
                });

                track.addEventListener('pointermove', function (event) {
                    if (!isDragging) {
                        return;
                    }

                    dragX = event.clientX - dragStartX;

                    if (Math.abs(dragX) > 4) {
                        didDrag = true;
                    }

                    const amount = getScrollAmount();
                    const cappedDrag = Math.max(-amount, Math.min(amount, dragX));

                    if (cappedDrag > 0 && !preparedPrevDrag) {
                        const cards = strip.querySelectorAll('.st-offers-card');
                        const lastCard = cards[cards.length - 1];

                        strip.insertBefore(lastCard, cards[0]);
                        preparedPrevDrag = true;
                    }

                    if (cappedDrag < 0 && preparedPrevDrag) {
                        const firstCard = strip.querySelector('.st-offers-card');

                        if (firstCard) {
                            strip.appendChild(firstCard);
                        }

                        preparedPrevDrag = false;
                    }

                    const offset = preparedPrevDrag
                        ? -amount + Math.max(0, cappedDrag)
                        : Math.min(0, cappedDrag);

                    strip.style.transform = `translate3d(${offset}px, 0, 0)`;
                });

                track.addEventListener('pointerup', finishDrag);
                track.addEventListener('pointercancel', finishDrag);
                track.addEventListener('lostpointercapture', function () {
                    if (isDragging) {
                        finishDrag();
                    }
                });

                strip.addEventListener('click', function (event) {
                    if (!didDrag) {
                        return;
                    }

                    event.preventDefault();
                    event.stopPropagation();
                });

                window.addEventListener('resize', function () {
                    stopAnimation();
                });

                prev.disabled = false;
                next.disabled = false;
            });
        });
    </script>
@endpush
