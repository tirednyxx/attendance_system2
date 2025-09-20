<?php
class ExcuseLetter {
  public static function submit($student_id, $program, $reason, $pdo) {
    $stmt = $pdo->prepare("INSERT INTO excuse_letters (student_id, program, reason) VALUES (?, ?, ?)");
    $stmt->execute([$student_id, $program, $reason]);
  }

  public static function getByStudent($student_id, $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM excuse_letters WHERE student_id = ?");
    $stmt->execute([$student_id]);
    return $stmt->fetchAll();
  }

  public static function getAll($pdo, $program = '') {
    if ($program) {
      $stmt = $pdo->prepare("SELECT * FROM excuse_letters WHERE program = ?");
      $stmt->execute([$program]);
    } else {
      $stmt = $pdo->query("SELECT * FROM excuse_letters");
    }
    return $stmt->fetchAll();
  }

  public static function updateStatus($id, $status, $pdo) {
    $stmt = $pdo->prepare("UPDATE excuse_letters SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
  }
}
?>
