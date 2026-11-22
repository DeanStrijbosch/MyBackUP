# Recap -- PHP Basics from Calculator++

[Table of Contents](02_Table_of_Contents.md) | [Schedule](01_Schedule.md) | [Next: week 1](04_Week_01_Databases_and_Tools.md)

This introductory recap reviews knowledge from Calculator++. It is not an extra teaching week: use these sections for a brief refresher at the start of RadioGaga and look for additional explanations only where you need them.

## Backend and PHP

The **frontend** is what the visitor sees and uses in the browser. The **backend** processes data behind the scenes, for example a form, a calculation, or a database query. PHP runs on the server. The browser eventually receives the HTML produced by PHP.

```php
<?php
$name = 'RadioGaga';
echo '<h1>' . $name . '</h1>';
```

## Variables and types

A variable stores a value and starts with `$` in PHP. PHP determines the type at runtime based on the value:

```php
$albumTitle = 'A Night at the Opera'; // string
$trackCount = 3;                     // int
$durationInMinutes = 4.5;            // float
$isAvailable = true;                 // bool
```

Arrays and `null` are also commonly used types. A form value is usually text, even when the visitor enters digits. Validate and convert input before using it in calculations.

## Operators

Arithmetic operators include `+`, `-`, `*`, `/`, and `%` (remainder after division). Comparison operators such as `==`, `!=`, `<`, `>`, `<=`, and `>=` compare values and return `true` or `false`. `===` and `!==` compare both value and type; use them where possible.

```php
$discountedPrice = $price - $discount;
$total = $price * $quantity;
$isFree = $price === 0;
$hasTracks = $trackCount > 0;
```

## Conditionals

With `if`, `elseif`, and `else`, PHP chooses which part of the code to run:

```php
if ($trackCount === 0) {
    echo 'This album does not have any tracks yet.';
} elseif ($trackCount === 1) {
    echo 'This album has one track.';
} else {
    echo 'This album has multiple tracks.';
}
```

## `$_GET` and `$_POST`

`$_GET` contains values from the URL, for example `playlist.php?album_id=2`. Use it when a selection may be part of a link or bookmark. `$_POST` contains values from a form body, such as a submitted calculation. Neither is automatically trustworthy: validate all input.

| | `$_GET` | `$_POST` |
|---|---|---|
| Where does the value come from? | URL query string | Form body |
| Typical use in this project | Selecting an album | Submitting a form value |
| Visible in the URL? | Yes | No |

Do not hide sensitive data in `$_POST`; HTTPS and appropriate security are still needed.

## Functions and return values

A function groups reusable code. Parameters pass values to a function; `return` gives a result back to the caller.

```php
function calculateTotal(float $price, float $discount): float
{
    return $price - $discount;
}

$total = calculateTotal(12.50, 2.00);
```

`echo` displays output. PHP also has built-in functions such as `pow()` and `sqrt()`. In RadioGaga, functions will retrieve data and pass results to other functions.

## Reusing files

`include` and `require` insert another PHP file. Use `require_once` for a required file that should only be loaded once, such as a file with shared functions. `require` stops with an error if the file is missing; `include` issues a warning and attempts to continue.

```php
require_once __DIR__ . '/inc/functions.php';
```

## Ready for RadioGaga?

- Can you explain what backend code does and where PHP runs?
- Can you recognize variables, types, operators, and conditionals?
- Can you choose between `$_GET` and `$_POST` and validate input?
- Can you explain what a parameter and a return value do?
- Can you explain why a shared PHP file is loaded with `require_once`?

---

[Previous](02_Table_of_Contents.md) | [Next: week 1](04_Week_01_Databases_and_Tools.md)
