<?php
session_start();

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request method.');
}

// Database connection (fix: use same DB as signup)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "enrollment_db";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get and validate input
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    die('All fields are required.');
}

// Prepare and execute
$sql = "SELECT id, fullname, email, username, password, profile_image FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("s", $username);

if (!$stmt->execute()) {
    die("Execute failed: " . $stmt->error);
}

$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result($id, $fullname, $email, $db_user, $db_password, $profile_image);
    $stmt->fetch();

    if ($db_password && password_verify($password, $db_password)) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $id;
        $_SESSION['username'] = $db_user;
        $_SESSION['profile_image'] = $profile_image;

        header("Location: dashboard.php");
        exit();
    } else {
        echo "❌ Invalid password!";
    }
} else {
    echo "❌ No user found!";
}

$stmt->close();
$conn->close();
?>
