<?php
/* ---------------------------------------------------
   DATABASE CONFIGURATION
   ---------------------------------------------------
   This file establishes the connection to the MySQL database.
*/

$host = "localhost";
$user = "root";       // Default XAMPP/WAMP username
$password = "";       // Default XAMPP/WAMP password (usually empty)
$database = "users_db";

// Create connection
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>