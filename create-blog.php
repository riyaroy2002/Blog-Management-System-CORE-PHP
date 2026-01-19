<?php
session_start();
require_once './config/config.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $title     = trim($_POST['title']);
    $subtitle  = trim($_POST['subtitle']);
    $content   = trim($_POST['content']);
    $userId    = $_SESSION['user_id'];

    $imageName = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $imageTmp  = $_FILES['image']['tmp_name'];
        $imageName = uniqid() . '_' . basename($_FILES['image']['name']);
        $targetPath = './uploads/' . $imageName;
        move_uploaded_file($imageTmp, $targetPath);
    }

    if ($title && $subtitle && $content) {
        $stmt = $pdo->prepare("INSERT INTO blogs (user_id, title, subtitle, content, image, status) VALUES (:user_id, :title, :subtitle, :content, :image, 'pending')");
        $stmt->bindParam(':user_id' , $userId   , PDO::PARAM_INT);
        $stmt->bindParam(':title'   , $title    , PDO::PARAM_STR);
        $stmt->bindParam(':subtitle', $subtitle , PDO::PARAM_STR);
        $stmt->bindParam(':content' , $content  , PDO::PARAM_STR);
        $stmt->bindParam(':image'   , $imageName, PDO::PARAM_STR);
        $stmt->execute();
        header("Location: index.php");
        exit;
    }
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
                    <div class="site-heading">
                        <h1>Create Blog</h1>
                    </div>
                </div>
            </div>
        </div>
    </header>


    <div class="container">
        <main class="mb-4">
            <div class="container px-4 px-lg-5">
                <div class="row gx-4 gx-lg-5 justify-content-center">
                    <div class="col-md-10 col-lg-8 col-xl-7">
                        <h3>Create Blog</h3>
                        <div class="my-5">

                            <!-- Show error -->
                            <?php if (!empty($error)): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <?php echo htmlspecialchars($error); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="create-blog.php" enctype="multipart/form-data">
                                <!-- Title -->
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="title" name="title" type="text" required />
                                    <label for="title">Title</label>
                                </div>

                                <!-- Subtitle -->
                                <div class="form-floating mb-3">
                                    <input class="form-control" id="subtitle" name="subtitle" type="text" required />
                                    <label for="subtitle">Sub-Title</label>
                                </div>

                                <!-- Image -->
                                <div class="mb-3">
                                    <label for="image" class="form-label">Upload Image</label>
                                    <input class="form-control" id="image" name="image" type="file" accept="image/*" required />
                                </div>

                                <!-- Content -->
                                <div class="form-floating mb-3">
                                    <textarea class="form-control" id="content" name="content" style="height: 12rem;" required></textarea>
                                    <label for="content">Message</label>
                                </div>

                                <!-- Submit -->
                                <button class="btn btn-primary text-uppercase" type="submit">Create Blog</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Footer -->
    <?php include('./layouts/footer.php'); ?>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>