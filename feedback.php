<?php
session_start();
include 'db_connect.php';

$message       = "";
$loginError    = "";
$autoOpenLogin = 'false';
$isAdmin       = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// ── Admin login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login_submit'])) {
    $u = trim($_POST['username']); $p = trim($_POST['password']);
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss", $u, $u); $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if (password_verify($p, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true; $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['role'] = $admin['role']; $_SESSION['username'] = $admin['username'];
            header("Location: feedback.php"); exit();
        } else { $loginError = "Incorrect password."; $autoOpenLogin = 'true'; }
    } else { $loginError = "No account found."; $autoOpenLogin = 'true'; }
}

// ── Delete (admin only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id']) && $isAdmin) {
    $s = $conn->prepare("DELETE FROM feedback WHERE id=?");
    $s->bind_param("i", $_POST['delete_id']); $s->execute(); $s->close();
    header("Location: feedback.php?flash=deleted"); exit();
}

// ── Edit/update (admin only)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_id']) && $isAdmin) {
    $msg = trim($_POST['edit_message']); $rat = intval($_POST['edit_rating']); $eid = intval($_POST['edit_id']);
    $s = $conn->prepare("UPDATE feedback SET message=?, rating=? WHERE id=?");
    $s->bind_param("sii", $msg, $rat, $eid); $s->execute(); $s->close();
    header("Location: feedback.php?flash=updated"); exit();
}

// ── Submit feedback
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['feedback_submit'])) {
    $name = trim($_POST['name']); $phone = trim($_POST['phone']);
    $fb   = trim($_POST['feedback_text']); $rat  = intval($_POST['rating'] ?? 0);
    if ($name && $phone && $fb) {
        $s = $conn->prepare("INSERT INTO feedback (name,phone,message,rating,created_at) VALUES(?,?,?,?,NOW())");
        $s->bind_param("sssi",$name,$phone,$fb,$rat);
        $message = $s->execute() ? "success" : "error"; $s->close();
    } else { $message = "missing"; }
}

if (isset($_GET['flash'])) $message = $_GET['flash'];
$rows  = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC");
$total = $conn->query("SELECT COUNT(*) c FROM feedback")->fetch_assoc()['c'];
$avg   = $conn->query("SELECT ROUND(AVG(rating),1) a FROM feedback WHERE rating>0")->fetch_assoc()['a'];
$five  = $conn->query("SELECT COUNT(*) c FROM feedback WHERE rating=5")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Feedback — NutriMed Enterprise Ltd</title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,500;0,9..144,700;1,9..144,400;1,9..144,700&family=Inter:wght@300;400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
:root{
  --bg:#f5f4ef;
  --paper:#faf9f4;
  --ink:#1c1c1a;
  --ink2:#3d3d39;
  --muted:#8a8980;
  --rule:#dddcd5;
  --green:#1a6b3c;
  --green2:#145730;
  --mint:#c8f0d8;
  --lime:#4ab86b;
  --red:#b03a2e;
  --red-bg:#fdf0ee;
  --amber:#b06000;
  --amber-bg:#fdf6ea;
  --navy:#0e1f2e;
  --nav-bg:#111d15;
}
html{scroll-behavior:smooth}
body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--ink);line-height:1.6;min-height:100vh}
a{color:inherit;text-decoration:none}
button{font-family:inherit;cursor:pointer}
::-webkit-scrollbar{width:4px}
::-webkit-scrollbar-thumb{background:var(--lime);border-radius:2px}

/* ══════════════════════════════
   NAVBAR
══════════════════════════════ */
.nav{
  background:var(--nav-bg);
  padding:0 52px;
  display:flex;justify-content:space-between;align-items:center;
  position:sticky;top:0;z-index:600;
  min-height:66px;
  border-bottom:1px solid rgba(255,255,255,0.05);
  box-shadow:0 2px 24px rgba(0,0,0,0.35);
}
.nl{display:flex;align-items:center;gap:12px;font-family:'Fraunces',serif;font-size:1.05rem;font-weight:700;letter-spacing:-0.01em;color:#fff}
.nm{width:34px;height:34px;border-radius:8px;background:linear-gradient(135deg,var(--green),var(--lime));display:grid;place-items:center;font-family:'Inter',sans-serif;font-size:0.85rem;font-weight:700;color:#fff;box-shadow:0 0 14px rgba(74,184,107,0.3)}
.nl .g{color:var(--lime)}.nl .w{color:#fff}
.nav-links{display:flex;gap:32px;list-style:none}
.nav-links a{font-size:0.75rem;letter-spacing:0.08em;text-transform:uppercase;color:rgba(255,255,255,0.5);position:relative;padding-bottom:3px;transition:color 0.2s}
.nav-links a::after{content:'';position:absolute;bottom:0;left:0;width:0;height:1px;background:var(--lime);transition:width 0.3s}
.nav-links a:hover{color:#fff}.nav-links a:hover::after,.nav-links a.cur::after{width:100%}
.nav-links a.cur{color:var(--lime)}
.btn-al{padding:7px 18px;background:transparent;border:1px solid rgba(255,255,255,0.2);color:rgba(255,255,255,0.65);border-radius:5px;font-size:0.73rem;font-weight:500;letter-spacing:0.08em;text-transform:uppercase;transition:all 0.22s}
.btn-al:hover{background:var(--lime);border-color:var(--lime);color:var(--nav-bg)}
.btn-db{padding:7px 18px;background:var(--lime);border:none;color:var(--nav-bg);border-radius:5px;font-size:0.73rem;font-weight:600;letter-spacing:0.07em;text-transform:uppercase;display:inline-flex;align-items:center;gap:6px;transition:opacity 0.2s;box-shadow:0 2px 12px rgba(74,184,107,0.3)}
.btn-db:hover{opacity:0.88}
.hbtn{display:none;flex-direction:column;gap:4px;width:36px;height:36px;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);border-radius:6px;padding:9px}
.hbtn span{display:block;height:1.5px;background:#fff;border-radius:1px;transition:all 0.3s;transform-origin:center}
.hbtn.on span:nth-child(1){transform:translateY(6px) rotate(45deg)}
.hbtn.on span:nth-child(2){opacity:0}
.hbtn.on span:nth-child(3){transform:translateY(-6px) rotate(-45deg)}

/* DRAWER */
.drw{display:none;position:fixed;inset:0;z-index:1200;pointer-events:none}
.drw.on{pointer-events:all}
.db{position:absolute;inset:0;background:rgba(14,31,46,0.7);backdrop-filter:blur(6px);opacity:0;transition:opacity 0.3s}
.drw.on .db{opacity:1}
.dp{position:absolute;top:0;right:0;bottom:0;width:75%;max-width:280px;background:var(--nav-bg);border-left:1px solid rgba(74,184,107,0.12);transform:translateX(100%);transition:transform 0.34s cubic-bezier(0.4,0,0.2,1);display:flex;flex-direction:column;box-shadow:-10px 0 36px rgba(0,0,0,0.45)}
.drw.on .dp{transform:translateX(0)}
.dh{display:flex;align-items:center;justify-content:space-between;padding:18px 16px 14px;border-bottom:1px solid rgba(255,255,255,0.06)}
.dx{width:30px;height:30px;border-radius:6px;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.1);color:#fff;display:grid;place-items:center;font-size:0.82rem;transition:background 0.2s}
.dx:hover{background:rgba(255,255,255,0.14)}
.dl{list-style:none;padding:8px 0;flex:1}
.dl li{border-bottom:1px solid rgba(255,255,255,0.04)}
.dl a{display:flex;align-items:center;gap:10px;padding:13px 16px;color:rgba(255,255,255,0.68);font-size:0.86rem;transition:all 0.2s}
.dl a:hover{color:#fff;background:rgba(74,184,107,0.07);padding-left:20px}
.di{width:26px;height:26px;border-radius:5px;background:rgba(74,184,107,0.1);border:1px solid rgba(74,184,107,0.16);display:grid;place-items:center;font-size:0.75rem;flex-shrink:0}
.df{padding:14px 16px;border-top:1px solid rgba(255,255,255,0.06);display:flex;flex-direction:column;gap:8px}
.df a{display:block;text-align:center;padding:11px;border-radius:6px;font-weight:600;font-size:0.83rem}
.dfa{background:var(--lime);color:var(--nav-bg)}
.dfb{background:transparent;border:1px solid rgba(74,184,107,0.28);color:rgba(255,255,255,0.65)}

/* ══════════════════════════════
   HERO — editorial split
══════════════════════════════ */
.hero{
  background:var(--nav-bg);
  position:relative;overflow:hidden;
}
.hero::before{
  content:'';position:absolute;top:0;right:0;bottom:0;width:42%;
  background:linear-gradient(160deg,var(--green2),#0b2e18);
  clip-path:polygon(12% 0,100% 0,100% 100%,0 100%);
}
.hero-inner{position:relative;max-width:1180px;margin:0 auto;padding:58px 52px;display:grid;grid-template-columns:1fr 1fr;gap:0;align-items:center;min-height:240px}
.hl{}
.hero-label{display:inline-flex;align-items:center;gap:8px;font-size:0.66rem;font-weight:600;letter-spacing:0.15em;text-transform:uppercase;color:var(--lime);margin-bottom:14px}
.hero-label::before{content:'';width:24px;height:1px;background:var(--lime)}
.hero h1{font-family:'Fraunces',serif;font-size:clamp(2rem,4vw,3.2rem);font-weight:700;color:#fff;line-height:1.1;margin-bottom:10px;letter-spacing:-0.02em}
.hero h1 i{font-style:italic;color:var(--lime)}
.hero-sub{font-size:0.86rem;color:rgba(255,255,255,0.42);max-width:400px;line-height:1.75}
/* stats on right panel */
.hr{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:0;padding-left:60px}
.hstat{display:flex;align-items:center;gap:20px;padding:16px 0;border-bottom:1px solid rgba(255,255,255,0.08);width:100%}
.hstat:last-child{border-bottom:none}
.hstat-n{font-family:'Fraunces',serif;font-size:2rem;font-weight:700;color:var(--lime);min-width:70px;line-height:1}
.hstat-l{font-size:0.68rem;font-weight:500;letter-spacing:0.1em;text-transform:uppercase;color:rgba(255,255,255,0.38);font-family:'JetBrains Mono',monospace}
/* bottom rule */
.hero-rule{height:3px;background:linear-gradient(90deg,transparent 0%,var(--green) 25%,var(--lime) 60%,transparent 100%)}

/* ══════════════════════════════
   MAIN
══════════════════════════════ */
.wrap{max-width:1180px;margin:0 auto;padding:52px 52px}
.grid{display:grid;grid-template-columns:400px 1fr;gap:48px;align-items:start}

/* ══ ALERTS ══ */
.flash{display:flex;align-items:center;gap:10px;padding:12px 18px;border-radius:8px;margin-bottom:32px;font-size:0.83rem;font-weight:500;animation:fadein 0.35s ease;border:1px solid}
@keyframes fadein{from{opacity:0;transform:translateY(-8px)}to{opacity:1;transform:translateY(0)}}
.fok{background:#f0fdf4;border-color:#86efac;color:#14532d}
.fer{background:var(--red-bg);border-color:#fca5a5;color:#7f1d1d}
.fwr{background:var(--amber-bg);border-color:#fcd34d;color:#78350f}

/* ══ FORM CARD ══ */
.fc-wrap{background:var(--paper);border:1px solid var(--rule);border-radius:18px;overflow:hidden;box-shadow:0 4px 28px rgba(0,0,0,0.06);position:sticky;top:82px}
/* top accent */
.fc-accent{height:3px;background:linear-gradient(90deg,var(--green),var(--lime))}
.fc-hd{padding:26px 28px 20px}
.fc-hd h2{font-family:'Fraunces',serif;font-size:1.45rem;font-weight:700;color:var(--ink);letter-spacing:-0.02em;margin-bottom:4px}
.fc-hd p{font-size:0.78rem;color:var(--muted)}
.fc-sep{height:1px;background:var(--rule);margin:0 28px}
.fc-body{padding:22px 28px 28px;display:flex;flex-direction:column;gap:14px}
.fl label{display:block;font-size:0.65rem;font-weight:600;letter-spacing:0.11em;text-transform:uppercase;color:var(--muted);margin-bottom:6px}
.fl input,.fl textarea{width:100%;padding:10px 13px;border:1.5px solid var(--rule);border-radius:8px;font-family:'Inter',sans-serif;font-size:0.85rem;color:var(--ink);background:#fff;outline:none;transition:border-color 0.2s,box-shadow 0.2s}
.fl input:focus,.fl textarea:focus{border-color:var(--green);box-shadow:0 0 0 3px rgba(26,107,60,0.08)}
.fl input::placeholder,.fl textarea::placeholder{color:#c0bfb4}
.fl textarea{resize:vertical;min-height:96px}
/* star row */
.sr{display:flex;align-items:center;gap:10px}
.sr>span{font-size:0.65rem;font-weight:600;letter-spacing:0.11em;text-transform:uppercase;color:var(--muted);white-space:nowrap}
.sp{display:flex;flex-direction:row-reverse;gap:2px}
.sp input{display:none}
.sp label{font-size:1.4rem;color:#d6d5cc;cursor:pointer;transition:color 0.12s;line-height:1}
.sp input:checked~label,.sp label:hover,.sp label:hover~label{color:#e0a020}
.btn-send{width:100%;padding:12px;background:var(--green);color:#fff;border:none;border-radius:9px;font-family:'Inter',sans-serif;font-size:0.87rem;font-weight:600;letter-spacing:0.03em;box-shadow:0 3px 16px rgba(26,107,60,0.28);transition:all 0.22s;margin-top:2px}
.btn-send:hover{background:var(--green2);box-shadow:0 5px 22px rgba(26,107,60,0.38);transform:translateY(-1px)}
.btn-send:active{transform:none}

/* ══ REVIEWS PANEL ══ */
.rp-hd{display:flex;align-items:baseline;justify-content:space-between;margin-bottom:24px;padding-bottom:14px;border-bottom:2px solid var(--ink)}
.rp-hd h2{font-family:'Fraunces',serif;font-size:1.6rem;font-weight:700;letter-spacing:-0.02em;color:var(--ink)}
.rp-cnt{font-size:0.68rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:var(--muted);font-family:'JetBrains Mono',monospace}
.cards{display:flex;flex-direction:column;gap:0}

/* ══ REVIEW CARD ══ */
.rc{background:var(--paper);border:1px solid var(--rule);border-radius:14px;overflow:hidden;margin-bottom:14px;transition:box-shadow 0.22s,border-color 0.22s,transform 0.18s;box-shadow:0 1px 8px rgba(0,0,0,0.04)}
.rc:hover{box-shadow:0 6px 22px rgba(0,0,0,0.09);transform:translateY(-2px);border-color:rgba(26,107,60,0.22)}
.rc-body{padding:20px 22px}
/* header row */
.rc-top{display:grid;grid-template-columns:auto 1fr auto;gap:12px;align-items:center;margin-bottom:12px}
.rc-av{
  width:44px;height:44px;border-radius:10px;flex-shrink:0;
  background:linear-gradient(135deg,var(--green),var(--lime));
  display:grid;place-items:center;
  font-family:'Fraunces',serif;font-size:1.1rem;font-weight:700;color:#fff;
  box-shadow:0 2px 10px rgba(26,107,60,0.2);
}
.rc-mid{}
.rc-name{font-family:'Fraunces',serif;font-size:1rem;font-weight:700;color:var(--ink);letter-spacing:-0.01em}
.rc-phone{font-size:0.67rem;color:var(--muted);font-family:'JetBrains Mono',monospace;margin-top:2px}
.rc-right{display:flex;flex-direction:column;align-items:flex-end;gap:4px}
.rc-stars{color:#e0a020;font-size:0.78rem;letter-spacing:1.5px;line-height:1}
.rc-date{font-size:0.64rem;color:#b0afa6;font-family:'JetBrains Mono',monospace;white-space:nowrap}
/* quote line */
.rc-quote{
  font-size:0.84rem;color:var(--ink2);line-height:1.78;
  border-left:2px solid var(--lime);padding-left:13px;
  font-style:italic;
}

/* admin strip */
.rc-admin{display:flex;gap:7px;padding:10px 22px;background:rgba(26,107,60,0.03);border-top:1px solid var(--rule)}
/* inline edit/del panels */
.rc-edit,.rc-del{display:none;border-top:1px solid var(--rule)}
.rc-edit.on,.rc-del.on{display:block;animation:slide 0.25s ease}
@keyframes slide{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:translateY(0)}}
.rc-edit{padding:16px 22px;background:#f7fcf9}
.rc-del{padding:12px 22px;background:#fdf5f4}
.ef-l{display:block;font-size:0.64rem;font-weight:600;letter-spacing:0.11em;text-transform:uppercase;color:var(--muted);margin-bottom:5px}
.ef-ta{width:100%;padding:9px 12px;border:1.5px solid var(--rule);border-radius:7px;font-family:'Inter',sans-serif;font-size:0.84rem;color:var(--ink);background:#fff;outline:none;resize:vertical;min-height:82px;transition:border-color 0.2s,box-shadow 0.2s;margin-bottom:12px}
.ef-ta:focus{border-color:var(--green);box-shadow:0 0 0 3px rgba(26,107,60,0.08)}
.ef-row{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
.ef-sr{display:flex;align-items:center;gap:7px}
.ef-sr>span{font-size:0.64rem;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:var(--muted)}
.ef-st{display:flex;flex-direction:row-reverse;gap:2px}
.ef-st input{display:none}
.ef-st label{font-size:1.25rem;color:#d6d5cc;cursor:pointer;transition:color 0.12s;line-height:1}
.ef-st input:checked~label,.ef-st label:hover,.ef-st label:hover~label{color:#e0a020}
.ef-btns{display:flex;gap:7px}
.del-row{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
.del-msg{font-size:0.8rem;color:var(--red);font-weight:500;display:flex;align-items:center;gap:7px}
.del-btns{display:flex;gap:7px;flex-shrink:0}

/* ══ BUTTONS ══ */
.b-ed,.b-rm,.b-cn,.b-sv,.b-rok{
  display:inline-flex;align-items:center;gap:5px;
  padding:6px 14px;border-radius:6px;
  font-size:0.72rem;font-weight:600;letter-spacing:0.04em;
  transition:all 0.18s;border:1.5px solid
}
.b-ed{background:rgba(26,107,60,0.07);color:var(--green);border-color:rgba(26,107,60,0.2)}
.b-ed:hover{background:var(--green);color:#fff;border-color:var(--green)}
.b-rm{background:rgba(176,58,46,0.07);color:var(--red);border-color:rgba(176,58,46,0.18)}
.b-rm:hover{background:var(--red);color:#fff;border-color:var(--red)}
.b-cn{background:transparent;color:var(--muted);border-color:var(--rule)}
.b-cn:hover{background:var(--bg);color:var(--ink);border-color:#c5c4bc}
.b-sv{background:var(--green);color:#fff;border-color:transparent;box-shadow:0 2px 10px rgba(26,107,60,0.22)}
.b-sv:hover{background:var(--green2);box-shadow:0 4px 16px rgba(26,107,60,0.34);transform:translateY(-1px)}
.b-rok{background:var(--red);color:#fff;border-color:transparent}
.b-rok:hover{background:#8b2a20}

/* ══ EMPTY ══ */
.empty{text-align:center;padding:72px 24px;background:var(--paper);border:1.5px dashed var(--rule);border-radius:14px}
.empty-ico{font-size:2.4rem;margin-bottom:12px;opacity:0.35}
.empty p{font-size:0.86rem;color:var(--muted)}

/* ══ ADMIN LOGIN PANEL ══ */
.lp-ov{position:fixed;inset:0;z-index:3000;pointer-events:none}
.lp-ov.on{pointer-events:all}
.lp-bg{position:absolute;inset:0;background:rgba(14,31,46,0.85);backdrop-filter:blur(8px);opacity:0;transition:opacity 0.34s}
.lp-ov.on .lp-bg{opacity:1}
.lp-pane{
  position:absolute;top:0;right:0;bottom:0;width:100%;max-width:440px;
  background:linear-gradient(170deg,#0e1f2e 0%,#0e2818 100%);
  border-left:1px solid rgba(74,184,107,0.14);
  transform:translateX(100%);transition:transform 0.42s cubic-bezier(0.4,0,0.2,1);
  display:flex;flex-direction:column;overflow-y:auto;
  box-shadow:-22px 0 66px rgba(0,0,0,0.6)
}
.lp-ov.on .lp-pane{transform:translateX(0)}
.lp-top{display:flex;align-items:center;justify-content:space-between;padding:26px 30px 20px;border-bottom:1px solid rgba(255,255,255,0.07);flex-shrink:0}
.lp-brand{display:flex;align-items:center;gap:10px;font-family:'Fraunces',serif;font-size:1rem;font-weight:700}
.lp-bm{width:30px;height:30px;border-radius:8px;background:linear-gradient(135deg,var(--green),var(--lime));display:grid;place-items:center;font-family:'Inter',sans-serif;font-size:0.82rem;font-weight:700;color:#fff}
.lp-bn .g{color:var(--lime)}.lp-bn .w{color:#fff}
.lp-x{width:30px;height:30px;border-radius:6px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);color:rgba(255,255,255,0.55);display:grid;place-items:center;font-size:0.85rem;transition:all 0.2s}
.lp-x:hover{background:rgba(255,255,255,0.1);color:#fff}
.lp-main{padding:38px 30px;flex:1}
.lp-ey{font-size:0.63rem;font-weight:600;letter-spacing:0.18em;text-transform:uppercase;color:var(--lime);margin-bottom:8px;display:flex;align-items:center;gap:8px}
.lp-ey::before{content:'';width:20px;height:1px;background:var(--lime)}
.lp-h{font-family:'Fraunces',serif;font-size:1.95rem;color:#fff;margin-bottom:6px;font-weight:700;letter-spacing:-0.02em}
.lp-s{font-size:0.79rem;color:rgba(255,255,255,0.36);margin-bottom:32px;line-height:1.72}
.lp-err{display:flex;align-items:flex-start;gap:8px;padding:11px 14px;border-radius:7px;margin-bottom:18px;background:rgba(176,58,46,0.14);border:1px solid rgba(176,58,46,0.28);font-size:0.77rem;color:#f08080;line-height:1.55}
.lp-f{margin-bottom:16px}
.lp-lb{display:block;font-size:0.63rem;font-weight:600;letter-spacing:0.13em;text-transform:uppercase;color:rgba(255,255,255,0.36);margin-bottom:6px}
.lp-in{width:100%;padding:11px 14px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:7px;font-size:0.85rem;color:#fff;font-family:'Inter',sans-serif;outline:none;transition:border-color 0.2s,box-shadow 0.2s}
.lp-in:focus{border-color:var(--lime);box-shadow:0 0 0 3px rgba(74,184,107,0.14)}
.lp-in::placeholder{color:rgba(255,255,255,0.17)}
.lp-pw{position:relative}
.lp-eye{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:rgba(255,255,255,0.25);font-size:0.86rem;padding:0;transition:color 0.2s}
.lp-eye:hover{color:rgba(255,255,255,0.55)}
.lp-btn{width:100%;padding:12px;margin-top:6px;background:var(--lime);color:var(--nav-bg);border:none;border-radius:8px;font-family:'Inter',sans-serif;font-size:0.86rem;font-weight:700;letter-spacing:0.05em;box-shadow:0 4px 18px rgba(74,184,107,0.28);transition:all 0.22s}
.lp-btn:hover{background:#3da85e;box-shadow:0 6px 26px rgba(74,184,107,0.42);transform:translateY(-1px)}
.lp-div{display:flex;align-items:center;gap:10px;margin:20px 0;font-size:0.65rem;color:rgba(255,255,255,0.18)}
.lp-div::before,.lp-div::after{content:'';flex:1;height:1px;background:rgba(255,255,255,0.07)}
.lp-back{display:block;text-align:center;padding:11px;border:1px solid rgba(255,255,255,0.1);border-radius:7px;color:rgba(255,255,255,0.44);font-size:0.8rem;transition:all 0.18s}
.lp-back:hover{border-color:rgba(255,255,255,0.22);color:#fff;background:rgba(255,255,255,0.04)}
.lp-ft{padding:16px 30px 24px;border-top:1px solid rgba(255,255,255,0.06);font-size:0.66rem;color:rgba(255,255,255,0.22);text-align:center;flex-shrink:0}
.lp-ft strong{color:rgba(74,184,107,0.55)}

/* WhatsApp */
.wa{position:fixed;bottom:22px;right:22px;background:#25D366;color:#fff;width:50px;height:50px;border-radius:50%;font-size:20px;display:grid;place-items:center;box-shadow:0 4px 16px rgba(37,211,102,0.32);z-index:980;animation:wap 2.5s infinite}
@keyframes wap{0%{box-shadow:0 0 0 0 rgba(37,211,102,0.45)}70%{box-shadow:0 0 0 13px rgba(37,211,102,0)}100%{box-shadow:0 0 0 0 rgba(37,211,102,0)}}

/* ══ RESPONSIVE ══ */
@media(max-width:980px){
  .grid{grid-template-columns:1fr}.fc-wrap{position:static}
  .hero-inner{grid-template-columns:1fr}.hr{display:none}
}
@media(max-width:660px){
  .nav{padding:0 16px}
  .nav-links,.btn-al,.btn-db{display:none}
  .hbtn{display:flex}
  .drw{display:block}
  .hero-inner{padding:38px 20px}
  .wrap{padding:32px 16px}
  .lp-pane{max-width:100%}
  .lp-main{padding:26px 18px}
  .lp-top{padding:18px 18px 14px}
}
</style>
</head>
<body>

<!-- ══ NAVBAR ══ -->
<nav class="nav">
  <a href="index.php" class="nl">
    <div class="nm">N</div>
    <span><span class="g">Nutri</span><span class="w">Med Enterprise</span></span>
  </a>
  <ul class="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="about.php">About</a></li>
    <li><a href="shop.php">Products</a></li>
    <li><a href="feedback.php" class="cur">Feedback</a></li>
    <li><a href="contact.php">Contact</a></li>
  </ul>
  <?php if ($isAdmin): ?>
    <a href="admin_feedback.php" class="btn-db">&#9654; Dashboard</a>
  <?php else: ?>
    <button class="btn-al" id="openLP">Admin Login</button>
  <?php endif; ?>
  <button class="hbtn" id="hbtn"><span></span><span></span><span></span></button>
</nav>

<!-- DRAWER -->
<div class="drw" id="drw">
  <div class="db" id="db"></div>
  <div class="dp">
    <div class="dh">
      <a href="index.php" class="nl" style="font-size:0.88rem">
        <div class="nm" style="width:28px;height:28px;font-size:0.75rem">N</div>
        <span><span class="g">Nutri</span><span class="w">Med</span></span>
      </a>
      <button class="dx" id="dx">&#x2715;</button>
    </div>
    <ul class="dl">
      <li><a href="index.php"><span class="di">&#127968;</span>Home</a></li>
      <li><a href="about.php"><span class="di">&#8505;</span>About</a></li>
      <li><a href="shop.php"><span class="di">&#128717;</span>Products</a></li>
      <li><a href="feedback.php"><span class="di">&#128172;</span>Feedback</a></li>
      <li><a href="contact.php"><span class="di">&#128222;</span>Contact</a></li>
    </ul>
    <div class="df">
      <a href="index.php" class="dfa">Homepage &#8594;</a>
      <?php if ($isAdmin): ?>
        <a href="admin_feedback.php" class="dfb">Dashboard &#8594;</a>
      <?php else: ?>
        <a href="#" class="dfb" id="drwLP">Admin Login</a>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ══ HERO ══ -->
<div class="hero">
  <div class="hero-inner">
    <div class="hl">
      <div class="hero-label">Customer Voice</div>
      <h1>Your <i>Opinion</i><br>Shapes Us</h1>
      <p class="hero-sub">Every message reaches our team directly — we use your feedback to make better products and deliver better service across Kenya.</p>
    </div>
    <div class="hr">
      <div class="hstat">
        <div class="hstat-n"><?= $total ?></div>
        <div class="hstat-l">Total Reviews</div>
      </div>
      <div class="hstat">
        <div class="hstat-n"><?= $avg ?: '—' ?></div>
        <div class="hstat-l">Avg. Rating</div>
      </div>
      <div class="hstat">
        <div class="hstat-n"><?= $five ?></div>
        <div class="hstat-l">5-Star Reviews</div>
      </div>
    </div>
  </div>
  <div class="hero-rule"></div>
</div>

<!-- ══ BODY ══ -->
<div class="wrap">

  <!-- Alerts -->
  <?php if ($message==='success'): ?><div class="flash fok">&#10003; &nbsp;Feedback submitted — thank you!</div>
  <?php elseif ($message==='deleted'): ?><div class="flash fer">&#128465; &nbsp;Entry deleted.</div>
  <?php elseif ($message==='updated'): ?><div class="flash fok">&#9998; &nbsp;Feedback updated.</div>
  <?php elseif ($message==='error'): ?><div class="flash fer">&#9888; &nbsp;Database error — please try again.</div>
  <?php elseif ($message==='missing'): ?><div class="flash fwr">&#9888; &nbsp;Please fill in all required fields.</div>
  <?php endif; ?>

  <div class="grid">

    <!-- ══ FORM ══ -->
    <div class="fc-wrap">
      <div class="fc-accent"></div>
      <div class="fc-hd">
        <h2>Write a Review</h2>
        <p>Your name and phone are kept private from other visitors.</p>
      </div>
      <div class="fc-sep"></div>
      <div class="fc-body">
        <form method="POST" action="feedback.php">
          <input type="hidden" name="feedback_submit" value="1">
          <div class="fl"><label for="nm">Full Name *</label><input type="text" id="nm" name="name" placeholder="e.g. Jane Wanjiku" required></div>
          <div class="fl"><label for="ph">Phone Number *</label><input type="text" id="ph" name="phone" placeholder="+254 700 000 000" required></div>
          <div class="fl"><label for="mg">Your Feedback *</label><textarea id="mg" name="feedback_text" placeholder="Tell us about your experience with our products or service…" required></textarea></div>
          <div class="fl">
            <div class="sr">
              <span>Rating</span>
              <div class="sp">
                <input type="radio" id="s5" name="rating" value="5"><label for="s5">&#9733;</label>
                <input type="radio" id="s4" name="rating" value="4"><label for="s4">&#9733;</label>
                <input type="radio" id="s3" name="rating" value="3"><label for="s3">&#9733;</label>
                <input type="radio" id="s2" name="rating" value="2"><label for="s2">&#9733;</label>
                <input type="radio" id="s1" name="rating" value="1"><label for="s1">&#9733;</label>
              </div>
            </div>
          </div>
          <button type="submit" class="btn-send">Submit Feedback &#8594;</button>
        </form>
      </div>
    </div>

    <!-- ══ REVIEWS ══ -->
    <div>
      <div class="rp-hd">
        <h2>Recent Reviews</h2>
        <span class="rp-cnt"><?= $rows->num_rows ?> entries</span>
      </div>
      <div class="cards">
        <?php if ($rows && $rows->num_rows > 0):
          while ($row = $rows->fetch_assoc()):
            $id = intval($row['id']); $st = intval($row['rating']);
            $av = strtoupper(mb_substr($row['name'],0,1));
        ?>
        <div class="rc" id="rc<?= $id ?>">
          <div class="rc-body">
            <div class="rc-top">
              <div class="rc-av"><?= $av ?></div>
              <div class="rc-mid">
                <div class="rc-name"><?= htmlspecialchars($row['name']) ?></div>
                <div class="rc-phone"><?= htmlspecialchars($row['phone']) ?></div>
              </div>
              <div class="rc-right">
                <?php if ($st > 0): ?>
                  <div class="rc-stars"><?= str_repeat('&#9733;',$st).str_repeat('&#9734;',5-$st) ?></div>
                <?php endif; ?>
                <div class="rc-date"><?= date("d M Y", strtotime($row['created_at'])) ?></div>
              </div>
            </div>
            <div class="rc-quote"><?= nl2br(htmlspecialchars($row['message'])) ?></div>
          </div>

          <?php if ($isAdmin): ?>
          <div class="rc-admin">
            <button class="b-ed" onclick="oEd(<?= $id ?>)">&#9998; Edit</button>
            <button class="b-rm" onclick="oDl(<?= $id ?>)">&#128465; Delete</button>
          </div>

          <!-- Edit -->
          <div class="rc-edit" id="ed<?= $id ?>">
            <form method="POST" action="feedback.php">
              <input type="hidden" name="edit_id" value="<?= $id ?>">
              <label class="ef-l">Edit message</label>
              <textarea class="ef-ta" name="edit_message" required><?= htmlspecialchars($row['message']) ?></textarea>
              <div class="ef-row">
                <div class="ef-sr">
                  <span>Rating</span>
                  <div class="ef-st">
                    <?php for($i=5;$i>=1;$i--): ?>
                      <input type="radio" id="er<?=$id?>s<?=$i?>" name="edit_rating" value="<?=$i?>"<?=$st===$i?' checked':''?>>
                      <label for="er<?=$id?>s<?=$i?>">&#9733;</label>
                    <?php endfor; ?>
                  </div>
                </div>
                <div class="ef-btns">
                  <button type="button" class="b-cn" onclick="cEd(<?= $id ?>)">Cancel</button>
                  <button type="submit" class="b-sv">&#10003; Save</button>
                </div>
              </div>
            </form>
          </div>

          <!-- Delete confirm -->
          <div class="rc-del" id="dl<?= $id ?>">
            <div class="del-row">
              <div class="del-msg">&#9888; Permanently delete this entry?</div>
              <div class="del-btns">
                <button class="b-cn" onclick="cDl(<?= $id ?>)">Cancel</button>
                <form method="POST" action="feedback.php" style="display:inline">
                  <input type="hidden" name="delete_id" value="<?= $id ?>">
                  <button type="submit" class="b-rok">Yes, Delete</button>
                </form>
              </div>
            </div>
          </div>
          <?php endif; ?>
        </div>
        <?php endwhile;
        else: ?>
          <div class="empty"><div class="empty-ico">&#128172;</div><p>No reviews yet — be the first!</p></div>
        <?php endif; ?>
      </div>
    </div>

  </div>
</div>

<a href="https://wa.me/254721386604" class="wa" target="_blank">&#128172;</a>

<!-- ══ ADMIN LOGIN PANEL ══ -->
<div class="lp-ov" id="lpOv">
  <div class="lp-bg" id="lpBg"></div>
  <div class="lp-pane" role="dialog" aria-modal="true">
    <div class="lp-top">
      <div class="lp-brand">
        <div class="lp-bm">N</div>
        <span class="lp-bn"><span class="g">Nutri</span><span class="w">Med</span></span>
      </div>
      <button class="lp-x" id="lpX">&#x2715;</button>
    </div>
    <div class="lp-main">
      <div class="lp-ey">Restricted Access</div>
      <div class="lp-h">Admin Sign In</div>
      <p class="lp-s">Authenticate to unlock edit and delete controls on each review card.</p>
      <?php if ($loginError): ?>
        <div class="lp-err">&#9888;&nbsp; <?= htmlspecialchars($loginError) ?></div>
      <?php endif; ?>
      <form method="POST" action="feedback.php">
        <input type="hidden" name="admin_login_submit" value="1">
        <div class="lp-f">
          <label class="lp-lb" for="lpu">Username or Email</label>
          <input class="lp-in" type="text" id="lpu" name="username" placeholder="admin@nutrimed.co.ke" required autocomplete="username"
            value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
        </div>
        <div class="lp-f">
          <label class="lp-lb" for="lpp">Password</label>
          <div class="lp-pw">
            <input class="lp-in" type="password" id="lpp" name="password" placeholder="••••••••" required autocomplete="current-password" style="padding-right:40px">
            <button type="button" class="lp-eye" id="lpEye">&#128065;</button>
          </div>
        </div>
        <button type="submit" class="lp-btn">Sign In &#8594;</button>
      </form>
      <div class="lp-div">or</div>
      <a href="feedback.php" class="lp-back">&#8592; Back to Feedback</a>
    </div>
    <div class="lp-ft">Authorised personnel only &mdash; <strong>NutriMed Enterprise Ltd</strong></div>
  </div>
</div>

<script>
// edit / delete toggles
function oEd(id){ document.getElementById('dl'+id).classList.remove('on'); document.getElementById('ed'+id).classList.toggle('on'); }
function cEd(id){ document.getElementById('ed'+id).classList.remove('on'); }
function oDl(id){ document.getElementById('ed'+id).classList.remove('on'); document.getElementById('dl'+id).classList.toggle('on'); }
function cDl(id){ document.getElementById('dl'+id).classList.remove('on'); }

// login panel
const lpOv=document.getElementById('lpOv'),lpBg=document.getElementById('lpBg'),lpX=document.getElementById('lpX'),lpEye=document.getElementById('lpEye'),lpp=document.getElementById('lpp');
function oLP(){ lpOv.classList.add('on'); document.body.style.overflow='hidden'; setTimeout(()=>document.getElementById('lpu')?.focus(),420); }
function cLP(){ lpOv.classList.remove('on'); document.body.style.overflow=''; }
document.getElementById('openLP')?.addEventListener('click',oLP);
document.getElementById('drwLP')?.addEventListener('click',e=>{ e.preventDefault(); cDrw(); setTimeout(oLP,320); });
lpX.addEventListener('click',cLP); lpBg.addEventListener('click',cLP);
lpEye?.addEventListener('click',()=>{ const v=lpp.type==='password'; lpp.type=v?'text':'password'; lpEye.innerHTML=v?'&#128065;&#65038;':'&#128065;'; });
document.addEventListener('keydown',e=>{ if(e.key==='Escape'){ cLP(); cDrw(); } });
if(<?= $autoOpenLogin ?>) oLP();

// mobile drawer
const hbtn=document.getElementById('hbtn'),drw=document.getElementById('drw'),dx=document.getElementById('dx'),dbi=document.getElementById('db');
function oDrw(){ drw.classList.add('on'); hbtn.classList.add('on'); document.body.style.overflow='hidden'; }
function cDrw(){ drw.classList.remove('on'); hbtn.classList.remove('on'); document.body.style.overflow=''; }
hbtn.addEventListener('click',oDrw); dx.addEventListener('click',cDrw); dbi.addEventListener('click',cDrw);
</script>
</body>
</html>