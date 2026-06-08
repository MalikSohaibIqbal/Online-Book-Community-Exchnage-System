<?php
function sendNotification($conn, $user_id, $sender_id, $message, $link = "book-requests.php") {
    $sql = "INSERT INTO notification_tbl (user_id, sender_id, message, link)
            VALUES ('$user_id', '$sender_id', '$message', '$link')";
    mysqli_query($conn, $sql);
}
?>
