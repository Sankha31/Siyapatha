<?php
session_start();
include "db.php";
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Login - Siyapatha</title>

  <link rel="stylesheet" href="css/login.css">
</head>

<body>

<!-- ================= NAV ================= -->
<nav>
  <h2>සියපත</h2>

  <div class="menu-toggle" id="menu-toggle">☰</div>

  <ul id="nav-links">
    <li><a href="index.php">Home</a></li>
    <li><a href="class.html">Classes</a></li>
    <li><a href="about.html">About</a></li>
    <li><a href="contact.html">Contact</a></li>
    <li><a href="login.php" class="login active">Login</a></li>
    <li><a href="signup.php" class="signup">Signup</a></li>
  </ul>
</nav>

<!-- ================= LOGIN BOX ================= -->
<div class="login-box">

  <h2>Student Login</h2>

  <form method="POST">

    <div class="input-box">
      <input type="text" name="username" required>
      <label>Username</label>
    </div>

    <div class="input-box">
      <input type="password" name="password" required>
      <label>Password</label>
    </div>

    <button type="submit" name="login">Login</button>

    <p class="register">
      Don't have an account? <a href="signup.php">Register</a>
    </p>

  </form>

  <?php
  if (isset($_POST['login'])) {

      $username = $_POST['username'];
      $password = $_POST['password'];

      // ✅ SAFE QUERY (PREPARED STATEMENT)
      $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
      $stmt->bind_param("s", $username);
      $stmt->execute();

      $result = $stmt->get_result();

      if ($result->num_rows === 1) {

          $row = $result->fetch_assoc();

          if (password_verify($password, $row['password'])) {

              $_SESSION['user'] = $username;

              header("Location: index.php");
              exit();

          } else {
              echo "<p class='error'>Wrong Password!</p>";
          }

      } else {
          echo "<p class='error'>User Not Found!</p>";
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

<!-- ================= JS MENU ================= -->
<script>
document.getElementById("menu-toggle").onclick = function(){
  document.getElementById("nav-links").classList.toggle("show");
}
</script>

</body>
</html>