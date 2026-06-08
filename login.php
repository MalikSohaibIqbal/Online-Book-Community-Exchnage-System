<?php
session_start();
include 'dbconnection.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $role = $_POST['role'];

    $query = "SELECT * FROM user_tbl WHERE email='$email' AND password='$password' AND role='$role'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['user_name'] = $row['name'];

        if ($role == "Admin") {
            echo "<script>alert('Login successful as Admin!'); window.location='admin/admin-dashboard.php';</script>";
        } else {
            echo "<script>alert('Login successful as User!'); window.location='user-dashboard.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid Email, Password, or Role!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Book Exchange</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {   background: linear-gradient(to right, #eef5ff, #fff4ec);
</style>
</head>
<body>
    <div class="container">
        <!-- Left Form Section -->
        <div class="form-section">
            <h2>Login to Book Exchange</h2>
            <form method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role" required>
                    <option value="">-- Select Role --</option>
                    <option value="User">User</option>
                    <option value="Admin">Admin</option>
                </select>
                <button type="submit" name="login">Login</button>
            </form>
            <p>Don’t have an account? <a href="register.php">Register</a></p>
            <p>Go Back to <a href="index.php">Home</a></p>
        </div>

        <!-- Right Image Section -->
        <div class="image-section"></div>
    </div>
</body>
</html>
