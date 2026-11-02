<?php
// Start with empty values so the calculator is ready for a new calculation.
    $result = '';
    $error = '';
    $num1 = '';
    $num2 = '';
    $dropdownOperation = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Check which calculator button was pressed.
        $action = isset($_POST['action']) ? $_POST['action'] : '';
        
        if ($action == 'reset') {
            // Clear everything - variables already initialized as empty above
            $result = '';
            $error = '';
            $num1 = '';
            $num2 = '';
        } elseif ($action == 'calculate') {
            // Read the numbers and the operations selected by the visitor.
            $num1 = isset($_POST['number1']) ? floatval($_POST['number1']) : 0;
            $num2 = isset($_POST['number2']) ? floatval($_POST['number2']) : 0;
            $operations = isset($_POST['operations']) ? $_POST['operations'] : [];
            $dropdownOperation = isset($_POST['dropdown_operation']) ? $_POST['dropdown_operation'] : '';
            if ($dropdownOperation !== '') {
                $operations[] = $dropdownOperation;
            }
            $operations = array_unique($operations);

            if (empty($operations)) {
                $error = 'Please select at least one operation.';
            } else {
                // Run each selected operation and collect its result.
                $results = [];
                foreach ($operations as $op) {
                    switch ($op) {
                        case 'addition':
                            $results[] = 'Addition (+): ' . ($num1 + $num2);
                            break;
                        case 'subtraction':
                            $results[] = 'Subtraction (-): ' . ($num1 - $num2);
                            break;
                        case 'multiplication':
                            $results[] = 'Multiplication (×): ' . ($num1 * $num2);
                            break;
                        case 'division':
                            if ($num2 == 0) {
                                $error = 'Cannot divide by zero!';
                            } else {
                                $results[] = 'Division (÷): ' . ($num1 / $num2);
                            }
                            break;
                        case 'exponentiation':
                            $results[] = 'Exponentiation (^): ' . pow($num1, $num2);
                            break;
                        case 'squareroot':
                            if ($num1 < 0) {
                                $error = 'Cannot calculate square root of negative number!';
                            } else {
                                $results[] = 'Square Root (√): ' . sqrt($num1);
                                $results[] = 'Square Root (√): ' . sqrt($num2);
                            }
                            break;
                    }
                }
                if (!empty($results)) {
                    $result = implode('<br>', $results);
                }
            }
        }
    }
?>

<?php
// Set the page title and background before loading the shared layout.
$pageTitle = 'Calculator++ | MyWebsite';
$pageClass = 'calculator-page';
require __DIR__ . '/header.php';
?>
<!-- This card contains the calculator inputs, operations and results. -->
    <section class="calculator">
        <h1 class="header">Calculator++</h1>
        
        <div class="content">
            <form method="POST">
                <div class="form-group">
                    <label for="number1">Number 1</label>
                    <input type="number" id="number1" name="number1" step="any" value="<?php echo htmlspecialchars($num1); ?>" required>
                </div>

                <div class="form-group">
                    <label for="number2">Number 2</label>
                    <input type="number" id="number2" name="number2" step="any" value="<?php echo htmlspecialchars($num2); ?>" required>
                </div>

                <div class="operations">
                    <div class="operations-title">Select operations:</div>
                    <div class="form-group">
                        <label for="dropdown_operation">Or choose an operation from the dropdown:</label>
                        <select id="dropdown_operation" name="dropdown_operation">
                            <option value="">Choose an operation</option>
                            <option value="addition" <?php echo $dropdownOperation === 'addition' ? 'selected' : ''; ?>>Addition (+)</option>
                            <option value="subtraction" <?php echo $dropdownOperation === 'subtraction' ? 'selected' : ''; ?>>Subtraction (-)</option>
                            <option value="multiplication" <?php echo $dropdownOperation === 'multiplication' ? 'selected' : ''; ?>>Multiplication (×)</option>
                            <option value="division" <?php echo $dropdownOperation === 'division' ? 'selected' : ''; ?>>Division (÷)</option>
                            <option value="exponentiation" <?php echo $dropdownOperation === 'exponentiation' ? 'selected' : ''; ?>>Exponentiation (^)</option>
                            <option value="squareroot" <?php echo $dropdownOperation === 'squareroot' ? 'selected' : ''; ?>>Square Root (√)</option>
                        </select>
                    </div>
                    <div class="checkbox-group">
                        <div class="checkbox-item">
                            <input type="checkbox" id="addition" name="operations[]" value="addition">
                            <label for="addition">Addition (+)</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="subtraction" name="operations[]" value="subtraction">
                            <label for="subtraction">Subtraction (-)</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="multiplication" name="operations[]" value="multiplication">
                            <label for="multiplication">Multiplication (×)</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="division" name="operations[]" value="division">
                            <label for="division">Division (÷)</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="exponentiation" name="operations[]" value="exponentiation">
                            <label for="exponentiation">Exponentiation (^)</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" id="squareroot" name="operations[]" value="squareroot">
                            <label for="squareroot">Square Root (√)</label>
                        </div>
                    </div>
                </div>

                <div class="button-group">
                    <button type="submit" name="action" value="calculate" class="calculate-btn">Calculate</button>
                    <button type="submit" name="action" value="reset" class="reset-btn">Reset All</button>
                </div>
            </form>

            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($result): ?>
                <div class="result"><?php echo $result; ?></div>
            <?php endif; ?>
        </div>
    </section>
<?php require __DIR__ . '/footer.php'; ?>