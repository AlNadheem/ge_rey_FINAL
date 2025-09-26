<?php
session_start();

// Check if user is logged in and is an owner
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'owner') {
    header("Location: ../login.php");
    exit();
}

require_once('../auth/conn.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Update settings in the database
        $stmt = $db->prepare("UPDATE settings SET 
            business_name = ?,
            business_hours = ?,
            max_appointments = ?
            WHERE id = 1");
            
        $stmt->execute([
            $_POST['business_name'],
            $_POST['business_hours'],
            $_POST['max_appointments']
        ]);

        // Redirect back to dashboard with success message
        header("Location: dashboard.php?settings_updated=1");
        exit();
    } catch (PDOException $e) {
        // Redirect back with error message
        header("Location: dashboard.php?error=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    // If not POST request, redirect to dashboard
    header("Location: dashboard.php");
    exit();
}
?> 