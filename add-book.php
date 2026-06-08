<?php
session_start();
include("dbconnection.php");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $genre = $_POST['genre'];
    $book_condition = $_POST['book_condition'];
    $status = $_POST['status'];
    $location = $_POST['location'];
    $user_id = $_SESSION['user_id'];

    // Handle image upload
    $book_image = NULL;
    if (!empty($_FILES["book_image"]["name"])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES["book_image"]["name"]);
        $targetFilePath = $targetDir . $fileName;

        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = array("jpg", "jpeg", "png", "gif");

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["book_image"]["tmp_name"], $targetFilePath)) {
                $book_image = $targetFilePath;
            }
        }
    }

    // Insert book
    $sql = "INSERT INTO book_tbl (user_id, title, author, genre, book_condition, book_image, status, location) 
            VALUES ('$user_id', '$title', '$author', '$genre', '$book_condition', '$book_image', '$status', '$location')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Book added successfully!'); window.location='user-dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
       body {
            background: linear-gradient(to right, #eef5ff, #fff4ec);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .form-container {
            max-width: 600px;
            margin: 70px auto;
            padding: 35px;
            background: #ffffff;
            border-radius: 15px;
            border: 1px solid #e0e0e0;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease-in-out;
        }
        .form-container:hover {
            transform: scale(1.01);
            box-shadow: 0px 10px 28px rgba(0, 0, 0, 0.15);
        }
        h2 {
            font-weight: bold;
        }
        .form-control {
            border-radius: 10px;
            padding: 10px 12px;
            border: 1px solid #ccc;
            transition: 0.3s;
        }
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 8px rgba(13, 110, 253, 0.3);
        }
        .btn-primary {
            background: linear-gradient(90deg, #007bff, #ff6600);
            border: none;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            transform: scale(1.03);
            opacity: 0.9;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <div class="sticky-top">
        <?php include 'user-navbar.php'; ?>
    </div>

    <!-- Add Book Form -->
    <div class="form-container">
        <h2 class="text-center text-primary mb-4">Add a New Book</h2>
        <form method="POST" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" placeholder="Enter book title" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Author</label>
                <input type="text" name="author" class="form-control" placeholder="Enter author name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Genre</label>
                <input type="text" name="genre" class="form-control" placeholder="Enter book genre" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control" placeholder="Enter your city or area" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Book Condition</label>
                <select name="book_condition" class="form-select" required>
                    <option value="">Select condition</option>
                    <option value="New">New</option>
                    <option value="Good">Good</option>
                    <option value="Fair">Fair</option>
                    <option value="Old">Old</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Book Image</label>
                <input type="file" name="book_image" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="">Select status</option>
                    <option value="Available">Available</option>
                    <option value="Lent Out">Lent Out</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">Add Book</button>
        </form>
    </div>

</body>
</html>
