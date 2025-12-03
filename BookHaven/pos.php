<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// DB connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "enrollment_db";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ---------- CART HANDLING ----------
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $book_id = (int)$_POST['book_id'];
    $qty     = max(1, (int)$_POST['quantity']);

    $stmt = $conn->prepare("SELECT id, title, price FROM books WHERE id = ?");
    $stmt->bind_param("i", $book_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (!isset($_SESSION['cart'][$book_id])) {
            $_SESSION['cart'][$book_id] = [
                'title' => $row['title'],
                'price' => (float)$row['price'],
                'qty'   => 0
            ];
        }
        $_SESSION['cart'][$book_id]['qty'] += $qty;
    }
    $stmt->close();
}

// Checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    if (!empty($_SESSION['cart'])) {
        $user_id = $_SESSION['user_id'] ?? null;
        if ($user_id === null) {
            die("No user_id in session.");
        }

        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['price'] * $item['qty'];
        }

        $stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
        $stmt->bind_param("id", $user_id, $total);
        $stmt->execute();
        $order_id = $stmt->insert_id;
        $stmt->close();

        $stmtItem = $conn->prepare(
            "INSERT INTO order_items (order_id, book_id, quantity, price) VALUES (?, ?, ?, ?)"
        );
        $stmtStock = $conn->prepare(
            "UPDATE books SET stock = stock - ? WHERE id = ?"
        );

        foreach ($_SESSION['cart'] as $book_id => $item) {
            $qty   = $item['qty'];
            $price = $item['price'];

            $stmtItem->bind_param("iiid", $order_id, $book_id, $qty, $price);
            $stmtItem->execute();

            $stmtStock->bind_param("ii", $qty, $book_id);
            $stmtStock->execute();
        }

        $stmtItem->close();
        $stmtStock->close();

        $_SESSION['cart'] = [];
        $message = "Order #$order_id placed successfully.";
    } else {
        $message = "Cart is empty.";
    }
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['restock'])) {
    $book_id = (int)$_POST['book_id'];
    $qty     = max(1, (int)$_POST['quantity']);

    $stmt = $conn->prepare("UPDATE books SET stock = stock + ? WHERE id = ?");
    $stmt->bind_param("ii", $qty, $book_id);
    $stmt->execute();
    $stmt->close();

    $message = "Book restocked.";
}


// Load books
$books = [];
$result = $conn->query("SELECT id, title, author, price, stock FROM books ORDER BY title");
while ($row = $result->fetch_assoc()) {
    $books[] = $row;
}
$conn->close();

function h($str) { return htmlspecialchars($str, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>BookHaven POS</title>
    <link rel="stylesheet" href="demo.css">
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <div class="brand">
            <a href="dashboard.php" class="site-title">BOOK HAVEN POS</a>
        </div>
        <div class="user-actions">
            <span class="welcome">Cashier: <?php echo h($_SESSION['username']); ?></span>
            <a href="logout.php" class="logout">Logout</a>
        </div>
    </div>
</header>

<main class="page-content" style="display:flex; gap:40px;">
    <section class="books-section">
    <div class="books-header">
        <h2>Books Collection</h2>
        <p>Explore our curated library of classic and contemporary literature.</p>
    </div>

    <?php if (!empty($message)) echo '<p class="pos-message">'.h($message).'</p>'; ?>

    <div class="book-card-grid">
        <?php foreach ($books as $b): ?>
            <form method="post" class="book-card">
                <input type="hidden" name="book_id" value="<?php echo (int)$b['id']; ?>">
                <input type="hidden" name="quantity" value="1">

                <button type="submit" name="add_to_cart" class="book-card-button">
    <img src="img/lord.jpg"
         alt="<?php echo h($b['title']); ?>" class="book-cover">

    <div class="book-card-text">
        <div class="book-card-title"><?php echo h($b['title']); ?></div>
        <div class="book-card-author"><?php echo h($b['author']); ?></div>
        <div class="book-card-meta">
            <span class="book-card-price">₱<?php echo number_format($b['price'], 2); ?></span>
            <span class="book-card-stock">
                <?php echo (int)$b['stock']; ?> in stock
            </span>
        </div>
    </div>
</button>
            </form>
            <?php if ((int)$b['stock'] <= 0): ?>
    <form method="post" class="restock-form">
        <input type="hidden" name="book_id" value="<?php echo (int)$b['id']; ?>">
        <input type="number" name="quantity" value="10" min="1" class="restock-input">
        <button type="submit" name="restock" class="restock-button">Restock</button>
    </form>
<?php endif; ?>
        <?php endforeach; ?>
    </div>
</section>

    <section style="flex:1;">
        <h2>Cart</h2>
        <?php if (empty($_SESSION['cart'])): ?>
            <p>No items in cart.</p>
        <?php else: ?>
            <table border="1" cellpadding="6" cellspacing="0">
                <tr>
                    <th>Title</th>
                    <th>Qty</th>
                    <th>Total</th>
                </tr>
                <?php
                $grand = 0;
                foreach ($_SESSION['cart'] as $item):
                    $line = $item['price'] * $item['qty'];
                    $grand += $line;
                ?>
                    <tr>
                        <td><?php echo h($item['title']); ?></td>
                        <td><?php echo (int)$item['qty']; ?></td>
                        <td><?php echo number_format($line, 2); ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <th colspan="2">Grand total</th>
                    <th><?php echo number_format($grand, 2); ?></th>
                </tr>
            </table>
            <form method="post" style="margin-top:10px;">
                <button type="submit" name="checkout">Checkout</button>
            </form>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
