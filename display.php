<?php
// Protect this page: redirect to login if user is not logged in
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Get all users from the database
$sql = "SELECT matric, name, role FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users List - Lab 5b</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <h2>Users List</h2>
            <div>
                Welcome, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong> |
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <table>
            <tr>
                <th>Matric</th>
                <th>Name</th>
                <th>Level</th>
                <th colspan="2">Action</th>
            </tr>
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['matric']); ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td><?php echo htmlspecialchars($row['role']); ?></td>
                    <td><a href="update.php?matric=<?php echo urlencode($row['matric']); ?>">Update</a></td>
                    <td><a href="delete.php?matric=<?php echo urlencode($row['matric']); ?>" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">No users found.</td>
                </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
