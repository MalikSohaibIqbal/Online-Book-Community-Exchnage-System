<?php
session_start();
include("dbconnection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all clubs
$clubs_sql = "SELECT c.*, 
                     (SELECT COUNT(*) FROM club_members cm WHERE cm.club_id = c.club_id) AS members_count
              FROM book_clubs c
              ORDER BY c.created_at DESC";
$clubs_result = mysqli_query($conn, $clubs_sql);

// Fetch user's joined clubs
$joined_sql = "SELECT club_id FROM club_members WHERE user_id='$user_id'";
$joined_result = mysqli_query($conn, $joined_sql);
$joined_clubs = [];
while ($row = mysqli_fetch_assoc($joined_result)) {
    $joined_clubs[] = $row['club_id'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Clubs - Community</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(to right, #eef5ff, #fff4ec);
}

.club-card {
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    padding: 20px;
    background: #fff;
    position: relative;
}
.club-card:hover {transform: translateY(-7px); box-shadow: 0 12px 35px rgba(0,0,0,0.15);}
.club-desc {height: 60px; overflow: hidden; color: #555; margin-bottom: 15px;}
.club-actions a {width: 100%; margin-bottom: 8px;}
.members-badge {
    position: absolute;
    top: 15px;
    right: 15px;
    background: #007bff;
    color: white;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 0.8rem;
    font-weight: 500;
}
</style>
</head>
<body>
<?php include 'user-navbar.php'; ?>

<div class="container">
    <h2 class="text-center mt-4 mb-4">Book Clubs</h2>

    <?php
    if (isset($_SESSION['club_msg'])) {
        echo '<div class="alert alert-success text-center">'.htmlspecialchars($_SESSION['club_msg']).'</div>';
        unset($_SESSION['club_msg']);
    }
    ?>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php if(mysqli_num_rows($clubs_result) > 0): ?>
            <?php while($club = mysqli_fetch_assoc($clubs_result)): ?>
                <div class="col d-flex">
                    <div class="club-card w-100">
                        <div class="members-badge">
                            <i class="bi bi-people-fill"></i> <?php echo $club['members_count']; ?>
                        </div>
                        <h5><?php echo htmlspecialchars($club['name']); ?></h5>
                        <p class="club-desc"><?php echo htmlspecialchars($club['description']); ?></p>
                        <div class="club-actions">
                            <?php if(in_array($club['club_id'], $joined_clubs)): ?>
                                <a href="club-operations.php?club_id=<?php echo $club['club_id']; ?>&action=leave" class="btn btn-danger">Leave Club</a>
                                <a href="visit-club.php?club_id=<?php echo $club['club_id']; ?>" class="btn btn-primary">Visit Club</a>
                            <?php else: ?>
                                <a href="club-operations.php?club_id=<?php echo $club['club_id']; ?>&action=join" class="btn btn-success">Join Club</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-muted">No book clubs found.</p>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
