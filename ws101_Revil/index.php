<?php
ob_start();
session_start();
if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
    header("location: dashboard.php");
    exit;
}
require_once "config.php";
$username = $password = "";
$username_err = $password_err = $login_err = "";
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username_input = $_POST["username"];
    $username_trimmed = trim($username_input);
    if(empty($username_trimmed)){ $username_err = "Username is required."; } else { $username = $username_trimmed; }
    $password_input = $_POST["password"];
    if(empty($password_input)){ $password_err = "Password is required."; } else { $password = $password_input; }
    if(empty($username_err) && empty($password_err)){
        $sql = "SELECT id, username, password FROM users WHERE username = ? OR email = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "ss", $param_login, $param_login);
            $param_login = $username;
            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);
                if(mysqli_stmt_num_rows($stmt) == 1){
                    mysqli_stmt_bind_result($stmt, $id, $username, $hashed_password);
                    if(mysqli_stmt_fetch($stmt)){
                        if(sha1($password) == $hashed_password){
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username;
                            header("location: dashboard.php");
                        } else { $login_err = "Invalid username or password."; }
                    }
                } else { $login_err = "Invalid username or password."; }
            } else { echo "Something went wrong."; }
            mysqli_stmt_close($stmt);
        }
    }
    mysqli_close($link);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>REVIL Parfumerie | Sign In</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div style="text-align:center; margin-bottom:24px;">
                <span style="font-size:64px;">♛ YMIR</span>
                <p style="color:var(--text-secondary); font-size:11px; letter-spacing:3px;">PERFUME DEPUIS </p>
            </div>
            
            <h2>WELCOME TO YMIR</h2>
            <p class="subtitle">Sign in to your fragrance atelier account</p>

            <?php if(!empty($login_err)): ?>
                <div class="alert-error">⚠️ <?php echo $login_err; ?></div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                <div class="form-group">
                    <label>Username or Email</label>
                    <input type="text" name="username" required value="<?php echo $username; ?>">
                    <?php if(!empty($username_err)): ?><div class="alert-error" style="margin-top:5px;"><?php echo $username_err; ?></div><?php endif; ?>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" id="loginPass" required>
                    <?php if(!empty($password_err)): ?><div class="alert-error" style="margin-top:5px;"><?php echo $password_err; ?></div><?php endif; ?>
                </div>
                <button type="submit" class="btn-primary">Sign In</button>
            </form>

            <div class="auth-footer">
                New to ymir? <a href="register.php">Create an account</a>
            </div>
        </div>
    </div>
</body>
</html>