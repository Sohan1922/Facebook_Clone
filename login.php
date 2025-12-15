<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Sohan Saidy Badhon">
    <meta name="description" content="My Friend System">
    <meta name="keywords" content="HTML, CSS, PHP, Friends">
    <title>Log in</title>
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background-image: url('login.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;
        }
    </style>
 
</head>

<!-- Navigation bar -->
<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="signup.php">Sign up</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="about.php">About</a></li>
    </ul>
</nav>

<body>

    <!-- Login Container -->
    <div class="login-container">
        <h2>Log In </h2>
        <form action="login.php" method="POST">
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" value="<?= @$_POST['email'] ?>" required><br>

            <label for="password">Password:</label><br>
            <input type="password" id="password" name="password" required><br><br>
            
            <div class="button-container">       
                <input type="submit" value="Login">
                <input type="reset" value="Clear"><br><br>
            </div>
            <div class="register">
                 <p>Don't have an account yet ? <a href="signup.php">Register</a></p>
            </div>

        </form>
        <a href="index.php">Return to Home</a>
    </div>

    <!-- PHP code for handling Login -->
    <?php
        session_start();  // Start the session at the beginning

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            require_once("settings.php");  // Includes database connection settings

            // Create database connection
            $conn = new mysqli($host, $user, $pswd, $dbnm);

            // Check database connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Sanitize input to prevent SQL injection
            $email = $conn->real_escape_string($_POST['email']);
            $password = $conn->real_escape_string($_POST['password']);

            // Prepare and execute query
            $query = "SELECT * FROM friends WHERE friend_email='$email'";
            $result = $conn->query($query);
            
            // Check result and handle login
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                if ($password == $row['password']) {  // Direct comparison, no hashing
                    $_SESSION['status'] = "Logged in";
                    $_SESSION['email'] = $email;
                    $_SESSION['profile_name'] = $row['profile_name'];  // Assuming profile_name is a column in your friends table
                    header("Location: friendlist.php");  // Redirect to friendlist.php
                    exit();
                } else {
                    echo "<div class='error-message'>Incorrect password.</div>";
                }
            } else {
                echo "<div class='error-message'>Email does not exist.</div>";
            }

            // Close database connection
            $conn->close();
        }
    ?>

</body>

</html>

