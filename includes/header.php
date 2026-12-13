<?php
require_once __DIR__ . '/../app/csrf.php';
$pageTitle = $pageTitle ?? "Home";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> | ServiceHub
    </title>

    <link rel="stylesheet" href="/servicehub/public/css/style.css">
</head>

<body>
