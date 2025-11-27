<?php
$conn = new mysqli("localhost", "root", "", "mydb");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // ซ่อนรหัส
    $role = $_POST['role'];

    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $password, $role);

    if ($stmt->execute()) {
        echo "✅ เพิ่มผู้ใช้สำเร็จ (รหัสผ่านถูกเข้ารหัสไว้)";
    } else {
        echo "❌ เพิ่มไม่สำเร็จ: " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();
?>
