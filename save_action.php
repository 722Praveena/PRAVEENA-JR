<?php
header("Content-Type: application/json");
include "db.php"; // make sure db.php contains your MySQL connection

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data["action"]) || !isset($data["user_id"])) {
    echo json_encode(["status" => "error", "message" => "Invalid data"]);
    exit;
}

$user_id = intval($data["user_id"]);
$image_id = mysqli_real_escape_string($conn, $data["image_id"]);
$author = mysqli_real_escape_string($conn, $data["author"]);
$image_url = mysqli_real_escape_string($conn, $data["image_url"]);
$action = $data["action"];

// Choose the correct table
$table = $action === "favorite" ? "favorites" : "downloads";

// Check if already exists
$check = mysqli_query($conn, "SELECT * FROM $table WHERE user_id='$user_id' AND image_id='$image_id'");
if (mysqli_num_rows($check) > 0) {
    // If exists, remove it (toggle behavior)
    mysqli_query($conn, "DELETE FROM $table WHERE user_id='$user_id' AND image_id='$image_id'");
    echo json_encode(["status" => "removed", "message" => ucfirst($action) . " removed"]);
} else {
    // If not exists, insert new record
    mysqli_query($conn, "INSERT INTO $table (user_id, image_id, author, image_url) 
        VALUES ('$user_id', '$image_id', '$author', '$image_url')");
    echo json_encode(["status" => "added", "message" => ucfirst($action) . " added"]);
}
mysqli_close($conn);
?>

