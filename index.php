<?php
session_start();
include 'db.php';

$error = "";
if (isset($_GET['error'])) {
    if ($_GET['error'] == "wrongpass") $error = "Wrong password. Try again.";
    if ($_GET['error'] == "nouser") $error = "User not found.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POSA ARCHIVE — Kang Haerin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;1,300;1,400&family=Syne:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --rose:    #c8a2a2;
            --rose-lt: #e8d0d0;
            --rose-dk: #8f6060;
            --cream:   #f5efe8;
            --ink:     #0a0810;
            --ink-2:   #1c1828;
            --glass:   rgba(255,255,255,0.04);
            --border:  rgba(200,162,162,0.18);
            --border2: rgba(200,162,162,0.35);
            --blur: 18px;
        }

        html { scroll-behavior: smooth; }

        body {
            background: var(--ink);
            color: var(--cream);
            font-family: 'Syne', sans-serif;
            font-weight: 400;
            overflow-x: hidden;
            cursor: none;
        }

        /* ─── CUSTOM CURSOR ──────────────────────────────── */
        #cursor {
            width: 8px; height: 8px;
            background: var(--rose);
            border-radius: 50%;
            position: fixed; top: 0; left: 0;
            pointer-events: none; z-index: 9999;
            transform: translate(-50%,-50%);
            transition: transform 0.08s, width 0.25s, height 0.25s, background 0.2s;
        }
        #cursor-ring {
            width: 36px; height: 36px;
            border: 1px solid rgba(200,162,162,0.5);
            border-radius: 50%;
            position: fixed; top: 0; left: 0;
            pointer-events: none; z-index: 9998;
            transform: translate(-50%,-50%);
            transition: transform 0.18s ease-out, width 0.3s, height 0.3s, opacity 0.3s;
        }
        @media (pointer: coarse) {
            #cursor, #cursor-ring { display: none; }
            body { cursor: auto; }
        }

        /* ─── GRAIN OVERLAY ──────────────────────────────── */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none; z-index: 9000; opacity: 0.5;
        }

        /* ─── NAV ─────────────────────────────────────────── */
        nav {
            position: fixed; top: 0; width: 100%;
            padding: 22px 40px;
            display: flex; justify-content: space-between; align-items: center;
            z-index: 800;
            transition: background 0.4s, backdrop-filter 0.4s;
        }
        nav.scrolled {
            background: rgba(10,8,16,0.85);
            backdrop-filter: blur(var(--blur));
            border-bottom: 0.5px solid var(--border);
        }
        .nav-logo {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.05rem;
            letter-spacing: 0.3em;
            text-transform: uppercase;
            color: var(--rose);
        }
        .nav-links { display: flex; gap: 28px; align-items: center; }
        .nav-links a {
            color: var(--cream);
            text-decoration: none;
            font-size: 0.78rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            opacity: 0.7;
            transition: opacity 0.2s, color 0.2s;
        }
        .nav-links a:hover { opacity: 1; color: var(--rose); }

        /* hamburger */
        .hamburger {
            display: none; flex-direction: column; gap: 5px;
            background: none; border: none; cursor: pointer; padding: 6px;
        }
        .hamburger span {
            display: block; width: 24px; height: 1.5px;
            background: var(--cream); transition: 0.3s;
        }
        .mobile-menu {
            display: none;
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(10,8,16,0.97);
            z-index: 700; flex-direction: column;
            justify-content: center; align-items: center; gap: 40px;
        }
        .mobile-menu.open { display: flex; }
        .mobile-menu a {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.5rem; color: var(--cream);
            text-decoration: none; font-style: italic;
            transition: color 0.2s;
        }
        .mobile-menu a:hover { color: var(--rose); }
        .close-menu {
            position: absolute; top: 28px; right: 40px;
            background: none; border: none;
            font-size: 2rem; color: var(--cream); cursor: pointer;
        }

        @media (max-width: 768px) {
            nav { padding: 18px 24px; }
            .nav-links { display: none; }
            .hamburger { display: flex; }
        }

        /* ─── HERO ─────────────────────────────────────────── */
        .hero {
            height: 100svh; min-height: 600px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative; overflow: hidden;
        }
        .hero-img {
            position: relative;
            overflow: hidden;
        }
        .hero-img img {
            width: 100%; height: 100%;
            object-fit: cover; object-position: center 20%;
            filter: grayscale(20%) contrast(1.05);
            transform: scale(1.05);
            animation: heroZoom 14s ease-out forwards;
        }
        @keyframes heroZoom {
            to { transform: scale(1); }
        }
        .hero-img::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(90deg, transparent 60%, var(--ink) 100%),
                        linear-gradient(0deg, var(--ink) 0%, transparent 30%);
        }
        .hero-content {
            display: flex; flex-direction: column;
            justify-content: center; padding: 60px 60px 60px 40px;
            position: relative; z-index: 2;
        }
        .hero-eyebrow {
            font-size: 0.7rem; letter-spacing: 0.4em;
            text-transform: uppercase; color: var(--rose);
            margin-bottom: 24px; opacity: 0;
            animation: fadeUp 0.9s 0.4s forwards;
        }
        .hero-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(4rem, 8vw, 7rem);
            font-weight: 300; line-height: 0.92;
            color: var(--cream);
            opacity: 0; animation: fadeUp 0.9s 0.65s forwards;
        }
        .hero-title em { color: var(--rose); font-style: italic; }
        .hero-sub {
            margin-top: 28px;
            font-size: 0.82rem; line-height: 1.8;
            color: rgba(245,239,232,0.55);
            max-width: 340px;
            opacity: 0; animation: fadeUp 0.9s 0.9s forwards;
        }
        .hero-divider {
            width: 48px; height: 1px;
            background: var(--rose); margin: 32px 0;
            opacity: 0; animation: fadeUp 0.9s 1.1s forwards;
        }

        /* Auth card in hero */
        .auth-card {
            background: var(--glass);
            backdrop-filter: blur(var(--blur));
            border: 0.5px solid var(--border2);
            border-radius: 16px;
            padding: 30px;
            max-width: 340px;
            opacity: 0; animation: fadeUp 0.9s 1.2s forwards;
        }
        .auth-card h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.3rem; font-style: italic;
            margin-bottom: 16px; color: var(--rose-lt);
        }
        .field {
            position: relative; margin-bottom: 14px;
        }
        .field input {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 0.5px solid var(--border2);
            border-radius: 8px;
            padding: 13px 16px;
            color: var(--cream);
            font-family: 'Syne', sans-serif;
            font-size: 0.85rem;
            outline: none;
            transition: border-color 0.2s, background 0.2s;
        }
        .field input:focus {
            border-color: var(--rose);
            background: rgba(200,162,162,0.07);
        }
        .field input::placeholder { color: rgba(245,239,232,0.3); }

        .btn-primary {
            width: 100%;
            padding: 13px;
            background: var(--rose);
            color: var(--ink);
            border: none;
            border-radius: 8px;
            font-family: 'Syne', sans-serif;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
        }
        .btn-primary:hover {
            background: var(--cream);
            transform: translateY(-1px);
        }
        .auth-footer {
            margin-top: 14px; font-size: 0.75rem;
            color: rgba(245,239,232,0.4); text-align: center;
        }
        .auth-footer a { color: var(--rose); text-decoration: none; }

        .error-msg {
            background: rgba(180,60,60,0.18);
            border: 0.5px solid rgba(200,80,80,0.4);
            border-radius: 6px; padding: 10px 14px;
            font-size: 0.78rem; color: #f4a0a0;
            margin-bottom: 14px;
        }

        .welcome-hero {
            opacity: 0; animation: fadeUp 0.9s 1.2s forwards;
        }
        .welcome-hero p { color: rgba(245,239,232,0.55); font-size: 0.85rem; margin-bottom: 20px; }
        .btn-outline {
            display: inline-block;
            border: 0.5px solid var(--border2);
            color: var(--cream);
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 8px;
            font-size: 0.8rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            transition: background 0.2s, border-color 0.2s;
        }
        .btn-outline:hover { background: var(--glass); border-color: var(--rose); }

        /* Hero responsive */
        @media (max-width: 900px) {
            .hero { grid-template-columns: 1fr; }
            .hero-img {
                position: absolute; inset: 0; z-index: 0;
            }
            .hero-img::after {
                background: linear-gradient(0deg, var(--ink) 20%, rgba(10,8,16,0.6) 100%);
            }
            .hero-content {
                position: relative; z-index: 2;
                padding: 100px 24px 60px;
                justify-content: flex-end;
                min-height: 100svh;
            }
            .hero-title { font-size: clamp(3rem, 14vw, 5.5rem); }
        }

        /* ─── SCROLL MARQUEE ──────────────────────────────── */
        .marquee-wrap {
            overflow: hidden;
            border-top: 0.5px solid var(--border);
            border-bottom: 0.5px solid var(--border);
            padding: 14px 0;
            background: rgba(255,255,255,0.02);
        }
        .marquee-track {
            display: flex; gap: 60px;
            white-space: nowrap;
            animation: marqueeScroll 28s linear infinite;
        }
        .marquee-track span {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.1rem; font-style: italic;
            color: var(--rose); opacity: 0.6;
            letter-spacing: 0.05em;
        }
        .marquee-track .dot { color: var(--rose-dk); }
        @keyframes marqueeScroll {
            from { transform: translateX(0); }
            to   { transform: translateX(-50%); }
        }

        /* ─── SECTION BASICS ──────────────────────────────── */
        .section {
            max-width: 1160px;
            margin: 0 auto;
            padding: 100px 40px;
        }
        @media (max-width: 600px) { .section { padding: 70px 20px; } }

        .section-label {
            font-size: 0.65rem; letter-spacing: 0.5em;
            text-transform: uppercase; color: var(--rose);
            margin-bottom: 12px;
        }
        .section-title {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.2rem, 5vw, 3.6rem);
            font-weight: 300; line-height: 1.1;
            color: var(--cream);
            margin-bottom: 40px;
        }

        /* ─── ABOUT ─────────────────────────────────────────── */
        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px; align-items: center;
        }
        .about-text p {
            font-size: 0.92rem; line-height: 1.9;
            color: rgba(245,239,232,0.6);
            margin-bottom: 18px;
        }
        .about-text blockquote {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.4rem; font-style: italic;
            color: var(--rose-lt);
            border-left: 2px solid var(--rose);
            padding-left: 24px;
            margin: 28px 0;
            line-height: 1.5;
        }
        .about-visual {
            position: relative; height: 480px;
        }
        .about-visual img {
            width: 80%; height: 100%;
            object-fit: cover;
            border-radius: 12px;
            filter: grayscale(30%) contrast(1.05);
            position: absolute; right: 0;
        }
        .about-visual::before {
            content: '';
            position: absolute; left: 0; bottom: -20px;
            width: 60%; height: 70%;
            border: 1px solid var(--border2);
            border-radius: 12px; z-index: -1;
        }
        @media (max-width: 768px) {
            .about-grid { grid-template-columns: 1fr; }
            .about-visual { height: 320px; margin-top: 30px; }
            .about-visual img { width: 100%; }
        }

        /* ─── GALLERY ───────────────────────────────────────── */
        .gallery-masonry {
            columns: 3; column-gap: 16px;
        }
        .gallery-masonry .g-item {
            break-inside: avoid;
            margin-bottom: 16px;
            position: relative; overflow: hidden;
            border-radius: 10px;
            cursor: pointer;
        }
        .gallery-masonry .g-item img {
            width: 100%; display: block;
            filter: grayscale(50%) contrast(1.08);
            transition: transform 0.7s cubic-bezier(0.25,0.46,0.45,0.94),
                        filter 0.5s;
        }
        .gallery-masonry .g-item:hover img {
            transform: scale(1.06);
            filter: grayscale(0%) contrast(1);
        }
        .g-item-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(0deg, rgba(10,8,16,0.7) 0%, transparent 50%);
            opacity: 0; transition: opacity 0.4s;
            display: flex; align-items: flex-end; padding: 16px;
        }
        .g-item:hover .g-item-overlay { opacity: 1; }
        .g-item-overlay span {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic; font-size: 0.95rem;
            color: var(--cream);
        }
        @media (max-width: 768px) { .gallery-masonry { columns: 2; } }
        @media (max-width: 480px) { .gallery-masonry { columns: 1; } }

        /* Lightbox */
        #lightbox {
            display: none; position: fixed; inset: 0;
            background: rgba(10,8,16,0.95); z-index: 2000;
            align-items: center; justify-content: center;
            padding: 20px;
        }
        #lightbox.open { display: flex; }
        #lightbox img {
            max-width: 90vw; max-height: 90vh;
            border-radius: 8px; object-fit: contain;
        }
        #lightbox-close {
            position: absolute; top: 24px; right: 32px;
            background: none; border: none;
            font-size: 2rem; color: var(--cream); cursor: pointer;
            opacity: 0.6; transition: opacity 0.2s;
        }
        #lightbox-close:hover { opacity: 1; }

        /* ─── BOARD SECTION ─────────────────────────────────── */
        .board-compose {
            background: var(--glass);
            backdrop-filter: blur(var(--blur));
            border: 0.5px solid var(--border2);
            border-radius: 16px;
            padding: 36px;
            margin-bottom: 40px;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 20px; align-items: end;
        }
        .board-compose textarea {
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 0.5px solid var(--border2);
            border-radius: 8px;
            padding: 14px 16px;
            color: var(--cream);
            font-family: 'Syne', sans-serif;
            font-size: 0.9rem;
            resize: none; min-height: 90px;
            outline: none;
            transition: border-color 0.2s;
        }
        .board-compose textarea:focus { border-color: var(--rose); }
        .board-compose textarea::placeholder { color: rgba(245,239,232,0.28); }
        .compose-actions { display: flex; flex-direction: column; gap: 12px; }
        .color-chips { display: flex; gap: 8px; }
        .chip {
            width: 22px; height: 22px; border-radius: 50%;
            border: 2px solid transparent;
            cursor: pointer; transition: transform 0.2s, border-color 0.2s;
        }
        .chip:hover, .chip.active { transform: scale(1.2); border-color: var(--cream); }
        .chip-pink  { background: #ff7eb9; }
        .chip-yellow { background: #f7e05a; }
        .chip-blue  { background: #7afcff; }
        .chip-green { background: #98ff98; }
        .chip-lav   { background: #c8a2ff; }
        .btn-post {
            background: var(--rose); border: none;
            padding: 12px 24px; border-radius: 8px;
            color: var(--ink); font-family: 'Syne', sans-serif;
            font-size: 0.8rem; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase;
            cursor: pointer; white-space: nowrap;
            transition: background 0.2s;
        }
        .btn-post:hover { background: var(--cream); }
        @media (max-width: 600px) {
            .board-compose { grid-template-columns: 1fr; }
        }

        /* Sticky board */
        .sticky-board {
            width: 100%; height: 540px;
            background: #0b0914;
            border-radius: 16px;
            border: 0.5px solid var(--border);
            position: relative; overflow: hidden;
        }
        /* faint grid lines */
        .sticky-board::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(200,162,162,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(200,162,162,0.04) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        .sticky-note {
            width: 170px; min-height: 170px;
            padding: 16px;
            position: absolute;
            cursor: grab;
            border-radius: 2px;
            box-shadow: 4px 6px 20px rgba(0,0,0,0.45);
            font-family: 'Caveat', 'Comic Sans MS', cursive;
            color: #1a0a0a;
            transform: rotate(-2deg);
            transition: transform 0.25s, box-shadow 0.25s;
            user-select: none;
            font-size: 0.95rem; line-height: 1.5;
        }
        .sticky-note:hover {
            transform: rotate(0deg) scale(1.06);
            box-shadow: 8px 12px 32px rgba(0,0,0,0.55);
            z-index: 50;
        }
        .sticky-note:active { cursor: grabbing; }
        .sticky-note strong {
            font-size: 0.78rem; letter-spacing: 0.04em;
            display: block; margin-bottom: 8px;
            opacity: 0.65;
        }
        .note-pink   { background: #ffadcc; }
        .note-yellow { background: #f7e05a; }
        .note-blue   { background: #7afcff; }
        .note-green  { background: #98ff98; }
        .note-lav    { background: #c8a2ff; }

        /* Pin on top */
        .sticky-note::before {
            content: '';
            width: 10px; height: 10px;
            background: #e05;
            border-radius: 50%;
            position: absolute; top: -5px; left: 50%;
            transform: translateX(-50%);
            box-shadow: 0 2px 4px rgba(0,0,0,0.4);
        }

        /* ─── FOOTER ─────────────────────────────────────────── */
        footer {
            border-top: 0.5px solid var(--border);
            padding: 40px;
            display: flex; justify-content: space-between; align-items: center;
            flex-wrap: wrap; gap: 16px;
        }
        footer p {
            font-size: 0.72rem; color: rgba(245,239,232,0.3);
            letter-spacing: 0.1em;
        }
        footer .footer-logo {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic; color: var(--rose);
            font-size: 1.2rem;
        }

        /* ─── ANIMATIONS ─────────────────────────────────────── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(28px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .reveal {
            opacity: 0; transform: translateY(32px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        .reveal.visible { opacity: 1; transform: translateY(0); }

        /* ─── SCROLL INDICATOR ──────────────────────────────── */
        .scroll-hint {
            position: absolute; bottom: 32px; left: 50%;
            transform: translateX(-50%);
            display: flex; flex-direction: column; align-items: center; gap: 8px;
            opacity: 0; animation: fadeUp 1s 1.8s forwards;
            z-index: 3;
        }
        .scroll-hint span {
            font-size: 0.62rem; letter-spacing: 0.3em;
            text-transform: uppercase; color: rgba(245,239,232,0.4);
        }
        .scroll-line {
            width: 1px; height: 40px;
            background: linear-gradient(var(--rose), transparent);
            animation: scrollPulse 2s infinite;
        }
        @keyframes scrollPulse {
            0%, 100% { opacity: 0.3; }
            50% { opacity: 1; }
        }

        /* ─── UPLOAD SECTION ────────────────────────────────── */
        .upload-zone {
            border: 1px dashed var(--border2);
            border-radius: 16px;
            padding: 60px 40px;
            text-align: center;
            transition: border-color 0.2s, background 0.2s;
            cursor: pointer;
        }
        .upload-zone:hover { border-color: var(--rose); background: rgba(200,162,162,0.04); }
        .upload-zone p { color: rgba(245,239,232,0.4); font-size: 0.85rem; margin-top: 12px; }

        input[type="file"] { display: none; }

        /* ─── STATS STRIP ───────────────────────────────────── */
        .stats-strip {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1px;
            background: var(--border);
            border: 0.5px solid var(--border);
            border-radius: 12px; overflow: hidden;
            margin-top: 60px;
        }
        .stat {
            background: var(--ink-2);
            padding: 28px 20px; text-align: center;
        }
        .stat-num {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.4rem; color: var(--rose);
        }
        .stat-label {
            font-size: 0.68rem; letter-spacing: 0.2em;
            text-transform: uppercase; color: rgba(245,239,232,0.35);
            margin-top: 4px;
        }
        @media (max-width: 480px) {
            .stats-strip { grid-template-columns: 1fr; }
        }
    </style>
    <!-- Handwriting font for sticky notes -->
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

<!-- Custom cursor -->
<div id="cursor"></div>
<div id="cursor-ring"></div>

<!-- Mobile menu -->
<div class="mobile-menu" id="mobileMenu">
    <button class="close-menu" id="closeMenu">×</button>
    <?php if(isset($_SESSION['username'])): ?>
        <a href="#about">About</a>
        <a href="#gallery">Gallery</a>
        <a href="#board">Board</a>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="#about">About</a>
        <a href="#gallery">Gallery</a>
        <a href="register.php">Register</a>
    <?php endif; ?>
</div>

<!-- Nav -->
<nav id="mainNav">
    <div class="nav-logo">POSA ARCHIVE</div>
    <div class="nav-links">
        <a href="#about">About</a>
        <a href="#gallery">Gallery</a>
        <?php if(isset($_SESSION['username'])): ?>
            <a href="#board">Board</a>
            <a href="logout.php">Logout (@<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
        <?php else: ?>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
    <button class="hamburger" id="hamburger" aria-label="Open menu">
        <span></span><span></span><span></span>
    </button>
</nav>

<!-- ─── HERO ───────────────────────────────────────────────── -->
<section class="hero">
    <div class="hero-img">
        <img src="assets/haerin_main.jpg" alt="Kang Haerin">
    </div>
    <div class="hero-content">
        <p class="hero-eyebrow">Tokki's Digital Sanctuary</p>
        <h1 class="hero-title">
            Kang<br><em>Haerin</em>
        </h1>
        <p class="hero-sub">A cinematic archive dedicated to POSA of NewJeans — preserving every frame, every moment.</p>
        <div class="hero-divider"></div>

        <?php if(!isset($_SESSION['username'])): ?>
            <div class="auth-card">
                <h3>Enter the Archive</h3>
                <?php if($error): ?>
                    <div class="error-msg"><?php echo $error; ?></div>
                <?php endif; ?>
                <form action="login.php" method="POST" autocomplete="on">
                    <div class="field">
                        <input type="text" name="username" placeholder="Username" required autocomplete="username">
                    </div>
                    <div class="field">
                        <input type="password" name="password" placeholder="Password" required autocomplete="current-password">
                    </div>
                    <button type="submit" name="login" class="btn-primary">Enter</button>
                </form>
                <p class="auth-footer">No account? <a href="register.php">Register here</a></p>
            </div>
        <?php else: ?>
            <div class="welcome-hero">
                <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
                <a href="#gallery" class="btn-outline">Explore Archive →</a>
            </div>
        <?php endif; ?>
    </div>
    <div class="scroll-hint">
        <span>Scroll</span>
        <div class="scroll-line"></div>
    </div>
</section>

<!-- ─── MARQUEE ────────────────────────────────────────────── -->
<div class="marquee-wrap">
    <div class="marquee-track">
        <?php
        $items = ["Kang Haerin", "NewJeans", "POSA", "Tokki", "Cinematic Archive", "2024", "Haerin", "뉴진스"];
        $full = array_merge($items, $items);
        foreach($full as $item) {
            echo "<span>$item</span><span class='dot'>✦</span>";
        }
        ?>
    </div>
</div>

<!-- ─── ABOUT ──────────────────────────────────────────────── -->
<section class="section" id="about">
    <div class="about-grid reveal">
        <div class="about-text">
            <p class="section-label">About the Archive</p>
            <h2 class="section-title">A love letter<br><em>in frames.</em></h2>
            <p>Ito ay isang digital sanctuary na inilaan para kay <strong>POSA</strong> ng NewJeans — si Kang Haerin. Dito ay maaari mong balikan ang mga cinematic moments at i-preserve ang iyong mga paboritong alaala kasama ang community ng mga Tokki.</p>
            <blockquote>"Ginawa ko ito para sa lahat ng Tokki. Sana mag-enjoy kayo."</blockquote>
            <p>Browse the gallery, leave your sticky notes, and keep every memory alive.</p>

            <div class="stats-strip">
                <div class="stat">
                    <div class="stat-num">∞</div>
                    <div class="stat-label">Memories</div>
                </div>
                <div class="stat">
                    <div class="stat-num">1</div>
                    <div class="stat-label">Haerin</div>
                </div>
                <div class="stat">
                    <div class="stat-num">∀</div>
                    <div class="stat-label">Tokki</div>
                </div>
            </div>
        </div>
        <div class="about-visual">
            <img src="assets/hae2.jpg" alt="Haerin">
        </div>
    </div>
</section>

<!-- ─── GALLERY ────────────────────────────────────────────── -->
<section class="section" id="gallery">
    <div class="reveal">
        <p class="section-label">Gallery</p>
        <h2 class="section-title">Cinematic<br>highlights.</h2>
    </div>
    <div class="gallery-masonry reveal">
        <div class="g-item" onclick="openLightbox('assets/hae1.jpg')">
            <img src="assets/hae1.jpg" alt="Haerin 1">
            <div class="g-item-overlay"><span>Film No. 001</span></div>
        </div>
        <div class="g-item" onclick="openLightbox('assets/hae2.jpg')">
            <img src="assets/hae2.jpg" alt="Haerin 2" style="margin-top:32px;">
            <div class="g-item-overlay"><span>Film No. 002</span></div>
        </div>
        <div class="g-item" onclick="openLightbox('assets/hae3.jpg')">
            <img src="assets/hae3.jpg" alt="Haerin 3">
            <div class="g-item-overlay"><span>Film No. 003</span></div>
        </div>
        <?php
        // Add more gallery images dynamically if you have them
        // $sql = "SELECT * FROM gallery LIMIT 6"; ...
        ?>
    </div>
</section>

<!-- Lightbox -->
<div id="lightbox">
    <button id="lightbox-close" onclick="closeLightbox()">×</button>
    <img id="lightbox-img" src="" alt="">
</div>

<!-- ─── STICKY BOARD ───────────────────────────────────────── -->
<?php if(isset($_SESSION['username'])): ?>
<section class="section" id="board">
    <div class="reveal">
        <p class="section-label">Message Board</p>
        <h2 class="section-title">Leave your<br>note, Tokki.</h2>
    </div>

    <div class="board-compose reveal">
        <form action="post_message.php" method="POST" id="noteForm">
            <textarea name="message" id="noteText" placeholder="Anong mensahe mo para kay Haerin?" required></textarea>
            <input type="hidden" name="color" id="noteColor" value="note-pink">
            <div style="display:flex; gap:10px; align-items:center; margin-top:10px;">
                <span style="font-size:0.7rem; letter-spacing:0.15em; text-transform:uppercase; color:rgba(245,239,232,0.35);">Color</span>
                <div class="color-chips">
                    <div class="chip chip-pink active"  onclick="setColor('note-pink',this)"  title="Pink"></div>
                    <div class="chip chip-yellow"        onclick="setColor('note-yellow',this)" title="Yellow"></div>
                    <div class="chip chip-blue"          onclick="setColor('note-blue',this)"  title="Blue"></div>
                    <div class="chip chip-green"         onclick="setColor('note-green',this)" title="Green"></div>
                    <div class="chip chip-lav"           onclick="setColor('note-lav',this)"   title="Lavender"></div>
                </div>
            </div>
        </form>
        <div class="compose-actions">
            <button type="submit" form="noteForm" class="btn-post">Post Note</button>
        </div>
    </div>

    <div class="sticky-board reveal" id="stickyBoard">
        <?php
        $sql = "SELECT * FROM messages ORDER BY id DESC LIMIT 12";
        $result = $conn->query($sql);
        $positions = [];
        while($row = $result->fetch_assoc()):
            do {
                $left = rand(3, 68);
                $top  = rand(6, 58);
                $ok = true;
                foreach($positions as $p) {
                    if(abs($p[0]-$left)<18 && abs($p[1]-$top)<18) { $ok=false; break; }
                }
            } while(!$ok && count($positions) < 20);
            $positions[] = [$left, $top];
            $colorClass = isset($row['color']) ? $row['color'] : 'note-yellow';
            $rot = rand(-4, 4);
        ?>
            <div class="sticky-note <?php echo htmlspecialchars($colorClass); ?>"
                 style="left:<?php echo $left; ?>%; top:<?php echo $top; ?>%; transform:rotate(<?php echo $rot; ?>deg)">
                <strong>@<?php echo htmlspecialchars($row['username']); ?></strong>
                <?php echo nl2br(htmlspecialchars($row['message'])); ?>
            </div>
        <?php endwhile; ?>
    </div>
</section>
<?php endif; ?>

<!-- ─── UPLOAD ─────────────────────────────────────────────── -->
<?php if(isset($_SESSION['username'])): ?>
<section class="section" id="upload">
    <div class="reveal">
        <p class="section-label">Contribute</p>
        <h2 class="section-title">Add to the<br>archive.</h2>
    </div>
    <div class="upload-zone reveal" onclick="document.getElementById('fileInput').click()">
        <svg width="40" height="40" fill="none" stroke="rgba(200,162,162,0.5)" stroke-width="1.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V8m0 0-3 3m3-3 3 3M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
        </svg>
        <p>Drop your photo here, or click to browse</p>
        <input type="file" id="fileInput" accept="image/*">
    </div>
</section>
<?php endif; ?>

<!-- ─── FOOTER ─────────────────────────────────────────────── -->
<footer>
    <div class="footer-logo">POSA Archive</div>
    <p>Made with love for every Tokki &nbsp;✦&nbsp; <?php echo date('Y'); ?></p>
    <p>Kang Haerin © NewJeans</p>
</footer>

<script>
/* ── CURSOR ───────────────────────────────────── */
const cur = document.getElementById('cursor');
const ring = document.getElementById('cursor-ring');
document.addEventListener('mousemove', e => {
    cur.style.left  = e.clientX + 'px';
    cur.style.top   = e.clientY + 'px';
    ring.style.left = e.clientX + 'px';
    ring.style.top  = e.clientY + 'px';
});
document.querySelectorAll('a, button, .g-item, .sticky-note, .chip').forEach(el => {
    el.addEventListener('mouseenter', () => {
        cur.style.width = '14px'; cur.style.height = '14px';
        ring.style.width = '50px'; ring.style.height = '50px';
    });
    el.addEventListener('mouseleave', () => {
        cur.style.width = '8px'; cur.style.height = '8px';
        ring.style.width = '36px'; ring.style.height = '36px';
    });
});

/* ── NAV SCROLL ──────────────────────────────── */
const nav = document.getElementById('mainNav');
window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 60);
});

/* ── HAMBURGER ───────────────────────────────── */
document.getElementById('hamburger').addEventListener('click', () => {
    document.getElementById('mobileMenu').classList.add('open');
});
document.getElementById('closeMenu').addEventListener('click', () => {
    document.getElementById('mobileMenu').classList.remove('open');
});
document.querySelectorAll('.mobile-menu a').forEach(a => {
    a.addEventListener('click', () => {
        document.getElementById('mobileMenu').classList.remove('open');
    });
});

/* ── SCROLL REVEAL ───────────────────────────── */
const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if(e.isIntersecting) { e.target.classList.add('visible'); }
    });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

/* ── GALLERY LIGHTBOX ────────────────────────── */
function openLightbox(src) {
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    document.getElementById('lightbox').classList.remove('open');
    document.body.style.overflow = '';
}
document.getElementById('lightbox')?.addEventListener('click', function(e) {
    if(e.target === this) closeLightbox();
});
document.addEventListener('keydown', e => { if(e.key === 'Escape') closeLightbox(); });

/* ── NOTE COLOR ──────────────────────────────── */
function setColor(val, el) {
    document.getElementById('noteColor').value = val;
    document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
}

/* ── STICKY NOTE DRAG ────────────────────────── */
(function(){
    const board = document.getElementById('stickyBoard');
    if(!board) return;
    let active = null, sx, sy, ox, oy;

    board.querySelectorAll('.sticky-note').forEach(note => {
        note.addEventListener('pointerdown', e => {
            e.preventDefault();
            active = note;
            const rect = note.getBoundingClientRect();
            const boardRect = board.getBoundingClientRect();
            sx = e.clientX; sy = e.clientY;
            ox = rect.left - boardRect.left;
            oy = rect.top - boardRect.top;
            note.style.zIndex = 100;
            note.setPointerCapture(e.pointerId);
        });
        note.addEventListener('pointermove', e => {
            if(active !== note) return;
            const boardRect = board.getBoundingClientRect();
            const dx = e.clientX - sx;
            const dy = e.clientY - sy;
            let newLeft = ox + dx;
            let newTop  = oy + dy;
            newLeft = Math.max(0, Math.min(board.clientWidth  - note.offsetWidth,  newLeft));
            newTop  = Math.max(0, Math.min(board.clientHeight - note.offsetHeight, newTop));
            note.style.left = newLeft + 'px';
            note.style.top  = newTop  + 'px';
        });
        note.addEventListener('pointerup', () => { active = null; });
    });
})();
</script>
</body>
</html>