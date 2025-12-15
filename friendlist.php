<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Fahmida Eshamoni">
    <meta name="description" content="My Friend System">
    <meta name="keywords" content="HTML, CSS, PHP, Friends">
    <title>About Page</title>
    <link rel="stylesheet" href="style.css">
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
<div class="friend-list-container">
    <h1>My Friend System</h1>
    <h2>
        <?php
        session_start();
        echo $_SESSION['profile_name'];
        ?>'s Friend List Page
    </h2>

    <?php
        // Check session variables
        if (!isset($_SESSION['profile_name']) || !isset($_SESSION['email'])) {
            echo "Session variables are not set. Please log in.";
            exit;  // Stop further execution of the script
        }

        // Include database settings
        require_once("settings.php");  

        // Create a new database connection
        $conn = new mysqli($host, $user, $pswd, $dbnm);
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Sanitize email
        $email = $conn->real_escape_string($_SESSION['email']);  

        // Check if the unfriend button was clicked
        if (isset($_POST['unfriend'])) {
            // Sanitize friend_id
            $friend_id = $conn->real_escape_string($_POST['friend_id']);  

            // Build and execute the delete query
            $delete_sql = "
                DELETE FROM myfriends WHERE 
                (friend_id1 = (SELECT friend_id FROM friends WHERE friend_email = '$email') AND friend_id2 = $friend_id) OR
                (friend_id1 = $friend_id AND friend_id2 = (SELECT friend_id FROM friends WHERE friend_email = '$email'))
            ";
            $conn->query($delete_sql);
        }

        // Build and execute the select query
        $sql_query = "
            SELECT f1.profile_name, f1.friend_id
            FROM friends f1
            JOIN myfriends m ON (f1.friend_id = m.friend_id1 OR f1.friend_id = m.friend_id2)
            JOIN friends f2 ON (f2.friend_id = m.friend_id1 OR f2.friend_id = m.friend_id2)
            WHERE (f2.friend_email = '$email' AND f1.friend_id != f2.friend_id)
            ORDER BY f1.profile_name ASC
        ";

        $total_friends = 0;  // Initialize a counter for total number of friends

        $result = $conn->query($sql_query);
        if ($conn->error) {
            echo "SQL Error: " . $conn->error;
        } else {
            echo "<table>";
            echo "<tr><th>Profile Name</th><th>Action</th></tr>";
            while ($row = $result->fetch_assoc()) {
                $total_friends++;  // Increment the counter for each friend found
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['profile_name']) . "</td>";
                echo "<td>";
                echo "<form method='post' action=''>";
                echo "<input type='hidden' name='friend_id' value='" . htmlspecialchars($row['friend_id']) . "'>";
                echo "<input type='submit' name='unfriend' value='Unfriend'>";
                echo "</form>";
                echo "</td>";
                echo "</tr>";
            }
            echo "</table>";
        }

        echo "<p>Total number of friends: $total_friends</p>";  // Display total number of friends

        $conn->close();
    ?>

    <a href="friendadd.php" class="button">Add Friends</a>
    <a href="logout.php" class="button">Log out</a>
</div>
</body>
</html>
