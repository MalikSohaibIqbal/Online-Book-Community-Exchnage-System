<?php
session_start();
include("dbconnection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check if club_id and action are set
if (!isset($_GET['club_id']) || !isset($_GET['action'])) {
    header("Location: user-dashboard.php");
    exit();
}

$club_id = intval($_GET['club_id']);
$action = $_GET['action'];

if ($action == "join") {
    // Check if already a member
    $check = mysqli_query($conn, "SELECT * FROM club_members WHERE club_id='$club_id' AND user_id='$user_id'");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO club_members (club_id, user_id) VALUES ('$club_id', '$user_id')");
        $_SESSION['club_msg'] = "Congratulations! You Successfully joined the club!";
    } else {
        $_SESSION['club_msg'] = "You are already a member of this club.";
    }
} elseif ($action == "leave") {
    mysqli_query($conn, "DELETE FROM club_members WHERE club_id='$club_id' AND user_id='$user_id'");
    $_SESSION['club_msg'] = "You have left the club.";
} else {
    $_SESSION['club_msg'] = "Invalid action.";
}

header("Location: book-clubs.php"); // Redirect back to clubs page
exit();
?>
