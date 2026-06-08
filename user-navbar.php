<!-- user-navbar.html -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BookShare - User Navbar</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .navbar-custom {
      background: linear-gradient(90deg, #007bff, #ff6600);
    }
    .navbar-custom .nav-link {
      color: white;
      font-weight: 500;
      transition: all 0.3s ease;
    }
    .navbar-custom .nav-link:hover {
      color: #000;
      background-color: rgba(255, 255, 255, 0.7);
      border-radius: 5px;
      padding: 6px 12px;
    }
    .navbar-brand {
      font-weight: bold;
      color: #fff;
      font-size: 1.4rem;
    }
    .navbar-brand:hover {
      color: #000;
    }
    .welcome-text {
      color: white;
      font-weight: 500;
      margin-right: 15px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-custom shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="#">📚 Online Community Book Exchange System</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
              data-bs-target="#navbarNav" aria-controls="navbarNav" 
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <!-- Profile & Book Management -->
        <li class="nav-item"><a class="nav-link" href="user-dashboard.php">Dashboard</a></li>

          <li class="nav-item"><a class="nav-link" href="update_profile.php">Profile</a></li>
          <li class="nav-item"><a class="nav-link" href="my-books.php">Books</a></li>
          <li class="nav-item"><a class="nav-link" href="book-requests.php">Requests</a></li>
          <li class="nav-item"><a class="nav-link" href="alerts.php">Notifications</a></li>
          <li class="nav-item"><a class="nav-link" href="book-clubs.php">Clubs Discussions</a></li>


        </ul>
        <!-- Welcome user & logout -->
        <a class="btn btn-warning btn-sm" href="logout.php">Logout</a>
      </div>
    </div>
  </nav>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
