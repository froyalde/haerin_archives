<?php
session_start();
include 'db.php';

if(isset($_POST['message'])) {
    $username = $_SESSION['username'];
    $message = $_POST['message'];
    $desc = $_POST['description'];
    $color = $_POST['color'];
    $imagePath = "";

    // Image Upload Logic
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $fileName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $fileName;
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
            $imagePath = $fileName;
        }
    }

    $sql = "INSERT INTO messages (username, message, description, color, image_path)
            VALUES ('$username', '$message', '$desc', '$color', '$imagePath')";

    $conn->query($sql);
    // Dahil sa hidden_frame, hindi ito magre-redirect ng buong page
}
?>