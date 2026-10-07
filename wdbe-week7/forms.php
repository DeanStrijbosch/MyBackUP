<?php
$search = $_GET["search"] ?? "";
$postSearch = $_POST["search"] ?? "";
$name = $_POST["name"] ?? "";
$age = $_POST["age"] ?? "";
$occupation = $_POST["occupation"] ?? "";
$result = null;
$calculatorErrors = [];
$operator = $_POST["operator"] ?? "+";
$number1Input = isset($_POST["number1"]) && is_string($_POST["number1"]) ? $_POST["number1"] : "";
$number2Input = isset($_POST["number2"]) && is_string($_POST["number2"]) ? $_POST["number2"] : "";
$mathResult = null;
$mathErrors = [];
$mathFunction = $_POST["math_function"] ?? "sqrt";
$mathNumberInput = isset($_POST["math_number"]) && is_string($_POST["math_number"]) ? $_POST["math_number"] : "";
?>
<!DOCTYPE html>
<html lang="nl">
<head>
	<meta charset="UTF-8">
	<title>Search</title>
</head>
<body>
	<form method="post">
		<label for="name">Name:</label>
		<input type="text" id="name" name="name" required>
		<button type="submit">Submit</button>
	</form>

	<?php if (isset($_POST["name"])): ?>
		<p>Hello, <?= htmlspecialchars($name, ENT_QUOTES, "UTF-8") ?></p>
	<?php endif; ?>

    <form method="get">
		<label for="search">Search term:</label>
		<input type="text" id="search" name="search" value="<?= htmlspecialchars($search, ENT_QUOTES, "UTF-8") ?>" required>
		<button type="submit">Search</button>
	</form>

	<?php if (isset($_GET["search"])): ?>
		<p>You searched for: <?= htmlspecialchars($search, ENT_QUOTES, "UTF-8") ?></p>
	<?php endif; ?>

	<form method="post" action="<?= htmlspecialchars(parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH), ENT_QUOTES, "UTF-8") ?>">
		<label for="post-search">Search term (POST):</label>
		<input type="text" id="post-search" name="search" value="<?= htmlspecialchars($postSearch, ENT_QUOTES, "UTF-8") ?>" required>
		<button type="submit">Search with POST</button>
	</form>

	<?php if (isset($_POST["search"])): ?>
		<p>You searched for: <?= htmlspecialchars($postSearch, ENT_QUOTES, "UTF-8") ?></p>
	<?php endif; ?>

	<p>GET shows the search term in the URL; POST does not.</p>
	<p>A GET search URL can be bookmarked or shared with its search term; a POST search cannot.</p>

    <form method="post">
		<label for="age">Age:</label>
		<input type="text" id="age" name="age" required>
		<button type="submit">Submit</button>
	</form>

	<?php if (isset($_POST["age"])): ?>
		<p>Your age is: <?= htmlspecialchars($age, ENT_QUOTES, "UTF-8") ?></p>
	<?php endif; ?>

    <form method="post">
		<label for="occupation">Occupation:</label>
		<input type="text" id="occupation" name="occupation" required>
		<button type="submit">Submit</button>
	</form>

	<?php if (isset($_POST["occupation"])): ?>
		<p>Your occupation is: <?= htmlspecialchars($occupation, ENT_QUOTES, "UTF-8") ?></p>
	<?php endif; ?>

    <form action="" method="post">
		<input type="hidden" name="form_type" value="calculator">
		<label for="number1">First number:</label>
		<input type="number" step="any" id="number1" name="number1" value="<?= htmlspecialchars($number1Input, ENT_QUOTES, "UTF-8") ?>" required>
		<label for="operator">Operation:</label>
		<select id="operator" name="operator">
			<option value="+" <?= $operator === "+" ? "selected" : "" ?>>+</option>
			<option value="-" <?= $operator === "-" ? "selected" : "" ?>>-</option>
			<option value="*" <?= $operator === "*" ? "selected" : "" ?>>*</option>
			<option value="/" <?= $operator === "/" ? "selected" : "" ?>>/</option>
		</select>
		<label for="number2">Second number:</label>
		<input type="number" step="any" id="number2" name="number2" value="<?= htmlspecialchars($number2Input, ENT_QUOTES, "UTF-8") ?>" required>
        <button type="submit">Submit</button>
    </form>

    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_type'] ?? '') === 'calculator')
    {
		$rawNumber1 = $_POST['number1'] ?? null;
		$rawNumber2 = $_POST['number2'] ?? null;
		$rawOperator = $_POST['operator'] ?? null;
		if (!isset($_POST['number1']) || $rawNumber1 === '')
			$calculatorErrors[] = "First number is required.";
		elseif (!is_string($rawNumber1) || !is_numeric($rawNumber1))
			$calculatorErrors[] = "First number must be numeric.";
		if (!isset($_POST['number2']) || $rawNumber2 === '')
			$calculatorErrors[] = "Second number is required.";
		elseif (!is_string($rawNumber2) || !is_numeric($rawNumber2))
			$calculatorErrors[] = "Second number must be numeric.";
		if (!isset($_POST['operator']) || $rawOperator === '')
			$calculatorErrors[] = "Choose an operation.";
		elseif (!is_string($rawOperator) || !in_array($rawOperator, ['+', '-', '*', '/'], true))
			$calculatorErrors[] = "The selected operation is invalid.";

		if (!$calculatorErrors)
		{
			$number1 = (float) $rawNumber1;
			$number2 = (float) $rawNumber2;
			switch ($rawOperator)
			{
				case '+':
					$result = $number1 + $number2;
					break;
				case '-':
					$result = $number1 - $number2;
					break;
				case '*':
					$result = $number1 * $number2;
					break;
				case '/':
					if ($number2 == 0.0)
						$calculatorErrors[] = "Second number cannot be zero when dividing.";
					else
						$result = $number1 / $number2;
					break;
			}
		}
    }
    ?>

	<?php if ($result !== null): ?>
		<p>Result: <?= htmlspecialchars((string) $result, ENT_QUOTES, 'UTF-8') ?></p>
	<?php endif; ?>
	<?php foreach ($calculatorErrors as $message): ?>
		<p role="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
	<?php endforeach; ?>

	<form method="post">
		<input type="hidden" name="form_type" value="math_function">
		<label for="math-number">Number:</label>
		<input type="number" step="any" id="math-number" name="math_number" value="<?= htmlspecialchars((string) $mathNumberInput, ENT_QUOTES, "UTF-8") ?>" required>
		<fieldset>
			<legend>Choose a function:</legend>
			<label><input type="radio" name="math_function" value="sqrt" <?= $mathFunction === "sqrt" ? "checked" : "" ?> required> sqrt()</label>
			<label><input type="radio" name="math_function" value="round" <?= $mathFunction === "round" ? "checked" : "" ?>> round()</label>
			<label><input type="radio" name="math_function" value="floor" <?= $mathFunction === "floor" ? "checked" : "" ?>> floor()</label>
			<label><input type="radio" name="math_function" value="ceil" <?= $mathFunction === "ceil" ? "checked" : "" ?>> ceil()</label>
		</fieldset>
		<button type="submit">Calculate</button>
	</form>

	<?php
	if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["form_type"] ?? "") === "math_function")
	{
		$rawMathNumber = $_POST["math_number"] ?? null;
		$rawMathFunction = $_POST["math_function"] ?? null;
		if (!isset($_POST["math_number"]) || $rawMathNumber === "")
			$mathErrors[] = "Number is required.";
		elseif (!is_string($rawMathNumber) || !is_numeric($rawMathNumber))
			$mathErrors[] = "Number must be numeric.";
		if (!isset($_POST["math_function"]) || $rawMathFunction === "")
			$mathErrors[] = "Choose a function.";
		elseif (!is_string($rawMathFunction) || !in_array($rawMathFunction, ["sqrt", "round", "floor", "ceil"], true))
			$mathErrors[] = "The selected function is invalid.";

		if (!$mathErrors)
		{
			$mathNumber = (float) $rawMathNumber;
			switch ($rawMathFunction)
			{
				case "sqrt":
					if ($mathNumber < 0)
						$mathErrors[] = "Number must be zero or greater for sqrt().";
					else
						$mathResult = sqrt($mathNumber);
					break;
				case "round":
					$mathResult = round($mathNumber);
					break;
				case "floor":
					$mathResult = floor($mathNumber);
					break;
				case "ceil":
					$mathResult = ceil($mathNumber);
					break;
			}
		}
	}
	?>

	<?php if ($mathResult !== null): ?>
		<p>Result: <?= htmlspecialchars((string) $mathResult, ENT_QUOTES, "UTF-8") ?></p>
	<?php endif; ?>
	<?php foreach ($mathErrors as $message): ?>
		<p role="alert"><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></p>
	<?php endforeach; ?>

</body>
</html>