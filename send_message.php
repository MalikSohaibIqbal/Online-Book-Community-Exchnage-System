<?php
session_start();
include("dbconnection.php");

if (!isset($_SESSION['user_id'])) exit();

$user_id = $_SESSION['user_id'];
$receiver_id = intval($_POST['receiver_id']);
$message = trim($_POST['message']);

if ($message != "") {
    mysqli_query($conn, "INSERT INTO messages_tbl (sender_id, receiver_id, message, created_at)
                         VALUES ('$user_id', '$receiver_id', '$message', NOW())");
}
?>
