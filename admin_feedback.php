<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include 'db_connect.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php"); exit;
}
if (isset($_GET['logout'])) {
    session_destroy(); header("Location: login.php"); exit;
}

/* ── DELETE PRODUCT ── */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("SELECT image FROM products WHERE product_id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $id); $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $row = $res->fetch_assoc();
            if (!empty($row['image'])) { $fp = __DIR__ . '/' . ltrim($row['image'],'/'); if(file_exists($fp)) @unlink($fp); }
            $conn->query("DELETE FROM products WHERE product_id = $id");
        }
    }
    header("Location: admin_feedback.php?section=products&deleted=1"); exit;
}

/* ── ADD PRODUCT ── */
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_product'])) {
    $name  = $conn->real_escape_string(trim($_POST['name']));
    $desc  = $conn->real_escape_string(trim($_POST['description']));
    $cat   = $conn->real_escape_string(trim($_POST['category'] ?? ''));
    $price = floatval($_POST['price']);
    $offer = $_POST['offer_price']!=='' ? floatval($_POST['offer_price']) : null;
    $stock = intval($_POST['stock'] ?? 0);
    $img   = null;
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error']===0) {
        $dir = "uploads/products/";
        if(!is_dir($dir)) mkdir($dir,0777,true);
        $fn = time()."_".basename($_FILES['image']['name']);
        if(move_uploaded_file($_FILES['image']['tmp_name'],$dir.$fn)) $img = $conn->real_escape_string($dir.$fn);
    }
    $sql = "INSERT INTO products (name,description,category,price,offer_price,stock,image,created_at)
            VALUES ('$name','$desc','$cat','$price',".($offer?"'$offer'":'NULL').",{$stock},".($img?"'$img'":'NULL').",NOW())";
    if($conn->query($sql)) { header("Location: admin_feedback.php?section=products&added=1"); exit; }
    else $flash = ['error', "Error adding product: ".$conn->error];
}

/* ── EDIT / UPDATE PRODUCT ── */
$edit_data = null;
if (isset($_GET['edit'])) {
    $eid = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM products WHERE product_id = $eid");
    if ($res && $res->num_rows > 0) $edit_data = $res->fetch_assoc();
}
if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update_product'])) {
    $id    = intval($_POST['id']);
    $name  = $conn->real_escape_string(trim($_POST['name']));
    $desc  = $conn->real_escape_string(trim($_POST['description']));
    $cat   = $conn->real_escape_string(trim($_POST['category'] ?? ''));
    $price = floatval($_POST['price']);
    $offer = $_POST['offer_price']!=='' ? floatval($_POST['offer_price']) : null;
    $stock = intval($_POST['stock'] ?? 0);
    $img_sql = "";
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error']===0) {
        $dir = "uploads/products/";
        if(!is_dir($dir)) mkdir($dir,0777,true);
        $fn = time()."_".basename($_FILES['image']['name']);
        if(move_uploaded_file($_FILES['image']['tmp_name'],$dir.$fn)) {
            $old = $conn->query("SELECT image FROM products WHERE product_id=$id")->fetch_assoc();
            if(!empty($old['image'])&&file_exists($old['image'])) @unlink($old['image']);
            $img_sql = ", image='".$conn->real_escape_string($dir.$fn)."'";
        }
    }
    $sql = "UPDATE products SET name='$name',description='$desc',category='$cat',price='$price',offer_price=".($offer?"'$offer'":'NULL').",stock='$stock' $img_sql WHERE product_id=$id";
    if($conn->query($sql)) { header("Location: admin_feedback.php?section=products&updated=1"); exit; }
    else $flash = ['error', "Error updating: ".$conn->error];
}

/* ── DOCUMENTS ── */
if (isset($_GET['delete_doc'])) {
    $did = intval($_GET['delete_doc']);
    $res = $conn->query("SELECT filename FROM documents WHERE id=$did");
    if($res && $res->num_rows>0){ $f=$res->fetch_assoc()['filename']; if(file_exists($f)) unlink($f); $conn->query("DELETE FROM documents WHERE id=$did"); }
    header("Location: admin_feedback.php?section=documents&doc_deleted=1"); exit;
}
if (isset($_POST['upload_doc'])) {
    $by = $conn->real_escape_string(trim($_POST['uploaded_by']));
    $dir = "uploads/documents/";
    if(!is_dir($dir)) mkdir($dir,0777,true);
    if(!empty($_FILES['document']['name'])) {
        $fn = time()."_".basename($_FILES['document']['name']);
        $tf = $dir.$fn;
        if(move_uploaded_file($_FILES['document']['tmp_name'],$tf)) {
            $stmt = $conn->prepare("INSERT INTO documents (filename,uploaded_by,uploaded_at) VALUES (?,?,NOW())");
            $stmt->bind_param("ss",$tf,$by); $stmt->execute();
            header("Location: admin_feedback.php?section=documents&uploaded=1"); exit;
        }
    }
    $flash = ['error','Upload failed.'];
}

/* ── DELETE CONTACT / FEEDBACK ── */
if (isset($_GET['delete_contact'])) { $conn->query("DELETE FROM contacts WHERE id=".intval($_GET['delete_contact'])); header("Location: admin_feedback.php?section=contacts&deleted=1"); exit; }
if (isset($_GET['delete_feedback'])) { $conn->query("DELETE FROM feedback WHERE id=".intval($_GET['delete_feedback'])); header("Location: admin_feedback.php?section=feedback&deleted=1"); exit; }

/* ── KPI COUNTS ── */
$cnt = fn($tbl,$where='1') => (int)($conn->query("SELECT COUNT(*) c FROM $tbl WHERE $where")?->fetch_assoc()['c'] ?? 0);
$kpi_products  = $cnt('products');
$kpi_feedback  = $cnt('feedback');
$kpi_contacts  = $cnt('contacts');
$kpi_new_contacts = $cnt('contacts','DATE(created_at)=CURDATE()');
$kpi_docs      = $conn->query("SHOW TABLES LIKE 'documents'") && $conn->query("SHOW TABLES LIKE 'documents'")->num_rows > 0 ? $cnt('documents') : 0;

/* ── FLASH from redirect ── */
if (!isset($flash)) {
    if(isset($_GET['added']))     $flash=['success','Product added successfully.'];
    elseif(isset($_GET['updated'])) $flash=['success','Product updated successfully.'];
    elseif(isset($_GET['deleted'])) $flash=['success','Item deleted.'];
    elseif(isset($_GET['uploaded'])) $flash=['success','Document uploaded.'];
    elseif(isset($_GET['doc_deleted'])) $flash=['success','Document deleted.'];
}

$activeSection = $_GET['section'] ?? 'products';
$adminName = $_SESSION['username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | NutriMed</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
/* ── TOKENS ─────────────────────────────────────── */
:root{
  --forest:#0a2116;--forest2:#0f2d1e;--forest3:#163d28;
  --green:#22c55e;--green2:#16a34a;--lime:#84cc16;
  --cream:#f7fdf9;--cream2:#edf7f1;
  --charcoal:#0d1710;--text-d:#0d1f12;--text-m:#3d5c47;--text-l:#7da88a;
  --red:#dc2626;--red-bg:#fef2f2;--gold:#d4a017;--gold-bg:#fffbeb;
  --surface:#fff;--border:rgba(34,197,94,.12);--border2:#d8e8df;
  --sh:0 2px 16px rgba(0,0,0,.06);--sh2:0 8px 32px rgba(0,0,0,.1);
  --sb:260px;--top:64px;--r:8px;--r2:14px;
}
*,*::before,*::after{margin:0;padding:0;box-sizing:border-box}
html,body{height:100%;font-family:'Syne',sans-serif;background:var(--cream);color:var(--text-d);font-size:14px}
a{text-decoration:none;color:inherit}
img{display:block;max-width:100%}
button,input,select,textarea{font-family:inherit}
::-webkit-scrollbar{width:4px}
::-webkit-scrollbar-thumb{background:var(--green2);border-radius:3px}

/* ── TOP BAR ─────────────────────────────────────── */
.topbar{
  position:fixed;top:0;left:0;right:0;z-index:200;
  height:var(--top);
  background:var(--surface);
  border-bottom:1px solid var(--border2);
  display:flex;align-items:center;justify-content:space-between;
  padding:0 24px 0 calc(var(--sb) + 24px);
  box-shadow:var(--sh);
}
.topbar-left{display:flex;align-items:center;gap:12px}
.topbar-title{font-size:1rem;font-weight:700;color:var(--text-d)}
.topbar-right{display:flex;align-items:center;gap:12px}
.topbar-admin{display:flex;align-items:center;gap:10px}
.topbar-av{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--forest),var(--forest2));display:grid;place-items:center;font-size:.9rem;font-weight:800;color:var(--green)}
.topbar-name{font-size:.82rem;font-weight:700;color:var(--text-d)}
.topbar-role{font-size:.66rem;color:var(--text-l)}
.logout-btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;background:rgba(220,38,38,.08);border:1px solid rgba(220,38,38,.2);border-radius:var(--r);color:var(--red);font-size:.74rem;font-weight:700;transition:all .2s}
.logout-btn:hover{background:var(--red);color:#fff}

/* Hamburger (mobile) */
.top-ham{display:none;flex-direction:column;gap:4px;width:38px;height:38px;padding:9px;border-radius:var(--r);border:1px solid var(--border2);background:transparent;cursor:pointer;position:fixed;top:13px;left:14px;z-index:300}
.top-ham span{display:block;height:2px;border-radius:2px;background:var(--text-d);transition:all .3s;transform-origin:center}
.top-ham.open span:nth-child(1){transform:translateY(6px) rotate(45deg)}
.top-ham.open span:nth-child(2){opacity:0}
.top-ham.open span:nth-child(3){transform:translateY(-6px) rotate(-45deg)}

/* ── SIDEBAR ─────────────────────────────────────── */
.sidebar{
  position:fixed;top:0;left:0;bottom:0;
  width:var(--sb);z-index:250;
  background:var(--forest);
  display:flex;flex-direction:column;
  overflow-y:auto;
  transition:transform .35s cubic-bezier(.4,0,.2,1);
}
.sb-brand{
  display:flex;align-items:center;gap:10px;
  padding:20px 18px 18px;
  border-bottom:1px solid rgba(255,255,255,.07);
  flex-shrink:0;
}
.sb-brand-img{height:38px;width:auto;object-fit:contain;filter:brightness(0) invert(1)}
.sb-brand-text{font-size:.95rem;font-weight:800;line-height:1.15}
.sb-brand-text .n-med{color:var(--green)}
.sb-brand-text .n-tri{color:rgba(255,255,255,.55)}
.sb-brand-sub{font-size:.58rem;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.35);margin-top:2px}

.sb-section-label{
  padding:14px 18px 6px;
  font-size:.58rem;font-weight:700;letter-spacing:.16em;text-transform:uppercase;
  color:rgba(255,255,255,.28);
}
.sb-nav{flex:1;padding:6px 10px}
.sb-link{
  display:flex;align-items:center;gap:12px;
  padding:11px 12px;border-radius:var(--r);
  margin-bottom:2px;
  font-size:.84rem;font-weight:500;color:rgba(255,255,255,.65);
  cursor:pointer;transition:all .2s;border:none;background:none;width:100%;text-align:left;
}
.sb-link:hover{background:rgba(255,255,255,.07);color:#fff}
.sb-link.active{background:rgba(34,197,94,.16);color:#fff;font-weight:700}
.sb-link.active .sb-icon{color:var(--green)}
.sb-icon{width:18px;height:18px;flex-shrink:0;display:grid;place-items:center;font-size:1rem;opacity:.8}
.sb-link.active .sb-icon{opacity:1}
.sb-badge{margin-left:auto;background:var(--green2);color:#fff;font-size:.6rem;font-weight:800;padding:2px 7px;border-radius:20px;min-width:20px;text-align:center}
.sb-link.active .sb-badge{background:rgba(255,255,255,.25)}

.sb-foot{padding:12px 10px 20px;border-top:1px solid rgba(255,255,255,.07);flex-shrink:0}
.sb-logout{display:flex;align-items:center;gap:12px;padding:11px 12px;border-radius:var(--r);color:rgba(255,100,100,.8);font-size:.84rem;font-weight:600;transition:all .2s}
.sb-logout:hover{background:rgba(220,38,38,.12);color:#fff}

/* ── OVERLAY ─────────────────────────────────────── */
.sb-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:240;backdrop-filter:blur(3px)}
.sb-overlay.open{display:block}

/* ── MAIN ────────────────────────────────────────── */
.main{
  margin-left:var(--sb);
  padding-top:var(--top);
  min-height:100vh;
  display:flex;flex-direction:column;
}
.content{flex:1;padding:28px 28px 48px}

/* ── FLASH ───────────────────────────────────────── */
.flash{display:flex;align-items:center;gap:10px;padding:12px 16px;border-radius:var(--r);margin-bottom:22px;font-size:.84rem;font-weight:600}
.flash-success{background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.3);color:var(--green2)}
.flash-error{background:var(--red-bg);border:1px solid rgba(220,38,38,.3);color:var(--red)}

/* ── PAGE HEADER ─────────────────────────────────── */
.page-hd{margin-bottom:24px}
.page-hd h1{font-size:1.6rem;font-weight:800;color:var(--text-d);margin-bottom:4px}
.page-hd p{font-size:.84rem;color:var(--text-l)}

/* ── KPI CARDS ───────────────────────────────────── */
.kpi-row{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:28px}
.kpi-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r2);padding:20px;box-shadow:var(--sh);display:flex;flex-direction:column;gap:10px;cursor:pointer;transition:all .25s}
.kpi-card:hover{transform:translateY(-3px);box-shadow:var(--sh2);border-color:rgba(34,197,94,.3)}
.kpi-top{display:flex;align-items:flex-start;justify-content:space-between}
.kpi-lbl{font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--text-l)}
.kpi-icon{width:36px;height:36px;border-radius:9px;display:grid;place-items:center;font-size:1.1rem;flex-shrink:0}
.ki-g{background:rgba(34,197,94,.12)}.ki-b{background:rgba(59,130,246,.12)}.ki-o{background:rgba(245,158,11,.12)}.ki-r{background:rgba(220,38,38,.1)}
.kpi-val{font-size:2rem;font-weight:800;color:var(--text-d);line-height:1}
.kpi-sub{font-size:.72rem;color:var(--text-l)}

/* ── SECTION ─────────────────────────────────────── */
.sec{display:none}.sec.active{display:block}

/* ── CARD ────────────────────────────────────────── */
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r2);box-shadow:var(--sh);overflow:hidden;margin-bottom:22px}
.card-hd{padding:18px 22px 14px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px}
.card-hd-title{font-size:.96rem;font-weight:700;color:var(--text-d)}
.card-hd-sub{font-size:.76rem;color:var(--text-l);margin-top:2px}
.card-body{padding:22px}

/* ── FORM GRID ───────────────────────────────────── */
.form-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:14px}
.form-grid.cols3{grid-template-columns:repeat(3,1fr)}
.form-grid.full{grid-template-columns:1fr}
.fg{display:flex;flex-direction:column;gap:6px}
.fg.span2{grid-column:span 2}
.fg.span3{grid-column:span 3}
.fg label{font-size:.66rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--text-m)}
.fg label .req{color:var(--green2)}
.fi{padding:10px 13px;border:1.5px solid var(--border2);border-radius:var(--r);font-size:.85rem;color:var(--text-d);background:var(--cream);outline:none;transition:all .2s;width:100%}
.fi:focus{border-color:var(--green);box-shadow:0 0 0 3px rgba(34,197,94,.1);background:#fff}
.fi::placeholder{color:var(--text-l)}
textarea.fi{resize:vertical;min-height:90px;line-height:1.6}

/* ── FORM ACTIONS ────────────────────────────────── */
.form-actions{display:flex;align-items:center;gap:10px;margin-top:18px;flex-wrap:wrap}
.btn{display:inline-flex;align-items:center;gap:7px;padding:10px 20px;border-radius:var(--r);font-size:.8rem;font-weight:700;letter-spacing:.04em;cursor:pointer;transition:all .2s;border:none}
.btn-primary{background:linear-gradient(135deg,var(--forest2),var(--forest));color:#fff;box-shadow:0 4px 14px rgba(10,33,22,.2)}
.btn-primary:hover{background:linear-gradient(135deg,var(--green2),var(--green));box-shadow:0 6px 20px rgba(34,197,94,.3)}
.btn-ghost{background:transparent;color:var(--text-m);border:1.5px solid var(--border2)}
.btn-ghost:hover{border-color:var(--green2);color:var(--green2)}
.btn-danger{background:var(--red-bg);color:var(--red);border:1px solid rgba(220,38,38,.25)}
.btn-danger:hover{background:var(--red);color:#fff}
.btn-sm{padding:7px 14px;font-size:.72rem}

/* Current image preview */
.img-preview{width:72px;height:72px;border-radius:var(--r);object-fit:contain;border:1px solid var(--border);background:var(--cream2);padding:4px;margin-top:4px}

/* ── TABLE ───────────────────────────────────────── */
.tbl-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse;min-width:600px}
thead th{padding:10px 14px;font-size:.66rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--text-l);text-align:left;border-bottom:1.5px solid var(--border2);white-space:nowrap;background:var(--cream)}
tbody td{padding:13px 14px;font-size:.82rem;border-bottom:1px solid var(--border);vertical-align:middle;color:var(--text-d)}
tbody tr:hover td{background:#fafdf9}
tbody tr:last-child td{border-bottom:none}
.td-img{width:60px;height:54px;object-fit:contain;border-radius:var(--r);border:1px solid var(--border);background:var(--cream2);padding:3px}
.td-bold{font-weight:700}
.td-muted{color:var(--text-l);font-size:.76rem}
.td-actions{display:flex;align-items:center;gap:8px;white-space:nowrap}

/* Badges */
.bdg{display:inline-flex;align-items:center;padding:3px 10px;border-radius:20px;font-size:.66rem;font-weight:700;white-space:nowrap}
.bdg-green{background:rgba(34,197,94,.12);color:var(--green2)}
.bdg-red{background:var(--red-bg);color:var(--red)}
.bdg-gold{background:var(--gold-bg);color:#92400e}
.bdg-grey{background:var(--cream2);color:var(--text-l)}

/* Product card in enquiry view */
.product-enquiry-tag{display:inline-flex;align-items:center;gap:6px;padding:5px 12px;background:rgba(34,197,94,.1);border:1px solid rgba(34,197,94,.2);border-radius:20px;font-size:.72rem;font-weight:700;color:var(--green2);white-space:nowrap;max-width:200px;overflow:hidden;text-overflow:ellipsis}

/* Empty state */
.empty{padding:52px 20px;text-align:center}
.empty-icon{font-size:2.8rem;margin-bottom:12px}
.empty h3{font-size:1.1rem;font-weight:700;color:var(--text-d);margin-bottom:6px}
.empty p{font-size:.82rem;color:var(--text-l)}

/* ── FILE UPLOAD ─────────────────────────────────── */
.file-zone{
  border:2px dashed var(--border2);border-radius:var(--r2);
  padding:28px 20px;text-align:center;cursor:pointer;
  transition:all .2s;background:var(--cream);
}
.file-zone:hover{border-color:var(--green);background:var(--cream2)}
.file-zone-icon{font-size:2rem;margin-bottom:8px}
.file-zone p{font-size:.8rem;color:var(--text-m);margin-bottom:4px}
.file-zone small{font-size:.7rem;color:var(--text-l)}

/* Inline doc row */
.doc-icon{font-size:1.5rem}

/* ── RESPONSIVE ──────────────────────────────────── */
@media(max-width:1024px){
  .kpi-row{grid-template-columns:repeat(2,1fr)}
  .form-grid.cols3{grid-template-columns:1fr 1fr}
  .fg.span3{grid-column:span 2}
}
@media(max-width:768px){
  :root{--sb:260px}
  .sidebar{transform:translateX(-100%)}
  .sidebar.open{transform:translateX(0)}
  .main{margin-left:0}
  .topbar{padding:0 14px 0 60px}
  .top-ham{display:flex}
  .kpi-row{grid-template-columns:1fr 1fr;gap:12px}
  .content{padding:18px 16px 40px}
  .form-grid{grid-template-columns:1fr}
  .fg.span2,.fg.span3{grid-column:auto}
  .form-grid.cols3{grid-template-columns:1fr}
}
@media(max-width:480px){
  .kpi-row{grid-template-columns:1fr}
  .kpi-val{font-size:1.6rem}
}
</style>
</head>
<body>

<!-- MOBILE HAMBURGER -->
<button class="top-ham" id="hamBtn"><span></span><span></span><span></span></button>

<!-- SIDEBAR OVERLAY -->
<div class="sb-overlay" id="sbOverlay"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
  <div class="sb-brand">
    <img class="sb-brand-img" src="homepage3.jpg" alt="NutriMed">
    <div>
      <div class="sb-brand-text"><span class="n-med">Nu</span><span class="n-tri">tri</span><span class="n-med">Med</span></div>
      <div class="sb-brand-sub">Admin Panel</div>
    </div>
  </div>

  <div class="sb-section-label">Management</div>
  <nav class="sb-nav">
    <button class="sb-link <?= $activeSection==='products'?'active':'' ?>" onclick="showSection('products')">
      <span class="sb-icon">🛒</span> Products
      <span class="sb-badge"><?= $kpi_products ?></span>
    </button>
    <button class="sb-link <?= $activeSection==='contacts'?'active':'' ?>" onclick="showSection('contacts')">
      <span class="sb-icon">📞</span> Enquiries
      <?php if($kpi_new_contacts>0): ?><span class="sb-badge"><?= $kpi_new_contacts ?> new</span><?php endif; ?>
    </button>
    <button class="sb-link <?= $activeSection==='feedback'?'active':'' ?>" onclick="showSection('feedback')">
      <span class="sb-icon">💬</span> Feedback
      <span class="sb-badge"><?= $kpi_feedback ?></span>
    </button>
    <button class="sb-link <?= $activeSection==='documents'?'active':'' ?>" onclick="showSection('documents')">
      <span class="sb-icon">📂</span> Documents
    </button>
  </nav>

  <div class="sb-foot">
    <a href="index.php" class="sb-link">
      <span class="sb-icon">🌐</span> View Website
    </a>
    <a href="?logout=true" class="sb-logout">
      <span class="sb-icon">🚪</span> Logout
    </a>
  </div>
</aside>

<!-- TOP BAR -->
<header class="topbar">
  <div class="topbar-left">
    <div class="topbar-title" id="topbarTitle">Dashboard</div>
  </div>
  <div class="topbar-right">
    <div class="topbar-admin">
      <div class="topbar-av"><?= strtoupper(substr($adminName,0,1)) ?></div>
      <div>
        <div class="topbar-name"><?= htmlspecialchars($adminName) ?></div>
        <div class="topbar-role">Administrator</div>
      </div>
    </div>
    <a href="?logout=true" class="logout-btn">🚪 Logout</a>
  </div>
</header>

<!-- MAIN -->
<div class="main">
<div class="content">

<?php if(isset($flash)): ?>
<div class="flash flash-<?= $flash[0] ?>">
  <?= $flash[0]==='success'?'✅':'⚠️' ?> <?= htmlspecialchars($flash[1]) ?>
</div>
<?php endif; ?>

<!-- KPI ROW -->
<div class="kpi-row">
  <div class="kpi-card" onclick="showSection('products')">
    <div class="kpi-top"><div class="kpi-lbl">Products</div><div class="kpi-icon ki-g">🛒</div></div>
    <div class="kpi-val"><?= $kpi_products ?></div>
    <div class="kpi-sub">Listed in shop</div>
  </div>
  <div class="kpi-card" onclick="showSection('contacts')">
    <div class="kpi-top"><div class="kpi-lbl">Enquiries</div><div class="kpi-icon ki-b">📞</div></div>
    <div class="kpi-val"><?= $kpi_contacts ?></div>
    <div class="kpi-sub"><?= $kpi_new_contacts ?> new today</div>
  </div>
  <div class="kpi-card" onclick="showSection('feedback')">
    <div class="kpi-top"><div class="kpi-lbl">Feedback</div><div class="kpi-icon ki-o">💬</div></div>
    <div class="kpi-val"><?= $kpi_feedback ?></div>
    <div class="kpi-sub">Customer messages</div>
  </div>
  <div class="kpi-card" onclick="showSection('documents')">
    <div class="kpi-top"><div class="kpi-lbl">Documents</div><div class="kpi-icon ki-r">📂</div></div>
    <div class="kpi-val"><?= $kpi_docs ?></div>
    <div class="kpi-sub">Uploaded files</div>
  </div>
</div>

<!-- ══ PRODUCTS SECTION ══ -->
<div id="products" class="sec <?= $activeSection==='products'?'active':'' ?>">

  <div class="page-hd">
    <h1><?= $edit_data ? '✏️ Edit Product' : '🛒 Manage Products' ?></h1>
    <p><?= $edit_data ? 'Update the product details below.' : 'Add new products and manage your existing catalogue.' ?></p>
  </div>

  <!-- ADD / EDIT FORM -->
  <div class="card">
    <div class="card-hd">
      <div>
        <div class="card-hd-title"><?= $edit_data ? 'Edit Product' : 'Add New Product' ?></div>
        <div class="card-hd-sub"><?= $edit_data ? 'Editing: '.htmlspecialchars($edit_data['name']) : 'Fill in product details then click Add.' ?></div>
      </div>
      <?php if($edit_data): ?>
      <a href="admin_feedback.php?section=products" class="btn btn-ghost btn-sm">✕ Cancel Edit</a>
      <?php endif; ?>
    </div>
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <?php if($edit_data): ?><input type="hidden" name="id" value="<?= $edit_data['product_id'] ?>"><?php endif; ?>
        <div class="form-grid">
          <div class="fg">
            <label>Product Name <span class="req">*</span></label>
            <input class="fi" type="text" name="name" placeholder="e.g. Quimitox Safe" required value="<?= htmlspecialchars($edit_data['name'] ?? '') ?>">
          </div>
          <div class="fg">
            <label>Category</label>
            <input class="fi" type="text" name="category" placeholder="e.g. Mycotoxin Binder" value="<?= htmlspecialchars($edit_data['category'] ?? '') ?>">
          </div>
          <div class="fg">
            <label>Price (KES) <span class="req">*</span></label>
            <input class="fi" type="number" step="0.01" name="price" placeholder="0.00" required value="<?= htmlspecialchars($edit_data['price'] ?? '') ?>">
          </div>
          <div class="fg">
            <label>Offer Price (KES)</label>
            <input class="fi" type="number" step="0.01" name="offer_price" placeholder="Leave blank if no offer" value="<?= htmlspecialchars($edit_data['offer_price'] ?? '') ?>">
          </div>
          <div class="fg">
            <label>Stock Quantity</label>
            <input class="fi" type="number" name="stock" placeholder="0" value="<?= htmlspecialchars($edit_data['stock'] ?? '0') ?>">
          </div>
          <div class="fg">
            <label>Product Image</label>
            <input class="fi" type="file" name="image" accept="image/*">
            <?php if(!empty($edit_data['image'])): ?>
            <img class="img-preview" src="<?= htmlspecialchars($edit_data['image']) ?>" alt="Current image">
            <?php endif; ?>
          </div>
          <div class="fg span2">
            <label>Description <span class="req">*</span></label>
            <textarea class="fi" name="description" rows="3" placeholder="Describe the product…" required><?= htmlspecialchars($edit_data['description'] ?? '') ?></textarea>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" name="<?= $edit_data?'update_product':'add_product' ?>" class="btn btn-primary">
            <?= $edit_data ? '💾 Update Product' : '➕ Add Product' ?>
          </button>
          <?php if($edit_data): ?>
          <a href="admin_feedback.php?section=products" class="btn btn-ghost">Cancel</a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>

  <!-- PRODUCTS TABLE -->
  <div class="card">
    <div class="card-hd">
      <div>
        <div class="card-hd-title">All Products</div>
        <div class="card-hd-sub"><?= $kpi_products ?> product<?= $kpi_products!=1?'s':'' ?> in catalogue</div>
      </div>
    </div>
    <div class="tbl-wrap">
      <?php
      $products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
      if ($products && $products->num_rows > 0):
      ?>
      <table>
        <thead>
          <tr>
            <th style="width:68px">Image</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Offer</th>
            <th>Stock</th>
            <th>Added</th>
            <th style="width:120px">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while($p = $products->fetch_assoc()): ?>
          <tr>
            <td><?= $p['image'] ? "<img class='td-img' src='".htmlspecialchars($p['image'])."' alt=''>" : '<span style="color:var(--text-l);font-size:1.5rem">📦</span>' ?></td>
            <td><div class="td-bold"><?= htmlspecialchars($p['name']) ?></div><div class="td-muted" style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars($p['description']) ?></div></td>
            <td><?= !empty($p['category']) ? '<span class="bdg bdg-green">'.htmlspecialchars($p['category']).'</span>' : '<span class="bdg bdg-grey">—</span>' ?></td>
            <td class="td-bold">KES <?= number_format($p['price'],0) ?></td>
            <td><?= $p['offer_price'] ? '<span class="bdg bdg-gold">KES '.number_format($p['offer_price'],0).'</span>' : '<span class="td-muted">—</span>' ?></td>
            <td><?php
              $stk = (int)($p['stock'] ?? 0);
              $cls = $stk>10?'bdg-green':($stk>0?'bdg-gold':'bdg-red');
              echo "<span class='bdg $cls'>$stk</span>";
            ?></td>
            <td class="td-muted"><?= date('d M Y', strtotime($p['created_at'])) ?></td>
            <td>
              <div class="td-actions">
                <a href="?edit=<?= $p['product_id'] ?>&section=products" class="btn btn-ghost btn-sm">✏️ Edit</a>
                <a href="?delete=<?= $p['product_id'] ?>&section=products" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product? This cannot be undone.')">🗑️</a>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <?php else: ?>
      <div class="empty"><div class="empty-icon">📦</div><h3>No products yet</h3><p>Add your first product using the form above.</p></div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ══ CONTACTS / ENQUIRIES SECTION ══ -->
<div id="contacts" class="sec <?= $activeSection==='contacts'?'active':'' ?>">

  <div class="page-hd">
    <h1>📞 Customer Enquiries</h1>
    <p>Messages from customers who enquired about products from the shop.</p>
  </div>

  <div class="card">
    <div class="card-hd">
      <div>
        <div class="card-hd-title">All Enquiries</div>
        <div class="card-hd-sub"><?= $kpi_contacts ?> total · <?= $kpi_new_contacts ?> received today</div>
      </div>
    </div>
    <div class="tbl-wrap">
      <?php
      // Fetch contacts — include the products field which stores the product name from shop
      $contacts = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
      if ($contacts && $contacts->num_rows > 0):
      ?>
      <table>
        <thead>
          <tr>
            <th>Customer</th>
            <th>Contact</th>
            <th>Product(s) Enquired</th>
            <th>Message</th>
            <th>Received</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while($x = $contacts->fetch_assoc()):
            $productField = trim($x['products'] ?? ($x['product'] ?? ''));
          ?>
          <tr>
            <td>
              <div class="td-bold"><?= htmlspecialchars($x['name'] ?? '—') ?></div>
              <?php if(!empty($x['county'])): ?><div class="td-muted">📍 <?= htmlspecialchars($x['county']) ?></div><?php endif; ?>
            </td>
            <td>
              <div><?= htmlspecialchars($x['phone'] ?? '—') ?></div>
              <?php if(!empty($x['email'])): ?><div class="td-muted"><?= htmlspecialchars($x['email']) ?></div><?php endif; ?>
            </td>
            <td>
              <?php if (!empty($productField)):
                // May be comma-separated — render each as a tag
                $prods = array_filter(array_map('trim', explode(',', $productField)));
                foreach($prods as $pr): ?>
                <span class="product-enquiry-tag">🛒 <?= htmlspecialchars($pr) ?></span><br>
              <?php endforeach;
              else: ?>
                <span class="td-muted">General enquiry</span>
              <?php endif; ?>
            </td>
            <td style="max-width:240px">
              <div style="font-size:.82rem;color:var(--text-m);line-height:1.55;word-break:break-word">
                <?= nl2br(htmlspecialchars($x['message'] ?? '—')) ?>
              </div>
            </td>
            <td>
              <div class="td-bold" style="font-size:.78rem"><?= date('d M Y', strtotime($x['created_at'])) ?></div>
              <div class="td-muted"><?= date('H:i', strtotime($x['created_at'])) ?></div>
            </td>
            <td>
              <div class="td-actions">
                <?php if(!empty($x['phone'])): ?>
                <a href="tel:<?= htmlspecialchars($x['phone']) ?>" class="btn btn-ghost btn-sm">📞 Call</a>
                <?php endif; ?>
                <a href="?delete_contact=<?= $x['id'] ?>&section=contacts" class="btn btn-danger btn-sm" onclick="return confirm('Delete this enquiry?')">🗑️</a>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <?php else: ?>
      <div class="empty"><div class="empty-icon">📞</div><h3>No enquiries yet</h3><p>Customer messages from the contact form will appear here.</p></div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ══ FEEDBACK SECTION ══ -->
<div id="feedback" class="sec <?= $activeSection==='feedback'?'active':'' ?>">

  <div class="page-hd">
    <h1>💬 Customer Feedback</h1>
    <p>Reviews and feedback submitted by customers.</p>
  </div>

  <div class="card">
    <div class="card-hd">
      <div class="card-hd-title">All Feedback</div>
    </div>
    <div class="tbl-wrap">
      <?php
      $fb = $conn->query("SELECT * FROM feedback ORDER BY created_at DESC");
      if ($fb && $fb->num_rows > 0):
      ?>
      <table>
        <thead>
          <tr>
            <th>Customer</th>
            <th>Contact</th>
            <th>Product</th>
            <th>Message</th>
            <th>Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while($f = $fb->fetch_assoc()): ?>
          <tr>
            <td><div class="td-bold"><?= htmlspecialchars($f['name'] ?? '—') ?></div></td>
            <td>
              <div><?= htmlspecialchars($f['phone'] ?? '—') ?></div>
              <?php if(!empty($f['email'])): ?><div class="td-muted"><?= htmlspecialchars($f['email']) ?></div><?php endif; ?>
            </td>
            <td>
              <?php if(!empty($f['product'])): ?>
              <span class="product-enquiry-tag">🛒 <?= htmlspecialchars($f['product']) ?></span>
              <?php else: ?><span class="td-muted">—</span><?php endif; ?>
            </td>
            <td style="max-width:260px"><div style="font-size:.82rem;color:var(--text-m);line-height:1.55"><?= nl2br(htmlspecialchars($f['message'] ?? '—')) ?></div></td>
            <td><div class="td-bold" style="font-size:.78rem"><?= date('d M Y', strtotime($f['created_at'])) ?></div></td>
            <td><a href="?delete_feedback=<?= $f['id'] ?>&section=feedback" class="btn btn-danger btn-sm" onclick="return confirm('Delete this feedback?')">🗑️ Delete</a></td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <?php else: ?>
      <div class="empty"><div class="empty-icon">💬</div><h3>No feedback yet</h3><p>Customer feedback will appear here when submitted.</p></div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ══ DOCUMENTS SECTION ══ -->
<div id="documents" class="sec <?= $activeSection==='documents'?'active':'' ?>">

  <div class="page-hd">
    <h1>📂 Documents</h1>
    <p>Upload and manage internal documents, certificates, and files.</p>
  </div>

  <!-- Upload form -->
  <div class="card">
    <div class="card-hd">
      <div class="card-hd-title">Upload New Document</div>
    </div>
    <div class="card-body">
      <form method="POST" enctype="multipart/form-data">
        <div class="form-grid">
          <div class="fg">
            <label>Your Name <span class="req">*</span></label>
            <input class="fi" type="text" name="uploaded_by" placeholder="Who is uploading?" required>
          </div>
          <div class="fg">
            <label>File <span class="req">*</span></label>
            <input class="fi" type="file" name="document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
          </div>
        </div>
        <div class="form-actions">
          <button type="submit" name="upload_doc" class="btn btn-primary">⬆️ Upload Document</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Documents table -->
  <div class="card">
    <div class="card-hd"><div class="card-hd-title">All Documents</div></div>
    <div class="tbl-wrap">
      <?php
      $docsTbl = $conn->query("SHOW TABLES LIKE 'documents'");
      $docs = $docsTbl && $docsTbl->num_rows>0 ? $conn->query("SELECT * FROM documents ORDER BY uploaded_at DESC") : null;
      if ($docs && $docs->num_rows > 0):
      ?>
      <table>
        <thead>
          <tr><th>File Name</th><th>Type</th><th>Uploaded By</th><th>Date</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php while($doc = $docs->fetch_assoc()):
            $fn  = basename($doc['filename']);
            $ext = strtolower(pathinfo($fn, PATHINFO_EXTENSION));
            $ico = in_array($ext,['jpg','jpeg','png']) ? '🖼️' : ($ext==='pdf'?'📕':(in_array($ext,['doc','docx'])?'📘':'📄'));
          ?>
          <tr>
            <td><div class="td-bold"><?= htmlspecialchars($fn) ?></div></td>
            <td><span class="bdg bdg-grey"><?= $ico ?> .<?= $ext ?></span></td>
            <td><?= htmlspecialchars($doc['uploaded_by']) ?></td>
            <td class="td-muted"><?= date('d M Y', strtotime($doc['uploaded_at'])) ?></td>
            <td>
              <div class="td-actions">
                <a href="<?= htmlspecialchars($doc['filename']) ?>" target="_blank" class="btn btn-ghost btn-sm">👁️ View</a>
                <a href="<?= htmlspecialchars($doc['filename']) ?>" download class="btn btn-ghost btn-sm">⬇️</a>
                <a href="?delete_doc=<?= $doc['id'] ?>&section=documents" class="btn btn-danger btn-sm" onclick="return confirm('Delete this document?')">🗑️</a>
              </div>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
      <?php else: ?>
      <div class="empty"><div class="empty-icon">📂</div><h3>No documents yet</h3><p>Upload certificates, product sheets, and other files using the form above.</p></div>
      <?php endif; ?>
    </div>
  </div>

</div>
</div><!-- /content -->
</div><!-- /main -->

<script>
/* ── Section switching ── */
const sections = ['products','contacts','feedback','documents'];
const titles   = {products:'Products',contacts:'Customer Enquiries',feedback:'Feedback',documents:'Documents'};

function showSection(id) {
  sections.forEach(s => {
    document.getElementById(s)?.classList.toggle('active', s===id);
  });
  document.querySelectorAll('.sb-link').forEach(b => {
    b.classList.toggle('active', b.getAttribute('onclick')?.includes(`'${id}'`));
  });
  document.getElementById('topbarTitle').textContent = titles[id] || 'Dashboard';
  // Update URL without reload
  const url = new URL(window.location);
  url.searchParams.set('section', id);
  window.history.replaceState({}, '', url);
  // Close sidebar on mobile after click
  closeSidebar();
}

/* ── Sidebar mobile ── */
const hamBtn   = document.getElementById('hamBtn');
const sidebar  = document.getElementById('sidebar');
const overlay  = document.getElementById('sbOverlay');

function openSidebar()  { hamBtn.classList.add('open'); sidebar.classList.add('open'); overlay.classList.add('open'); document.body.style.overflow='hidden'; }
function closeSidebar() {
  if(window.innerWidth > 768) return;
  hamBtn.classList.remove('open'); sidebar.classList.remove('open'); overlay.classList.remove('open'); document.body.style.overflow='';
}

hamBtn.addEventListener('click', () => sidebar.classList.contains('open') ? closeSidebar() : openSidebar());
overlay.addEventListener('click', closeSidebar);
document.addEventListener('keydown', e => { if(e.key==='Escape') closeSidebar(); });

/* ── Init from URL param ── */
const initSection = new URLSearchParams(window.location.search).get('section') || 'products';
showSection(initSection);

/* ── Auto-dismiss flash after 5s ── */
const flash = document.querySelector('.flash');
if (flash) setTimeout(() => { flash.style.transition='opacity .6s'; flash.style.opacity='0'; setTimeout(()=>flash.remove(),600); }, 5000);
</script>
</body>
</html>