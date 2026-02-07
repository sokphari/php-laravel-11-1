<?php
    include('../db.php');
    if(isset($_POST['register'])){
        try{

        $username = htmlspecialchars($_POST['username']);
        if(!filter_var($_POST['email'],FILTER_VALIDATE_EMAIL));
        $email = $_POST['email'];
        $gender = htmlspecialchars($_POST['gender']);
        $password = $_POST['password'];

        #query insert sql
        $insert = "INSERT INTO `session-tb` 
        (`username`,`email`,`gender`,`password`)
        values 
        ('$username','$email','$gender','$password');
        ";
        #qeury excecute data to db
        $result = $config->query($insert);
        if(!$result){
            echo 'logic error';
        }else{
            header('location: login.php');
            exit;
        }

        }catch(Exception $e){
            echo 'Error'.$e->getMessage();
        }
    }