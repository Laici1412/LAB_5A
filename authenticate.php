<?php
include 'Database.php';
include 'User.php';

if (isset($_POST['submit']) && ($_SERVER['REQUEST_METHOD'] == 'POST')) {
    // 1. Create database connection
    $database = new Database();
    $db = $database->getConnection();

    // 2. Retrieve and sanitize inputs
    $matric = $db->real_escape_string($_POST['matric']);
    $password = $_POST['password'];

    if (!empty($matric) && !empty($password)) {
        $user = new User($db);
        $userDetails = $user->getUser($matric);

        // 3. Verify user and password
        if ($userDetails && password_verify($password, $userDetails['password'])) {
            session_start();
            $_SESSION['user_logged'] = $userDetails['matric'];
            
            header("Location: read.php");
            exit();
        } else {
            // Display error message (Figure 6)
            echo "<p style='color:red;'>Invalid username or password, try <a href='login.php'>login</a> again.</p>";
        }
    } else {
        echo "Please fill in all required fields.";
    }

    $db->close();
}
?>