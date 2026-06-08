<?php
session_start();
include("dbconnection.php");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch books for logged-in user
$sql = "SELECT * FROM book_tbl WHERE user_id = '$user_id'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Books</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background: linear-gradient(to right, #eef5ff, #fff4ec);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    h2 {
      color: #0d6efd;
      font-weight: 700;
      margin-bottom: 30px;
    }

    table {
      background: #ffffff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    th {
      background-color: #0d6efd;
      color: white;
      text-align: center;
      font-weight: 600;
    }

    td {
      vertical-align: middle !important;
      text-align: center;
    }

    .book-img {
      width: 70px;
      height: 90px;
      object-fit: cover;
      border-radius: 5px;
    }

    .btn-sm {
      padding: 4px 10px;
    }

    .action-icons i {
      font-size: 1rem;
      margin-right: 4px;
    }

    .no-books {
      text-align: center;
      margin-top: 50px;
      font-size: 1.1rem;
      color: #6c757d;
    }

    /* Add New Book button styling */
    .add-book-btn {
      display: inline-block;
      background-color: #0d6efd;
      color: #fff;
      font-weight: 600;
      padding: 10px 20px;
      border-radius: 30px;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 3px 10px rgba(13,110,253,0.3);
    }

    .add-book-btn:hover {
      background-color: #0056b3;
      transform: translateY(-2px);
      box-shadow: 0 6px 15px rgba(13,110,253,0.4);
      color: #fff;
    }

    .add-book-btn i {
      margin-right: 8px;
    }
  </style>
</head>

<body>
<?php include 'user-navbar.php'; ?>

<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-center flex-grow-1">📚 My Books</h2>
    <a href="add-book.php" class="add-book-btn"><i class="bi bi-plus-circle"></i>Add New Book</a>
  </div>

  <?php if (mysqli_num_rows($result) > 0): ?>
    <div class="table-responsive">
      <table class="table table-bordered table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>Image</th>
            <th>Title</th>
            <th>Author</th>
            <th>Genre</th>
            <th>Condition</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td>
              <?php if ($row['book_image']): ?>
                <img src="<?php echo $row['book_image']; ?>" alt="Book Image" class="book-img">
              <?php else: ?>
                <img src="uploads/default.png" alt="No Image" class="book-img">
              <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($row['title']); ?></td>
            <td><?php echo htmlspecialchars($row['author']); ?></td>
            <td><?php echo htmlspecialchars($row['genre']); ?></td>
            <td><?php echo htmlspecialchars($row['book_condition']); ?></td>
            <td>
              <?php if ($row['status'] == 'Available'): ?>
                <span class="badge bg-success">Available</span>
              <?php else: ?>
                <span class="badge bg-secondary"><?php echo htmlspecialchars($row['status']); ?></span>
              <?php endif; ?>
            </td>
            <td class="action-icons">
              <a href="update-book.php?book_id=<?php echo $row['book_id']; ?>" class="btn btn-outline-primary btn-sm" title="Edit">
                <i class="bi bi-pencil-square"></i>Edit
              </a>
              <a href="delete-book.php?book_id=<?php echo $row['book_id']; ?>" class="btn btn-outline-danger btn-sm" title="Delete" onclick="return confirm('Are you sure you want to delete this book?');">
                <i class="bi bi-trash"></i>Delete
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <p class="no-books">You have not added any books yet.</p>
  <?php endif; ?>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
