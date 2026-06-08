<?php
// Fixed fetch_messages.php
session_id($_GET['sid'] ?? session_id());
session_start();
include("dbconnection.php");

if (!isset($_SESSION['user_id'])) exit();

$user_id = $_SESSION['user_id'];
$receiver_id = intval($_GET['receiver_id']);

$q = "SELECT sender_id, receiver_id, message, created_at
      FROM messages_tbl
      WHERE (sender_id='$user_id' AND receiver_id='$receiver_id')
         OR (sender_id='$receiver_id' AND receiver_id='$user_id')
      ORDER BY created_at ASC";
$res = mysqli_query($conn, $q);

while ($row = mysqli_fetch_assoc($res)) {
    $class = ($row['sender_id'] == $user_id) ? "sent" : "received";
    echo "<div class='message $class'>
            ".htmlspecialchars($row['message'])."
            <div class='message-time'>".date('h:i A', strtotime($row['created_at']))."</div>
          </div>";
}
?>
