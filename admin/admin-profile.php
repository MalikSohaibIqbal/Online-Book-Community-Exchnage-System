<?php
session_start();
include("../dbconnection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];
$query = "SELECT * FROM user_tbl WHERE id='$id'";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $hashedPassword = md5($password);
        $updateQuery = "UPDATE user_tbl SET name='$name', email='$email', password='$hashedPassword' WHERE id='$id'";
    } else {
        $updateQuery = "UPDATE user_tbl SET name='$name', email='$email' WHERE id='$id'";
    }

    if (mysqli_query($conn, $updateQuery)) {
        echo "<script>alert('Profile updated successfully!'); window.location='admin-dashboard.php';</script>";
    } else {
        echo "<script>alert('Error updating profile!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
  background: linear-gradient(to right, #eef5ff, #fff4ec);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .form-container {
            max-width: 550px;
            margin: 60px auto;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0px 6px 18px rgba(0,0,0,0.1);
        }
        h2 {
            font-weight: bold;
            color: #0d6efd;
        }
        label {
            font-weight: 500;
        }
        .btn-primary {
            background: #0d6efd;
            border: none;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-primary:hover {
            background: #0b5ed7;
            transform: scale(1.02);
        }
    </style>
</head>
<body>
  <?php include 'admin-navbar.php'; ?>
  

    <!-- Profile Update Form -->
    <div class="form-container">
        <h2 class="text-center mb-4">Update Profile</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">New Password <small class="text-muted">(leave blank if not changing)</small></label>
                <input type="password" name="password" class="form-control" placeholder="Enter new password">
            </div>

            <button type="submit" name="update" class="btn btn-primary w-100">Update Profile</button>
        </form>
    </div>

</body>
</html>
