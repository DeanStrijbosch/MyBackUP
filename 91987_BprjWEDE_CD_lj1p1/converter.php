<?php
// Set the browser title and list each conversion with its label and units.
$pageTitle = 'Converter | MyWebsite';
$inputValue = '';
$conversion = 'c-to-f';
$converted = null;
$error = '';
$conversionOptions = [
    'c-to-f' => ['Celsius to Fahrenheit', '°C', '°F'],
    'f-to-c' => ['Fahrenheit to Celsius', '°F', '°C'],
    'euro-to-dkk' => ['Euro to Danish Krone', 'EUR', 'DKK'],
    'dkk-to-euro' => ['Danish Krone to Euro', 'DKK', 'EUR'],
    'kg-to-lb' => ['Kilograms to Pounds', 'kg', 'lb'],
    'lb-to-kg' => ['Pounds to Kilograms', 'lb', 'kg'],
    'cm-to-in' => ['Centimeters to Inches', 'cm', 'in'],
    'in-to-cm' => ['Inches to Centimeters', 'in', 'cm'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read the submitted value and conversion direction from the form.
    $inputValue = trim($_POST['temperature'] ?? '');
    $conversion = $_POST['direction'] ?? '';

    if ($inputValue === '' || !is_numeric($inputValue) || !is_finite((float) $inputValue)) {
        $error = 'Enter a valid number.';
    } elseif (!isset($conversionOptions[$conversion])) {
        $error = 'Choose a valid conversion.';
    } else {
        $value = (float) $inputValue;

        // Use the selected formula to convert the entered number.
        switch ($conversion) {
            case 'c-to-f':
                $converted = ($value * 9 / 5) + 32;
                break;
            case 'f-to-c':
                $converted = ($value - 32) * 5 / 9;
                break;
            case 'euro-to-dkk':
                $converted = $value * 1.47;
                break;
            case 'dkk-to-euro':
                $converted = $value / 1.47;
                break;
            case 'kg-to-lb':
                $converted = $value * 2.20462;
                break;
            case 'lb-to-kg':
                $converted = $value / 2.20462;
                break;
            case 'cm-to-in':
                $converted = $value / 2.54;
                break;
            case 'in-to-cm':
                $converted = $value * 2.54;
                break;
        }

        if (!is_finite($converted)) {
            $converted = null;
            $error = 'The converted value is too large to display.';
        }
    }
}

// Add the shared navigation and page structure.
require __DIR__ . '/header.php';
?>

<!-- The form lets the visitor select a conversion and enter a value. -->
<section class="panel tool-panel">
    <h1 class="page-title">Converter</h1>
    <p class="eyebrow">A simple PHP tool</p>
    <p>Convert the value between different units.</p>

    <form class="site-form" method="post">
        <div class="form-group">
            <label for="temperature">Value</label>
            <input
                type="number"
                id="temperature"
                name="temperature"
                step="any"
                value="<?= htmlspecialchars($inputValue, ENT_QUOTES, 'UTF-8') ?>"
                required
            >
        </div>
        <div class="form-group">
            <label for="direction">Conversion</label>
            <select id="direction" name="direction">
                <?php foreach ($conversionOptions as $value => [$label]): ?>
                    <option value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>" <?= $conversion === $value ? 'selected' : '' ?>>
                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button class="calculate-btn" type="submit">Convert</button>
    </form>

    <!-- Show either the validation error or the formatted conversion result. -->
    <?php if ($error !== ''): ?>
        <p class="error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php elseif ($converted !== null): ?>
        <?php [$label, $fromUnit, $toUnit] = $conversionOptions[$conversion]; ?>
        <p class="result" role="status"><?= htmlspecialchars($inputValue, ENT_QUOTES, 'UTF-8') ?> <?= $fromUnit ?> = <?= number_format($converted, 2) ?> <?= $toUnit ?></p>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/footer.php'; ?>
