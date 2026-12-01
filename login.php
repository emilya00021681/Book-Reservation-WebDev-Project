<?php

// Start session to remember user details
session_start();

// Connect to database
require_once "connection.php";

// Create an empty error message
$error = "";

// Check if login form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get submitted login details
    $lusername = trim($_POST['username']);
    $lpassword = $_POST['password'];

    // Check if both fields have been entered
    if (empty($lusername) || empty($lpassword)) {

        $error = "Please enter your username and password.";

    } else {

        // Search Users table for submitted username
        $sql = "SELECT Username, Password
                FROM Users
                WHERE Username = ?";

        // Prepare the SQL statement
        $stmt = $conn->prepare($sql);

        // Attach username to the query
        $stmt->bind_param("s", $lusername);

        // Execute the query
        $stmt->execute();

        // Get the result
        $result = $stmt->get_result();

        // Check if username exists
        if ($user = $result->fetch_assoc()) {

            // Verify the password
            if ($lpassword === $user['Password']) {

                // Store username in session
                $_SESSION['username'] = $user['Username'];

                // Redirect to dashboard
                header("Location: dashboard.php");
                exit();

            } else {

                $error = "Incorrect username or password.";

            }

        } else {

            $error = "Incorrect username or password.";

        }

        // Close statement
        $stmt->close();
    }
}

?>



<!DOCTYPE html>

<head>
    <title>Login | TUD Bookshelf</title>
    <link rel="stylesheet" href="style.css">
</head>

    <body>

        <header>

            <h1>BOOKSHELF.</h1>

                <nav>
                    <a href="index.php">Home</a>
                </nav>

        </header>

<main class="login-container">

    <h2>Welcome back.</h2>

    <p>Sign in to access your library account.</p>

    <?php if (!empty($error)) { ?>

        <p class="error-message">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php } ?>

    <form action="login.php" method="POST">

        <label for="username">Username</label>

        <input
            type="text"
            id="username"
            name="username"
            placeholder="Enter your username"
            required
        >

        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            required
        >

        <button type="submit">Login</button>

    </form>

    <p>
        Don't have an account?
        <a href="registration.php">Register here</a>
    </p>

</main>

</body>
</html>
