<?php require_once __DIR__ . '/../config.php'; ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Luxeora | Jewelry for Every Celebration') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Jost:wght@300;400;500&display=swap"
        rel="stylesheet">
    <link rel="shortcut icon" href="assets/img/img7.jpg" type="image/x-icon">    
    <link rel="stylesheet" href="assets/style.css?v=1">
</head>

<body>
    <?php if ($MAXOFF): ?><a class="top" href="index.php?f=sale#products">✦ Christmas Special Sale: up to <?= $MAXOFF ?>%
            off selected jewelry ✦</a><?php endif ?>
    <header><a class="logo" href="index.php">Luxeora</a><button id="menu" aria-label="Menu">☰</button>
        <nav><a href="index.php">Home</a><a href="about.php">About</a><a href="index.php#products">Products</a><a
                href="index.php#pricing">Pricing</a><a href="faq.php">FAQ</a></nav>
        <a class="cartbtn" href="checkout.php">Bag (<span id="count">0</span>)</a>
    </header>
    <main>