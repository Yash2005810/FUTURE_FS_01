<?php
header("Access-Control-Allow-Origin: *");

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "portfolio_db"; // change if your db name is different

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die(json_encode(["status" => "error", "message" => "DB Connection failed: " . $conn->connect_error]));
}

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$message = $_POST['message'] ?? '';

if ($name && $email && $message) {
  $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
  $stmt->bind_param("sss", $name, $email, $message);
  
  if ($stmt->execute()) {
    echo json_encode(["status" => "success", "message" => "✅ Message saved successfully!"]);
  } else {
    echo json_encode(["status" => "error", "message" => "❌ Failed to save message."]);
  }

  $stmt->close();
} else {
  echo json_encode(["status" => "error", "message" => "❌ Missing required fields."]);
}

$conn->close();
?>
