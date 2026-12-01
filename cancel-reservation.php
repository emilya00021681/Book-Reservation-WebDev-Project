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

// Check ISBN was submitted
if (isset($_POST['ISBN'])) {

    $isbn = $_POST['ISBN'];

} else {

    header("Location: my-reservations.php");
    exit();

}

// Start transaction
$conn->begin_transaction();

// Delete the user's reservation
$sql = "DELETE FROM Reservations
        WHERE ISBN = ?
        AND Username = ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param("ss", $isbn, $username);

$stmt->execute();

// Check if reservation was deleted
if ($stmt->affected_rows == 1) {

    // Make the book available again
    $updateSQL = "UPDATE Books
                  SET Reserved = 'N'
                  WHERE ISBN = ?";

    $updateStmt = $conn->prepare($updateSQL);

    $updateStmt->bind_param("s", $isbn);

    if ($updateStmt->execute()) {

        // Save database changes
        $conn->commit();

        $_SESSION['message'] = "Your reservation has been cancelled successfully.";

    } else {

        // Undo changes if update fails
        $conn->rollback();

        $_SESSION['message'] = "There was a problem cancelling your reservation.";

    }

    $updateStmt->close();

} else {

    // No reservation was deleted
    $conn->rollback();

    $_SESSION['message'] = "Reservation could not be found.";

}

// Close statement
$stmt->close();

// Return to reservations page
header("Location: my-reservations.php");
exit();

?>