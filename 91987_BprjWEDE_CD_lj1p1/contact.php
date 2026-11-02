<?php
// Define the page settings and field names used by validation and output.
$pageTitle = 'Contact | MyWebsite';
$pageClass = 'contact-page';
$contactFields = [
    'gender' => 'Gender',
    'first_name' => 'First name',
    'last_name' => 'Last name',
    'email' => 'Email',
    'favorite_website' => 'Favourite website',
    'birthday_day' => 'Birthday day',
    'birthday_month' => 'Birthday month',
    'birthday_year' => 'Birthday year',
];
$formValues = array_fill_keys(array_keys($contactFields), '');
$formSubmitted = $_SERVER['REQUEST_METHOD'] === 'POST';
$formErrors = [];

if ($formSubmitted) {
    // Read submitted fields and show a custom error for every empty value.
    foreach ($contactFields as $field => $label) {
        $postedValue = $_POST[$field] ?? '';
        $formValues[$field] = is_string($postedValue) ? trim($postedValue) : '';

        if ($formValues[$field] === '') {
            $formErrors[$field] = 'Please enter your ' . strtolower($label) . '.';
        }
    }

    // Accept names made of letters, spaces, apostrophes and hyphens.
    foreach (['first_name' => 'First name', 'last_name' => 'Last name'] as $field => $label) {
        if ($formValues[$field] !== '' && preg_match("/^[\\p{L}\\p{M} '-]+$/u", $formValues[$field]) !== 1) {
            $formErrors[$field] = $label . ' can contain letters only.';
        }
    }

    // Check that the selected gender, email and website have valid formats.
    if ($formValues['gender'] !== '' && !in_array($formValues['gender'], ['Male', 'Female', 'Other'], true)) {
        $formErrors['gender'] = 'Please select a valid gender.';
    }
    if ($formValues['email'] !== '' && !filter_var($formValues['email'], FILTER_VALIDATE_EMAIL)) {
        $formErrors['email'] = 'Please enter a valid email address.';
    }
    if ($formValues['favorite_website'] !== '' && !filter_var($formValues['favorite_website'], FILTER_VALIDATE_URL)) {
        $formErrors['favorite_website'] = 'Please enter a valid website URL, including https://.';
    }

    // Validate the birthday parts together as a real calendar date.
    $birthdayParts = [
        $formValues['birthday_day'],
        $formValues['birthday_month'],
        $formValues['birthday_year'],
    ];
    if (!in_array('', $birthdayParts, true)) {
        $day = filter_var($formValues['birthday_day'], FILTER_VALIDATE_INT);
        $month = filter_var($formValues['birthday_month'], FILTER_VALIDATE_INT);
        $year = filter_var($formValues['birthday_year'], FILTER_VALIDATE_INT);
        if ($day === false || $month === false || $year === false || !checkdate((int) $month, (int) $day, (int) $year)) {
            $formErrors['birthday_day'] = 'Please enter a valid birthday.';
            unset($formErrors['birthday_month'], $formErrors['birthday_year']);
        }
    }
}

// Load the shared header and navigation after processing the form.
require __DIR__ . '/header.php';
?>

<!-- Display form responses and errors above the contact form after submission. -->
<section class="panel contact-panel">
    <p class="eyebrow">This will be the contact page</p>
    <h1 class="page-title">Contact</h1>
    <p>
        please fill the form below to see your answers here...
    </p>
    <?php if ($formSubmitted): ?>
        <?php if ($formErrors !== []): ?>
            <div class="error contact-errors" role="alert">
                <p>Please correct the following:</p>
                <ul>
                    <?php foreach ($formErrors as $message): ?>
                        <li><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <section class="submitted-contact" aria-labelledby="submitted-contact-title">
            <h3 id="submitted-contact-title">Submitted information</h3>
            <ul>
                <?php foreach ($contactFields as $field => $label): ?>
                    <?php
                    $displayValue = $formValues[$field];
                    if ($field === 'birthday_day') {
                        $displayValue = implode('/', [
                            $formValues['birthday_day'] !== '' ? $formValues['birthday_day'] : '—',
                            $formValues['birthday_month'] !== '' ? $formValues['birthday_month'] : '—',
                            $formValues['birthday_year'] !== '' ? $formValues['birthday_year'] : '—',
                        ]);
                        $label = 'Birthday (day/month/year)';
                    } elseif (in_array($field, ['birthday_month', 'birthday_year'], true)) {
                        continue;
                    }
                    ?>
                    <li>
                        <strong><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>:</strong>
                        <?= $displayValue !== '' ? htmlspecialchars($displayValue, ENT_QUOTES, 'UTF-8') : htmlspecialchars($formErrors[$field] ?? 'No value provided.', ENT_QUOTES, 'UTF-8') ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <!-- Each labelled field is required and keeps its value after submission. -->
    <h2>Contact form</h2>
    <form class="site-form contact-form" method="post" action="contact.php">
        <div class="contact-form-grid">
            <div class="form-group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" required>
                    <option value="">Select your gender</option>
                    <?php foreach (['Male', 'Female', 'Other'] as $gender): ?>
                        <option value="<?= htmlspecialchars($gender, ENT_QUOTES, 'UTF-8') ?>" <?= $formValues['gender'] === $gender ? 'selected' : '' ?>>
                            <?= htmlspecialchars($gender, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="first_name">First name</label>
                <input type="text" id="first_name" name="first_name" pattern="[\p{L}\p{M} '\-]+" title="Use letters only; spaces, apostrophes and hyphens are allowed." autocomplete="given-name" value="<?= htmlspecialchars($formValues['first_name'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="form-group">
                <label for="last_name">Last name</label>
                <input type="text" id="last_name" name="last_name" pattern="[\p{L}\p{M} '\-]+" title="Use letters only; spaces, apostrophes and hyphens are allowed." autocomplete="family-name" value="<?= htmlspecialchars($formValues['last_name'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($formValues['email'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="form-group">
                <label for="favorite_website">Favourite website</label>
                <input type="url" id="favorite_website" name="favorite_website" value="<?= htmlspecialchars($formValues['favorite_website'], ENT_QUOTES, 'UTF-8') ?>" placeholder="https://example.com" required>
            </div>
            <fieldset class="birthday-fieldset">
                <legend>Birthday</legend>
                <div class="birthday-inputs">
                    <div class="form-group">
                        <label for="birthday_day">Day</label>
                        <input type="number" id="birthday_day" name="birthday_day" min="1" max="31" value="<?= htmlspecialchars($formValues['birthday_day'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="birthday_month">Month</label>
                        <input type="number" id="birthday_month" name="birthday_month" min="1" max="12" value="<?= htmlspecialchars($formValues['birthday_month'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="birthday_year">Year</label>
                        <input type="number" id="birthday_year" name="birthday_year" min="1900" max="<?= date('Y') ?>" value="<?= htmlspecialchars($formValues['birthday_year'], ENT_QUOTES, 'UTF-8') ?>" required>
                    </div>
                </div>
            </fieldset>
        </div>
        <div class="contact-form-buttons">
            <button class="contact-submit-btn" type="submit">Submit</button>
            <button class="contact-reset-btn" type="reset">Reset</button>
        </div>
    </form>
</section>

    <!-- Clear both the form controls and displayed response when Reset is clicked. -->
    <script>
        const contactForm = document.querySelector('.contact-form');
        contactForm.addEventListener('reset', (event) => {
            event.preventDefault();
            contactForm.querySelectorAll('input').forEach((input) => {
                input.value = '';
            });
            contactForm.querySelector('select').selectedIndex = 0;
            document.querySelectorAll('.contact-errors, .submitted-contact').forEach((element) => {
                element.remove();
            });
        });
    </script>

    <!-- Close the shared page layout and display its footer. -->
    <?php require __DIR__ . '/footer.php'; ?>
