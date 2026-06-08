<!-- update-book.php -->
<?php
session_start();
include("dbconnection.php");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$book_id = $_GET['book_id'] ?? 0;

// Fetch book details
$sql = "SELECT * FROM book_tbl WHERE book_id='$book_id' AND user_id='$user_id'";
$result = mysqli_query($conn, $sql);
$book = mysqli_fetch_assoc($result);

if (!$book) {
    echo "<script>alert('Book not found!'); window.location='mybooks.php';</script>";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $genre = $_POST['genre'];
    $book_condition = $_POST['book_condition'];
    $status = $_POST['status'];

    // Update image if new uploaded
    $book_image = $book['book_image'];
    if (!empty($_FILES["book_image"]["name"])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES["book_image"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = ["jpg","jpeg","png","gif"];

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["book_image"]["tmp_name"], $targetFilePath)) {
                $book_image = $targetFilePath;
            }
        }
    }

    $updateSql = "UPDATE book_tbl SET 
                  title='$title', author='$author', genre='$genre',
                  book_condition='$book_condition', book_image='$book_image',
                  status='$status' WHERE book_id='$book_id' AND user_id='$user_id'";

    if (mysqli_query($conn, $updateSql)) {
        echo "<script>alert('Book updated successfully!'); window.location='my-books.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Update Book</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {          background: linear-gradient(to right, #eef5ff, #fff4ec);
}
    .form-container {
      max-width: 600px;
      margin: 40px auto;
      background: #fff;
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
    }
    label { font-weight: 500; margin-top: 10px; }
  </style>
</head>
<body>

<?php include 'user-navbar.php'; ?>

<div class="form-container">
  <h3>Update Book</h3>
  <form method="POST" enctype="multipart/form-data">
    <label>Title</label>
    <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>

    <label>Author</label>
    <input type="text" class="form-control" name="author" value="<?php echo htmlspecialchars($book['author']); ?>" required>

    <label>Genre</label>
    <input type="text" class="form-control" name="genre" value="<?php echo htmlspecialchars($book['genre']); ?>" required>

    <label>Book Condition</label>
    <select name="book_condition" class="form-control" required>
      <option value="New" <?php if($book['book_condition']=="New") echo "selected"; ?>>New</option>
      <option value="Good" <?php if($book['book_condition']=="Good") echo "selected"; ?>>Good</option>
      <option value="Fair" <?php if($book['book_condition']=="Fair") echo "selected"; ?>>Fair</option>
      <option value="Old" <?php if($book['book_condition']=="Old") echo "selected"; ?>>Old</option>
    </select>

    <label>Book Image</label>
    <?php if($book['book_image']): ?>
      <img src="<?php echo $book['book_image']; ?>" alt="Book Image" class="img-fluid mb-2" style="max-height:150px;">
    <?php endif; ?>
    <input type="file" class="form-control" name="book_image" accept="image/*">

    <label>Status</label>
    <select name="status" class="form-control" required>
      <option value="Available" <?php if($book['status']=="Available") echo "selected"; ?>>Available</option>
      <option value="Lent Out" <?php if($book['status']=="Lent Out") echo "selected"; ?>>Lent Out</option>
    </select>

    <button type="submit" class="btn btn-primary mt-3">Update Book</button>
    <a href="mybooks.php" class="btn btn-secondary mt-3">Cancel</a>
  </form>
</div>

</body>
</html>
