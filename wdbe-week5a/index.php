<?php
require_once 'inc/functions.php';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Calculator++</title>
</head>
<body>

<h1>Calculator++</h1>

<?php
/*
Test results:
- PHP syntax check: passed.
- Runtime checks (initial page, empty first name, optional phone, missing submit,
  division by zero, HTML escaping, and kilometer conversion): not run.
*/
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$decimalPlaces = '';
$conversion = 'none';
$conversionResult = '';
$errors = [];

if ($isPost) {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $street = trim($_POST['street'] ?? '');
    $houseNumber = $_POST['house_number'] ?? '';
    $addition = trim($_POST['addition'] ?? '');
    $postalCode = trim($_POST['postal_code'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $phone2 = trim($_POST['phone2'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $favoriteFunction = $_POST['favorite_function'] ?? '';
    $conversion = $_POST['conversion'] ?? 'none';
    $decimalPlaces = $_POST['decimal_places'] ?? '';
    $decimalPrecision = in_array($decimalPlaces, ['0', '2', '4'], true) ? (int) $decimalPlaces : 0;
    $number1 = $_POST['number1'] ?? '';
    $operator = $_POST['operator'] ?? '';
    $number2 = $_POST['number2'] ?? '';
    $submit = $_POST['submit'] ?? '';
    $favoriteFunctionNames = [
        'A' => 'Addition',
        'D' => 'Division',
        'K' => 'Km to Miles',
    ];
    $favoriteFunctionName = $favoriteFunctionNames[$favoriteFunction] ?? '';

    $requiredFields = [
        'First name' => $firstName,
        'Last name' => $lastName,
        'Street' => $street,
        'House number' => $houseNumber,
        'Postal code' => $postalCode,
        'City' => $city,
        'E-mail address' => $email,
        'Favorite calculator function' => $favoriteFunction,
        'Number of decimal places' => $decimalPlaces,
        'Number 1' => $number1,
        'Operation' => $operator,
        'Number 2' => $number2,
    ];

    foreach ($requiredFields as $label => $value) {
        if (trim((string) $value) === '') {
            $errors[] = $label . ' is required.';
        }
    }

    if (!isset($_POST['submit'])) {
        $errors[] = 'The form was not submitted. Please use the Save Profile button.';
    }
    if ($houseNumber !== '' && !is_numeric($houseNumber)) {
        $errors[] = 'House number must be a number.';
    }
    if ($number1 !== '' && !is_numeric($number1)) {
        $errors[] = 'Number 1 must be a number.';
    }
    if ($number2 !== '' && !is_numeric($number2)) {
        $errors[] = 'Number 2 must be a number.';
    }
    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Enter a valid e-mail address.';
    }
    if ($favoriteFunction !== '' && !array_key_exists($favoriteFunction, $favoriteFunctionNames)) {
        $errors[] = 'Select a valid calculator function.';
    }
    if ($decimalPlaces !== '' && !in_array($decimalPlaces, ['0', '2', '4'], true)) {
        $errors[] = 'Choose 0, 2, or 4 decimal places.';
    }
    if ($operator !== '' && !in_array($operator, ['A', 'S', 'M', 'D'], true)) {
        $errors[] = 'Select a valid operation.';
    }
    if (!in_array($conversion, ['none', 'kilometers_to_miles'], true)) {
        $errors[] = 'Select a valid conversion.';
    }

    if (isset($_POST['submit']) && $errors === []) {
        $calculationResult = calculate($number1, $operator, $number2);
        if (is_numeric($calculationResult)) {
            $calculationResult = number_format(
                round((float) $calculationResult, $decimalPrecision),
                $decimalPrecision,
                '.',
                ''
            );
        }

        if ($conversion === 'kilometers_to_miles') {
            $conversionResult = number_format(
                round(kilometersToMiles($number1), $decimalPrecision),
                $decimalPrecision,
                '.',
                ''
            );
        }
    }
}
?>

<?php if ($isPost): ?>
    <p>Request method check: <?= $_SERVER['REQUEST_METHOD'] ?></p>
    <p>Submit button check: <?= isset($_POST['submit']) ? 'set' : 'not set' ?></p>
    <?php if ($errors !== []): ?>
        <div role="alert">
            <h2>Please correct the following:</h2>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= escapeHtml($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <?php if (isset($_POST['submit']) && $errors === []): ?>
        <p>Your profile has been saved.</p>
        <h2>Submitted details</h2>
        <dl>
            <dt>Name</dt>
            <dd><?= escapeHtml(makeFullName($firstName, $lastName)) ?></dd>

            <dt>Address</dt>
            <dd><?= escapeHtml(makeAddress($street, $houseNumber, $postalCode, $city)) ?></dd>

            <?php if ($addition !== ''): ?>
                <dt>Address addition</dt>
                <dd><?= escapeHtml($addition) ?></dd>
            <?php endif; ?>

            <?php if ($phone !== ''): ?>
                <dt>Phone number</dt>
                <dd><?= escapeHtml($phone) ?></dd>
            <?php endif; ?>

            <?php if ($phone2 !== ''): ?>
                <dt>Second phone number</dt>
                <dd><?= escapeHtml($phone2) ?></dd>
            <?php endif; ?>

            <dt>E-mail address</dt>
            <dd><?= escapeHtml($email) ?></dd>

            <dt>Favorite calculator function</dt>
            <dd><?= escapeHtml($favoriteFunctionName) ?></dd>

            <dt>Calculation result</dt>
            <dd>
                <?= escapeHtml($calculationResult) ?>
                <?php if (is_numeric($calculationResult)): ?>
                    (<?= $decimalPrecision ?> decimal places)
                <?php endif; ?>
            </dd>

            <?php if ($conversion === 'kilometers_to_miles'): ?>
                <dt>Kilometers to miles result</dt>
                <dd><?= escapeHtml($conversionResult) ?> miles (<?= $decimalPrecision ?> decimal places)</dd>
            <?php endif; ?>
        </dl>
    <?php endif; ?>
<?php endif; ?>

<form method="post" action="">

    <fieldset>
        <legend>Contactinformation</legend>

        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name" required>
        <br><br>

        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" required>
        <br><br>

        <label for="street">Street:</label>
        <input type="text" id="street" name="street" required>
        <br><br>

        <label for="house_number">House Number:</label>
        <input type="number" id="house_number" name="house_number" required>
        <br><br>

        <label for="addition">Addition:</label>
        <input type="text" id="addition" name="addition">
        <br><br>

        <label for="postal_code">Postal Code:</label>
        <input type="text" id="postal_code" name="postal_code" required>
        <br><br>

        <label for="city">City:</label>
        <input type="text" id="city" name="city" required>
        <br><br>

        <label for="phone">Phone Number:</label>
        <input type="tel" id="phone" name="phone">
        <br><br>

        <label for="phone2">Second Phone Number:</label>
        <input type="tel" id="phone2" name="phone2">
        <br><br>

        <label for="email">E-mail Address:</label>
        <input type="email" id="email" name="email" required>
        <br><br>

    </fieldset>

    <br>

    <fieldset>
        <legend>Calculator Preferences</legend>

        <label for="favorite_function">Favorite Function:</label>
        <select id="favorite_function" name="favorite_function">
            <option value="A">Addition</option>
            <option value="D">Division</option>
            <option value="K">Km to Miles</option>
        </select>
        <br><br>

        <label for="conversion">Optional Conversion:</label>
        <select id="conversion" name="conversion">
            <option value="none" <?= $conversion === 'none' ? 'selected' : '' ?>>No conversion</option>
            <option value="kilometers_to_miles" <?= $conversion === 'kilometers_to_miles' ? 'selected' : '' ?>>Kilometers to miles</option>
        </select>
        <br><br>

        <label for="decimal_places">Number of Decimal Places:</label>
        <select id="decimal_places" name="decimal_places">
            <option value="0" <?= $decimalPlaces === '0' ? 'selected' : '' ?>>0</option>
            <option value="2" <?= $decimalPlaces === '2' ? 'selected' : '' ?>>2</option>
            <option value="4" <?= $decimalPlaces === '4' ? 'selected' : '' ?>>4</option>
        </select>
        <br><br>

        <label for="number1">Number 1 / Kilometers:</label>
        <input type="number" id="number1" name="number1" step="any" required>
        <br><br>

        <label for="operator">Operation:</label>
        <select id="operator" name="operator">
            <option value="A">Addition (+)</option>
            <option value="S">Subtraction (-)</option>
            <option value="M">Multiplication (*)</option>
            <option value="D">Division (/)</option>
        </select>
        <br><br>

        <label for="number2">Number 2:</label>
        <input type="number" id="number2" name="number2" step="any" required>
        <br><br>

    </fieldset>

    <br>

    <button type="submit" name="submit" value="1">
        Save Profile
    </button>

</form>

</body>
</html>

