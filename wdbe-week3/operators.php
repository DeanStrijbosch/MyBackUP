<?php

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

if (isset($_POST['firstName'], $_POST['prefix'], $_POST['lastName']))
{
	$firstName = $_POST['firstName'];
	$prefix = $_POST['prefix'];
	$lastName = $_POST['lastName'];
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

<h2>Calculator</h2>
<form method="post">
	<input type="number" step="any" name="number1">
	<input type="number" step="any" name="number2">
	<select name="operation">
		<option value="add">Add (+)</option>
		<option value="subtract">Subtract (-)</option>
		<option value="multiply">Multiply (*)</option>
		<option value="divide">Divide (/)</option>
	</select>
	<button type="submit">Calculate</button>
</form>

<p><a href="operators.php">Refresh page</a></p>

<?php
if ($fullName != "")
{
	echo "<p>Welcome " . $fullName . "!</p>";
}

if (isset($_POST['age']) && $_POST['age'] !== '')
{
	if ($age < 18)
	{
		echo "<p>You are a minor.</p>";
	}
	else
	{
		echo "<p>You are an adult.</p>";
	}
}

if (isset($_POST['number1'], $_POST['number2'], $_POST['operation']))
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
		echo "<p>Difference: " . ($inputNumber1 - $inputNumber2) . "</p>";
	}
	elseif ($operation === "multiply")
	{
		echo "<p>Product: " . ($inputNumber1 * $inputNumber2) . "</p>";
	}
	elseif ($operation === "divide")
	{
		if ($inputNumber2 == 0)
		{
			echo "<p>Quotient: cannot divide by zero.</p>";
		}
		else
		{
			echo "<p>Quotient: " . ($inputNumber1 / $inputNumber2) . "</p>";
		}
	}
	else
	{
		echo "<p>Unknown operation.</p>";
	}
}
?>

</body>
</html>