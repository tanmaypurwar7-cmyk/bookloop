<?php
// Connect to the database
$conn = mysqli_connect("localhost", "root", "", "bookloop_db");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Ensure the 'exchanges' table exists
$tableCheckSql = "CREATE TABLE IF NOT EXISTS exchanges (
    id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    book_have VARCHAR(255) NOT NULL,
    book_want VARCHAR(255) NOT NULL,
    contact VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $tableCheckSql);

try {
    @mysqli_query($conn, "ALTER TABLE exchanges ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP");
} catch (Exception $e) {
    // Ignore error if column already exists
}

$message = "";
$matches = [];
$showMatches = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $bookHave = mysqli_real_escape_string($conn, trim($_POST['book_have']));
    $bookWant = mysqli_real_escape_string($conn, trim($_POST['book_want']));
    $contact = mysqli_real_escape_string($conn, trim($_POST['contact']));

    $sql = "INSERT INTO exchanges (book_have, book_want, contact) VALUES ('$bookHave', '$bookWant', '$contact')";

    if (mysqli_query($conn, $sql)) {
        $message = "✅ Exchange request submitted successfully!";
        $showMatches = true;
        
        // Find matching books (where someone else HAS what this user WANTS)
        $matchSql = "
            SELECT 
                e.id, e.book_have, e.book_want, e.contact, e.created_at,
                MAX(b_matched.price) AS matched_book_price,
                MAX(b_user.price) AS user_book_price
            FROM exchanges e
            LEFT JOIN books b_matched ON e.book_have LIKE CONCAT('%', b_matched.title, '%') OR b_matched.title LIKE CONCAT('%', e.book_have, '%')
            LEFT JOIN books b_user ON b_user.title LIKE '%$bookHave%' OR '$bookHave' LIKE CONCAT('%', b_user.title, '%')
            WHERE e.book_have LIKE '%$bookWant%' AND e.book_want LIKE '%$bookHave%' AND e.contact != '$contact'
            GROUP BY e.id, e.book_have, e.book_want, e.contact, e.created_at
            ORDER BY e.created_at DESC 
            LIMIT 10
        ";
        $matchesResult = mysqli_query($conn, $matchSql);
        
        if ($matchesResult && mysqli_num_rows($matchesResult) > 0) {
            while($row = mysqli_fetch_assoc($matchesResult)) {
                $userPrice = $row['user_book_price'];
                $matchedPrice = $row['matched_book_price'];
                
                if ($userPrice !== null && $matchedPrice !== null) {
                    $diff = $userPrice - $matchedPrice;
                    if ($diff > 0) {
                        $priceInfo = "<span style='color: #48bb78; font-weight: 600;'>You will receive ₹$diff</span>";
                    } elseif ($diff < 0) {
                        $priceInfo = "<span style='color: #e53e3e; font-weight: 600;'>You need to pay ₹" . abs($diff) . "</span>";
                    } else {
                        $priceInfo = "<span style='color: #718096; font-weight: 600;'>Even exchange</span>";
                    }
                    $row['price_display'] = "<div style='font-size: 14px; margin-bottom: 15px; background: #f7fafc; padding: 10px; border-radius: 8px; border: 1px solid #e2e8f0;'>
                        <div style='margin-bottom: 4px;'>Your book value: <strong>₹$userPrice</strong></div>
                        <div style='margin-bottom: 4px;'>Their book value: <strong>₹$matchedPrice</strong></div>
                        <div style='margin-top: 8px; padding-top: 8px; border-top: 1px solid #edf2f7;'>$priceInfo</div>
                    </div>";
                } else {
                    $row['price_display'] = "<div style='font-size: 13px; color: #a0aec0; margin-bottom: 15px;'><em>Price comparison unavailable</em></div>";
                }
                $matches[] = $row;
            }
        }
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exchange Books | BookLoop</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>

    <nav class="navbar">
        <a href="index_home.php" class="nav-brand">📚 BookLoop</a>
        <div class="nav-links">
            <a href="index_home.php" class="nav-item">Home</a>
            <a href="index.php" class="nav-item">Sell</a>
            <a href="view_books.php" class="nav-item">Buy</a>
            <a href="exchange.php" class="nav-item active">Exchange</a>
        </div>
    </nav>

    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h1>Swap & Exchange</h1>
                <p>Have a book you don't need? Trade it for one you want!</p>
            </div>
        </div>

        <div class="form-container">
            <div class="message <?php echo strpos($message, 'Error') !== false ? 'error' : ''; ?>"><?php echo $message; ?></div>

            <form method="POST">
                <input type="text" name="book_have" placeholder="📚 Book You Have" required>
                <input type="text" name="book_want" placeholder="🎯 Book You Want" required>
                <input type="text" name="contact" placeholder="📧 Contact Info (Email or Phone)" required>
                
                <button type="submit">🔄 Submit Exchange Request</button>
            </form>
        </div>

        <?php if ($showMatches): ?>
            <div style="margin-top: 50px;">
                <h2 style="font-size: 24px; color: #1a202c; margin-bottom: 25px; text-align: center; font-weight: 700;">Potential Matches Found!</h2>
                
                <?php if (count($matches) > 0): ?>
                    <div class="book-grid">
                        <?php foreach($matches as $match): ?>
                            <div class="book-card" style="border-top: 4px solid #48bb78;">
                                <div style="margin-bottom: 15px;">
                                    <span style="font-size: 12px; font-weight: 700; color: #48bb78; text-transform: uppercase; letter-spacing: 0.5px; background: #f0fdf4; padding: 4px 10px; border-radius: 12px;">Has What You Want</span>
                                </div>
                                <h3 style="font-size: 20px; font-weight: 700; color: #1a202c; margin-bottom: 8px; line-height: 1.3;">
                                    <?php echo htmlspecialchars($match['book_have']); ?>
                                </h3>
                                <p style="font-size: 15px; color: #718096; margin-bottom: 15px; font-weight: 500;">
                                    They want: <strong style="color: #4a5568;"><?php echo htmlspecialchars($match['book_want']); ?></strong>
                                </p>
                                <?php echo $match['price_display']; ?>
                                <div class="book-contact" style="margin-top: auto;">
                                    📧 <?php echo htmlspecialchars($match['contact']); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 30px; background: white; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); border: 1px solid #edf2f7; max-width: 600px; margin: 0 auto;">
                        <p style="font-size: 16px; color: #718096; margin-bottom: 10px;">No immediate matches found for "<strong><?php echo htmlspecialchars($_POST['book_want']); ?></strong>".</p>
                        <p style="font-size: 14px; color: #a0aec0;">We've saved your request. Check back later or wait for someone to contact you!</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
