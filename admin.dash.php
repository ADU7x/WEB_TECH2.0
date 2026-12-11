
<?php
session_start();
require __DIR__ . '/db/db.php';

// Only logged-in admins can access this page.
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// Create a token to protect delete requests.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = $_SESSION['admin_message'] ?? '';
unset($_SESSION['admin_message']);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Invalid request. Refresh the page and try again.');
    }

    $id = filter_input(INPUT_POST, 'delete_id', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $imageStmt = $pdo->prepare("SELECT image FROM articles WHERE id = :id");
        $imageStmt->execute(['id' => $id]);
        $imagePath = $imageStmt->fetchColumn();

        $stmt = $pdo->prepare("DELETE FROM articles WHERE id = :id");
        $stmt->execute(['id' => $id]);

        if ($stmt->rowCount() > 0) {
            $message = removeUnusedUploadedImage($pdo, $imagePath)
                ? 'Article deleted successfully.'
                : 'Article deleted, but its image could not be removed.';
        } else {
            $message = 'Article not found.';
        }
    } else {
        $message = 'Invalid article ID.';
    }
}

// Fetch all articles, including drafts.
$stmt = $pdo->query(
    "SELECT id, title, category, status, created_at
     FROM articles
     ORDER BY created_at DESC"
);
$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Daily News</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="container mt-4">
    <h1>Daily News Admin Dashboard</h1>
    <p>
        Welcome,
        <?= htmlspecialchars($_SESSION['admin_username'] ?? 'Admin', ENT_QUOTES, 'UTF-8') ?>
    </p>
    <nav>
        <a href="index.php">View Website</a> |
        <a href="adminform.php">Add Article</a> |
        <a href="login.php?logout=1">Logout</a>
    </nav>
    <hr>
</header>

<main class="container my-4">
    <h2>Manage Articles</h2>

    <?php if ($message !== ''): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <a href="adminform.php" class="btn btn-primary mb-3">+ Add New Article</a>

    <?php if (count($articles) > 0): ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($articles as $article): ?>
                        <tr>
                            <td><?= (int) $article['id'] ?></td>
                            <td><?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($article['category'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($article['status'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($article['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <a
                                    class="btn btn-sm btn-warning mb-1"
                                    href="adminform.php?id=<?= (int) $article['id'] ?>"
                                >Edit</a>

                                <form method="POST" class="d-inline"
                                      onsubmit="return confirm('Delete this article permanently?');">
                                    <input type="hidden" name="delete_id"
                                           value="<?= (int) $article['id'] ?>">
                                    <input type="hidden" name="csrf_token"
                                           value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="btn btn-sm btn-danger mb-1">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p>No articles found. Click “Add New Article” to create one.</p>
    <?php endif; ?>
</main>

<footer class="container mt-4">
    <hr>
    <p>Copyright 2026 Daily News</p>
</footer>
</body>
</html>
