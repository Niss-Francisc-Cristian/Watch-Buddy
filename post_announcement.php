<?php

$mysqli = new mysqli("localhost", "root", "", "account");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}


session_start(); 
if (isset($_SESSION['username']) && isset($_POST['announcement'])) {
    $username = $_SESSION['username'];
    $announcement = $_POST['announcement'];

    $stmt = $mysqli->prepare("INSERT INTO announcements (username, announcement) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $announcement);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "Announcement posted successfully.";
    } else {
        echo "Error posting announcement: " . $mysqli->error;
    }
    
    $stmt->close();
} else {
    echo "Error: Missing username or announcement.";
}

$mysqli->close();
?>
