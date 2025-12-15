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

    
    <!-- Embedded styles for the body background image -->
    <style>
        body {
            background-image: url('about.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center center;
        }
    </style>

</head>

<body>

<!-- Navigation bar -->
    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="signup.php">Sign up</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="about.php">About</a></li>
        </ul>
    </nav>

<div class="container">
    
    <h2>Task Completion</h2>
    <ul>
        <li><strong>What tasks have you not attempted or not completed?</strong>
            <ul>
                <li>All tasks have been attempted and completed.</li>
            </ul>
        </li>
        <li><strong>What special features have you done, or attempted, in creating the site that we should know about?</strong>
            <ul>
                <li>Implemented a mutual friends count feature in the 'Add Friends' page to enhance user experience.</li>
                <li>Utilized pagination to manage the display of users in a manageable way on the 'Add Friends' page.</li>
                
            </ul>
        </li>
        <li><strong>Which parts did you have trouble with?</strong>
            <ul>
                <li>Initially had some trouble with the mutual friends count logic, but managed to work through it.</li>
            </ul>
        </li>
        <li><strong>What would you like to do better next time?</strong>
            <ul>
                <li>Would like to implement a more intuitive user interface and possibly add a search functionality to ease the process of finding and adding friends.</li>
            </ul>
        </li>
        <li><strong>What additional features did you add to the assignment? (if any)</strong>
            <ul>
                <li>Added a message display feature  "You have successfully sent a friend request to that person's name" everytime you send a friend request to someone . </li>
                </ul>
        </li>
       <li><strong>A screen shot of a discussion response that answered someone's thread in the unit's discussion board for Assignment 2?</strong>
            <ul>
                <li>I did not participate in the discussion board.I read the discussions but felt unsure about my understanding of the topic and was hesitant to participate for fear of being incorrect. </li>
                </ul>
        </li>
    </ul>

    <h2>Page Links</h2>
    <ul>
        <li><a href="friendlist.php">Friend List</a></li>
        <li><a href="friendadd.php">Add Friends</a></li>
        <li><a href="index.php">Home Page</a></li>
    </ul>
</div>
</body>
</html>
