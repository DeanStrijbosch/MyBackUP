<?php
// $_POST is empty on first load; submitted fields remain as keys, even when empty.
var_dump($_POST);
echo "<br>";
//The semicolon is missing after $name = "Tom".
$name = "Tom";
$age = 18;
$city = "Amsterdam";
$course = "PHP";
$undefinedVariable = "This variable is not defined in the code.";
//The variable names are different: $name and $naam are two different variables.
echo $name;
echo "<br>";
echo $age;
echo "<br>";
echo $city;
echo "<br>";
echo $course;
echo "<br>";
echo $undefinedVariable;



$numberOne = 20;
$numberTwo = 5;

echo "<h2>Calculations</h2>";
echo "<p>Addition: " . ($numberOne + $numberTwo) . "</p>";
echo "<p>Subtraction: " . ($numberOne - $numberTwo) . "</p>";
echo "<p>Multiplication: " . ($numberOne * $numberTwo) . "</p>";
echo "<p>Division: " . ($numberOne / $numberTwo) . "</p>";

if ($numberOne % 2 == 0)
{
	echo "<p>$numberOne is even.</p>";
}
else
{
	echo "<p>$numberOne is odd.</p>";
}

$age = isset($_POST['age']) ? (int) $_POST['age'] : 0;
$hasTicket = true;

if ($age >= 18 && $hasTicket === true)
{
	echo "<p>Access granted.</p>";
}
else
{
	echo "<p>Access denied. You must be at least 18 years old and have a ticket.</p>";
}

$score = 7;

if ($score >= 9)
{
	echo "<p>Excellent: you scored $score.</p>";
}
elseif ($score >= 7)
{
	echo "<p>Good: you scored $score.</p>";
}
elseif ($score >= 5.5)
{
	echo "<p>Sufficient: you scored $score.</p>";
}
else
{
	echo "<p>Insufficient: you scored $score.</p>";
}

if ($numberOne > $numberTwo)
{
	echo "<p>The largest number is $numberOne.</p>";
}
elseif ($numberTwo > $numberOne)
{
	echo "<p>The largest number is $numberTwo.</p>";
}
else
{
	echo "<p>The numbers are equal.</p>";
}

// Process the form data.
$fullName = "";

// Tests: valid numbers, an empty field, division by zero, negative numbers, decimals,
// a complete name, and age 18. These tests showed that input must be validated before use.
$calculatorInputIsValid = isset($_POST['number1'], $_POST['number2'], $_POST['operation'])
	&& is_numeric($_POST['number1'])
	&& is_numeric($_POST['number2']);

// Lesson: check the divisor (number2), because number2 is the value being divided by.
$calculatorCanCalculate = $calculatorInputIsValid
	&& !($_POST['operation'] === "divide" && (float) $_POST['number2'] === 0.0);

if (isset($_POST['firstName'], $_POST['prefix'], $_POST['lastName']))
{
	$firstName = $_POST['firstName'];
	$prefix = $_POST['prefix'];
	$lastName = $_POST['lastName'];
	// Lesson: the order of the POST fields determines the displayed full name.
	$fullName = trim($firstName . " " . $prefix . " " . $lastName);
}
?>

<!DOCTYPE html>
<html lang="nl">
<body>

<form method="post">
	<label>Firstname</label><br>
	<input type="text" name="firstName"><br><br>

	<label>Prefix</label><br>
	<input type="text" name="prefix"><br><br>

	<label>LastName</label><br>
	<input type="text" name="lastName"><br><br>

	<label>Age</label><br>
	<input type="number" name="age"><br><br>

	<button type="submit">Create full name</button>
</form>

<h2>Mini-calculator</h2>
<?php
if (!$calculatorInputIsValid)
{
	echo "<p>Fill in two valid numbers.</p>";
}
elseif (!$calculatorCanCalculate)
{
	echo "<p>Cannot divide by zero.</p>";
}
?>
<form method="post">
	<label>Number 1</label><br>
	<input type="number" name="number1" step="any" required><br><br>

	<label>Number 2</label><br>
	<input type="number" name="number2" step="any" required><br><br>

	<label>Operation</label><br>
	<select name="operation" required>
		<option value="add">Add +</option>
		<option value="subtract">Subtract -</option>
		<option value="multiply">Multiply *</option>
		<option value="divide">Divide /</option>
	</select><br><br>
	<button type="submit">Calculate</button>
    <p><a href="debugging.php">Refresh page</a></p>
</form>


<?php

if ($fullName != "")
{
	echo "<p>Welcome " . $fullName . "!</p>";
}

if (isset($_POST['age']) && $_POST['age'] !== '')
{
	// Test: age 18 is an adult; only ages below 18 are minors.
	if ($age < 18)
	{
		echo "<p>You are a minor.</p>";
	}
	else
	{
		echo "<p>You are an adult.</p>";
	}
}

if ($calculatorCanCalculate)
{
	$inputNumber1 = (float) $_POST['number1'];
	$inputNumber2 = (float) $_POST['number2'];
	$operation = $_POST['operation'];

	echo "<h2>Calculation results</h2>";
	if ($operation === "add")
	{
		echo "<p>Sum: " . ($inputNumber1 + $inputNumber2) . "</p>";
	}
	elseif ($operation === "subtract")
	{
		// Test: 10 - 3 must result in 7, so subtraction uses the minus operator.
		echo "<p>Difference: " . ($inputNumber1 - $inputNumber2) . "</p>";
	}
	elseif ($operation === "multiply")
	{
		echo "<p>Product: " . ($inputNumber1 * $inputNumber2) . "</p>";
	}
	elseif ($operation === "divide")
	{
		echo "<p>Quotient: " . ($inputNumber1 / $inputNumber2) . "</p>";
	}
	else
	{
		echo "<p>Unknown operation.</p>";
}
}
?>

</body>
</html>




