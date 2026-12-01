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

// Retrieve the user's reservations
$sql = "SELECT Reservations.ISBN,
               Reservations.ReservedDate,
               Books.BookTitle,
               Books.Author,
               Books.Edition,
               Books.Year
        FROM Reservations
        JOIN Books
        ON Reservations.ISBN = Books.ISBN
        WHERE Reservations.Username = ?
        ORDER BY Reservations.ReservedDate DESC";

// Prepare SQL statement
$stmt = $conn->prepare($sql);

// Attach username
$stmt->bind_param("s", $username);

// Execute query
$stmt->execute();

// Get results
$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html>

<head>
    <title>My Reservations | Bookshelf</title>
    <link rel="stylesheet" href="style.css?v=5">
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

<main class="reservations-container">

    <section class="reservations-heading">

        <p class="subtitle">YOUR PERSONAL LIBRARY</p>

        <h2>My reservations.</h2>

        <p>View and manage the books you have reserved.</p>

    </section>

    <?php

if (isset($_SESSION['message'])) {

    echo "<p class='success-message'>";
    echo htmlspecialchars($_SESSION['message']);
    echo "</p>";

    unset($_SESSION['message']);

}

?>

    <section class="reservation-list">

        <?php if ($result->num_rows > 0) { ?>

            <?php while ($reservation = $result->fetch_assoc()) { ?>

                <div class="reservation-card">

                    <h3>
                        <?php echo htmlspecialchars($reservation['BookTitle']); ?>
                    </h3>

                    <p>
                        Author:
                        <?php echo htmlspecialchars($reservation['Author']); ?>
                    </p>

                    <p>
                        Edition:
                        <?php echo htmlspecialchars($reservation['Edition']); ?>
                    </p>

                    <p>
                        Publication Year:
                        <?php echo htmlspecialchars($reservation['Year']); ?>
                    </p>

                    <p>
                        ISBN:
                        <?php echo htmlspecialchars($reservation['ISBN']); ?>
                    </p>

                    <p>
                        Reserved Date:
                        <?php echo htmlspecialchars($reservation['ReservedDate']); ?>
                    </p>

                    <p class="available">Currently Reserved</p>

                    <form action="cancel-reservation.php" method="POST">

                        <input
                            type="hidden"
                            name="ISBN"
                            value="<?php echo htmlspecialchars($reservation['ISBN']); ?>"
                        >

                        <button type="submit">Cancel Reservation</button>

                    </form>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>You haven't reserved any books yet.</p>

            <a href="books.php">Browse our book collection</a>

        <?php } ?>

    </section>

</main>

</body>
</html>