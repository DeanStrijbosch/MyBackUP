<?php

$string1 = "HELLO";
$string2 = "this is a test string";
$string3 = "Css is a style sheet language";

echo strlen($string1) . "<br>";
echo strlen($string2) . "<br>";
echo strlen($string3) . "<br>";
// add spaces to the string
$text = " Hello World ";

echo strtoupper($text) . "<br>";
echo strtolower($text) . "<br>";

// With <pre> shows all spaces exact that they are shown in the browser
echo "<pre>";

// Output with spaces on the sides
echo $text . "<br>";

// Output with trim (spaces at the beginning and end removed)
echo trim($text);

echo "</pre>";

$sentence = "PHP is a wonderful language!";

// 1. First part: Start at index 0, take 8 characters ("PHP is a")
$part1 = substr($sentence, 0, 8);

// 2. Middle part: Start at index 9, take 9 characters ("wonderful")
$part2 = substr($sentence, 9, 9);

// 3. Last part: Start 10 characters from the end (-10) ("language!")
$part3 = substr($sentence, -10);

// Display results
echo "Part 1: " . $part1 . "<br>"; // Output: PHP is a
echo "Part 2: " . $part2 . "<br>"; // Output: wonderful
echo "Part 3: " . $part3 . "<br>"; // Output: language!

$sentence = "PHP is a wonderful language!";

// 1. Search for a word that EXISTS
$searchWord1 = "wonderful";
$position1 = strpos($sentence, $searchWord1);

if ($position1 !== false) {
    echo "The word '$searchWord1' was found at index position: " . $position1 . "<br>";
} else {
    echo "The word '$searchWord1' was not found.<br>";
}

// 2. Search for a word that DOES NOT exist
$searchWord2 = "python";
$position2 = strpos($sentence, $searchWord2);

if ($position2 !== false) {
    echo "The word '$searchWord2' was found at index position: " . $position2 . "<br>";
} else {
    echo "The word '$searchWord2' was NOT found in the sentence.<br>";
}

$sentence = "PHP is a wonderful language!";
$searchWord = "PHP";

$position = strpos($sentence, $searchWord);

echo "Return value of strpos(): " . var_export($position, true) . "<br><br>";

// INCORRECT: Loose comparison (==)
if ($position == false) {
    echo "Bug: PHP reports that the word was NOT found!<br>";
}

// CORRECT: Strict comparison (!==)
if ($position !== false) {
    echo "Success: Word found at index position " . $position . "!";
}
echo "<br><br>";
$sentence = "PHP is a wonderful language!";

// Replace "PHP" with "JavaScript" AND "wonderful" with "awesome"
$searchWords = ["PHP", "wonderful   "];
$replacements = ["JavaScript", "awesome"];

$newSentence = str_replace($searchWords, $replacements, $sentence);

echo $newSentence; // Output: JavaScript is a awesome language!
echo "<br><br>";
// 1. A comma-separated list (string)
$fruitList = "apple,banana,orange,mango";

// 2. Split the string at every comma (,) into an array
$fruitArray = explode(",", $fruitList);

// 3. Join the array back together with a pipe (|) delimiter
$result = implode("|", $fruitArray);

// Display results
echo "Original string:<br>" . $fruitList . "<br><br>";

echo "Array (after explode):<br>";
echo "<pre>";
print_r($fruitArray);
echo "</pre><br>";

echo "Rejoined string (after implode):<br>" . $result;
echo "<br><br>";
function cleanAndFormatInput(string $input): string {
    // 1. Trim whitespace from both ends of the input string
    $cleanedInput = trim($input);
    
    // 2. Format the cleaned input into a neat result string
    return "Formatted Result: \"" . $cleanedInput . "\"";
}

// Example usage:
$rawUserInput = "   Hello World!   ";
echo cleanAndFormatInput($rawUserInput);
// Output: Formatted Result: "Hello World!"

function formatResult(string $text): string {
    // 1. trim(): Remove extra whitespace from the beginning and end
    $step1 = trim($text);
    
    // 2. strtolower(): Convert the entire string to lowercase
    $step2 = strtolower($step1);
    
    // 3. ucfirst(): Capitalize the very first letter of the string
    $step3 = ucfirst($step2);
    
    // 4. str_replace(): Replace double spaces with a single space
    $step4 = str_replace("  ", " ", $step3);
    
    return $step4;
}

// ==========================================
// Testing with various scenarios
// ==========================================

$testCases = [
    "  hELLO   woRLD!  " => "Extra spaces & mixed casing",
    "   "                => "Empty text (spaces only)",
    "pHP  iS  gREAT"     => "Double spaces & wrong casing",
    ""                   => "Completely empty string"
];

echo "<h3>Test Results:</h3>";
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr><th>Input</th><th>Description</th><th>Formatted Output</th></tr>";

foreach ($testCases as $input => $description) {
    $result = formatResult($input);
    echo "<tr>";
    echo "<td>'<code>" . htmlspecialchars($input) . "</code>'</td>";
    echo "<td>" . $description . "</td>";
    echo "<td>'<code>" . htmlspecialchars($result) . "</code>'</td>";
    echo "</tr>";
}

echo "</table>";
?>   




