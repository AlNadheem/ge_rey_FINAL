<?php
session_start();
require_once('auth/conn.php');

function alert($message) {
    echo "<script>alert('$message');</script>";
}

function showAlertAndRedirect($message, $url) {
    echo "<script>
        alert('$message'); 
        setTimeout(function() {
            window.location.href = '$url';
        }, 0000); 
    </script>";
}

if(isset($_POST['submit'])) {
    $email = trim($_POST['email']);
    $pass = trim($_POST['password']);

    //PDO stuff instead of mysqli
    $sql = $db->prepare("SELECT * FROM users WHERE email = ?");
    $sql->execute([$email]);
    $user = $sql->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        if (password_verify($pass, $user['password'])) {
            // Store on session
            $_SESSION['user'] = [
                'id' => $user['id'],
                'name' => $user['full_name'],
                'email' => $user['email'],
                'role' => $user['role']
            ];

            //redirecting based on role on db for account
            if ($user['role'] === 'owner') {
                header("Location: owner/dashboard.php");
            } else {
                header("Location: index.php");
            }
            
        } else {
            alert("Invalid password!");
        }
    } else {
        alert("No account found with this email!");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        body {
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('photos/dog.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }   
        .registration-container {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #666;
        }
        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        a.submit-btn {
        display: inline-block; 
        text-decoration: none; 
        width: 100%;
        padding: 12px 0px;
        background-color: #690004;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 16px;
        text-align: center;
        transition: background-color 0.3s ease;
        }
        a.submit-btn:hover {
            background-color: #ffffff;
            color: #690004;
            border: 1px solid #690004;
        }
        .submit-btn {
            width: 100%;
            padding: 12px;
            background-color: #690004;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        .submit-btn:hover {
            background-color: #ffffff;
            color: #690004;
            border: 1px solid #690004;
        }
    </style>
</head>
<body>
    <div class="parallax"></div>

    <div class="registration-container">
        <h2>ACCOUNT LOGIN</h2>
        <form id="loginForm" method="POST">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" name="submit" class="submit-btn">Login</button> <br><br>
            <a href="registration.php" class="submit-btn">Don't have an account?</a>
        </form>
    </div>
</body>
</html>