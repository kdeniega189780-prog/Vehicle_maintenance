
<?php
require_once 'header.php';
require_once 'db.php';
$id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

if ($role == 'admin') {
    $stmt = $pdo->prepare("DELETE FROM maintenance_records WHERE id = ?");
    $stmt->execute([$id]);
} else {
    $stmt = $pdo->prepare("DELETE FROM maintenance_records WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);
}
header("Location: index.php");
exit();
?>