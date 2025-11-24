<?php
include('db_connect.php');
session_start();

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $message = "❌ Please fill in all fields.";
    } else {
        $sql = "SELECT * FROM users WHERE email='$email'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['fullname'] = $user['fullname'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] == 'student') {
                    header("Location: student_dashboard.php");
                } else {
                    header("Location: faculty_dashboard.php");
                }
                exit();
            } else {
                $message = "❌ Incorrect password.";
            }
        } else {
            $message = "❌ No account found with this email.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            background: url('images/Ashesi-campus.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            width: 400px;
            background-color: white; /* solid white box */
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        }

        .login-box h2 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 25px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        input {
            padding: 12px;
            font-size: 16px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            padding: 12px;
            font-size: 16px;
            border-radius: 6px;
            border: none;
            background-color: #0d6efd;
            color: white;
            cursor: pointer;
        }

        button:hover {
            background-color: #0b5ed7;
        }

        .message {
            text-align: center;
            color: red;
            font-weight: bold;
            margin-top: 10px;
        }

        p {
            text-align: center;
            margin-top: 12px;
        }

        p a {
            color: #0d6efd;
            text-decoration: none;
        }

        p a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <div class="message"><?= $message ?></div>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>
