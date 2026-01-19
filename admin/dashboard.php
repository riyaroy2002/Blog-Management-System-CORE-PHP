<?php
session_start();
require_once '../config/config.php';
require_once '../sql/adminclass.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit;
}
$totalUsers = getTotalUsers($pdo);
$totalBlogs = getTotalBlogs($pdo);
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<?php include('./layouts/head.php') ?>

<body class="w3-light-grey">
  <input id="sidebar-control" type="checkbox" class="w3-hide">
  <div id="app">
    <?php include('./layouts/navbar.php') ?>

    <?php include('./layouts/sidebar.php') ?>

    <div class="w3-main" style="margin-top:70px">


      <div class="container mb-4">
        <h2 class="fw-bold mb-1">Admin Dashboard</h2>
        <p class="text-muted">Overview of system statistics</p>
      </div>


      <div class="container">
        <div class="row g-4">

          <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
              <div class="card-body">
                <h6 class="text-uppercase text-muted">Total Users</h6>
                <h2 class="fw-bold text-info"><?= $totalUsers ?></h2>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
              <div class="card-body">
                <h6 class="text-uppercase text-muted">Total Blogs</h6>
                <h2 class="fw-bold text-success"><?= $totalBlogs ?></h2>
              </div>
            </div>
          </div>

        </div>

        <!-- Actions -->
       

      </div>
    </div>
  </div>
  <script src="./assets/plugins/chartjs/Chart.min.js"></script>
  <script src="./assets/plugins/chartjs/dashboard.js"></script>
</body>

</html>