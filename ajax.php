<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "account";

$conn = new mysqli($servername, $username, $password, $dbname);


if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT u.username, f.movie_id, f.actor_id, f.director_id FROM favorites f INNER JOIN users u ON f.user_id = u.id WHERE u.username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $_SESSION['username']); 
$stmt->execute();
$result = $stmt->get_result();

$userData = array();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $userData['username'] = $row['username'];
        $userData['favorite_movies'][] = $row['movie_id'];
        $userData['favorite_actors'][] = $row['actor_id'];
        $userData['favorite_directors'][] = $row['director_id'];
    }
}

$stmt->close();
$conn->close();

header('Content-Type: application/json');
echo json_encode($userData);
?>
