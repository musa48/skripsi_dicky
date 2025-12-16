<?php
session_start();

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    
    header("Location: pages/dashboard.php");
    exit;
} else {
    
    header("Location: pages/login.php");
    exit;
}

?>