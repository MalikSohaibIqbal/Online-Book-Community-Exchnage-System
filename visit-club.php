<?php
session_start();
include("dbconnection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Validate club_id
if (!isset($_GET['club_id']) || !is_numeric($_GET['club_id'])) {
    die("Invalid club ID.");
}
$club_id = $_GET['club_id'];

// Fetch club details
$club_sql = "SELECT * FROM book_clubs WHERE club_id='$club_id'";
$club_res = mysqli_query($conn, $club_sql);
if (mysqli_num_rows($club_res) == 0) {
    die("Club not found.");
}
$club = mysqli_fetch_assoc($club_res);

// Handle new post submission
if (isset($_POST['new_post'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $content = mysqli_real_escape_string($conn, $_POST['content']);
    if (!empty($title) && !empty($content)) {
        mysqli_query($conn, "INSERT INTO club_posts (club_id, user_id, title, content) VALUES ('$club_id','$user_id','$title','$content')");
        $_SESSION['club_msg'] = "Post added successfully!";
        header("Location: visit-club.php?club_id=$club_id");
        exit();
    } else {
        $error_msg = "Both title and content are required.";
    }
}

// Fetch all posts
$posts_sql = "SELECT p.*, u.name 
              FROM club_posts p 
              JOIN user_tbl u ON p.user_id=u.id 
              WHERE p.club_id='$club_id' 
              ORDER BY p.created_at DESC";
$posts_res = mysqli_query($conn, $posts_sql);

// Array of background colors for posts by different users
$colors = ['#eaf3ff', '#fff9e6', '#e6ffe6', '#ffe6f2', '#f3f0ff'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($club['name']); ?> - Discussions</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {font-family: 'Poppins', sans-serif; background: #f6f8fa;}
.container {display: flex; flex-wrap: wrap; gap: 20px; }
.left, .right {background: #fff; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); padding: 20px;}
.left {flex: 1; min-width: 300px;}
.right {flex: 2; min-width: 400px; max-height: 700px; overflow-y: auto;}
.post-card {border-radius: 12px; padding: 15px; margin-bottom: 15px; transition: 0.3s; position: relative;}
.post-card:hover {transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,0,0,0.1);}
.new-post {padding: 20px; border-radius: 12px;}
.new-post button {width: 100%;}
h2 {margin-bottom: 15px;}
</style>
</head>
<body>
<?php include 'user-navbar.php'; ?>

<div class="container mt-4">
    <!-- Left: New Post Form -->
    <div class="left">
        <h2>📄Create New Post</h2>
        <?php
        if (isset($_SESSION['club_msg'])) {
            echo '<div class="alert alert-success">'.htmlspecialchars($_SESSION['club_msg']).'</div>';
            unset($_SESSION['club_msg']);
        }
        if (isset($error_msg)) {
            echo '<div class="alert alert-danger">'.htmlspecialchars($error_msg).'</div>';
        }
        ?>
        <div class="new-post">
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control" rows="6" required></textarea>
                </div>
                <button type="submit" name="new_post" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Post</button>
            </form>
        </div>
    </div>

    <!-- Right: Existing Posts -->
    <div class="right">
        <h2>💬 Discussions</h2>
        <?php if (mysqli_num_rows($posts_res) > 0): ?>
            <?php while($post = mysqli_fetch_assoc($posts_res)): 
                // Assign color based on user_id
                $color = $colors[$post['user_id'] % count($colors)];
            ?>
                <div class="post-card" style="background-color: <?php echo $color; ?>;">
                    <h5><?php echo htmlspecialchars($post['title']); ?></h5>
                    <p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                    <small class="text-muted">Posted by <?php echo htmlspecialchars($post['name']); ?> on <?php echo date("M d, Y h:i A", strtotime($post['created_at'])); ?></small>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-muted">No discussions yet. Be the first to post!</p>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
