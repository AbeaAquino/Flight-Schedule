<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Schedule - Professional System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Flight Schedule</h1>
        <p>
            <?php 
            $currentTime = new DateTime('now', new DateTimeZone('Asia/Manila'));
            echo $currentTime->format('l, F j, Y - g:i A');
            ?>
        </p>
    </header>