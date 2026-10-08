<?php

function getPageTitle($title)
{
    return $title . " - My Mini Site";
}

function sayHello($name)
{
    return "Hello, " . $name . "!";
}

function addNumbers($a, $b)
{
    return $a + $b;
}

function getCurrentYear()
{
    return date("Y");
}

function isLoggedIn()
{
    return isset($_SESSION['user']);
}


function calculate($firstNumber, $secondNumber, $operator)
{
    switch ($operator) {
        case "+":
            return $firstNumber + $secondNumber;

        case "-":
            return $firstNumber - $secondNumber;

        case "*":
            return $firstNumber * $secondNumber;

        case "/":
            if ($secondNumber === 0.0) {
                return null;
            }

            return $firstNumber / $secondNumber;
    }

    return null;
}

function validateNumber($value, $fieldName, &$errors)
{
    if (!array_key_exists($fieldName, $_POST) || $value === "") {
        $errors[] = ucfirst(str_replace("_", " ", $fieldName)) . " is required.";
        return false;
    }

    if (!is_string($value) || !is_numeric(trim($value))) {
        $errors[] = ucfirst(str_replace("_", " ", $fieldName)) . " must be numeric.";
        return false;
    }

    return true;
}



