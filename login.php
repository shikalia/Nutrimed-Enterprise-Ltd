<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username_or_email = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Allow login by username OR email
    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=? OR email=? LIMIT 1");
    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param("ss", $username_or_email, $username_or_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['role'] = $admin['role'];
            $_SESSION['username'] = $admin['username'];
            header("Location: admin_feedback.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "No account found with that username or email!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="robots" content="noindex,nofollow">
<meta charset="UTF-8">
<title>Admin Login - Nutrimed</title>
<style>
/* ====== Global Styles ====== */
body {
  font-family: Arial, sans-serif;
  background: #f4f6f9;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

/* ====== Navbar ====== */
.navbar {
  display: flex; 
  justify-content: space-between; 
  align-items: center;
  background: #2c3e50; 
  padding: 10px 20px;
  position: sticky; 
  top: 0; 
  z-index: 1000;
}
.navbar img.logo { height:50px; width:auto; }
.nav-links { display: flex; gap:12px; }
.navbar a {
  color: #fff; text-decoration: none; font-size:16px; padding:6px 10px;
  border-radius:4px; transition: all 0.3s;
}
.navbar a:hover { background: rgba(255,255,255,0.15); color:#f39c12; }

/* Hamburger */
.hamburger { display:none; flex-direction: column; cursor: pointer; }
.hamburger div { width:25px; height:3px; background:#fff; margin:4px 0; transition:0.4s; }
@media (max-width:768px) {
  .nav-links { display:none; flex-direction: column; width:100%; background:#34495e; position:absolute; top:60px; left:0; padding:10px 0; }
  .nav-links.active { display:flex; }
  .hamburger { display:flex; }
}

/* ====== Login Box ====== */
.container {
  flex: 1;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 40px 20px;
}
.login-box {
  background: #fff;
  padding: 30px;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  width: 320px;
  text-align: center;
}
h2 { margin-bottom: 20px; color: #2e7d32; }
input[type="text"], input[type="password"] {
  width: 100%;
  padding: 12px;
  margin: 10px 0;
  border: 1px solid #ccc;
  border-radius: 6px;
}
button {
  width: 100%;
  padding: 12px;
  background: #2e7d32;
  color: #fff;
  border: none;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
  margin-top: 10px;
}
button:hover { background: #1b5e20; }

/* Back to Homepage Button */
.btn-back {
  display: inline-block;
  width: 100%;
  padding: 12px;
  margin-top: 10px;
  text-align: center;
  border: 2px solid #2e7d32;
  color: #2e7d32;
  border-radius: 6px;
  font-size: 16px;
  text-decoration: none;
  transition: all 0.3s ease;
}
.btn-back:hover {
  background: #2e7d32;
  color: #fff;
}

/* Error Message */
.error {
  color: red;
  margin-top: 10px;
}
</style>
<script>
function toggleMenu() {
  document.getElementById("navLinks").classList.toggle("active");
}
</script>
</head>
<body>
<!-- Navbar -->
<nav class="navbar">
  <a href="index.php"><img src="WhatsApp Image 2025-09-18 at 19.27.08_568cbf3b.jpg" alt="Nutrimed Logo" class="logo"></a>
  <div class="hamburger" onclick="toggleMenu()">
    <div></div><div></div><div></div>
  </div>
  <div class="nav-links" id="navLinks">
    <a href="index.php">Home</a>
    <a href="about.php">About Us</a>
    <a href="shop.php">Shop</a>
    <a href="contact.php">Contact</a>
    <a href="feedback.php">Feedback</a>
    <a href="profile.php">Management Team</a>
    <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
      <a href="admin_feedback.php">Admin Dashboard</a>
    <?php else: ?>
      <a href="admin_login.php">Admin Login</a>
    <?php endif; ?>
  </div>
</nav>
<script>
function toggleMenu() {
  document.getElementById("navLinks").classList.toggle("active");
}
</script>
<!-- Login Form -->
<div class="container">
  <div class="login-box">
    <h2>Admin Login</h2>
    <form method="post">
      <input type="text" name="username" placeholder="Username or Email" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
    <a href="index.php" class="btn-back">Back to Homepage</a>

    <?php if (!empty($error)): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
