<?php
// Store form state so the page can show the submitted values after calculation.
$number1 = $_POST['number1'] ?? '';
$number2 = $_POST['number2'] ?? '';
$selectedOperations = $_POST['operations'] ?? [];
$results = [];
$error = '';

// Handle the Calculate and Reset button actions on the server.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'reset') {
        $number1 = '';
        $number2 = '';
        $selectedOperations = [];
    } elseif ($action === 'calculate') {
        if (!is_numeric($number1) || !is_numeric($number2)) {
            $error = 'Please enter two valid numbers.';
        } elseif (empty($selectedOperations)) {
            $error = 'Please select at least one operation.';
        } else {
            $firstNumber = (float) $number1;
            $secondNumber = (float) $number2;

            foreach ($selectedOperations as $operation) {
                switch ($operation) {
                    case 'addition':
                        $results[] = 'Addition: ' . ($firstNumber + $secondNumber);
                        break;
                    case 'subtraction':
                        $results[] = 'Subtraction: ' . ($firstNumber - $secondNumber);
                        break;
                    case 'multiplication':
                        $results[] = 'Multiplication: ' . ($firstNumber * $secondNumber);
                        break;
                    case 'division':
                        if ($secondNumber == 0) {
                            $error = 'Division by zero is not possible.';
                        } else {
                            $results[] = 'Division: ' . ($firstNumber / $secondNumber);
                        }
                        break;
                    case 'exponentiation':
                        $results[] = 'Power: ' . pow($firstNumber, $secondNumber);
                        break;
                    case 'squareroot':
                        if ($firstNumber < 0 || $secondNumber < 0) {
                            $error = 'Square roots require numbers zero or higher.';
                        } else {
                            $results[] = 'Square roots: ' . sqrt($firstNumber) . ' and ' . sqrt($secondNumber);
                        }
                        break;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator Layout</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Main calculator card: this page is the visual layout for the calculator form. -->
    <main class="calculator">
        <!-- Header area gives the calculator a clear title and short description. -->
        <header class="calculator-header">
            <p class="eyebrow">PHP practice project</p>
            <h1>Calculator++</h1>
            <p class="intro">Enter two numbers and choose the operations you need.</p>
        </header>

        <section class="calculator-body" aria-labelledby="calculator-form-title">
            <h2 id="calculator-form-title">Calculate a result</h2>

            <form class="calculator-form" action="calculator_layout.php" method="post">
                <!-- The number fields are grouped together for a consistent form layout. -->
                <div class="number-fields">
                    <div class="form-field">
                        <label for="number1">Number 1</label>
                        <input type="number" id="number1" name="number1" step="any" placeholder="e.g. 24" value="<?= htmlspecialchars($number1, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>

                    <div class="form-field">
                        <label for="number2">Number 2</label>
                        <input type="number" id="number2" name="number2" step="any" placeholder="e.g. 6" value="<?= htmlspecialchars($number2, ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>

                <!-- Checkbox choices become a compact operation grid on larger screens. -->
                <fieldset class="operations">
                    <legend>Select operations</legend>
                    <div class="operation-grid">
                        <label class="operation-option">
                            <input type="checkbox" name="operations[]" value="addition" <?= in_array('addition', $selectedOperations, true) ? 'checked' : '' ?>>
                            <span>Addition <strong>+</strong></span>
                        </label>
                        <label class="operation-option">
                            <input type="checkbox" name="operations[]" value="subtraction" <?= in_array('subtraction', $selectedOperations, true) ? 'checked' : '' ?>>
                            <span>Subtraction <strong>-</strong></span>
                        </label>
                        <label class="operation-option">
                            <input type="checkbox" name="operations[]" value="multiplication" <?= in_array('multiplication', $selectedOperations, true) ? 'checked' : '' ?>>
                            <span>Multiplication <strong>x</strong></span>
                        </label>
                        <label class="operation-option">
                            <input type="checkbox" name="operations[]" value="division" <?= in_array('division', $selectedOperations, true) ? 'checked' : '' ?>>
                            <span>Division <strong>/</strong></span>
                        </label>
                        <label class="operation-option">
                            <input type="checkbox" name="operations[]" value="exponentiation" <?= in_array('exponentiation', $selectedOperations, true) ? 'checked' : '' ?>>
                            <span>Power <strong>^</strong></span>
                        </label>
                        <label class="operation-option">
                            <input type="checkbox" name="operations[]" value="squareroot" <?= in_array('squareroot', $selectedOperations, true) ? 'checked' : '' ?>>
                            <span>Square root <strong>sqrt</strong></span>
                        </label>
                    </div>
                </fieldset>

                <!-- Buttons share a row on desktop and remain easy to tap on mobile. -->
                <div class="button-group">
                    <button class="button button-primary" type="submit" name="action" value="calculate">Calculate</button>
                    <button class="button button-secondary" type="submit" name="action" value="reset" formnovalidate>Reset</button>
                </div>
            </form>

            <!-- Show feedback only after the PHP handler has processed the form. -->
            <?php if ($error !== ''): ?>
                <p class="feedback feedback-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php elseif (!empty($results)): ?>
                <div class="feedback feedback-result" role="status">
                    <h3>Results</h3>
                    <?php foreach ($results as $result): ?>
                        <p><?= htmlspecialchars($result, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>