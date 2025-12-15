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
    <title>My Friend System</title>
    <link rel="stylesheet" href="style.css">
    <!-- Embedded styles for the body background image -->
    <style>
        body {
            background-image: url('index.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;
        }
    </style>
</head>

<body>

<nav>
    <!-- Navigation bar -->
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="signup.php">Sign up</a></li>
        <li><a href="login.php">Login</a></li>
        <li><a href="about.php">About</a></li>
    </ul>
</nav>

<header>
    <h1>My Friend System</h1>
</header>

<div class="content-box">

    <section>
        <p><strong>Name:</strong> Sohan Saidy Badhon</p>
        <p><strong>Student ID:</strong> 103802982</p>
        <p><strong>Email:</strong> 103802982@student.swin.edu.com</p><br>
    </section>

    <section>
        <p><strong>I declare that this assignment is my individual work. I have not worked collaboratively nor have I copied from any other student's work or from any other source.</strong></p>
    </section>

    <section>
        <?php
            // Include database connection settings
            require_once("settings.php");

            // Create connection and select database
            $conn = new mysqli($host, $user, $pswd, $dbnm);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Create the 'friends' table if it doesn't exist
            $table1Query = "
            CREATE TABLE IF NOT EXISTS friends (
                friend_id INT AUTO_INCREMENT PRIMARY KEY,
                friend_email VARCHAR(50) NOT NULL UNIQUE,
                password VARCHAR(20) NOT NULL,
                profile_name VARCHAR(30) NOT NULL,
                date_started DATE NOT NULL,
                num_of_friends INT UNSIGNED DEFAULT 0
            )";

            // Create the 'myfriends' table if it doesn't exist
            $table2Query = "
            CREATE TABLE IF NOT EXISTS myfriends (
                friend_id1 INT NOT NULL,
                friend_id2 INT NOT NULL CHECK (friend_id1 <> friend_id2),
                PRIMARY KEY (friend_id1, friend_id2),
                FOREIGN KEY (friend_id1) REFERENCES friends(friend_id),
                FOREIGN KEY (friend_id2) REFERENCES friends(friend_id)
            )";

            // Execute table creation for 'friends'
            if ($conn->query($table1Query) === FALSE) {
                echo "<p>Error creating table 'friends': " . $conn->error . "</p>";
            }

            // Execute table creation for 'myfriends'
            if ($conn->query($table2Query) === FALSE) {
                echo "<p>Error creating table 'myfriends': " . $conn->error . "</p>";
            }

            // Check if the 'friends' table is already populated
            $result = $conn->query("SELECT COUNT(*) AS count FROM friends");
            if ($result === FALSE) {
                echo "<p>Error querying 'friends' table: " . $conn->error . "</p>";
            }

            $row = $result->fetch_assoc();
            if ($row['count'] == 0) {
                // Populate the 'friends' table
                $populateFriends = "
                INSERT INTO friends (friend_email, password, profile_name, date_started, num_of_friends)
                VALUES 
                ('emma.jones@gmail.com', 'emma2023', 'Emma Jones', '2024-10-10', 5),
                ('liam.smith@gmail.com', 'liam1234', 'Liam Smith', '2024-10-09', 6),
                ('olivia.williams@gmail.com', 'olivia123', 'Olivia Williams', '2024-10-08', 7),
                ('noah.brown@gmail.com', 'noahpass', 'Noah Brown', '2024-10-07', 5),
                ('amelia.johnson@gmail.com', 'amelia567', 'Amelia Johnson', '2024-10-06', 8),
                ('james.martin@gmail.com', 'james432', 'James Martin', '2024-10-05', 4),
                ('isabella.thomas@gmail.com', 'isa4567', 'Isabella Thomas', '2024-10-04', 3),
                ('ethan.moore@gmail.com', 'ethan789', 'Ethan Moore', '2024-10-03', 2),
                ('mia.jackson@gmail.com', 'mia7890', 'Mia Jackson', '2024-10-02', 3),
                ('lucas.lee@gmail.com', 'lucas101', 'Lucas Lee', '2024-10-01', 3)
                ";

                // Execute data insertion for 'friends'
                $executePopulate1 = $conn->query($populateFriends);
                if (!$executePopulate1) {
                    echo "<p>Error populating 'friends' table: " . $conn->error . "</p>";
                }

                // Populate the 'myfriends' table
                $populateMyFriends = "
                INSERT INTO myfriends (friend_id1, friend_id2)
                VALUES 
                    (1, 2), (1, 3),
                    (2, 3), (2, 4),
                    (3, 4), (3, 5),
                    (4, 5), (4, 6),
                    (5, 6), (1, 4),
                    (1, 5), (1, 6),
                    (2, 5), (2, 6),
                    (3, 6), (7, 8),
                    (7, 9), (7, 10),
                    (8, 9), (8, 10),
                    (9, 10)
                ";

                // Execute data insertion for 'myfriends'
                $executePopulate2 = $conn->query($populateMyFriends);
                if (!$executePopulate2) {
                    echo "<p>Error populating 'myfriends' table: " . $conn->error . "</p>";
                }

                if ($executePopulate1 && $executePopulate2) {
                    echo "<p>Tables populated successfully.</p>";
                }
            } else {
                echo "<p>Tables already populated.</p>";
            }

            // Close the connection
            $conn->close();
        ?>
    </section>

</div>

</body>

</html>
