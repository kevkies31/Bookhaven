<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// safe helpers
$username = htmlspecialchars($_SESSION['username'] ?? '');
$profile_image = !empty($_SESSION['profile_image']) ? htmlspecialchars($_SESSION['profile_image']) : 'assets/default-avatar.png';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>BookHaven — Dashboard</title>
    <link rel="stylesheet" href="demo.css">
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <div class="brand">
                <button id="menu-toggle" class="menu-toggle" aria-label="Toggle menu">&#9776;</button>
                
            </div>

           

            
        </div>
    </header>

    <aside class="side-header">
        <img src="<?php echo $profile_image; ?>" alt="Profile" class="profile-avatar">
        <div class="side-user-info">
            <span class="side-user-name"><?php echo $username; ?></span>
        </div>
    </aside>

    <div id="side-menu" class="side-menu">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#books">Books</a> <!-- changed to books.php -->
        <a href="#contact">Contact</a>
        <a href="logout.php">Logout</a>
    </div>

    <main class="page-content">
        <section id="home">
            <h1>Welcome to Bookhaven</h1>
            <p>Thousands of stories waiting for you.</p>
        </section>

        <section id="about">
            <h2>About</h2>
            <p>Bookhaven is a small community for readers — add your books, reviews and more.</p>
        </section>

        <section id="books">
            <h2>Books</h2>
            <p>Explore collections curated by our community. <a href="pos.php">Browse all books →</a></p>
        </section>

        <section id="contact">
            <h2>Contact</h2>
            <p>If you need help contact the site admin.</p>
        </section>
    </main>

    <script src="menu.js"></script>
</body>
</html>