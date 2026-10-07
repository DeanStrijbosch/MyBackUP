<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Introduction Backend & first PHP</title>
</head>

<body>

    <h1>Hello, World!</h1>

    <?php
    echo "<p>Welcome to PHP!</p>";
    ?>

    <?php 
    echo "<h1>Frontend or Backend?</h1>"; 
    echo "<p>1. Making a button move smoothly → Frontend</p>"; 
    echo "<p>2. Displaying a form on the screen → Frontend</p>"; 
    echo "<p>3. Storing data in a database → Backend</p>"; 
    echo "<p>4. Allowing a user to log in → Backend</p>"; 
    echo "<p>5. Creating a menu for a website → Frontend</p>"; 
    echo "<p>6. Retrieving data from a database → Backend</p>"; 
    echo "<p>7. Displaying an order on the screen → Frontend</p>"; 
    echo "<p>8. Processing a payment → Backend</p>";

    echo "<h2>Two Doubtful Cases</h2>"; 
    echo "<p><strong>Login:</strong> The form is frontend, but checking the password happens in the backend.</p>"; 
    echo "<p><strong>Order:</strong> Displaying the order is frontend, but storing and processing the order happens in the backend.</p>"; ?>

<img src="Images/profile picture Ter AA Graduation.jpg" alt="My profile picture"
style="position: absolute; top: 50px; right: 1000px; width: 150px; border-radius: 50%; object-fit: cover;">

<h1>My Profile</h1>

    <p>My name is Dean</p>

    <?php
    echo "<p>I am studying Software Engineering.</p>";
    echo "<p>My hobby is Judo.</p>";
    ?>

    <h2>About me</h2>

    <p>I am learning programming and PHP.</p>

    <?php
    echo "<p>My favourite sport is Judo.</p>";
    ?>

    <h2>My goals</h2>

    <ul>
        <li>Learn PHP</li>
        <li>Improve my programming skills</li>
        <li>Build websites</li>
    </ul>

    <h2>My Date</h2>

<?php
echo "<p>Today is..." . date("d-m-Y") . "</p>";
echo "<p>The current time is..." . date("H:i") . "</p>";
?>

    <p>This is normal HTML.</p>

</body>
</html>

<?php

echo "<h1>Welcome</h1>"; // This is a header
echo "<hr style=\"border: 1px solid black;\">"; // This is a horizontal rule
echo "<p>This is my first PHP page.</p>"; // This is a paragraph
echo "<p>I am learning PHP.</p>"; // This is another paragraph
echo "Hello PHP!"; // This is a simple echo statement
echo "<br>"; echo "</br>"; // This is a line break
echo "Dean"; // This is the name
echo "<br>"; echo "</br>"; // This is a line break
echo "Software Engineer (Two-Language)"; // This is the job title
echo "<br>"; echo "</br>"; // This is a line break
echo "ID.26SD.E"; // This is the ID
echo "<br>"; echo "</br>"; // This is a line break
echo "Judo"; // This is the hobby

echo "<h2>My favourite things</h2>";

echo "<ul>";
echo "<li>Judo</li>";
echo "<li>Chess</li>";
echo "<li>Read books</li>";
echo "<li>Football</li>";
echo "<li>MMA</li>";
echo "</ul>";

echo "<h3>My school day</h3>";

echo "<ul>";
echo "<li>09:00 - School begins</li>";
echo "<li>10:00 - Embedded Systems</li>";
echo "<li>10:30 - Break</li>";
echo "<li>10:45 - Projectwork</li>";
echo "<li>11:45 - English</li>";
echo "<li>12:45 - Break</li>";
echo "<li>13:15 - Maths</li>";
echo "<li>14:15 - School finished</li>";
echo "</ul>";