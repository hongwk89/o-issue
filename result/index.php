<?php
error_reporting( E_ALL );
ini_set( "display_errors", 1 );
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <?php include $_SERVER['DOCUMENT_ROOT'].'/include/head.php'?>
    <link rel='stylesheet' href='/assets/dist/css/main.css'>
    <title>OI</title>
</head>
<body>
    <main>
        <?php include $_SERVER['DOCUMENT_ROOT'].'/main/include/nav.php'?>
        <div id="content">
            <?php include $_SERVER['DOCUMENT_ROOT'].'/main/include/result.php'?>
            <?php include $_SERVER['DOCUMENT_ROOT'].'/main/include/reply.php'?>
            <?php include $_SERVER['DOCUMENT_ROOT'].'/main/include/menu.php'?>
        </div>
    </main>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src='/assets/dist/js/main.js'></script>
</body>
</html>