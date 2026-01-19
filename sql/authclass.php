<?php
function registerUser($pdo, $name, $email, $hashedPassword) {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) 
                           VALUES (:name, :email, :password)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashedPassword);
    return $stmt->execute();
}

function getUserByEmail($pdo, $email) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Make sure this file has access to the $pdo connection
// If not, pass $pdo as parameter (which you're doing correctly)

// Function to get user by email and password
function getUserByEmailAndPassword($pdo, $email, $password) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email AND password = :password LIMIT 1");
        $stmt->execute([
            ':email' => $email,
            ':password' => $password
        ]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // You can log the error or display for debugging
        echo "Error: " . $e->getMessage();
        return false;
    }
}

?>
