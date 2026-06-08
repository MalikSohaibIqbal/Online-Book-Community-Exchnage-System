<?php
include 'dbconnection.php';

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = md5($_POST['password']); // hashed password
    $role = $_POST['role'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $query = "INSERT INTO user_tbl (name, email, password, role, phone, address)
              VALUES ('$name', '$email', '$password', '$role', '$phone', '$address')";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Registration successful! Please login now.'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Error: Could not register.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Book Exchange</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {   background: linear-gradient(to right, #eef5ff, #fff4ec);
</style>
</head>
<body>
    <div class="container">
        <div class="form-section">
            <h2>Register for Book Exchange</h2>
            <form method="POST">
                <div class="input-group">
                    <input type="text" name="name" placeholder="Full Name" required>
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="input-group">
                    <input type="text" name="phone" placeholder="Phone Number" required>
                    <select name="role" required>
                        <option value="">-- Select Role --</option>
                        <option value="User">User</option>
                        <option value="Admin">Admin</option>
                    </select>
                </div>
                <input type="password" name="password" placeholder="Password" required>
                <textarea name="address" placeholder="Address" required></textarea>
                <button type="submit" name="register">Register</button>
            </form>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </div>

        <div class="image-section"></div>
    </div>
</body>
</html>
