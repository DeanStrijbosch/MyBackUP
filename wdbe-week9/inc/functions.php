<?php

function escapeHtml($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function getCalculatorOperations(): array
{
	return [
		'add' => [
			'label' => 'Addition (+)',
			'calculator' => 'addNumbers',
			'sentence' => 'The sum of %s and %s is',
		],
		'subtract' => [
			'label' => 'Subtraction (-)',
			'calculator' => 'subtractNumbers',
			'sentence' => 'The difference between %s and %s is',
		],
		'multiply' => [
			'label' => 'Multiplication (*)',
			'calculator' => 'multiplyNumbers',
			'sentence' => 'The product of %s and %s is',
		],
		'divide' => [
			'label' => 'Division (/)',
			'calculator' => 'divideNumbers',
			'sentence' => 'The quotient of %s divided by %s is',
		],
		'power' => [
			'label' => 'Power (pow)',
			'calculator' => 'powerNumbers',
			'sentence' => 'Raising %s to the power of %s gives',
		],
		'remainder' => [
			'label' => 'Remainder (fmod)',
			'calculator' => 'remainderNumbers',
			'sentence' => 'The remainder when %s is divided by %s is',
		],
		'hypotenuse' => [
			'label' => 'Hypotenuse (hypot)',
			'calculator' => 'hypotenuseNumbers',
			'sentence' => 'The hypotenuse with side lengths %s and %s is',
		],
	];
}

function calculateOperation($operation, float $firstNumber, float $secondNumber, array $operations): float
{
	if (!is_string($operation) || !array_key_exists($operation, $operations)) {
		throw new InvalidArgumentException('Unknown operation.');
	}

	return call_user_func($operations[$operation]['calculator'], $firstNumber, $secondNumber);
}

function requireNonZeroDivisor(float $divisor): void
{
	if ($divisor === 0.0) {
		throw new DivisionByZeroError('The divisor must not be zero.');
	}
}

function addNumbers(float $firstNumber, float $secondNumber): float
{
	return $firstNumber + $secondNumber;
}

function subtractNumbers(float $firstNumber, float $secondNumber): float
{
	return $firstNumber - $secondNumber;
}

function multiplyNumbers(float $firstNumber, float $secondNumber): float
{
	return $firstNumber * $secondNumber;
}

function divideNumbers(float $firstNumber, float $secondNumber): float
{
	requireNonZeroDivisor($secondNumber);

	return $firstNumber / $secondNumber;
}

function powerNumbers(float $firstNumber, float $secondNumber): float
{
	return pow($firstNumber, $secondNumber);
}

function remainderNumbers(float $firstNumber, float $secondNumber): float
{
	requireNonZeroDivisor($secondNumber);

	return fmod($firstNumber, $secondNumber);
}

function hypotenuseNumbers(float $firstNumber, float $secondNumber): float
{
	return hypot($firstNumber, $secondNumber);
}
