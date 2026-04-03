<?php
require_once 'db.php';

$id = intval($_GET['id'] ?? 0);

if (!$id) {
    header("Location: read.php?toast=" . urlencode('ID tidak valid.') . "&type=error");
    exit;
}

$stmt = $pdo->prepare("SELECT name FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: read.php?toast=" . urlencode('Data tidak ditemukan.') . "&type=error");
    exit;
}

$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$id]);

$name = $user['name'];
header("Location: read.php?toast=" . urlencode("\"$name\" berhasil dihapus.") . "&type=success");
exit;
?>
