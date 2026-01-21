<?php
$host = "127.0.0.1";   // safer than 'localhost'
$user = "root";
$pass = "";             // no password
$dbname = "mini_project";
$port = 3307;           // ✅ your MySQL port

$conn = new mysqli($host, $user, $pass, $dbname, $port);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
} else {
  // Optional: uncomment to debug
  // echo "Connected successfully!";
}
?>
