<?php
// For development only – shows errors
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'config.php'; // Your DB connection file

// Check if form submitted
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    // Get form values
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    // Validate required fields
    if($name == '' || $email == '' || $subject == '' || $message == ''){
        echo "Please fill all fields.";
        exit;
    }

    // Insert message into DB (prepared statement)
    $stmt = $conn->prepare("INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    if($stmt->execute()){
        echo "Message sent successfully!";
    } else {
        echo "Something went wrong. Please try again.";
    }

    $stmt->close();
    $conn->close();

} else {
    echo "Invalid request.";
}
?>
