<?php
  $host    = 'localhost';
  $db      = 'blog_management_system_core_php';
  $user    = 'root';
  $pass    = '';
  $charset = 'utf8mb4';
  $dsn     = "mysql:host=$host;dbname=$db;charset=$charset";

  try {
      $pdo = new PDO($dsn, $user, $pass);
      $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  } catch (PDOException $e) {
      echo "DB Connection failed: " . $e->getMessage();
      exit;
  }
?>
<!-- CREATE DATABASE blog_management_system_core_php;
USE blog_management_system_core_php;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'user') DEFAULT 'user',
  joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE blogs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  title VARCHAR(255) NOT NULL,
  subtitle VARCHAR(255) NOT NULL,
  content TEXT NOT NULL,
  image TEXT NOT NULL,
  status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
); 

INSERT INTO users (name, email, password, role, joined_at)
VALUES ('Admin','admin@blog.com',MD5('Password123#'),'admin',NOW());
-->
