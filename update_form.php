<?php
session_start();
if (!isset($_SESSION['user_logged'])) {
    header("Location: login.php");
    exit();
}
include 'Database.php';
include 'User.php';

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $matric = $_GET['matric'];

    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);
    $userDetails = $user->getUser($matric);
    $db->close();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Update User</title>
    </head>
    <body>
        <h2>Update User</h2>
        <form action="update.php" method="post">
            <label for="matric">Matric:</label>
            <input type="text" name="matric" value="<?php echo $userDetails['matric']; ?>" readonly><br>
            
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo $userDetails['name']; ?>" required><br>
            
            <label for="role">Role:</label>
            <select name="role" id="role" required>
                <option value="">Please select</option>
                <option value="lecturer" <?php if ($userDetails['role'] == 'lecturer') echo "selected"; ?>>Lecturer</option>
                <option value="student" <?php if ($userDetails['role'] == 'student') echo "selected"; ?>>Student</option>
            </select><br>
            
            <input type="submit" value="Update">
            <a href="read.php">Cancel</a>
        </form>
    </body>
    </html>
    <?php
}
?>