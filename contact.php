<?php
include 'db_connect.php';
session_start();
$selected_products = isset($_GET['products']) ? trim($_GET['products']) : '';
$message = ''; $msgType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']     ?? '');
    $phone    = trim($_POST['phone']    ?? '');
    $email    = trim($_POST['email']    ?? '');
    $products = trim($_POST['products'] ?? '');
    $msg      = trim($_POST['message']  ?? '');
    $county   = trim($_POST['county']   ?? '');

    if (!$name || !$phone || !$msg) {
        $message = 'Please fill in all required fields.';
        $msgType = 'error';
    } else {
        $sn  = $conn->real_escape_string($name);
        $sph = $conn->real_escape_string($phone);
        $sem = $conn->real_escape_string($email);
        $spr = $conn->real_escape_string($products);
        $smsg= $conn->real_escape_string($msg);
        $r   = $conn->query("INSERT INTO contacts (name,phone,email,products,message,created_at)
                              VALUES ('$sn','$sph','$sem','$spr','$smsg',NOW())");
        if ($r) {
            $message = "Thank you, " . htmlspecialchars($name) . "! Your message has been received. Our team will contact you within 24 hours.";
            $msgType = 'success';
            $selected_products = '';
        } else {
            $message = 'Something went wrong. Please call us directly or try again.';
            $msgType = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | NutriMed Enterprise Ltd</title>
<meta name="description" content="Contact NutriMed Enterprise Ltd — enquire about products, partnerships, or technical support for your farm or clinic.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Syne:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
  --forest:#0a2116;--forest2:#0f2d1e;--forest3:#163d28;
  --green:#22c55e;--green2:#16a34a;--lime:#84cc16;
  --cream:#f7fdf9;--cream2:#edf7f1;--charcoal:#0d1710;
  --text-d:#0d1f12;--text-m:#3d5c47;--text-l:#7da88a;
  --gold:#d4a017;--red:#dc2626;
  --sh-g:0 8px 32px rgba(34,197,94,.2);--sh-d:0 4px 24px rgba(0,0,0,.07);
  --r:8px;--r2:16px;
}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Syne',sans-serif;background:var(--cream);color:var(--text-d);line-height:1.65;overflow-x:hidden}
a{text-decoration:none;color:inherit}
img{display:block;max-width:100%}
button,input,select,textarea{font-family:inherit}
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
.btn-cta-sm{padding:9px 22px;background:linear-gradient(135deg,var(--green2),var(--green));color:#fff;border:none;border-radius:var(--r);font-size:.74rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;box-shadow:var(--sh-g);transition:all .25s;cursor:pointer}
.btn-cta-sm:hover{transform:translateY(-1px);box-shadow:0 10px 28px rgba(34,197,94,.4)}
.nav-ham{display:none;flex-direction:column;gap:5px;width:42px;height:42px;padding:10px;border-radius:var(--r);border:1.5px solid rgba(0,0,0,.12);background:rgba(0,0,0,.03);cursor:pointer}
.nav-ham span{display:block;height:2px;border-radius:2px;background:var(--forest);transition:all .3s;transform-origin:center}
.nav-ham.open span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.nav-ham.open span:nth-child(2){opacity:0}
.nav-ham.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}

/* DRAWER */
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
.mob-x{width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);color:#fff;font-size:1rem;display:grid;place-items:center;cursor:pointer}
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
.page-hero{margin-top:70px;position:relative;overflow:hidden;min-height:360px;display:flex;align-items:center;background:linear-gradient(155deg,rgba(10,33,22,.88) 0%,rgba(10,33,22,.5) 55%,rgba(10,33,22,.88) 100%),url('https://images.unsplash.com/photo-1586771107445-d3ca888129ce?w=1800&q=85') center/cover no-repeat}
.page-hero::after{content:'';position:absolute;z-index:2;pointer-events:none;top:0;left:44px;width:3px;height:100%;background:linear-gradient(180deg,transparent,var(--green) 30%,var(--green2) 70%,transparent);opacity:.35}
.page-hero-inner{position:relative;z-index:5;padding:60px 80px;max-width:740px}
.hero-crumb{display:inline-flex;align-items:center;gap:8px;font-size:.66rem;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:rgba(255,255,255,.5);margin-bottom:14px}
.hero-crumb a{color:var(--green)}
.page-hero h1{font-family:'Cormorant Garamond',serif;font-size:clamp(2.2rem,4vw,3.4rem);font-weight:700;color:#fff;line-height:1.14;margin-bottom:14px}
.page-hero h1 em{font-style:normal;color:var(--green)}
.hero-rule{width:54px;height:3px;margin-bottom:18px;background:linear-gradient(90deg,var(--green),var(--lime));border-radius:2px}
.page-hero p{font-size:.96rem;color:rgba(255,255,255,.62);line-height:1.8;max-width:500px}

/* CONTACT LAYOUT */
.contact-wrap{display:grid;grid-template-columns:1fr 500px;gap:36px;max-width:1360px;margin:0 auto;padding:60px 40px 80px;align-items:start}

/* INFO */
.info-eyebrow{font-size:.65rem;font-weight:700;letter-spacing:.2em;text-transform:uppercase;color:var(--green2);margin-bottom:10px;display:flex;align-items:center;gap:8px}
.info-eyebrow::before{content:'';width:24px;height:2px;background:linear-gradient(90deg,var(--green2),var(--green))}
.info-h2{font-family:'Cormorant Garamond',serif;font-size:clamp(2rem,3vw,2.8rem);font-weight:700;color:var(--text-d);line-height:1.2;margin-bottom:16px}
.info-h2 em{font-style:normal;color:var(--green2)}
.info-desc{font-size:.94rem;color:var(--text-m);line-height:1.88;margin-bottom:34px}

.info-cards{display:flex;flex-direction:column;gap:12px;margin-bottom:30px}
.info-card{display:flex;align-items:center;gap:16px;background:#fff;border:1px solid rgba(34,197,94,.1);border-radius:var(--r2);padding:17px 20px;box-shadow:var(--sh-d);transition:all .3s}
.info-card:hover{border-color:rgba(34,197,94,.3);box-shadow:0 8px 28px rgba(0,0,0,.08);transform:translateX(4px)}
.info-card-icon{width:44px;height:44px;border-radius:11px;flex-shrink:0;background:linear-gradient(135deg,var(--green2),var(--green));display:grid;place-items:center;font-size:1.15rem}
.info-card-body small{display:block;font-size:.62rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--text-l);margin-bottom:3px}
.info-card-body strong{display:block;font-size:.9rem;font-weight:700;color:var(--text-d);margin-bottom:1px}
.info-card-body span{font-size:.78rem;color:var(--text-m)}

/* Team quick contacts */
.team-quick{background:var(--forest);border-radius:var(--r2);padding:24px 26px;margin-bottom:24px}
.team-quick-title{font-size:.63rem;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:rgba(255,255,255,.4);margin-bottom:14px;display:flex;align-items:center;gap:8px}
.team-quick-title::before{content:'';width:18px;height:1.5px;background:rgba(255,255,255,.3)}
.team-person{display:flex;align-items:center;justify-content:space-between;padding:11px 0;border-bottom:1px solid rgba(255,255,255,.07);flex-wrap:wrap;gap:8px}
.team-person:last-child{border-bottom:none;padding-bottom:0}
.team-person-left{display:flex;align-items:center;gap:11px}
.team-av{width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--forest3),var(--forest2));border:1.5px solid rgba(34,197,94,.25);display:grid;place-items:center;font-family:'Cormorant Garamond',serif;font-size:1rem;font-weight:700;color:var(--green);flex-shrink:0}
.team-person-name{font-size:.82rem;font-weight:700;color:#fff;margin-bottom:1px}
.team-person-role{font-size:.66rem;color:rgba(255,255,255,.38);letter-spacing:.04em}
.team-phone{font-size:.78rem;font-weight:600;color:var(--green);display:flex;align-items:center;gap:5px}
.team-phone:hover{color:var(--lime)}

/* Hours */
.hours-card{background:var(--cream2);border:1px solid rgba(34,197,94,.12);border-radius:var(--r2);padding:20px 24px}
.hours-title{font-size:.63rem;font-weight:700;letter-spacing:.16em;text-transform:uppercase;color:var(--green2);margin-bottom:12px;display:flex;align-items:center;gap:8px}
.hours-title::before{content:'';width:18px;height:1.5px;background:linear-gradient(90deg,var(--green2),var(--green))}
.hours-row{display:flex;align-items:center;justify-content:space-between;padding:8px 0;border-bottom:1px solid rgba(34,197,94,.08);font-size:.82rem}
.hours-row:last-child{border-bottom:none;padding-bottom:0}
.hours-day{color:var(--text-m);font-weight:500}
.hours-time.open{font-weight:700;color:var(--green2)}
.hours-time.closed{font-weight:700;color:var(--red)}

/* FORM */
.form-card{background:#fff;border-radius:var(--r2);border:1px solid rgba(34,197,94,.1);box-shadow:0 4px 32px rgba(0,0,0,.08);overflow:hidden}
.form-header{background:linear-gradient(135deg,var(--forest),var(--forest2));padding:28px 30px;border-bottom:1px solid rgba(34,197,94,.18)}
.form-header-eyebrow{font-size:.63rem;font-weight:700;letter-spacing:.18em;text-transform:uppercase;color:var(--green);margin-bottom:6px}
.form-header h3{font-family:'Cormorant Garamond',serif;font-size:1.6rem;font-weight:700;color:#fff;margin-bottom:4px}
.form-header p{font-size:.78rem;color:rgba(255,255,255,.45)}
.form-body{padding:28px 30px}

.alert{display:flex;align-items:flex-start;gap:12px;padding:14px 16px;border-radius:var(--r);margin-bottom:20px;font-size:.84rem;line-height:1.55}
.alert-success{background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.3);color:var(--green2)}
.alert-error{background:rgba(220,38,38,.08);border:1px solid rgba(220,38,38,.25);color:var(--red)}
.alert-icon{font-size:1.1rem;flex-shrink:0;margin-top:1px}

.selected-tag{display:inline-flex;align-items:center;gap:8px;background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.25);border-radius:var(--r);padding:8px 14px;margin-bottom:18px;font-size:.78rem;font-weight:600;color:var(--green2)}

.form-row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.fg{margin-bottom:16px}
.fg label{display:block;font-size:.65rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--text-m);margin-bottom:7px}
.fg label .req{color:var(--green2)}
.fi{width:100%;padding:11px 14px;border:1.5px solid #d8e8df;border-radius:var(--r);font-size:.87rem;color:var(--text-d);background:var(--cream);outline:none;transition:all .25s}
.fi:focus{border-color:var(--green);box-shadow:0 0 0 3px rgba(34,197,94,.1);background:#fff}
.fi::placeholder{color:var(--text-l)}
.fi[readonly]{background:var(--cream2);color:var(--text-m);cursor:default}
textarea.fi{resize:vertical;min-height:120px;line-height:1.65}

.form-submit{width:100%;padding:14px;margin-top:20px;background:linear-gradient(135deg,var(--green2),var(--green));color:#fff;border:none;border-radius:var(--r);font-size:.9rem;font-weight:700;letter-spacing:.05em;cursor:pointer;transition:all .25s;box-shadow:var(--sh-g);display:flex;align-items:center;justify-content:center;gap:10px}
.form-submit:hover{transform:translateY(-2px);box-shadow:0 12px 36px rgba(34,197,94,.42)}
.form-note{font-size:.71rem;color:var(--text-l);text-align:center;margin-top:12px;line-height:1.6}

/* MAP BAND */
.map-band{position:relative;overflow:hidden;height:300px;background:linear-gradient(rgba(10,33,22,.62),rgba(10,33,22,.55)),url('https://images.unsplash.com/photo-1585771724684-38269d6639fd?w=1800&q=75') center/cover no-repeat;display:flex;align-items:center;justify-content:center}
.map-card{background:rgba(255,255,255,.96);backdrop-filter:blur(14px);border-radius:var(--r2);padding:26px 34px;display:flex;align-items:center;gap:24px;flex-wrap:wrap;box-shadow:0 20px 60px rgba(0,0,0,.25);border:1px solid rgba(34,197,94,.15)}
.map-detail{display:flex;align-items:center;gap:12px}
.map-detail-icon{width:42px;height:42px;border-radius:10px;flex-shrink:0;background:linear-gradient(135deg,var(--green2),var(--green));display:grid;place-items:center;font-size:1.1rem}
.map-detail-text small{display:block;font-size:.6rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--text-l);margin-bottom:2px}
.map-detail-text strong{font-size:.88rem;color:var(--text-d);font-weight:700}
.map-div{width:1px;height:40px;background:rgba(34,197,94,.2);flex-shrink:0}
.map-btn{display:inline-flex;align-items:center;gap:8px;padding:12px 22px;background:var(--forest);color:#fff;border-radius:var(--r);font-size:.8rem;font-weight:700;transition:all .25s}
.map-btn:hover{background:var(--green2);box-shadow:var(--sh-g)}

/* FOOTER */
footer{background:var(--charcoal);border-top:1px solid rgba(255,255,255,.06);padding:26px 60px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px}
.foot-left{display:flex;align-items:center;gap:10px}
.foot-logo-img{height:30px;width:auto;filter:brightness(0) invert(1) opacity(.4)}
.foot-brand{font-family:'Cormorant Garamond',serif;font-size:.92rem;color:rgba(255,255,255,.35)}
footer p{font-size:.72rem;color:rgba(255,255,255,.22)}
.foot-links{display:flex;gap:20px}
.foot-links a{font-size:.7rem;color:rgba(255,255,255,.28);transition:color .2s}
.foot-links a:hover{color:var(--green)}
.wa{position:fixed;bottom:24px;right:24px;z-index:490;width:52px;height:52px;border-radius:50%;background:#25D366;color:#fff;font-size:1.45rem;display:grid;place-items:center;box-shadow:0 4px 20px rgba(37,211,102,.45);animation:waPulse 2.4s infinite;transition:transform .2s}
.wa:hover{transform:scale(1.1)}
@keyframes waPulse{0%{box-shadow:0 0 0 0 rgba(37,211,102,.6)}70%{box-shadow:0 0 0 18px rgba(37,211,102,0)}100%{box-shadow:0 0 0 0 rgba(37,211,102,0)}}

/* SUCCESS STATE */
.success-wrap{text-align:center;padding:36px 20px}
.success-icon{font-size:4rem;margin-bottom:16px}
.success-h{font-family:'Cormorant Garamond',serif;font-size:1.9rem;color:var(--text-d);margin-bottom:10px}
.success-p{font-size:.9rem;color:var(--text-m);line-height:1.75;max-width:340px;margin:0 auto 28px}
.success-btns{display:flex;justify-content:center;gap:12px;flex-wrap:wrap}
.btn-solid{display:inline-flex;align-items:center;gap:8px;padding:12px 24px;background:linear-gradient(135deg,var(--green2),var(--green));color:#fff;border-radius:var(--r);font-size:.84rem;font-weight:700;box-shadow:var(--sh-g);transition:all .25s}
.btn-solid:hover{transform:translateY(-1px)}
.btn-outline{display:inline-flex;align-items:center;gap:8px;padding:12px 24px;background:transparent;color:var(--text-d);border:1.5px solid rgba(34,197,94,.35);border-radius:var(--r);font-size:.84rem;font-weight:600;transition:all .25s}
.btn-outline:hover{background:rgba(34,197,94,.07)}

.reveal{opacity:0;transform:translateY(24px);transition:opacity .8s ease,transform .8s ease}
.reveal.vis{opacity:1;transform:translateY(0)}

@media(max-width:1100px){.contact-wrap{grid-template-columns:1fr;padding:40px 28px 64px}}
@media(max-width:768px){
  .nav{padding:0 18px}.nav-links,.nav-btns{display:none}.nav-ham{display:flex}
  .page-hero-inner{padding:44px 22px}
  .form-row{grid-template-columns:1fr}
  .map-card{flex-direction:column;padding:20px;gap:14px}.map-div{display:none}
  footer{flex-direction:column;text-align:center;padding:22px}.foot-links{justify-content:center}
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
    <li><a href="about.php">About</a></li>
    <li><a href="shop.php">Products</a></li>
    <li><a href="feedback.php">Feedback</a></li>
    <li><a href="contact.php" class="active">Contact</a></li>
  </ul>
  <div class="nav-btns"><a href="shop.php" class="btn-cta-sm">Browse Products</a></div>
  <button class="nav-ham" id="hamBtn" aria-label="Menu"><span></span><span></span><span></span></button>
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
      <a href="about.php"><span class="mob-nav-ic">ℹ️</span>About Us</a>
      <a href="shop.php"><span class="mob-nav-ic">🛒</span>Products</a>
      <a href="feedback.php"><span class="mob-nav-ic">💬</span>Feedback</a>
      <a href="contact.php" class="act"><span class="mob-nav-ic">📞</span>Contact</a>
    </nav>
    <div class="mob-foot">
      <a href="shop.php" class="mob-btn-main">Browse Products &#8594;</a>
      <a href="about.php" class="mob-btn-ghost">About NutriMed</a>
    </div>
  </div>
</div>

<!-- HERO -->
<div class="page-hero">
  <div class="page-hero-inner">
    <div class="hero-crumb"><a href="index.php">Home</a><span style="opacity:.4">›</span><span style="color:rgba(255,255,255,.55)">Contact</span></div>
    <h1>Let's <em>Talk</em> Animal Nutrition</h1>
    <div class="hero-rule"></div>
    <p>Have questions about our products, need a bulk quote, or want to become a distribution partner? We respond within 24 hours.</p>
  </div>
</div>

<!-- CONTACT LAYOUT -->
<div class="contact-wrap">

  <!-- INFO SIDE -->
  <div class="info-col reveal">
    <div class="info-eyebrow">Get In Touch</div>
    <h2 class="info-h2">We're Here to <em>Help You</em></h2>
    <p class="info-desc">Whether you need a product enquiry, bulk pricing, technical support, or a distribution partnership — our team is ready to assist you across all 47 counties of Kenya.</p>

    <div class="info-cards">
      <div class="info-card">
        <div class="info-card-icon">📍</div>
        <div class="info-card-body">
          <small>Office</small>
          <strong>Saku Industrial Park</strong>
          <span>Mombasa Road, Nairobi, Kenya</span>
        </div>
      </div>
      <div class="info-card">
        <div class="info-card-icon">📞</div>
        <div class="info-card-body">
          <small>Main Phone</small>
          <strong>+254 721 386 604</strong>
          <span>Mon–Fri 8AM – 6PM · Sat 9AM – 2PM</span>
        </div>
      </div>
      <div class="info-card">
        <div class="info-card-icon">✉️</div>
        <div class="info-card-body">
          <small>Email</small>
          <strong>enterprisenutrimed@gmail.com</strong>
          <span>Replies within 24 business hours</span>
        </div>
      </div>
      <div class="info-card">
        <div class="info-card-icon">💬</div>
        <div class="info-card-body">
          <small>WhatsApp</small>
          <strong>+254 721 386 604</strong>
          <span>Quick replies on WhatsApp</span>
        </div>
      </div>
    </div>

    <!-- Team -->
    <div class="team-quick">
      <div class="team-quick-title">Direct Lines — Leadership Team</div>
      <div class="team-person">
        <div class="team-person-left">
          <div class="team-av">K</div>
          <div><div class="team-person-name">Dr. Kennedy Njaga Okwaro</div><div class="team-person-role">Director</div></div>
        </div>
        <a href="tel:+254784065616" class="team-phone">📞 +254 784 065 616</a>
      </div>
      <div class="team-person">
        <div class="team-person-left">
          <div class="team-av">J</div>
          <div><div class="team-person-name">Dr. Joseph Akayi Nammonywa</div><div class="team-person-role">Director</div></div>
        </div>
        <a href="tel:+254721386604" class="team-phone">📞 +254 721 386 604</a>
      </div>
      <div class="team-person">
        <div class="team-person-left">
          <div class="team-av">M</div>
          <div><div class="team-person-name">Mr. Moses Akayi</div><div class="team-person-role">Administrator</div></div>
        </div>
        <a href="tel:+254702061463" class="team-phone">📞 +254 702 061 463</a>
      </div>
    </div>

    <!-- Hours -->
    <div class="hours-card">
      <div class="hours-title">Office Hours</div>
      <div class="hours-row"><span class="hours-day">Monday – Friday</span><span class="hours-time open">8:00 AM – 6:00 PM</span></div>
      <div class="hours-row"><span class="hours-day">Saturday</span><span class="hours-time open">9:00 AM – 2:00 PM</span></div>
      <div class="hours-row"><span class="hours-day">Sunday &amp; Public Holidays</span><span class="hours-time closed">Closed</span></div>
    </div>
  </div>

  <!-- FORM SIDE -->
  <div class="form-col reveal" style="transition-delay:.15s">
    <div class="form-card">
      <div class="form-header">
        <div class="form-header-eyebrow">Send a Message</div>
        <h3>Product Enquiry &amp; Contact</h3>
        <p>We'll get back to you within 24 business hours.</p>
      </div>
      <div class="form-body">

        <?php if ($message): ?>
        <div class="alert alert-<?= $msgType ?>">
          <span class="alert-icon"><?= $msgType==='success'?'✅':'⚠️' ?></span>
          <span><?= htmlspecialchars($message) ?></span>
        </div>
        <?php endif; ?>

        <?php if ($selected_products && $msgType!=='success'): ?>
        <div class="selected-tag">🛒 <span style="opacity:.7">Selected:</span> <?= htmlspecialchars($selected_products) ?></div>
        <?php endif; ?>

        <?php if ($msgType === 'success'): ?>
        <div class="success-wrap">
          <div class="success-icon">✅</div>
          <h3 class="success-h">Message Sent!</h3>
          <p class="success-p">Our team will contact you within 24 hours. Meanwhile, browse our full product catalogue.</p>
          <div class="success-btns">
            <a href="shop.php" class="btn-solid">Browse Products &#8594;</a>
            <a href="contact.php" class="btn-outline">Send Another</a>
          </div>
        </div>

        <?php else: ?>
        <form method="POST" action="contact.php" novalidate>

          <div class="form-row">
            <div class="fg">
              <label for="name">Full Name <span class="req">*</span></label>
              <input class="fi" type="text" id="name" name="name" placeholder="e.g. John Kamau" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            </div>
            <div class="fg">
              <label for="phone">Phone Number <span class="req">*</span></label>
              <input class="fi" type="tel" id="phone" name="phone" placeholder="+254 7XX XXX XXX" required value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>
          </div>

          <div class="fg">
            <label for="email">Email Address</label>
            <input class="fi" type="email" id="email" name="email" placeholder="your@email.com" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
          </div>

          <div class="fg">
            <label for="county">County / Region</label>
            <select class="fi" id="county" name="county">
              <option value="">— Select your county —</option>
              <?php foreach(['Nairobi','Mombasa','Kisumu','Nakuru','Eldoret / Uasin Gishu','Kiambu','Machakos','Kajiado','Murang\'a','Nyeri','Meru','Embu','Kilifi','Kwale','Garissa','Mandera','Wajir','Isiolo','Marsabit','Samburu','Laikipia','Nyandarua','Kirinyaga','Tharaka-Nithi','Kitui','Makueni','Narok','Kericho','Bomet','Kakamega','Vihiga','Bungoma','Busia','Siaya','Kisii','Nyamira','Migori','Homa Bay','Nandi','Baringo','West Pokot','Elgeyo Marakwet','Trans Nzoia','Turkana','Lamu','Tana River','Taita Taveta','Other'] as $co): ?>
              <option value="<?= htmlspecialchars($co) ?>" <?= (isset($_POST['county'])&&$_POST['county']===$co)?'selected':'' ?>><?= htmlspecialchars($co) ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="fg">
            <label for="products">Product(s) of Interest</label>
            <input class="fi" type="text" id="products" name="products" placeholder="e.g. Quimitox Safe, Cattle Feed Additives" value="<?= htmlspecialchars($selected_products ?: ($_POST['products'] ?? '')) ?>">
          </div>

          <div class="fg">
            <label for="message">Your Message <span class="req">*</span></label>
            <textarea class="fi" id="message" name="message" rows="5" placeholder="Tell us about your needs — farm type, animal species, quantity, or any questions…" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
          </div>

          <button type="submit" class="form-submit">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            Send Message
          </button>

          <p class="form-note">&#128274; Your details are kept private and used only to respond to your enquiry. We typically reply within <strong>24 business hours</strong>.</p>
        </form>
        <?php endif; ?>

      </div>
    </div>
  </div>

</div>

<!-- MAP BAND -->
<div class="map-band reveal">
  <div class="map-card">
    <div class="map-detail">
      <div class="map-detail-icon">🏭</div>
      <div class="map-detail-text"><small>Our Facility</small><strong>Saku Industrial Park, Mombasa Road, Nairobi</strong></div>
    </div>
    <div class="map-div"></div>
    <div class="map-detail">
      <div class="map-detail-icon">🕐</div>
      <div class="map-detail-text"><small>Working Hours</small><strong>Mon–Fri: 8AM – 6PM · Sat: 9AM – 2PM</strong></div>
    </div>
    <div class="map-div"></div>
    <a href="https://maps.google.com/?q=Saku+Industrial+Park+Mombasa+Road+Nairobi" target="_blank" class="map-btn">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 11 22 2 13 21 11 13 3 11"/></svg>
      Get Directions
    </a>
  </div>
</div>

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
const hamBtn=document.getElementById('hamBtn'),mobWrap=document.getElementById('mobWrap'),mobBd=document.getElementById('mobBd'),mobClose=document.getElementById('mobClose');
mobWrap.style.display='none';
function openDrawer(){hamBtn.classList.add('open');mobWrap.style.display='block';requestAnimationFrame(()=>mobWrap.classList.add('open'));document.body.style.overflow='hidden'}
function closeDrawer(){hamBtn.classList.remove('open');mobWrap.classList.remove('open');document.body.style.overflow='';setTimeout(()=>{mobWrap.style.display='none'},380)}
hamBtn.addEventListener('click',openDrawer);
mobClose.addEventListener('click',closeDrawer);
mobBd.addEventListener('click',closeDrawer);
document.addEventListener('keydown',e=>{if(e.key==='Escape')closeDrawer()});
if('IntersectionObserver' in window){
  const io=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('vis')}),{threshold:0.07});
  document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
}
</script>
</body>
</html>