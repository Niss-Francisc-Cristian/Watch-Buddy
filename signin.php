<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url("background2.jpg");
            background-repeat: no-repeat;
            background-size: cover;
            padding-top: 100px;
            margin: 0;
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background-color: rgba(255, 255, 255, 0.8);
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
        }

        .btn-transparent {
            background-color: transparent;
            border-color: transparent;
            color: inherit;
        }

        .btn-transparent:focus,
        .btn-transparent.home-btn:focus {
            outline: none;
            box-shadow: none;
        }

        .btn-transparent:hover,
        .btn-transparent.home-btn:hover {
            background-color: gray; 
            border-color: gray; 
            color: white; 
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

        .login-form-container {
            margin-top: 50px;
            text-align: center;
        }

        .login-form {
            max-width: 400px;
            margin: 0 auto;
            background-color: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 10px;
        }

        .error-message {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <?php
    session_start();
    $servername = "localhost";
    $username = "root"; 
    $password = ""; 
    $dbname = "account"; 

    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $errorMessage = "";

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

        $user = $_POST['username'] ?? '';
        $pass = $_POST['password'] ?? '';

        if (empty($user) || empty($pass)) {
            $errorMessage = "Please fill in all fields.";
        } else {
            
            $sql = "SELECT * FROM accounts WHERE username = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $user);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
       
                $row = $result->fetch_assoc();
                if (password_verify($pass, $row['password'])) {
                 
                    $_SESSION['username'] = $user;
                    header("Location: profile.php");
                    exit();
                } else {
                   
                    $errorMessage = "Invalid username or password.";
                }
            } else {
             
                $errorMessage = "No account found with those credentials.";
            }

            $stmt->close();
        }
    }

    $conn->close();
    ?>
    <div class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-2">
                    <img src="logo.png" alt="Logo">
                </div>
                <div class="col-8 text-center">
                    <h1>Sign In</h1>
                </div>
                
            </div>
        </div>
    </div>
    <div class="container login-form-container">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="login-form">
                    <form id="loginForm" method="POST" action="">
                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username" required autofocus>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                        </div>
                        <button type="submit" class="btn btn-lg btn-block btn-confirm">Confirm</button>
                        <div id="errorMessage" class="error-message"><?php echo $errorMessage; ?></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        document.getElementById('profileBtn').addEventListener('click', function() {
            window.location.href = 'catalogue.php';
        });
    </script>
</body>
</html>
