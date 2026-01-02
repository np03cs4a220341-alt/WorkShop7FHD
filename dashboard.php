<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = $_COOKIE['theme'] ?? 'light';
$bg = ($theme == 'dark') ? '#000' : '#f4f4f4';
$color = ($theme == 'dark') ? '#fff' : '#000';
$cardBg = ($theme == 'dark') ? '#1e1e1e' : '#ffffff';
$linkColor = ($theme == 'dark') ? '#66b2ff' : '#007bff';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: <?= $bg ?>;
            color: <?= $color ?>;
        }

        .container {
            width: 400px;
            margin: 100px auto;
            padding: 20px;
            background-color: <?= $cardBg ?>;
            border-radius: 5px;
            text-align: center;
            box-shadow: 0 0 5px rgba(0,0,0,0.2);
        }

        a {
            text-decoration: none;
            color: <?= $linkColor ?>;
            font-weight: bold;
            margin: 0 10px;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Welcome, <?= $_SESSION['student_id'] ?></h2>

    <a href="preference.php">Change Theme</a> |
    <a href="logout.php">Logout</a>
</div>

</body>
</html>
