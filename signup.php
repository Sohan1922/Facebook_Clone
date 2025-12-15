<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta Tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Sohan Saidy Badhon">
    <meta name="description" content="My Friend System">
    <meta name="keywords" content="HTML, CSS, PHP, Friends">
    <title>Sign up</title>
    <!-- Stylesheet Link -->
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-image: url('signup.jpeg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="signup.php">Sign up</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="about.php">About</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="signup-main">
        <!-- Signup Form -->
        <form action="signup.php" method="POST">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?= @$_POST['email'] ?>" required /><br>

            <label for="profile-name">Profile Name:</label>
            <input type="text" id="profile-name" name="profile_name" value="<?= @$_POST['profile_name'] ?>" required /><br>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required /><br>

            <label for="confirm-password">Confirm Password:</label>
            <input type="password" id="confirm-password" name="confirm_password" required /><br>

            <input type="submit" value="Register" />
            <input type="reset" value="Clear" />
        </form>
        <a href="index.php">Return to Home</a>
    </main>

    <!-- PHP Code -->
    <?php
        // Check if the form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Include database connection settings
            require_once("settings.php");
            // Create a new connection
            $conn = new mysqli($host, $user, $pswd, $dbnm);

            // Check the connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Escape user inputs for security
            $email = $conn->real_escape_string($_POST['email']);
            $profile_name = $conn->real_escape_string($_POST['profile_name']);
            $password = $conn->real_escape_string($_POST['password']);
            $confirm_password = $conn->real_escape_string($_POST['confirm_password']);

            // Initialize validation variable and error message
            $valid = true;
            $error_message = "";

            // Validate email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $valid = false;
                $error_message .= "Invalid email format. ";
            }

            // Validate profile name
            if (!preg_match("/^[a-zA-Z ]*$/", $profile_name)) {
                $valid = false;
                $error_message .= "Only letters allowed in profile name. ";
            }

            // Validate password and confirm password
            if (!preg_match("/^(?=.*[a-zA-Z])(?=.*\d)[A-Za-z\d]{8,}$/", $password) || $password !== $confirm_password) {
                $valid = false;
                $error_message .= "Passwords must match, contain at least one letter, one number, and be at least 8 characters long. ";
            }

            // Check if email already exists
            $email_check_query = "SELECT * FROM friends WHERE friend_email='$email'";
            $email_check_result = $conn->query($email_check_query);
            if ($email_check_result->num_rows > 0) {
                $valid = false;
                $error_message .= "Email already exists. ";
            }

            // If all validations are passed, insert data into the database
            if ($valid) {
                $date = date("Y-m-d");
                $stmt = $conn->prepare("INSERT INTO friends (friend_email, password, profile_name, date_started, num_of_friends) VALUES (?, ?, ?, ?, 0)");
                $stmt->bind_param("ssss", $email, $password, $profile_name, $date);  // No hashing here

                if ($stmt->execute()) {
                    $_SESSION['status'] = "Logged in";
                    $_SESSION['email'] = $email;
                    // Redirect to the home page
                    header("Location: index.php");
                    exit();
                } else {
                    echo "Error: " . $stmt->error;
                }
                $stmt->close();
            } else {
                echo "<div class='error-message'>$error_message</div>";
            }

            // Close connection
            $conn->close();
        }
    ?>
</body>

</html>
