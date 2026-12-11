
<?php
require __DIR__ . '/db/db.php';

$sql = "SELECT id, title, category, summary, image, created_at
        FROM articles
        WHERE status = 'published'
        ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$articles = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daily News - Home</title>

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
    <h2>Latest News Headlines</h2>

    <div class="row g-4">
        <?php if (count($articles) > 0): ?>
            <?php foreach ($articles as $article): ?>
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

                        <p>
                            Published:
                            <?= htmlspecialchars($article['created_at'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p>
                            Category:
                            <?= htmlspecialchars($article['category'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p>
                            <?= htmlspecialchars($article['summary'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <a href="singlearticle.php?id=<?= (int) $article['id'] ?>">
                            Read More
                        </a>
                    </article>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No published articles are available.</p>
        <?php endif; ?>
    </div>
</main>

<footer class="container mt-4">
    <hr>
    <p>Copyright 2026 Daily News</p>
</footer>

</body>
</html>
