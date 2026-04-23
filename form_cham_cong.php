<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Chấm Công</title>
</head>
<body>
    <h1>Form Chấm Công Tháng 11 - 2024</h1>
    <form action="save_attendance.php" method="post">
        <!-- Giả sử ID nhân viên = 1 -->
        <input type="hidden" name="employee_id" value="1"> <!-- ID nhân viên -->
        <input type="hidden" name="month" value="11"> <!-- Tháng 11 -->
        <input type="hidden" name="year" value="2024"> <!-- Năm 2024 -->
        
        <table border="1">
            <thead>
                <tr>
                    <th>Ngày</th>
                    <th>Sáng</th>
                    <th>Chiều</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Giả sử tháng 11 có 30 ngày, lặp qua các ngày trong tháng
                for ($day = 1; $day <= 30; $day++) {
                    echo "<tr>
                            <td>$day</td>
                            <td><input type='checkbox' name='morning_$day'></td>
                            <td><input type='checkbox' name='afternoon_$day'></td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
        <input type="submit" value="Lưu Chấm Công">
    </form>
</body>
</html>
