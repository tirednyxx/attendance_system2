<?php
include 'db.php';
include 'classes/ExcuseLetter.php';

ExcuseLetter::updateStatus($_POST['id'], $_POST['action'] === 'approve' ? 'Approved' : 'Rejected', $pdo);
header("Location: dashboard_admin.php");
?>
