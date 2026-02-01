<?php

    if(!isset($_COOKIE['is_login'])){
        header('location: ../Auth/login.php');
        exit;
    }else{
        if($_COOKIE['role']==0){
            header('location: ..Client/index.php');
            exit;
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Welcome to admin dashboard</h3>
    <a href="../Auth/logout.php">logout</a>
</body>
</html>