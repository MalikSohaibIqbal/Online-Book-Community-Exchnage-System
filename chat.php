<?php
session_start();
include("dbconnection.php");
include("user-navbar.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['receiver_id'])) {
    echo "<script>alert('Receiver not specified!'); window.location='user-dashboard.php';</script>";
    exit();
}

$receiver_id = intval($_GET['receiver_id']);
$receiver_check = mysqli_query($conn, "SELECT * FROM user_tbl WHERE id='$receiver_id'");

if (!$receiver_check || mysqli_num_rows($receiver_check) == 0) {
    echo "<script>alert('Receiver not found!'); window.location='user-dashboard.php';</script>";
    exit();
}

$receiver = mysqli_fetch_assoc($receiver_check);

if (isset($_POST['send'])) {
    $message = trim($_POST['message']);
    if ($message != "") {
        $insert = "INSERT INTO messages_tbl (sender_id, receiver_id, message, created_at) 
                   VALUES ('$user_id', '$receiver_id', '$message', NOW())";
        mysqli_query($conn, $insert);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Chat with <?php echo htmlspecialchars($receiver['name']); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f5f7fa; font-family: 'Segoe UI', sans-serif; }
.chat-container {
  max-width: 620px; margin: 60px auto;
  background: white; border-radius: 10px;
  box-shadow: 0 4px 14px rgba(0,0,0,0.1); overflow: hidden;
}
.chat-header {
  background: linear-gradient(90deg,#007bff,#ff6600);
  color: #fff; padding: 15px 20px; font-weight: 600;
}
.chat-box {
  height: 420px; overflow-y: auto;
  padding: 15px; background: #fafafa;
  display: flex; flex-direction: column;
}
.message {
  max-width: 70%; margin-bottom: 8px;
  padding: 10px 15px; border-radius: 18px;
  word-wrap: break-word; font-size: 15px;
}
.sent { background: #007bff; color: white; align-self: flex-end; }
.received { background: #e9ecef; color: #333; align-self: flex-start; }
.message-time { font-size: 11px; color: gray; margin-top: 3px; text-align: right; }
.input-box { display: flex; border-top: 1px solid #ddd; }
.input-box input {
  flex: 1; border: none; padding: 12px;
  font-size: 15px; outline: none;
}
.input-box button {
  background: linear-gradient(90deg,#007bff,#ff6600);
  border: none; color: white; font-weight: 600;
  padding: 12px 25px; transition: 0.3s;
}
.input-box button:hover { opacity: 0.9; }
</style>
</head>
<body>

<div class="chat-container">
  <div class="chat-header">
    Chat with <?php echo htmlspecialchars($receiver['name']); ?>
  </div>

  <div class="chat-box" id="chat-box"></div>

  <form id="chatForm" class="input-box">
    <input type="text" id="message" name="message" placeholder="Type your message..." autocomplete="off" required>
    <button type="submit">Send</button>
  </form>
</div>

<script>
const box = document.getElementById('chat-box');
const form = document.getElementById('chatForm');
const msg = document.getElementById('message');

// 🔁 Load messages repeatedly
function loadMessages() {
  fetch('fetch_messages.php?receiver_id=<?php echo $receiver_id; ?>&sid=<?php echo session_id(); ?>')
    .then(r => r.text())
    .then(data => {
      box.innerHTML = data;
      box.scrollTop = box.scrollHeight;
    });
}
setInterval(loadMessages, 2000);
loadMessages();

// 📩 Send message without page reload
form.addEventListener('submit', e => {
  e.preventDefault();
  let message = msg.value.trim();
  if (message !== "") {
    fetch("send_message.php", {
      method: "POST",
      headers: {"Content-Type": "application/x-www-form-urlencoded"},
      body: `receiver_id=<?php echo $receiver_id; ?>&message=${encodeURIComponent(message)}`
    }).then(() => {
      msg.value = "";
      loadMessages();
    });
  }
});
</script>
</body>
</html>
