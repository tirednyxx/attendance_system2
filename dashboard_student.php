<?php
session_start();
include 'db.php';
include 'classes/ExcuseLetter.php';

$user = $_SESSION['user'];
$letters = ExcuseLetter::getByStudent($user['id'], $pdo);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="navbar">
    <h1>Student Dashboard</h1>
    <a href="dashboard_student.php">Home</a>
    <a href="logout.php">Logout</a>
  </div>

  <div class="container">
    <h2>Welcome, <?= $user['username'] ?> (<?= $user['program'] ?>)</h2>

    <div class="card">
      <h3>Submit Excuse Letter</h3>
      <form action="submit_excuse.php" method="POST" class="excuse-form">
        <textarea name="reason" placeholder="Enter your reason..." required></textarea>
        <button type="submit">Submit</button>
      </form>
    </div>

    <h3>Your Excuse Letters</h3>
    <div class="card-grid">
      <?php foreach ($letters as $letter): ?>
        <div class="card">
          <p><strong>Reason:</strong> <?= $letter['reason'] ?></p>
          <p><strong>Status:</strong> <?= $letter['status'] ?></p>
          <p><strong>Program:</strong> <?= $letter['program'] ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>



