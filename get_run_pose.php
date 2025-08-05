<?php
$conn = new mysqli("localhost", "root", "", "robot_arm");

$result = $conn->query("SELECT * FROM poses WHERE status = 1 LIMIT 1");
if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  echo json_encode($row);
} else {
  echo json_encode(["status" => 0]);
}
?>
