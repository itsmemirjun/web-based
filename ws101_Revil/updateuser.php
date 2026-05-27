<?php
// Include config file
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $firstname = trim($_POST["first_name"]);
    $lastname = trim($_POST["last_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $username = trim($_POST["username"]);
    
    // Check which columns exist in the 'users' table
    $columns_result = mysqli_query($link, "SHOW COLUMNS FROM users");
    $columns = array();
    while($col = mysqli_fetch_assoc($columns_result)){
        $columns[] = $col['Field'];
    }

    $fname_col = in_array('firstname', $columns) ? 'firstname' : 'first_name';
    $lname_col = in_array('lastname', $columns) ? 'lastname' : 'last_name';
    $phone_col = in_array('contactno', $columns) ? 'contactno' : 'phone';

    if(!empty($_POST["password"])){
        $password = sha1($_POST["password"]);
        $sql = "UPDATE users SET $fname_col=?, $lname_col=?, email=?, $phone_col=?, username=?, password=? WHERE id=?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "ssssssi", $firstname, $lastname, $email, $phone, $username, $password, $id);
        }
    } else {
        $sql = "UPDATE users SET $fname_col=?, $lname_col=?, email=?, $phone_col=?, username=? WHERE id=?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "sssssi", $firstname, $lastname, $email, $phone, $username, $id);
        }
    }

    if(isset($stmt) && mysqli_stmt_execute($stmt)){
        header("location: records.php");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($link);
    }
    if(isset($stmt)) mysqli_stmt_close($stmt);
}
mysqli_close($link);
?>