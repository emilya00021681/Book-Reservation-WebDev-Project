<?php

//start session
session_start();

//connect database
require_once "connection.php";

//empty error message used to display errors
$error = "";

//check if form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") { //post to receive info submitted through HTML
    //if form submitted get information submitted from user
    $username = trim($_POST['username']);
    $firstName = trim($_POST['firstName']);
    $surname = trim($_POST['surname']);
    $addressLine1 = trim($_POST['addressLine1']);
    $addressLine2 = trim($_POST['addressLine2']);
    $city = trim($_POST['city']);
    $telephone = trim($_POST['telephone']);
    $mobile = trim($_POST['mobile']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];

    //error check all information submitted and correct
    //error check 1 = all info submitted
    if(empty($username) || empty($password) || empty($confirmPassword) || empty($firstName) || empty($surname) || empty($addressLine1) || empty($addressLine2) || empty($city) || empty($telephone) || empty($mobile)) {
        $error = "Please fill in all fields."; 
    }

    //error check 2 = password is 6 characters
    elseif(strlen($password) != 6) {
        $error = "Password must be 6 characters long.";
    }

    //error check 3 = passwords submitted match
    elseif($password !== $confirmPassword) {
        $error = "Passwords do not match.";
    }

    //error check 4 = mobile number is numeric and ten characters
    elseif(!preg_match("/^[0-9]{10}$/", $mobile)) {
        $error = "Mobile number must contain 10 characters, digits 0-9 only.";
    }

    //error check 5 = unique username using SQL
    else {
        //check username exists with SQL statment
        $sql = "SELECT username FROM Users WHERE Username = ?";
        $stmt = $conn->prepare($sql);
        $stmt -> bind_param("s", $username);
        $stmt -> execute();
        $result = $stmt -> get_result();

        //check if it exists
        if($result -> num_rows > 0) {
            $error ="Username already exists. Please enter a unique username.";
        }
        
        //if it is unique enter it into the system
        else{
            //SQL to insert user
            $sql = "INSERT INTO Users (Username, Password, FirstName, Surname, AddressLine1, AddressLine2, City, Telephone, Mobile) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $insertStmt = $conn->prepare($sql);
            $insertStmt -> bind_param("sssssssss", $username, $password, $firstName, $surname, $addressLine1, $addressLine2, $city, $telephone, $mobile);
            if($insertStmt -> execute()) {
                header("Location: login.php?registered=success");
                exit();
            }

            else{
                $error = "registration failed. Please try again.";
            }

            //close insert statement
            $insertStmt -> close();
        }

        //close username check
        $stmt -> close();
    }
    
}

?>


<!DOCTYPE html>
<html>

<head>
    <title>Register | TUD Bookshelf</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>BOOKSHELF.</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
    </nav>

</header>

<main class="login-container">

    <h2>Create your account.</h2>

    <p>Register to discover and reserve your next read.</p>

    <form action="registration.php" method="POST">
        
        <label>Username</label>
        <input type="text" name="username" maxlength="30" required>

        <label>Password</label>
        <input type="password" name="password" maxlength="6" required>

        <label>Confirm Password</label>
        <input type="password" name="confirmPassword" maxlength="6" required>

        <label>First Name</label>
        <input type="text" name="firstName" maxlength="15" required>

        <label>Surname</label>
        <input type="text" name="surname" maxlength="15" required>

        <label>Address Line 1</label>
        <input type="text" name="addressLine1" maxlength="20" required>

        <label>Address Line 2</label>
        <input type="text" name="addressLine2" maxlength="20" required>

        <label>City</label>
        <input type="text" name="city" maxlength="10" required>

        <label>Telephone</label>
        <input type="tel" name="telephone" maxlength="15" required>

        <label>Mobile</label>
        <input type="tel" name="mobile" maxlength="10" required>

        <button type="submit">Create Account</button>

    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>

</main>
</body>
</html>

