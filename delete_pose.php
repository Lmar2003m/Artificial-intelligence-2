<?php
$conn = new mysqli("localhost", "root", "", "robot_arm");
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

$id = $_GET['id'];
$sql = "DELETE FROM poses WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    echo "تم حذف الوضعية بنجاح.";
} else {
    echo "خطأ: " . $conn->error;
}

$conn->close();
?>