<?php
$message = "";  // ✅ Fix added

$conn = mysqli_connect("localhost", "root", "", "bookloop_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Automatically add the image_path column if the user forgot to run the SQL command
try {
    @mysqli_query($conn, "ALTER TABLE books ADD COLUMN image_path VARCHAR(255) NULL");
} catch (Exception $e) {
    // Column likely already exists, ignore
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // If $_POST is empty but it was a POST request, the uploaded file exceeded the server limit (post_max_size)
    if (empty($_POST) && empty($_FILES)) {
        $message = "Error: The uploaded image is too large! Please choose a smaller photo (under 2MB).";
    } else {
        $title = mysqli_real_escape_string($conn, $_POST['title'] ?? '');
        $author = mysqli_real_escape_string($conn, $_POST['author'] ?? '');
        $price = mysqli_real_escape_string($conn, $_POST['price'] ?? '');
        $contact = mysqli_real_escape_string($conn, $_POST['contact'] ?? '');
        $image_path = NULL;

    // Handle image upload
    if (isset($_FILES['book_image']) && $_FILES['book_image']['error'] == 0) {
        $upload_dir = "uploads/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_name = basename($_FILES["book_image"]["name"]);
        $unique_name = uniqid() . "_" . preg_replace("/[^a-zA-Z0-9.]/", "_", $file_name);
        $target_file = $upload_dir . $unique_name;
        
        if (move_uploaded_file($_FILES["book_image"]["tmp_name"], $target_file)) {
            $image_path = mysqli_real_escape_string($conn, $target_file);
        } else {
            $message = "Error uploading image.";
        }
    }

    if (empty($message)) {
        $sql = "INSERT INTO books (title, author, price, contact, image_path)
                VALUES ('$title', '$author', '$price', '$contact', '$image_path')";

        try {
            if (mysqli_query($conn, $sql)) {
                $message = "Book added successfully!";
            } else {
                $message = "Error: " . mysqli_error($conn);
            }
        } catch (Exception $e) {
            $message = "Database Error: " . $e->getMessage();
        }
    }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>BookLoop</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>

    <nav class="navbar">
        <a href="index_home.php" class="nav-brand">📚 BookLoop</a>
        <div class="nav-links">
            <a href="index_home.php" class="nav-item">Home</a>
            <a href="index.php" class="nav-item active">Sell</a>
            <a href="view_books.php" class="nav-item">Buy</a>
            <a href="exchange.php" class="nav-item">Exchange</a>
        </div>
    </nav>

    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h1>Add a New Book</h1>
                <p>List your book and find a buyer today!</p>
            </div>
        </div>
        <div class="form-container">
            <div class="message <?php echo strpos($message, 'Error') !== false ? 'error' : ''; ?>"><?php echo $message; ?></div>

            <form method="POST" enctype="multipart/form-data">
                <input type="text" name="title" placeholder="📖 Book Title" required>
                <input type="text" name="author" placeholder="✍️ Author Name" required>
                <input type="number" name="price" placeholder="🏷️ Price (₹)" required>
                <input type="text" name="contact" placeholder="📧 Contact Info" required>
                
                <label>📸 Upload Book Photo</label>
                <input type="file" name="book_image" accept="image/*" required>

                <button type="submit">➕ Add Book</button>
            </form>
        </div>
    </div>

</body>
</html>
