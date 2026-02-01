<?php
    include('../db.php');
    if(isset($_POST['register'])){
        $name = $_POST['name'];
        $gender = $_POST['gender'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $insert = "INSERT INTO `users-tb`
        (`name`,`gender`,`email`,`password`)
        values ('$name','$gender','$email','$password')
        ";
        $res = mysqli_query($config,$insert);
        if($res){
            header('location: ../Auth/login.php');
        }else{
            header('location: ../Auth/register.php');
        }
    }
    if(isset($_POST['login'])){
        $email = $_POST['email'];
        $password = $_POST['password'];
        #sql query select
        $select = " SELECT `email`,`password`,`role` FROM `users-tb` 
        WHERE `email`='$email' AND `password`='$password'";
        #excecute code to db
        $res = $config->query($select);
        if(mysqli_num_rows($res)>0){
            $user = $res->fetch_assoc();
            setcookie('is_login',$user['email'],time()+3600,'/');
            setcookie('role',$user['role'],time()+3600,'/');
            if($user['role']==0){
                header('location: ../Client/index.php');
                exit;
            }else{
                header('location: ../Admin/dashboard.php');
                exit;
            }
        }else{
            header('location: ../Auth/login.php');
        }

    }
?>
<!-- 60 * 60   -->