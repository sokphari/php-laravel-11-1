<?php

try{
    $config = new mysqli('127.0.0.1','root','','middleware-db');
    // echo 'config success';
}catch(Exception $e){
    echo 'error config'.$e->getMessage();
}