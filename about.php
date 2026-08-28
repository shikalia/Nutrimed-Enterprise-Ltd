<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us | NutriMed Enterprise Ltd</title>
<meta name="description" content="Learn about NutriMed Enterprise Ltd — Kenya's trusted partner in animal nutrition and pharmaceutical solutions.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Syne:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
  --forest:#0a2116;--forest2:#0f2d1e;--forest3:#163d28;
  --green:#22c55e;--green2:#16a34a;--lime:#84cc16;
  --cream:#f7fdf9;--cream2:#edf7f1;--cream3:#e0f3e8;
  --charcoal:#0d1710;--text-d:#0d1f12;--text-m:#3d5c47;--text-l:#7da88a;
  --gold:#d4a017;--sh-g:0 8px 32px rgba(34,197,94,.2);--r:6px;--r2:14px;
}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Syne',sans-serif;background:var(--cream);color:var(--text-d);line-height:1.65;overflow-x:hidden}
a{text-decoration:none;color:inherit}
img{display:block;max-width:100%}
button{font-family:inherit;cursor:pointer}
::-webkit-scrollbar{width:5px}
::-webkit-scrollbar-thumb{background:var(--green2);border-radius:3px}

/* NAV */
.nav{position:fixed;top:0;left:0;right:0;z-index:900;display:flex;align-items:center;justify-content:space-between;padding:0 56px;height:70px;background:rgba(255,255,255,.97);backdrop-filter:blur(20px);box-shadow:0 1px 0 rgba(0,0,0,.07),0 4px 20px rgba(0,0,0,.05)}
.nav-logo{display:flex;align-items:center;gap:11px;flex-shrink:0}
.nav-logo-img{height:42px;width:auto;object-fit:contain}
.nav-logo-text{display:flex;flex-direction:column;line-height:1.1}
.nav-logo-name{font-family:'Cormorant Garamond',serif;font-size:1.18rem;font-weight:700}
.n-nu{color:var(--forest)}.n-tri{color:#1a1a1a}.n-med{color:var(--green2)}.n-ent{color:var(--green2);font-size:.82em}
.nav-logo-tag{font-size:.55rem;font-weight:600;letter-spacing:.14em;text-transform:uppercase;color:var(--text-l);margin-top:1px}
.nav-links{display:flex;align-items:center;gap:26px;list-style:none}
.nav-links a{font-size:.76rem;font-weight:600;letter-spacing:.08em;text-transform:uppercase;color:var(--text-m);position:relative;transition:color .2s}
.nav-links a.active,.nav-links a:hover{color:var(--forest)}
.nav-links a::after{content:'';position:absolute;bottom:-4px;left:0;width:0;height:1.5px;background:var(--green);transition:width .3s}
.nav-links a.active::after,.nav-links a:hover::after{width:100%}
.nav-btns{display:flex;align-items:center;gap:10px}
.btn-cta-sm{padding:9px 22px;background:linear-gradient(135deg,var(--green2),var(--green));color:#fff;border:none;border-radius:var(--r);font-size:.74rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;box-shadow:var(--sh-g);transition:all .25s}
.btn-cta-sm:hover{transform:translateY(-1px);box-shadow:0 10px 28px rgba(34,197,94,.4)}
.nav-ham{display:none;flex-direction:column;gap:5px;width:42px;height:42px;padding:10px;border-radius:var(--r);border:1.5px solid rgba(0,0,0,.12);background:rgba(0,0,0,.03)}
.nav-ham span{display:block;height:2px;border-radius:2px;background:var(--forest);transition:all .3s;transform-origin:center}
.nav-ham.open span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.nav-ham.open span:nth-child(2){opacity:0}
.nav-ham.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}

/* MOBILE DRAWER */
.mob-wrap{display:none;position:fixed;inset:0;z-index:1800;pointer-events:none}
.mob-wrap.open{pointer-events:all}
.mob-bd{position:absolute;inset:0;background:rgba(10,33,22,.78);backdrop-filter:blur(8px);opacity:0;transition:opacity .35s}
.mob-wrap.open .mob-bd{opacity:1}
.mob-panel{position:absolute;top:0;right:0;bottom:0;width:min(310px,85vw);background:var(--forest);border-left:1px solid rgba(34,197,94,.18);transform:translateX(110%);transition:transform .38s cubic-bezier(.4,0,.2,1);display:flex;flex-direction:column;overflow-y:auto;box-shadow:-16px 0 60px rgba(0,0,0,.45)}
.mob-wrap.open .mob-panel{transform:translateX(0)}
.mob-top{display:flex;align-items:center;justify-content:space-between;padding:20px 22px;border-bottom:1px solid rgba(255,255,255,.07);flex-shrink:0}
.mob-top-logo{display:flex;align-items:center;gap:10px}
.mob-top-img{height:34px;width:auto}
.mob-top-name{font-family:'Cormorant Garamond',serif;font-size:1rem;font-weight:700}
.mob-x{width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);color:#fff;font-size:1rem;display:grid;place-items:center}
.mob-tag-strip{padding:11px 22px;font-size:.63rem;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:var(--green);border-bottom:1px solid rgba(255,255,255,.06);flex-shrink:0}
.mob-nav{flex:1;padding:10px 12px}
.mob-nav a{display:flex;align-items:center;gap:13px;padding:12px 14px;border-radius:var(--r);color:rgba(255,255,255,.72);font-size:.9rem;font-weight:500;transition:all .2s;margin-bottom:2px}
.mob-nav a:hover,.mob-nav a.act{background:rgba(34,197,94,.1);color:#fff}
.mob-nav-ic{width:34px;height:34px;border-radius:8px;flex-shrink:0;background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.2);display:grid;place-items:center;font-size:.88rem}
.mob-foot{padding:16px 16px 28px;border-top:1px solid rgba(255,255,255,.07);display:flex;flex-direction:column;gap:10px;flex-shrink:0}
.mob-foot a{display:block;text-align:center;padding:13px;border-radius:var(--r);font-size:.84rem;font-weight:700;transition:all .2s}
.mob-btn-main{background:linear-gradient(135deg,var(--green2),var(--green));color:#fff;box-shadow:var(--sh-g)}
.mob-btn-ghost{border:1.5px solid rgba(34,197,94,.3);color:rgba(255,255,255,.75)}

/* PAGE HERO */
.page-hero{margin-top:70px;position:relative;overflow:hidden;min-height:460px;display:flex;align-items:center;background:linear-gradient(155deg,rgba(10,33,22,.88) 0%,rgba(10,33,22,.52) 55%,rgba(10,33,22,.9) 100%),url('https://images.unsplash.com/photo-1548550023-2bdb3c5beed7?w=1800&q=85') center/cover no-repeat}
.page-hero::after{content:'';position:absolute;z-index:2;pointer-events:none;top:0;left:40px;width:3px;height:100%;background:linear-gradient(180deg,transparent,var(--green) 30%,var(--green2) 70%,transparent);opacity:.35}
.page-hero-inner{position:relative;z-index:5;max-width:800px;padding:70px 80px}
.hero-crumb{display:inline-flex;align-items:center;gap:8px;font-size:.66rem;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:rgba(255,255,255,.5);margin-bottom:18px}
.hero-crumb a{color:var(--green)}
.page-hero h1{font-family:'Cormorant Garamond',serif;font-size:clamp(2.6rem,5vw,4rem);font-weight:700;color:#fff;line-height:1.12;margin-bottom:18px}
.page-hero h1 em{font-style:normal;color:var(--green)}
.hero-rule{width:54px;height:3px;margin-bottom:22px;background:linear-gradient(90deg,var(--green),var(--lime));border-radius:2px}
.page-hero p{font-size:1.02rem;color:rgba(255,255,255,.65);line-height:1.85;max-width:580px}
.hero-pills{position:absolute;bottom:36px;right:60px;z-index:10;display:flex;gap:14px}
.hero-pill{background:rgba(255,255,255,.08);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.14);border-radius:12px;padding:16px 22px;text-align:center;min-width:100px}
.hero-pill-num{font-family:'Cormorant Garamond',serif;font-size:1.9rem;font-weight:700;color:var(--green);line-height:1}
.hero-pill-lbl{font-size:.62rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.4);margin-top:4px}

/* SHARED */
.sec-label{display:inline-flex;align-items:center;gap:10px;font-size:.64rem;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:var(--green2);margin-bottom:12px}
.sec-label::before{content:'';width:26px;height:2px;background:linear-gradient(90deg,var(--green2),var(--green))}
.sec-h2{font-family:'Cormorant Garamond',serif;font-size:clamp(1.8rem,2.8vw,2.6rem);font-weight:700;color:var(--text-d);line-height:1.2}
.sec-h2 em{font-style:normal;color:var(--green2)}
.sec-body{font-size:.95rem;color:var(--text-m);line-height:1.88;margin-top:14px}
.reveal{opacity:0;transform:translateY(28px);transition:opacity .85s ease,transform .85s ease}
.reveal.vis{opacity:1;transform:translateY(0)}

/* MISSION & VISION SPLIT */
.mv-grid{display:grid;grid-template-columns:1fr 1fr;overflow:hidden}
.mv-img{position:relative;overflow:hidden;min-height:500px;background:url('https://images.unsplash.com/photo-1625246333195-78d9c38ad449?w=900&q=80') center/cover no-repeat}
.mv-img-overlay{position:absolute;inset:0;background:linear-gradient(90deg,rgba(10,33,22,.5),rgba(10,33,22,.1) 70%,transparent)}
.mv-img-quote{position:absolute;bottom:40px;left:32px;right:32px;z-index:3;background:rgba(10,33,22,.88);backdrop-filter:blur(14px);border-left:4px solid var(--green);border-radius:0 10px 10px 0;padding:20px 22px}
.mv-img-quote p{font-family:'Cormorant Garamond',serif;font-style:italic;font-size:1.05rem;color:rgba(255,255,255,.85);line-height:1.7}
.mv-img-quote span{display:block;font-size:.72rem;font-weight:700;color:var(--green);margin-top:10px;letter-spacing:.08em}
.mv-content{background:var(--cream);padding:72px 64px;display:flex;flex-direction:column;justify-content:center;gap:38px}
.mv-block-icon{width:46px;height:46px;border-radius:11px;margin-bottom:14px;background:linear-gradient(135deg,var(--green2),var(--green));display:grid;place-items:center;font-size:1.4rem}

/* WHO WE ARE */
.who-sec{background:#fff;padding:96px 0}
.who{display:grid;grid-template-columns:1fr 1fr;gap:72px;align-items:center;max-width:1380px;margin:0 auto;padding:0 60px}
.who-img-wrap{position:relative}
.who-img-wrap>img{width:100%;height:420px;object-fit:cover;border-radius:20px 20px 80px 20px;box-shadow:0 24px 60px rgba(0,0,0,.12);border:2px solid rgba(34,197,94,.12)}
.who-img-ring{position:absolute;inset:-12px -12px 12px 12px;z-index:-1;border-radius:24px 24px 90px 24px;border:1.5px solid rgba(34,197,94,.2)}
.who-img-badge{position:absolute;bottom:28px;left:-20px;background:var(--forest);backdrop-filter:blur(14px);border:1px solid rgba(34,197,94,.25);border-radius:12px;padding:14px 18px;display:flex;align-items:center;gap:12px;box-shadow:0 8px 28px rgba(0,0,0,.2)}
.who-badge-icon{width:38px;height:38px;border-radius:8px;flex-shrink:0;background:linear-gradient(135deg,var(--green2),var(--green));display:grid;place-items:center;font-size:1.1rem}
.who-badge-text strong{display:block;color:#fff;font-size:.8rem;font-weight:700}
.who-badge-text span{color:rgba(255,255,255,.45);font-size:.66rem}
.partner-badge{display:inline-flex;align-items:center;gap:12px;background:rgba(34,197,94,.08);border:1px solid rgba(34,197,94,.2);border-radius:8px;padding:14px 18px;margin-top:14px}
.partner-badge-icon{font-size:1.6rem}
.partner-badge-text strong{display:block;font-size:.88rem;font-weight:700;color:var(--text-d)}
.partner-badge-text span{font-size:.75rem;color:var(--text-m)}

/* CORE VALUES */
.values{padding:96px 60px;background:var(--cream2);position:relative;overflow:hidden}
.values::before{content:'';position:absolute;bottom:-80px;left:-60px;width:420px;height:420px;border-radius:50%;background:radial-gradient(circle,rgba(34,197,94,.07),transparent 70%);pointer-events:none}
.values-head{text-align:center;margin-bottom:56px}
.values-head p{font-size:.93rem;color:var(--text-m);margin-top:10px;max-width:480px;margin-left:auto;margin-right:auto}
.values-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;max-width:1100px;margin:0 auto}
.val-card{background:#fff;border-radius:var(--r2);border:1px solid rgba(34,197,94,.1);overflow:hidden;box-shadow:0 2px 20px rgba(0,0,0,.05);transition:all .3s}
.val-card:hover{transform:translateY(-7px);box-shadow:0 18px 44px rgba(0,0,0,.1);border-color:rgba(34,197,94,.3)}
.val-card-img{height:180px;overflow:hidden}
.val-card-img img{width:100%;height:100%;object-fit:cover;transition:transform .6s ease}
.val-card:hover .val-card-img img{transform:scale(1.07)}
.val-card-body{padding:26px 28px 30px}
.val-icon{width:44px;height:44px;border-radius:10px;margin-bottom:14px;background:linear-gradient(135deg,var(--green2),var(--green));display:grid;place-items:center;font-size:1.3rem}
.val-card-body h3{font-size:1rem;font-weight:700;color:var(--text-d);margin-bottom:8px}
.val-card-body p{font-size:.83rem;color:var(--text-m);line-height:1.78}

/* PRODUCTS SPLIT */
.prod-split{display:grid;grid-template-columns:1fr 1fr;overflow:hidden;min-height:540px}
.prod-img{position:relative;background:url('https://images.unsplash.com/photo-1574943320219-553eb213f72d?w=1000&q=80') center/cover no-repeat}
.prod-img::after{content:'';position:absolute;top:0;right:-1px;bottom:0;width:80px;background:#fff;clip-path:polygon(100% 0,100% 100%,0 100%);z-index:2}
.prod-img-overlay{position:absolute;inset:0;background:linear-gradient(90deg,rgba(10,33,22,.4),rgba(10,33,22,.05) 70%,transparent)}
.prod-content{background:#fff;padding:80px 68px;display:flex;flex-direction:column;justify-content:center}
.prod-content>.sec-body{margin-bottom:26px}
.prod-items{display:flex;flex-direction:column;gap:14px}
.prod-item{display:flex;align-items:flex-start;gap:16px;background:var(--cream2);border:1px solid rgba(34,197,94,.12);border-radius:var(--r2);padding:18px 20px;transition:all .3s}
.prod-item:hover{border-color:rgba(34,197,94,.3);box-shadow:0 6px 20px rgba(34,197,94,.1);transform:translateX(4px)}
.prod-item-icon{width:44px;height:44px;border-radius:10px;flex-shrink:0;background:linear-gradient(135deg,var(--green2),var(--green));display:grid;place-items:center;font-size:1.3rem}
.prod-item-body h4{font-size:.93rem;font-weight:700;color:var(--text-d);margin-bottom:4px}
.prod-item-body p{font-size:.8rem;color:var(--text-m);line-height:1.65}

/* TEAM */
.team{padding:96px 60px;position:relative;background:linear-gradient(rgba(10,33,22,.92),rgba(10,33,22,.94)),url('https://images.unsplash.com/photo-1529690861169-cfeb8099b44e?w=1600&q=70') center/cover no-repeat}
.team::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,transparent,var(--green),transparent)}
.team-head{text-align:center;margin-bottom:52px}
.team-head .sec-label{color:var(--green);justify-content:center}
.team-head .sec-h2{color:#fff}
.team-head .sec-h2 em{color:var(--green)}
.team-sub{font-size:.93rem;color:rgba(255,255,255,.4);margin-top:10px}
.team-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;max-width:1000px;margin:0 auto}
.team-card{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:var(--r2);padding:32px 28px;transition:all .3s;text-align:center}
.team-card:hover{background:rgba(34,197,94,.08);border-color:rgba(34,197,94,.28);transform:translateY(-5px)}
.team-av{width:70px;height:70px;border-radius:50%;margin:0 auto 16px;background:linear-gradient(135deg,var(--forest3),var(--forest2));border:2px solid rgba(34,197,94,.25);display:grid;place-items:center;font-family:'Cormorant Garamond',serif;font-size:1.8rem;font-weight:700;color:var(--green)}
.team-card h3{font-size:.95rem;font-weight:700;color:#fff;margin-bottom:4px}
.team-card .role{font-size:.72rem;font-weight:600;letter-spacing:.1em;text-transform:uppercase;color:var(--green);margin-bottom:16px}
.team-card .phone{display:inline-flex;align-items:center;gap:7px;background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.2);border-radius:var(--r);padding:8px 14px;font-size:.8rem;color:rgba(255,255,255,.8);transition:all .25s}
.team-card .phone:hover{background:rgba(34,197,94,.2);color:#fff}
.team-extra{max-width:640px;margin:36px auto 0;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);border-radius:var(--r2);padding:26px 32px;display:flex;justify-content:center;flex-wrap:wrap;gap:22px}
.extra-item{display:flex;align-items:center;gap:10px}
.extra-icon{width:36px;height:36px;border-radius:8px;flex-shrink:0;background:rgba(34,197,94,.12);border:1px solid rgba(34,197,94,.2);display:grid;place-items:center;font-size:.9rem}
.extra-txt small{display:block;font-size:.6rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.3);margin-bottom:2px}
.extra-txt span{font-size:.84rem;color:rgba(255,255,255,.78);font-weight:500}

/* JOIN BAND */
.join{padding:80px 60px;text-align:center;background:var(--cream2);border-top:1px solid rgba(34,197,94,.1)}
.join h2{font-family:'Cormorant Garamond',serif;font-size:2.4rem;font-weight:700;color:var(--text-d);margin-bottom:14px}
.join h2 em{font-style:normal;color:var(--green2)}
.join p{font-size:.95rem;color:var(--text-m);max-width:560px;margin:0 auto 32px;line-height:1.8}
.join-btns{display:flex;justify-content:center;gap:14px;flex-wrap:wrap}
.btn-solid{display:inline-flex;align-items:center;gap:10px;padding:14px 30px;background:linear-gradient(135deg,var(--green2),var(--green));color:#fff;border:none;border-radius:var(--r);font-size:.86rem;font-weight:700;letter-spacing:.05em;box-shadow:var(--sh-g);transition:all .25s}
.btn-solid:hover{transform:translateY(-2px);box-shadow:0 12px 36px rgba(34,197,94,.42)}
.btn-ghost-d{display:inline-flex;align-items:center;gap:10px;padding:14px 30px;background:transparent;color:var(--text-d);border:1.5px solid rgba(34,197,94,.35);border-radius:var(--r);font-size:.86rem;font-weight:600;transition:all .25s}
.btn-ghost-d:hover{background:rgba(34,197,94,.08);border-color:var(--green2)}

/* FOOTER */
footer{background:var(--charcoal);border-top:1px solid rgba(255,255,255,.06);padding:26px 60px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px}
.foot-left{display:flex;align-items:center;gap:10px}
.foot-logo-img{height:30px;width:auto;filter:brightness(0) invert(1) opacity(.4)}
.foot-brand{font-family:'Cormorant Garamond',serif;font-size:.92rem;color:rgba(255,255,255,.35)}
footer p{font-size:.72rem;color:rgba(255,255,255,.22)}
.foot-links{display:flex;gap:20px}
.foot-links a{font-size:.7rem;color:rgba(255,255,255,.28);transition:color .2s}
.foot-links a:hover{color:var(--green)}
.wa{position:fixed;bottom:24px;right:24px;z-index:990;width:52px;height:52px;border-radius:50%;background:#25D366;color:#fff;font-size:1.45rem;display:grid;place-items:center;box-shadow:0 4px 20px rgba(37,211,102,.45);animation:waPulse 2.4s infinite;transition:transform .2s}
.wa:hover{transform:scale(1.1)}
@keyframes waPulse{0%{box-shadow:0 0 0 0 rgba(37,211,102,.6)}70%{box-shadow:0 0 0 18px rgba(37,211,102,0)}100%{box-shadow:0 0 0 0 rgba(37,211,102,0)}}

/* RESPONSIVE */
@media(max-width:1024px){
  .mv-grid,.prod-split{grid-template-columns:1fr}
  .mv-img{min-height:320px}
  .prod-img{height:280px}
  .prod-img::after{display:none}
  .who{grid-template-columns:1fr;gap:36px}
  .who-img-wrap>img{height:300px}
  .values-grid{grid-template-columns:1fr 1fr}
  .team-grid{grid-template-columns:1fr 1fr}
  .mv-content{padding:52px 44px}
  .prod-content{padding:52px 44px}
}
@media(max-width:768px){
  .nav{padding:0 18px}
  .nav-links,.nav-btns{display:none}
  .nav-ham{display:flex}
  .page-hero-inner{padding:50px 24px}
  .hero-pills{display:none}
  .who-sec{padding:64px 0}
  .who{padding:0 22px}
  .values,.team,.join{padding:64px 22px}
  .values-grid{grid-template-columns:1fr}
  .team-grid{grid-template-columns:1fr}
  .mv-content{padding:44px 24px}
  .prod-content{padding:44px 24px}
  footer{flex-direction:column;text-align:center;padding:22px}
  .foot-links{justify-content:center}
}
</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="nav">
  <a href="index.php" class="nav-logo">
    <img class="nav-logo-img" src="homepage3.jpg" alt="NutriMed">
    <div class="nav-logo-text">
      <span class="nav-logo-name"><span class="n-nu">Nu</span><span class="n-tri">tri</span><span class="n-med">Med</span>&nbsp;<span class="n-ent">Enterprise Ltd</span></span>
      <span class="nav-logo-tag">Optimizing Nutrition · Enhancing Performance</span>
    </div>
  </a>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="about.php" class="active">About</a></li>
    <li><a href="shop.php">Products</a></li>
    <li><a href="feedback.php">Feedback</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>
  <div class="nav-btns">
    <a href="shop.php" class="btn-cta-sm">Browse Products</a>
  </div>
  <button class="nav-ham" id="hamBtn" aria-label="Open menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- MOBILE DRAWER -->
<div class="mob-wrap" id="mobWrap">
  <div class="mob-bd" id="mobBd"></div>
  <div class="mob-panel">
    <div class="mob-top">
      <div class="mob-top-logo">
        <img class="mob-top-img" src="homepage3.jpg" alt="NutriMed">
        <div class="mob-top-name"><span class="n-nu">Nu</span><span class="n-tri">tri</span><span class="n-med">Med</span></div>
      </div>
      <button class="mob-x" id="mobClose">&#x2715;</button>
    </div>
    <div class="mob-tag-strip">Optimizing Nutrition · Enhancing Performance</div>
    <nav class="mob-nav">
      <a href="index.php"><span class="mob-nav-ic">🏠</span>Home</a>
      <a href="about.php" class="act"><span class="mob-nav-ic">ℹ️</span>About Us</a>
      <a href="shop.php"><span class="mob-nav-ic">🛒</span>Products</a>
      <a href="feedback.php"><span class="mob-nav-ic">💬</span>Feedback</a>
      <a href="contact.php"><span class="mob-nav-ic">📞</span>Contact</a>
    </nav>
    <div class="mob-foot">
      <a href="shop.php" class="mob-btn-main">Browse Products &#8594;</a>
      <a href="contact.php" class="mob-btn-ghost">Contact Us</a>
    </div>
  </div>
</div>

<!-- PAGE HERO -->
<div class="page-hero">
  <div class="page-hero-inner">
    <div class="hero-crumb">
      <a href="index.php">Home</a><span style="opacity:.4">›</span>
      <span style="color:rgba(255,255,255,.55)">About Us</span>
    </div>
    <h1>Pioneering <em>Animal Nutrition</em><br>Across Kenya</h1>
    <div class="hero-rule"></div>
    <p>NutriMed Enterprise Ltd is a progressive, innovative company committed to enhancing the health, productivity, and well-being of livestock, poultry, and pets through scientifically formulated, reliable solutions.</p>
  </div>
  <div class="hero-pills">
    <div class="hero-pill"><div class="hero-pill-num">10+</div><div class="hero-pill-lbl">Years Active</div></div>
    <div class="hero-pill"><div class="hero-pill-num">5K+</div><div class="hero-pill-lbl">Clients Served</div></div>
    <div class="hero-pill"><div class="hero-pill-num">47</div><div class="hero-pill-lbl">Counties Covered</div></div>
  </div>
</div>

<!-- MISSION & VISION -->
<div class="mv-grid reveal">
  <div class="mv-img">
    <div class="mv-img-overlay"></div>
    <div class="mv-img-quote">
      <p>"Our objective is to support farmers, pet owners, and agri-businesses with tailored nutrition solutions that drive performance and sustainability across the entire animal value chain."</p>
      <span>— NutriMed Enterprise Ltd</span>
    </div>
  </div>
  <div class="mv-content">
    <div>
      <div class="mv-block-icon">🎯</div>
      <div class="sec-label">Our Mission</div>
      <h2 class="sec-h2">Delivering <em>Science-Backed</em> Nutrition</h2>
      <p class="sec-body">To provide high-quality, scientifically formulated animal nutrition and pharmaceutical products that improve the health, productivity, and well-being of livestock, poultry, and pets across Kenya and beyond.</p>
    </div>
    <div>
      <div class="mv-block-icon">🌍</div>
      <div class="sec-label">Our Vision</div>
      <h2 class="sec-h2">Leading <em>Animal Feed Solutions</em> in Africa</h2>
      <p class="sec-body">To be a leading provider of animal feed and nutrition solutions recognised for quality, customer satisfaction, innovation, and a commitment to sustainable agricultural practices across the continent.</p>
    </div>
  </div>
</div>

<!-- WHO WE ARE -->
<section class="who-sec">
  <div class="who reveal">
    <div class="who-img-wrap">
      <img src="https://images.unsplash.com/photo-1500595046743-cd271d694d30?w=900&q=80" alt="NutriMed livestock Kenya">
      <div class="who-img-ring"></div>
      <div class="who-img-badge">
        <div class="who-badge-icon">🤝</div>
        <div class="who-badge-text">
          <strong>BIONTE Partnership</strong>
          <span>Global Animal Nutrition Leader</span>
        </div>
      </div>
    </div>
    <div>
      <div class="sec-label">Who We Are</div>
      <h2 class="sec-h2">A Trusted <em>Kenyan</em> Nutrition Partner</h2>
      <p class="sec-body">NutriMed Enterprise Ltd specialises in high-quality animal feed and nutrition solutions. We are committed to enhancing the health, productivity, and well-being of livestock, poultry, and pets through scientifically formulated, effective products that meet international standards.</p>
      <p class="sec-body" style="margin-top:14px">We proudly collaborate with <strong style="color:var(--green2)">BIONTE Animal Nutrition</strong> — a globally recognised leader in animal health and feed solutions. This partnership enables us to deliver research-backed products proven to perform.</p>
      <div class="partner-badge">
        <div class="partner-badge-icon">🌐</div>
        <div class="partner-badge-text">
          <strong>BIONTE Animal Nutrition</strong>
          <span>Global research-backed formulations, delivered across Kenya</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CORE VALUES -->
<section class="values reveal">
  <div class="values-head">
    <div class="sec-label" style="justify-content:center">What Drives Us</div>
    <h2 class="sec-h2" style="text-align:center">Our <em>Core Values</em></h2>
    <p>Three principles that shape every product we create and every relationship we build.</p>
  </div>
  <div class="values-grid">
    <div class="val-card">
      <div class="val-card-img">
        <img src="https://images.unsplash.com/photo-1576671081837-49000212a370?w=600&q=75" alt="Quality">
      </div>
      <div class="val-card-body">
        <div class="val-icon">⭐</div>
        <h3>Quality Without Compromise</h3>
        <p>We are committed to the highest standards in everything we produce — from raw material sourcing to delivery. Every batch is tested and certified before it leaves our facility.</p>
      </div>
    </div>
    <div class="val-card">
      <div class="val-card-img">
        <img src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=600&q=75" alt="Customer Focus">
      </div>
      <div class="val-card-body">
        <div class="val-icon">🤝</div>
        <h3>Customer-First Relationships</h3>
        <p>We value long-term relationships built on trust, responsive service, and genuine satisfaction. Our technical teams support farmers, vets, and distributors at every stage.</p>
      </div>
    </div>
    <div class="val-card">
      <div class="val-card-img">
        <img src="https://images.unsplash.com/photo-1628771065518-0d82f1938462?w=600&q=75" alt="Innovation">
      </div>
      <div class="val-card-body">
        <div class="val-icon">🔬</div>
        <h3>Continuous Innovation</h3>
        <p>We embrace improvement and adapt to the evolving needs of the industry — investing in research partnerships to stay at the frontier of effective, safe animal nutrition solutions.</p>
      </div>
    </div>
  </div>
</section>

<!-- PRODUCTS & SERVICES -->
<div class="prod-split reveal">
  <div class="prod-img">
    <div class="prod-img-overlay"></div>
  </div>
  <div class="prod-content">
    <div class="sec-label">What We Offer</div>
    <h2 class="sec-h2">Products &amp; <em>Services</em></h2>
    <p class="sec-body">A comprehensive range tailored to the specific nutritional and health needs of different animals across Kenya's diverse farming environments.</p>
    <div class="prod-items">
      <div class="prod-item">
        <div class="prod-item-icon">🐔</div>
        <div class="prod-item-body">
          <h4>Poultry Feed Additives</h4>
          <p>Growth promoters, gut health enhancers, and immunity boosters for broilers, layers, and breeders.</p>
        </div>
      </div>
      <div class="prod-item">
        <div class="prod-item-icon">🐄</div>
        <div class="prod-item-body">
          <h4>Cattle Feed Additives</h4>
          <p>Performance supplements for dairy and beef cattle — supporting milk yield, weight gain, and reproductive health.</p>
        </div>
      </div>
      <div class="prod-item">
        <div class="prod-item-icon">🐾</div>
        <div class="prod-item-body">
          <h4>Pet Food &amp; Mineral Supplements</h4>
          <p>Premium nutrition for companion animals and targeted mineral mixes to correct deficiencies across all livestock species.</p>
        </div>
      </div>
      <div class="prod-item">
        <div class="prod-item-icon">🧪</div>
        <div class="prod-item-body">
          <h4>Quimitox Range — Mycotoxin Binders</h4>
          <p><strong>Quimitox Safe</strong> protects from mycotoxins in feed. <strong>Quimitox Plus</strong> adds enhanced gut protection for improved animal performance.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- LEADERSHIP TEAM -->
<section class="team reveal">
  <div class="team-head">
    <div class="sec-label">The People Behind NutriMed</div>
    <h2 class="sec-h2">Our <em>Leadership Team</em></h2>
    <p class="team-sub">Experienced professionals dedicated to animal health and Kenya's agricultural development.</p>
  </div>
  <div class="team-grid">
    <div class="team-card">
      <div class="team-av">K</div>
      <h3>Dr. Kennedy Njaga Okwaro</h3>
      <div class="role">Director</div>
      <a href="tel:+254784065616" class="phone">📞 +254 784 065 616</a>
    </div>
    <div class="team-card">
      <div class="team-av">J</div>
      <h3>Dr. Joseph Akayi Nammonywa</h3>
      <div class="role">Director</div>
      <a href="tel:+254721386604" class="phone">📞 +254 721 386 604</a>
    </div>
    <div class="team-card">
      <div class="team-av">M</div>
      <h3>Mr. Moses Akayi</h3>
      <div class="role">Administrator</div>
      <a href="tel:+254702061463" class="phone">📞 +254 702 061 463</a>
    </div>
  </div>
  <div class="team-extra">
    <div class="extra-item">
      <div class="extra-icon">✉️</div>
      <div class="extra-txt"><small>Email</small><span>enterprisenutrimed@gmail.com</span></div>
    </div>
    <div class="extra-item">
      <div class="extra-icon">📍</div>
      <div class="extra-txt"><small>Location</small><span>Saku Industrial Park, Mombasa Rd, Nairobi</span></div>
    </div>
  </div>
</section>

<!-- JOIN BAND -->
<section class="join reveal">
  <h2>Join the <em>NutriMed</em> Family</h2>
  <p>Partner with us as we grow together toward healthier animals, productive farms, and a more sustainable agricultural future for Kenya.</p>
  <div class="join-btns">
    <a href="contact.php" class="btn-solid">Partner With Us &#8594;</a>
    <a href="shop.php" class="btn-ghost-d">Browse Products</a>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="foot-left">
    <img class="foot-logo-img" src="homepage3.jpg" alt="NutriMed">
    <span class="foot-brand"><span class="n-med">Nu</span>tri<span class="n-med">Med</span> Enterprise Ltd</span>
  </div>
  <p>&copy; <?= date('Y') ?> NutriMed Enterprise Ltd &mdash; Animal Nutrition &amp; Pharmaceutical Solutions</p>
  <div class="foot-links">
    <a href="index.php">Home</a><a href="about.php">About</a>
    <a href="shop.php">Products</a><a href="contact.php">Contact</a>
  </div>
</footer>

<a href="https://wa.me/254721386604" class="wa" target="_blank" aria-label="WhatsApp">&#128172;</a>

<script>
const hamBtn=document.getElementById('hamBtn');
const mobWrap=document.getElementById('mobWrap');
const mobBd=document.getElementById('mobBd');
const mobClose=document.getElementById('mobClose');
mobWrap.style.display='none';
function openDrawer(){hamBtn.classList.add('open');mobWrap.style.display='block';requestAnimationFrame(()=>mobWrap.classList.add('open'));document.body.style.overflow='hidden'}
function closeDrawer(){hamBtn.classList.remove('open');mobWrap.classList.remove('open');document.body.style.overflow='';setTimeout(()=>{mobWrap.style.display='none'},380)}
hamBtn.addEventListener('click',openDrawer);
mobClose.addEventListener('click',closeDrawer);
mobBd.addEventListener('click',closeDrawer);
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeDrawer()});
if('IntersectionObserver' in window){
  const io=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('vis')}),{threshold:0.08});
  document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
}
</script>
</body>
</html>