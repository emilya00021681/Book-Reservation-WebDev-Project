
<?php

//This php file is to connect my php files to mySQL database

//database details
$servername = "localhost";
$username = "root";
$password = "";
$database = "Book Reservation System";

//create connection
$conn = new mysqli(
    $servername, 
    $username, 
    $password, 
    $database
);

//check connection
if ($conn->connect_error){
    die("Database connection failed: ". $conn-connect_error);
}