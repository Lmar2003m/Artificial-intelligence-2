<?php
// الاتصال بقاعدة البيانات
$conn = new mysqli("localhost", "root", "", "robot_arm");
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// استقبال القيم من النموذج
$motor1 = $_POST['motor1'];
$motor2 = $_POST['motor2'];
$motor3 = $_POST['motor3'];
$motor4 = $_POST['motor4'];
$motor5 = $_POST['motor5'];
$motor6 = $_POST['motor6'];
$action = $_POST['action'];
$status = ($action == "run") ? 1 : 0;

// استخدام Prepared Statements لتأمين الاستعلام
$stmt = $conn->prepare("INSERT INTO poses (motor1, motor2, motor3, motor4, motor5, motor6, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("iiiiiii", $motor1, $motor2, $motor3, $motor4, $motor5, $motor6, $status);

if ($stmt->execute() === TRUE) {
    echo "تم حفظ الوضعية بنجاح.";
} else {
    echo "خطأ: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
