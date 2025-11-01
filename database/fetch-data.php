<?php
header("Content-Type: text/html; charset=UTF-8");

// --- PASSWORD PROTECTION ---
$correct_password = "admin123"; // Change this password if you want
$input_password = $_POST['password'] ?? '';

if ($input_password !== $correct_password) {
    echo json_encode(["status" => "error", "message" => "Authentication failed. Wrong password."]);
    exit;
}

// --- DATABASE CONNECTION ---
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "portfolio_db"; // change this if your DB name is different

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

$sql = "SELECT * FROM contacts ORDER BY id DESC";
$result = $conn->query($sql);

// --- OUTPUT HTML TABLE ---
if ($result->num_rows > 0) {
    echo "<table>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Message</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['message']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No inquiries found.";
}

$conn->close();
?>
