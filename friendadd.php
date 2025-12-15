<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Meta tags -->
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Sohan Saidy Badhon">
    <meta name="description" content="My Friend System - Add Friend">
    <meta name="keywords" content="HTML, CSS, PHP, Add Friends">
    <title>Add a Friend</title>
    <link rel="stylesheet" href="style.css">

    <!-- Additional styles specific to this page -->
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }

        .pagination {
            margin-top: 15px;
            text-align: center;
        }

        .pagination a {
            margin: 0 5px;
            text-decoration: none;
            background-color: #4267b2;
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
        }
    </style>
</head>

<body>

<!-- Navigation bar -->
<nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="signup.php">Sign Up</a></li>
        <li><a href="login.php">Log In</a></li>
        <li><a href="about.php">About</a></li>
    </ul>
</nav>

<div class="add-friends-container">
    <h1>Add Friends</h1>

    <?php
    // Initialize session and database connection
    session_start();
    include_once("settings.php");

    // Establish the database connection
    $conn = new mysqli($host, $user, $pswd, $dbnm);
    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // Check if user is authenticated
    if (!isset($_SESSION['email'])) {
        header('Location: login.php');
        exit();
    }

    // Retrieve user email from session
    $email = $_SESSION['email'];
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 5;
    $offset = ($page - 1) * $limit;

    
    // Process friend request form submission
if (isset($_POST['add_friend_email'])) {
    $new_friend_email = $_POST['add_friend_email'];

    // SQL to insert friend relationship
    $stmt = $conn->prepare(
        "INSERT INTO myfriends (friend_id1, friend_id2)
         SELECT f1.friend_id, f2.friend_id 
         FROM friends f1, friends f2 
         WHERE f1.friend_email = ? AND f2.friend_email = ?"
    );
    $stmt->bind_param("ss", $email, $new_friend_email);
    $stmt->execute();
    $stmt->close();

    // Update the number of friends for both users
    $update_friend_count = "UPDATE friends SET num_of_friends = num_of_friends + 1 WHERE friend_email = ? OR friend_email = ?";
    $stmt = $conn->prepare($update_friend_count);
    $stmt->bind_param("ss", $email, $new_friend_email);
    $stmt->execute();
    $stmt->close();

    // Query to fetch friend's profile name
    $stmt = $conn->prepare("SELECT profile_name FROM friends WHERE friend_email = ?");
    $stmt->bind_param("s", $new_friend_email);
    $stmt->execute();
    $stmt->bind_result($profile_name);

    // Display feedback message
    if ($stmt->fetch()) {
        echo "<p>You have successfully sent a friend request to " . htmlspecialchars($profile_name) . ".</p>";
    } else {
        echo "<p>Your friend request has been sent successfully.</p>";
    }
    $stmt->close();
}



    // Calculate total number of potential friends
    $count_query = "
    SELECT COUNT(*) AS total
    FROM friends f1
    LEFT JOIN myfriends mf1 ON f1.friend_id = mf1.friend_id1 OR f1.friend_id = mf1.friend_id2
    LEFT JOIN friends f2 ON f2.friend_email = ?
    WHERE f1.friend_email != ? AND
          (mf1.friend_id1 IS NULL OR mf1.friend_id2 IS NULL OR 
          (mf1.friend_id1 != f2.friend_id AND mf1.friend_id2 != f2.friend_id))
    ";

    $stmt = $conn->prepare($count_query);
    $stmt->bind_param("ss", $email, $email);
    $stmt->execute();
    $stmt->bind_result($total);
    $stmt->fetch();
    $stmt->close();

    // Retrieve potential friends and their mutual friend counts
    $query = "
    SELECT
        f1.profile_name,
        f1.friend_email,
        (
            SELECT COUNT(*) 
            FROM myfriends mf
            WHERE 
                (mf.friend_id1 = f1.friend_id OR mf.friend_id2 = f1.friend_id)
            AND 
                (mf.friend_id1 IN (SELECT friend_id2 FROM myfriends WHERE friend_id1 = f2.friend_id)
                OR 
                mf.friend_id2 IN (SELECT friend_id2 FROM myfriends WHERE friend_id1 = f2.friend_id))
        ) AS mutual_friend_count
    FROM 
        friends f1
    JOIN
        friends f2
    ON
        f2.friend_email = ?
    LEFT JOIN
        myfriends mf1
    ON
        (f1.friend_id = mf1.friend_id1 AND f2.friend_id = mf1.friend_id2)
    OR
        (f1.friend_id = mf1.friend_id2 AND f2.friend_id = mf1.friend_id1)
    WHERE 
        f1.friend_email != ?
    AND 
        mf1.friend_id1 IS NULL
    ORDER BY 
        f1.profile_name
    LIMIT ?, ?
    ";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssii", $email, $email, $offset, $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    // Display potential friends in a table
    if ($result) {
        echo "<table>";
        echo "<tr><th>Profile Name</th><th>Mutual Friends</th><th>Action</th></tr>";
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['profile_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['mutual_friend_count']) . "</td>";
            echo "<td>";
            echo "<form method='post' action=''>";
            echo "<input type='hidden' name='add_friend_email' value='" . htmlspecialchars($row['friend_email']) . "'>";
            echo "<input type='submit' value='Add Friend'>";
            echo "</form>";
            echo "</td>";
            echo "</tr>";
        }
        echo "</table>";

        // Display pagination controls
        echo '<div class="pagination">';
        if ($page > 1) {
            echo '<a href="' . htmlspecialchars($_SERVER['PHP_SELF']) . '?page=' . ($page - 1) . '">Previous</a>';
        }
        if ($offset + $limit < $total) {
            echo '<a href="' . htmlspecialchars($_SERVER['PHP_SELF']) . '?page=' . ($page + 1) . '">Next</a>';
        }
        echo '</div>';

    } else {
        echo "Error fetching data: " . $conn->error;
    }
    $conn->close();
    ?>

    <a href="friendlist.php">View Friends List</a>
    <a href="logout.php">Log Out</a>
</div>
</body>
</html>
