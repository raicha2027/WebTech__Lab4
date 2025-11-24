<?php
include('db_connect.php');
session_start();

$message = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (empty($fullname) || empty($email) || empty($password) || empty($role)) {
        $message = "❌ Please fill in all fields.";
    } else {
      
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        
        $sql = "INSERT INTO users (fullname, email, password, role) 
                VALUES ('$fullname', '$email', '$hashed_password', '$role')";

        if ($conn->query($sql) === TRUE) {
    $message = "✅ Registration successful! You can now <a href='login.php'>login</a>.";
} else {
    $message = "❌ This email is already registered. Please use another one.";
}

    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(rgba(240,244,248,0.0), rgba(217,226,236,0.0)),
                        url('images/Ashesi_Admissions_Banner_2.jpg') no-repeat center center fixed;
            background-size: cover;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            background: rgba(255,255,255,0.95);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        h2 {
            text-align: center;
            color: #0d6efd;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        label {
            font-weight: bold;
        }
        input, select {
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }
        button {
            background-color: #0d6efd;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0b5ed7;
        }
        .message {
            margin-top: 15px;
            font-weight: bold;
            text-align: center;
        }
        .message a {
            color: #0d6efd;
            text-decoration: none;
        }
        .message a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>User Registration</h2>
        <form method="POST">
            <label>Full Name:</label>
            <input type="text" name="fullname" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Role:</label>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="student">Student</option>
                <option value="faculty">Faculty</option>
            </select>

            <button type="submit">Register</button>
        </form>

        <div class="message"><?= $message ?></div>
        <p style="text-align:center; margin-top:10px;">
            Already have an account? <a href="login.php">Login here</a>
        </p>
    </div>
</body>
</html>
