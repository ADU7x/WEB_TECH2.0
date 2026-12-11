
<?php
require __DIR__ . '/db/db.php';

$category = trim($_GET['category'] ?? '');

if ($category !== '') {
    $stmt = $pdo->prepare(
        "SELECT id, title, category, summary, image, created_at
         FROM articles
         WHERE status = 'published' AND category = :category
         ORDER BY created_at DESC"
    );
    $stmt->execute(['category' => $category]);
} else {
    $stmt = $pdo->prepare(
        "SELECT DISTINCT category
         FROM articles
         WHERE status = 'published'
         ORDER BY category"
    );
    $stmt->execute();
}

$results = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categories - Daily News</title>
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
    <?php if ($category === ''): ?>
        <h2>Browse Categories</h2>

        <?php if (count($results) > 0): ?>
            <ul>
                <?php foreach ($results as $item): ?>
                    <li>
                        <a href="category.php?category=<?= urlencode($item['category']) ?>">
                            <?= htmlspecialchars($item['category'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>No categories available.</p>
        <?php endif; ?>

    <?php else: ?>
        <h2><?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?> News</h2>

        <?php if (count($results) > 0): ?>
            <div class="row g-4">
                <?php foreach ($results as $article): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="border p-3 h-100">
                            <?php if (!empty($article['image'])): ?>
                                <img
                                    src="<?= htmlspecialchars($article['image'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?>"
                                    class="news-image">
                            <?php endif; ?>

                            <h3 class="mt-3">
                                <a href="singlearticle.php?id=<?= (int) $article['id'] ?>">
                                    <?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </h3>

                            <p><?= htmlspecialchars($article['summary'], ENT_QUOTES, 'UTF-8') ?></p>
                            <p>Published: <?= htmlspecialchars($article['created_at'], ENT_QUOTES, 'UTF-8') ?></p>
                            <a href="singlearticle.php?id=<?= (int) $article['id'] ?>">Read More</a>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>No published articles in this category.</p>
        <?php endif; ?>

        <p class="mt-4"><a href="category.php">← Back to Categories</a></p>
    <?php endif; ?>
</main>

<footer class="container mt-4">
    <hr>
    <p>Copyright 2026 Daily News</p>
</footer>
</body>
</html>
