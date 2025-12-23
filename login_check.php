<?php
session_start();
include 'connect.php'; 

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $con->prepare("SELECT * FROM member WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        $_SESSION['mem_id'] = $row['mem_id'];
        $_SESSION['fullname'] = $row['fullname'];
        $_SESSION['position'] = $row['position']; 

        if ($row['position'] == 'admin') {
            header('Location: admin/index.php'); // ส่งไปโฟลเดอร์ admin
        } else {
            header('Location: profile.php');
        }
        exit();
    }
}
echo "<script>alert('รหัสผ่านไม่ถูกต้อง!'); window.location='login.php';</script>";
?>