<?php
// Connect to the database
$conn = mysqli_connect("localhost", "root", "", "bookloop_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Automatically add the image_path column if the user forgot to run the SQL command
try {
    @mysqli_query($conn, "ALTER TABLE books ADD COLUMN image_path VARCHAR(255) NULL");
} catch (Exception $e) {
    // Ignore error if column already exists
}

$searchQuery = $_GET['search'] ?? '';
$authorFilter = $_GET['author'] ?? '';
$minPrice = $_GET['min_price'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';
$sortOrder = $_GET['sort'] ?? 'asc';

$result = null;
try {
    $conditions = [];

    if (!empty(trim($searchQuery))) {
        $searchEscaped = mysqli_real_escape_string($conn, trim($searchQuery));
        $conditions[] = "title LIKE '%$searchEscaped%'";
    }

    if (!empty(trim($authorFilter))) {
        $authorEscaped = mysqli_real_escape_string($conn, trim($authorFilter));
        $conditions[] = "author LIKE '%$authorEscaped%'";
    }

    if (!empty(trim($minPrice)) && is_numeric($minPrice)) {
        $minEscaped = mysqli_real_escape_string($conn, trim($minPrice));
        $conditions[] = "price >= $minEscaped";
    }

    if (!empty(trim($maxPrice)) && is_numeric($maxPrice)) {
        $maxEscaped = mysqli_real_escape_string($conn, trim($maxPrice));
        $conditions[] = "price <= $maxEscaped";
    }

    $whereClause = count($conditions) > 0 ? "WHERE " . implode(" AND ", $conditions) : "";
    
    $orderClause = "ORDER BY price ASC";
    if ($sortOrder === 'desc') {
        $orderClause = "ORDER BY price DESC";
    }

    $sql = "SELECT title, author, price, contact, image_path FROM books $whereClause $orderClause";
    $result = mysqli_query($conn, $sql);
} catch (Exception $e) {
    // Fail gracefully if database throws an exception
    $result = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Books | BookLoop</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>

    <nav class="navbar">
        <a href="index_home.php" class="nav-brand">📚 BookLoop</a>
        <div class="nav-links">
            <a href="index_home.php" class="nav-item">Home</a>
            <a href="index.php" class="nav-item">Sell</a>
            <a href="view_books.php" class="nav-item active">Buy</a>
            <a href="exchange.php" class="nav-item">Exchange</a>
        </div>
    </nav>

    <div class="main-content">
        <div class="top-bar" style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
            <div class="page-title">
                <h1>Available Books</h1>
                <p>Browse our collection and find exactly what you're looking for!</p>
            </div>
            <button onclick="document.getElementById('filter-dropdown').classList.toggle('show-filters')" style="padding: 10px 20px; background-color: #ffffff; color: #4a5568; border: 1px solid #e2e8f0; border-radius: 20px; font-weight: 600; cursor: pointer; font-size: 14px; box-shadow: 0 2px 4px rgba(0,0,0,0.02); display: flex; align-items: center; gap: 8px; transition: all 0.2s;" onmouseover="this.style.borderColor='#cbd5e0'" onmouseout="this.style.borderColor='#e2e8f0'">
                <span style="font-size: 16px;">⚙️</span> Filters
            </button>
        </div>

        <?php $hasFilters = (!empty($searchQuery) || !empty($authorFilter) || !empty($minPrice) || !empty($maxPrice) || $sortOrder == 'desc'); ?>

        <style>
            #filter-dropdown {
                max-height: 0;
                opacity: 0;
                overflow: hidden;
                transition: max-height 0.4s ease, opacity 0.4s ease, margin-bottom 0.4s ease, padding 0.4s ease;
                margin-bottom: 0;
                padding-top: 0;
                padding-bottom: 0;
                border-color: transparent;
            }
            #filter-dropdown.show-filters {
                max-height: 200px;
                opacity: 1;
                margin-bottom: 40px;
                padding-top: 12px;
                padding-bottom: 12px;
                border-color: #edf2f7;
                overflow: visible; /* Allows the select dropdown to spill out if needed */
            }
        </style>

        <form id="filter-dropdown" class="<?php echo $hasFilters ? 'show-filters' : ''; ?>" method="GET" action="view_books.php" style="background: white; padding-left: 20px; padding-right: 20px; border-radius: 50px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #edf2f7; display: flex; flex-wrap: nowrap; gap: 12px; align-items: center; overflow-x: auto;">
            
            <div style="flex: 2; min-width: 160px;">
                <input type="text" name="search" placeholder="🔍 Search title..." value="<?php echo htmlspecialchars($searchQuery); ?>" style="width: 100%; padding: 10px 16px; border-radius: 20px; border: 1px solid #e2e8f0; outline: none; font-size: 14px; background: #f8fafc; transition: all 0.2s;" onfocus="this.style.borderColor='#48bb78'" onblur="this.style.borderColor='#e2e8f0'">
            </div>

            <div style="flex: 1.5; min-width: 140px;">
                <input type="text" name="author" placeholder="✍️ Author..." value="<?php echo htmlspecialchars($authorFilter); ?>" style="width: 100%; padding: 10px 16px; border-radius: 20px; border: 1px solid #e2e8f0; outline: none; font-size: 14px; background: #f8fafc; transition: all 0.2s;" onfocus="this.style.borderColor='#48bb78'" onblur="this.style.borderColor='#e2e8f0'">
            </div>

            <div style="width: 110px;">
                <input type="number" name="min_price" placeholder="Min ₹" value="<?php echo htmlspecialchars($minPrice); ?>" style="width: 100%; padding: 10px 16px; border-radius: 20px; border: 1px solid #e2e8f0; outline: none; font-size: 14px; background: #f8fafc; transition: all 0.2s;" onfocus="this.style.borderColor='#48bb78'" onblur="this.style.borderColor='#e2e8f0'">
            </div>

            <span style="color: #cbd5e0; font-weight: bold;">-</span>

            <div style="width: 110px;">
                <input type="number" name="max_price" placeholder="Max ₹" value="<?php echo htmlspecialchars($maxPrice); ?>" style="width: 100%; padding: 10px 16px; border-radius: 20px; border: 1px solid #e2e8f0; outline: none; font-size: 14px; background: #f8fafc; transition: all 0.2s;" onfocus="this.style.borderColor='#48bb78'" onblur="this.style.borderColor='#e2e8f0'">
            </div>

            <div style="width: 170px;">
                <select name="sort" style="width: 100%; padding: 10px 16px; border-radius: 20px; border: 1px solid #e2e8f0; outline: none; font-size: 14px; background: #f8fafc; color: #4a5568; cursor: pointer; transition: all 0.2s;" onfocus="this.style.borderColor='#48bb78'" onblur="this.style.borderColor='#e2e8f0'">
                    <option value="asc" <?php if($sortOrder == 'asc') echo 'selected'; ?>>Price: Low to High</option>
                    <option value="desc" <?php if($sortOrder == 'desc') echo 'selected'; ?>>Price: High to Low</option>
                </select>
            </div>

            <button type="submit" style="padding: 10px 24px; background-color: #48bb78; color: white; border: none; border-radius: 20px; font-weight: 600; cursor: pointer; font-size: 14px; transition: background-color 0.2s; white-space: nowrap; box-shadow: 0 2px 4px rgba(72,187,120,0.2);">Apply</button>
            
            <?php if($hasFilters): ?>
                <a href="view_books.php" style="padding: 10px 16px; text-decoration: none; color: #718096; border-radius: 20px; font-weight: 500; font-size: 14px; display: flex; align-items: center; transition: all 0.2s; white-space: nowrap; background: #f1f5f9;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">Reset</a>
            <?php endif; ?>
        </form>

        <div class="book-grid">
        <?php
        if (mysqli_num_rows($result) > 0) {
            $isFirst = true;
            $showBadge = ($sortOrder === 'asc');
            // Output data of each row
            while($row = mysqli_fetch_assoc($result)) {
                echo '<div class="book-card">';
                if ($isFirst && $showBadge) {
                    echo '    <div class="best-deal-badge">🌟 Best Deal</div>';
                    $isFirst = false;
                }
                
                $imageSrc = !empty($row["image_path"]) ? htmlspecialchars($row["image_path"]) : 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=600&auto=format&fit=crop';
                echo '    <img src="' . $imageSrc . '" alt="Book Photo" class="book-image">';
                
                echo '    <div class="book-title">📖 ' . htmlspecialchars($row["title"]) . '</div>';
                echo '    <div class="book-author">✍️ ' . htmlspecialchars($row["author"]) . '</div>';
                echo '    <div class="book-price">₹' . number_format($row["price"], 2) . '</div>';
                echo '    <div class="book-contact">📧 ' . htmlspecialchars($row["contact"]) . '</div>';
                echo '</div>';
            }
        } else {
            echo '<div class="no-books">No books found. Try a different search term or be the first to add one!</div>';
        }

        mysqli_close($conn);
        ?>
    </div>
    </div>

</body>
</html>
