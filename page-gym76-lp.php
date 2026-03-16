<?php
/**
 * Template Name: GYM76 LP
 * Description: GYM76 パーソナルジム ランディングページ v4
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GYM76｜名古屋・高岳のパーソナルトレーニングジム</title>
<?php wp_head(); ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@300;400;500;600;700&family=Shippori+Mincho:wght@400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;1,300;1,400&display=swap" rel="stylesheet">
<style>
/* =====================================================
   GYM76 LP v4
   ベース：#e1e2e4  メイン：#00582d  ゴールド  明朝体
   高級感・洗練・SPACE GYM構成参考
   ===================================================== */
:root {
  --base:    #e1e2e4;
  --base2:   #d4d5d7;
  --white:   #ffffff;
  --green:   #00582d;
  --green2:  #006e38;
  --green3:  #004d27;
  --gold:    #b8973a;
  --gold2:   #d4af50;
  --gold-lt: #f0e4b8;
  --dark:    #1a1a18;
  --gray:    #6b6b6a;
  --border:  #c8c9cb;
  --serif:   'Shippori Mincho', 'Noto Serif JP', serif;
  --roman:   'Cormorant Garamond', serif;
  --line:    #06c755;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body {
  background: var(--base);
  color: var(--dark);
  font-family: var(--serif);
  font-weight: 400;
  overflow-x: hidden;
  line-height: 1.8;
}
.admin-bar .site-header { top: 32px; }
@media screen and (max-width: 782px) { .admin-bar .site-header { top: 46px; } }

/* ============ キャンペーンバナー（最上部固定） ============ */
.camp-banner {
  position: fixed; top: 0; left: 0; right: 0; z-index: 200;
  background: var(--green);
  border-bottom: 1px solid var(--gold);
  padding: 10px 20px;
  display: flex; align-items: center; justify-content: center; gap: 20px;
  flex-wrap: wrap;
}
.camp-text {
  font-size: 0.82rem; color: var(--gold2); letter-spacing: 0.12em;
  font-weight: 600;
}
.camp-text strong { color: #fff; font-weight: 700; }
.camp-btn {
  background: var(--gold); color: var(--dark);
  font-family: var(--serif); font-size: 0.78rem; font-weight: 700;
  letter-spacing: 0.1em; padding: 7px 20px;
  border: none; cursor: pointer; border-radius: 1px;
  white-space: nowrap; text-decoration: none;
  transition: background 0.2s;
}
.camp-btn:hover { background: var(--gold2); }

/* ============ HEADER ============ */
.site-header {
  position: fixed; top: 40px; left: 0; right: 0; z-index: 100;
  background: rgba(255,255,255,0.97);
  border-bottom: 1px solid var(--border);
  display: flex; justify-content: space-between; align-items: center;
  padding: 0 48px; height: 68px;
  transition: box-shadow 0.3s, top 0.3s;
}
.site-header.scrolled { box-shadow: 0 2px 20px rgba(0,0,0,0.08); }
.hdr-logo {
  font-family: var(--roman);
  font-size: 1.7rem; font-weight: 600; letter-spacing: 0.1em;
  color: var(--green); text-decoration: none;
}
.hdr-logo sup {
  font-size: 0.5em; color: var(--gold);
  vertical-align: super; letter-spacing: 0;
}
.hdr-nav { display: flex; gap: 28px; align-items: center; }
.hdr-nav a {
  font-size: 0.78rem; letter-spacing: 0.12em;
  color: var(--gray); text-decoration: none; transition: color 0.2s;
}
.hdr-nav a:hover { color: var(--green); }
.hdr-cta {
  background: var(--green); color: #fff !important;
  padding: 10px 22px; font-size: 0.78rem; letter-spacing: 0.1em;
  transition: background 0.2s !important;
}
.hdr-cta:hover { background: var(--green2) !important; }
.hamburger { display: none; flex-direction: column; gap: 5px; cursor: pointer; }
.hamburger span { width: 24px; height: 1.5px; background: var(--dark); display: block; }

/* ============ HERO ============ */
.hero {
  min-height: 100vh;
  padding-top: 108px; /* banner + header */
  display: flex; align-items: center;
  background: var(--white);
  position: relative; overflow: hidden;
}
.hero::before {
  content: '';
  position: absolute; inset: 0;
  background:
    linear-gradient(160deg, rgba(0,88,45,0.04) 0%, transparent 50%),
    repeating-linear-gradient(
      90deg,
      transparent,
      transparent 79px,
      rgba(0,88,45,0.025) 79px,
      rgba(0,88,45,0.025) 80px
    );
}
.hero-inner {
  max-width: 1160px; margin: 0 auto; padding: 60px 48px;
  position: relative; z-index: 1;
  display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center;
}
.hero-left {}
.hero-eyebrow {
  font-family: var(--roman);
  font-size: 0.78rem; letter-spacing: 0.35em; text-transform: uppercase;
  color: var(--gold); margin-bottom: 24px;
  display: flex; align-items: center; gap: 14px;
}
.hero-eyebrow::before { content: ''; width: 40px; height: 1px; background: var(--gold); }
.hero h1 {
  font-size: clamp(1.6rem, 3.2vw, 2.6rem);
  font-weight: 700; line-height: 1.55; letter-spacing: 0.06em;
  margin-bottom: 20px; color: var(--dark);
}
.hero h1 em {
  font-style: normal; display: block;
  font-family: var(--roman); font-size: clamp(2.8rem, 5.5vw, 4.8rem);
  font-weight: 300; letter-spacing: 0.08em; line-height: 1.1;
  color: var(--green); margin-bottom: 10px;
}
.hero-lead {
  font-size: 0.95rem; line-height: 2; color: var(--gray);
  margin-bottom: 36px; max-width: 440px;
}
.hero-btns { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 48px; }
.btn-main {
  display: inline-flex; align-items: center; gap: 10px;
  background: var(--green); color: #fff;
  font-family: var(--serif); font-size: 0.88rem; letter-spacing: 0.12em;
  padding: 16px 36px; text-decoration: none;
  border: 1px solid var(--green);
  transition: background 0.2s, transform 0.2s;
}
.btn-main:hover { background: var(--green2); transform: translateY(-1px); }
.btn-gold {
  display: inline-flex; align-items: center; gap: 10px;
  background: transparent; color: var(--green);
  font-family: var(--serif); font-size: 0.88rem; letter-spacing: 0.12em;
  padding: 16px 32px; text-decoration: none;
  border: 1px solid var(--gold);
  transition: background 0.2s, color 0.2s;
}
.btn-gold:hover { background: var(--gold-lt); }
.hero-stats { display: flex; gap: 32px; flex-wrap: wrap; }
.hero-stat {}
.stat-num {
  font-family: var(--roman);
  font-size: 2.2rem; font-weight: 500; color: var(--green); line-height: 1;
  letter-spacing: 0.04em;
}
.stat-unit { font-size: 0.85rem; color: var(--green); }
.stat-lbl { font-size: 0.72rem; color: var(--gray); margin-top: 4px; letter-spacing: 0.1em; }
.stat-sep { width: 1px; height: 44px; background: var(--border); align-self: center; }

.hero-right {
  position: relative;
  background: var(--green3);
  min-height: 480px;
  display: flex; flex-direction: column; justify-content: flex-end;
  overflow: hidden;
}
.hero-right::before {
  content: 'GYM76';
  position: absolute; bottom: -20px; right: -10px;
  font-family: var(--roman); font-size: 9rem; font-weight: 600;
  color: rgba(255,255,255,0.04); line-height: 1;
  pointer-events: none;
}
.hero-img-placeholder {
  position: absolute; inset: 0;
  background: linear-gradient(160deg, #00582d 0%, #003d1f 100%);
}
/* 動画用 */
.hero-video {
  position: absolute; inset: 0; width: 100%; height: 100%;
  object-fit: cover; opacity: 0.45;
}
.hero-right-content {
  position: relative; z-index: 1; padding: 36px;
}
.hero-tag {
  display: inline-flex; align-items: center; gap: 10px;
  background: rgba(184,151,58,0.15);
  border: 1px solid rgba(184,151,58,0.4);
  color: var(--gold2); font-size: 0.82rem; letter-spacing: 0.1em;
  padding: 10px 18px; margin-bottom: 12px;
}

/* ============ RIBBON ============ */
.ribbon {
  background: var(--green); overflow: hidden; padding: 12px 0;
  border-top: 1px solid var(--gold);
  border-bottom: 1px solid var(--gold);
}
.ribbon-track {
  display: flex; white-space: nowrap;
  animation: ribbonScroll 22s linear infinite;
}
.ribbon-track span {
  font-family: var(--roman);
  font-size: 0.72rem; letter-spacing: 0.28em; text-transform: uppercase;
  color: rgba(212,175,80,0.85); padding: 0 28px;
}
.ribbon-track span.sep { color: rgba(212,175,80,0.35); padding: 0 6px; }
@keyframes ribbonScroll { from{transform:translateX(0)} to{transform:translateX(-50%)} }

/* ============ SECTION COMMON ============ */
.sec { position: relative; }
.sec-inner { max-width: 1160px; margin: 0 auto; padding: 100px 48px; }
.sec-label {
  font-family: var(--roman);
  font-size: 0.72rem; letter-spacing: 0.35em; text-transform: uppercase;
  color: var(--gold); margin-bottom: 14px;
  display: flex; align-items: center; gap: 14px;
}
.sec-label::before { content: ''; width: 28px; height: 1px; background: var(--gold); }
.sec-title {
  font-size: clamp(1.8rem, 3.5vw, 3rem);
  font-weight: 700; line-height: 1.35; letter-spacing: 0.06em; margin-bottom: 20px;
}
.sec-desc { font-size: 0.95rem; line-height: 2; color: var(--gray); max-width: 520px; }
.sec-divider {
  width: 48px; height: 1px; background: var(--gold); margin: 24px 0;
}

/* ============ FEATURES（選ばれる理由） ============ */
.features { background: var(--white); }
.feat-grid {
  display: grid; grid-template-columns: repeat(3,1fr);
  gap: 1px; background: var(--border); margin-top: 60px;
  border: 1px solid var(--border);
}
.feat-card {
  background: var(--white); padding: 44px 36px;
  position: relative; overflow: hidden;
  opacity: 0; transform: translateY(20px);
  transition: opacity 0.6s ease, transform 0.6s ease, background 0.25s;
}
.feat-card:nth-child(2){transition-delay:.1s}
.feat-card:nth-child(3){transition-delay:.2s}
.feat-card:nth-child(4){transition-delay:.1s}
.feat-card:nth-child(5){transition-delay:.2s}
.feat-card:nth-child(6){transition-delay:.3s}
.feat-card.visible{ opacity:1; transform:translateY(0); }
.feat-card:hover{ background: #f7f8f4; }
.feat-top-line {
  position: absolute; top: 0; left: 0; right: 0; height: 2px;
  background: var(--gold); transform: scaleX(0); transform-origin: left;
  transition: transform 0.3s ease;
}
.feat-card:hover .feat-top-line { transform: scaleX(1); }
.feat-num {
  font-family: var(--roman);
  font-size: 3rem; font-weight: 300; color: rgba(0,88,45,0.1);
  line-height: 1; margin-bottom: 20px; letter-spacing: 0.05em;
}
.feat-card h3 {
  font-size: 1.05rem; font-weight: 700; letter-spacing: 0.08em;
  margin-bottom: 14px; color: var(--dark);
  border-left: 2px solid var(--gold); padding-left: 12px;
}
.feat-card p { font-size: 0.88rem; line-height: 1.95; color: var(--gray); }

/* ============ TRAINER MESSAGE ============ */
.trainer-msg { background: var(--green3); }
.trainer-inner {
  max-width: 1160px; margin: 0 auto; padding: 100px 48px;
  display: grid; grid-template-columns: 1fr 2fr; gap: 72px; align-items: center;
}
.trainer-photo {
  aspect-ratio: 3/4; background: rgba(255,255,255,0.06);
  border: 1px solid rgba(184,151,58,0.3);
  display: flex; align-items: center; justify-content: center;
  color: rgba(255,255,255,0.2); font-size: 0.8rem; letter-spacing: 0.15em;
  flex-direction: column; gap: 8px;
}
.trainer-photo-placeholder { font-size: 2rem; opacity: 0.2; }
.trainer-body {}
.trainer-label {
  font-family: var(--roman);
  font-size: 0.72rem; letter-spacing: 0.35em; text-transform: uppercase;
  color: var(--gold); margin-bottom: 16px;
  display: flex; align-items: center; gap: 12px;
}
.trainer-label::before { content: ''; width: 28px; height: 1px; background: var(--gold); }
.trainer-quote {
  font-size: clamp(1.3rem, 2.5vw, 1.9rem);
  font-weight: 600; color: #fff; line-height: 1.65; letter-spacing: 0.06em;
  margin-bottom: 28px;
}
.trainer-text { font-size: 0.9rem; line-height: 2.1; color: rgba(255,255,255,0.65); margin-bottom: 28px; }
.trainer-name { font-size: 0.88rem; color: var(--gold2); letter-spacing: 0.15em; }

/* ============ PHOTO BANNER ============ */
.photo-banner {
  background: var(--green); padding: 80px 48px; text-align: center;
  position: relative; overflow: hidden;
}
.photo-banner::before {
  content: '';
  position: absolute; inset: 0;
  background: repeating-linear-gradient(
    -45deg, transparent, transparent 20px,
    rgba(255,255,255,0.015) 20px, rgba(255,255,255,0.015) 21px
  );
}
.photo-banner-inner { position: relative; z-index: 1; }
.photo-banner-sub {
  font-family: var(--roman);
  font-size: 0.78rem; letter-spacing: 0.35em; text-transform: uppercase;
  color: var(--gold); margin-bottom: 20px;
}
.photo-banner h2 {
  font-size: clamp(1.6rem, 3.5vw, 2.8rem);
  font-weight: 700; color: #fff; letter-spacing: 0.1em; line-height: 1.55;
  margin-bottom: 14px;
}
.photo-banner p { font-size: 0.95rem; color: rgba(255,255,255,0.65); line-height: 2; margin-bottom: 36px; }
/* 内装写真グリッド（img差し替え用プレースホルダー） */
.photo-grid {
  display: grid; grid-template-columns: repeat(3,1fr); gap: 8px; margin-bottom: 40px;
  max-width: 900px; margin-left: auto; margin-right: auto;
}
.photo-cell {
  aspect-ratio: 4/3;
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(184,151,58,0.2);
  display: flex; align-items: center; justify-content: center;
  font-size: 0.75rem; color: rgba(255,255,255,0.25); letter-spacing: 0.1em;
}

/* ============ PRICE ============ */
.price { background: var(--base); }
.price-campaign {
  background: var(--green); border: 2px solid var(--gold);
  padding: 24px 36px; margin-bottom: 48px;
  display: flex; align-items: center; gap: 24px; flex-wrap: wrap;
}
.camp-icon { font-size: 1.5rem; }
.camp-info { flex: 1; }
.camp-title {
  font-size: 0.75rem; letter-spacing: 0.2em; color: var(--gold); margin-bottom: 6px;
}
.camp-items {
  display: flex; gap: 24px; flex-wrap: wrap;
}
.camp-item {
  font-size: 0.92rem; color: #fff; font-weight: 600; letter-spacing: 0.06em;
}
.camp-item strong { color: var(--gold2); }

.price-grid {
  display: grid; grid-template-columns: repeat(3,1fr); gap: 1px;
  background: var(--border); border: 1px solid var(--border); margin-top: 48px;
}
.price-card {
  background: var(--white); padding: 44px 32px; text-align: center;
  position: relative; overflow: hidden;
  opacity: 0; transform: translateY(16px);
  transition: opacity 0.6s ease, transform 0.6s ease;
}
.price-card:nth-child(2){transition-delay:.12s}
.price-card:nth-child(3){transition-delay:.24s}
.price-card.visible{opacity:1;transform:translateY(0)}
.price-card.featured {
  background: linear-gradient(160deg, #f7f8f4 0%, #fff 100%);
  border: 2px solid var(--gold);
}
.price-card.featured::before {
  content: '人気No.1'; position: absolute; top: 18px; right: -24px;
  background: var(--gold); color: var(--dark);
  font-size: 0.68rem; font-weight: 700; letter-spacing: 0.1em;
  padding: 4px 36px; transform: rotate(45deg);
}
.price-tag {
  font-family: var(--roman);
  font-size: 0.7rem; letter-spacing: 0.25em; text-transform: uppercase;
  color: var(--gold); margin-bottom: 16px;
}
.price-name { font-size: 0.95rem; font-weight: 700; margin-bottom: 8px; letter-spacing: 0.08em; }
.price-amount {
  font-family: var(--roman);
  font-size: 3rem; font-weight: 500; line-height: 1; color: var(--green);
  letter-spacing: 0.02em; margin-bottom: 4px;
}
.price-unit { font-size: 0.8rem; color: var(--gray); margin-bottom: 24px; }
.price-hr { border: none; border-top: 1px solid var(--border); margin: 0 0 24px; }
.price-list { list-style: none; text-align: left; margin-bottom: 32px; }
.price-list li {
  font-size: 0.85rem; padding: 7px 0;
  border-bottom: 1px solid #eee; color: var(--dark);
  display: flex; align-items: flex-start; gap: 8px; line-height: 1.6;
}
.price-list li::before { content: '—'; color: var(--gold); flex-shrink: 0; font-size: 0.8rem; margin-top: 2px; }
.btn-price-card {
  display: block; width: 100%;
  background: transparent; border: 1px solid var(--green);
  color: var(--green); font-family: var(--serif);
  font-size: 0.82rem; letter-spacing: 0.12em;
  padding: 13px; cursor: pointer; text-align: center;
  text-decoration: none; transition: background 0.2s, color 0.2s;
}
.btn-price-card:hover, .price-card.featured .btn-price-card {
  background: var(--green); color: #fff;
}
.price-note {
  font-size: 0.78rem; color: var(--gray); line-height: 1.8;
  margin-top: 24px; padding: 16px 20px;
  border-left: 2px solid var(--gold); background: #f7f8f4;
}

/* ============ VOICE ============ */
.voice { background: var(--white); }
.voice-grid {
  display: grid; grid-template-columns: repeat(3,1fr);
  gap: 20px; margin-top: 60px;
}
.voice-card {
  border: 1px solid var(--border); padding: 36px 32px;
  opacity: 0; transform: translateY(16px);
  transition: opacity 0.6s ease, transform 0.6s ease;
}
.voice-card:nth-child(2){transition-delay:.12s}
.voice-card:nth-child(3){transition-delay:.24s}
.voice-card.visible{opacity:1;transform:translateY(0)}
.voice-card:hover { border-color: var(--gold); }
.voice-mark {
  font-family: var(--roman);
  font-size: 3.5rem; font-weight: 300; color: var(--gold);
  opacity: 0.3; line-height: 1; margin-bottom: 10px;
}
.voice-result {
  display: inline-block;
  border: 1px solid var(--gold); color: var(--green);
  font-size: 0.75rem; letter-spacing: 0.1em; padding: 3px 14px;
  margin-bottom: 16px; background: var(--gold-lt);
}
.voice-text { font-size: 0.88rem; line-height: 2; color: var(--dark); margin-bottom: 20px; }
.voice-author { font-size: 0.78rem; color: var(--gray); letter-spacing: 0.1em; }

/* ============ FAQ ============ */
.faq { background: var(--base); }
.faq-list { margin-top: 60px; max-width: 780px; }
.faq-item {
  border-bottom: 1px solid var(--border);
  opacity: 0; transform: translateY(12px);
  transition: opacity 0.5s ease, transform 0.5s ease;
}
.faq-item.visible{opacity:1;transform:translateY(0)}
.faq-item:nth-child(2){transition-delay:.05s}
.faq-item:nth-child(3){transition-delay:.1s}
.faq-item:nth-child(4){transition-delay:.15s}
.faq-item:nth-child(5){transition-delay:.2s}
.faq-q {
  width: 100%; background: none; border: none; text-align: left;
  padding: 22px 0; display: flex; justify-content: space-between; align-items: center;
  gap: 20px; cursor: pointer; color: var(--dark);
  font-family: var(--serif); font-size: 0.95rem; letter-spacing: 0.04em;
}
.faq-icon {
  width: 28px; height: 28px; border: 1px solid var(--gold);
  display: flex; align-items: center; justify-content: center; flex-shrink: 0;
  font-size: 1.1rem; color: var(--gold);
  transition: transform 0.3s, background 0.2s, color 0.2s;
}
.faq-item.open .faq-icon { transform: rotate(45deg); background: var(--gold); color: var(--dark); }
.faq-a { max-height: 0; overflow: hidden; transition: max-height 0.4s ease, padding 0.3s; }
.faq-item.open .faq-a { max-height: 300px; padding-bottom: 20px; }
.faq-a p { font-size: 0.88rem; line-height: 2; color: var(--gray); padding-left: 2px; }

/* ============ BOOKING ============ */
.booking { background: var(--white); }
.booking-heading {
  text-align: center; margin-bottom: 48px;
}
.booking-methods {
  display: grid; grid-template-columns: repeat(3,1fr);
  gap: 1px; background: var(--border); border: 1px solid var(--border);
  margin-bottom: 60px;
}
.method-card {
  background: var(--white); padding: 40px 28px; text-align: center;
}
.method-icon { font-size: 1.8rem; margin-bottom: 16px; }
.method-title {
  font-size: 0.95rem; font-weight: 700; letter-spacing: 0.1em; margin-bottom: 10px;
  color: var(--green);
}
.method-desc { font-size: 0.82rem; color: var(--gray); line-height: 1.8; margin-bottom: 20px; }
.btn-method-line {
  display: inline-flex; align-items: center; justify-content: center; gap: 8px;
  background: var(--line); color: #fff; width: 100%;
  font-family: var(--serif); font-size: 0.82rem; letter-spacing: 0.1em;
  padding: 13px; text-decoration: none; transition: opacity 0.2s;
}
.btn-method-line:hover { opacity: 0.88; }
.btn-method-tel {
  display: block; width: 100%;
  background: var(--green); color: #fff;
  font-family: var(--roman); font-size: 1.2rem; font-weight: 500; letter-spacing: 0.08em;
  padding: 13px; text-decoration: none; transition: background 0.2s;
}
.btn-method-tel:hover { background: var(--green2); }
.method-sub { font-size: 0.75rem; color: var(--gray); margin-top: 8px; }

/* 予約フォーム本体 */
.booking-form-wrap { max-width: 840px; margin: 0 auto; }
.booking-notice {
  font-size: 0.78rem; color: var(--gray); line-height: 1.85;
  border-left: 2px solid var(--gold); padding: 12px 16px;
  background: #f7f8f4; margin-bottom: 36px;
}

/* ステップバー */
.rsv-steps { display: flex; align-items: center; margin-bottom: 32px; }
.rsv-step-item { display: flex; align-items: center; gap: 8px; flex: 1; }
.rsv-circle {
  width: 32px; height: 32px;
  display: flex; align-items: center; justify-content: center;
  font-size: 0.78rem; font-weight: 600; flex-shrink: 0;
  border: 1px solid var(--border);
  background: var(--white); color: var(--gray);
  transition: all 0.25s;
}
.rsv-circle.active { background: var(--green); border-color: var(--green); color: #fff; }
.rsv-circle.done { background: var(--gold-lt); border-color: var(--gold); color: var(--green); }
.rsv-slabel { font-size: 0.75rem; color: var(--gray); white-space: nowrap; }
.rsv-slabel.active { color: var(--green); font-weight: 600; }
.rsv-sline { flex: 1; height: 1px; background: var(--border); margin: 0 4px; }

/* カード */
.rsv-card {
  background: var(--base); border: 1px solid var(--border);
  padding: 36px 40px; display: none;
}
.rsv-card.active { display: block; }
.rsv-card-title { font-size: 0.95rem; font-weight: 700; letter-spacing: 0.06em; margin-bottom: 4px; }
.rsv-card-sub { font-size: 0.82rem; color: var(--gray); margin-bottom: 24px; line-height: 1.8; }

/* プログラム選択 */
.rsv-prog-item {
  border: 1px solid var(--border); padding: 20px 24px;
  background: var(--white); cursor: pointer;
  transition: border-color 0.2s;
  display: flex; justify-content: space-between; align-items: center;
}
.rsv-prog-item:hover { border-color: var(--green); }
.rsv-prog-item.chosen { border: 2px solid var(--green); background: #f7f8f4; }
.rsv-prog-name { font-size: 0.95rem; font-weight: 700; color: var(--dark); }
.rsv-prog-price { font-family: var(--roman); font-size: 1.1rem; color: var(--green); font-weight: 500; }
.rsv-prog-desc { font-size: 0.78rem; color: var(--gray); margin-top: 4px; }

/* カレンダー */
.rsv-cal-nav { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
.rsv-cal-month { font-size: 0.92rem; font-weight: 700; letter-spacing: 0.06em; }
.rsv-cal-btn {
  background: none; border: 1px solid var(--border); width: 30px; height: 30px;
  cursor: pointer; font-size: 1rem; color: var(--gray);
  display: flex; align-items: center; justify-content: center;
  transition: background 0.15s;
}
.rsv-cal-btn:hover { background: var(--white); }
.rsv-cal-grid { display: grid; grid-template-columns: repeat(7,1fr); gap: 3px; }
.rsv-dow { font-size: 0.7rem; color: var(--gray); text-align: center; padding: 4px 0; letter-spacing: 0.05em; }
.rsv-day {
  aspect-ratio: 1; display: flex; align-items: center; justify-content: center;
  font-size: 0.82rem; cursor: pointer; border: 1px solid transparent;
  transition: all 0.15s; position: relative;
}
.rsv-day.empty,.rsv-day.past { color: var(--border); cursor: not-allowed; }
.rsv-day.avail { background: var(--white); }
.rsv-day.avail:hover { border-color: var(--green); color: var(--green); }
.rsv-day.chosen-day { background: var(--green); color: #fff; border-color: var(--green); }
.rsv-day.full { color: var(--border); cursor: not-allowed; text-decoration: line-through; }
.avail-dot {
  position: absolute; bottom: 3px; left: 50%; transform: translateX(-50%);
  width: 4px; height: 4px; background: var(--gold); border-radius: 50%;
}
.rsv-day.chosen-day .avail-dot { background: rgba(255,255,255,0.6); }
.rsv-legend { display: flex; gap: 16px; margin-top: 10px; flex-wrap: wrap; }
.rsv-legend-item { display: flex; align-items: center; gap: 6px; font-size: 0.72rem; color: var(--gray); }
.rsv-legend-dot { width: 8px; height: 8px; border-radius: 50%; }
.rsv-time-title { font-size: 0.85rem; font-weight: 600; margin: 20px 0 10px; letter-spacing: 0.06em; }
.rsv-time-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(76px,1fr)); gap: 7px; }
.rsv-time-slot {
  border: 1px solid var(--border); background: var(--white);
  padding: 8px 4px; text-align: center; font-size: 0.82rem; cursor: pointer;
  transition: all 0.15s; font-family: var(--roman);
}
.rsv-time-slot:hover { border-color: var(--green); color: var(--green); }
.rsv-time-slot.chosen { background: var(--green); color: #fff; border-color: var(--green); }
.rsv-time-slot.full { color: var(--border); text-decoration: line-through; cursor: not-allowed; }
.rsv-sel-info { font-size: 0.8rem; color: var(--gray); margin-top: 10px; }
.rsv-sel-info strong { color: var(--green); }

/* フォーム */
.rsv-form-row { margin-bottom: 16px; }
.rsv-label { font-size: 0.82rem; font-weight: 600; letter-spacing: 0.08em; margin-bottom: 6px; display: block; }
.rsv-label .req { color: var(--gold); margin-left: 3px; }
.rsv-form-note { font-size: 0.72rem; color: var(--gray); margin-top: 4px; }
.rsv-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
.rsv-card input, .rsv-card select, .rsv-card textarea {
  width: 100%; padding: 10px 14px; font-size: 0.88rem;
  font-family: var(--serif); border: 1px solid var(--border);
  background: var(--white); color: var(--dark); outline: none;
  transition: border-color 0.2s;
}
.rsv-card input:focus, .rsv-card select:focus, .rsv-card textarea:focus { border-color: var(--green); }
.rsv-card textarea { height: 80px; resize: vertical; }

/* 確認 */
.rsv-confirm-box { background: var(--white); border: 1px solid var(--border); padding: 20px 24px; margin-bottom: 20px; }
.rsv-confirm-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee; font-size: 0.85rem; }
.rsv-confirm-row:last-child { border-bottom: none; }
.rsv-confirm-key { color: var(--gray); }
.rsv-confirm-val { font-weight: 600; text-align: right; }

/* ナビ */
.rsv-nav { display: flex; gap: 10px; margin-top: 28px; }
.rsv-btn-back {
  background: none; border: 1px solid var(--border);
  padding: 11px 22px; font-size: 0.82rem; cursor: pointer;
  color: var(--gray); font-family: var(--serif); letter-spacing: 0.08em;
  transition: background 0.15s;
}
.rsv-btn-back:hover { background: var(--white); }
.rsv-btn-next {
  background: var(--green); color: #fff; border: none;
  padding: 12px 32px; font-size: 0.85rem; cursor: pointer;
  font-family: var(--serif); letter-spacing: 0.1em; font-weight: 600;
  transition: background 0.2s, opacity 0.2s;
}
.rsv-btn-next:hover { background: var(--green2); }
.rsv-btn-next:disabled { opacity: 0.35; cursor: not-allowed; }
.rsv-btn-submit {
  display: block; width: 100%; background: var(--green); color: #fff; border: none;
  padding: 17px; font-size: 0.95rem; font-family: var(--serif);
  letter-spacing: 0.15em; font-weight: 600; cursor: pointer;
  transition: background 0.2s;
}
.rsv-btn-submit:hover { background: var(--green2); }
.rsv-or {
  display: flex; align-items: center; gap: 12px; margin: 16px 0;
  font-size: 0.75rem; color: var(--gray);
}
.rsv-or::before, .rsv-or::after { content: ''; flex: 1; height: 1px; background: var(--border); }
.rsv-btn-line-lg {
  display: flex; align-items: center; justify-content: center; gap: 12px;
  width: 100%; background: var(--line); color: #fff; border: none;
  padding: 15px; font-size: 0.9rem; font-family: var(--serif);
  letter-spacing: 0.1em; font-weight: 600; cursor: pointer; text-decoration: none;
  transition: opacity 0.2s;
}
.rsv-btn-line-lg:hover { opacity: 0.88; }
.rsv-thanks { text-align: center; padding: 60px 20px; display: none; }
.rsv-thanks.active { display: block; }
.rsv-thanks-icon {
  width: 64px; height: 64px; background: rgba(0,88,45,0.1);
  margin: 0 auto 20px; display: flex; align-items: center; justify-content: center;
  font-size: 1.8rem; color: var(--green);
}
.rsv-thanks h3 { font-size: 1.3rem; font-weight: 700; margin-bottom: 12px; letter-spacing: 0.06em; }
.rsv-thanks p { font-size: 0.88rem; color: var(--gray); line-height: 2; }

/* ============ ACCESS ============ */
.access { background: var(--base); }
.access-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; margin-top: 60px; }
.access-info dt {
  font-family: var(--roman);
  font-size: 0.7rem; letter-spacing: 0.25em; text-transform: uppercase;
  color: var(--gold); margin-bottom: 4px; margin-top: 24px;
}
.access-info dt:first-child { margin-top: 0; }
.access-info dd { font-size: 0.92rem; line-height: 1.85; color: var(--dark); }
.access-map {
  aspect-ratio: 4/3; background: var(--white); border: 1px solid var(--border);
  display: flex; flex-direction: column; align-items: center; justify-content: center;
  gap: 8px; color: var(--gray); font-size: 0.82rem;
}
/* Googleマップ埋め込み用 */
.access-map iframe { width: 100%; height: 100%; border: none; }

/* ============ FOOTER ============ */
footer {
  background: var(--dark);
  border-top: 2px solid var(--gold);
  padding: 48px; text-align: center;
}
.foot-logo {
  font-family: var(--roman);
  font-size: 1.8rem; font-weight: 600; letter-spacing: 0.1em;
  color: #fff; margin-bottom: 20px;
}
.foot-logo span { color: var(--gold); }
.foot-links {
  display: flex; justify-content: center; gap: 28px; margin-bottom: 24px; flex-wrap: wrap;
}
.foot-links a {
  font-size: 0.72rem; letter-spacing: 0.15em; color: rgba(255,255,255,0.35);
  text-decoration: none; transition: color 0.2s;
}
.foot-links a:hover { color: var(--gold); }
.foot-copy { font-size: 0.72rem; color: rgba(255,255,255,0.2); letter-spacing: 0.1em; }

/* ============ FLOATING LINE ============ */
.float-line {
  position: fixed; bottom: 28px; right: 28px; z-index: 200;
  background: var(--line); color: #fff;
  font-family: var(--serif); font-size: 0.82rem; letter-spacing: 0.08em;
  padding: 13px 22px 13px 16px; text-decoration: none;
  display: flex; align-items: center; gap: 10px;
  box-shadow: 0 4px 20px rgba(6,199,85,0.4);
  transition: transform 0.2s, box-shadow 0.2s;
  animation: floatIn 0.5s ease 1.5s both;
}
.float-line:hover { transform: translateY(-3px); box-shadow: 0 8px 30px rgba(6,199,85,0.5); }
@keyframes floatIn { from{opacity:0;transform:translateY(14px)} to{opacity:1;transform:translateY(0)} }

/* ============ SCROLL REVEAL ============ */
.fade-in { opacity: 0; transform: translateY(20px); transition: opacity 0.7s ease, transform 0.7s ease; }
.fade-in.visible { opacity: 1; transform: translateY(0); }

/* ============ RESPONSIVE ============ */
@media (max-width: 1024px) {
  .hero-inner { grid-template-columns: 1fr; }
  .hero-right { display: none; }
  .trainer-inner { grid-template-columns: 1fr; }
  .trainer-photo { display: none; }
}
@media (max-width: 900px) {
  .site-header { padding: 0 24px; }
  .hdr-nav { display: none; }
  .hamburger { display: flex; }
  .camp-banner { padding: 8px 16px; gap: 10px; }
  .camp-text { font-size: 0.72rem; }
  .site-header { top: 48px; }
  .hero { padding-top: 116px; }
  .hero-inner { padding: 48px 24px; }
  .sec-inner { padding: 72px 24px; }
  .trainer-inner { padding: 72px 24px; }
  .photo-banner { padding: 60px 24px; }
  .feat-grid, .voice-grid, .price-grid, .booking-methods { grid-template-columns: 1fr; }
  .access-grid { grid-template-columns: 1fr; }
  .photo-grid { grid-template-columns: 1fr 1fr; }
  .rsv-card { padding: 24px 20px; }
  .rsv-form-grid { grid-template-columns: 1fr; }
}
@media (max-width: 600px) {
  .hero h1 em { font-size: 2.4rem; }
  .hero-btns { flex-direction: column; }
  .btn-main, .btn-gold { text-align: center; justify-content: center; }
  .camp-items { flex-direction: column; gap: 6px; }
  .rsv-slabel { display: none; }
}
</style>
</head>
<body <?php body_class('gym76-lp'); ?>>
<?php wp_body_open(); ?>

<!-- ===== キャンペーンバナー（常時固定） ===== -->
<div class="camp-banner" id="campBanner">
  <div class="camp-text">
    ＼ キャンペーン実施中 ／　
    <strong>当日入会で3,000円キャッシュバック</strong>　&amp;　
    <strong>入会金20,000円 → 無料！</strong>
  </div>
  <a href="#booking" class="camp-btn">空き状況をチェック →</a>
</div>

<!-- ===== HEADER ===== -->
<header class="site-header" id="siteHeader">
  <a href="#" class="hdr-logo">GYM<span>76</span></a>
  <nav class="hdr-nav" id="mainNav">
    <a href="#features">選ばれる理由</a>
    <a href="#price">料金</a>
    <a href="#voice">お客様の声</a>
    <a href="#faq">FAQ</a>
    <a href="#access">アクセス</a>
    <a href="#booking" class="hdr-cta">無料体験を予約</a>
  </nav>
  <div class="hamburger" onclick="toggleMenu()" aria-label="メニュー">
    <span></span><span></span><span></span>
  </div>
</header>

<!-- ===== HERO（FV） ===== -->
<section class="hero" id="top">
  <div class="hero-inner">
    <div class="hero-left">
      <div class="hero-eyebrow">Personal Training Gym — Nagoya</div>
      <h1>
        <em>TOTAL BALANCE<br>OF THE BODY</em>
        最高の環境で<br>最高の自分を手に入れる
      </h1>
      <p class="hero-lead">
        「続かない人ほど、結果が出る。」<br>
        運動が苦手、過去に挫折した——<br>
        そんな方のためのパーソナルジムです。
      </p>
      <div class="hero-btns">
        <a href="#booking" class="btn-main">無料体験を予約する</a>
        <a href="#features" class="btn-gold">GYM76を知る</a>
      </div>
      <div class="hero-stats">
        <div class="hero-stat">
          <div><span class="stat-num">9</span><span class="stat-unit">割</span></div>
          <div class="stat-lbl">が運動初心者</div>
        </div>
        <div class="stat-sep"></div>
        <div class="hero-stat">
          <div><span class="stat-num">90</span><span class="stat-unit">分</span></div>
          <div class="stat-lbl">体験トレーニング</div>
        </div>
        <div class="stat-sep"></div>
        <div class="hero-stat">
          <div><span class="stat-num">¥3,000</span></div>
          <div class="stat-lbl">初回体験料金</div>
        </div>
      </div>
    </div>
    <div class="hero-right">
      <!--
        動画素材を使う場合はコメントアウトを外す:
        <video class="hero-video" autoplay muted loop playsinline>
          <source src="<?php echo get_template_directory_uri(); ?>/gym76-lp/video/IMG_5229.mov" type="video/mp4">
        </video>
      -->
      <div class="hero-img-placeholder"></div>
      <div class="hero-right-content">
        <div class="hero-tag">手ぶらOK ／ 無料駐車場完備</div>
        <div class="hero-tag">名古屋・高岳エリア</div>
        <div class="hero-tag">10:00 〜 22:00 営業</div>
      </div>
    </div>
  </div>
</section>

<!-- ===== RIBBON ===== -->
<div class="ribbon">
  <div class="ribbon-track">
    <span>Total Balance of the Body</span><span class="sep">◆</span>
    <span>手ぶらOK</span><span class="sep">◆</span>
    <span>無料駐車場完備</span><span class="sep">◆</span>
    <span>名古屋エリアトップの環境</span><span class="sep">◆</span>
    <span>9割が運動初心者</span><span class="sep">◆</span>
    <span>食事管理サポート</span><span class="sep">◆</span>
    <span>有酸素マシン完備</span><span class="sep">◆</span>
    <span>Total Balance of the Body</span><span class="sep">◆</span>
    <span>手ぶらOK</span><span class="sep">◆</span>
    <span>無料駐車場完備</span><span class="sep">◆</span>
    <span>名古屋エリアトップの環境</span><span class="sep">◆</span>
    <span>9割が運動初心者</span><span class="sep">◆</span>
    <span>食事管理サポート</span><span class="sep">◆</span>
    <span>有酸素マシン完備</span><span class="sep">◆</span>
  </div>
</div>

<!-- ===== GYM76の特徴 ===== -->
<section class="features sec" id="features">
  <div class="sec-inner">
    <div class="sec-label">Features</div>
    <h2 class="sec-title">GYM76が選ばれる理由</h2>
    <div class="sec-divider"></div>
    <p class="sec-desc">充実した環境と設備で、圧倒的な継続率。環境が変われば思考が変わる。</p>

    <div class="feat-grid">
      <div class="feat-card fade-in">
        <div class="feat-top-line"></div>
        <div class="feat-num">01</div>
        <h3>続かない人ほど、結果が出る</h3>
        <p>GYM76では9割の方がトレーニング初心者。「運動が苦手」「過去に挫折した」そんな方のために、充実した環境と設備で圧倒的な継続率を実現しています。</p>
      </div>
      <div class="feat-card fade-in">
        <div class="feat-top-line"></div>
        <div class="feat-num">02</div>
        <h3>トレーニングを充実した環境で</h3>
        <p>ウェアも、シューズも、ドリンクも全て提供。トレーニングに集中できる環境を整えています。手ぶらでお越しいただけます。</p>
      </div>
      <div class="feat-card fade-in">
        <div class="feat-top-line"></div>
        <div class="feat-num">03</div>
        <h3>高岳エリア唯一の無料駐車場完備</h3>
        <p>周辺コインパーキングを探す必要なし。車で来て、すぐトレーニング。忙しい方ほど、違いを実感できます。</p>
      </div>
      <div class="feat-card fade-in">
        <div class="feat-top-line"></div>
        <div class="feat-num">04</div>
        <h3>ストレスフリーなダイエット指導</h3>
        <p>ストレスはダイエットにおいて天敵です。GYM76ではお客様のライフスタイルに合わせた食事管理サポートを行っております。日々の食事を見直して内側から身体を変えましょう。</p>
      </div>
      <div class="feat-card fade-in">
        <div class="feat-top-line"></div>
        <div class="feat-num">05</div>
        <h3>有酸素マシン2台完備</h3>
        <p>トレーニング後に1時間有酸素マシンを無料で使うことができます。リフレッシュやダイエットにぜひ活用ください。</p>
      </div>
      <div class="feat-card fade-in">
        <div class="feat-top-line"></div>
        <div class="feat-num">06</div>
        <h3>名古屋エリアトップの環境</h3>
        <p>InBodyでの測定、姿勢評価などを行い、お客様に合わせたトレーニングを体験していただきます。女性も男性も幅広い年代の方が通っていただいております。</p>
      </div>
    </div>
    <div style="text-align:center;margin-top:48px">
      <a href="#booking" class="btn-main">無料体験を予約する</a>
    </div>
  </div>
</section>

<!-- ===== TRAINER MESSAGE ===== -->
<section class="trainer-msg sec">
  <div class="trainer-inner">
    <div class="trainer-photo">
      <div class="trainer-photo-placeholder">👤</div>
      <div style="font-size:0.72rem;color:rgba(255,255,255,0.2);letter-spacing:0.1em">トレーナー写真</div>
    </div>
    <div class="trainer-body">
      <div class="trainer-label">Trainer's Message</div>
      <div class="trainer-quote">
        お客様の『変わりたい』という想いに<br>全力で応えることが、<br>私のトレーナーとしての使命です。
      </div>
      <p class="trainer-text">
        身体が変わることで、人生が変わる瞬間を何度も見てきました。その感動を、これからも一人でも多くの方と共有していきます。<br>
        環境が変われば思考が変わる。自然と自分と向き合うことができ、理想の身体を手に入れることができます。
      </p>
      <div class="trainer-name">GYM76 代表トレーナー　—　お名前・実績をご記入ください</div>
    </div>
  </div>
</section>

<!-- ===== 内装フォトバナー ===== -->
<section class="photo-banner sec">
  <div class="photo-banner-inner fade-in">
    <div class="photo-banner-sub">Premium Environment</div>
    <h2>TOTAL BALANCE OF THE BODY<br>最高の環境で 最高の自分を手に入れる</h2>
    <p>名古屋・高岳エリアトップの設備とトレーニング環境をご用意しています。</p>
    <div class="photo-grid">
      <div class="photo-cell">内装写真①</div>
      <div class="photo-cell">内装写真②</div>
      <div class="photo-cell">内装写真③</div>
    </div>
    <a href="#booking" class="btn-main" style="display:inline-flex">無料体験を予約する</a>
  </div>
</section>

<!-- ===== PRICE ===== -->
<section class="price sec" id="price">
  <div class="sec-inner">
    <div class="sec-label">Pricing</div>
    <h2 class="sec-title">料金プラン</h2>
    <div class="sec-divider"></div>

    <!-- キャンペーンボックス -->
    <div class="price-campaign fade-in">
      <div class="camp-icon">🎁</div>
      <div class="camp-info">
        <div class="camp-title">＼ キャンペーン実施中 ／</div>
        <div class="camp-items">
          <div class="camp-item">当日入会で <strong>3,000円キャッシュバック</strong></div>
          <div class="camp-item">当日入会で入会金 <strong>20,000円 → 無料！</strong></div>
        </div>
      </div>
    </div>

    <div class="price-grid">
      <!-- 回数券プラン -->
      <div class="price-card fade-in">
        <div class="price-tag">Ticket Plan</div>
        <div class="price-name">回数券プラン</div>
        <hr class="price-hr">
        <ul class="price-list">
          <li>詳細はHP（gym76.com/plan-3）をご確認ください</li>
          <li>入会金：20,000円（税込）</li>
          <li>当日入会で入会金無料</li>
          <li>現金・クレジット・QRコード・電子マネー対応</li>
        </ul>
        <a href="https://gym76.com/plan-3" class="btn-price-card" target="_blank" rel="noopener">料金詳細を見る</a>
      </div>
      <!-- 法人回数券 -->
      <div class="price-card featured fade-in">
        <div class="price-tag">Corporate Plan</div>
        <div class="price-name">法人回数券プラン</div>
        <hr class="price-hr">
        <ul class="price-list">
          <li>法人・チーム向け特別プラン</li>
          <li>複数名での利用に対応</li>
          <li>会員様ご紹介での入会は入会金無料</li>
          <li>詳細はお問い合わせください</li>
        </ul>
        <a href="#booking" class="btn-price-card">お問い合わせ・予約</a>
      </div>
      <!-- ライフサポートプラン -->
      <div class="price-card fade-in">
        <div class="price-tag">Life Support Plan</div>
        <div class="price-name">ライフサポートプラン</div>
        <hr class="price-hr">
        <ul class="price-list">
          <li>継続的なトレーニングサポート</li>
          <li>食事管理サポート込み</li>
          <li>有酸素マシン1時間無料利用</li>
          <li>詳細はHP（gym76.com/plan-3）参照</li>
        </ul>
        <a href="https://gym76.com/plan-3" class="btn-price-card" target="_blank" rel="noopener">料金詳細を見る</a>
      </div>
    </div>

    <div class="price-note fade-in">
      ※ 体験トレーニング料金：3,000円（税込）／ 所要時間：約90分（カウンセリング30分＋トレーニング55分）<br>
      ※ 会員様からのご紹介で入会の場合、入会金が無料となります。<br>
      ※ 料金の支払い方法：現金・クレジットカード・QRコード決済・電子マネーなど各種対応
    </div>

    <div style="text-align:center;margin-top:40px">
      <a href="#booking" class="btn-main">無料体験を予約する</a>
    </div>
  </div>
</section>

<!-- ===== VOICE（お客様の声） ===== -->
<section class="voice sec" id="voice">
  <div class="sec-inner">
    <div class="sec-label">Member Voice</div>
    <h2 class="sec-title">お客様の声</h2>
    <div class="sec-divider"></div>

    <div class="voice-grid">
      <div class="voice-card fade-in">
        <div class="voice-mark">"</div>
        <div class="voice-result">-20kg ダイエット成功</div>
        <p class="voice-text">
          -20kgのダイエットに成功しました。今でもトレーニングを継続しており、楽しくトレーニングができております。
        </p>
        <div class="voice-author">40代 / 女性 / K様</div>
      </div>
      <div class="voice-card fade-in">
        <div class="voice-mark">"</div>
        <div class="voice-result">見た目が大きく変わった</div>
        <p class="voice-text">
          トレーニングを始めて見た目が大きく変わりました。特にヒップの位置は上がってとても満足しています。
        </p>
        <div class="voice-author">30代 / 女性 / S様</div>
      </div>
      <div class="voice-card fade-in">
        <div class="voice-mark">"</div>
        <div class="voice-result">トレーニングが習慣に</div>
        <p class="voice-text">
          今まで運動をしてこなかった私がトレーニングを始めて、ダイエットに成功し、今でもトレーニングが習慣になっています。
        </p>
        <div class="voice-author">40代 / 男性 / H様</div>
      </div>
    </div>
  </div>
</section>

<!-- ===== FAQ ===== -->
<section class="faq sec" id="faq">
  <div class="sec-inner">
    <div class="sec-label">FAQ</div>
    <h2 class="sec-title">よくあるご質問</h2>
    <div class="sec-divider"></div>
    <div class="faq-list">
      <div class="faq-item fade-in">
        <button class="faq-q" onclick="toggleFaq(this)">
          体験トレーニングでは何を行いますか？
          <span class="faq-icon">+</span>
        </button>
        <div class="faq-a"><p>30分のカウンセリング、55分のトレーニング、計約90分のお時間をいただいております。InBodyでの測定、姿勢評価などを行い、お客様に合わせたトレーニングを体験していただきます。</p></div>
      </div>
      <div class="faq-item fade-in">
        <button class="faq-q" onclick="toggleFaq(this)">
          体験トレーニング当日は、何を持って行けば良いですか？
          <span class="faq-icon">+</span>
        </button>
        <div class="faq-a"><p>GYM76ではトレーニングウェアやシューズ、タオル、プロテイン、ドリンクなどを全てご提供させていただきますので、手ぶらでお越しいただくことができます。</p></div>
      </div>
      <div class="faq-item fade-in">
        <button class="faq-q" onclick="toggleFaq(this)">
          体験トレーニングの料金はいくらですか？
          <span class="faq-icon">+</span>
        </button>
        <div class="faq-a"><p>体験トレーニングの料金は、3,000円（税込）です。当日入会で3,000円キャッシュバックいたします。</p></div>
      </div>
      <div class="faq-item fade-in">
        <button class="faq-q" onclick="toggleFaq(this)">
          入会金はいくらですか？
          <span class="faq-icon">+</span>
        </button>
        <div class="faq-a"><p>入会金は20,000円（税込）になります。当日入会で入会金が無料となるキャンペーンを実施中です。また、会員様からのご紹介で入会いただく場合も入会金が無料となります。</p></div>
      </div>
      <div class="faq-item fade-in">
        <button class="faq-q" onclick="toggleFaq(this)">
          料金の支払い方法にはどのような種類がありますか？
          <span class="faq-icon">+</span>
        </button>
        <div class="faq-a"><p>料金は、現金もしくはクレジットカード・QRコード決済・電子マネーなど様々なお支払い方法で対応しております。</p></div>
      </div>
    </div>
  </div>
</section>

<!-- ===== BOOKING（予約） ===== -->
<section class="booking sec" id="booking">
  <div class="sec-inner">
    <div class="sec-label">Reservation</div>
    <h2 class="sec-title" style="text-align:center">無料体験予約</h2>
    <div class="sec-divider" style="margin:16px auto 24px"></div>
    <p style="text-align:center;font-size:0.88rem;color:var(--gray);margin-bottom:48px;line-height:2">
      無料体験のご予約方法は、下記の3つからお選びいただけます。<br>
      お好きな方法にてご予約ください。
    </p>

    <!-- 予約方法3つ -->
    <div class="booking-methods">
      <div class="method-card">
        <div class="method-icon">💬</div>
        <div class="method-title">LINE で予約</div>
        <div class="method-desc">24時間いつでも受付。<br>お気軽にメッセージください。</div>
        <a href="https://page.line.me/786bvuxw?oat_content=url&openQrModal=true" class="btn-method-line" target="_blank" rel="noopener">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="#fff"><path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.627-.63h2.386c.349 0 .63.285.63.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.09-.51-.25l-2.443-3.317v2.94c0 .344-.279.629-.631.629-.346 0-.626-.285-.626-.629V8.108c0-.27.173-.51.43-.595.06-.023.136-.033.194-.033.195 0 .375.104.495.254l2.462 3.33V8.108c0-.345.282-.63.63-.63.345 0 .63.285.63.63v4.771zm-5.741 0c0 .344-.282.629-.631.629-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.627-.63.349 0 .631.285.631.63v4.771zm-2.466.629H4.917c-.345 0-.63-.285-.63-.629V8.108c0-.345.285-.63.63-.63.348 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.281.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.038 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314"/></svg>
          公式LINEで予約する
        </a>
      </div>
      <div class="method-card">
        <div class="method-icon">📞</div>
        <div class="method-title">電話 で予約</div>
        <div class="method-desc">営業時間内にお気軽にどうぞ。<br>10:00 〜 22:00</div>
        <a href="tel:0529827676" class="btn-method-tel">052-982-7676</a>
        <div class="method-sub">営業時間 10:00〜22:00</div>
      </div>
      <div class="method-card">
        <div class="method-icon">📋</div>
        <div class="method-title">フォーム で予約</div>
        <div class="method-desc">日時を選んでそのまま予約。<br>24時間受付。</div>
        <p style="font-size:0.78rem;color:var(--gray);margin-top:4px">↓ 下記フォームよりお申込みください</p>
      </div>
    </div>

    <!-- 予約フォーム -->
    <div class="booking-form-wrap">
      <div class="booking-notice">
        ※ 本体験はご入会をご検討中のお客様を対象としております。同業の方による視察目的などの体験はご遠慮ください。万が一そのような利用が確認された場合には、然るべき対応を取らせていただく場合がございます。
      </div>

      <!-- ステップバー -->
      <div class="rsv-steps">
        <div class="rsv-step-item">
          <div class="rsv-circle active" id="rsc1">1</div>
          <span class="rsv-slabel active" id="rsl1">プログラム</span>
        </div>
        <div class="rsv-sline"></div>
        <div class="rsv-step-item">
          <div class="rsv-circle" id="rsc2">2</div>
          <span class="rsv-slabel" id="rsl2">日時選択</span>
        </div>
        <div class="rsv-sline"></div>
        <div class="rsv-step-item">
          <div class="rsv-circle" id="rsc3">3</div>
          <span class="rsv-slabel" id="rsl3">お客様情報</span>
        </div>
        <div class="rsv-sline"></div>
        <div class="rsv-step-item">
          <div class="rsv-circle" id="rsc4">4</div>
          <span class="rsv-slabel" id="rsl4">確認・送信</span>
        </div>
      </div>

      <!-- STEP1 -->
      <div class="rsv-card active" id="rstep1">
        <div class="rsv-card-title">体験プログラムを選択してください</div>
        <div class="rsv-card-sub">初回体験プログラムのみご用意しております。</div>
        <div class="rsv-prog-item chosen" id="progItem" onclick="rSelectProg()">
          <div>
            <div class="rsv-prog-name">初回体験プログラム（90分）</div>
            <div class="rsv-prog-desc">カウンセリング30分 ＋ トレーニング55分 ／ InBody測定・姿勢評価含む</div>
          </div>
          <div class="rsv-prog-price">¥3,000</div>
        </div>
        <div class="rsv-nav">
          <button class="rsv-btn-next" id="rnext1" onclick="rGoStep(2)">次へ：日時を選ぶ →</button>
        </div>
      </div>

      <!-- STEP2 -->
      <div class="rsv-card" id="rstep2">
        <div class="rsv-card-title">ご希望の日時を選択してください</div>
        <div class="rsv-card-sub">◯の日付を選択後、ご希望の時間帯をお選びください。</div>
        <div class="rsv-cal-nav">
          <button class="rsv-cal-btn" onclick="rPrevMonth()">‹</button>
          <div class="rsv-cal-month" id="rCalLabel"></div>
          <button class="rsv-cal-btn" onclick="rNextMonth()">›</button>
        </div>
        <div class="rsv-cal-grid" id="rCalGrid"></div>
        <div class="rsv-legend">
          <div class="rsv-legend-item"><div class="rsv-legend-dot" style="background:var(--gold)"></div>空きあり</div>
          <div class="rsv-legend-item"><div class="rsv-legend-dot" style="background:var(--border)"></div>満員</div>
        </div>
        <div id="rTimeSection" style="display:none">
          <div class="rsv-time-title" id="rTimeTitle"></div>
          <div class="rsv-time-grid" id="rTimeGrid"></div>
        </div>
        <div class="rsv-sel-info" id="rDateInfo"></div>
        <div class="rsv-nav">
          <button class="rsv-btn-back" onclick="rGoStep(1)">← 戻る</button>
          <button class="rsv-btn-next" id="rnext2" onclick="rGoStep(3)" disabled>次へ：お客様情報 →</button>
        </div>
      </div>

      <!-- STEP3 -->
      <div class="rsv-card" id="rstep3">
        <div class="rsv-card-title">お客様情報を入力してください</div>
        <div class="rsv-card-sub">すべて必須項目です。</div>
        <div class="rsv-form-grid">
          <div class="rsv-form-row">
            <label class="rsv-label">お名前<span class="req">*</span></label>
            <input type="text" id="rf_name" placeholder="山田 太郎" oninput="rCheckForm()">
          </div>
          <div class="rsv-form-row">
            <label class="rsv-label">フリガナ<span class="req">*</span></label>
            <input type="text" id="rf_kana" placeholder="ヤマダ タロウ" oninput="rCheckForm()">
          </div>
        </div>
        <div class="rsv-form-row">
          <label class="rsv-label">メールアドレス<span class="req">*</span></label>
          <input type="email" id="rf_email" placeholder="example@email.com" oninput="rCheckForm()">
        </div>
        <div class="rsv-form-row">
          <label class="rsv-label">電話番号<span class="req">*</span></label>
          <input type="tel" id="rf_tel" placeholder="090-0000-0000" oninput="rCheckForm()">
          <div class="rsv-form-note">当日ご連絡が取れる番号をご入力ください。</div>
        </div>
        <div class="rsv-form-row">
          <label class="rsv-label">ご要望・気になること（任意）</label>
          <textarea id="rf_memo" placeholder="特に気になる部位、現在のお悩みなどをお気軽にご記入ください。"></textarea>
        </div>
        <div class="rsv-nav">
          <button class="rsv-btn-back" onclick="rGoStep(2)">← 戻る</button>
          <button class="rsv-btn-next" id="rnext3" onclick="rGoStep(4)" disabled>次へ：確認する →</button>
        </div>
      </div>

      <!-- STEP4 -->
      <div class="rsv-card" id="rstep4">
        <div class="rsv-card-title">予約内容をご確認ください</div>
        <div class="rsv-card-sub">内容に問題がなければ送信してください。</div>
        <div class="rsv-confirm-box">
          <div class="rsv-confirm-row"><span class="rsv-confirm-key">プログラム</span><span class="rsv-confirm-val" id="rc_prog">初回体験プログラム（90分）¥3,000</span></div>
          <div class="rsv-confirm-row"><span class="rsv-confirm-key">ご希望日時</span><span class="rsv-confirm-val" id="rc_dt">-</span></div>
          <div class="rsv-confirm-row"><span class="rsv-confirm-key">お名前</span><span class="rsv-confirm-val" id="rc_name">-</span></div>
          <div class="rsv-confirm-row"><span class="rsv-confirm-key">メールアドレス</span><span class="rsv-confirm-val" id="rc_email">-</span></div>
          <div class="rsv-confirm-row"><span class="rsv-confirm-key">電話番号</span><span class="rsv-confirm-val" id="rc_tel">-</span></div>
        </div>
        <p style="font-size:0.78rem;color:var(--gray);line-height:1.9;margin-bottom:20px">
          送信後、ご登録のメールアドレスに確認メールをお送りします。<br>
          ご希望日時に空きがない場合はスタッフよりご連絡いたします。
        </p>
        <button class="rsv-btn-submit" onclick="rSubmit()">この内容で予約を送信する</button>
        <div class="rsv-or">またはLINEで直接予約</div>
        <a href="https://page.line.me/786bvuxw?oat_content=url&openQrModal=true" class="rsv-btn-line-lg" target="_blank" rel="noopener">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="#fff"><path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.627-.63h2.386c.349 0 .63.285.63.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.09-.51-.25l-2.443-3.317v2.94c0 .344-.279.629-.631.629-.346 0-.626-.285-.626-.629V8.108c0-.27.173-.51.43-.595.06-.023.136-.033.194-.033.195 0 .375.104.495.254l2.462 3.33V8.108c0-.345.282-.63.63-.63.345 0 .63.285.63.63v4.771zm-5.741 0c0 .344-.282.629-.631.629-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.627-.63.349 0 .631.285.631.63v4.771zm-2.466.629H4.917c-.345 0-.63-.285-.63-.629V8.108c0-.345.285-.63.63-.63.348 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.281.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.038 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314"/></svg>
          公式LINEで予約する
        </a>
        <div style="margin-top:14px">
          <button class="rsv-btn-back" onclick="rGoStep(3)">← 戻って修正する</button>
        </div>
      </div>

      <!-- 完了 -->
      <div class="rsv-thanks" id="rThanks">
        <div class="rsv-thanks-icon">✓</div>
        <h3>予約を受け付けました</h3>
        <p>ご登録のメールアドレスに確認メールを送信しました。<br>24時間以内にスタッフよりご連絡いたします。<br><br>当日は手ぶらでお越しください。</p>
      </div>
    </div><!-- /.booking-form-wrap -->
  </div>
</section>

<!-- ===== ACCESS ===== -->
<section class="access sec" id="access">
  <div class="sec-inner">
    <div class="sec-label">Access</div>
    <h2 class="sec-title">アクセス</h2>
    <div class="sec-divider"></div>
    <div class="access-grid">
      <dl class="access-info">
        <dt>店舗名</dt><dd>GYM76（ジム76）</dd>
        <dt>住所</dt><dd>〒461-0004<br>愛知県名古屋市東区葵3丁目<br>※詳細住所はHPをご確認ください</dd>
        <dt>アクセス</dt><dd>地下鉄「高岳駅」徒歩圏内<br>無料駐車場完備</dd>
        <dt>営業時間</dt><dd>10:00 〜 22:00</dd>
        <dt>電話</dt><dd><a href="tel:0529827676" style="color:var(--green)">052-982-7676</a></dd>
        <dt>公式LINE</dt><dd><a href="https://page.line.me/786bvuxw" target="_blank" rel="noopener" style="color:var(--green)">公式LINEを開く</a></dd>
        <dt>公式HP</dt><dd><a href="https://gym76.com" target="_blank" rel="noopener" style="color:var(--green)">https://gym76.com</a></dd>
      </dl>
      <div class="access-map">
        <!-- Googleマップ埋め込み：住所確定後に差し替えてください -->
        <!-- <iframe src="https://www.google.com/maps/embed?..." allowfullscreen loading="lazy"></iframe> -->
        <span style="font-size:2rem">📍</span>
        <span style="font-size:0.82rem;color:var(--gray)">Googleマップを埋め込み</span>
        <span style="font-size:0.72rem;color:var(--border)">（住所確定後に設置）</span>
      </div>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer>
  <div class="foot-logo">GYM<span>76</span></div>
  <div class="foot-links">
    <a href="#features">選ばれる理由</a>
    <a href="#price">料金</a>
    <a href="#voice">お客様の声</a>
    <a href="#faq">FAQ</a>
    <a href="#booking">予約</a>
    <a href="#access">アクセス</a>
  </div>
  <p class="foot-copy">© <?php echo date('Y'); ?> GYM76 All Rights Reserved.</p>
</footer>

<!-- ===== FLOATING LINE ===== -->
<a href="https://page.line.me/786bvuxw?oat_content=url&openQrModal=true" class="float-line" target="_blank" rel="noopener noreferrer">
  <svg width="18" height="18" viewBox="0 0 24 24" fill="#fff"><path d="M19.365 9.863c.349 0 .63.285.63.631 0 .345-.281.63-.63.63H17.61v1.125h1.755c.349 0 .63.283.63.63 0 .344-.281.629-.63.629h-2.386c-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.627-.63h2.386c.349 0 .63.285.63.63 0 .349-.281.63-.63.63H17.61v1.125h1.755zm-3.855 3.016c0 .27-.174.51-.432.596-.064.021-.133.031-.199.031-.211 0-.391-.09-.51-.25l-2.443-3.317v2.94c0 .344-.279.629-.631.629-.346 0-.626-.285-.626-.629V8.108c0-.27.173-.51.43-.595.06-.023.136-.033.194-.033.195 0 .375.104.495.254l2.462 3.33V8.108c0-.345.282-.63.63-.63.345 0 .63.285.63.63v4.771zm-5.741 0c0 .344-.282.629-.631.629-.345 0-.627-.285-.627-.629V8.108c0-.345.282-.63.627-.63.349 0 .631.285.631.63v4.771zm-2.466.629H4.917c-.345 0-.63-.285-.63-.629V8.108c0-.345.285-.63.63-.63.348 0 .63.285.63.63v4.141h1.756c.348 0 .629.283.629.63 0 .344-.281.629-.629.629M24 10.314C24 4.943 18.615.572 12 .572S0 4.943 0 10.314c0 4.811 4.27 8.842 10.035 9.608.391.082.923.258 1.058.59.12.301.079.766.038 1.08l-.164 1.02c-.045.301-.24 1.186 1.049.645 1.291-.539 6.916-4.078 9.436-6.975C23.176 14.393 24 12.458 24 10.314"/></svg>
  LINEで無料相談
</a>

<script>
/* ============ Scroll Reveal ============ */
const observer = new IntersectionObserver(entries => {
  entries.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
}, { threshold: 0.1 });
document.querySelectorAll('.fade-in, .feat-card, .price-card, .voice-card, .faq-item').forEach(el => observer.observe(el));

/* ============ Header ============ */
const siteHeader = document.getElementById('siteHeader');
window.addEventListener('scroll', () => {
  siteHeader.classList.toggle('scrolled', window.scrollY > 40);
}, { passive: true });

/* ============ Mobile Menu ============ */
let menuOpen = false;
function toggleMenu() {
  menuOpen = !menuOpen;
  const nav = document.getElementById('mainNav');
  if (menuOpen) {
    Object.assign(nav.style, {
      display:'flex', flexDirection:'column', position:'fixed',
      top:'108px', left:'0', right:'0',
      background:'#fff', padding:'24px 48px',
      borderBottom:'1px solid #c8c9cb',
      gap:'20px', zIndex:'99',
      boxShadow:'0 8px 24px rgba(0,0,0,0.08)'
    });
  } else { nav.style.display = ''; }
}
document.querySelectorAll('#mainNav a').forEach(a => {
  a.addEventListener('click', () => {
    if (window.innerWidth <= 900) { document.getElementById('mainNav').style.display = ''; menuOpen = false; }
  });
});

/* ============ FAQ ============ */
function toggleFaq(btn) {
  const item = btn.closest('.faq-item');
  const open = item.classList.contains('open');
  document.querySelectorAll('.faq-item.open').forEach(i => i.classList.remove('open'));
  if (!open) item.classList.add('open');
}

/* ============ Smooth Scroll ============ */
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', function(e) {
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      e.preventDefault();
      const h = siteHeader.offsetHeight + 40; /* camp banner */
      window.scrollTo({ top: target.getBoundingClientRect().top + window.pageYOffset - h - 12, behavior: 'smooth' });
    }
  });
});

/* ============ 予約フォーム（4ステップ） ============ */
const rState = { date:'', time:'', year:0, month:0 };
const _now = new Date();
rState.year  = _now.getFullYear();
rState.month = _now.getMonth();

const R_FULL = [3,7,11,16,21,25];
const R_DOW  = ['日','月','火','水','木','金','土'];
const R_MON  = ['1月','2月','3月','4月','5月','6月','7月','8月','9月','10月','11月','12月'];
/* 営業時間 9:00〜22:00 1時間刻み */
const R_SLOTS = ['9:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00','19:00','20:00','21:00','22:00'];

function rSelectProg() { /* 固定プログラムなので何もしない */ }

function rRenderCal() {
  const y = rState.year, m = rState.month;
  document.getElementById('rCalLabel').textContent = `${y}年 ${R_MON[m]}`;
  const grid  = document.getElementById('rCalGrid');
  grid.innerHTML = R_DOW.map(d => `<div class="rsv-dow">${d}</div>`).join('');
  const first = new Date(y, m, 1).getDay();
  const days  = new Date(y, m + 1, 0).getDate();
  for (let i = 0; i < first; i++) grid.innerHTML += `<div class="rsv-day empty"></div>`;
  for (let d = 1; d <= days; d++) {
    const past = new Date(y,m,d) < new Date(_now.getFullYear(),_now.getMonth(),_now.getDate());
    const full = R_FULL.includes(d);
    const sel  = rState.date === `${y}-${m+1}-${d}`;
    const cls  = past ? 'past' : full ? 'full' : 'avail';
    const dot  = !past ? `<div class="avail-dot"></div>` : '';
    grid.innerHTML += `<div class="rsv-day ${cls}${sel?' chosen-day':''}" onclick="rPickDay(${d},${past||full})">${d}${dot}</div>`;
  }
}

function rPickDay(d, blocked) {
  if (blocked) return;
  rState.date = `${rState.year}-${rState.month+1}-${d}`;
  rState.time = '';
  document.getElementById('rnext2').disabled = true;
  rRenderCal();
  /* 時間スロット */
  const sec   = document.getElementById('rTimeSection');
  const grid  = document.getElementById('rTimeGrid');
  const title = document.getElementById('rTimeTitle');
  const dow   = R_DOW[new Date(rState.year, rState.month, d).getDay()];
  title.textContent = `${rState.year}年${rState.month+1}月${d}日（${dow}）のご希望時間`;
  const fullSlots = d%3===0 ? ['9:00','14:00','19:00'] : d%5===0 ? ['10:00','16:00','21:00'] : ['9:00'];
  grid.innerHTML = R_SLOTS.map(s => {
    const f   = fullSlots.includes(s);
    const sel = rState.time === s ? ' chosen' : '';
    return `<div class="rsv-time-slot${f?' full':''}${sel}" onclick="rPickTime('${s}',${f})">${s}</div>`;
  }).join('');
  sec.style.display = 'block';
}

function rPickTime(t, full) {
  if (full) return;
  rState.time = t;
  document.querySelectorAll('.rsv-time-slot').forEach(el => {
    if (!el.classList.contains('full')) el.classList.remove('chosen');
    if (el.textContent.trim() === t) el.classList.add('chosen');
  });
  const p = rState.date.split('-');
  document.getElementById('rDateInfo').innerHTML = `選択中: <strong>${p[0]}年${p[1]}月${p[2]}日 ${t}〜</strong>`;
  document.getElementById('rnext2').disabled = false;
}

function rPrevMonth() {
  rState.month--;
  if (rState.month < 0) { rState.month = 11; rState.year--; }
  rState.date=''; rState.time='';
  document.getElementById('rTimeSection').style.display='none';
  document.getElementById('rnext2').disabled=true;
  document.getElementById('rDateInfo').innerHTML='';
  rRenderCal();
}
function rNextMonth() {
  rState.month++;
  if (rState.month > 11) { rState.month=0; rState.year++; }
  rState.date=''; rState.time='';
  document.getElementById('rTimeSection').style.display='none';
  document.getElementById('rnext2').disabled=true;
  document.getElementById('rDateInfo').innerHTML='';
  rRenderCal();
}

function rCheckForm() {
  const ok = ['rf_name','rf_kana','rf_email','rf_tel'].every(id => document.getElementById(id).value.trim());
  document.getElementById('rnext3').disabled = !ok;
}

function rGoStep(n) {
  if (n === 4) {
    const p = rState.date.split('-');
    document.getElementById('rc_dt').textContent    = `${p[0]}年${p[1]}月${p[2]}日 ${rState.time}〜`;
    document.getElementById('rc_name').textContent  = document.getElementById('rf_name').value + ' 様';
    document.getElementById('rc_email').textContent = document.getElementById('rf_email').value;
    document.getElementById('rc_tel').textContent   = document.getElementById('rf_tel').value;
  }
  [1,2,3,4].forEach(i => {
    const card = document.getElementById(`rstep${i}`);
    if (card) card.classList.toggle('active', i === n);
    const sc = document.getElementById(`rsc${i}`), sl = document.getElementById(`rsl${i}`);
    if (!sc) return;
    if (i < n)       { sc.textContent='✓'; sc.className='rsv-circle done';   sl.className='rsv-slabel'; }
    else if (i === n){ sc.textContent=i;   sc.className='rsv-circle active'; sl.className='rsv-slabel active'; }
    else             { sc.textContent=i;   sc.className='rsv-circle';        sl.className='rsv-slabel'; }
  });
  if (n === 2) rRenderCal();
  const sec = document.getElementById('booking');
  if (sec) {
    const h = siteHeader.offsetHeight + 40;
    window.scrollTo({ top: sec.getBoundingClientRect().top + window.pageYOffset - h - 12, behavior: 'smooth' });
  }
}

function rSubmit() {
  [1,2,3,4].forEach(i => {
    const c = document.getElementById(`rstep${i}`);
    if (c) c.classList.remove('active');
    const sc = document.getElementById(`rsc${i}`), sl = document.getElementById(`rsl${i}`);
    if (sc) { sc.textContent='✓'; sc.className='rsv-circle done'; }
    if (sl) sl.className='rsv-slabel';
  });
  document.getElementById('rThanks').classList.add('active');
  const sec = document.getElementById('booking');
  if (sec) {
    const h = siteHeader.offsetHeight + 40;
    window.scrollTo({ top: sec.getBoundingClientRect().top + window.pageYOffset - h - 12, behavior: 'smooth' });
  }
}
</script>

<?php wp_footer(); ?>
</body>
</html>
