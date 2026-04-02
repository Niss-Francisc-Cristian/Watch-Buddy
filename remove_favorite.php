<?php
session_start(); 
if (!isset($_SESSION['username'])) {
    
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['movie_id'])) {
    $username = $_SESSION['username'];
    $movie_id = $_POST['movie_id'];

    $mysqli = new mysqli("localhost", "root", "", "account");

    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }

    if ($stmt = $mysqli->prepare("DELETE FROM favorites WHERE username = ? AND movie_id = ?")) {
        $stmt->bind_param("si", $username, $movie_id);
        $stmt->execute();
        $stmt->close();
    }

    $mysqli->close();

    header("Location: profile.php");
    exit();
} else {
    header("Location: profile.php");
    exit();
}
?>
