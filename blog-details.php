<?php
session_start();
require_once './config/config.php';

// if (!isset($_SESSION['user_id'])) {
//     header("Location: login.php");
//     exit;
// }

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid blog ID.");
}
$blogId = (int) $_GET['id'];


$stmt = $pdo->prepare("SELECT blogs.*, users.name as author_name 
                        FROM blogs 
                        JOIN users ON blogs.user_id = users.id 
                        WHERE blogs.id = :id AND blogs.status = 'approved'");
$stmt->bindParam(':id', $blogId, PDO::PARAM_INT);
$stmt->execute();
$blog = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$blog) {
    die("Blog not found or not approved yet.");
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include('./layouts/head.php'); ?>

<body>
    <?php include('./layouts/navbar.php'); ?>


    <header class="masthead" style="background-image: url('./public/img/home-bg.jpg')">
        <div class="container position-relative px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-7">
                    <div class="post-heading">
                        <h1><?= htmlspecialchars($blog['title']) ?></h1>


                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Post Content-->
    <article class="mb-4">
        <div class="container px-4 px-lg-5">
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-7">


                    <?php if (!empty($blog['image'])): ?>
                        <img
                            src="/uploads/<?= htmlspecialchars($blog['image']) ?>"
                            class="img-fluid rounded my-3"
                            alt="Blog Image">
                    <?php endif; ?>


                    <p><?= nl2br(htmlspecialchars($blog['content'])) ?></p>

                    <span class="meta">
                        Posted by
                        <a href="#!"><?= htmlspecialchars($blog['author_name']) ?></a>
                        on <?= date('F j, Y', strtotime($blog['created_at'])) ?>
                    </span>

                </div>
            </div>
        </div>
    </article>

    <?php include('./layouts/footer.php'); ?>
</body>

</html>