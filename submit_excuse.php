<?php
session_start();
include 'db.php';
include 'classes/ExcuseLetter.php';

ExcuseLetter::submit($_SESSION['user']['id'], $_SESSION['user']['program'], $_POST['reason'], $pdo);
header("Location: dashboard_student.php");
?>
