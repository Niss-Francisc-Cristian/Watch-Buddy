<?php
session_start();

if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit();
}

$username = $_SESSION['username'];
$movieId = $_POST['movie_id'];
$movieTitle = $_POST['movie_title'];

$apiKey = "b34d341884f8c6c30ba7a4b12e2a7514";
$movieDetailsUrl = "https://api.themoviedb.org/3/movie/{$movieId}?api_key={$apiKey}";
$response = file_get_contents($movieDetailsUrl);
$movieDetails = json_decode($response, true);

if ($movieDetails && isset($movieDetails['poster_path'])) {

    $posterPath = "https://image.tmdb.org/t/p/w500/{$movieDetails['poster_path']}";
    
    $servername = "localhost";
    $dbusername = "root";
    $dbpassword = "";
    $dbname = "account";

    $conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

    if ($conn->connect_error) {
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit();
    }

    $sql = "INSERT INTO favorites (username, movie_id, movie_title, movie_poster) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siss", $username, $movieId, $movieTitle, $posterPath);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Movie added to favorites']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to add movie to favorites']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to fetch movie details']);
}
?>
