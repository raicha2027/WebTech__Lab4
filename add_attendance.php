<?php
include 'db_connect.php';
session_start();


$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name = $_POST['student_name'];
    $session_date = $_POST['session_date'];
    $status = $_POST['status'];
    $session_type = $_POST['session_type'];
    $note = $_POST['note'];

    $sql = "INSERT INTO attendance (student_id, session_id, status, comment)
            VALUES (
                (SELECT student_id FROM students WHERE fullname='$student_name' LIMIT 1),
                (SELECT session_id FROM sessions WHERE session_date='$session_date' AND session_type='$session_type' LIMIT 1),
                '$status',
                '$note'
            )";

    if ($conn->query($sql) === TRUE) {
        $message = "✅ Record added successfully!";
    } else {
        $message = "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Attendance Record</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: url('images/images.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.3);
        }
        h2 {
            color: #0d6efd;
            text-align: center;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        label {
            font-weight: bold;
        }
        input, select, textarea, button {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
        }
        button {
            background-color: #0d6efd;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0b5ed7;
        }
        .message {
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
            color: green;
        }
        a {
            display: block;
            margin-top: 15px;
            text-align: center;
            text-decoration: none;
            color: #0d6efd;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add Attendance Record</h2>
        <?php if($message != "") { echo "<div class='message'>$message</div>"; } ?>
        <form method="POST">
            <label>Student Name:</label>
            <input type="text" name="student_name" required>

            <label>Session Date:</label>
            <input type="date" name="session_date" required>

            <label>Status:</label>
            <select name="status" required>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
            </select>

            <label>Session Type:</label>
            <select name="session_type" required>
                <option value="Lecture">Lecture</option>
                <option value="Lab">Lab</option>
            </select>

            <label>Note:</label>
            <textarea name="note" rows="3"></textarea>

            <button type="submit">Add Record</button>
        </form>
        <a href="student_dashboard.php">🔙 View Dashboard</a>
    </div>
</body>
</html>
