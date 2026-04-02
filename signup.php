<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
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

        .btn-transparent {
            background-color: transparent;
            border-color: transparent;
            color: inherit;
        }

        .btn-transparent:focus {
            outline: none;
            box-shadow: none;
        }

        .btn-transparent:hover {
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
        $email = $_POST['email'] ?? '';
        $pass = $_POST['password'] ?? '';
        $confirmPass = $_POST['confirmPassword'] ?? '';
       
        if (strlen($user) > 20) {
            $errorMessage = "Username exceeds 20 characters.";
        } elseif (strlen($email) > 50 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorMessage = "Invalid email format or exceeds 50 characters.";
        } elseif ($pass !== $confirmPass) {
            $errorMessage = "Passwords do not match.";
        } else {
           
            $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);

            $sql = "INSERT INTO accounts (username, email, password) VALUES ('$user', '$email', '$hashedPassword')";

            if ($conn->query($sql) === TRUE) {
                session_start(); 
                $_SESSION['username'] = $user; 
                header("Location: profile.php");
                exit();
            } else {
                $errorMessage = "Error: " . $sql . "<br>" . $conn->error;
            }

            $conn->close();
        }
    }
    ?>
    <div class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-2">
                    <img src="logo.png" alt="Logo">
                </div>
                <div class="col-8 text-center">
                    <h1>Sign Up</h1>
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
                            <input type="text" class="form-control" id="username" name="username" placeholder="Enter your username (max 20 characters)" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email (max 50 characters)" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
                        </div>
                        <div class="form-group">
                            <label for="confirmPassword">Confirm Password</label>
                            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Confirm your password" required>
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
        document.getElementById('loginForm').addEventListener('submit', function(event) {
            var username = document.getElementById('username').value;
            var email = document.getElementById('email').value;
            var password = document.getElementById('password').value;
            var confirmPassword = document.getElementById('confirmPassword').value;
            var errorMessage = document.getElementById('errorMessage');

            errorMessage.textContent = ''; 

            if (username.length > 20) {
                errorMessage.textContent = "Username exceeds 20 characters.";
                event.preventDefault();
                return;
            }

            if (email.length > 50 || !isValidEmail(email)) {
                errorMessage.textContent = "Invalid email format or exceeds 50 characters.";
                event.preventDefault();
                return;
            }

            if (password !== confirmPassword) {
                errorMessage.textContent = "Passwords do not match.";
                event.preventDefault();
                return;
            }

            
        });

        function isValidEmail(email) {
            
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
    </script>
</body>
</html>
