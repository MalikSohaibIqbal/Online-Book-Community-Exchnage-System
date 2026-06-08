<?php 
session_start();
include("dbconnection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* 🔁 Handle Status Updates + Notifications */
if (isset($_POST['action']) && isset($_POST['request_id'])) {
    $req_id = intval($_POST['request_id']);
    $action = $_POST['action'];
    $time_now = date('Y-m-d H:i:s');

    $valid_actions = [
        'Accepted' => 'accepted_at',
        'Borrowed' => 'borrowed_at',
        'Returned' => 'returned_at',
        'Completed' => 'completed_at',
        'Rejected' => null
    ];

    $req_info = mysqli_fetch_assoc(mysqli_query($conn, "SELECT sender_id, receiver_id, status FROM request_tbl WHERE request_id='$req_id'"));
    $sender = $req_info['sender_id'];
    $receiver = $req_info['receiver_id'];

    if (array_key_exists($action, $valid_actions)) {
        $time_field = $valid_actions[$action];
        if ($time_field) {
            $update_sql = "UPDATE request_tbl SET status='$action', $time_field='$time_now' WHERE request_id='$req_id'";
        } else {
            $update_sql = "UPDATE request_tbl SET status='$action' WHERE request_id='$req_id'";
        }
        mysqli_query($conn, $update_sql) or die("Update Error: " . mysqli_error($conn));

        // 📨 Notification Logic
        $notif_msg = "";
        $notif_user = "";

        switch ($action) {
            case 'Accepted':
                $notif_msg = "✅ Your book request has been accepted.";
                $notif_user = $sender;
                break;
            case 'Rejected':
                $notif_msg = "❌ Your book request was rejected.";
                $notif_user = $sender;
                break;
            case 'Borrowed':
                $notif_msg = "📦 The owner marked the book as borrowed.";
                $notif_user = $sender;
                break;
            case 'Returned':
                $notif_msg = "🔁 The borrower marked the book as returned.";
                $notif_user = $receiver;
                break;
            case 'Completed':
                $notif_msg = "🎉 Request completed! You can now give feedback.";
                $notif_user = $sender;
                break;
        }

        if ($notif_msg != "") {
            mysqli_query($conn, "INSERT INTO notifications (user_id, message, created_at, seen)
                                 VALUES ('$notif_user', '$notif_msg', NOW(), 0)");
        }
    }

    header("Location: book-requests.php");
    exit();
}

/* 📥 Incoming Requests (Owner) */
$incoming_sql = "
    SELECT r.*, b.title, u.name AS requester, u.id AS requester_id
    FROM request_tbl r
    JOIN book_tbl b ON r.book_id = b.book_id
    JOIN user_tbl u ON r.sender_id = u.id
    WHERE r.receiver_id = '$user_id'
    ORDER BY r.requested_at DESC
";
$incoming_result = mysqli_query($conn, $incoming_sql);

/* 📤 Sent Requests (Borrower) */
$sent_sql = "
    SELECT r.*, b.title, u.name AS owner, u.id AS owner_id
    FROM request_tbl r
    JOIN book_tbl b ON r.book_id = b.book_id
    JOIN user_tbl u ON r.receiver_id = u.id
    WHERE r.sender_id = '$user_id'
    ORDER BY r.requested_at DESC
";
$sent_result = mysqli_query($conn, $sent_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Book Requests</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
<style>
body {
  background: linear-gradient(to right, #eef5ff, #fff4ec);
  font-family: 'Poppins', sans-serif;
}
.table thead {
  background: linear-gradient(90deg, #007bff, #ff6600);
  color: white;
}
.table tbody tr:hover { background-color: #f9fcff; }
.status-pending { color: #ff9800; font-weight: 600; }
.status-accepted { color: #28a745; font-weight: 600; }
.status-rejected { color: #dc3545; font-weight: 600; }
.status-borrowed { color: #007bff; font-weight: 600; }
.status-returned { color: #795548; font-weight: 600; }
.status-completed { color: #2e7d32; font-weight: 600; }
.section-title {
  margin: 30px 0 15px;
  font-size: 1.5rem;
  font-weight: bold;
  color: #333;
  border-left: 6px solid #007bff;
  padding-left: 10px;
}
.card-custom {
  border-radius: 12px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
  margin-bottom: 35px;
  background: white;
  padding: 25px;
}
.chat-btn {
  background: linear-gradient(90deg, #007bff, #ff6600);
  color: white;
   text-decoration: none;  border: none;
  padding: 6px 12px;
  border-radius: 8px;
  transition: 0.3s;
  font-weight: 500;
}
.chat-btn:hover {
  transform: scale(1.06);
  opacity: 0.9;
}
.details-box {
  background: #f8f9fa;
  border-radius: 8px;
  padding: 6px;
  font-size: 0.9rem;
  line-height: 1.4;
}
.details-box strong { color: #007bff; }
.feedback-btn {
  background: #28a745;
  color: white;
  padding: 4px 10px;
  border-radius: 6px;
  font-size: 0.85rem;
  text-decoration: none;
}
.feedback-btn:hover { opacity: 0.9; }
</style>
</head>
<body>
<?php include 'user-navbar.php'; ?>
<div class="container mt-4">
  <h2 class="text-center mb-4 text-primary fw-bold">
    <i class="bi bi-envelope-paper-heart me-2"></i>My Book Requests
  </h2>

  <!-- 📥 Incoming -->
  <div class="card-custom">
    <div class="section-title"><i class="bi bi-inbox me-2"></i>Incoming Requests</div>
    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle text-center">
        <thead class="table-dark"><tr><th>📖 Book</th><th>🙋 Requester</th><th>📝 Details</th><th>📅 Date</th><th>📌 Action</th><th>💬 Communicatio</th></tr></thead>
        <tbody>
          <?php if (mysqli_num_rows($incoming_result) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($incoming_result)): ?>
          <tr>
            <td><?= htmlspecialchars($row['title']); ?></td>
            <td><?= htmlspecialchars($row['requester']); ?></td>
            <td>
              <div class="details-box">
                <strong>Type:</strong> <?= htmlspecialchars($row['request_type']); ?><br>
                <strong>Days:</strong> <?= htmlspecialchars($row['requested_days']); ?> days
              </div>
            </td>
            <td><?= htmlspecialchars($row['requested_at']); ?></td>
            <td>
              <?php $s = $row['status']; ?>
              <?php if ($s == "Pending"): ?>
                <form method="POST" class="d-flex justify-content-center gap-2">
                  <input type="hidden" name="request_id" value="<?= $row['request_id']; ?>">
                  <button name="action" value="Accepted" class="btn btn-success btn-sm">Accept</button>
                  <button name="action" value="Rejected" class="btn btn-danger btn-sm">Reject</button>
                </form>
              <?php elseif ($s == "Accepted"): ?>
                <form method="POST">
                  <input type="hidden" name="request_id" value="<?= $row['request_id']; ?>">
                  <button name="action" value="Borrowed" class="btn btn-primary btn-sm">Mark Borrowed</button>
                </form>
              <?php elseif ($s == "Returned"): ?>
                <form method="POST">
                  <input type="hidden" name="request_id" value="<?= $row['request_id']; ?>">
                  <button name="action" value="Completed" class="btn btn-success btn-sm">Mark Completed</button>
                </form>
              <?php else: ?>
                <span class="status-<?= strtolower($s); ?>"><?= $s; ?></span>
              <?php endif; ?>
            </td>
            <td><a href="chat.php?receiver_id=<?= $row['requester_id']; ?>" class="chat-btn">Start Chat</a></td>
          </tr>
          <?php endwhile; else: ?>
          <tr><td colspan="6" class="text-muted">No incoming requests.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- 📤 Sent -->
  <div class="card-custom">
    <div class="section-title"><i class="bi bi-send-check me-2"></i>Sent Requests</div>
    <div class="table-responsive">
      <table class="table table-hover table-bordered align-middle text-center">
        <thead class="table-dark"><tr><th>📖 Book</th><th>👤 Owner</th><th>📝 Details</th><th>📅 Date</th><th>📌 Status / Action</th><th>💬 Communication</th></tr></thead>
        <tbody>
          <?php if (mysqli_num_rows($sent_result) > 0): ?>
          <?php while ($row = mysqli_fetch_assoc($sent_result)): ?>
          <tr>
            <td><?= htmlspecialchars($row['title']); ?></td>
            <td><?= htmlspecialchars($row['owner']); ?></td>
            <td>
              <div class="details-box">
                <strong>Type:</strong> <?= htmlspecialchars($row['request_type']); ?><br>
                <strong>Days:</strong> <?= htmlspecialchars($row['requested_days']); ?> days
              </div>
            </td>
            <td><?= htmlspecialchars($row['requested_at']); ?></td>
            <td>
              <?php if ($row['status'] == "Borrowed"): ?>
                <form method="POST">
                  <input type="hidden" name="request_id" value="<?= $row['request_id']; ?>">
                  <button name="action" value="Returned" class="btn btn-warning btn-sm">Mark Returned</button>
                </form>
              <?php elseif ($row['status'] == "Completed"): ?>
                <a href="feedback.php?request_id=<?= $row['request_id']; ?>" class="feedback-btn"><i class="bi bi-star"></i> Give Feedback</a>
              <?php else: ?>
                <span class="status-<?= strtolower($row['status']); ?>"><?= $row['status']; ?></span>
              <?php endif; ?>
            </td>
            <td><a href="chat.php?receiver_id=<?= $row['owner_id']; ?>" class="chat-btn">Start Chat</a></td>
          </tr>
          <?php endwhile; else: ?>
          <tr><td colspan="6" class="text-muted">No requests sent yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
