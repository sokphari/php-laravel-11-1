<?php
    include('../db.php');
    session_start();
    if(isset($_POST['register'])){
        try{

        $username = htmlspecialchars($_POST['username']); //<>$@&<<script></script>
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
    if(isset($_POST['login'])){
        global $config;
        try{
            if(!filter_var($_POST['email'],FILTER_VALIDATE_EMAIL));
            $email = $_POST['email'];
            $password = $_POST['password'];

            #query select data
            $select = "SELECT `email`,`password`,`role` FROM `session-tb` 
            WHERE `email`='$email' AND `password`='$password'";
            
            #excecute code 
            $result = $config->query($select);
            if(mysqli_num_rows($result)>0){
                $user = $result->fetch_assoc();
                // $user = mysqli_fetch_assoc($result);
                $_SESSION['is_login'] = $user['email'];
                $_SESSION['role']     = $user['role'];
                if($user['role'] != 0){
                    header('location: ../Admin/index.php');
                    exit;
                }else{
                    header('location: ../Client/index.php');
                    exit;
                }
            }else{
                header('location: register.php');
            }

        }catch(Exception $e){
            echo 'error'.$e->getMessage();
        }
    }