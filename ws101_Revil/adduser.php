<?php
// Include config file
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = trim($_POST["first_name"]);
    $lastname = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if(empty($firstname) || empty($lastname) || empty($email) || empty($username) || empty($password)) {
        echo "Please fill in all required fields!";
    } else {
        // FIRST: Check if email already exists
        $check_sql = "SELECT id FROM users WHERE email = ?";
        if($check_stmt = mysqli_prepare($link, $check_sql)){
            mysqli_stmt_bind_param($check_stmt, "s", $email);
            mysqli_stmt_execute($check_stmt);
            mysqli_stmt_store_result($check_stmt);
            
            if(mysqli_stmt_num_rows($check_stmt) > 0){
                echo "Error: Email address already exists in the system!";
                mysqli_stmt_close($check_stmt);
                mysqli_close($link);
                exit();
            }
            mysqli_stmt_close($check_stmt);
        }
        
        // SECOND: Check if username already exists
        $check_sql = "SELECT id FROM users WHERE username = ?";
        if($check_stmt = mysqli_prepare($link, $check_sql)){
            mysqli_stmt_bind_param($check_stmt, "s", $username);
            mysqli_stmt_execute($check_stmt);
            mysqli_stmt_store_result($check_stmt);
            
            if(mysqli_stmt_num_rows($check_stmt) > 0){
                echo "Error: Username already exists in the system!";
                mysqli_stmt_close($check_stmt);
                mysqli_close($link);
                exit();
            }
            mysqli_stmt_close($check_stmt);
        }
        
        // Check which columns exist in the 'users' table
        $columns_result = mysqli_query($link, "SHOW COLUMNS FROM users");
        $columns = array();
        while($col = mysqli_fetch_assoc($columns_result)){
            $columns[] = $col['Field'];
        }

        $field_map = array();
        
        // Map fields based on availability
        if(in_array('firstname', $columns)) $field_map['firstname'] = $firstname;
        elseif(in_array('first_name', $columns)) $field_map['first_name'] = $firstname;

        if(in_array('lastname', $columns)) $field_map['lastname'] = $lastname;
        elseif(in_array('last_name', $columns)) $field_map['last_name'] = $lastname;

        if(in_array('contactno', $columns)) $field_map['contactno'] = $phone;
        elseif(in_array('phone', $columns)) $field_map['phone'] = $phone;

        $field_map['email'] = $email;
        $field_map['username'] = $username;
        $field_map['password'] = sha1($password);

        $col_names = implode(", ", array_keys($field_map));
        $placeholders = implode(", ", array_fill(0, count($field_map), "?"));
        
        $sql = "INSERT INTO users ($col_names) VALUES ($placeholders)";
        
        if($stmt = mysqli_prepare($link, $sql)){
            $val_params = array_values($field_map);
            $types = str_repeat("s", count($val_params));
            
            $bind_names = array($stmt, $types);
            for ($i=0; $i<count($val_params); $i++) {
                $bind_name = 'bind' . $i;
                $$bind_name = $val_params[$i];
                $bind_names[] = &$$bind_name;
            }
            call_user_func_array('mysqli_stmt_bind_param', $bind_names);
            
            // Attempt to execute the prepared statement
            if(mysqli_stmt_execute($stmt)){
                // Send welcome email
                require_once 'phpmailer/Exception.php';
                require_once 'phpmailer/PHPMailer.php';
                require_once 'phpmailer/SMTP.php';

                $mail = new PHPMailer\PHPMailer\PHPMailer(true);
                try {
                    // Server settings
                    $mail->SMTPDebug = 0; 
                    $mail->isSMTP();
                    $mail->Host       = 'smtp.gmail.com';
                    $mail->SMTPAuth   = true;
                    $mail->Username   = 'revilmirjun@gmail.com';
                    $mail->Password   = 'nrkpegityyejdekt';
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
                    $mail->setFrom('revilmirjun@gmail.com', 'YMIR Perfume');
                    $mail->addAddress($email, $firstname);

                    // Content
                    $user_id = mysqli_insert_id($link);
                    $login_url = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/index.php";
                    
                    $mail->isHTML(true);
                    $mail->Subject = 'Welcome to ♛ YMIR Perfume - Account Created';
                    $mail->Body    = "Dear $firstname,<br><br>" .
                                     "An account has been created for you at YMIR Perfume.<br><br>" .
                                     "<strong>LOGIN DETAILS:</strong><br>" .
                                     "Member ID: $user_id<br>" .
                                     "Username: $username<br>" .
                                     "Password: " . htmlspecialchars($password) . "<br><br>" .
                                     "You can log in here: <a href='$login_url'>$login_url</a><br><br>" .
                                     "Best regards,<br>YMIR'S Team";

                    $mail->send();
                } catch (\Exception $e) {   
                    // Log SMTP error to PHP error log for debugging
                    error_log('PHPMailer Error (adduser): ' . $e->getMessage());
                }

                header("location: records.php");
                exit();
            } else {
                echo "ERROR: Could not execute query: $sql. " . mysqli_error($link);
            }
            mysqli_stmt_close($stmt);
        }
    }
}
mysqli_close($link);
?>