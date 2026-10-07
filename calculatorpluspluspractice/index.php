<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forms</title>
</head>
<body>
    <h1>Sign up</h1>

    <form action="index.php" method="post">
        <fieldset>
            <legend>Personal information</legend>

            <p>
                <span>Gender:</span>
                <label>
                    <input type="radio" name="gender" value="male" required>
                    Male
                </label>
                <label>
                    <input type="radio" name="gender" value="female">
                    Female
                </label>
            </p>

            <p>
                <label for="first-name">Your name:</label>
                <input
                    type="text"
                    id="first-name"
                    name="first_name"
                    autocomplete="given-name"
                    pattern="[A-Za-zÀ-ÖØ-öø-ÿ '-]{2,50}"
                    minlength="2"
                    maxlength="50"
                    required
                >
            </p>

            <p>
                <label for="last-name">Your lastname:</label>
                <input
                    type="text"
                    id="last-name"
                    name="last_name"
                    autocomplete="family-name"
                    pattern="[A-Za-zÀ-ÖØ-öø-ÿ '-]{2,50}"
                    minlength="2"
                    maxlength="50"
                    required
                >
            </p>

            <p>
                <label for="email">Your e-mail:</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    autocomplete="email"
                    maxlength="254"
                    required
                >
            </p>

            <p>
                <label for="birth-date">Date of Birth:</label>
                <input
                    type="date"
                    id="birth-date"
                    name="birth_date"
                    autocomplete="bday"
                    min="1900-01-01"
                    max="2026-09-15"
                    required
                >
            </p>

            <p>
                <label for="country">Country:</label>
                <select id="country" name="country" autocomplete="country" required>
                    <option value="">Choose a country</option>
                    <option value="netherlands">The Netherlands</option>
                    <option value="belgium">Belgium</option>
                    <option value="germany">Germany</option>
                    <option value="france">France</option>
                    <option value="united-kingdom">United Kingdom</option>
                </select>
            </p>

            <p>
                <label for="additional-information">Additional information:</label><br>
                <textarea
                    id="additional-information"
                    name="additional_information"
                    rows="5"
                    cols="35"
                    maxlength="500"
                ></textarea>
            </p>

            <p>
                <label>
                    <input type="checkbox" name="newsletter" value="yes">
                    Newsletter
                </label>
            </p>

            <button type="submit">Send</button>
            <button type="reset">Reset</button>
        </fieldset>
    </form>
</body>
</html>