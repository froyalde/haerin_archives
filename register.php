<?php
include 'db.php';

if(isset($_POST['register'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

    if($conn->query($sql)) {
        header("Location: index.php");
    } else {
        header("Location: index.php?error=exists");
    }
}
?>