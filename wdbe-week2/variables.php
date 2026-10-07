<?php
$firstName = "Dean";
$prefix = "";
$lastName = "Strijbosch";
$fullName = $firstName . " " . $prefix . " " . $lastName;
$name = $fullName;
$age = 20;
$class = "ID.26SD.E";
$color = "yellow";
$averageScore = 7.4;
$isStudent = true;
$middleName = null;
$hp = 100;
$attack = 25;
$defense = 15;
$level = 3;
$weapon = "Sword";
$movieTitle = "The Godfather";
$releaseYear = 1972;
$director = "Francis Ford Coppola";
$genre = "crime drama";
$mainCharacter = "Michael Corleone";
$setting = "New York City";
$movieRating = 9.2;
$productName = "Qware mouse";
$price = 12.81;
$stock = 25;
$isAvailable = true;

$greeting = "Hello, my name is $name and I am $age years old.";
$sum = 5 + 10;

echo "<h1>My variables</h1>";
echo "<p><strong>Name:</strong> " . $firstName . "</p>";
echo "<p><strong>Full name:</strong> " . $fullName . "</p>";
echo "<p><strong>Greeting:</strong> " . $greeting . "</p>";
echo "<p>My name is $fullName. I am $age years old, I study in class $class and my favourite color is $color.</p>";

echo "<h2>Datatypes</h2>";
//string is Greeting
echo "<p><strong>Greeting:</strong> ";
var_dump($greeting);
echo "</p>";
//integer is Sum
echo "<p><strong>Sum:</strong> ";
var_dump($sum);
echo "</p>";
//float is Average Score
echo "<p><strong>Average Score:</strong> ";
var_dump($averageScore);
echo "</p>";
//boolean is Student
echo "<p><strong>Student:</strong> ";
var_dump($isStudent);
echo "</p>";
//null is Middle Name
echo "<p><strong>Middle Name:</strong> ";
var_dump($middleName);
echo "</p>";

echo "<h2>Character Card</h2>";
echo "<p><strong>HP:</strong> $hp</p>";
echo "<p><strong>Attack:</strong> $attack</p>";
echo "<p><strong>Defense:</strong> $defense</p>";
echo "<p><strong>Level:</strong> $level</p>";
echo "<p><strong>Weapon:</strong> $weapon</p>";

echo "<h2>Film description</h2>";
echo "<p>The film is called $movieTitle.</p>";
echo "<p>The film was released in $releaseYear and directed by $director.</p>";
echo "<p>$movieTitle is a $genre about the Corleone crime family.</p>";
echo "<p>The main character is $mainCharacter, who becomes involved in the family business.</p>";
echo "<p>The story takes place mainly in $setting.</p>";
echo "<p>I give this film a rating of $movieRating out of 10 because it has a powerful story.</p>";

echo "<h2>Product</h2>";
echo "<p><strong>Productnaam:</strong> $productName string(" . strlen($productName) . ")</p>";
echo "<p><strong>Price:</strong> &euro;" . number_format($price, 2, ",", ".") . " float($price)</p>";
echo "<p><strong>Stock:</strong> $stock int($stock)</p>";
echo "<p><strong>Available:</strong> " . ($isAvailable ? "true" : "false") . " bool(" . ($isAvailable ? "true" : "false") . ")</p>";


echo "<h2>Score</h2>";
// The score variable first gets the value 10.
$score = 10;
echo "<p>The first score is $score.</p>";

// The same variable then gets a new value: 25.
$score = 25;
echo "<p>The new score is $score.</p>";

echo "<h2>Datatype predictions</h2>";
$testText = "PHP";
$testNumber = 42;
$testDecimal = 3.14;
$testBoolean = false;
$testEmpty = null;
$testNegative = -10;
$testCalculation = 5 + 5;
$testArray = ["red", "blue"];

echo "<pre>";
// Expected datatype: string.
var_dump($testText);
// Expected datatype: integer (int).
var_dump($testNumber);
// Expected datatype: float.
var_dump($testDecimal);
// Expected datatype: boolean (bool).
var_dump($testBoolean);
// Expected datatype: NULL.
var_dump($testEmpty);
// Expected datatype: integer (int), because it is a whole number.
var_dump($testNegative);
// Expected datatype: integer (int), because the calculation results in a whole number.
var_dump($testCalculation);
// Expected datatype: array.
var_dump($testArray);
echo "</pre>";

// Red Dead Redemption 2 object
$gameTitle = "Red Dead Redemption 2";
$mainCharacterName = "Arthur Morgan";
$gameDeveloper = "Rockstar Games";
$gameGenre = "Action-adventure";
$gameReleaseYear = 2018;
$gameLengthHours = 60;
$gameRating = 9.7;
$gamePrice = 29.99;
$hasOnlineMode = true;
$maximumPlayers = 32;
$gamePlatforms = ["PlayStation 4","Playstation 5", "Xbox One", "PC"];
$gameWorld = "The American frontier";

echo "<h2>RDR2 Game Object</h2>";
echo "<p><strong>Title:</strong> $gameTitle</p>";
echo "<p><strong>Main character:</strong> $mainCharacterName</p>";
echo "<p><strong>Developer:</strong> $gameDeveloper</p>";
echo "<p><strong>Genre:</strong> $gameGenre</p>";
echo "<p><strong>Release year:</strong> $gameReleaseYear</p>";
echo "<p><strong>Game length:</strong> $gameLengthHours hours</p>";
echo "<p><strong>Rating:</strong> $gameRating out of 10</p>";
echo "<p><strong>Price:</strong> &euro;" . number_format($gamePrice, 2, ",", ".") . "</p>";
echo "<p><strong>Online mode:</strong> " . ($hasOnlineMode ? "Yes" : "No") . "</p>";
echo "<p><strong>Maximum players:</strong> $maximumPlayers</p>";
echo "<p><strong>Platforms:</strong> " . implode(", ", $gamePlatforms) . "</p>";
echo "<p><strong>Game world:</strong> $gameWorld</p>";






