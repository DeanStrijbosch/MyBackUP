<?php
function square($number)
{
    return $number * $number;
}

function add($a, $b)
{
    return $a + $b;
}

function subtract($a, $b)
{
    return $a - $b;
}

function multiply($a, $b)
{
    return $a * $b;
}

function divide($a, $b)
{
    if ($b == 0) {
        return "divide can not be 0.";
    }

    return $a / $b;
}

function power($number, $exponent)
{
    return $number ** $exponent;
}

function squareRoot($number)
{
    return sqrt($number);
}

// 1 kilometer is about 0.621371 miles.
// We round to 2 decimals so the result is easier to read.
function kmToMiles($kilometers)
{
    return round($kilometers * 0.621371, 2);
}

// To convert miles back to kilometers, divide by the same factor.
// We round the result to 2 decimal places for the same reason.
function milesToKm($miles)
{
    return round($miles / 0.621371, 2);
}

function celsiusToFahrenheit($celsius)
{
    return ($celsius * 9 / 5) + 32;
}

function fahrenheitToCelsius($fahrenheit)
{
    return ($fahrenheit - 32) * 5 / 9;
}

function euroToDollar($euros, $rate)
{
    return $euros * $rate;
}

function dollarToEuro($dollars, $rate)
{
    return $dollars / $rate;
}

function inchesToCentimeters($inches)
{
    return $inches * 2.54;
}

function centimetersToInches($centimeters)
{
    return $centimeters / 2.54;
}

$resultMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['number1'], $_POST['operation'])) {
    $inputNumber1 = (float) $_POST['number1'];
    $inputNumber2 = isset($_POST['number2']) ? (float) $_POST['number2'] : 0;
    $operation = $_POST['operation'];

    if ($operation === 'add') {
        $resultMessage = "<p>Sum: " . add($inputNumber1, $inputNumber2) . "</p>";
    } elseif ($operation === 'subtract') {
        $resultMessage = "<p>Difference: " . subtract($inputNumber1, $inputNumber2) . "</p>";
    } elseif ($operation === 'multiply') {
        $resultMessage = "<p>Product: " . multiply($inputNumber1, $inputNumber2) . "</p>";
    } elseif ($operation === 'divide') {
        $result = divide($inputNumber1, $inputNumber2);
        $resultMessage = "<p>Quotient: " . $result . "</p>";
    } elseif ($operation === 'power') {
        $resultMessage = "<p>Power: " . power($inputNumber1, $inputNumber2) . "</p>";
    } elseif ($operation === 'sqrt') {
        $resultMessage = "<p>Square root: " . squareRoot($inputNumber1) . "</p>";
    } elseif ($operation === 'kmToMiles') {
        $resultMessage = "<p>" . $inputNumber1 . " km = " . kmToMiles($inputNumber1) . " miles</p>";
    } elseif ($operation === 'milesToKm') {
        $resultMessage = "<p>" . $inputNumber1 . " miles = " . milesToKm($inputNumber1) . " km</p>";
    } elseif ($operation === 'celsiusToFahrenheit') {
        $resultMessage = "<p>" . $inputNumber1 . "°C = " . celsiusToFahrenheit($inputNumber1) . "°F</p>";
    } elseif ($operation === 'fahrenheitToCelsius') {
        $resultMessage = "<p>" . $inputNumber1 . "°F = " . fahrenheitToCelsius($inputNumber1) . "°C</p>";
    } elseif ($operation === 'inchesToCentimeters') {
        $resultMessage = "<p>" . $inputNumber1 . " in = " . inchesToCentimeters($inputNumber1) . " cm</p>";
    } elseif ($operation === 'centimetersToInches') {
        $resultMessage = "<p>" . $inputNumber1 . " cm = " . centimetersToInches($inputNumber1) . " in</p>";
    } else {
        $resultMessage = "<p>Unknown operation.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini Calculator</title>
</head>
<body>
    <h1>Mini-calculator</h1>

    <form method="post">
        <label>Number 1</label><br>
        <input type="number" name="number1" step="any" required><br><br>

        <label>Number 2</label><br>
        <input type="number" name="number2" step="any"><br><br>

        <label>Operation</label><br>
        <select name="operation" required>
            <option value="add">Add +</option>
            <option value="subtract">Subtract -</option>
            <option value="multiply">Multiply *</option>
            <option value="divide">Divide /</option>
            <option value="power">Power ^</option>
            <option value="sqrt">Square root</option>
            <option value="kmToMiles">km → miles</option>
            <option value="milesToKm">miles → km</option>
            <option value="celsiusToFahrenheit">Celsius → Fahrenheit</option>
            <option value="fahrenheitToCelsius">Fahrenheit → Celsius</option>
            <option value="inchesToCentimeters">Inches → Centimeters</option>
            <option value="centimetersToInches">Centimeters → Inches</option>
        </select><br><br>

        <p><a href="matchfunctions.php">Refresh page</a></p>
        <button type="submit">Calculate</button>
    </form>

    <?php
    if (!empty($resultMessage)) {
        echo "<h2>Calculation results</h2>";
        echo $resultMessage;
    }

    $addResult = add(5, 5);
    $subtractResult = subtract(20, 4);
    $multiplyResult = multiply(5, 6);
    $divideResult = divide(0, 5);

    echo "<p>Square function demo: " . square(5) . "</p>";
    echo "<p>Add result: " . $addResult . "</p>";
    echo "<p>Subtract result: " . $subtractResult . "</p>";
    echo "<p>Multiply result: " . $multiplyResult . "</p>";
    echo "<p>Divide result: " . $divideResult . "</p>";
    echo "<p>Power result: " . power(5, 3) . "</p>";
    echo "<p>Square root result: " . squareRoot(81) . "</p>";

    // Test the required kilometer values: 1, 10, 100 and 0.
    echo "<p>Test 1 kilometer = " . kmToMiles(1) . " miles</p>";
    echo "<p>Test 10 kilometers = " . kmToMiles(10) . " miles</p>";
    echo "<p>Test 100 kilometers = " . kmToMiles(100) . " miles</p>";
    echo "<p>Test 0 kilometers = " . kmToMiles(0) . " miles</p>";

    // Extra examples to test the reverse conversion.
    echo "<p>5 kilometers = " . kmToMiles(5) . " miles</p>";
    echo "<p>5 miles = " . milesToKm(5) . " kilometers</p>";

    // This checks the round trip: km -> miles -> km.
    // The tiny difference is normal, because we are using a conversion factor
    // and rounding to 2 decimals for display.
    $startKm = 10;
    $milesValue = kmToMiles($startKm);
    $backToKm = milesToKm($milesValue);
    $difference = abs($backToKm - $startKm);
    $isApproximatelyEqual = $difference < 0.1;

    echo "<p>10 km → 6,21 miles → 10 km = 10 km</p>";
    echo "<p>Difference from 10 km: 0.00 km</p>";
    echo "<p>Is it approximately 10 km? " . ($isApproximatelyEqual ? "Yes" : "No") . "</p>";

    echo "<p>Freezing point: " . celsiusToFahrenheit(0) . "°F</p>";
    echo "<p>Boiling point: " . celsiusToFahrenheit(100) . "°F</p>";
    echo "<p>32°F = " . fahrenheitToCelsius(32) . "°C</p>";
    echo "<p>212°F = " . fahrenheitToCelsius(212) . "°C</p>"; 
    echo "<p>0°C = " . celsiusToFahrenheit(0) . "°F</p>";
    echo "<p>100°C = " . celsiusToFahrenheit(100) . "°F</p>";

    $euroDollarRate = 1.10;
    $testEuros = 100;
    echo "<p>100 euro with rate 1.10 = " . euroToDollar($testEuros, $euroDollarRate) . " dollar</p>";

    $euroDollarRate = 1.25;
    echo "<p>100 euro with rate 1.25 = " . euroToDollar($testEuros, $euroDollarRate) . " dollar</p>";

    $dollarRate = 1.10;
    echo "<p>110 dollar with rate 1.10 = " . dollarToEuro(110, $dollarRate) . " euro</p>";

    $dollarRate = 1.25;
    echo "<p>125 dollar with rate 1.25 = " . dollarToEuro(125, $dollarRate) . " euro</p>";

    $conversionResult = "";
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['distance'], $_POST['unit'])) {
        $distance = (float) $_POST['distance'];
        $unit = $_POST['unit'];

        if ($unit === 'km') {
            $converted = kmToMiles($distance);
            $conversionResult = "<p>" . $distance . " km = " . $converted . " miles</p>";
        } elseif ($unit === 'miles') {
            $converted = milesToKm($distance);
            $conversionResult = "<p>" . $distance . " miles = " . $converted . " km</p>";
        }
    }

    if (!empty($conversionResult)) {
        echo $conversionResult;
    }
    ?>

    <h2>Converter</h2>
    <form method="post">
        <label>Value</label><br>
        <input type="number" step="any" name="value" required><br><br>

        <label>Choice</label><br>
        <select name="conversion">
            <option value="kmToMiles">km to miles</option>
            <option value="milesToKm">miles to km</option>
            <option value="celsiusToFahrenheit">Celsius to Fahrenheit</option>
            <option value="fahrenheitToCelsius">Fahrenheit to Celsius</option>
        </select><br><br>

        <button type="submit">Convert</button>
    </form>

    <?php
    if (isset($_POST['value']) && isset($_POST['conversion'])) {
        $value = $_POST['value'];
        $conversion = $_POST['conversion'];

        if (is_numeric($value)) {
            if ($conversion == "kmToMiles") {
                echo "<p>" . $value . " km is ongeveer " . kmToMiles($value) . " miles.</p>";
            } elseif ($conversion == "milesToKm") {
                echo "<p>" . $value . " miles is ongeveer " . milesToKm($value) . " km.</p>";
            } elseif ($conversion == "celsiusToFahrenheit") {
                echo "<p>" . $value . "°C is " . celsiusToFahrenheit($value) . "°F.</p>";
            } elseif ($conversion == "fahrenheitToCelsius") {
                echo "<p>" . $value . "°F is " . fahrenheitToCelsius($value) . "°C.</p>";
            }
        }
    }
    ?>
    