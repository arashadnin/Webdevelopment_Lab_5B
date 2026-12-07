<?php
include 'db.php';

$message = "";

// Run this block when the user clicks Submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = trim($_POST['matric']);
    $name = trim($_POST['name']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (!empty($matric) && !empty($name) && !empty($password) && !empty($role)) {
        // Encrypt the password before saving it to the database
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user safely using a prepared statement
        $stmt = $conn->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $matric, $name, $hashed_password, $role);

        if ($stmt->execute()) {
            $message = "<p class='msg-success'>Registration successful! <a href='login.php'>Login here</a>.</p>";
        } else {
            $message = "<p class='msg-error'>Error: " . htmlspecialchars($stmt->error) . "</p>";
        }
        $stmt->close();
    } else {
        $message = "<p class='msg-error'>Please fill in all fields.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Lab 5b</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Register</h2>
        <?php echo $message; ?>

        <form action="register.php" method="post">
            <div class="form-group">
                <label for="matric">Matric:</label>
                <input type="text" name="matric" id="matric" maxlength="10" required>
            </div>
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" name="name" id="name" maxlength="100" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="form-group">
                <label for="role">Role:</label>
                <select name="role" id="role" required>
                    <option value="">Please select</option>
                    <option value="lecturer">lecturer</option>
                    <option value="student">student</option>
                </select>
            </div>
            <input type="submit" value="Submit">
        </form>

        <p>Already registered? <a href="login.php">Login here</a>.</p>
    </div>
</body>
</html>
