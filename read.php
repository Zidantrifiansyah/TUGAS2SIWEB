<?php
require_once 'db.php';

$stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$toast = $_GET['toast'] ?? '';
$toast_type = $_GET['type'] ?? 'success';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Read Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card read-card">
    <h1 class="card-title"><span>Read</span> Data</h1>
    <div class="divider"></div>

    <?php if (empty($users)): ?>
        <div class="empty-state">
            <p>— Belum ada data —</p>
        </div>
    <?php else: ?>
        <ul class="user-list">
            <?php foreach ($users as $i => $user): ?>
            <li class="user-item" style="animation-delay: <?= $i * 0.05 ?>s">
                <div class="user-info">
                    <div class="user-name"><?= htmlspecialchars($user['name']) ?></div>
                    <div class="user-email"><?= htmlspecialchars($user['email']) ?></div>
                </div>
                <div class="user-actions">
                    <a href="update.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-edit">Edit</a>
                    <button
                        class="btn btn-sm btn-delete"
                        onclick="confirmDelete(<?= $user['id'] ?>, '<?= htmlspecialchars($user['name'], ENT_QUOTES) ?>')"
                    >Delete</button>
                </div>
            </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <div class="nav-buttons">
        <a href="create.php" class="btn btn-nav">CREATE</a>
        <a href="read.php"   class="btn btn-nav">READ</a>
    </div>
</div>

<div class="modal-overlay" id="deleteModal" style="display:none;">
    <div class="modal-box">
        <div class="modal-title">localhost</div>
        <div class="modal-body" id="modalBody">Are you sure?</div>
        <div class="modal-actions">
            <button class="btn btn-sm btn-cancel" onclick="closeModal()">Cancel</button>
            <a href="#" id="confirmDeleteBtn" class="btn btn-sm btn-confirm">OK</a>
        </div>
    </div>
</div>

<div class="toast-container" id="toastContainer"></div>

<script>
function confirmDelete(id, name) {
    document.getElementById('modalBody').textContent = 'Are you sure you want to delete "' + name + '"?';
    document.getElementById('confirmDeleteBtn').href = 'delete.php?id=' + id;
    document.getElementById('deleteModal').style.display = 'flex';
}

function closeModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
});

function showToast(message, type) {
    const container = document.getElementById('toastContainer');
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.innerHTML = (type === 'success' ? '✓ ' : '⚠ ') + message;
    container.appendChild(toast);
    setTimeout(() => {
        toast.style.animation = 'toastOut 0.3s ease forwards';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// Tampilkan toast dari query param
<?php if ($toast): ?>
showToast(<?= json_encode(urldecode($toast)) ?>, <?= json_encode($toast_type) ?>);
<?php endif; ?>
</script>
</body>
</html>
