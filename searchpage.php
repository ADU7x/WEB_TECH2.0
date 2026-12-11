
<?php
require __DIR__ . '/db/db.php';

$search = trim($_GET['q'] ?? '');
$articles = [];

if ($search !== '') {
    $stmt = $pdo->prepare(
        "SELECT id, title, category, summary, image, created_at
         FROM articles
         WHERE status = 'published'
           AND (
               title LIKE :title
               OR summary LIKE :summary
               OR content LIKE :content
           )
         ORDER BY created_at DESC"
    );

    $keyword = '%' . $search . '%';

    $stmt->execute([
        'title' => $keyword,
        'summary' => $keyword,
        'content' => $keyword
    ]);

    $articles = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search News - Daily News</title>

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
    <h2>Search News Articles</h2>

    <form action="searchpage.php" method="GET" class="mb-4">
        <div class="input-group">
            <input
                type="search"
                name="q"
                class="form-control"
                placeholder="Search by title, summary or content..."
                value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                required
            >
            <button type="submit" class="btn btn-primary">Search</button>
        </div>
    </form>

    <?php if ($search !== ''): ?>
        <h3>Results for: <?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?></h3>

        <?php if (count($articles) > 0): ?>
            <div class="row g-4">
                <?php foreach ($articles as $article): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="border p-3 h-100">

                            <?php if (!empty($article['image'])): ?>
                                <img
                                    src="<?= htmlspecialchars($article['image'], ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?>"
                                    class="news-image"
                                >
                            <?php endif; ?>

                            <h4 class="mt-3">
                                <a href="singlearticle.php?id=<?= (int) $article['id'] ?>">
                                    <?= htmlspecialchars($article['title'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </h4>

                            <p>Category:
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
            </div>
        <?php else: ?>
            <p>No matching published articles found. Try another keyword.</p>
        <?php endif; ?>
    <?php endif; ?>
</main>

<footer class="container mt-4">
    <hr>
    <p>Copyright 2026 Daily News</p>
</footer>

</body>
</html>
