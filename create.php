<?php
require_once 'db.php';

$errors = [];
$success = '';
$name_val = '';
$email_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']  ?? '');
    $email = trim($_POST['email'] ?? '');

    $name_val  = htmlspecialchars($name);
    $email_val = htmlspecialchars($email);

    if ($name === '') {
        $errors['name'] = 'Please fill out this field.';
    }
    if ($email === '') {
        $errors['email'] = 'Please fill out this field.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Invalid email address.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR name = ?");
        $stmt->execute([$email, $name]);
        if ($stmt->fetch()) {
            $errors['email'] = 'This email is already registered. Please try another.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
        $stmt->execute([$name, $email]);
        $success = 'User has been successfully inserted.';
        $name_val  = '';
        $email_val = '';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="card">
    <h1 class="card-title">Create Data</h1>

    <form method="POST" action="create.php" novalidate>
        <div class="form-group">
            <label for="name">Name:</label>
            <input
                type="text"
                id="name"
                name="name"
                placeholder="Your name"
                value="<?= $name_val ?>"
                autocomplete="off"
            >
            <?php if (isset($errors['name'])): ?>
                <div class="alert alert-error">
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
                placeholder="Your email"
                value="<?= $email_val ?>"
                autocomplete="off"
            >
            <?php if (isset($errors['email'])): ?>
                <div class="alert alert-error">
                    <?= $errors['email'] ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= $success ?>
            </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary">Insert</button>
    </form>

    <div class="nav-buttons">
        <a href="create.php" class="btn btn-nav">CREATE</a>
        <a href="read.php"   class="btn btn-nav">READ</a>
    </div>
</div>

</body>
</html>
