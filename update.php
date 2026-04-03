<?php
require_once 'db.php';

$id = intval($_GET['id'] ?? 0);

if (!$id) {
    header("Location: read.php");
    exit;
}

// Ambil data user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: read.php?toast=" . urlencode('Data tidak ditemukan.') . "&type=error");
    exit;
}

$errors = [];
$name_val  = htmlspecialchars($user['name']);
$email_val = htmlspecialchars($user['email']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']  ?? '');
    $email = trim($_POST['email'] ?? '');

    $name_val  = htmlspecialchars($name);
    $email_val = htmlspecialchars($email);

    // Validasi
    if ($name === '') {
        $errors['name'] = 'Username tidak boleh kosong.';
    }
    if ($email === '') {
        $errors['email'] = 'Email tidak boleh kosong.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email address.';
    }

    // Cek duplikat (selain diri sendiri)
    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE (email = ? OR name = ?) AND id != ?");
        $stmt->execute([$email, $name, $id]);
        if ($stmt->fetch()) {
            $errors['email'] = 'Username atau email sudah digunakan.';
        }
    }

    // Update
    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
        $stmt->execute([$name, $email, $id]);
        header("Location: read.php?toast=" . urlencode('Data berhasil diupdate.') . "&type=success");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h1 class="card-title"><span>Update</span> User</h1>
    <div class="divider"></div>

    <form method="POST" action="update.php?id=<?= $id ?>" novalidate>
        <div class="form-group">
            <label for="name">Name:</label>
            <input
                type="text"
                id="name"
                name="name"
                value="<?= $name_val ?>"
                class="<?= isset($errors['name']) ? 'error' : '' ?>"
                autocomplete="off"
            >
            <?php if (isset($errors['name'])): ?>
                <div class="alert alert-error" style="margin-top:0.4rem; margin-bottom:0;">
                    <span class="alert-icon">⚠</span>
                    <?= $errors['name'] ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label for="email">Email:</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= $email_val ?>"
                class="<?= isset($errors['email']) ? 'error' : '' ?>"
                autocomplete="off"
            >
            <?php if (isset($errors['email'])): ?>
                <div class="alert alert-error" style="margin-top:0.4rem; margin-bottom:0;">
                    <span class="alert-icon">⚠</span>
                    <?= $errors['email'] ?>
                </div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>

    <div class="nav-buttons">
        <a href="create.php" class="btn btn-nav">CREATE</a>
        <a href="read.php"   class="btn btn-nav">READ</a>
    </div>
</div>

</body>
</html>
