<?php
session_start();
include("../dbconnection.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Update user
if(isset($_POST['update_user'])){
    $id = $_POST['user_id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    mysqli_query($conn, "UPDATE user_tbl SET name='$name', email='$email', phone='$phone', address='$address' WHERE id=$id");
    $msg = "User updated successfully!";
}

// Delete user
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM user_tbl WHERE id=$id");
    header("Location: manage-users.php");
    exit();
}

// Fetch all users
$users = mysqli_query($conn, "SELECT * FROM user_tbl ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users - Admin</title>
<style>body {   background: linear-gradient(to right, #eef5ff, #fff4ec);
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<?php include 'admin-navbar.php'; ?>

<div class="container py-4">
    <h2 class="text-center mb-4">Manage Users</h2>
    <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

    <div class="table-responsive">
        <table class="table table-bordered shadow-sm bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php while($user = mysqli_fetch_assoc($users)): ?>
                <tr>
                    <form method="post">
                        <td><?php echo $user['id']; ?>
                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                        </td>
                        <td><input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>"></td>
                        <td><input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>"></td>
                        <td><input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>"></td>
                        <td><input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($user['address']); ?>"></td>
                        <td>
                            <button type="submit" name="update_user" class="btn btn-success btn-sm mb-1">Update</button>
                            <a href="?delete=<?php echo $user['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')">Delete</a>
                        </td>
                    </form>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
