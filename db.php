<?php
    try{
        $config = new mysqli('127.0.0.1','root','','middleware-db');
        if($config){
            echo 'Connection Successful';
        }
    }catch(Exception $e){
        echo 'Error'.$e->getMessage();
    }
?>  