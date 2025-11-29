<?php
$servername = "localhost";
$user = "root";
$pass = "admin123";
$db = "bookflix";

// Create connection
$conn = new mysqli($servername, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>