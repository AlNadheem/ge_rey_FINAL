<?php
require_once('../auth/conn.php');

try {
    // Start transaction
    $db->beginTransaction();

    // Get yesterday's date
    $yesterday = date('Y-m-d', strtotime('-1 day'));

    // Move old appointments to history
    $stmt = $db->prepare("
        INSERT INTO appointment_history 
        SELECT *, CURRENT_TIMESTAMP as archived_date 
        FROM registration 
        WHERE u_date < ?
    ");
    $stmt->execute([$yesterday]);

    // Delete the moved appointments from registration
    $stmt = $db->prepare("
        DELETE FROM registration 
        WHERE u_date < ?
    ");
    $stmt->execute([$yesterday]);

    // Commit transaction
    $db->commit();
    
    echo "Successfully archived old appointments.";
} catch (PDOException $e) {
    // Rollback transaction on error
    $db->rollBack();
    echo "Error: " . $e->getMessage();
}
?> 