<?php
session_start();
include("dbconnection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$search = $genre = $location = "";

// Function for counting safely
function safe_count($conn, $sql) {
    $res = mysqli_query($conn, $sql);
    if ($res && $row = mysqli_fetch_assoc($res)) {
        return intval($row['total']);
    }
    return 0;
}

// ---- USER STATS ----
$total_books = safe_count($conn, "SELECT COUNT(*) AS total FROM book_tbl WHERE user_id='".intval($user_id)."'");
$total_requests = safe_count($conn, "SELECT COUNT(*) AS total FROM request_tbl WHERE sender_id='".intval($user_id)."'");
$total_feedbacks = safe_count($conn, "SELECT COUNT(*) AS total FROM feedback_tbl WHERE given_by='".intval($user_id)."'");
$total_swaps = safe_count($conn, "SELECT COUNT(*) AS total FROM request_tbl WHERE sender_id='".intval($user_id)."' AND request_type='Swap'");

// ---- SEARCH QUERY ----
$sql = "SELECT * FROM book_tbl WHERE user_id != '".intval($user_id)."' AND status = 'Available'";
if (isset($_GET['search']) || isset($_GET['genre']) || isset($_GET['location'])) {
    $conditions = [];
    if (!empty($_GET['search'])) {
        $search = mysqli_real_escape_string($conn, $_GET['search']);
        $conditions[] = "(title LIKE '%$search%' OR author LIKE '%$search%')";
    }
    if (!empty($_GET['genre'])) {
        $genre = mysqli_real_escape_string($conn, $_GET['genre']);
        $conditions[] = "genre = '$genre'";
    }
    if (!empty($_GET['location'])) {
        $location = mysqli_real_escape_string($conn, $_GET['location']);
        $conditions[] = "location LIKE '%$location%'";
    }
    if (count($conditions) > 0) {
        $sql .= " AND " . implode(" AND ", $conditions);
    }
}
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Dashboard - Book Exchange</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: url('assets/imp.jpg') center/cover fixed no-repeat;
    background-attachment: fixed;
    color: #333;
    overflow-x: hidden;
}

.hero-section {
    color: white;
    padding: 100px 20px;
    height: 600px;
    border-radius: 0 0 40px 40px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    position: relative;
}
.hero-text {max-width: 55%;}
.hero-section h1 {
  font-size: 3.2rem;
  font-weight: 800;
  background: linear-gradient(90deg, #ff4b1f, #ff9068, #ffd452);
  -webkit-background-clip: text;
  -webkit-text-fill-color: black;
  text-shadow: 0 0 15px rgba(255, 120, 0, 0.6), 0 0 25px rgba(255, 200, 0, 0.4);
  letter-spacing: 1px;
  animation: glowText 3s ease-in-out infinite alternate;
}

.hero-section p {
  font-size: 1.3rem;
  color: #fff;
  text-shadow: 0 0 8px rgba(255, 180, 80, 0.7);
  letter-spacing: 0.5px;
  font-weight: 500;
}
.stats-cards {width:40%; display:flex; flex-direction:column; gap:20px;}
.card-stats {
    background: rgba(255,255,255,0.9);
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
.search-bar {
    background: rgba(255,255,255,0.95);
    border-radius: 12px;
    padding: 20px;
    margin: 40px auto;
    width: 100%;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
.card {
    border-radius: 15px;
    overflow: hidden;
    transition: all 0.3s ease;
    background: rgba(255,255,255,0.95);
}
.card:hover {transform: translateY(-8px);box-shadow: 0 10px 25px rgba(0,0,0,0.15);}
.book-img {height: 230px;object-fit: cover;transition: transform 0.4s ease;}
.card:hover .book-img {transform: scale(1.05);}
.send-btn {width: 100%;border-radius: 10px;transition: all 0.3s;font-weight: 500;}
.send-btn:hover {background: linear-gradient(90deg,#007bff,#ff6600);color:white;}
.alert {
\    backdrop-filter: blur(10px);
    border-left: 5px solid #007bff;
}
</style>
</head>
<body>
<div class="overlay"></div>
<?php include 'user-navbar.php'; ?>

<!-- HERO SECTION -->
<section class="hero-section d-flex align-items-center justify-content-between py-5 px-5">
  <!-- Left Side: Welcome Text + Buttons -->
  <div class="hero-left text-start">
      <h1 class="text-danger">Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?> 👋</h1>
      <p class="text-danger mb-4">Explore, borrow, and share books in your community!</p>

      <!-- Buttons under text -->
      <div class="hero-buttons mt-3">
          <a href="#books" class="btn btn-warning btn-lg fw-bold">Explore Available Books</a>
          <a href="book-requests.php" class="btn btn-success btn-lg fw-bold">Check Requests</a>
          <a href="book-clubs.php" class="btn btn-outline-dark btn-lg fw-bold ">Join Clubs</a>
      </div>
  </div>

  <!-- Right Side: Stats Cards -->
  <div class="stats-cards d-flex flex-column align-items-end">
      <div class="card-stats text-center p-3 bg-light rounded shadow mb-3 w-75">
          <h5>Your Books</h5>
          <h3><?php echo $total_books; ?></h3>
      </div>
      <div class="card-stats text-center p-3 bg-light rounded shadow mb-3 w-75">
          <h5>Requests Sent</h5>
          <h3><?php echo $total_requests; ?></h3>
      </div>
      <div class="card-stats text-center p-3 bg-light rounded shadow mb-3 w-75">
          <h5>Feedbacks Given</h5>
          <h3><?php echo $total_feedbacks; ?></h3>
      </div>
      <div class="card-stats text-center p-3 bg-light rounded shadow w-75">
          <h5>Swaps</h5>
          <h3><?php echo $total_swaps; ?></h3>
      </div>
  </div>
</section>


<!-- 🔔 NOTIFICATIONS -->
<div class="container mt-4">
<?php
$notifications_sql = "SELECT n.*, u.name AS sender_name 
                      FROM notification_tbl n 
                      JOIN user_tbl u ON n.sender_id = u.id 
                      WHERE n.user_id = '".intval($user_id)."' 
                      ORDER BY n.created_at DESC LIMIT 3";
$notifications = mysqli_query($conn, $notifications_sql);
if ($notifications && mysqli_num_rows($notifications) > 0):
    while ($n = mysqli_fetch_assoc($notifications)): ?>
        <div class="alert alert-warning d-flex justify-content-between align-items-center shadow-sm">
            <div>
                <strong><?php echo htmlspecialchars($n['sender_name']); ?>:</strong>
                <?php echo htmlspecialchars($n['message']); ?>
                <small class="text-muted ms-2">(<?php echo date("M d, Y h:i A", strtotime($n['created_at'])); ?>)</small>
            </div>
            <?php if (empty($n['is_read']) || $n['is_read'] == 0): ?>
                <span class="badge bg-danger">New</span>
            <?php endif; ?>
        </div>
<?php endwhile; endif; ?>
</div>

<!-- SEARCH BAR -->
<div class="search-bar container-fluid">
    <form method="get" action="user-dashboard.php" class="row g-3">
        <div class="col-md-4">
            <input type="text" name="search" placeholder="Search by title or author..." value="<?php echo htmlspecialchars($search); ?>" class="form-control">
        </div>
        <div class="col-md-3">
            <select name="genre" class="form-select">
                <option value="">All Genres</option>
                <option value="Fiction" <?php if($genre=="Fiction") echo "selected"; ?>>Fiction</option>
                <option value="Science" <?php if($genre=="Science") echo "selected"; ?>>Science</option>
                <option value="Biography" <?php if($genre=="Biography") echo "selected"; ?>>Biography</option>
                <option value="Poetry" <?php if($genre=="Poetry") echo "selected"; ?>>Poetry</option>
                <option value="Motivational / Self-Help" <?php if($genre=="Motivational / Self-Help") echo "selected"; ?>>Motivational / Self-Help</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="text" name="location" placeholder="Enter location..." value="<?php echo htmlspecialchars($location); ?>" class="form-control">
        </div>
        <div class="col-md-2 text-center">
            <button type="submit" class="btn w-100" style="background: linear-gradient(90deg,#007bff,#ff6600);color:white;">
                <i class="bi bi-search"></i> Search
            </button>
        </div>
    </form>
</div>

<!-- BOOKS SECTION -->
<div id="books" class="container mt-5 mb-5">
    <h3 class="text-center mb-4 text-primary fw-bold text-shadow">Available Books</h3>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="col d-flex">
                    <div class="card w-100 shadow-sm">
                        <img src="<?php echo !empty($row['book_image']) ? $row['book_image'] : 'uploads/default.png'; ?>" class="card-img-top book-img">
                        <div class="card-body">
                            <h5><?php echo htmlspecialchars($row['title']); ?></h5>
                            <p><strong>Author:</strong> <?php echo htmlspecialchars($row['author']); ?></p>
                            <p><strong>Genre:</strong> <?php echo htmlspecialchars($row['genre']); ?></p>
                            <p><strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?></p>
                            <button class="btn btn-outline-primary send-btn" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#requestModal" 
                                    data-book-id="<?php echo $row['book_id']; ?>">
                                <i class="bi bi-send-fill me-1"></i> Send Request
                            </button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-center text-muted">No books found matching your filters.</p>
        <?php endif; ?>
    </div>
</div>

<!-- REQUEST MODAL -->
<div class="modal fade" id="requestModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="send-request.php">
                <div class="modal-header">
                    <h5 class="modal-title">Send Book Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="book_id" id="bookId">
                    <div class="mb-3">
                        <label class="form-label">Request Type</label>
                        <select name="request_type" class="form-select" required>
                            <option value="">-- Select Type --</option>
                            <option value="Borrow">Borrow</option>
                            <option value="Swap">Swap</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Days Needed</label>
                        <input type="number" name="requested_days" class="form-control" min="1" max="60" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Send Request</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var requestModal = document.getElementById('requestModal');
    requestModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var bookId = button.getAttribute('data-book-id');
        document.getElementById('bookId').value = bookId;
    });
});
</script>
</body>
</html>
