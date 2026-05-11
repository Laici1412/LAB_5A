<?php
// Secure the page: Only logged-in users can see this table
session_start();
if (!isset($_SESSION['user_logged'])) {
    header("Location: login.php");
    exit();
}

include 'Database.php';
include 'User.php';

// 1. Initialize Database and User objects
$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// 2. Fetch all users from the database
$result = $user->getUsers();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User List</title>
</head>
<body>
    <h2>Users List</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th colspan="2">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                // Loop through each user and display them in a row
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <tr>
                        <td><?php echo $row["matric"]; ?></td>
                        <td><?php echo $row["name"]; ?></td>
                        <td><?php echo $row["role"]; ?></td>
                        <td><a href="update_form.php?matric=<?php echo $row["matric"]; ?>">Update</a></td>
                        <td><a href="delete.php?matric=<?php echo $row["matric"]; ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a></td>
                    </tr>
                    <?php
                }
            } else {
                echo "<tr><td colspan='5'>No users found</td></tr>";
            }
            // 3. Close the connection
            $db->close();
            ?>
        </tbody>
    </table>
    <br>
    <a href="logout.php">Logout</a>
</body>
</html>