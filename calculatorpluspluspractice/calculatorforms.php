<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>PHP Calculator++</title>
</head>
<body>
	<h1>PHP Calculator++</h1>

	<form action="calculatorforms.php" method="post">
		<p>
			<label for="number1">Number 1</label>
			<input type="number" id="number1" name="number1" step="any" required>
		</p>

		<p>
			<label for="number2">Number 2</label>
			<input type="number" id="number2" name="number2" step="any" required>
		</p>

		<fieldset>
			<legend>Select operations:</legend>

			<label>
				<input type="checkbox" name="operations[]" value="addition">
				Addition (+)
			</label><br>

			<label>
				<input type="checkbox" name="operations[]" value="subtraction">
				Subtraction (-)
			</label><br>

			<label>
				<input type="checkbox" name="operations[]" value="multiplication">
				Multiplication (x)
			</label><br>

			<label>
				<input type="checkbox" name="operations[]" value="division">
				Division (/)
			</label><br>

			<label>
				<input type="checkbox" name="operations[]" value="exponentiation">
				Exponentiation (^)
			</label><br>

			<label>
				<input type="checkbox" name="operations[]" value="squareroot">
				Square root (sqrt)
			</label>
		</fieldset>

		<p>
			<button type="submit" name="action" value="calculate">Calculate</button>
			<button type="submit" name="action" value="reset">Reset</button>
		</p>
	</form>
</body>
</html>
