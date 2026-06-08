<?php
session_start();
include("../dbconnection.php");

// Check if admin is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Add new club
if(isset($_POST['add_club'])){
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $sql = "INSERT INTO book_clubs (name, description) VALUES ('$name', '$desc')";
    if(mysqli_query($conn, $sql)){
        $msg = "New club added successfully!";
    } else {
        $msg = "Error: ".mysqli_error($conn);
    }
}

// Update club
if(isset($_POST['update_club'])){
    $id = $_POST['club_id'];
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $sql = "UPDATE book_clubs SET name='$name', description='$desc' WHERE club_id=$id";
    if(mysqli_query($conn, $sql)){
        $msg = "Club updated successfully!";
    } else {
        $msg = "Error: ".mysqli_error($conn);
    }
}

// Delete club
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM book_clubs WHERE club_id=$id");
    header("Location: manage-clubs.php");
    exit();
}

// Fetch all clubs with member count
$clubs = mysqli_query($conn, "
    SELECT c.*, 
           (SELECT COUNT(*) FROM club_members cm WHERE cm.club_id = c.club_id) AS members_count
    FROM book_clubs c
    ORDER BY c.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Clubs - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(to right, #eef5ff, #fff4ec);
    font-family: 'Poppins', sans-serif;
}
.table-container { 
    margin-top: 30px; 
}
.table thead {
    background: #007bff;
    color: white;
}
.badge-members {
    background-color: #28a745;
    font-size: 0.85rem;
    padding: 5px 10px;
    border-radius: 15px;
}
.card {
    border-radius: 10px;
}
h2 {
    color: #ff6600;
    font-weight: 700;
}
</style>
</head>
<body>

<?php include 'admin-navbar.php'; ?>

<div class="container table-container">
    <h2 class="text-center mb-4">Manage Book Clubs</h2>

    <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

    <!-- Add New Club Form -->
    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title">Add New Club</h5>
            <form method="post">
                <div class="mb-3">
                    <label>Club Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
                <button type="submit" name="add_club" class="btn btn-primary">Add Club</button>
            </form>
        </div>
    </div>

    <!-- Clubs Table -->
    <div class="table-responsive">
        <table class="table table-bordered shadow-sm bg-white align-middle text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Members</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if(mysqli_num_rows($clubs) > 0): ?>
                <?php while($club = mysqli_fetch_assoc($clubs)): ?>
                    <tr>
                        <form method="post">
                            <td>
                                <?php echo $club['club_id']; ?>
                                <input type="hidden" name="club_id" value="<?php echo $club['club_id']; ?>">
                            </td>
                            <td>
                                <input type="text" name="name" class="form-control" 
                                       value="<?php echo htmlspecialchars($club['name']); ?>">
                            </td>
                            <td>
                                <textarea name="description" class="form-control" rows="2"><?php echo htmlspecialchars($club['description']); ?></textarea>
                            </td>
                            <td>
                                <span class="badge badge-members">
                                    <i class="bi bi-people-fill"></i> <?php echo $club['members_count']; ?>
                                </span>
                            </td>
                            <td><?php echo $club['created_at']; ?></td>
                            <td>
                                <button type="submit" name="update_club" class="btn btn-success btn-sm mb-1">
                                    Update
                                </button>
                                <a href="?delete=<?php echo $club['club_id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Are you sure to delete this club?')">
                                   Delete
                                </a>
                            </td>
                        </form>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center text-muted">No clubs found.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
