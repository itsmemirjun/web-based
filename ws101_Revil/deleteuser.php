<?php
// Include config file
require_once "config.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "DELETE FROM users WHERE id = $id";
    if (mysqli_query($link, $sql) === true) {
        header("location: records.php");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($link);
    }
}
mysqli_close($link);
?>