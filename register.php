<?php
// Database configuration — UPDATED DB NAME
$host = 'localhost';
$dbname = 'robotics_hub_db';  // ← Changed to your requested name
$username = 'root';
$password = '';  // Default XAMPP MySQL password is empty

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $start_date = !empty($_POST['date']) ? $_POST['date'] : null;
    $message = trim($_POST['message'] ?? '');

    // Basic validation
    if (empty($full_name) || empty($email) || empty($course)) {
        die("Error: Full Name, Email, and Course are required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Invalid email format.");
    }

    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $pdo->prepare("INSERT INTO registrations (full_name, email, phone, course, start_date, message) 
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$full_name, $email, $phone, $course, $start_date, $message]);

        header("Location: thankyou.html");
        exit();

    } catch (PDOException $e) {
        die("Database error: " . $e->getMessage());
    }
} else {
    die("Invalid request method.");
}
?>