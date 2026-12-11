
<?php
session_start();
if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}
require __DIR__ . '/db/db.php';

if (isset($_SESSION['admin_id'])) {
    header('Location: admin.dash.php');
    exit;
}

$error = '';
$success = '';

$adminCount = (int) $pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn();
$setupMode = ($adminCount === 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || strlen($username) > 100 || strlen($password) < 8) {
        $error = 'Enter a username and a password of at least 8 characters.';
    } elseif ($setupMode) {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO admins (username, password_hash)
                 VALUES (:username, :password_hash)"
            );
            $stmt->execute([
                'username' => $username,
                'password_hash' => $hash
            ]);

            $adminId = (int) $pdo->lastInsertId();

            session_regenerate_id(true);
            $_SESSION['admin_id'] = $adminId;
            $_SESSION['admin_username'] = $username;

            header('Location: admin.dash.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Could not create the account. That username may already exist.';
        }
    } else {
        $stmt = $pdo->prepare(
            "SELECT id, username, password_hash
             FROM admins
             WHERE username = :username
             LIMIT 1"
        );
        $stmt->execute(['username' => $username]);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            header('Location: admin.dash.php');
            exit;
        }

        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Daily News</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container mt-5" style="max-width: 500px;">
    <h1><?= $setupMode ? 'Create Admin Account' : 'Admin Login' ?></h1>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($setupMode): ?>
        <p>Create your first administrator account. Use a strong password of at least 8 characters.</p>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username"
                   class="form-control" maxlength="100"
                   autocomplete="username" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password"
                   class="form-control"
                   minlength="8" autocomplete="current-password" required>
        </div>

        <button type="submit" class="btn btn-primary">
            <?= $setupMode ? 'Create Account' : 'Login' ?>
        </button>
        <a href="index.php" class="btn btn-secondary">Back to Home</a>
    </form>
</main>
</body>
</html>
