<?php
require_once 'config/config.php';
require_once 'sql/authclass.php';

$message = '';
$messageClass = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = md5($_POST['password']);

    // Check if user already exists
    $existing = getUserByEmail($pdo, $email);

    if ($existing) {
        $message = "Email already registered.";
        $messageClass = "alert-warning";
    } else {
        $result = registerUser($pdo, $name, $email, $password);
        if ($result) {
            $message = "Registration successful. Please <a href='login.php' class='alert-link'>login</a>.";
            $messageClass = "alert-success";
        } else {
            $message = "Something went wrong. Try again.";
            $messageClass = "alert-danger";
        }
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
                    <h1>Register</h1>
                    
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
                    <h3 class="mb-4">Register</h3>

                    <?= $message; ?>

                    <form method="POST" action="register.php">
                        <div class="form-floating mb-3">
                            <input class="form-control" id="name" type="text" name="name" placeholder="Enter your name" required />
                            <label for="name">Name</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input class="form-control" id="email" type="email" name="email" placeholder="Enter your email" required />
                            <label for="email">Email</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input class="form-control" id="phone" type="text" name="phone" placeholder="Enter your phone number" required />
                            <label for="phone">Phone</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input class="form-control" id="password" type="password" name="password" placeholder="Enter a password" required />
                            <label for="password">Password</label>
                        </div>

                        <!-- <div class="form-floating mb-4">
                            <select name="role" id="role" class="form-select" required>
                                <option value="">Select Role</option>
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                            <label for="role">Select Role</label>
                        </div> -->

                        <div class="d-grid mb-3">
                            <button class="btn btn-primary text-uppercase" type="submit">Register</button>
                        </div>

                        <p class="text-center">
                            Already have an account?
                            <a href="login.php" class="text-decoration-none text-primary">Login here</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include('./layouts/footer.php'); ?>
</body>
</html>
