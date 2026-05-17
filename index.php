<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="index.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <label>Username: </label>
        <input type="text" name="username" style="margin-bottom: 10px;">
        <br>
        <label>Password: </label>
        <input type="password" name="password" style="margin-left: 4px;">
        <br>
        <button id="login">Log in</button>
    </form>
</body>
</html>
<?php

    foreach($_POST as $key => $value){
        echo"{$key} = {$value} <br>";
    }

    if(isset($_POST["login"])){

        $username = $_POST["username"];
        $password = $_POST["password"];

        if(empty($username)){
            echo"Username is missing";
        }
        elseif(empty($password)){
            echo"Password is missing";
        }
        else{
            echo"Hello {$username}";
        }
    }
?>