<?php
session_start();
include 'db_connect.php';
$loginError=""; $autoOpenLogin='false';
if($_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['admin_login_submit'])){
    $u=trim($_POST['username']); $p=trim($_POST['password']);
    $stmt=$conn->prepare("SELECT * FROM admins WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss",$u,$u); $stmt->execute(); $result=$stmt->get_result();
    if($result&&$result->num_rows===1){
        $admin=$result->fetch_assoc();
        if(password_verify($p,$admin['password'])){
            $_SESSION['admin_logged_in']=true; $_SESSION['admin_id']=$admin['id'];
            $_SESSION['role']=$admin['role']; $_SESSION['username']=$admin['username'];
            header("Location: admin_feedback.php"); exit();
        } else { $loginError="Incorrect password."; $autoOpenLogin='true'; }
    } else { $loginError="No account found."; $autoOpenLogin='true'; }
}
$products=$conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>NutriMed Enterprise Ltd | Animal Nutrition & Veterinary Pharmaceuticals — Kenya</title>
<meta name="description" content="NutriMed Enterprise Ltd supplies ISO and KEBS-certified animal nutrition and veterinary pharmaceutical products to farms, clinics and distributors across Kenya.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,500&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ── TOKENS ─────────────────────────────────────────────── */
:root{
  --pine:#12281c; --pine2:#193b28; --pine3:#234f34;
  --amber:#b9832f; --amber2:#d9a04c;
  --paper:#faf7f0; --paper2:#f0ead9;
  --ink:#141d17; --text-m:#4a564d; --text-l:#8a9689;
  --white:#ffffff;
  --sh-a:0 10px 34px rgba(185,131,47,.22);
  --sh-d:0 10px 40px rgba(10,20,14,.18);
  --r:4px; --r2:2px 18px 2px 18px;
}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:'Inter',sans-serif;background:var(--paper);color:var(--ink);line-height:1.65;overflow-x:hidden}
a{text-decoration:none;color:inherit}
img{display:block;max-width:100%}
button{font-family:inherit;cursor:pointer}
h1,h2,h3{font-family:'Fraunces',serif}
::-webkit-scrollbar{width:5px}
::-webkit-scrollbar-track{background:var(--paper)}
::-webkit-scrollbar-thumb{background:var(--pine3);border-radius:3px}
:focus-visible{outline:2px solid var(--amber);outline-offset:2px}
svg{display:block}

/* ── NAVBAR ─────────────────────────────────────────────── */
.nav{
  position:fixed;top:0;left:0;right:0;z-index:900;
  display:flex;align-items:center;justify-content:space-between;
  padding:0 56px;height:78px;background:transparent;
  transition:background .4s,box-shadow .4s,height .3s;
}
.nav.scrolled{
  background:rgba(250,247,240,.96);backdrop-filter:blur(18px);
  box-shadow:0 1px 0 rgba(20,29,23,.06),0 6px 26px rgba(20,29,23,.06);
  height:68px;
}
.nav-logo{display:flex;align-items:center;gap:12px;flex-shrink:0}
.nav-mark{
  width:40px;height:40px;border-radius:50%;flex-shrink:0;
  background:linear-gradient(150deg,var(--pine2),var(--pine));
  border:1px solid rgba(217,160,76,.4);
  display:grid;place-items:center;transition:transform .3s;
}
.nav-logo:hover .nav-mark{transform:rotate(8deg)}
.nav-mark svg{width:20px;height:20px}
.nav-logo-text{display:flex;flex-direction:column;line-height:1.1}
.nav-logo-name{font-family:'Fraunces',serif;font-size:1.22rem;font-weight:600;letter-spacing:-.01em;color:#fff;transition:color .3s}
.nav.scrolled .nav-logo-name{color:var(--pine)}
.nav-logo-name .accent{color:var(--amber2);font-style:italic;font-weight:500}
.nav.scrolled .nav-logo-name .accent{color:var(--amber)}
.nav-logo-tag{font-size:.6rem;font-weight:600;letter-spacing:.13em;text-transform:uppercase;color:rgba(255,255,255,.4);transition:color .3s;margin-top:1px}
.nav.scrolled .nav-logo-tag{color:var(--text-l)}

.nav-links{display:flex;align-items:center;gap:30px;list-style:none}
.nav-links a{font-size:.78rem;font-weight:600;letter-spacing:.07em;text-transform:uppercase;color:rgba(255,255,255,.75);position:relative;transition:color .2s}
.nav-links a::after{content:'';position:absolute;bottom:-5px;left:0;width:0;height:1.5px;background:var(--amber2);transition:width .3s}
.nav-links a:hover{color:#fff}
.nav-links a:hover::after{width:100%}
.nav.scrolled .nav-links a{color:var(--text-m)}
.nav.scrolled .nav-links a:hover{color:var(--pine)}

.nav-btns{display:flex;align-items:center;gap:10px}
.btn-ghost-sm{
  padding:9px 19px;border:1.5px solid rgba(255,255,255,.3);color:rgba(255,255,255,.85);
  border-radius:var(--r);font-size:.73rem;font-weight:600;letter-spacing:.05em;text-transform:uppercase;
  background:transparent;transition:all .25s;
}
.btn-ghost-sm:hover{border-color:#fff;color:#fff;background:rgba(255,255,255,.08)}
.nav.scrolled .btn-ghost-sm{border-color:#dcd0b8;color:var(--pine)}
.nav.scrolled .btn-ghost-sm:hover{background:var(--paper2)}
.btn-cta-sm{
  padding:10px 22px;background:var(--amber);color:#fff;border:none;border-radius:var(--r);
  font-size:.73rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;
  box-shadow:var(--sh-a);transition:all .25s;
}
.btn-cta-sm:hover{background:var(--amber2);transform:translateY(-1px);box-shadow:0 12px 30px rgba(185,131,47,.36)}

.nav-ham{display:none;flex-direction:column;gap:5px;width:42px;height:42px;padding:11px;border-radius:var(--r);border:1.5px solid rgba(255,255,255,.24);background:rgba(255,255,255,.06);transition:all .2s}
.nav-ham span{display:block;height:2px;border-radius:2px;background:#fff;transition:all .3s;transform-origin:center}
.nav-ham.open span:nth-child(1){transform:translateY(7px) rotate(45deg)}
.nav-ham.open span:nth-child(2){opacity:0;width:0}
.nav-ham.open span:nth-child(3){transform:translateY(-7px) rotate(-45deg)}
.nav.scrolled .nav-ham{border-color:rgba(20,29,23,.15);background:rgba(20,29,23,.04)}
.nav.scrolled .nav-ham span{background:var(--pine)}

/* ── MOBILE DRAWER ──────────────────────────────────────── */
.mob-wrap{display:none;position:fixed;inset:0;z-index:1800;pointer-events:none}
.mob-wrap.open{pointer-events:all}
.mob-bd{position:absolute;inset:0;background:rgba(18,40,28,.8);backdrop-filter:blur(8px);opacity:0;transition:opacity .35s}
.mob-wrap.open .mob-bd{opacity:1}
.mob-panel{
  position:absolute;top:0;right:0;bottom:0;width:min(310px,85vw);background:var(--pine);
  border-left:1px solid rgba(217,160,76,.2);transform:translateX(110%);
  transition:transform .38s cubic-bezier(.4,0,.2,1);display:flex;flex-direction:column;overflow-y:auto;
  box-shadow:-16px 0 60px rgba(0,0,0,.4);
}
.mob-wrap.open .mob-panel{transform:translateX(0)}
.mob-top{display:flex;align-items:center;justify-content:space-between;padding:22px 22px;border-bottom:1px solid rgba(255,255,255,.08);flex-shrink:0}
.mob-top-logo{display:flex;align-items:center;gap:10px}
.mob-top-mark{width:34px;height:34px;border-radius:50%;background:rgba(217,160,76,.16);border:1px solid rgba(217,160,76,.35);display:grid;place-items:center}
.mob-top-mark svg{width:17px;height:17px}
.mob-top-name{font-family:'Fraunces',serif;font-size:1.05rem;font-weight:600;color:#fff}
.mob-x{width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);color:#fff;font-size:1rem;display:grid;place-items:center;transition:background .2s}
.mob-x:hover{background:rgba(255,255,255,.14)}
.mob-tag-strip{padding:12px 22px;font-size:.63rem;font-weight:700;letter-spacing:.15em;text-transform:uppercase;color:var(--amber2);border-bottom:1px solid rgba(255,255,255,.06);flex-shrink:0}
.mob-nav{flex:1;padding:10px 12px}
.mob-nav a{display:flex;align-items:center;gap:13px;padding:12px 14px;border-radius:var(--r);color:rgba(255,255,255,.72);font-size:.9rem;font-weight:500;transition:all .2s;margin-bottom:2px}
.mob-nav a:hover{background:rgba(217,160,76,.1);color:#fff;padding-left:19px}
.mob-nav a.act{background:rgba(217,160,76,.14);color:#fff}
.mob-nav-ic{width:32px;height:32px;border-radius:8px;flex-shrink:0;background:rgba(217,160,76,.1);border:1px solid rgba(217,160,76,.22);display:grid;place-items:center}
.mob-nav-ic svg{width:16px;height:16px}
.mob-foot{padding:16px 16px 28px;border-top:1px solid rgba(255,255,255,.07);display:flex;flex-direction:column;gap:10px;flex-shrink:0}
.mob-foot a{display:block;text-align:center;padding:13px;border-radius:var(--r);font-size:.84rem;font-weight:700;transition:all .2s}
.mob-btn-main{background:var(--amber);color:#fff;box-shadow:var(--sh-a)}
.mob-btn-ghost{border:1.5px solid rgba(217,160,76,.32);color:rgba(255,255,255,.8)}
.mob-btn-ghost:hover{background:rgba(217,160,76,.1);color:#fff}

/* ── TICKER ─────────────────────────────────────────────── */
.ticker{background:var(--pine);height:40px;overflow:hidden;display:flex;align-items:center;position:relative;z-index:5;border-bottom:1px solid rgba(217,160,76,.18)}
.ticker-track{display:flex;white-space:nowrap;animation:tick 30s linear infinite}
.ticker-item{font-size:.68rem;font-weight:600;letter-spacing:.13em;text-transform:uppercase;color:rgba(255,255,255,.78);padding:0 40px;display:inline-flex;align-items:center;gap:11px}
.ticker-item::before{content:'';width:5px;height:5px;border-radius:50%;background:var(--amber2)}
@keyframes tick{0%{transform:translateX(0)}100%{transform:translateX(-50%)}}

/* ── HERO ────────────────────────────────────────────────── */
.hero{
  position:relative;min-height:100vh;display:flex;flex-direction:column;overflow:hidden;
  background:linear-gradient(160deg,rgba(18,40,28,.95) 0%,rgba(18,40,28,.6) 55%,rgba(18,40,28,.93) 100%),
    url('https://images.unsplash.com/photo-1500595046743-cd271d694d30?w=1920&q=85') center/cover no-repeat;
}
.hero::before{
  content:'';position:absolute;inset:0;z-index:1;pointer-events:none;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.03'/%3E%3C/svg%3E");
  opacity:.6;
}
.hero-space{height:78px;flex-shrink:0}
.hero-body{position:relative;z-index:5;flex:1;display:grid;grid-template-columns:1.05fr .95fr;align-items:center;gap:48px;padding:36px 80px 44px;max-width:1380px;margin:0 auto;width:100%}

.hero-eyebrow{
  display:inline-flex;align-items:center;gap:9px;padding:7px 15px 7px 12px;border-radius:20px;
  background:rgba(217,160,76,.12);border:1px solid rgba(217,160,76,.3);
  font-size:.66rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:var(--amber2);margin-bottom:22px;
  animation:fadeUp .7s .1s ease both;
}
.hero-eyebrow svg{width:13px;height:13px}
.hero-h1{font-size:clamp(2.5rem,4.6vw,3.9rem);font-weight:600;color:#fff;line-height:1.16;margin-bottom:10px;animation:fadeUp .7s .22s ease both}
.hero-h1 em{font-style:italic;font-weight:500;color:var(--amber2)}
.hero-h1 small{display:block;font-family:'Inter',sans-serif;font-size:.34em;font-weight:600;letter-spacing:.15em;text-transform:uppercase;color:rgba(255,255,255,.4);margin-bottom:12px}
.hero-rule{width:50px;height:2px;margin:20px 0 22px;background:var(--amber2);border-radius:2px;animation:fadeUp .7s .34s ease both}
.hero-desc{font-size:.98rem;color:rgba(255,255,255,.68);line-height:1.85;max-width:490px;margin-bottom:34px;animation:fadeUp .7s .44s ease both}
.hero-actions{display:flex;gap:13px;flex-wrap:wrap;animation:fadeUp .7s .56s ease both}
.btn-solid{
  display:inline-flex;align-items:center;gap:10px;padding:14px 28px;background:var(--amber);color:#fff;border:none;
  border-radius:var(--r);font-size:.85rem;font-weight:700;letter-spacing:.03em;box-shadow:var(--sh-a);transition:all .25s;
}
.btn-solid:hover{background:var(--amber2);transform:translateY(-2px);box-shadow:0 14px 34px rgba(185,131,47,.4)}
.btn-outline{
  display:inline-flex;align-items:center;gap:10px;padding:14px 28px;background:transparent;color:rgba(255,255,255,.82);
  border:1.5px solid rgba(255,255,255,.24);border-radius:var(--r);font-size:.85rem;font-weight:500;transition:all .25s;
}
.btn-outline:hover{border-color:rgba(255,255,255,.7);color:#fff;background:rgba(255,255,255,.06)}

.hero-right{animation:fadeLeft .8s .5s ease both}
.hero-img-wrap{position:relative;max-width:470px;margin:0 auto}
.hero-img-wrap>img{width:100%;height:430px;object-fit:cover;border-radius:var(--r2);box-shadow:0 30px 70px rgba(0,0,0,.48);border:1px solid rgba(255,255,255,.12)}
.hero-img-ring{position:absolute;inset:-12px -12px 12px 12px;z-index:-1;border-radius:6px 22px 6px 22px;border:1.5px solid rgba(217,160,76,.32)}
.hero-badge-top{
  position:absolute;top:-13px;right:20px;background:var(--amber);color:#fff;font-size:.62rem;font-weight:800;
  letter-spacing:.08em;text-transform:uppercase;padding:8px 17px;border-radius:20px;box-shadow:0 6px 18px rgba(185,131,47,.5);
}
.hero-badge-bot{
  position:absolute;bottom:26px;left:-22px;background:rgba(18,40,28,.94);backdrop-filter:blur(16px);
  border:1px solid rgba(217,160,76,.24);border-radius:12px;padding:13px 18px;display:flex;align-items:center;gap:12px;
  box-shadow:0 10px 32px rgba(0,0,0,.4);
}
.hero-badge-icon{width:38px;height:38px;border-radius:9px;flex-shrink:0;background:rgba(217,160,76,.15);border:1px solid rgba(217,160,76,.32);display:grid;place-items:center}
.hero-badge-icon svg{width:19px;height:19px}
.hero-badge-bot strong{display:block;color:#fff;font-size:.78rem;font-weight:700}
.hero-badge-bot span{color:rgba(255,255,255,.45);font-size:.65rem}

.hero-cert{
  position:absolute;bottom:112px;right:60px;z-index:10;background:rgba(255,255,255,.06);backdrop-filter:blur(18px);
  border:1px solid rgba(255,255,255,.12);border-radius:14px;padding:16px 20px;display:flex;align-items:center;gap:12px;
  animation:fadeLeft .9s 1.1s ease both;
}
.hero-cert-icon{width:38px;height:38px;border-radius:8px;flex-shrink:0;background:rgba(217,160,76,.18);border:1px solid rgba(217,160,76,.3);display:grid;place-items:center}
.hero-cert-icon svg{width:19px;height:19px}
.hero-cert strong{display:block;color:#fff;font-size:.8rem;font-weight:600}
.hero-cert span{color:rgba(255,255,255,.42);font-size:.68rem}

.hero-stats{position:relative;z-index:5;display:flex;background:rgba(18,40,28,.9);backdrop-filter:blur(16px);border-top:1px solid rgba(255,255,255,.07);animation:fadeUp .7s .9s ease both}
.hero-stat{flex:1;display:flex;flex-direction:column;align-items:center;justify-content:center;padding:28px 14px;border-right:1px solid rgba(255,255,255,.07);transition:background .25s;cursor:default}
.hero-stat:last-child{border-right:none}
.hero-stat:hover{background:rgba(217,160,76,.07)}
.stat-num{font-family:'Fraunces',serif;font-size:2rem;font-weight:600;color:var(--amber2);line-height:1}
.stat-lbl{font-size:.63rem;font-weight:600;letter-spacing:.11em;text-transform:uppercase;color:rgba(255,255,255,.4);margin-top:5px}

/* ── ABOUT SPLIT ─────────────────────────────────────────── */
.about{display:grid;grid-template-columns:1fr 1fr;min-height:520px;overflow:hidden}
.about-img{position:relative;overflow:hidden;background:url('https://images.unsplash.com/photo-1548550023-2bdb3c5beed7?w=1000&q=80') center/cover no-repeat}
.about-img img.parallax-img{width:100%;height:100%;object-fit:cover;transition:transform .6s ease}
.about-img:hover .parallax-img{transform:scale(1.06)}
.about-img::after{content:'';position:absolute;top:0;right:-1px;bottom:0;width:70px;background:var(--paper);clip-path:polygon(100% 0,100% 100%,0 100%);z-index:2}
.about-img-overlay{position:absolute;inset:0;background:linear-gradient(90deg,rgba(18,40,28,.32),rgba(18,40,28,.05) 70%,transparent)}
.about-img-badge{
  position:absolute;bottom:36px;left:30px;z-index:3;background:rgba(18,40,28,.92);backdrop-filter:blur(14px);
  border:1px solid rgba(217,160,76,.28);border-radius:12px;padding:16px 22px;display:flex;align-items:center;gap:14px;
  box-shadow:0 8px 28px rgba(0,0,0,.3);
}
.about-badge-num{font-family:'Fraunces',serif;font-size:2.2rem;font-weight:600;color:var(--amber2);line-height:1}
.about-badge-txt{font-size:.72rem;color:rgba(255,255,255,.6)}
.about-badge-txt strong{display:block;color:#fff;font-size:.82rem;margin-bottom:2px}
.about-content{background:var(--paper);padding:72px 60px;display:flex;flex-direction:column;justify-content:center}
.about-content p{font-size:.95rem;color:var(--text-m);line-height:1.9;margin-bottom:26px}
.pills{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:30px}
.pill{display:inline-flex;align-items:center;gap:6px;padding:7px 15px;border-radius:20px;background:var(--paper2);border:1px solid #e3d8bf;font-size:.72rem;font-weight:700;color:var(--pine2);letter-spacing:.03em}
.pill svg{width:11px;height:11px;color:var(--amber)}

/* ── SECTION SHARED LABELS ───────────────────────────────── */
.sec-label{display:inline-flex;align-items:center;gap:10px;font-size:.65rem;font-weight:700;letter-spacing:.19em;text-transform:uppercase;color:var(--amber);margin-bottom:14px}
.sec-label::before{content:'';width:26px;height:2px;background:var(--amber)}
.sec-h2{font-size:clamp(1.8rem,2.8vw,2.6rem);font-weight:600;color:var(--ink);line-height:1.22}
.sec-h2 em{font-style:italic;font-weight:500;color:var(--pine2)}

/* ── FEATURES ────────────────────────────────────────────── */
.features{padding:100px 60px;background:var(--paper2);position:relative;overflow:hidden}
.features::before{content:'';position:absolute;top:-100px;right:-60px;width:480px;height:480px;border-radius:50%;background:radial-gradient(circle,rgba(185,131,47,.08) 0%,transparent 70%);pointer-events:none}
.features-head{text-align:center;margin-bottom:52px}
.features-head p{font-size:.93rem;color:var(--text-m);margin-top:10px;max-width:520px;margin-left:auto;margin-right:auto}
.feat-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;max-width:1100px;margin:0 auto}
.feat-card{background:#fff;border-radius:14px;border:1px solid rgba(185,131,47,.12);overflow:hidden;transition:all .35s cubic-bezier(.2,.7,.3,1);box-shadow:0 2px 20px rgba(20,29,23,.05);position:relative}
.feat-card:hover{transform:translateY(-8px);box-shadow:0 20px 46px rgba(20,29,23,.12);border-color:rgba(185,131,47,.3)}
.feat-card-img{height:190px;overflow:hidden;position:relative}
.feat-card-img::after{content:'';position:absolute;inset:0;background:linear-gradient(180deg,transparent 40%,rgba(18,40,28,.35));opacity:0;transition:opacity .35s}
.feat-card:hover .feat-card-img::after{opacity:1}
.feat-card-img img{width:100%;height:100%;object-fit:cover;transition:transform .6s ease}
.feat-card:hover .feat-card-img img{transform:scale(1.08)}
.feat-body{padding:26px 28px 30px}
.feat-icon{width:44px;height:44px;border-radius:10px;margin-bottom:16px;background:var(--pine);display:grid;place-items:center;transition:background .3s}
.feat-icon svg{width:21px;height:21px;color:var(--amber2)}
.feat-card:hover .feat-icon{background:var(--amber)}
.feat-card:hover .feat-icon svg{color:#fff}
.feat-body h3{font-size:1.05rem;font-weight:600;color:var(--ink);margin-bottom:9px}
.feat-body p{font-size:.83rem;color:var(--text-m);line-height:1.8}

/* ── PRODUCTS (sliding rail) ─────────────────────────────── */
.products-sec{padding:100px 0 100px;background:#fff}
.products-inner{padding:0 60px}
.products-head{text-align:center;margin-bottom:38px}
.products-head p{font-size:.93rem;color:var(--text-m);margin-top:10px}
.filter-row{display:flex;justify-content:center;flex-wrap:wrap;gap:8px;margin-bottom:36px}
.flt{padding:9px 22px;border-radius:20px;border:1.5px solid #e3ddcd;background:#fff;color:var(--text-m);font-family:'Inter',sans-serif;font-size:.74rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;transition:all .2s}
.flt:hover,.flt.active{background:var(--pine);border-color:var(--pine);color:#fff}
.product-rail-wrap{position:relative;padding:0 60px}
.product-rail{
  display:flex;gap:22px;overflow-x:auto;scroll-snap-type:x proximity;padding:6px 0 20px;
  scrollbar-width:none;
}
.product-rail::-webkit-scrollbar{display:none}
.product-card{
  flex:0 0 275px;scroll-snap-align:start;background:#fff;border-radius:14px;border:1px solid #ece4d1;overflow:hidden;
  transition:all .3s;position:relative;box-shadow:0 2px 16px rgba(20,29,23,.05);
}
.product-card:hover{transform:translateY(-6px);box-shadow:0 16px 38px rgba(20,29,23,.12);border-color:#dfd0ac}
.product-card-img{height:210px;overflow:hidden;background:var(--paper2);display:grid;place-items:center;padding:16px}
.product-card-img img{max-height:100%;width:100%;object-fit:contain;transition:transform .4s ease}
.product-card:hover .product-card-img img{transform:scale(1.06)}
.product-card-body{padding:20px 22px 24px}
.product-card-body h3{font-size:.93rem;font-weight:700;color:var(--ink);margin-bottom:6px}
.product-card-body p{font-size:.8rem;color:var(--text-m);line-height:1.65;margin-bottom:12px}
.product-price{font-family:'Fraunces',serif;font-size:1.1rem;font-weight:600;color:var(--pine2);margin-bottom:14px}
.product-cta{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;background:var(--pine);color:#fff;border-radius:var(--r);font-size:.76rem;font-weight:700;letter-spacing:.03em;transition:background .2s}
.product-cta:hover{background:var(--amber)}
.prod-badge{position:absolute;top:14px;left:14px;padding:5px 12px;border-radius:3px;font-size:.62rem;font-weight:800;letter-spacing:.07em;text-transform:uppercase;color:#fff;z-index:2}
.badge-new{background:var(--pine2)}
.badge-sale{background:#a6482f}
.rail-nav{position:absolute;top:50%;transform:translateY(-50%);width:44px;height:44px;border-radius:50%;background:#fff;border:1px solid #e3ddcd;box-shadow:0 6px 20px rgba(20,29,23,.14);display:grid;place-items:center;z-index:4;transition:all .2s}
.rail-nav:hover{background:var(--pine);border-color:var(--pine)}
.rail-nav:hover svg{stroke:#fff}
.rail-nav svg{width:16px;height:16px;stroke:var(--ink);transition:stroke .2s}
.rail-prev{left:14px}
.rail-next{right:14px}
@media(min-width:769px){.rail-prev{left:24px}.rail-next{right:24px}}

/* ── WHY NUTRIMED ────────────────────────────────────────── */
.why{
  padding:100px 60px;position:relative;overflow:hidden;
  background:linear-gradient(rgba(18,40,28,.92),rgba(18,40,28,.96)),url('https://images.unsplash.com/photo-1574943320219-553eb213f72d?w=1600&q=75') center/cover no-repeat;
}
.why::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,transparent,var(--amber2),transparent)}
.why-head{text-align:center;margin-bottom:54px}
.why-head .sec-label{color:var(--amber2);justify-content:center}
.why-head .sec-h2{color:#fff}
.why-head .sec-h2 em{color:var(--amber2)}
.why-sub{font-size:.93rem;color:rgba(255,255,255,.42);margin-top:10px}
.why-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;max-width:1080px;margin:0 auto}
.why-card{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:14px;padding:36px 28px;transition:all .3s}
.why-card:hover{background:rgba(217,160,76,.08);border-color:rgba(217,160,76,.28);transform:translateY(-5px)}
.why-icon{width:50px;height:50px;border-radius:12px;margin-bottom:20px;background:rgba(217,160,76,.14);border:1px solid rgba(217,160,76,.3);display:grid;place-items:center}
.why-icon svg{width:23px;height:23px;color:var(--amber2)}
.why-card h3{font-size:1.02rem;font-weight:600;color:#fff;margin-bottom:11px}
.why-card p{font-size:.84rem;color:rgba(255,255,255,.5);line-height:1.85}

/* ── TESTIMONIALS (carousel) ─────────────────────────────── */
.testi{
  padding:100px 60px;
  background:linear-gradient(rgba(250,247,240,.97),rgba(240,234,217,.98)),url('https://images.unsplash.com/photo-1516467508483-a7212febe31a?w=1400&q=65') center/cover;
}
.testi-head{text-align:center;margin-bottom:46px}
.testi-head .sec-h2 em{color:var(--pine2)}
.testi-head p{font-size:.93rem;color:var(--text-m);margin-top:10px}
.testi-viewport{max-width:760px;margin:0 auto;overflow:hidden}
.testi-track{display:flex;transition:transform .5s cubic-bezier(.4,0,.2,1)}
.testi-slide{flex:0 0 100%;padding:6px}
.testi-card{background:#fff;border-radius:16px;border:1px solid #ece4d1;padding:44px 46px;box-shadow:0 4px 26px rgba(20,29,23,.06);text-align:center}
.testi-q{font-family:'Fraunces',serif;font-style:italic;font-size:1.18rem;font-weight:500;color:var(--ink);line-height:1.7;margin-bottom:26px}
.testi-author{display:flex;align-items:center;justify-content:center;gap:12px}
.testi-av{width:42px;height:42px;border-radius:50%;background:var(--pine);display:grid;place-items:center;font-size:1.05rem;color:#fff;font-weight:600;font-family:'Fraunces',serif}
.testi-info{text-align:left}
.testi-info strong{display:block;font-size:.85rem;font-weight:700;color:var(--ink)}
.testi-info span{font-size:.73rem;color:var(--text-l)}
.testi-dots{display:flex;justify-content:center;gap:8px;margin-top:26px}
.testi-dot{width:8px;height:8px;border-radius:50%;background:#dcd0b0;border:none;transition:all .25s;padding:0}
.testi-dot.active{background:var(--amber);width:22px;border-radius:4px}

/* ── CONTACT SPLIT ───────────────────────────────────────── */
.contact-sec{display:grid;grid-template-columns:1fr 1fr;min-height:480px;overflow:hidden}
.contact-img{position:relative;background:url('https://images.unsplash.com/photo-1586771107445-d3ca888129ce?w=900&q=80') center/cover no-repeat}
.contact-img::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(18,40,28,.74),rgba(18,40,28,.4))}
.contact-img-inner{position:relative;z-index:2;padding:56px 48px;display:flex;flex-direction:column;justify-content:flex-end;height:100%}
.contact-img-inner h3{font-size:2rem;font-weight:600;color:#fff;margin-bottom:12px}
.contact-img-inner p{font-size:.9rem;color:rgba(255,255,255,.62);line-height:1.75}
.contact-form{background:var(--pine);padding:56px 48px;display:flex;flex-direction:column;justify-content:center}
.contact-form .sec-label{color:var(--amber2)}
.contact-form .sec-h2{color:#fff}
.contact-form .sec-h2 em{color:var(--amber2)}
.contact-items{margin-top:26px;display:flex;flex-direction:column;gap:14px}
.c-item{display:flex;align-items:center;gap:14px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);border-radius:10px;padding:16px 20px;transition:all .25s}
.c-item:hover{background:rgba(217,160,76,.08);border-color:rgba(217,160,76,.24)}
.c-icon{width:38px;height:38px;border-radius:8px;flex-shrink:0;background:rgba(217,160,76,.14);border:1px solid rgba(217,160,76,.3);display:grid;place-items:center}
.c-icon svg{width:17px;height:17px;color:var(--amber2)}
.c-txt small{display:block;font-size:.61rem;font-weight:700;letter-spacing:.11em;text-transform:uppercase;color:rgba(255,255,255,.32);margin-bottom:2px}
.c-txt span{font-size:.86rem;color:rgba(255,255,255,.82);font-weight:500}

/* ── FOOTER ──────────────────────────────────────────────── */
footer{background:var(--ink);border-top:1px solid rgba(255,255,255,.06);padding:26px 60px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px}
.foot-left{display:flex;align-items:center;gap:10px}
.foot-mark{width:28px;height:28px;border-radius:50%;background:rgba(217,160,76,.16);display:grid;place-items:center}
.foot-mark svg{width:14px;height:14px;color:rgba(217,160,76,.65)}
.foot-brand{font-family:'Fraunces',serif;font-size:.92rem;color:rgba(255,255,255,.4)}
.foot-brand em{font-style:italic;color:rgba(217,160,76,.6)}
footer p{font-size:.72rem;color:rgba(255,255,255,.24)}
.foot-links{display:flex;gap:20px}
.foot-links a{font-size:.7rem;color:rgba(255,255,255,.3);transition:color .2s}
.foot-links a:hover{color:var(--amber2)}

/* WhatsApp */
.wa{position:fixed;bottom:24px;right:24px;z-index:990;width:52px;height:52px;border-radius:50%;background:#25D366;color:#fff;display:grid;place-items:center;box-shadow:0 4px 20px rgba(37,211,102,.45);animation:waPulse 2.6s infinite;transition:transform .2s}
.wa svg{width:24px;height:24px}
.wa:hover{transform:scale(1.1)}
@keyframes waPulse{0%{box-shadow:0 0 0 0 rgba(37,211,102,.6)}70%{box-shadow:0 0 0 18px rgba(37,211,102,0)}100%{box-shadow:0 0 0 0 rgba(37,211,102,0)}}

/* ── ADMIN PANEL ─────────────────────────────────────────── */
.lp-wrap{position:fixed;inset:0;z-index:2500;pointer-events:none}
.lp-wrap.open{pointer-events:all}
.lp-bd{position:absolute;inset:0;background:rgba(18,40,28,.82);backdrop-filter:blur(8px);opacity:0;transition:opacity .35s}
.lp-wrap.open .lp-bd{opacity:1}
.lp-box{position:absolute;top:0;right:0;bottom:0;width:100%;max-width:440px;background:linear-gradient(170deg,var(--pine) 0%,#0d2118 100%);border-left:1px solid rgba(217,160,76,.2);transform:translateX(110%);transition:transform .4s cubic-bezier(.4,0,.2,1);display:flex;flex-direction:column;overflow-y:auto;box-shadow:-20px 0 60px rgba(0,0,0,.5)}
.lp-wrap.open .lp-box{transform:translateX(0)}
.lp-top{display:flex;align-items:center;justify-content:space-between;padding:26px 32px 20px;border-bottom:1px solid rgba(255,255,255,.07);flex-shrink:0}
.lp-brand2{display:flex;align-items:center;gap:10px}
.lp-brand-mark{width:30px;height:30px;border-radius:50%;background:rgba(217,160,76,.16);display:grid;place-items:center}
.lp-brand-mark svg{width:15px;height:15px;color:var(--amber2)}
.lp-brand-nm{font-family:'Fraunces',serif;font-size:1rem;color:#fff}
.lp-brand-nm em{font-style:italic;color:var(--amber2)}
.lp-x-btn{width:32px;height:32px;border-radius:7px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);color:rgba(255,255,255,.6);font-size:.9rem;display:grid;place-items:center;transition:all .2s}
.lp-x-btn:hover{background:rgba(255,255,255,.12);color:#fff}
.lp-main{padding:38px 32px;flex:1}
.lp-eyebrow2{font-size:.63rem;font-weight:700;letter-spacing:.17em;text-transform:uppercase;color:var(--amber2);margin-bottom:6px;display:flex;align-items:center;gap:6px}
.lp-eyebrow2::before{content:'';width:20px;height:1.5px;background:var(--amber2)}
.lp-title{font-size:2rem;font-weight:600;color:#fff;margin-bottom:6px}
.lp-sub{font-size:.8rem;color:rgba(255,255,255,.4);margin-bottom:32px}
.lp-err{display:flex;gap:10px;padding:12px 16px;border-radius:8px;margin-bottom:20px;background:rgba(166,72,47,.16);border:1px solid rgba(166,72,47,.35);font-size:.78rem;color:#f0b6a4;line-height:1.5}
.lp-fg{margin-bottom:18px}
.lp-lbl{display:block;font-size:.63rem;font-weight:700;letter-spacing:.11em;text-transform:uppercase;color:rgba(255,255,255,.4);margin-bottom:7px}
.lp-inp{width:100%;padding:12px 16px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.12);border-radius:8px;font-family:'Inter',sans-serif;font-size:.86rem;color:#fff;outline:none;transition:all .2s}
.lp-inp:focus{border-color:var(--amber2);box-shadow:0 0 0 3px rgba(217,160,76,.14)}
.lp-inp::placeholder{color:rgba(255,255,255,.2)}
.lp-pw{position:relative}
.lp-eye{position:absolute;right:14px;top:50%;transform:translateY(-50%);background:none;border:none;color:rgba(255,255,255,.35);padding:0;transition:color .2s;display:grid;place-items:center}
.lp-eye:hover{color:rgba(255,255,255,.7)}
.lp-eye svg{width:17px;height:17px}
.lp-submit{width:100%;padding:13px;margin-top:8px;background:var(--amber);color:#fff;border:none;border-radius:8px;font-family:'Inter',sans-serif;font-size:.88rem;font-weight:700;letter-spacing:.03em;transition:all .25s;box-shadow:var(--sh-a)}
.lp-submit:hover{background:var(--amber2);transform:translateY(-1px);box-shadow:0 10px 28px rgba(185,131,47,.45)}
.lp-sep{display:flex;align-items:center;gap:12px;margin:20px 0;font-size:.67rem;color:rgba(255,255,255,.2)}
.lp-sep::before,.lp-sep::after{content:'';flex:1;height:1px;background:rgba(255,255,255,.08)}
.lp-back{display:block;text-align:center;padding:12px;border:1px solid rgba(255,255,255,.1);border-radius:8px;color:rgba(255,255,255,.48);font-size:.82rem;transition:all .2s}
.lp-back:hover{border-color:rgba(255,255,255,.25);color:#fff;background:rgba(255,255,255,.04)}
.lp-foot3{padding:18px 32px 28px;border-top:1px solid rgba(255,255,255,.06);font-size:.68rem;color:rgba(255,255,255,.22);text-align:center;flex-shrink:0}
.lp-foot3 em{font-style:italic;color:rgba(217,160,76,.6)}

/* ── SCROLL REVEAL ───────────────────────────────────────── */
.reveal{opacity:0;transform:translateY(28px);transition:opacity .85s ease,transform .85s ease}
.reveal.vis{opacity:1;transform:translateY(0)}

@keyframes fadeUp{from{opacity:0;transform:translateY(22px)}to{opacity:1;transform:translateY(0)}}
@keyframes fadeLeft{from{opacity:0;transform:translateX(22px)}to{opacity:1;transform:translateX(0)}}

@media (prefers-reduced-motion: reduce){
  .reveal{opacity:1;transform:none;transition:none}
  .hero-eyebrow,.hero-h1,.hero-rule,.hero-desc,.hero-actions,.hero-right,.hero-cert,.hero-stats{animation:none;opacity:1}
  .ticker-track{animation:none}
}

/* ── RESPONSIVE ──────────────────────────────────────────── */
@media(max-width:1024px){
  .hero-body{padding:28px 36px}
  .feat-grid,.why-grid{grid-template-columns:1fr 1fr}
  .about,.contact-sec{grid-template-columns:1fr}
  .about-img{height:360px}
  .about-img::after{display:none}
  .contact-img{height:320px}
}
@media(max-width:768px){
  .nav{padding:0 18px}
  .nav-links,.nav-btns{display:none}
  .nav-ham{display:flex}
  .hero-body{grid-template-columns:1fr;padding:22px 22px 28px;gap:28px}
  .hero-right,.hero-cert{display:none}
  .hero-stats{flex-wrap:wrap}
  .hero-stat{flex:1 1 50%;border-bottom:1px solid rgba(255,255,255,.07)}
  .about-content{padding:44px 26px}
  .features,.why,.testi{padding:64px 22px}
  .products-inner,.product-rail-wrap{padding:0 22px}
  .contact-form{padding:38px 22px}
  .feat-grid,.why-grid{grid-template-columns:1fr}
  footer{flex-direction:column;text-align:center;padding:22px 22px}
  .foot-links{justify-content:center}
  .lp-box{max-width:100%}
  .nav-logo-text{display:none}
  .rail-nav{display:none}
  .testi-card{padding:34px 26px}
}
@media(max-width:480px){
  .hero-stat{flex:1 1 100%}
  .hero-h1{font-size:2.3rem}
  .product-card{flex-basis:240px}
  .filter-row{gap:6px}
}
</style>
</head>
<body>

<!-- Inline icon sprite (referenced via <use>) -->
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
<defs>
<symbol id="ic-leaf" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 21c8 0 14-6 14-14a12 12 0 0 0-9 3c-4 4-5 8-5 11z"/><path d="M9 15c2-2 4-3 6-3"/></symbol>
<symbol id="ic-flask" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h6M10 3v6l-5.5 9a1.6 1.6 0 0 0 1.4 2.4h12.2a1.6 1.6 0 0 0 1.4-2.4L14 9V3"/><path d="M7.5 15h9"/></symbol>
<symbol id="ic-truck" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 7h11v10H2z"/><path d="M13 10h4l4 3.5V17h-8z"/><circle cx="6.5" cy="18.5" r="1.6"/><circle cx="17" cy="18.5" r="1.6"/></symbol>
<symbol id="ic-micro" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M9 3h3v6a3 3 0 0 1-3 3 3 3 0 0 1-3-3V6a3 3 0 0 1 3-3z"/><path d="M6 12a6 6 0 0 0 6 6 6 6 0 0 0 6-6"/><path d="M12 18v3M9 21h6"/></symbol>
<symbol id="ic-factory" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21V11l5 3v-3l5 3V8l6 3v10z"/><path d="M3 21h18"/></symbol>
<symbol id="ic-handshake" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12l4-4 4 3 3-3 3 3 4-4 2 2-6 8-4-2-4 2-6-5z"/></symbol>
<symbol id="ic-pin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-6.6 7-12a7 7 0 0 0-14 0c0 5.4 7 12 7 12z"/><circle cx="12" cy="9" r="2.4"/></symbol>
<symbol id="ic-phone" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></symbol>
<symbol id="ic-mail" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 5h18v14H3z"/><path d="M3 6l9 7 9-7"/></symbol>
<symbol id="ic-shield" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l7 3v6c0 5-3 8-7 9-4-1-7-4-7-9V6z"/><path d="M9 12l2 2 4-4"/></symbol>
<symbol id="ic-award" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="5"/><path d="M8.5 12.5L7 21l5-2 5 2-1.5-8.5"/></symbol>
<symbol id="ic-arrow" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8h10M9 4l4 4-4 4"/></symbol>
<symbol id="ic-chevl" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 3L5 8l5 5"/></symbol>
<symbol id="ic-chevr" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 3l5 5-5 5"/></symbol>
<symbol id="ic-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></symbol>
<symbol id="ic-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18"/><path d="M10.6 5.2A10.7 10.7 0 0 1 12 5c6.5 0 10 7 10 7a15.6 15.6 0 0 1-3.2 4.1M6.5 6.7C4 8.4 2 12 2 12s3.5 7 10 7a10 10 0 0 0 4.2-.9"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></symbol>
<symbol id="ic-x" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6l12 12M18 6L6 18"/></symbol>
<symbol id="ic-whatsapp" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15L2 22l5.2-1.4A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3.1.8.8-3-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1-.2.2-.7.8-.8 1-.2.2-.3.2-.5.1a6.7 6.7 0 0 1-2-1.2 7.5 7.5 0 0 1-1.4-1.7c-.1-.2 0-.4.1-.5l.4-.4.3-.4a.5.5 0 0 0 0-.5c-.1-.1-.6-1.4-.8-1.9-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2c0 1.3.9 2.6 1 2.7.1.2 1.8 2.8 4.5 3.9.6.3 1.1.4 1.5.5.6.2 1.2.2 1.6.1.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.1-1.2-.1-.1-.2-.2-.4-.3z"/></symbol>
</defs>
</svg>

<!-- ═══ NAVBAR ═══ -->
<nav class="nav" id="mainNav">
  <a href="index.php" class="nav-logo">
    <div class="nav-mark"><svg><use href="#ic-leaf"/></svg></div>
    <div class="nav-logo-text">
      <span class="nav-logo-name">NutriMed <span class="accent">Enterprise</span></span>
      <span class="nav-logo-tag">Animal Nutrition &amp; Veterinary Pharma</span>
    </div>
  </a>

  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="shop.php">Products</a></li>
    <li><a href="feedback.php">Feedback</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>

  <div class="nav-btns">
    <?php if(isset($_SESSION['admin_logged_in'])&&$_SESSION['admin_logged_in']): ?>
      <a href="admin_feedback.php" class="btn-cta-sm">Dashboard <svg style="width:12px;height:12px"><use href="#ic-arrow"/></svg></a>
    <?php else: ?>
      <button class="btn-ghost-sm" id="openLogin">Staff Login</button>
      <a href="shop.php" class="btn-cta-sm">Browse Products</a>
    <?php endif; ?>
  </div>

  <button class="nav-ham" id="hamBtn" aria-label="Open menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<!-- ═══ MOBILE DRAWER ═══ -->
<div class="mob-wrap" id="mobWrap">
  <div class="mob-bd" id="mobBd"></div>
  <div class="mob-panel">
    <div class="mob-top">
      <div class="mob-top-logo">
        <div class="mob-top-mark"><svg><use href="#ic-leaf"/></svg></div>
        <div class="mob-top-name">NutriMed</div>
      </div>
      <button class="mob-x" id="mobClose" aria-label="Close menu"><svg style="width:16px;height:16px"><use href="#ic-x"/></svg></button>
    </div>
    <div class="mob-tag-strip">Animal Nutrition &amp; Veterinary Pharma</div>
    <nav class="mob-nav">
      <a href="index.php" class="act"><span class="mob-nav-ic"><svg><use href="#ic-leaf"/></svg></span> Home</a>
      <a href="about.php"><span class="mob-nav-ic"><svg><use href="#ic-shield"/></svg></span> About Us</a>
      <a href="shop.php"><span class="mob-nav-ic"><svg><use href="#ic-flask"/></svg></span> Products</a>
      <a href="feedback.php"><span class="mob-nav-ic"><svg><use href="#ic-handshake"/></svg></span> Feedback</a>
      <a href="contact.php"><span class="mob-nav-ic"><svg><use href="#ic-pin"/></svg></span> Contact</a>
    </nav>
    <div class="mob-foot">
      <a href="shop.php" class="mob-btn-main">Browse Products</a>
      <?php if(isset($_SESSION['admin_logged_in'])&&$_SESSION['admin_logged_in']): ?>
        <a href="admin_feedback.php" class="mob-btn-ghost">Admin Dashboard</a>
      <?php else: ?>
        <a href="#" class="mob-btn-ghost" id="mobOpenLogin">Staff Login</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ═══ TICKER ═══ -->
<div class="ticker" style="margin-top:78px">
  <div class="ticker-track">
    <span class="ticker-item">ISO 9001 Certified</span>
    <span class="ticker-item">KEBS Approved</span>
    <span class="ticker-item">GMP Manufacturing</span>
    <span class="ticker-item">WHO-Aligned Standards</span>
    <span class="ticker-item">Serving All 47 Counties</span>
    <span class="ticker-item">Manufactured in Kenya</span>
    <span class="ticker-item">ISO 9001 Certified</span>
    <span class="ticker-item">KEBS Approved</span>
    <span class="ticker-item">GMP Manufacturing</span>
    <span class="ticker-item">WHO-Aligned Standards</span>
    <span class="ticker-item">Serving All 47 Counties</span>
    <span class="ticker-item">Manufactured in Kenya</span>
  </div>
</div>

<!-- ═══ HERO ═══ -->
<section class="hero" style="margin-top:-40px">
  <div class="hero-space"></div>
  <div class="hero-body">
    <div class="hero-left">
      <div class="hero-eyebrow"><svg><use href="#ic-shield"/></svg>Kenya's Trusted Veterinary Partner</div>
      <h1 class="hero-h1">
        <small>Animal Nutrition &amp; Pharmaceuticals</small>
        Healthier livestock, built on <em>science</em>
      </h1>
      <div class="hero-rule"></div>
      <p class="hero-desc">NutriMed formulates and supplies certified feed premixes and veterinary medicines for farms, clinics and distributors across Kenya — every batch tested before it leaves our facility.</p>
      <div class="hero-actions">
        <a href="shop.php" class="btn-solid">Browse Products <svg style="width:14px;height:14px;color:#fff"><use href="#ic-arrow"/></svg></a>
        <a href="about.php" class="btn-outline">Our Story</a>
      </div>
    </div>

    <div class="hero-right">
      <div class="hero-img-wrap">
        <span class="hero-badge-top">Premium Quality</span>
        <img src="https://images.unsplash.com/photo-1500595046743-cd271d694d30?w=900&q=85" alt="Healthy cattle on a Kenyan farm">
        <div class="hero-img-ring"></div>
        <div class="hero-badge-bot">
          <div class="hero-badge-icon"><svg><use href="#ic-leaf"/></svg></div>
          <div><strong>Certified Formulations</strong><span>ISO · KEBS · GMP · WHO</span></div>
        </div>
      </div>
    </div>
  </div>

  <div class="hero-cert">
    <div class="hero-cert-icon"><svg><use href="#ic-award"/></svg></div>
    <div><strong>ISO &amp; KEBS Certified</strong><span>GMP &amp; WHO Compliant</span></div>
  </div>

  <div class="hero-stats">
    <div class="hero-stat"><span class="stat-num" data-count="5000" data-suffix="+">0</span><span class="stat-lbl">Farms &amp; Clinics Served</span></div>
    <div class="hero-stat"><span class="stat-num" data-count="20" data-suffix="+">0</span><span class="stat-lbl">Nutrition Products</span></div>
    <div class="hero-stat"><span class="stat-num" data-count="10" data-suffix="+">0</span><span class="stat-lbl">Distribution Partners</span></div>
    <div class="hero-stat"><span class="stat-num" data-count="100" data-suffix="%">0</span><span class="stat-lbl">Batch-Tested Stock</span></div>
  </div>
</section>

<!-- ═══ ABOUT ═══ -->
<div class="about reveal">
  <div class="about-img">
    <img class="parallax-img" src="https://images.unsplash.com/photo-1548550023-2bdb3c5beed7?w=1000&q=80" alt="NutriMed production facility">
    <div class="about-img-overlay"></div>
    <div class="about-img-badge">
      <div class="about-badge-num">10+</div>
      <div class="about-badge-txt"><strong>Years of Operation</strong>Serving Kenya's agricultural sector</div>
    </div>
  </div>
  <div class="about-content">
    <div class="sec-label">About NutriMed</div>
    <h2 class="sec-h2">Formulated for <em>Kenyan</em> livestock conditions</h2>
    <p>NutriMed Enterprise Ltd supplies certified animal nutrition and veterinary pharmaceutical products from our GMP facility on Mombasa Road. We work directly with farms, clinics and regional distributors to keep livestock healthier and more productive, from smallholder herds to institutional operations.</p>
    <div class="pills">
      <span class="pill"><svg><use href="#ic-shield"/></svg>ISO Certified</span>
      <span class="pill"><svg><use href="#ic-shield"/></svg>KEBS Approved</span>
      <span class="pill"><svg><use href="#ic-shield"/></svg>GMP Standards</span>
      <span class="pill"><svg><use href="#ic-shield"/></svg>WHO Compliant</span>
      <span class="pill"><svg><use href="#ic-shield"/></svg>Made in Kenya</span>
    </div>
    <a href="about.php" class="btn-solid" style="font-size:.8rem;padding:12px 26px;align-self:flex-start">Read Our Story <svg style="width:13px;height:13px;color:#fff"><use href="#ic-arrow"/></svg></a>
  </div>
</div>

<!-- ═══ FEATURES ═══ -->
<section class="features reveal">
  <div class="features-head">
    <div class="sec-label" style="justify-content:center">What We Offer</div>
    <h2 class="sec-h2" style="text-align:center">Three ways we support <em>animal health</em></h2>
    <p>From formulation to farm gate — every part of the supply chain, covered.</p>
  </div>
  <div class="feat-grid">
    <div class="feat-card">
      <div class="feat-card-img"><img src="https://images.unsplash.com/photo-1628771065518-0d82f1938462?w=600&q=75" alt="Feed premixes and supplements"></div>
      <div class="feat-body">
        <div class="feat-icon"><svg><use href="#ic-leaf"/></svg></div>
        <h3>Animal Nutrition</h3>
        <p>Feed premixes and supplements formulated to improve growth rates, feed conversion and overall herd condition.</p>
      </div>
    </div>
    <div class="feat-card">
      <div class="feat-card-img"><img src="https://images.unsplash.com/photo-1576671081837-49000212a370?w=600&q=75" alt="Veterinary pharmaceuticals"></div>
      <div class="feat-body">
        <div class="feat-icon"><svg><use href="#ic-flask"/></svg></div>
        <h3>Veterinary Pharmaceuticals</h3>
        <p>GMP-certified treatment and prevention medicines for cattle, poultry, and other livestock species.</p>
      </div>
    </div>
    <div class="feat-card">
      <div class="feat-card-img"><img src="https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=600&q=75" alt="Distribution network across Kenya"></div>
      <div class="feat-body">
        <div class="feat-icon"><svg><use href="#ic-truck"/></svg></div>
        <h3>Countrywide Distribution</h3>
        <p>A supply chain reaching all 47 counties, so agro-vets and clinics get consistent, timely stock.</p>
      </div>
    </div>
  </div>
</section>

<!-- ═══ PRODUCTS ═══ -->
<section class="products-sec reveal">
  <div class="products-inner">
    <div class="products-head">
      <div class="sec-label" style="justify-content:center">Our Catalogue</div>
      <h2 class="sec-h2" style="text-align:center">Animal nutrition <em>products</em></h2>
      <p>A working list of what's currently in stock — updated as new formulations ship.</p>
    </div>
    <div class="filter-row">
      <button class="flt active" onclick="filterProd('all',this)">All Products</button>
      <button class="flt" onclick="filterProd('new',this)">New Arrivals</button>
      <button class="flt" onclick="filterProd('sale',this)">On Sale</button>
    </div>
  </div>
  <div class="product-rail-wrap">
    <button class="rail-nav rail-prev" id="railPrev" aria-label="Scroll products left"><svg><use href="#ic-chevl"/></svg></button>
    <button class="rail-nav rail-next" id="railNext" aria-label="Scroll products right"><svg><use href="#ic-chevr"/></svg></button>
    <div class="product-rail" id="productRail">
      <?php if($products&&$products->num_rows>0):while($row=$products->fetch_assoc()): ?>
      <div class="product-card <?=$row['offer_price']?'sale':'new'?>">
        <span class="prod-badge <?=$row['offer_price']?'badge-sale':'badge-new'?>"><?=$row['offer_price']?'SALE':'NEW'?></span>
        <div class="product-card-img">
          <img src="<?=$row['image']?htmlspecialchars($row['image']):'placeholder.jpg'?>" alt="<?=htmlspecialchars($row['name'])?>">
        </div>
        <div class="product-card-body">
          <h3><?=htmlspecialchars($row['name'])?></h3>
          <p><?=htmlspecialchars($row['description'])?></p>
          <div class="product-price">KES <?=number_format($row['offer_price']?:$row['price'],2)?></div>
          <a href="shop.php?id=<?=(int)$row['id']?>" class="product-cta">View Product <svg style="width:11px;height:11px;color:#fff"><use href="#ic-arrow"/></svg></a>
        </div>
      </div>
      <?php endwhile;else: ?>
      <p style="padding:48px 20px;color:var(--text-m)">No products found.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ═══ WHY NUTRIMED ═══ -->
<section class="why reveal">
  <div class="why-head">
    <div class="sec-label" style="justify-content:center">Why NutriMed</div>
    <h2 class="sec-h2">Built on <em>science</em>, backed by paperwork</h2>
    <p class="why-sub">The three things veterinarians and farm managers tell us matter most.</p>
  </div>
  <div class="why-grid">
    <div class="why-card">
      <div class="why-icon"><svg><use href="#ic-micro"/></svg></div>
      <h3>Tested Formulations</h3>
      <p>Every formulation is developed with veterinary scientists and checked against quality standards before it reaches the market.</p>
    </div>
    <div class="why-card">
      <div class="why-icon"><svg><use href="#ic-factory"/></svg></div>
      <h3>Local Manufacturing</h3>
      <p>Produced in our GMP-certified facility in Kenya, to the same benchmarks required under WHO and KEBS guidelines.</p>
    </div>
    <div class="why-card">
      <div class="why-icon"><svg><use href="#ic-handshake"/></svg></div>
      <h3>Support After the Sale</h3>
      <p>Technical guidance, staff training, and a distribution network across all 47 counties — from our warehouse to your farm.</p>
    </div>
  </div>
</section>

<!-- ═══ TESTIMONIALS ═══ -->
<section class="testi reveal">
  <div class="testi-head">
    <div class="sec-label" style="justify-content:center">Client Voices</div>
    <h2 class="sec-h2" style="text-align:center">What our <em>clients</em> say</h2>
    <p>A few notes from the vets and farm managers we work with.</p>
  </div>
  <div class="testi-viewport">
    <div class="testi-track" id="testiTrack">
      <div class="testi-slide">
        <div class="testi-card">
          <p class="testi-q">"Since switching our clinic's supply over to NutriMed, we've had fewer stock-outs and better batch consistency. That matters more to us than price."</p>
          <div class="testi-author"><div class="testi-av">M</div><div class="testi-info"><strong>Dr. Mwangi</strong><span>Veterinary Surgeon, Nairobi</span></div></div>
        </div>
      </div>
      <div class="testi-slide">
        <div class="testi-card">
          <p class="testi-q">"Their technical team actually visits our farms. Delivery is reliable, and the premix formulations have made a visible difference in our herd's condition."</p>
          <div class="testi-author"><div class="testi-av">A</div><div class="testi-info"><strong>Mercy A.</strong><span>Livestock Farm Manager</span></div></div>
        </div>
      </div>
      <div class="testi-slide">
        <div class="testi-card">
          <p class="testi-q">"We've stocked NutriMed products across all our branches for over three years. Consistent quality, and their team is easy to reach when we need support."</p>
          <div class="testi-author"><div class="testi-av">N</div><div class="testi-info"><strong>Nairobi Livestock</strong><span>Distribution Center</span></div></div>
        </div>
      </div>
    </div>
  </div>
  <div class="testi-dots" id="testiDots"></div>
</section>

<!-- ═══ CONTACT ═══ -->
<div class="contact-sec reveal">
  <div class="contact-img">
    <div class="contact-img-inner">
      <h3>Visit Our Facility</h3>
      <p>Saku Industrial Park, Mombasa Road — our GMP-certified production and distribution hub.</p>
    </div>
  </div>
  <div class="contact-form">
    <div class="sec-label">Get In Touch</div>
    <h2 class="sec-h2">Contact <em>NutriMed</em></h2>
    <div class="contact-items">
      <div class="c-item"><div class="c-icon"><svg><use href="#ic-pin"/></svg></div><div class="c-txt"><small>Location</small><span>Saku Industrial Park, Mombasa Rd, Nairobi</span></div></div>
      <div class="c-item"><div class="c-icon"><svg><use href="#ic-phone"/></svg></div><div class="c-txt"><small>Phone</small><span>+254 721 386 604</span></div></div>
      <div class="c-item"><div class="c-icon"><svg><use href="#ic-mail"/></svg></div><div class="c-txt"><small>Email</small><span>enterprisenutrimed@gmail.com</span></div></div>
    </div>
  </div>
</div>

<!-- ═══ FOOTER ═══ -->
<footer>
  <div class="foot-left">
    <div class="foot-mark"><svg><use href="#ic-leaf"/></svg></div>
    <span class="foot-brand">NutriMed <em>Enterprise Ltd</em></span>
  </div>
  <p>&copy; <?=date('Y')?> NutriMed Enterprise Ltd &mdash; Animal Nutrition &amp; Pharmaceutical Solutions</p>
  <div class="foot-links">
    <a href="about.php">About</a><a href="shop.php">Products</a>
    <a href="feedback.php">Feedback</a><a href="contact.php">Contact</a>
  </div>
</footer>

<a href="https://wa.me/254721386604" class="wa" target="_blank" aria-label="Chat on WhatsApp"><svg><use href="#ic-whatsapp"/></svg></a>

<!-- ═══ ADMIN LOGIN PANEL ═══ -->
<div class="lp-wrap" id="lpWrap">
  <div class="lp-bd" id="lpBd"></div>
  <div class="lp-box" role="dialog" aria-modal="true">
    <div class="lp-top">
      <div class="lp-brand2">
        <div class="lp-brand-mark"><svg><use href="#ic-leaf"/></svg></div>
        <span class="lp-brand-nm">NutriMed <em>Staff</em></span>
      </div>
      <button class="lp-x-btn" id="lpClose" aria-label="Close"><svg style="width:14px;height:14px"><use href="#ic-x"/></svg></button>
    </div>
    <div class="lp-main">
      <div class="lp-eyebrow2">Restricted Access</div>
      <div class="lp-title">Staff Login</div>
      <p class="lp-sub">Sign in to manage feedback and site data.</p>
      <?php if($loginError): ?>
        <div class="lp-err"><svg style="width:16px;height:16px;flex-shrink:0"><use href="#ic-shield"/></svg><?=htmlspecialchars($loginError)?></div>
      <?php endif; ?>
      <form method="POST" action="index.php">
        <input type="hidden" name="admin_login_submit" value="1">
        <div class="lp-fg">
          <label class="lp-lbl" for="lp_u">Username or Email</label>
          <input class="lp-inp" type="text" id="lp_u" name="username" placeholder="admin@nutrimed.co.ke" required autocomplete="username" value="<?=htmlspecialchars($_POST['username']??'')?>">
        </div>
        <div class="lp-fg">
          <label class="lp-lbl" for="lp_p">Password</label>
          <div class="lp-pw">
            <input class="lp-inp" type="password" id="lp_p" name="password" placeholder="Your password" required autocomplete="current-password" style="padding-right:44px">
            <button type="button" class="lp-eye" id="lpEye" aria-label="Show password"><svg id="lpEyeIcon" style="width:17px;height:17px"><use href="#ic-eye"/></svg></button>
          </div>
        </div>
        <button type="submit" class="lp-submit">Sign In</button>
      </form>
      <div class="lp-sep">or</div>
      <a href="index.php" class="lp-back">Back to Homepage</a>
    </div>
    <div class="lp-foot3">Authorised personnel only &mdash; NutriMed <em>Enterprise Ltd</em></div>
  </div>
</div>

<script>
/* ── Navbar scroll ─── */
const nav=document.getElementById('mainNav');
window.addEventListener('scroll',()=>nav.classList.toggle('scrolled',scrollY>50),{passive:true});

/* ── Mobile drawer ─── */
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

/* ── Admin login panel ─── */
const lpWrap=document.getElementById('lpWrap');
const lpBd=document.getElementById('lpBd');
const lpClose=document.getElementById('lpClose');
const lpEye=document.getElementById('lpEye');
const lpEyeIcon=document.getElementById('lpEyeIcon');
const lpPw=document.getElementById('lp_p');
function openLP(){lpWrap.classList.add('open');document.body.style.overflow='hidden';setTimeout(()=>document.getElementById('lp_u')?.focus(),400)}
function closeLP(){lpWrap.classList.remove('open');document.body.style.overflow=''}
document.getElementById('openLogin')?.addEventListener('click',openLP);
document.getElementById('mobOpenLogin')?.addEventListener('click',e=>{e.preventDefault();closeDrawer();setTimeout(openLP,360)});
lpClose.addEventListener('click',closeLP);
lpBd.addEventListener('click',closeLP);
lpEye?.addEventListener('click',()=>{
  const showing=lpPw.type==='password';
  lpPw.type=showing?'text':'password';
  lpEyeIcon.innerHTML=showing?'<use href="#ic-eye-off"/>':'<use href="#ic-eye"/>';
});
document.addEventListener('keydown',e=>{if(e.key==='Escape'){closeLP();closeDrawer()}});
if(<?=$autoOpenLogin?>)openLP();

/* ── Scroll reveal ─── */
if('IntersectionObserver' in window){
  const io=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting)e.target.classList.add('vis')}),{threshold:0.08});
  document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
}

/* ── Animated stat counters ─── */
const statEls=document.querySelectorAll('.stat-num');
function animateStat(el){
  const target=parseInt(el.dataset.count,10);
  const suffix=el.dataset.suffix||'';
  const dur=1400;const start=performance.now();
  function tick(now){
    const p=Math.min((now-start)/dur,1);
    const eased=1-Math.pow(1-p,3);
    el.textContent=Math.round(target*eased).toLocaleString()+suffix;
    if(p<1)requestAnimationFrame(tick);
  }
  requestAnimationFrame(tick);
}
if('IntersectionObserver' in window && statEls.length){
  const statIo=new IntersectionObserver(entries=>entries.forEach(e=>{
    if(e.isIntersecting){animateStat(e.target);statIo.unobserve(e.target)}
  }),{threshold:0.4});
  statEls.forEach(el=>statIo.observe(el));
}

/* ── Product filter ─── */
function filterProd(cat,btn){
  document.querySelectorAll('.product-card').forEach(c=>{c.style.display=(cat==='all'||c.classList.contains(cat))?'':'none'});
  document.querySelectorAll('.flt').forEach(b=>b.classList.remove('active'));
  if(btn)btn.classList.add('active');
}

/* ── Product rail arrows ─── */
const rail=document.getElementById('productRail');
document.getElementById('railPrev')?.addEventListener('click',()=>rail.scrollBy({left:-580,behavior:'smooth'}));
document.getElementById('railNext')?.addEventListener('click',()=>rail.scrollBy({left:580,behavior:'smooth'}));

/* ── Testimonial carousel ─── */
const testiTrack=document.getElementById('testiTrack');
const testiDotsWrap=document.getElementById('testiDots');
const testiSlides=document.querySelectorAll('.testi-slide');
let testiIdx=0;
testiSlides.forEach((_,i)=>{
  const d=document.createElement('button');
  d.className='testi-dot'+(i===0?' active':'');
  d.setAttribute('aria-label','Go to testimonial '+(i+1));
  d.addEventListener('click',()=>goTesti(i));
  testiDotsWrap.appendChild(d);
});
function goTesti(i){
  testiIdx=i;
  testiTrack.style.transform=`translateX(-${i*100}%)`;
  document.querySelectorAll('.testi-dot').forEach((d,j)=>d.classList.toggle('active',j===i));
}
let testiTimer=setInterval(()=>goTesti((testiIdx+1)%testiSlides.length),5500);
testiTrack.addEventListener('mouseenter',()=>clearInterval(testiTimer));
testiTrack.addEventListener('mouseleave',()=>{testiTimer=setInterval(()=>goTesti((testiIdx+1)%testiSlides.length),5500)});
</script>
</body>
</html>