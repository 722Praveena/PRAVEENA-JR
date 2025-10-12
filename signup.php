<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");

include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$username = $data["username"];
$password = $data["password"];

// Insert new user
$sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

if ($conn->query($sql) === TRUE) {
  echo json_encode(["status" => "success", "message" => "Account created successfully!"]);
} else {
  echo json_encode(["status" => "error", "message" => "Error creating account: " . $conn->error]);
}

$conn->close();
?>
