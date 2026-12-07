<?php
// Protect this page: only logged-in users can update
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

// Save updated details when the user submits the form
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $name = trim($_POST['name']);
    $role = trim($_POST['role']);

    $stmt = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("sss", $name, $role, $matric);
    $stmt->execute();
    $stmt->close();

    header("Location: display.php");
    exit();
}

// Make sure a matric was passed in the URL (e.g. update.php?matric=A100)
if (!isset($_GET['matric'])) {
    header("Location: display.php");
    exit();
}

// Fetch the user's current data to pre-fill the form
$matric = $_GET['matric'];
$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    header("Location: display.php");
    exit();
}

$user = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User - Lab 5b</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Update User</h1>
        <form action="update.php" method="post">
            <div class="form-group">
                <label for="matric">Matric</label>
                <input type="text" name="matric" id="matric" value="<?php echo htmlspecialchars($user['matric']); ?>" readonly>
            </div>
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($user['name']); ?>" maxlength="100" required>
            </div>
            <div class="form-group">
                <label for="role">Access Level</label>
                <input type="text" name="role" id="role" value="<?php echo htmlspecialchars($user['role']); ?>" maxlength="10" required>
            </div>
            <input type="submit" value="Update">
            <a href="display.php" style="margin-left: 10px;">Cancel</a>
        </form>
    </div>
</body>
</html>
