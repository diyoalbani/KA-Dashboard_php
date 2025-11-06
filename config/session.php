<?php
session_start();

// Check if seller is loged in 
function isLoggedin() {
    return isset($_SESSION['seller_id']);
}

// Rediret if not Loggged in 
function requireLogin() {
    if(!isLoggedin()) {
        header("Location: login.php");
        exit();
    }
}

// Get current seller ID
function getCurrentSellerId() {
    return $_SESSION['seller_id'] ?? null;
}

// Logout
function logout() {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>