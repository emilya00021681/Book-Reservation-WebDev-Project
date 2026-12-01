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

// Get logged-in username
$username = $_SESSION['username'];

// Get ISBN of selected book
if (isset($_POST['ISBN'])) {

    $isbn = $_POST['ISBN'];

} else {

    header("Location: books.php");
    exit();

}

// Start database transaction
$conn->begin_transaction();

// Check if book is available and update it
$sql = "UPDATE Books
        SET Reserved = 'Y'
        WHERE ISBN = ?
        AND Reserved = 'N'";

$stmt = $conn->prepare($sql);

$stmt->bind_param("s", $isbn);

$stmt->execute();

// Check if a book was updated
if ($stmt->affected_rows == 1) {

    // Insert reservation into Reservations table
    $insertSQL = "INSERT INTO Reservations (ISBN, Username, ReservedDate)
                  VALUES (?, ?, CURDATE())";

    $insertStmt = $conn->prepare($insertSQL);

    $insertStmt->bind_param("ss", $isbn, $username);

    if ($insertStmt->execute()) {

        // Save changes
        $conn->commit();

        $message = "Your book has been reserved successfully.";

    } else {

        // Undo changes if reservation could not be inserted
        $conn->rollback();

        $message = "There was a problem creating your reservation.";

    }

    $insertStmt->close();

} else {

    // Undo changes if book is no longer available
    $conn->rollback();

    $message = "Sorry, this book is no longer available.";

}

$stmt->close();

?>

<!DOCTYPE html>
<html>

<head>
    <title>Book Reservation | Bookshelf</title>
    <link rel="stylesheet" href="style.css?v=4">
</head>

<body>

<header>

    <h1>BOOKSHELF.</h1>

    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="books.php">Browse Books</a>
        <a href="my-reservations.php">My Reservations</a>
        <a href="logout.php">Logout</a>
    </nav>

</header>

<main class="reservation-container">

    <h2><?php echo htmlspecialchars($message); ?></h2>

    <p>
        <a href="books.php">Return to Browse Books</a>
    </p>

    <p>
        <a href="my-reservations.php">View My Reservations</a>
    </p>

</main>

</body>
</html>