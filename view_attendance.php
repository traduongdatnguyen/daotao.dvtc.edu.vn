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

// Giả sử bạn muốn hiển thị chấm công của nhân viên có ID = 1 trong tháng 11, 2024
$employee_id = 1;
$month = 11;
$year = 2024;

$sql = "SELECT * FROM cham_cong WHERE employee_id = '$employee_id' AND month = '$month' AND year = '$year'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Hiển thị dữ liệu
    echo "<table>
            <thead>
                <tr>
                    <th>Ngày</th>
                    <th>Sáng</th>
                    <th>Chiều</th>
                </tr>
            </thead>
            <tbody>";
    
    while($row = $result->fetch_assoc()) {
        $work_date = $row['work_date'];
        $morning = $row['morning'] ? 'checked' : '';
        $afternoon = $row['afternoon'] ? 'checked' : '';
        
        echo "<tr>
                <td>$work_date</td>
                <td><input type='checkbox' $morning disabled></td>
                <td><input type='checkbox' $afternoon disabled></td>
              </tr>";
    }

    echo "</tbody></table>";
} else {
    echo "Không có dữ liệu chấm công.";
}

$conn->close();
?>
