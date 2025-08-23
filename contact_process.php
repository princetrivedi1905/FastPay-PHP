<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if (!empty($name) && !empty($email) && !empty($message)) {
        $query = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";
        if (mysqli_query($conn, $query)) {
            echo "<script>alert('✅ Message sent successfully!'); window.location.href='index.php#contact';</script>";
        } else {
            echo "<script>alert('❌ Something went wrong.'); window.location.href='index.php#contact';</script>";
        }
    } else {
        echo "<script>alert('⚠ Please fill all fields.'); window.location.href='index.php#contact';</script>";
    }
}
?>
