<?php
require_once __DIR__ . '/inc/functions.php';

$pageTitle = 'Calculator';
$operations = getCalculatorOperations();
$firstNumber = '';
$secondNumber = '';
$operation = 'add';
$result = null;
$resultSentence = null;
$errorMessage = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && !isset($_POST['reset'])) {
	$firstNumber = $_POST['first_number'] ?? '';
	$secondNumber = $_POST['second_number'] ?? '';
	$firstNumber = is_string($firstNumber) ? trim($firstNumber) : '';
	$secondNumber = is_string($secondNumber) ? trim($secondNumber) : '';
	$operation = $_POST['operation'] ?? 'add';

	if ($firstNumber === '' || $secondNumber === '' || !is_numeric($firstNumber) || !is_numeric($secondNumber)) {
		$errorMessage = 'Enter a valid number in both fields.';
	} else {
		$firstValue = (float) $firstNumber;
		$secondValue = (float) $secondNumber;

		try {
			$result = calculateOperation($operation, $firstValue, $secondValue, $operations);
			$resultSentence = sprintf($operations[$operation]['sentence'], $firstNumber, $secondNumber);
		} catch (DivisionByZeroError $error) {
			$errorMessage = 'The second number cannot be zero for this operation.';
		} catch (InvalidArgumentException $error) {
			$errorMessage = 'Choose a valid operation.';
		}
	}
}

require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/calculator-content.php';
?>
<?php require __DIR__ . '/inc/footer.php'; ?>
