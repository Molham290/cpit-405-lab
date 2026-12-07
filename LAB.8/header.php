<?php
// shared page top, imported with include in every page
// $pageTitle is set by the page before including this file
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $pageTitle; ?> | LAB.8 PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="<?php echo isset($_COOKIE["theme"]) && $_COOKIE["theme"] === "dark" ? "dark" : ""; ?>">
    <header>
        <h1>LAB.8 &mdash; PHP</h1>
        <p>Molham Waleed (2338908) &mdash; CPIT-405</p>
        <nav>
            <a href="index.php">Basics</a>
            <a href="form.php">Forms</a>
            <a href="session.php">Sessions</a>
            <a href="cookies.php">Cookies</a>
            <a href="databases.php">Databases</a>
            <a href="homework/order.php">Homework</a>
        </nav>
    </header>
    <main>
