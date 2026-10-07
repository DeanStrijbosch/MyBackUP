<?php
$firstInput = isset($_POST["first_number"]) && is_string($_POST["first_number"]) ? $_POST["first_number"] : "";
$secondInput = isset($_POST["second_number"]) && is_string($_POST["second_number"]) ? $_POST["second_number"] : "";
$operatorInput = isset($_POST["operator"]) && is_string($_POST["operator"]) ? $_POST["operator"] : "";
$errors = [];
$result = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
	$firstValue = $_POST["first_number"] ?? null;
	$secondValue = $_POST["second_number"] ?? null;
	$operator = $_POST["operator"] ?? null;

	if (!array_key_exists("first_number", $_POST) || $firstValue === "") {
		$errors[] = "First number is required.";
	} elseif (!is_string($firstValue)) {
		$errors[] = "First number must be numeric.";
	} elseif (trim($firstValue) === "") {
		$errors[] = "First number is required.";
	} elseif (!is_numeric(trim($firstValue))) {
		$errors[] = "First number must be numeric.";
	}

	if (!array_key_exists("second_number", $_POST) || $secondValue === "") {
		$errors[] = "Second number is required.";
	} elseif (!is_string($secondValue)) {
		$errors[] = "Second number must be numeric.";
	} elseif (trim($secondValue) === "") {
		$errors[] = "Second number is required.";
	} elseif (!is_numeric(trim($secondValue))) {
		$errors[] = "Second number must be numeric.";
	}

	$allowedOperators = ["+", "-", "*", "/"];
	if (!array_key_exists("operator", $_POST) || $operator === "") {
		$errors[] = "Choose an operation.";
	} elseif (!is_string($operator) || !in_array($operator, $allowedOperators, true)) {
		$errors[] = "The selected operation is invalid.";
	}

	if (!$errors) {
		$firstNumber = (float) trim($firstValue);
		$secondNumber = (float) trim($secondValue);

		switch ($operator) {
			case "+":
				$result = $firstNumber + $secondNumber;
				break;
			case "-":
				$result = $firstNumber - $secondNumber;
				break;
			case "*":
				$result = $firstNumber * $secondNumber;
				break;
			case "/":
				if ($secondNumber === 0.0) {
					$errors[] = "Second number cannot be zero when dividing.";
				} else {
					$result = $firstNumber / $secondNumber;
				}
				break;
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Calculator</title>
	<style>
		:root {
			color-scheme: light;
			--ink: #202b2f;
			--muted: #58676a;
			--paper: #f3f6f2;
			--surface: #ffffff;
			--line: #cbd5d0;
			--accent: #d64f35;
			--accent-dark: #a93624;
			--error-bg: #fff0eb;
		}

		* {
			box-sizing: border-box;
		}

		body {
			margin: 0;
			min-height: 100vh;
			background-color: var(--paper);
			background-image: linear-gradient(rgba(32, 43, 47, 0.035) 1px, transparent 1px), linear-gradient(90deg, rgba(32, 43, 47, 0.035) 1px, transparent 1px);
			background-size: 28px 28px;
			color: var(--ink);
			font-family: "Trebuchet MS", Verdana, sans-serif;
		}

		main {
			width: min(100% - 32px, 680px);
			margin: 10vh auto;
			padding: clamp(24px, 5vw, 48px);
			background: var(--surface);
			border-top: 5px solid var(--accent);
			box-shadow: 0 18px 48px rgba(32, 43, 47, 0.09);
		}

		h1 {
			margin: 0 0 28px;
			font-family: Georgia, "Times New Roman", serif;
			font-size: 36px;
			font-weight: 500;
		}

		.calculator-fields {
			display: grid;
			grid-template-columns: minmax(0, 1fr) 104px minmax(0, 1fr);
			align-items: end;
			gap: 14px;
		}

		label {
			display: block;
			margin-bottom: 7px;
			font-size: 14px;
			font-weight: 700;
		}

		input,
		select,
		button {
			min-height: 48px;
			width: 100%;
			border-radius: 3px;
			font: inherit;
		}

		input,
		select {
			padding: 0 12px;
			border: 1px solid var(--line);
			background: #fff;
			color: var(--ink);
		}

		input:focus,
		select:focus,
		button:focus-visible {
			outline: 3px solid rgba(214, 79, 53, 0.28);
			outline-offset: 2px;
		}

		button {
			margin-top: 22px;
			border: 0;
			background: var(--accent);
			color: #fff;
			font-weight: 700;
			cursor: pointer;
		}

		button:hover {
			background: var(--accent-dark);
		}

		.feedback {
			margin-top: 24px;
			padding: 16px 18px;
			border-left: 4px solid var(--accent);
			background: #edf4ef;
		}

		.feedback p,
		.feedback ul {
			margin: 0;
		}

		.feedback ul {
			padding-left: 20px;
		}

		.feedback li + li {
			margin-top: 6px;
		}

		.feedback-error {
			border-left-color: var(--accent-dark);
			background: var(--error-bg);
		}

		@media (max-width: 560px) {
			main {
				margin: 24px auto;
			}

			.calculator-fields {
				grid-template-columns: 1fr;
				gap: 16px;
			}

			button {
				margin-top: 18px;
			}
		}
	</style>
</head>
<body>
	<main>
		<h1>Calculator</h1>
		<form method="post">
			<div class="calculator-fields">
				<div>
					<label for="first-number">First number</label>
					<input type="text" inputmode="decimal" id="first-number" name="first_number" value="<?= htmlspecialchars($firstInput, ENT_QUOTES, "UTF-8") ?>">
				</div>
				<div>
					<label for="operator">Operation</label>
					<select id="operator" name="operator">
						<option value="" <?= $operatorInput === "" ? "selected" : "" ?>>Choose</option>
						<option value="+" <?= $operatorInput === "+" ? "selected" : "" ?>>+</option>
						<option value="-" <?= $operatorInput === "-" ? "selected" : "" ?>>-</option>
						<option value="*" <?= $operatorInput === "*" ? "selected" : "" ?>>*</option>
						<option value="/" <?= $operatorInput === "/" ? "selected" : "" ?>>/</option>
					</select>
				</div>
				<div>
					<label for="second-number">Second number</label>
					<input type="text" inputmode="decimal" id="second-number" name="second_number" value="<?= htmlspecialchars($secondInput, ENT_QUOTES, "UTF-8") ?>">
				</div>
			</div>
			<button type="submit">Calculate</button>
		</form>

		<?php if ($errors): ?>
			<div class="feedback feedback-error" role="alert">
				<ul>
					<?php foreach ($errors as $message): ?>
						<li><?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php elseif ($result !== null): ?>
			<div class="feedback" aria-live="polite">
				<p>Result: <strong><?= htmlspecialchars((string) $result, ENT_QUOTES, "UTF-8") ?></strong></p>
			</div>
		<?php endif; ?>
	</main>
</body>
</html>