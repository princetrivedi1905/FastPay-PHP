<?php
include("db.php"); // Database connection
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Basic validation
    if (empty($name) || empty($email) || empty($password)) {
        die("All fields are required!");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format!");
    }

    if ($password !== $confirm_password) {
        die("Passwords do not match!");
    }

    // Password hashing
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        die("Email already registered. Please login.");
    }
    $check->close();

    // Insert new user
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashedPassword);

    if ($stmt->execute()) {
        // Get new user ID
        $user_id = $stmt->insert_id;

        // Add wallet entry with ₹2500 balance
        $wallet = $conn->prepare("INSERT INTO wallet (user_id, balance) VALUES (?, 2500)");
        $wallet->bind_param("i", $user_id);
        $wallet->execute();
        $wallet->close();

        // Add welcome bonus transaction
        $txn = $conn->prepare("INSERT INTO transactions (user_id, type, amount, description) 
                               VALUES (?, 'credit', 2500, 'Welcome Bonus')");
        $txn->bind_param("i", $user_id);
        $txn->execute();
        $txn->close();

        echo "<script>alert('Signup successful! Welcome bonus ₹2500 added. Please login.'); window.location.href='login.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
