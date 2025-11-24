<?php
include('db_connect.php');
session_start();

// Redirect if user is not logged in or not a student
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['user_id'];
$fullname = $_SESSION['fullname'];

// Handle enrollment request
$message = "";
if(isset($_POST['enroll'])){
    $course_id = $_POST['enroll'];

    $sql_insert = "INSERT INTO enrollments (student_id, course_id) VALUES ($student_id, $course_id)";
    if($conn->query($sql_insert) === TRUE){
        $message = "✅ Enrollment request sent!";
    } else {
        $message = "❌ Error sending request: ".$conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: url('images/ashesi.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .container {
            max-width: 1000px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.3);
        }
        h2 {
            color: #0d6efd;
        }
        table, th, td {
            border: 1px solid #ddd;
            border-collapse: collapse;
            padding: 10px;
            text-align: left;
        }
        table {
            width: 100%;
            margin-bottom: 20px;
        }
        th {
            background-color: #0d6efd;
            color: white;
        }
        tr:nth-child(even) {background-color: #f2f7ff;}
        tr:hover {background-color: #dbe9ff;}
        .logout-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 16px;
            background-color: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            float: right;
        }
        .logout-btn:hover {background-color: #b02a37;}
        .message {
            margin-bottom: 15px;
            font-weight: bold;
            color: green;
        }
        form button {
            padding: 6px 12px;
            background-color: #0d6efd;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        form button:hover {background-color: #0b5ed7;}
    </style>
</head>
<body>
    <div class="container">
        <a href="logout.php" class="logout-btn">Logout</a>
        <h1>Welcome, <?= $fullname ?></h1>

        <?php if($message != ""){ echo "<div class='message'>$message</div>"; } ?>

        <h2>Available Courses</h2>
        <?php
        $sql_courses = "
            SELECT * FROM courses 
            WHERE course_id NOT IN (
                SELECT course_id FROM enrollments WHERE student_id = $student_id
            )
        ";
        $courses_result = $conn->query($sql_courses);

        if ($courses_result && $courses_result->num_rows > 0) {
            echo "<form method='POST'><table>";
            echo "<tr><th>Course Name</th><th>Action</th></tr>";
            while($course = $courses_result->fetch_assoc()){
                echo "<tr>";
                echo "<td>" . $course['course_name'] . "</td>";
                echo "<td>
                        <button type='submit' name='enroll' value='" . $course['course_id'] . "'>Enroll</button>
                      </td>";
                echo "</tr>";
            }
            echo "</table></form>";
        } else {
            echo "<p>No courses available at the moment.</p>";
        }
        ?>

        <h2>Your Courses</h2>
        <?php
        $sql_my_courses = "
            SELECT c.course_name 
            FROM courses c
            JOIN enrollments e ON c.course_id = e.course_id
            WHERE e.student_id = $student_id
        ";
        $my_courses_result = $conn->query($sql_my_courses);

        if ($my_courses_result && $my_courses_result->num_rows > 0) {
            echo "<ul>";
            while($course = $my_courses_result->fetch_assoc()){
                echo "<li>" . $course['course_name'] . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>You are not enrolled in any courses yet.</p>";
        }
        ?>

        <h2>Your Attendance</h2>
        <?php
        $sql_attendance = "
            SELECT a.attendance_id AS id, se.session_date AS date, se.session_type AS type, a.status, a.comment
            FROM attendance a
            JOIN sessions se ON a.session_id = se.session_id
            WHERE a.student_id = $student_id
        ";
        $attendance_result = $conn->query($sql_attendance);

        if ($attendance_result && $attendance_result->num_rows > 0) {
            echo "<table><tr><th>ID</th><th>Date</th><th>Type</th><th>Status</th><th>Comment</th></tr>";
            while($row = $attendance_result->fetch_assoc()){
                echo "<tr>";
                echo "<td>".$row['id']."</td>";
                echo "<td>".$row['date']."</td>";
                echo "<td>".$row['type']."</td>";
                echo "<td>".$row['status']."</td>";
                echo "<td>".$row['comment']."</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No attendance records found.</p>";
        }
        ?>
    </div>
</body>
</html>
