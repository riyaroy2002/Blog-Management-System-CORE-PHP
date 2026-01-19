<?php
function getTotalUsers($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'");
    return $stmt->fetchColumn();
}

function getTotalBlogs($pdo) {
    $stmt = $pdo->query("SELECT COUNT(*) FROM blogs");
    return $stmt->fetchColumn();
}
