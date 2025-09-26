<?php
session_start();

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

if (!isset($_SESSION['user'])) {
    echo "<script>alert('You must be logged in to book an appointment.'); window.location.href = 'login.php';</script>";
    exit();
}

$servername = "localhost";     
$username   = "root"; 
$password   = "";                
$dbname     = "geallian_rey";

$conn = new mysqli($servername, $username, $password, $dbname);

//db conn ensuring
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$fullname = trim($_POST['u_fullname']);
$phone    = trim($_POST['u_phone']);
$breed    = trim($_POST['u_breed']);
$service  = trim($_POST['u_service']);
$date     = trim($_POST['u_date']);
$time     = trim($_POST['u_time']);

// dapat may snswer sa required fields
if (empty($fullname) || empty($phone) || empty($breed) || empty($service) || empty($date) || empty($time)) {
    die("All fields are required.");
}

// chcecking if time slot is already taken
$checkStmt = $conn->prepare("SELECT id FROM registration WHERE u_date = ? AND u_time = ?");
$checkStmt->bind_param("ss", $date, $time);
$checkStmt->execute();
$result = $checkStmt->get_result();

if ($result->num_rows > 0) {
    echo "Sorry, this time slot on $date at $time is already booked. Please choose another.";
} else {
    $stmt = $conn->prepare("INSERT INTO registration (u_fullname, u_phone, u_breed, u_service, u_date, u_time) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $fullname, $phone, $breed, $service, $date, $time);

    if ($stmt->execute()) {
        showAlertAndRedirect( "✅ Your appointment has been successfully booked for $date at $time!", "index.php");
    } else {
        alert ("❌ Error: " . $stmt->error);
    }
    $stmt->close();
}

$checkStmt->close();
$conn->close();
?>