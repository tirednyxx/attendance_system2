<?php
session_start();
include 'db.php';
include 'classes/ExcuseLetter.php';

$program = $_GET['program'] ?? '';
$letters = ExcuseLetter::getAll($pdo, $program);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="navbar">
    <h1>Admin Dashboard</h1>
    <a href="dashboard_admin.php">Home</a>
    <a href="logout.php">Logout</a>
  </div>

  <div class="container">
    <h2>Excuse Letters</h2>

    <form method="GET" class="filter-form">
      <label for="program">Filter by Program:</label>
      <select name="program" id="program">
        <option value="">All Programs</option>
        <option value="BS in Computer Science">BS in Computer Science</option>
        <option value="BS in Civil Engineering">BS in Civil Engineering</option>
        <option value="BS in Information Technology">BS in Information Technology</option>
        <option value="BS in Information Systems">BS in Information Systems</option>
      </select>
      <button type="submit">Filter</button>
    </form>

    <div class="card-grid">
      <?php foreach ($letters as $letter): ?>
        <div class="card">
          <h3><?= $letter['program'] ?></h3>
          <p><strong>Reason:</strong> <?= $letter['reason'] ?></p>
          <p><strong>Status:</strong> <?= $letter['status'] ?></p>
          <form action="process_excuse.php" method="POST" class="action-buttons">
            <input type="hidden" name="id" value="<?= $letter['id'] ?>">
            <button name="action" value="approve" class="approve">Approve</button>
            <button name="action" value="reject" class="reject">Reject</button>
          </form>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</body>
</html>

