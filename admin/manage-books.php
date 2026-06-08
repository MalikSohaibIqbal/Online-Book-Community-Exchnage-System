<?php
session_start();
include("../dbconnection.php");

// Check if admin is logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Update book
if(isset($_POST['update_book'])){
    $id = $_POST['book_id'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $genre = $_POST['genre'];
    $condition = $_POST['book_condition'];
    $location = $_POST['location'];

    // Handle image update
    if(isset($_FILES['book_image']) && $_FILES['book_image']['error']==0){
        $ext = pathinfo($_FILES['book_image']['name'], PATHINFO_EXTENSION);
        $book_image = 'uploads/'.time().'_'.rand(1000,9999).'.'.$ext;
        move_uploaded_file($_FILES['book_image']['tmp_name'], '../'.$book_image);
        mysqli_query($conn, "UPDATE book_tbl SET book_image='$book_image' WHERE book_id=$id");
    }

    $title = mysqli_real_escape_string($conn, $title);
    $author = mysqli_real_escape_string($conn, $author);
    $genre = mysqli_real_escape_string($conn, $genre);
    $condition = mysqli_real_escape_string($conn, $condition);
    $location = mysqli_real_escape_string($conn, $location);

    mysqli_query($conn, "UPDATE book_tbl SET title='$title', author='$author', genre='$genre', book_condition='$condition', location='$location' WHERE book_id=$id");
    $msg = "Book updated successfully!";
}

// Delete book
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM book_tbl WHERE book_id=$id");
    header("Location: manage-books.php");
    exit();
}

// Fetch all books with owner name
$books = mysqli_query($conn, "SELECT b.*, u.name AS owner FROM book_tbl b JOIN user_tbl u ON b.user_id=u.id ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Books - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {  background: linear-gradient(to right, #eef5ff, #fff4ec);
 font-family: 'Poppins', sans-serif; }
.table-container { margin-top: 30px; }
.img-preview { width: 80px; height: auto; object-fit: cover; }
</style>
</head>
<body>

<?php include 'admin-navbar.php'; ?>

<div class="container table-container">

    <h2 class="text-center mb-4">Manage Books</h2>
    <?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>

    <div class="table-responsive">
    <table class="table table-bordered shadow-sm bg-white">
        <thead class="table-dark">
            <tr>
                <th>Owner</th>
                <th>Title</th>
                <th>Author</th>
                <th>Genre</th>
                <th>Condition</th>
                <th>Location</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while($book=mysqli_fetch_assoc($books)): ?>
            <tr>
                <form method="post" enctype="multipart/form-data">
                    <td><?php echo htmlspecialchars($book['owner']); ?></td>
                    <td><input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($book['title']); ?>"></td>
                    <td><input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($book['author']); ?>"></td>
                    <td><input type="text" name="genre" class="form-control" value="<?php echo htmlspecialchars($book['genre']); ?>"></td>
                    <td>
                        <select name="book_condition" class="form-control">
                            <option value="New" <?php if($book['book_condition']=='New') echo 'selected';?>>New</option>
                            <option value="Good" <?php if($book['book_condition']=='Good') echo 'selected';?>>Good</option>
                            <option value="Fair" <?php if($book['book_condition']=='Fair') echo 'selected';?>>Fair</option>
                            <option value="Old" <?php if($book['book_condition']=='Old') echo 'selected';?>>Old</option>
                        </select>
                    </td>
                    <td><input type="text" name="location" class="form-control" value="<?php echo htmlspecialchars($book['location']); ?>"></td>
                    <td>
                        <?php if($book['book_image'] && file_exists('../'.$book['book_image'])): ?>
                            <a href="../<?php echo $book['book_image']; ?>" target="_blank">
                                <img src="../<?php echo $book['book_image']; ?>" class="img-preview">
                            </a>
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                        <input type="file" name="book_image" class="form-control mt-1">
                    </td>
                    <td>
                        <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
                        <button type="submit" name="update_book" class="btn btn-success btn-sm mb-1">Update</button>
                        <a href="?delete=<?php echo $book['book_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete?')">Delete</a>
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
