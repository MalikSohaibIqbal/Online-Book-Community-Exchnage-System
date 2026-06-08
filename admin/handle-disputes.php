<?php
session_start();
include("../dbconnection.php");

// Check admin login
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Handle deletion and notification
if(isset($_GET['delete']) && isset($_GET['type']) && isset($_GET['user_id'])){
    $id = intval($_GET['delete']);
    $type = $_GET['type']; // feedback or club
    $user_id = intval($_GET['user_id']);

    if($type == 'feedback'){
        mysqli_query($conn, "DELETE FROM feedback_tbl WHERE feedback_id=$id");
        $msg = "Feedback deleted successfully.";
    } elseif($type == 'club'){
        mysqli_query($conn, "DELETE FROM club_posts WHERE post_id=$id");
        $msg = "Club post deleted successfully.";
    }
}

// Handle sending custom notification
if(isset($_POST['notify_user'])){
    $user_id = intval($_POST['user_id']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    mysqli_query($conn, "INSERT INTO notification_tbl (user_id, sender_id, message, created_at) VALUES ($user_id, {$_SESSION['user_id']}, '$message', NOW())");
    $msg_notify = "User has been notified.";
}

// Fetch feedbacks with user info
$feedbacks = mysqli_query($conn, "
    SELECT f.feedback_id, f.comments, f.given_by, f.given_to, f.created_at,
           ub.name AS given_by_name, ut.name AS given_to_name
    FROM feedback_tbl f
    JOIN user_tbl ub ON f.given_by = ub.id
    JOIN user_tbl ut ON f.given_to = ut.id
    ORDER BY f.created_at DESC
");

// Fetch club posts with user info
$clubs = mysqli_query($conn, "
    SELECT c.post_id, c.club_id, c.user_id, c.title, c.content, c.created_at, u.name AS user_name, bc.name AS club_name
    FROM club_posts c
    JOIN user_tbl u ON c.user_id = u.id
    JOIN book_clubs bc ON c.club_id = bc.club_id
    ORDER BY c.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dispute Handling - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif;   background: linear-gradient(to right, #eef5ff, #fff4ec);
 }
.table-container { margin-top: 30px; }
textarea { resize: none; }
</style>
</head>
<body>

<?php include 'admin-navbar.php'; ?>

<div class="container table-container">
    <h2 class="text-center mb-4">Dispute Handling</h2>

    <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
    <?php if(isset($msg_notify)) echo "<div class='alert alert-success'>$msg_notify</div>"; ?>

    <!-- Instructions -->
    <div class="alert alert-danger">
        <strong class="text-dark">Instructions:</strong> Review all user feedbacks and club posts. You can delete any record that violates rules and notify the user using the "Notify User" button. Always maintain a professional tone in notifications.
    </div>

    <!-- Feedbacks -->
    <h4>User Feedbacks</h4>
    <div class="table-responsive mb-5">
    <table class="table table-bordered shadow-sm bg-white">
        <thead class="table-dark">
            <tr>
                <th>Given By</th>
                <th>Given To</th>
                <th>Comments</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if($feedbacks && mysqli_num_rows($feedbacks) > 0): ?>
            <?php while($f=mysqli_fetch_assoc($feedbacks)): ?>
            <tr>
                <td><?php echo htmlspecialchars($f['given_by_name']); ?></td>
                <td><?php echo htmlspecialchars($f['given_to_name']); ?></td>
                <td><?php echo htmlspecialchars($f['comments']); ?></td>
                <td>
                    <a href="?delete=<?php echo $f['feedback_id']; ?>&type=feedback&user_id=<?php echo $f['given_by']; ?>" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Delete this feedback?')">Delete</a>
                    
                    <!-- Notify User Form -->
                    <form method="post" style="display:inline-block;">
                        <input type="hidden" name="user_id" value="<?php echo $f['given_by']; ?>">
                        <textarea name="message" placeholder="Notify user..." class="form-control mb-1" required></textarea>
                        <button type="submit" name="notify_user" class="btn btn-primary btn-sm">Notify User</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4" class="text-center">No feedbacks found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>

    <!-- Club Posts -->
    <h4>Club Posts</h4>
    <div class="table-responsive">
    <table class="table table-bordered shadow-sm bg-white">
        <thead class="table-dark">
            <tr>
                <th>User</th>
                <th>Club</th>
                <th>Title</th>
                <th>Content</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if($clubs && mysqli_num_rows($clubs) > 0): ?>
            <?php while($c=mysqli_fetch_assoc($clubs)): ?>
            <tr>
                <td><?php echo htmlspecialchars($c['user_name']); ?></td>
                <td><?php echo htmlspecialchars($c['club_name']); ?></td>
                <td><?php echo htmlspecialchars($c['title']); ?></td>
                <td><?php echo htmlspecialchars($c['content']); ?></td>
                <td>
                    <a href="?delete=<?php echo $c['post_id']; ?>&type=club&user_id=<?php echo $c['user_id']; ?>" class="btn btn-danger btn-sm mb-1" onclick="return confirm('Delete this post?')">Delete</a>

                    <!-- Notify User Form -->
                    <form method="post" style="display:inline-block;">
                        <input type="hidden" name="user_id" value="<?php echo $c['user_id']; ?>">
                        <textarea name="message" placeholder="Notify user..." class="form-control mb-1" required></textarea>
                        <button type="submit" name="notify_user" class="btn btn-primary btn-sm">Notify User</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">No club posts found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
