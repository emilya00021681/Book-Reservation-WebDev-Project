<?php

// Start session
session_start();

// Check user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Connect to database
require_once "connection.php";

// Get username for personalisation
$username = $_SESSION['username'];

// Find the user's first name
$sql = "SELECT FirstName FROM Users WHERE Username = ?";

// Prepare SQL statement
$stmt = $conn->prepare($sql);

// Attach username
$stmt->bind_param("s", $username);

// Execute query
$stmt->execute();

// Get result
$result = $stmt->get_result();

// Retrieve user details
$user = $result->fetch_assoc();

// Store first name
$firstName = $user['FirstName'];

// Close statement
$stmt->close();

?>

<!DOCTYPE html>
<html>

<head>
    <title>Dashboard | TUD Bookshelf</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>

    <h1>BOOKSHELF.</h1>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="books.php">Browse Books</a>
        <a href="myReservations.php">My Reservations</a>
        <a href="logout.php">Logout</a>
    </nav>

</header>

<main class="dashboard-container">

    <section class="dashboard-welcome">

        <p class="subtitle">YOUR PERSONAL LIBRARY</p>

        <h2>
            Welcome back,
            <?php echo htmlspecialchars($firstName); ?>.
        </h2>

        <p>
            Ready to discover your next favourite read?
            Browse our collection and reserve a book today.
        </p>

    </section>

    <section class="dashboard-options">

        <a href="books.php" class="dashboard-card">

            <h3>Browse Books</h3>

            <p>Explore our library and find your next read.</p>

        </a>

        <a href="reservations.php" class="dashboard-card">

            <h3>My Reservations</h3>

            <p>View and manage the books you have reserved.</p>

        </a>

    </section>

</main>

</body>
</html>