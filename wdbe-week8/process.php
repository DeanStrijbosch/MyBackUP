<?php

session_start();

require_once __DIR__ . "/inc/functions.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'] ?? '';

    echo "Hello, " . htmlspecialchars($name);

} else {

    echo "Invalid request.";

}

?>