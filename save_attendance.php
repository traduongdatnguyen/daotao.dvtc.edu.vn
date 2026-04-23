<?php
// Kết nối với cơ sở dữ liệu
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "cham_cong_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Giả sử dữ liệu gửi đến từ form
$employee_id = $_POST['employee_id']; // Nhân viên
$month = $_POST['month']; // Tháng
$year = $_POST['year']; // Năm

// Lặp qua các ngày và lưu thông tin
for ($day = 1; $day <= 31; $day++) {
    $work_date = "$year-$month-" . str_pad($day, 2, "0", STR_PAD_LEFT);
    
    $morning = isset($_POST["morning_$day"]) ? 1 : 0; // Kiểm tra sáng
    $afternoon = isset($_POST["afternoon_$day"]) ? 1 : 0; // Kiểm tra chiều
    
    $sql = "INSERT INTO cham_cong (employee_id, work_date, morning, afternoon, month, year) 
            VALUES ('$employee_id', '$work_date', '$morning', '$afternoon', '$month', '$year')";
    
    if (!$conn->query($sql)) {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
