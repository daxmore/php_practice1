<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Our Application</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            background-color: #0f172a;
            color: #fff;
            overflow-x: hidden;
        }
        .nav-container {
            position: relative;
            filter: url('#gooey-nav-filter');
        }
        .gooey-blob {
            position: absolute;
            background-color: #4f46e5;
            border-radius: 9999px;
            z-index: -1;
            top: 0;
            left: 0;
        }
        .nav-item.nav-link {
            position: relative;
            z-index: 1;
            transition: color 0.3s;
        }
        .jumbotron {
            background-color: transparent;
        }
        .wrapper {
            width: 600px;
            margin: 0 auto;
            padding-top: 100px;
        }
    </style>
</head>
<body class="text-white">

    <svg class="position-absolute" style="width:0; height:0;">
        <defs>
            <filter id="gooey-nav-filter">
                <feGaussianBlur in="SourceGraphic" stdDeviation="8" result="blur" />
                <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 18 -7" result="goo" />
                <feBlend in="SourceGraphic" in2="goo" />
            </filter>
        </defs>
    </svg>

    <nav class="fixed-top navbar navbar-expand justify-content-center py-2" style="background-color: rgba(15, 23, 42, 0.5); backdrop-filter: blur(10px);">
        <div class="nav-container d-flex position-relative">
            <div class="gooey-blob"></div>
            <a href="index.php" class="nav-item nav-link mx-2 px-3 py-2 click-spark-button">Home</a>
            <?php if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                <a href="logout.php" class="nav-item nav-link mx-2 px-3 py-2 click-spark-button">Logout</a>
                <a href="products.php" class="nav-item nav-link mx-2 px-3 py-2 click-spark-button">Dashboard</a>
            <?php else: ?>
                <a href="register.php" class="nav-item nav-link mx-2 px-3 py-2 click-spark-button">Register</a>
                <a href="login.php" class="nav-item nav-link mx-2 px-3 py-2 click-spark-button">Login</a>
            <?php endif; ?>
        </div>
    </nav>

    <!-- Threading Background -->
    <canvas id="threading-background" class="position-fixed" style="top:0; left:0; width:100%; height:100%; z-index: -2;"></canvas>

    <!-- Ribbons Follower Container -->
    <div id="ribbons-follower" class="position-fixed" style="top:0; left:0; width:100%; height:100%; pointer-events:none; z-index: 9999;"></div>

    <main class="container-fluid p-0">
