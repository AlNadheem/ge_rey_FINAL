<?php
    session_start();
    require_once('auth/conn.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>

   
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
        .message{
            margin: 5rem;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 5rem;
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
    </style>
</head>
<body>
    <?php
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

        if(isset($_POST['submit'])){
            if($_POST['password'] === $_POST['confirmPassword']){
                $fullName = $_POST['name'];
                $email = $_POST['email'];
                $password = $_POST['password'];
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT); 
                $role = 'user'; 

                $sql = "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)";
                $stmt = $db->prepare($sql);
                $result = $stmt->execute([$fullName, $email, $hashedPassword, $role]);

                if($result){
                    showAlertAndRedirect('Successfully created account! Redirecting to login page.', 'login.php');
                } else {
                    alert("Error! Couldn't create account. Please try again.");
                }
            } else {
                alert("Error! Passwords do not match."); 
            }
        } 
    ?>

    <div class="registration-container">
        <h2>Create an Account</h2>
        <form id="registrationForm" method="POST">
            <div class="form-group">
                <label for="fullName">Full Name</label>
                <input type="text" name="name" pattern="[A-Za-z ]*" title="Letters only" minlength="3" maxlength="50" required>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" minlength="5" maxlength="50" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" minlength="6" maxlength="50" required>
            </div>
            <div class="form-group">
                <label for="confirmPassword">Confirm Password</label>
                <input type="password" id="confirmPassword" name="confirmPassword" minlength="6" maxlength="50" required>
            </div>
            <button type="submit" name="submit" class="submit-btn">Register</button> <br><br>
            <a href="login.php" class="submit-btn">Already have an account?</a>
        </form>
    </div>

</body>
</html>
