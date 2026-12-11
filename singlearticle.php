
<?php
require __DIR__ . '/db/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(404);
    exit('Article not found. <a href="index.php">Back to Home</a>');
}

$stmt = $pdo->prepare(
    "SELECT id, title, category, summary, content, image, created_at
     FROM articles
     WHERE id = :id AND status = 'published'
     LIMIT 1"
);

$stmt->execute(['id' => $id]);
$article = $stmt->fetch();

if (!$article) {
    http_response_code(404);
    exit('Article not found. <a href="index.php">Back to Home</a>');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?> - Daily News</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="container mt-3">
    <h1>Daily News</h1>

    <nav>
        <a href="index.php">Home</a> |
        <a href="category.php">Category</a> |
        <a href="searchpage.php">Search</a> |
        <a href="login.php">Login</a>
    </nav>
    <hr>
</header>

<main class="container my-4">
    <p>
        <a href="index.php">Home</a>
        &gt;
        <?= htmlspecialchars($article['category'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <article>
        <h2><?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?></h2>

        <p>
            Published:
            <?= htmlspecialchars($article['created_at'], ENT_QUOTES, 'UTF-8') ?>
            |
            Category:
            <?= htmlspecialchars($article['category'], ENT_QUOTES, 'UTF-8') ?>
        </p>

        <?php if (!empty($article['image'])): ?>
            <img
                src="<?= htmlspecialchars($article['image'], ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?>"
                class="article-image">
        <?php endif; ?>

        <p class="mt-3">
            <?= nl2br(htmlspecialchars($article['summary'], ENT_QUOTES, 'UTF-8')) ?>
        </p>

        <div>
            <?= nl2br(htmlspecialchars($article['content'], ENT_QUOTES, 'UTF-8')) ?>
        </div>
    </article>

    <hr>
    <a href="index.php">Back to Home</a>
</main>

<footer class="container mt-4">
    <hr>
    <p>Copyright 2026 Daily News</p>
</footer>

</body>
</html>
