
<?php
session_start();
require __DIR__ . '/db/db.php';

// Only logged-in admins can use this form.
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$categories = ['Technology', 'Sports', 'Science', 'Business', 'World'];
$statuses = ['draft', 'published'];
$error = '';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$id = ($id && $id > 0) ? $id : null;

$title = '';
$category = '';
$summary = '';
$content = '';
$status = 'draft';
$currentImage = null;

// Load an existing article when editing.
if ($id !== null) {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $existing = $stmt->fetch();

    if (!$existing) {
        http_response_code(404);
        exit('Article not found. <a href="admin.dash.php">Back to dashboard</a>');
    }

    $title = $existing['title'];
    $category = $existing['category'];
    $summary = $existing['summary'];
    $content = $existing['content'];
    $status = $existing['status'];
    $currentImage = $existing['image'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Invalid request. Please return to the dashboard and try again.');
    }

    $title = trim($_POST['title'] ?? '');
    $category = $_POST['category'] ?? '';
    $summary = trim($_POST['summary'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $status = strtolower($_POST['status'] ?? 'draft');

    if (
        $title === '' || strlen($title) > 255 ||
        !in_array($category, $categories, true) ||
        $summary === '' ||
        $content === '' ||
        !in_array($status, $statuses, true)
    ) {
        $error = 'Please complete all fields correctly.';
    }

    $imagePath = $currentImage;

    // Process an optional image upload.
    if (
        $error === '' &&
        isset($_FILES['image']) &&
        $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            $error = 'Image upload failed. Please try another image.';
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            $error = 'The image must be 5 MB or smaller.';
        } else {
            $tmpFile = $_FILES['image']['tmp_name'];
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($tmpFile);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mime]) || getimagesize($tmpFile) === false) {
                $error = 'Use a valid JPG, PNG, or WebP image.';
            } else {
                $imageDirectory = __DIR__ . '/images/';

                if (!is_dir($imageDirectory)) {
                    $error = 'The images folder does not exist.';
                } else {
                    $filename = bin2hex(random_bytes(16))
                        . '.' . $allowedTypes[$mime];

                    if (move_uploaded_file(
                        $tmpFile,
                        $imageDirectory . $filename
                    )) {
                        $imagePath = 'images/' . $filename;
                    } else {
                        $error = 'Could not save the uploaded image.';
                    }
                }
            }
        }
    }

    if ($error === '') {
        $previousImage = $currentImage;

        if ($id !== null) {
            $stmt = $pdo->prepare(
                "UPDATE articles
                 SET title = :title,
                     category = :category,
                     summary = :summary,
                     content = :content,
                     image = :image,
                     status = :status
                 WHERE id = :id"
            );

            $stmt->execute([
                'title' => $title,
                'category' => $category,
                'summary' => $summary,
                'content' => $content,
                'image' => $imagePath,
                'status' => $status,
                'id' => $id
            ]);
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO articles
                 (title, category, summary, content, image, status)
                 VALUES
                 (:title, :category, :summary, :content, :image, :status)"
            );

            $stmt->execute([
                'title' => $title,
                'category' => $category,
                'summary' => $summary,
                'content' => $content,
                'image' => $imagePath,
                'status' => $status
            ]);
        }

        if ($imagePath !== $previousImage) {
            if (!removeUnusedUploadedImage($pdo, $previousImage)) {
                $_SESSION['admin_message'] =
                    'Article updated, but its previous image could not be removed.';
            }
        }

        header('Location: admin.dash.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $id ? 'Edit' : 'Add' ?> Article - Daily News</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="container mt-3">
    <h1>Daily News Admin</h1>
    <nav>
        <a href="index.php">Home</a> |
        <a href="admin.dash.php">Dashboard</a> |
        <a href="adminform.php">Add Article</a>
    </nav>
    <hr>
</header>

<main class="container my-4">
    <h2><?= $id ? 'Edit Article' : 'Add Article' ?></h2>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

        <div class="mb-3">
            <label for="title" class="form-label">Article Title</label>
            <input type="text" id="title" name="title"
                   class="form-control" maxlength="255"
                   value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>"
                   required>
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Category</label>
            <select id="category" name="category" class="form-select" required>
                <option value="">Choose a category</option>
                <?php foreach ($categories as $item): ?>
                    <option value="<?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?>"
                        <?= $category === $item ? 'selected' : '' ?>>
                        <?= htmlspecialchars($item, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="summary" class="form-label">Summary</label>
            <textarea id="summary" name="summary"
                      class="form-control" rows="3" required><?= htmlspecialchars($summary, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="mb-3">
            <label for="content" class="form-label">Full Article</label>
            <textarea id="content" name="content"
                      class="form-control" rows="7" required><?= htmlspecialchars($content, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Article Image (optional)</label>
            <input type="file" id="image" name="image"
                   class="form-control"
                   accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            <small class="text-muted">JPG, PNG or WebP; maximum 5 MB.</small>

            <?php if ($currentImage): ?>
                <p class="mt-2">Current image:</p>
                <img src="<?= htmlspecialchars($currentImage, ENT_QUOTES, 'UTF-8') ?>"
                     alt="Current article image" style="max-width: 180px;">
                <p class="text-muted">Leave the upload empty to keep the current image.</p>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select" required>
                <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <?= $id ? 'Update Article' : 'Save Article' ?>
        </button>
        <a href="admin.dash.php" class="btn btn-secondary">Cancel</a>
    </form>
</main>

<footer class="container mt-4">
    <hr>
    <p>Copyright 2026 Daily News</p>
</footer>
</body>
</html>
