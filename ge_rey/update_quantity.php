<?php
session_start();

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    $productIndex = intval(substr($action, -1)); 
    $operation = substr($action, 0, -1); 

    $key = 'q' . $productIndex;

    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = 0;
    }

    if ($operation === 'plus') {
        $_SESSION[$key]++;
    } elseif ($operation === 'minus' && $_SESSION[$key] > 0) {
        $_SESSION[$key]--;
    }

    echo $_SESSION[$key]; 
}
?>
