<?php
session_start();
include("dbconnection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$request_id = intval($_GET['request_id']);
$receiver_id = intval($_GET['receiver_id']);

/* ✅ Handle Feedback Submission */
if (isset($_POST['submit_feedback'])) {
    $rating = intval($_POST['rating']);
    $comments = mysqli_real_escape_string($conn, $_POST['comments']);
    $given_to = $receiver_id;

    mysqli_query($conn, "INSERT INTO feedback_tbl (request_id, given_by, given_to, rating, comments, created_at)
                         VALUES ('$request_id', '$user_id', '$given_to', '$rating', '$comments', NOW())");

    // 🔔 Notification for feedback receiver
    $msg = "⭐ You received new feedback on a completed request!";
    mysqli_query($conn, "INSERT INTO notification_tbl (user_id, sender_id, message, link, is_read, created_at)
                         VALUES ('$given_to', '$user_id', '$msg', 'feedback.php', 0, NOW())");

    echo "<script>alert('✅ Feedback submitted successfully!');window.location='book-requests.php';</script>";
    exit();
}

/* Fetch book + user info */
$info = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT r.*, b.title, u.name AS receiver_name
    FROM request_tbl r
    JOIN book_tbl b ON r.book_id = b.book_id
    JOIN user_tbl u ON u.id = '$receiver_id'
    WHERE r.request_id='$request_id'
"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Give Feedback</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(to right,#fff4ec,#eef5ff);font-family:'Poppins',sans-serif;}
.card{max-width:600px;margin:auto;margin-top:60px;padding:25px;border-radius:15px;box-shadow:0 4px 15px rgba(0,0,0,0.1);}
.btn-submit{background:#007bff;color:white;border:none;padding:8px 16px;border-radius:8px;}
.btn-submit:hover{background:#0056b3;}
</style>
</head>
<body>
<div class="card">
  <h3 class="text-center text-primary mb-3">Feedback for <?= htmlspecialchars($info['receiver_name']) ?></h3>
  <p><strong>Book:</strong> <?= htmlspecialchars($info['title']) ?></p>
  <form method="POST">
    <div class="mb-3">
      <label class="form-label">Rating (1–5)</label>
      <select name="rating" class="form-select" required>
        <option value="">Select rating</option>
        <?php for($i=1;$i<=5;$i++): ?>
          <option value="<?= $i ?>"><?= $i ?> ⭐</option>
        <?php endfor; ?>
      </select>
    </div>
    <div class="mb-3">
      <label class="form-label">Comments</label>
      <textarea name="comments" class="form-control" rows="4" placeholder="Write your feedback..." required></textarea>
    </div>
    <button type="submit" name="submit_feedback" class="btn-submit w-100">Submit Feedback</button>
  </form>
</div>
</body>
</html>
