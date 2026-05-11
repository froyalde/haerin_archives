<?php
$conn = new mysqli("localhost", "root", "", "haerin_archive");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>