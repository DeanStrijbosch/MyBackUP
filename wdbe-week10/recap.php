<?php

$name = "Dean";
$age = 20;
$height = 1.85;
$isActive = true;
$grades = [7, 8, 9];

// Check the data types
var_dump($name);
echo "<br>Is $name a string? " . (is_string($name) ? "Yes" : "No");

echo "<br>";
var_dump($age);
echo "<br>Is age an integer? " . (is_int($age) ? "Yes" : "No");

echo "<br>";
var_dump($height);
echo "<br>Is height a float? " . (is_float($height) ? "Yes" : "No");

echo "<br>";
var_dump($isActive);
echo "<br>Is isActive a boolean? " . (is_bool($isActive) ? "Yes" : "No");

echo "<br>";
var_dump($grades);
echo "<br>Is grades an array? " . (is_array($grades) ? "Yes" : "No");

echo "<hr>";

$a = 20;
$b = 5;

$sum = $a + $b;
$difference = $a - $b;
$product = $a * $b;
$quotient = $a / $b;
$remainder = $a % $b;

echo "The first value is: $a<br>";
echo "The second value is: $b<br><br>";
echo "Addition: $a + $b = $sum<br>";
echo "Subtraction: $a - $b = $difference<br>";
echo "Multiplication: $a * $b = $product<br>";
echo "Division: $a / $b = $quotient<br>";
echo "Modulo: $a % $b = $remainder<br>";

echo "<hr>";

$score = 85;

echo "Your score is: $score<br>";

if ($score >= 90) {
    echo "Outcome 1: Excellent! You passed with distinction.";
} elseif ($score >= 75) {
    echo "Outcome 2: Very good! You passed successfully.";
} elseif ($score >= 60) {
    echo "Outcome 3: Good job! You passed.";
} elseif ($score >= 50) {
    echo "Outcome 4: You passed, but there is room for improvement.";
} else {
    echo "Outcome 5: You did not pass. Please try again.";
}

echo "<hr>";

$hasStudentCard = true;
$hasPaidFee = true;
$canEnter = $hasStudentCard && $hasPaidFee;

echo "Example with &&:<br>";
echo "Student card: " . ($hasStudentCard ? "Yes" : "No") . "<br>";
echo "Paid fee: " . ($hasPaidFee ? "Yes" : "No") . "<br>";
echo "Can enter? " . ($canEnter ? "Yes" : "No") . "<br>";

echo "<hr>";

$isWeekend = false;
$isHoliday = true;
$hasFreeTime = $isWeekend || $isHoliday;

echo "Example with ||:<br>";
echo "Is it weekend? " . ($isWeekend ? "Yes" : "No") . "<br>";
echo "Is it a holiday? " . ($isHoliday ? "Yes" : "No") . "<br>";
echo "Has free time? " . ($hasFreeTime ? "Yes" : "No") . "<br>";

echo "<hr>";

$isLoggedIn = false;
$canAccessDashboard = !$isLoggedIn;

echo "Example with !:<br>";
echo "Is the user logged in? " . ($isLoggedIn ? "Yes" : "No") . "<br>";
echo "Can access dashboard? " . ($canAccessDashboard ? "Yes" : "No") . "<br>";

echo "<hr>";

function calculateDiscount($price, $percentage) {
    return $price - ($price * $percentage / 100);
}

function getFinalMessage($name, $score) {
    if ($score >= 90) {
        return "$name, excellent result!";
    } elseif ($score >= 70) {
        return "$name, good result!";
    } else {
        return "$name, you can still improve.";
    }
}

echo "Function example 1: " . calculateDiscount(85, 20) . "<br>";
echo "Function example 2: " . getFinalMessage("Dean", 85) . "<br>";

echo "<hr>";

$editorText = "  this is a sample text for a mini text editor  ";
$trimmedText = trim($editorText);
$upperText = strtoupper($trimmedText);
$lowerText = strtolower($trimmedText);
$lengthText = strlen($trimmedText);
$replacedText = str_replace("sample", "demo", $trimmedText);
$wordCount = str_word_count($trimmedText);
$substrText = substr($trimmedText, 0, 18);

echo "Mini text editor example:<br>";
echo "Original: " . $editorText . "<br>";
echo "trim(): " . $trimmedText . "<br>";
echo "strtoupper(): " . $upperText . "<br>";
echo "strtolower(): " . $lowerText . "<br>";
echo "strlen(): " . $lengthText . "<br>";
echo "str_replace(): " . $replacedText . "<br>";
echo "str_word_count(): " . $wordCount . "<br>";
echo "substr(): " . $substrText . "<br>";

echo "<hr>";

echo "<h3>Form example 1: GET method</h3>";
echo "<form method='get'>";
echo "  <label>Search:</label><br>";
echo "  <input type='text' name='query' value='PHP tutorial'><br><br>";
echo "  <input type='submit' value='Search'>";
echo "</form>";

echo "<h3>Form example 2: POST method</h3>";
echo "<form method='post'>";
echo "  <label>Username:</label><br>";
echo "  <input type='text' name='username'><br><br>";
echo "  <label>Password:</label><br>";
echo "  <input type='password' name='password'><br><br>";
echo "  <input type='submit' value='Login'>";
echo "</form>";

echo "<p>Use GET when you want to send data in the URL, such as a search query or filter. Use POST when you want to send sensitive or larger data, such as passwords, login details, or forms that change data on the server.</p>";

echo "<hr>";

echo "<h3>Numeric input validation form</h3>";
echo "<form method='post'>";
echo "  <label>Enter a number:</label><br>";
echo "  <input type='text' name='number'><br><br>";
echo "  <input type='submit' value='Check'>";
echo "</form>";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $number = $_POST["number"] ?? "";

    if ($number === "") {
        echo "Missing input: please enter a number.";
    } elseif (!is_numeric($number)) {
        echo "Invalid input: the value is not a valid number.";
    } else {
        echo "Valid input: " . $number . " is a number.";
    }
}

echo "<hr>";

require_once __DIR__ . "/functions.php";
include __DIR__ . "/page-part.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"] ?? "";
    $age = $_POST["age"] ?? "";

    if ($name === "") {
        echo "Missing name: please fill in your name.<br>";
    } elseif (!is_numeric($age) || $age === "") {
        echo "Invalid age: please enter a valid numeric age.<br>";
    } else {
        echo "Welcome, " . $name . ". You are " . $age . " years old.<br>";
        echo "The function result is: " . calculateTotal($age, 10) . "<br>";
    }
}

echo "<h3>Reusable form example</h3>";
echo "<form method='post'>";
echo "  <label>Name:</label><br>";
echo "  <input type='text' name='name'><br><br>";
echo "  <label>Age:</label><br>";
echo "  <input type='text' name='age'><br><br>";
echo "  <input type='submit' value='Submit'>";
echo "</form>";

echo "<p>We use require_once for functions because the file should be loaded once and the functions should be available everywhere. We use include for a page part such as a header or footer, and REQUEST_METHOD helps us check whether the form was submitted before processing it.</p>";

echo "<hr>";

echo "<h2>Mini Calculator and Converter</h2>";

echo "<form method='post'>";
echo "  <label>Choose a tool:</label><br>";
echo "  <select name='tool'>";
echo "    <option value='area'>Rectangle area</option>";
echo "    <option value='temp'>Celsius to Fahrenheit</option>";
echo "    <option value='km'>Kilometers to miles</option>";
echo "  </select><br><br>";
echo "  <label>Length:</label><br>";
echo "  <input type='text' name='length' placeholder='Enter length'><br><br>";
echo "  <label>Width:</label><br>";
echo "  <input type='text' name='width' placeholder='Enter width'><br><br>";
echo "  <label>Temperature in °C:</label><br>";
echo "  <input type='text' name='temperature' placeholder='Enter Celsius'><br><br>";
echo "  <label>Distance in km:</label><br>";
echo "  <input type='text' name='distance' placeholder='Enter kilometers'><br><br>";
echo "  <input type='submit' value='Calculate'>";
echo "</form>";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tool = $_POST["tool"] ?? "";
    $length = trim($_POST["length"] ?? "");
    $width = trim($_POST["width"] ?? "");
    $temperature = trim($_POST["temperature"] ?? "");
    $distance = trim($_POST["distance"] ?? "");

    if ($tool === "area") {
        if ($length === "" || $width === "") {
            echo "<p style='color:red;'>Missing input: please fill in both values.</p>";
        } elseif (!is_numeric($length) || !is_numeric($width)) {
            echo "<p style='color:red;'>Invalid input: both length and width must be numbers.</p>";
        } elseif ($length < 0 || $width < 0) {
            echo "<p style='color:red;'>Invalid input: values cannot be negative.</p>";
        } else {
            $area = calculateRectangleArea((float) $length, (float) $width);
            echo "<p style='color:green;'>The rectangle area is: " . $area . " square units.</p>";
        }
    } elseif ($tool === "temp") {
        if ($temperature === "") {
            echo "<p style='color:red;'>Missing input: please enter a temperature.</p>";
        } elseif (!is_numeric($temperature)) {
            echo "<p style='color:red;'>Invalid input: the temperature must be a number.</p>";
        } else {
            $fahrenheit = convertCelsiusToFahrenheit((float) $temperature);
            echo "<p style='color:green;'>The temperature in Fahrenheit is: " . $fahrenheit . "°F.</p>";
        }
    } elseif ($tool === "km") {
        if ($distance === "") {
            echo "<p style='color:red;'>Missing input: please enter a distance in kilometers.</p>";
        } elseif (!is_numeric($distance)) {
            echo "<p style='color:red;'>Invalid input: the distance must be a number.</p>";
        } elseif ($distance < 0) {
            echo "<p style='color:red;'>Invalid input: distance cannot be negative.</p>";
        } else {
            $miles = convertKilometersToMiles((float) $distance);
            echo "<p style='color:green;'>The distance in miles is: " . $miles . " miles.</p>";
        }
    } else {
        echo "<p style='color:red;'>Please choose a tool before calculating.</p>";
    }
}

echo "<p>Teacher or classmate change: add a second conversion such as kilometers to miles.</p>";

?>
