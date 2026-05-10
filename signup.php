<?php
include "db.php";
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Sign Up - Siyapatha</title>

  <link rel="stylesheet" href="css/signup.css">
</head>

<body>

<!-- ================= NAV ================= -->
<nav>
  <h2>සියපත</h2>

  <!-- MENU TOGGLE -->
  <div class="menu-toggle" id="menu-toggle">☰</div>

  <ul id="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="class.html">Classes</a></li>
    <li><a href="about.html">About</a></li>
    <li><a href="contact.html">Contact</a></li>
    <li><a href="login.php" class="login">Login</a></li>
    <li><a href="signup.php" class="signup active">Signup</a></li>
  </ul>
</nav>

<!-- ================= SIGNUP BOX ================= -->
<div class="login-box">

  <h2>Create Account</h2>

  <form method="POST">

    <div class="input-box">
      <input type="text" name="fullname" required>
      <label>Full Name</label>
    </div>

    <div class="input-box">
      <input type="text" name="username" required>
      <label>Username</label>
    </div>

    <div class="input-box">
      <input type="email" name="email" required>
      <label>Email</label>
    </div>

    <div class="input-box">
      <input type="password" name="password" required>
      <label>Password</label>
    </div>

    <div class="input-box">
      <input type="password" name="cpassword" required>
      <label>Confirm Password</label>
    </div>

    <button type="submit" name="signup">Create Account</button>

    <p class="register">
      Already have an account? <a href="login.php">Login</a>
    </p>

  </form>

<?php

if (isset($_POST['signup'])) {

    $fullname = $_POST['fullname'];
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    if ($password !== $cpassword) {
        echo "<p class='error'>Passwords do not match!</p>";
        exit();
    }

    // check username
    $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<p class='error'>Username already exists!</p>";
        exit();
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users (fullname, username, email, password) VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $fullname, $username, $email, $hash);

    if ($stmt->execute()) {
        echo "<p class='success'>Account Created! <a href='login.php'>Login</a></p>";
    } else {
        echo "<p class='error'>Something went wrong!</p>";
    }
}
?>

</div>

<!-- ================= FOOTER ================= -->
<footer>
  <div class="footer-content">
    <h3>සියපත</h3>
    <p>Grade 9 - 13 Sinhala Tuition Classes</p>

    <div class="footer-links">
      <a href="index.php">Home</a>
      <a href="class.html">Classes</a>
      <a href="about.html">About</a>
      <a href="contact.html">Contact</a>
      <a href="login.php">Login</a>
    </div>

    <p class="copy">© 2026 Siyapatha. All Rights Reserved.</p>
  </div>
</footer>

<!-- ================= MENU SCRIPT ================= -->
<script>
const toggle = document.getElementById("menu-toggle");
const nav = document.getElementById("nav-links");

toggle.addEventListener("click", () => {
  nav.classList.toggle("show");
});
</script>

</body>
</html>