<?php
session_start();
include("../dbconnection.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name,email FROM user_tbl WHERE id={$_SESSION['user_id']}"));

// Stats
$total_users = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM user_tbl"))['total'];
$total_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM book_tbl"))['total'];
$total_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM request_tbl"))['total'];
$total_feedbacks = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM feedback_tbl"))['total'];
$total_clubs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM book_clubs"))['total'];

// Data for chart: Books per Genre
$genre_data = mysqli_query($conn, "SELECT genre, COUNT(*) as total FROM book_tbl GROUP BY genre");
$genres = $counts = [];
while($g=mysqli_fetch_assoc($genre_data)){
    $genres[] = $g['genre'];
    $counts[] = $g['total'];
}

// Reports – show only first 10
$reports = mysqli_query($conn, "
    SELECT ROW_NUMBER() OVER(ORDER BY requested_at DESC) as sno,
           r.request_id, u1.name as sender_name, u2.name as receiver_name,
           b.title as book_title, r.status, r.requested_at
    FROM request_tbl r
    JOIN user_tbl u1 ON r.sender_id=u1.id
    JOIN user_tbl u2 ON r.receiver_id=u2.id
    JOIN book_tbl b ON r.book_id=b.book_id
    ORDER BY r.requested_at DESC
    LIMIT 10
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body, html {
    height: 100%;
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: url('../assets/bg.jpg') center/cover no-repeat fixed;
}

/* HERO SECTION */
.hero-section {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #fff;
    padding: 50px;
    background: rgba(0, 0, 0, 0.5);
}
.hero-text {max-width: 55%;}
.hero-text h1 {font-size: 3rem;font-weight:700;text-shadow:2px 2px 10px rgba(0,0,0,0.7);}
.hero-text p {font-size:1.2rem;text-shadow:1px 1px 6px rgba(0,0,0,0.6);}
.stats-cards {width:40%; display:flex; flex-direction:column; gap:20px;}
.card-stats {
    background: rgba(255,255,255,0.95);
    color:#000;
    padding:20px;
    border-radius:15px;
    text-align:center;
    transition:0.3s;
}
.card-stats:hover {
    transform:translateY(-5px);
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

/* REPORT SECTION */
.report-section {
    background: url('../assets/2.jpg') center/cover no-repeat fixed;
    padding:50px 30px;
    border-radius:0;
    color:#fff;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: start;
}
.table-container {
    max-height:300px;
    overflow-y:auto;
    background: rgba(0,0,0,0.6);
    border-radius:15px;
    padding:10px;
}
.table-container table {color:#fff;}
canvas {
    background: rgba(255,255,255,0.3);
    border-radius:15px;
}
</style>
</head>
<body>

<?php include 'admin-navbar.php'; ?>

<section class="hero-section">
    <div class="hero-text">
        <h1>Welcome, <?php echo htmlspecialchars($admin['name']); ?> 👑</h1>
        <p>Your admin dashboard provides real-time stats and reports of the book community.</p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($admin['email']); ?></p>
    </div>
    <div class="stats-cards">
        <div class="card-stats"><h5>Users</h5><h3><?php echo $total_users; ?></h3></div>
        <div class="card-stats"><h5>Books</h5><h3><?php echo $total_books; ?></h3></div>
        <div class="card-stats"><h5>Requests</h5><h3><?php echo $total_requests; ?></h3></div>
        <div class="card-stats"><h5>Feedbacks</h5><h3><?php echo $total_feedbacks; ?></h3></div>
        <div class="card-stats"><h5>Clubs</h5><h3><?php echo $total_clubs; ?></h3></div>
    </div>
</section>

<div class="report-section mt-5">
    <div class="container">
        <h3 class="mb-4 text-center">📊 Books by Genre</h3>
        <canvas id="genreChart"></canvas>

        <h4 class="mt-5 text-center">📋 Latest 10 Requests</h4>
        <div class="table-container mt-3">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Request ID</th>
                        <th>Sender</th>
                        <th>Receiver</th>
                        <th>Book Title</th>
                        <th>Status</th>
                        <th>Requested At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($reports && mysqli_num_rows($reports)>0):
                        while($r=mysqli_fetch_assoc($reports)): ?>
                            <tr>
                                <td><?php echo $r['sno']; ?></td>
                                <td><?php echo $r['request_id']; ?></td>
                                <td><?php echo htmlspecialchars($r['sender_name']); ?></td>
                                <td><?php echo htmlspecialchars($r['receiver_name']); ?></td>
                                <td><?php echo htmlspecialchars($r['book_title']); ?></td>
                                <td><?php echo htmlspecialchars($r['status']); ?></td>
                                <td><?php echo $r['requested_at']; ?></td>
                            </tr>
                        <?php endwhile;
                    else: ?>
                        <tr><td colspan="7" class="text-center">No requests found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('genreChart').getContext('2d');
const genreChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($genres); ?>,
        datasets: [{
            label: 'Number of Books',
            data: <?php echo json_encode($counts); ?>,
            backgroundColor: 'rgba(255, 99, 132, 0.6)',
            borderColor: 'rgba(255,99,132,1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive:true,
        plugins:{legend:{display:false}},
        scales: {
            y: {beginAtZero:true, ticks:{color:'#fff'}},
            x: {ticks:{color:'#fff'}}
        }
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
