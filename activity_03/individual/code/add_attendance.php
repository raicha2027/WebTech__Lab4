<?php
include 'db_connect.php'; 

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $student_name = $_POST['student_name'];
  $session_date = $_POST['session_date'];
  $status = $_POST['status'];
  $session_type = $_POST['session_type'];
  $note = $_POST['note'];

  $sql = "INSERT INTO attendance (student_name, session_date, status, session_type, note)
          VALUES ('$student_name', '$session_date', '$status', '$session_type', '$note')";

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
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 30px;
      max-width: 500px;
      margin-left: auto;
      margin-right: auto;
    }
    form {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }
    label {
      font-weight: bold;
    }
    input, select, textarea {
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    button {
      background-color: #4CAF50;
      color: white;
      padding: 10px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    button:hover {
      background-color: #45a049;
    }
    .message {
      margin-top: 10px;
      color: darkgreen;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <h2>Add Attendance Record</h2>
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

  <div class="message"><?= $message ?></div>

  <p><a href="student_dashboard.php">🔙 View Dashboard</a></p>
</body>
</html>
