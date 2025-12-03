<?php
// Start session
session_start();

// Database connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "bookhaven";

// Create connection (fixed — previously used $$conn and wrong DB var)
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die('Invalid request method.');
}

// Get and validate form data
$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if (!$fullname || !$email || !$username || !$password || !$confirm_password) {
    die('All fields are required.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die('Invalid email address.');
}

// Check if passwords match
if ($password !== $confirm_password) {
    die("Passwords do not match!");
}

// Hash password (restored)
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// HANDLE PROFILE IMAGE UPLOAD
$profileFileName = null;

if (!empty($_FILES['profile_image']['name']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
    $tmpName = $_FILES['profile_image']['tmp_name'];
    $name = basename($_FILES['profile_image']['name']);
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif'];

    if (!in_array($ext, $allowed)) {
        die('Unsupported file type.');
    }

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        die('Failed to create upload directory.');
    }

    $newName = uniqid('profile_', true) . '.' . $ext;
    $dest = $uploadDir . '/' . $newName;

    if (move_uploaded_file($tmpName, $dest)) {
        $profileFileName = 'uploads/' . $newName;
    } else {
        $profileFileName = null;
    }
}

// INSERT USER INCLUDING profile_image
$sql = "INSERT INTO users (fullname, email, username, password, profile_image)
        VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

// bind hashed password
$stmt->bind_param("sssss", $fullname, $email, $username, $hashed_password, $profileFileName);

if ($stmt->execute()) {
    echo "✅ Signup successful! You can now <a href='login.php'>Login</a>";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>