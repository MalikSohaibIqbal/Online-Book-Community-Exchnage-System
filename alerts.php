<?php
session_start();
include 'dbconnection.php';
include 'user-navbar.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Notifications & Feedbacks</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f3f5f9;
    margin: 0;
    padding: 0;
}
.container {
    width: 90%;
    max-width: 1200px;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
}
.section {
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    padding: 25px 30px;
    width: 48%;
    min-height: 450px;
}
.section h2 {
    color: #333;
    border-left: 5px solid #007bff;
    padding-left: 10px;
    margin-bottom: 15px;
}
.notification {
    background: #eaf3ff;
    border-left: 5px solid #007bff;
    margin: 12px 0;
    padding: 10px 15px;
    border-radius: 10px;
}
.feedback {
    background: #fff9e6;
    border-left: 5px solid #ffc107;
    margin: 12px 0;
    padding: 10px 15px;
    border-radius: 10px;
}
p {
    margin: 5px 0;
}
.rating {
    color: #f39c12;
    font-weight: bold;
}
small {
    color: #777;
}
@media (max-width: 900px) {
    .container {
        flex-direction: column;
    }
    .section {
        width: 100%;
    }
}
</style>
</head>
<body>
<div class="container">

    <!-- 📢 Notifications (Left Side) -->
    <div class="section">
        <h2>📢 Notifications</h2>
        <?php
        $sql = "SELECT n.*, u.name AS sender_name 
                FROM notification_tbl n 
                JOIN user_tbl u ON n.sender_id = u.id 
                WHERE n.user_id = '$user_id' 
                ORDER BY n.created_at DESC";
        $res = $conn->query($sql);
        if ($res->num_rows > 0) {
            while ($row = $res->fetch_assoc()) {
                echo "
                <div class='notification'>
                    <p><strong>From:</strong> {$row['sender_name']}</p>
                    <p>{$row['message']}</p>
                    <small>📅 {$row['created_at']}</small>
                </div>";
            }
        } else {
            echo "<p>No notifications yet.</p>";
        }
        ?>
    </div>

    <!-- ⭐ Feedbacks (Right Side) -->
    <div class="section">
        <h2>⭐ Feedbacks</h2>
        <?php
        $sql2 = "SELECT f.*, u.name AS given_by_name 
                 FROM feedback_tbl f
                 JOIN user_tbl u ON f.given_by = u.id
                 WHERE f.given_to = '$user_id'
                 ORDER BY f.created_at DESC";
        $res2 = $conn->query($sql2);
        if ($res2->num_rows > 0) {
            while ($row2 = $res2->fetch_assoc()) {
                echo "
                <div class='feedback'>
                    <p><strong>From:</strong> {$row2['given_by_name']}</p>
                    <p><strong>Rating:</strong> <span class='rating'>⭐ {$row2['rating']}/5</span></p>
                    <p><strong>Comment:</strong> {$row2['comments']}</p>
                    <small>📅 {$row2['created_at']}</small>
                </div>";
            }
        } else {
            echo "<p>No feedback received yet.</p>";
        }
        ?>
    </div>

</div>
</body>
</html>
