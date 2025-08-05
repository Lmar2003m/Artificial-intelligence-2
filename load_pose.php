<?php
$conn = new mysqli("localhost", "root", "", "robot_arm");
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => $conn->connect_error]));
}

$id = $_GET['id'];
$sql = "SELECT * FROM poses WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode($row);
} else {
    echo json_encode(["status" => "error", "message" => "Pose not found."]);
}

$conn->close();
?>