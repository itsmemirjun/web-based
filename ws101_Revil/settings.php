<?php
session_start();
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true){
    header("location: index.php");
    exit;
}
require_once "config.php";

$success_msg = "";
$error_msg = "";

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["change_password"])){
    $current_password = $_POST["current_password"];
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];
    $user_id = $_SESSION["id"];
    
    $sql = "SELECT password FROM users WHERE id = ?";
    if($stmt = mysqli_prepare($link, $sql)){
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $hashed_password);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);
        
        if(sha1($current_password) == $hashed_password){
            if(strlen($new_password) < 6){
                $error_msg = "Password must be at least 6 characters.";
            } elseif($new_password != $confirm_password){
                $error_msg = "Passwords do not match.";
            } else {
                $new_hashed = sha1($new_password);
                $update_sql = "UPDATE users SET password = ? WHERE id = ?";
                if($update_stmt = mysqli_prepare($link, $update_sql)){
                    mysqli_stmt_bind_param($update_stmt, "si", $new_hashed, $user_id);
                    if(mysqli_stmt_execute($update_stmt)){
                        $success_msg = "Password changed successfully!";
                    } else {
                        $error_msg = "Something went wrong.";
                    }
                    mysqli_stmt_close($update_stmt);
                }
            }
        } else {
            $error_msg = "Current password is incorrect.";
        }
    }
}

$user_id = $_SESSION["id"];
$sql = "SELECT username, email FROM users WHERE id = ?";
$current_username = "";
$current_email = "";
if($stmt = mysqli_prepare($link, $sql)){
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $current_username, $current_email);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
}
mysqli_close($link);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REVIL Perfume | Settings</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
    
    <!-- SIDEBAR NAVIGATION -->
    <div class="sidebar" id="sidebar">
        <div class="logo-area">
            <span class="logo-icon crown-icon">♛ YMIR</span>
            <span class="logo-text">PERFUME</span>
        </div>
        
        <div class="nav-menu">
            <a href="dashboard.php" class="nav-item">
                <span class="nav-icon">📊</span>
                <span>Dashboard</span>
            </a>
            <a href="records.php" class="nav-item">
                <span class="nav-icon">👥</span>
                <span>Subscriber</span>
            </a>
            <a href="analytics.php" class="nav-item">
                <span class="nav-icon">📈</span>
                <span>Insights</span>
            </a>
            <a href="settings.php" class="nav-item active">
                <span class="nav-icon">⚙️</span>
                <span>Settings</span>
            </a>
        </div>
        
        <div class="user-menu">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION["username"], 0, 1)); ?></div>
            <div class="user-info">
                <div class="user-name"><?php echo htmlspecialchars($_SESSION["username"]); ?></div>
                <div class="user-email"><?php echo htmlspecialchars($current_email); ?></div>
            </div>
            <a href="logout.php" class="logout-btn">
                <span>🚪</span>
                <span>Logout</span>
            </a>
        </div>
    </div>

    <div class="main-container">
        <div class="page-header">
           <h1 style="color: white;">Atelier Settings</h1>
            <p>Manage your fragrance atelier account preferences and security.</p>
        </div>

        <!-- Profile Summary Card -->
        <div class="stats-wrapper" style="margin-bottom: 24px;">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-title">Account Holder</div>
                   <div class="stat-number" style="font-size:20px; color:white;">
    <?php echo htmlspecialchars($current_username); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Email Address</div>
                    <div class="stat-number" style="font-size:20px; color:white;">
    <?php echo htmlspecialchars($current_email); ?></div>
                </div>
                <div class="stat-card">
                    <div class="stat-title">Member Since</div>
                    <div class="stat-number"