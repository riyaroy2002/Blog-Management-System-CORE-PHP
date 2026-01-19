<?php
session_start();
require_once('../config/config.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include('./layouts/head.php'); ?>

<body class="w3-light-grey">

<input id="sidebar-control" type="checkbox" class="w3-hide">

<div id="app">
    <?php include('./layouts/navbar.php'); ?>
    <?php include('./layouts/sidebar.php'); ?>

    <div class="w3-main" style="margin-top:70px">
        <div class="container">

            <div class="w3-white w3-round w3-border w3-margin-bottom">
                <header class="w3-padding-large w3-large w3-border-bottom">
                    Blog List
                </header>

                <div class="w3-padding-large">

                    <table class="w3-table w3-bordered w3-small w3-hoverable">
                        <thead class="w3-light-grey">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Sub-Title</th>
                                <th>Content</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $stmt = $pdo->query("SELECT * FROM blogs ORDER BY id DESC");
                            $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            $count = 1;

                            if ($blogs):
                                foreach ($blogs as $blog):

                                    // Status badge color
                                    $statusClass = 'w3-gray';
                                    if ($blog['status'] === 'pending') {
                                        $statusClass = 'w3-orange';
                                    } elseif ($blog['status'] === 'approved') {
                                        $statusClass = 'w3-green';
                                    } elseif ($blog['status'] === 'rejected') {
                                        $statusClass = 'w3-red';
                                    }
                            ?>
                            <tr>
                                <td><?= $count ?></td>

                                <td><?= htmlspecialchars($blog['title']) ?></td>

                                <td><?= htmlspecialchars($blog['subtitle']) ?></td>

                                <td><?= htmlspecialchars(substr($blog['content'], 0, 50)) ?>...</td>

                                <!-- Image -->
                                <td>
                                    <?php if (!empty($blog['image'])): ?>
                                        <img
                                            src="/uploads/<?= htmlspecialchars($blog['image']) ?>"
                                            style="width:60px;height:40px;object-fit:cover;border-radius:4px;"
                                            alt="Blog Image">
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>

                                <!-- Status badge -->
                                <td>
                                    <span class="w3-tag <?= $statusClass ?> w3-round">
                                        <?= ucfirst($blog['status']) ?>
                                    </span>
                                </td>

                                <!-- Actions -->
                                <td>
                                    <a href="edit-blog.php?id=<?= $blog['id'] ?>"
                                       class="w3-button w3-blue w3-small w3-round">
                                        Edit
                                    </a>

                                    <a href="delete-blog.php?id=<?= $blog['id'] ?>"
                                       class="w3-button w3-red w3-small w3-round"
                                       onclick="return confirm('Are you sure?');">
                                        Delete
                                    </a>
                                </td>

                              
                            </tr>
                            <?php
                                    $count++;
                                endforeach;
                            else:
                            ?>
                            <tr>
                                <td colspan="8" class="w3-center">
                                    No blogs found.
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>
