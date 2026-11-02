<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Set the page encoding, responsive viewport, author and unique title. -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Dean Strijbosch">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="site-shell">
    <!-- This shared header gives every page the same navigation links. -->
    <header class="site-header">
        <a class="site-brand" href="index.php">MyWebsite</a>
        <nav class="site-nav" aria-label="Main navigation">
            <a href="index.php">Home</a>
            <a href="projects.php">Projects</a>
            <a href="converter.php">Converter</a>
            <a href="calculator.php">Calculator</a>
            <a href="contact.php">Contact</a>
        </nav>
    </header>
    <!-- Page-specific content is inserted inside this main element. -->
    <main class="site-content <?= isset($pageClass) ? htmlspecialchars($pageClass, ENT_QUOTES, 'UTF-8') : '' ?>">
