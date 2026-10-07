<?php
function escapeHtml($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function makeFullName($firstName, $lastName): string
{
    return trim($firstName . ' ' . $lastName);
}

function makeAddress($street, $houseNumber, $postalCode, $city): string
{
    $streetAddress = trim($street . ' ' . $houseNumber);
    $cityAddress = trim($postalCode . ' ' . $city);

    return trim($streetAddress . ', ' . $cityAddress, ', ');
}

function calculate($number1, $operator, $number2)
{
    $number1 = (float) $number1;
    $number2 = (float) $number2;

    switch ($operator) {
        case 'A':
            return $number1 + $number2;
        case 'S':
            return $number1 - $number2;
        case 'M':
            return $number1 * $number2;
        case 'D':
            if ($number2 == 0.0) {
                return 'Cannot divide by zero.';
            }

            return $number1 / $number2;
        default:
            return 'Please select a valid operation.';
    }
}

function kilometersToMiles($kilometers): float
{
    return (float) $kilometers * 0.621371;
}