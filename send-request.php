<?php
session_start();
include("dbconnection.php");

if (!isset($_SESSION['user_id'])) {
    echo "<script>
            alert('Please login first.');
            window.location.href='login.php';
          </script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = intval($_SESSION['user_id']);
    $book_id = isset($_POST['book_id']) ? intval($_POST['book_id']) : 0;
    $request_type = isset($_POST['request_type']) ? mysqli_real_escape_string($conn, $_POST['request_type']) : '';
    $requested_days = isset($_POST['requested_days']) ? intval($_POST['requested_days']) : 0;

    if ($book_id > 0 && !empty($request_type) && $requested_days > 0) {
        $book_sql = "SELECT user_id FROM book_tbl WHERE book_id='$book_id' LIMIT 1";
        $book_res = mysqli_query($conn, $book_sql);

        if ($book_res && mysqli_num_rows($book_res) > 0) {
            $book_row = mysqli_fetch_assoc($book_res);
            $receiver_id = intval($book_row['user_id']);

            if ($receiver_id == $user_id) {
                echo "<script>
                        alert('You cannot send a request to your own book.');
                        window.location.href='user-dashboard.php';
                      </script>";
                exit();
            }

            $check_sql = "SELECT * FROM request_tbl WHERE sender_id='$user_id' AND book_id='$book_id'";
            $check_res = mysqli_query($conn, $check_sql);

            if ($check_res && mysqli_num_rows($check_res) > 0) {
                echo "<script>
                        alert('You have already sent a request for this book.');
                        window.location.href='user-dashboard.php';
                      </script>";
                exit();
            }

            $insert_sql = "INSERT INTO request_tbl (book_id, request_type, requested_days, sender_id, receiver_id, status, requested_at) 
                           VALUES ('$book_id', '$request_type', '$requested_days', '$user_id', '$receiver_id', 'Pending', NOW())";

            if (mysqli_query($conn, $insert_sql)) {
                $notif_sql = "INSERT INTO notification_tbl (user_id, sender_id, message, is_read, created_at) 
                              VALUES ('$receiver_id', '$user_id', '📦 You have a new book request!', 0, NOW())";
                mysqli_query($conn, $notif_sql);

                echo "<script>
                        alert('Request sent successfully!');
                        window.location.href='book-requests.php';
                      </script>";
                exit();
            } else {
                echo "<script>
                        alert('Error sending request: ".addslashes(mysqli_error($conn))."');
                        window.location.href='user-dashboard.php';
                      </script>";
                exit();
            }

        } else {
            echo "<script>
                    alert('Book not found.');
                    window.location.href='user-dashboard.php';
                  </script>";
            exit();
        }

    } else {
        echo "<script>
                alert('Please fill all required fields correctly.');
                window.location.href='user-dashboard.php';
              </script>";
        exit();
    }
} else {
    echo "<script>
            alert('Invalid request method.');
            window.location.href='user-dashboard.php';
          </script>";
    exit();
}
?>
