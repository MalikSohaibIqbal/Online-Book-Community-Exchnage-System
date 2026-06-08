<?php
include("dbconnection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>BookShare - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
background: linear-gradient(to right, #eef5ff, #fff4ec);      font-family: 'Poppins', sans-serif;
    }
  /* Sticky Navbar */
    .navbar-custom {
      background: linear-gradient(90deg, #007bff, #ff6600);
      position: sticky;
      top: 0;
      z-index: 1030;
      box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
    }
    .navbar-custom .nav-link {
      color: white !important;
      font-weight: 600;
    }
    .navbar-custom .nav-link:hover {
      color: #000 !important;
background: linear-gradient(to right, #eef5ff, #fff4ec);
      border-radius: 5px;
    }
    /* HERO SECTION */
    .hero {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: url('assets/hero.jpg') center center/cover no-repeat;
      position: relative;
      text-shadow: 0 2px 8px rgba(0,0,0,0.5);
    }
    .hero h1 { font-size: 3rem; color: #fff; font-weight: 700; }
    .hero p { font-size: 1.2rem; color: #f8f9fa; margin-bottom: 20px; }
    .hero-buttons .btn {
      border-radius: 50px;
      padding: 0.75rem 2rem;
      font-weight: 600;
      transition: 0.3s;
    }
    .hero-buttons .btn:hover { transform: translateY(-3px); opacity: 0.9; }

    /* BOOKS SECTION */
    .book-section {
      padding: 70px 0;
background: linear-gradient(to right, #eef5ff, #fff4ec);    }
    .book-card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      background-color: #fff;
      transition: all 0.3s ease;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
    }
    .book-card:hover { transform: translateY(-5px); box-shadow: 0 8px 22px rgba(0,0,0,0.15); }
    .book-card img { height: 230px; object-fit: cover; width: 100%; }
    .book-card .card-body { text-align: center; padding: 15px; }
    .btn-swap {
      background-color: #ff7e00;
      color: #fff;
      border: none;
      padding: 8px 20px;
      font-weight: 500;
      transition: 0.3s;
    }
    .btn-swap:hover { background-color: #ff9e40; }

    /* FEATURE CARDS */
    .feature-card {
      transition: transform 0.3s, box-shadow 0.3s;
      border: none;
      border-radius: 15px;
    }
    .feature-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 6px 18px rgba(0,0,0,0.25);
    }

    /* REACH US SECTION */
    .reach-us-card {
      background: #fff;
      border-radius: 12px;
      padding: 25px;
    }

    footer a:hover { text-decoration: underline; }
footer input { border-radius: 50px; padding-left:15px; }
footer button { border-radius: 50px; transition: 0.3s; }
footer button:hover { opacity: 0.85; }
footer h3 { letter-spacing: 1px; }
footer p small { font-size:0.85rem; color:#ddd; }
ul li { margin:5px 0; }
ul li a:hover { color:#ffc107; }
  </style>
</head>

<body>
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-custom navbar-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">📚 Online Community Book Exchange System</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#books">Books</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#reachus">Reach Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="login.php">Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="register.php">Register</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero text-center">
  <div class="container">
    <h1>Welcome to Online Book Exchange Plateform</h1>
    <p>Share, Borrow & Explore Knowledge Together 📖</p>
    <div class="hero-buttons d-flex flex-wrap justify-content-center gap-3">
      <a href="register.php" class="btn btn-warning btn-lg">Join Now</a>
      <a href="#books" class="btn btn-light btn-lg">Explore Books</a>
    </div>
  </div>
</section>

<!-- BOOKS SECTION -->
<section id="books" class="book-section">
  <div class="container">
    <h2 class="text-center mb-5 fw-bold text-primary">📚 Available Books</h2>
    <div class="row g-4">
      <?php
      $query = "SELECT * FROM book_tbl";
      $result = mysqli_query($conn, $query);
      if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
          echo '
          <div class="col-md-3">
            <div class="card book-card h-100">
              <img src="' . (!empty($row['book_image']) ? $row['book_image'] : 'uploads/') . '" alt="Book Image">
              <div class="card-body">
                <h5 class="fw-bold">' . htmlspecialchars($row['title']) . '</h5>
                <p class="text-muted mb-1">' . htmlspecialchars($row['author']) . '</p>
                <p><small class="text-secondary">' . htmlspecialchars($row['genre']) . '</small></p>
                <button class="btn btn-swap w-100" onclick="alertLogin()">Swap / Borrow</button>
              </div>
            </div>
          </div>';
        }
      } else {
        echo '<div class="text-center text-muted">No books available yet.</div>';
      }
      ?>
    </div>

    <!-- alert -->
    <div class="alert alert-info mt-5 text-center shadow-sm">
      <h5>Want to Swap or Borrow Books?</h5>
      <p>Login to your account and connect with other readers!</p>
      <a href="login.php" class="btn btn-primary px-4 mt-2">Login Now</a>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center text-primary mb-4 fw-bold">Our Features</h2>
    <div class="row g-4 text-center">
      <div class="col-md-3">
        <div class="card feature-card h-100 shadow-sm">
          <div class="card-body">
            <div class="display-4 mb-2">🔐</div>
            <h5>User Accounts</h5>
            <p class="text-muted">Register, log in, and manage your profile securely.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card feature-card h-100 shadow-sm">
          <div class="card-body">
            <div class="display-4 mb-2">📖</div>
            <h5>Book Management</h5>
            <p class="text-muted">Track and view all available books easily.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card feature-card h-100 shadow-sm">
          <div class="card-body">
            <div class="display-4 mb-2">🔍</div>
            <h5>Search Books</h5>
            <p class="text-muted">Find books by title or author instantly.</p>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card feature-card h-100 shadow-sm">
          <div class="card-body">
            <div class="display-4 mb-2">🤝</div>
            <h5>Borrow Requests</h5>
            <p class="text-muted">Send and manage borrow requests easily.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- REACH US -->
<section id="reachus" class="py-5 reachus-section">
  <div class="container">
    <h2 class="text-center fw-bold mb-5 section-title">Reach Us</h2>
    <div class="row g-4 align-items-stretch">
      
      <!-- About Section -->
      <div class="col-md-6">
        <div class="reach-us-card shadow-lg p-4 h-100">
          <h4 class="fw-bold text-danger mb-3">About Online Community Book Exchange System</h4>
          <p class="text-dark">
            BookShare is a <strong>community-powered book exchange platform</strong> where readers can connect, share, and borrow books with ease. 
            Our mission is to make reading more accessible and to build a friendly network of book lovers.
          </p>
          <p class="text-dark">
            <strong>Why Join?</strong> You can:
            <ul class="text-dark">
              <li>Expand your personal library for free</li>
              <li>Borrow books from nearby readers</li>
              <li>Discover recommendations & reviews</li>
              <li>Be part of a growing reading community</li>
            </ul>
          </p>
          <p class="text-primary mt-3">
            <i class="bi bi-quote"></i> “Sharing books means sharing ideas — and that’s how we grow together.” 📖
          </p>
        </div>
      </div>

      <!-- Contact Section -->
      <div class="col-md-6">
        <div class="reach-us-card shadow-lg p-4 h-100">
          <h4 class="fw-bold text-danger mb-3">Contact Us</h4>
          <form id="contactForm">
            <div class="mb-3">
              <label class="form-label text-dark">Name</label>
              <input type="text" class="form-control" placeholder="Enter your name" required>
            </div>
            <div class="mb-3">
              <label class="form-label text-dark">Email</label>
              <input type="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="mb-3">
              <label class="form-label text-dark">Message</label>
              <textarea class="form-control" rows="3" placeholder="Write your message..." required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-semibold">Send Message</button>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- FOOTER -->
<footer class="bg-dark text-white pt-5 pb-3 mt-auto">
  <div class="container">
    <div class="row">
      <div class="col-md-4">
        <h5>About BookShare</h5>
        <p>Connecting readers by enabling easy book sharing and borrowing.</p>
      </div>
      <div class="col-md-4">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="#">Home</a></li>
          <li><a href="login.php">Login</a></li>
          <li><a href="register.php">Register</a></li>
          <li><a href="#reachus">Reach Us</a></li>
        </ul>
      </div>
      <div class="col-md-4">
        <h5>Contact Info</h5>
        <p>Email: support@bookshare.com</p>
        <p>Phone: +123 456 7890</p>
        <p>Address: 123 Library Street</p>
      </div>
    </div>
    <hr>
    <p class="text-center mb-0">© 2025 BookShare | Designed for Prototype Phase</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function alertLogin(){
  alert("Please login to swap or borrow books!");
  window.location='login.php';
}
document.getElementById("contactForm").addEventListener("submit",function(e){
  e.preventDefault();
  alert("Thanks for contacting us! We'll reply soon.");
  this.reset();
});
</script>
</body>
</html>
