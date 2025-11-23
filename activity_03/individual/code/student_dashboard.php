<?php
include 'db_connect.php'; 


$sql = "SELECT 
    a.attendance_id AS id,
    st.fullname AS student,
    se.session_date AS date,
    se.session_type AS type,
    a.status,
    a.comment
FROM attendance a
JOIN students st ON a.student_id = st.student_id
JOIN sessions se ON a.session_id = se.session_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Attendance Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #f8f9fa;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            background-color: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007BFF;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h2>Student Attendance Dashboard</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Date</th>
            <th>Type</th>
            <th>Status</th>
            <th>Comment</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . $row['student'] . "</td>";
                echo "<td>" . $row['date'] . "</td>";
                echo "<td>" . $row['type'] . "</td>";
                echo "<td>" . $row['status'] . "</td>";
                echo "<td>" . $row['comment'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No attendance records found.</td></tr>";
        }
        ?>
    </table>
</body>
</html>
