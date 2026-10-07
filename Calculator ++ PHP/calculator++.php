<?php
    $result = '';
    $error = '';
    $num1 = '';
    $num2 = '';

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $action = isset($_POST['action']) ? $_POST['action'] : '';
        
        if ($action == 'reset') {
            // Clear everything - variables already initialized as empty above
            $result = '';
            $error = '';
            $num1 = '';
            $num2 = '';
        } elseif ($action == 'calculate') {
            // Normal calculation
            $num1 = isset($_POST['number1']) ? floatval($_POST['number1']) : 0;
            $num2 = isset($_POST['number2']) ? floatval($_POST['number2']) : 0;
            $operations = isset($_POST['operations']) ? $_POST['operations'] : [];

            if (empty($operations)) {
                $error = 'Please select at least one operation.';
            } else {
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Calculator++</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('Image/Collage Maths.png') center/cover no-repeat fixed;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .calculator {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 500px;
            overflow: hidden;
        }

        .header {
            background: linear-gradient(90deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .content {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
            font-size: 14px;
        }

        input[type="number"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s;
        }

        input[type="number"]:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 5px rgba(59, 130, 246, 0.3);
        }

        .operations {
            background: #f9fafb;
            padding: 20px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .operations-title {
            font-weight: 600;
            margin-bottom: 15px;
            color: #333;
            font-size: 14px;
        }

        .checkbox-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .checkbox-item {
            display: flex;
            align-items: center;
        }

        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 8px;
            cursor: pointer;
            accent-color: #3b82f6;
        }

        .checkbox-item label {
            margin: 0;
            font-weight: 400;
            cursor: pointer;
            color: #555;
            font-size: 14px;
        }

        .button-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        button {
            padding: 14px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .calculate-btn {
            background: linear-gradient(90deg, #2563eb 0%, #3b82f6 100%);
            color: white;
            grid-column: span 1;
        }

        .calculate-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.4);
        }

        .reset-btn {
            background: linear-gradient(90deg, #fbbf24 0%, #f59e0b 100%);
            color: #333;
            grid-column: span 1;
        }

        .reset-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(251, 191, 36, 0.4);
        }

        .result {
            margin-top: 20px;
            padding: 15px;
            background: #ecfdf5;
            border-left: 4px solid #10b981;
            border-radius: 6px;
            color: #065f46;
            font-weight: 500;
        }

        .error {
            margin-top: 20px;
            padding: 15px;
            background: #fee2e2;
            border-left: 4px solid #dc2626;
            border-radius: 6px;
            color: #991b1b;
            font-weight: 500;
        }
    </style>
</head>

<body>
    <div class="calculator">
        <div class="header">PHP Calculator++</div>
        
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
    </div>
</body>
</html>