<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once '../config/config.php';
require_once '../sql/blogclass.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// Validate blog ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid blog ID.");
}
$blogId = (int) $_GET['id'];

// Blog object
$blogObj = new Blog($pdo);
$blog = $blogObj->getBlogById($blogId);

if (!$blog) {
    die("Blog not found.");
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title    = trim($_POST['title']);
    $subtitle = trim($_POST['subtitle']);
    $content  = trim($_POST['content']);
    $status   = $_POST['status'] ?? 'pending';

    if ($title === '' || $content === '') {
        die("Title and Content are required.");
    }

    // Keep old image by default
    $image = $blog['image'];

    // Handle new image upload
    if (!empty($_FILES['image']['name'])) {

        $uploadDir = '../uploads/';

        // Ensure uploads directory exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $newFileName = uniqid('blog_', true) . '.' . $ext;
        $targetFile = $uploadDir . $newFileName;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {

            // Delete old image if exists
            if (!empty($blog['image']) && file_exists('../uploads/' . basename($blog['image']))) {
                unlink('../uploads/' . basename($blog['image']));
            }

            $image = $newFileName;
        }
    }

    // Update blog
    $blogObj->updateBlog($blogId, $title, $subtitle, $content, $image, $status);

    header("Location: blog-list.php?msg=Blog updated successfully");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">

            <h3 class="mb-4">Edit Blog</h3>

            <form method="post" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text"
                           name="title"
                           value="<?= htmlspecialchars($blog['title']) ?>"
                           class="form-control"
                           readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Subtitle</label>
                    <input type="text"
                           name="subtitle"
                           value="<?= htmlspecialchars($blog['subtitle']) ?>"
                           class="form-control" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content"
                              rows="6"
                              class="form-control"
                              readonly><?= htmlspecialchars($blog['content']) ?></textarea>
                </div>

                <!-- Current Image -->
                <?php if (!empty($blog['image'])): ?>
                    <div class="mb-3">
                        <label class="form-label">Current Image</label><br>
                        <img src="/uploads/<?= htmlspecialchars($blog['image']) ?>"
                             style="max-width:180px;border-radius:6px;">
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label">Replace Image</label>
                    <input type="file"
                           name="image"
                           class="form-control"
                           accept="image/png,image/jpeg,image/jpg">
                </div>

                <!-- Status Dropdown -->
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="pending" <?= $blog['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="approved" <?= $blog['status'] === 'approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="rejected" <?= $blog['status'] === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                    <small class="text-muted">Only approved blogs will appear on frontend.</small>
                </div>

                <button type="submit" class="btn btn-success">Update Blog</button>
                <a href="blog-list.php" class="btn btn-secondary">Cancel</a>

            </form>

        </div>
    </div>
</div>

</body>
</html>
