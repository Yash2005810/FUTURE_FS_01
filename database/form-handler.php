<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "portfolio_db"; // your database name

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO contacts (name, email, message) VALUES ('$name', '$email', '$message')";

if ($conn->query($sql) === TRUE) {
  echo "Message saved successfully!";
} else {
  echo "Error: " . $conn->error;
}

$conn->close();
?>
