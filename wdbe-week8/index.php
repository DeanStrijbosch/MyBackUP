<?php

session_start();

require_once __DIR__ . "/inc/functions.php";

include __DIR__ . "/inc/header.php";

?>
<?php

// require_once is used because the functions only need to be loaded once.
// It also prevents the functions from being declared multiple times.
require_once __DIR__ . "/inc/functions.php";

$pageTitle = getPageTitle("Home");

// include is used for the header because the page should continue
// even if the header file has a problem.
include __DIR__ . "/inc/header.php";

?>

<h2>Welcome to My Mini Site</h2>

<p>
    This is the homepage of my three-page website.
</p>

<p>
    <?= htmlspecialchars(sayHello("Dean")) ?>
</p>

<?php

// include is used for the footer because it is a reusable layout component.
// The page does not contain critical application logic in the footer.
include __DIR__ . "/inc/footer.php";


include 'form.php'; ?>

<h2>Server Information</h2>

<table border="1">
    <tr>
        <th>Server Variable</th>
        <th>Value</th>
    </tr>

    <tr>
        <td>PHP_SELF</td>
        <td><?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?></td>
    </tr>

    <tr>
        <td>REQUEST_METHOD</td>
        <td><?php echo htmlspecialchars($_SERVER['REQUEST_METHOD']); ?></td>
    </tr>

    <tr>
        <td>SERVER_NAME</td>
        <td><?php echo htmlspecialchars($_SERVER['SERVER_NAME']); ?></td>
    </tr>

    <tr>
        <td>SERVER_SOFTWARE</td>
        <td><?php echo htmlspecialchars($_SERVER['SERVER_SOFTWARE']); ?></td>
    </tr>
</table>

<h2>Functions</h2>

<?php

echo sayHello("Dean");
echo "<br>";

echo "5 + 3 = " . addNumbers(5, 3);
echo "<br>";

echo "Current year: " . getCurrentYear();
echo "<br>";

if (isLoggedIn()) {
    echo "You are logged in.";
} else {
    echo "You are not logged in.";
}

include __DIR__ . "/inc/footer.php";

?>

<?php

require_once __DIR__ . "/inc/functions.php";

$firstInput = "";
$secondInput = "";
$operatorInput = "";
$errors = [];
$result = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $firstInput = $_POST["first_number"] ?? "";
    $secondInput = $_POST["second_number"] ?? "";
    $operatorInput = $_POST["operator"] ?? "";

    $firstValid = validateNumber(
        $firstInput,
        "first_number",
        $errors
    );

    $secondValid = validateNumber(
        $secondInput,
        "second_number",
        $errors
    );

    $allowedOperators = ["+", "-", "*", "/"];

    if ($operatorInput === "") {
        $errors[] = "Choose an operation.";
    } elseif (!in_array($operatorInput, $allowedOperators, true)) {
        $errors[] = "The selected operation is invalid.";
    }

    if (!$errors && $firstValid && $secondValid) {

        $firstNumber = (float) trim($firstInput);
        $secondNumber = (float) trim($secondInput);

        if ($operatorInput === "/" && $secondNumber === 0.0) {
            $errors[] = "Second number cannot be zero when dividing.";
        } else {
            $result = calculate(
                $firstNumber,
                $secondNumber,
                $operatorInput
            );
        }
    }
}

include __DIR__ . "/inc/header.php";

?>

<h1>Calculator</h1>

<form method="post">

    <div class="calculator-fields">

        <div>
            <label for="first-number">First number</label>

            <input
                type="text"
                inputmode="decimal"
                id="first-number"
                name="first_number"
                value="<?= htmlspecialchars($firstInput, ENT_QUOTES, "UTF-8") ?>"
            >
        </div>

        <div>
            <label for="operator">Operation</label>

            <select id="operator" name="operator">

                <option value=""
                    <?= $operatorInput === "" ? "selected" : "" ?>>
                    Choose
                </option>

                <option value="+"
                    <?= $operatorInput === "+" ? "selected" : "" ?>>
                    +
                </option>

                <option value="-"
                    <?= $operatorInput === "-" ? "selected" : "" ?>>
                    -
                </option>

                <option value="*"
                    <?= $operatorInput === "*" ? "selected" : "" ?>>
                    *
                </option>

                <option value="/"
                    <?= $operatorInput === "/" ? "selected" : "" ?>>
                    /
                </option>

            </select>
        </div>

        <div>
            <label for="second-number">Second number</label>

            <input
                type="text"
                inputmode="decimal"
                id="second-number"
                name="second_number"
                value="<?= htmlspecialchars($secondInput, ENT_QUOTES, "UTF-8") ?>"
            >
        </div>

    </div>

    <button type="submit">Calculate</button>

</form>

<?php if ($errors): ?>

    <div class="feedback feedback-error" role="alert">

        <ul>
            <?php foreach ($errors as $message): ?>

                <li>
                    <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
                </li>

            <?php endforeach; ?>
        </ul>

    </div>

<?php elseif ($result !== null): ?>

    <div class="feedback" aria-live="polite">

        <p>
            Result:
            <strong>
                <?= htmlspecialchars((string) $result, ENT_QUOTES, "UTF-8") ?>
            </strong>
        </p>

    </div>

<?php endif; ?>

<?php

include __DIR__ . "/inc/footer.php";

?>