<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
require_once "config.php";

// Add PHPMailer
require_once 'phpmailer/Exception.php';
require_once 'phpmailer/PHPMailer.php';
require_once 'phpmailer/SMTP.php';

$first_name = $last_name = $email = $phone = $username = $password = $confirm_password = "";
$first_name_err = $last_name_err = $email_err = $phone_err = $username_err = $password_err = $confirm_password_err = "";
$success_msg = "";
$error_msg = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    
    $first_name = trim($_POST["first_name"]);
    $last_name = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);
    $confirm_password = trim($_POST["confirm_password"]);
    
    // Validation
    if(empty($first_name)) $first_name_err = "First name required.";
    if(empty($last_name)) $last_name_err = "Last name required.";
    if(empty($email)) $email_err = "Email required.";
    if(empty($phone)) $phone_err = "Phone required.";
    if(empty($username)) $username_err = "Username required.";
    if(empty($password)) $password_err = "Password required.";
    if(empty($confirm_password)) $confirm_password_err = "Confirm password required.";
    if($password != $confirm_password) $confirm_password_err = "Passwords don't match.";
    
    // Check if email already exists
    if(empty($email_err)){
        $check_sql = "SELECT id FROM users WHERE email = ?";
        if($check_stmt = mysqli_prepare($link, $check_sql)){
            mysqli_stmt_bind_param($check_stmt, "s", $email);
            mysqli_stmt_execute($check_stmt);
            mysqli_stmt_store_result($check_stmt);
            if(mysqli_stmt_num_rows($check_stmt) > 0){
                $email_err = "Email already exists. Please use a different email.";
            }
            mysqli_stmt_close($check_stmt);
        }
    }
    
    // Check if username already exists
    if(empty($username_err)){
        $check_sql = "SELECT id FROM users WHERE username = ?";
        if($check_stmt = mysqli_prepare($link, $check_sql)){
            mysqli_stmt_bind_param($check_stmt, "s", $username);
            mysqli_stmt_execute($check_stmt);
            mysqli_stmt_store_result($check_stmt);
            if(mysqli_stmt_num_rows($check_stmt) > 0){
                $username_err = "Username already exists. Please choose a different username.";
            }
            mysqli_stmt_close($check_stmt);
        }
    }
    
    if(empty($first_name_err) && empty($last_name_err) && empty($email_err) && empty($phone_err) && empty($username_err) && empty($password_err) && empty($confirm_password_err)){
        
        $hashed_password = sha1($password);
        $sql = "INSERT INTO users (firstname, lastname, email, contactno, username, password, middlename, address) 
                VALUES (?, ?, ?, ?, ?, ?, '', '')";
        
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "ssssss", $first_name, $last_name, $email, $phone, $username, $hashed_password);
            
            if(mysqli_stmt_execute($stmt)){
                $user_id = mysqli_insert_id($link);
                
                // ========== SEND WELCOME EMAIL ==========
                $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                try {
                    // Server settings
                    $mail->SMTPDebug = 0;
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'revilmirjun@gmail.com';
                    $mail->Password   = 'nrkp egit yyej dekt'; // Your App Password
                    $mail->SMTPSecure = 'ssl';
                    $mail->Port       = 465;

                    $mail->SMTPOptions = array(
                        'ssl' => array(
                            'verify_peer' => false,
                            'verify_peer_name' => false,
                            'allow_self_signed' => true
                        )
                    );

                    // Recipients
                    $mail->setFrom('revilmirjun@gmail.com', 'YMIR PERFUME');
                    $mail->addAddress($email, $first_name);

                    // Content
                    $login_url = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/index.php";
                    
                    $mail->isHTML(true);
                    $mail->Subject = 'Welcome to YMIR Perfume - Account Created';
                    $mail->Body    = "
                        <div style='font-family: Georgia, serif; max-width: 500px; margin: 0 auto; padding: 20px; border: 1px solid #cc0000; border-radius: 10px;'>
                            <h2 style='color: #cc0000; text-align: center;'>YMIR PERFUME</h2>
                            <p style='text-align: center; font-size: 12px; color: #666;'>Luxury Fragrance Atelier</p>
                            <hr style='border-color: #cc0000;'>
                            <p>Dear <strong>$first_name $last_name</strong>,</p>
                            <p>Welcome to YMIR Perfume! Your account has been successfully created.</p>
                            <h3 style='color: #cc0000;'>LOGIN DETAILS:</h3>
                            <ul>
                                <li><strong>Member ID:</strong> $user_id</li>
                                <li><strong>Username:</strong> $username</li>
                                <li><strong>Password:</strong> $password</li>
                            </ul>
                            <p>You can log in here: <a href='$login_url' style='color: #cc0000;'>$login_url</a></p>
                            <br>
                            <p>Best regards,<br><strong>YMIR Perfume Team</strong></p>
                            <hr style='border-color: #cc0000;'>
                            <p style='font-size: 11px; color: #999; text-align: center;'>This is an automated message. Please do not reply.</p>
                        </div>
                    ";
                    $mail->AltBody = "Welcome to YMIR Perfume!\n\nLogin Details:\nMember ID: $user_id\nUsername: $username\nPassword: $password\n\nLogin at: $login_url";

                    $mail->send();
                    $success_msg = "Registration successful! A welcome email has been sent. Redirecting to login...";
                } catch (Exception $e) {
                    error_log('Registration email error: ' . $e->getMessage());
                    $success_msg = "Registration successful! Redirecting to login... (Email notification could not be sent)";
                }
                // ========== END EMAIL ==========
                
                echo "<script>setTimeout(function(){ window.location.href = 'index.php'; }, 3000);</script>";
            } else {
                $error_msg = "Registration failed: " . mysqli_error($link);
            }
            mysqli_stmt_close($stmt);
        } else {
            $error_msg = "Error preparing statement: " . mysqli_error($link);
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
    <title>♛ YMIR Perfume | Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card">
            <div style="text-align:center; margin-bottom:24px;">
                <span style="font-size:64px;">♛ YMIR</span>
                <p style="color:var(--text-secondary); font-size:11px; letter-spacing:3px;">PERFUME DEPUIS</p>
            </div>
            
            <h2>Create Account</h2>
            <p class="subtitle">Join the Ymir fragrance atelier</p>

            <?php if(!empty($success_msg)): ?>
                <div class="alert-success">✅ <?php echo $success_msg; ?></div>
            <?php endif; ?>
            
            <?php if(!empty($error_msg)): ?>
                <div class="alert-error">⚠️ <?php echo $error_msg; ?></div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" required value="<?php echo htmlspecialchars($first_name); ?>">
                        <?php if($first_name_err) echo '<div class="alert-error" style="margin-top:4px; font-size:12px;">⚠️ '.$first_name_err.'</div>'; ?>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" required value="<?php echo htmlspecialchars($last_name); ?>">
                        <?php if($last_name_err) echo '<div class="alert-error" style="margin-top:4px; font-size:12px;">⚠️ '.$last_name_err.'</div>'; ?>
                    </div>
                </div>
                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" required value="<?php echo htmlspecialchars($email); ?>">
                    <?php if($email_err) echo '<div class="alert-error" style="margin-top:4px; font-size:12px;">⚠️ '.$email_err.'</div>'; ?>
                </div>
                <div class="form-group">
                    <label>Phone *</label>
                    <input type="tel" name="phone" required value="<?php echo htmlspecialchars($phone); ?>">
                    <?php if($phone_err) echo '<div class="alert-error" style="margin-top:4px; font-size:12px;">⚠️ '.$phone_err.'</div>'; ?>
                </div>
                <div class="form-group">
                    <label>Username *</label>
                    <input type="text" name="username" required value="<?php echo htmlspecialchars($username); ?>">
                    <?php if($username_err) echo '<div class="alert-error" style="margin-top:4px; font-size:12px;">⚠️ '.$username_err.'</div>'; ?>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:15px;">
                    <div class="form-group">
                        <label>Password *</label>
                        <input type="password" name="password" required>
                        <?php if($password_err) echo '<div class="alert-error" style="margin-top:4px; font-size:12px;">⚠️ '.$password_err.'</div>'; ?>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password *</label>
                        <input type="password" name="confirm_password" required>
                        <?php if($confirm_password_err) echo '<div class="alert-error" style="margin-top:4px; font-size:12px;">⚠️ '.$confirm_password_err.'</div>'; ?>
                    </div>
                </div>
                <button type="submit" class="btn-primary">Create Account</button>
            </form>

            <div class="auth-footer">
                Already a member? <a href="index.php">Sign in</a>
            </div>
        </div>
    </div>
</body>
</html>