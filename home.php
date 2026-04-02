<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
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

        .announcement-section {
            margin-top: 50px;
        }

        .announcement-form {
            margin-bottom: 20px;
        }

        .announcement {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #ffffff;
            border-radius: 5px;
        }

        .announcement p {
            margin: 5px 0;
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
                    <h1>Home Page</h1>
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
                session_start();
                if (isset($_SESSION['username'])) {
                    $username = $_SESSION['username'];
                    echo "<h1>Welcome, $username!</h1>";
                } else {
                }
                ?>
            </div>
        </div>
    </div>
    <div class="container announcement-section">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h2>Post Announcement</h2>
                <form id="announcementForm" class="announcement-form">
                    <div class="form-group">
                        <label for="announcement">Announcement:</label>
                        <textarea class="form-control" id="announcement" name="announcement" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Post</button>
                </form>
            </div>
        </div>
    </div>
    <div class="container announcement-section">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h2>Announcements</h2>
                <div id="announcements">
                    <?php
                    $mysqli = new mysqli("localhost", "root", "", "account");
                    if ($mysqli->connect_error) {
                        die("Connection failed: " . $mysqli->connect_error);
                    }

                    $result = $mysqli->query("SELECT username, announcement, created_at FROM announcements ORDER BY created_at DESC");

                    if ($result) {
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<div class='announcement'>";
                                echo "<p><strong><a href='profile.php?username=" . urlencode($row["username"]) . "'>" . htmlspecialchars($row["username"]) . "</a></strong> - " . htmlspecialchars($row["created_at"]) . "</p>";
                                echo "<p>" . htmlspecialchars($row["announcement"]) . "</p>";
                                echo "</div>";
                            }
                        } else {
                            echo "No announcements yet.";
                        }
                    } else {
                        echo "Error: " . $mysqli->error;
                    }

                    $mysqli->close();
                    ?>
                </div>
            </div>
        </div>
    </div>
   
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#announcementForm').submit(function(e) {
                e.preventDefault(); 
                var formData = $(this).serialize(); 
                $.ajax({
                    type: 'POST',
                    url: 'post_announcement.php', 
                    data: formData, 
                    success: function(response) {
                        $('#announcements').load(location.href + ' #announcements');
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>
</body>
</html>
