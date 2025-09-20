<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
  $stmt->execute([$_POST['username']]);
  $user = $stmt->fetch();

  if ($user && $_POST['password'] === $user['password']) {
    $_SESSION['user'] = $user;
    header("Location: " . ($user['role'] === 'admin' ? 'dashboard_admin.php' : 'dashboard_student.php'));
    exit;
  } else {
    echo "<p style='color:red;'>Invalid username or password.</p>";
  }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Attendance System Login</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="login-wrapper">
    <div class="login-wrapper">
  <div class="login-box">
    <h2>Welcome Back</h2>
    <p>Please log in to continue</p>
    <form method="POST">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</div>

  </div>
</body>
</html>
