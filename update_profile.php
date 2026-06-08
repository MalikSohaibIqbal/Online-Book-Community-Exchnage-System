<?php
session_start();
include("dbconnection.php"); 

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
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $hashedPassword = md5($password);
        $updateQuery = "UPDATE user_tbl SET name='$name', email='$email', phone='$phone', address='$address', password='$hashedPassword' WHERE id='$id'";
    } else {
        $updateQuery = "UPDATE user_tbl SET name='$name', email='$email', phone='$phone', address='$address' WHERE id='$id'";
    }

    if (mysqli_query($conn, $updateQuery)) {
        echo "<script>alert('Profile updated successfully!'); window.location='user-dashboard.php';</script>";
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
            max-width: 600px;
            margin: 70px auto;
            padding: 35px;
            background: #ffffff;
            border-radius: 15px;
            border: 1px solid #e0e0e0;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease-in-out;
        }
        .form-container:hover {
            transform: scale(1.01);
            box-shadow: 0px 10px 28px rgba(0, 0, 0, 0.15);
        }
        h2 {
            font-weight: 700;
            color: #0d6efd;
            text-align: center;
            margin-bottom: 25px;
        }
        label {
            font-weight: 500;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px 12px;
            border: 1px solid #ccc;
            transition: 0.3s;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 8px rgba(13, 110, 253, 0.3);
        }
        .btn-primary {
            background: linear-gradient(90deg, #007bff, #ff6600);
            border: none;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: scale(1.03);
            opacity: 0.9;
        }
    </style>
</head>
<body>
    
    <!-- Navbar -->
    <div class="sticky-top">
        <?php include 'user-navbar.php'; ?>
    </div>

    <!-- Profile Update Form -->
    <div class="form-container">
        <h2>Update Profile</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" 
                       value="<?php echo htmlspecialchars($user['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" 
                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" class="form-control" 
                       value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">New Password 
                    <small class="text-muted">(leave blank if not changing)</small>
                </label>
                <input type="password" name="password" class="form-control" placeholder="Enter new password">
            </div>

            <button type="submit" name="update" class="btn btn-primary w-100">Update Profile</button>
        </form>
    </div>

</body>
</html>
