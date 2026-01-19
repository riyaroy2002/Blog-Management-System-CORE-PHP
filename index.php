<?php
    session_start();
    require_once './config/config.php';
    // if (!isset($_SESSION['user_id'])) {
    //     header("Location: login.php");
    //     exit;
    // }
    $userName = $_SESSION['name'] ?? 'User';
    $stmt = $pdo->prepare("
                SELECT blogs.*, users.name 
                FROM blogs
                JOIN users ON blogs.user_id = users.id
                WHERE blogs.status = 'approved'
                ORDER BY blogs.created_at DESC
            ");
    $stmt->execute();
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<?php include('./layouts/head.php'); ?>

<body>

    <!-- Navbar -->
    <?php include('./layouts/navbar.php'); ?>

    <!-- Header -->
    <header class="masthead" style="background-image: url('./public/img/home-bg.jpg')">
        <div class="container position-relative px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-7">
                    <div class="site-heading">
                        <h1>Blogs</h1>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <h2 class="text-white">Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h2>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Blog List -->
    <div class="container px-4 px-lg-5">
        <div class="row gx-4 gx-lg-5 justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-7">

                <?php if (!empty($blogs)): ?>
                    <?php foreach ($blogs as $blog): ?>
                        <div class="post-preview">

                            <!-- Title & Subtitle -->
                            <a href="blog-details.php?id=<?= $blog['id'] ?>">
                                <h2 class="post-title">
                                    <?= htmlspecialchars($blog['title']) ?>
                                </h2>

                                <?php if (!empty($blog['subtitle'])): ?>
                                    <h3 class="post-subtitle">
                                        <?= htmlspecialchars($blog['subtitle']) ?>
                                    </h3>
                                <?php endif; ?>
                            </a>

                            <!-- Image -->
                            <?php if (!empty($blog['image'])): ?>
                                <img
                                    src="/uploads/<?= htmlspecialchars($blog['image']) ?>"
                                    class="img-fluid rounded my-3"
                                    alt="Blog Image">
                            <?php endif; ?>

                            <!-- Content Preview -->
                            <p class="text-muted">
                                <?= nl2br(htmlspecialchars(substr($blog['content'], 0, 250))) ?>...
                            </p>

                            <!-- Meta -->
                            <p class="post-meta">
                                Posted by <strong><?= htmlspecialchars($blog['name']) ?></strong>
                                on <?= date('j F, Y h:i A', strtotime($blog['created_at'])) ?>
                            </p>

                        </div>

                      
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="alert alert-danger text-center">
                        No blogs available
                    </p>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include('./layouts/footer.php'); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>