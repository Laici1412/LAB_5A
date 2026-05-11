<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
?>

<?php
include 'Database.php';

$matric = $_POST['matric'];
$name = $_POST['name'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];

// Check if the matrix already exists
$checkSql = "SELECT matric FROM users WHERE matric = '$matric'";
$checkResult = $conn->query($checkSql);

if ($checkResult->num_rows > 0) {
    // If it exists, display an error message and do not proceed with the INSERT.
    echo "Error: Matric $matric already exists! <a href='register.php'>Try again</a>";
} else {
    // If it doesn't exist yet, then do an INSERT
    $sql = "INSERT INTO users (matric, name, password, role) VALUES ('$matric', '$name', '$password', '$role')";

    if ($conn->query($sql) === TRUE) {
    header("Location: login.php?status=success");
    exit(); 
} else {
    echo "Error: " . $conn->error;
}
}

$conn->close();
?>