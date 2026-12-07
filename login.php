<?php
session_start();
include 'db.php';

$login_failed = false;

// Check login when the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = trim($_POST['matric']);
    $password = $_POST['password'];

    // Look up the user by matric number
    $stmt = $conn->prepare("SELECT matric, name, password, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Check if the entered password matches the hashed password
        if (password_verify($password, $user['password'])) {
            // Save user info in session so other pages know they are logged in
            $_SESSION['matric'] = $user['matric'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            header("Location: display.php");
            exit();
        }
    }

    // Wrong matric or password
    $login_failed = true;
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Lab 5b</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php if ($login_failed): ?>
            <p>Invalid username or password, try <a href="login.php">login</a> again.</p>
        <?php else: ?>
            <h2>Login</h2>
            <form action="login.php" method="post">
                <div class="form-group">
                    <label for="matric">Matric:</label>
                    <input type="text" name="matric" id="matric" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" name="password" id="password" required>
                </div>
                <input type="submit" value="Login">
            </form>
            <p><a href="register.php">Register</a> here if you have not.</p>
        <?php endif; ?>
    </div>
</body>
</html>
