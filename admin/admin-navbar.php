<?php
// admin-navbar.php
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<style> .navbar-custom { background: linear-gradient(90deg, #007bff, #ff6600); }
    .navbar-custom .nav-link { color: white; font-weight: 500; transition: all 0.3s ease; }
    .navbar-custom .nav-link:hover { color: #000; background-color: rgba(255, 255, 255, 0.7); border-radius: 5px; padding: 6px 12px; }
    .navbar-brand { font-weight: bold; color: #fff; font-size: 1.4rem; }
    .navbar-brand:hover { color: #000; }</style>
<nav class="navbar navbar-expand-lg navbar-custom shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="#">Online Community Book Exchange</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
              data-bs-target="#navbarNav" aria-controls="navbarNav" 
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="admin-dashboard.php">Dashboard</a></li>
          <li class="nav-item"><a class="nav-link" href="admin-profile.php">Profile</a></li>
          <li class="nav-item"><a class="nav-link" href="manage-users.php">Users</a></li>
          <li class="nav-item"><a class="nav-link" href="manage-books.php">Books</a></li>
          <li class="nav-item"><a class="nav-link" href="manage-clubs.php">Clubs</a></li>
          <li class="nav-item"><a class="nav-link" href="handle-disputes.php">Reports & Disputes</a></li>
        </ul>
        <a class="btn btn-warning btn-sm ms-3" href="../logout.php">Logout</a>
      </div>
    </div>
</nav>
