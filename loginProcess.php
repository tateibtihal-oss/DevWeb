<?php
session_start();
include 'config_conn.php';

if(isset($_POST['save'])){
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    $stmt = $mysqli->prepare("SELECT * FROM register WHERE Email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if($row && password_verify($pass, $row['Password'])){
        $_SESSION["ID"] = $row['id'];
        $_SESSION["Email"] = $row['Email'];
        $_SESSION["First_Name"] = $row['First_Name'];
        $_SESSION["Last_Name"] = $row['Last_Name'];
        header("Location: index.php");
        exit();
    } else {
        header("Location: login.php?err=1");
        exit();
    }
}
?>