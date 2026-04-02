<?php
session_start(); 
$mysqli = new mysqli("localhost", "root", "", "account");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

if (isset($_GET['username'])) {
    $username = $_GET['username'];
} else if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];
} else {
    die("No user specified.");
}

$stmt = $mysqli->prepare("SELECT username FROM accounts WHERE username = ?");
if (!$stmt) {
    die("Prepare failed: " . $mysqli->error);
}
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->bind_result($username);
    $stmt->fetch();
} else {
    die("User not found.");
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #6E6362;
            padding-top: 100px;
            margin: 0;
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background-color: #394053;
            color: white;
            padding: 10px 20px;
            z-index: 1000;
        }

        .header img {
            width: 100px;
            height: auto;
        }

        .header h1 {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }

        .btn-home {
            margin-right: 10px;
            background-color: transparent;
            border-color: transparent;
            color: white;
        }

        .btn-transparent {
            background-color: transparent;
            border-color: transparent;
            color: white;
        }

        .btn-transparent:focus,
        .btn-transparent.home-btn:focus {
            outline: none;
            box-shadow: none;
        }

        .btn-transparent:hover,
        .btn-transparent.home-btn:hover {
            background-color: #4E4A59;
            border-color: #4E4A59; 
        }

        .btn-confirm {
            background-color: black;
            border-color: black;
            color: white;
        }

        .btn-confirm:hover {
            background-color: black;
            border-color: black;
            color: white;
        }

        .profile-info {
            margin-top: 50px;
            text-align: center;
        }

        .profile-info h2 {
            margin-bottom: 20px;
        }

        .favorite-section {
            margin-top: 50px;
            text-align: center;
        }

        .favorite-section h3 {
            margin-bottom: 20px;
        }

        .favorite-item {
            margin-bottom: 30px;
        }

        .favorite-item img {
            width: 200px;
            height: auto;
        }

        .favorite-item p {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-2">
                    <img src="logo.png" alt="Logo">
                </div>
                <div class="col-6 text-center">
                   
                </div>
                <div class="col-4 text-right">
                    <a href="home.php" class="btn btn-primary btn-transparent btn-home">Home</a>
                    <a href="profile.php" class="btn btn-secondary btn-transparent">Profile</a>
                    <a href="catalogue.php" class="btn btn-secondary btn-transparent">Catalogue</a>
                    <a href="logout.php" class="btn btn-secondary btn-transparent">Logout</a>
                </div>
            </div>
        </div>
    </div>
    <div class="container profile-info">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <?php
                echo "<h1>Welcome to " . htmlspecialchars($username) . "'s Profile" . "!</h1>";
                ?>
            </div>
        </div>
    </div>
    <div class="container favorite-section">
        <div class="row">
            <div class="col-md-12">
                <h3>Favorite Movies</h3>
                <div class="row">
                <?php
                $stmt = $mysqli->prepare("SELECT movie_id, movie_title, movie_poster FROM favorites WHERE username = ?");
                if (!$stmt) {
                    die("Prepare failed: " . $mysqli->error);
                }
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();

               while ($row = $result->fetch_assoc()) {
                    echo '<div class="col-md-3 favorite-item">';
                    echo '<a href="catalogue.php?movie_id=' . htmlspecialchars($row["movie_id"]) . '">';
                    echo '<img src="' . htmlspecialchars($row["movie_poster"]) . '" alt="' . htmlspecialchars($row["movie_title"]) . '">';
                    echo '</a>';
                    echo '<p>' . htmlspecialchars($row["movie_title"]) . '</p>';
                    if (isset($_SESSION['username']) && $_SESSION['username'] === $username) {
                        echo '<form action="remove_favorite.php" method="POST">';
                        echo '<input type="hidden" name="movie_id" value="' . htmlspecialchars($row["movie_id"]) . '">';
                        echo '<button type="submit" class="btn btn-danger">Remove</button>';
                        echo '</form>';
                    }
                    echo '</div>';
                }
                $stmt->close();
                ?>
                </div>
            </div>
        </div>
    </div>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>
