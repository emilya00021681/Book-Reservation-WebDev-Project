<?php
//This is a test php file to test database connection

//connect to database
require_once "connection.php";

//sql code to select all titles from books
$sql = "SELECT * FROM books";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo $row['BookTitle'];
}

?> 