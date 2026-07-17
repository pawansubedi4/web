<?php
error_reporting(E_ERROR);
try{
    $connection =new mysqli('localhost','root',''); 
    if($connection->connect_errno!=0){
        throw new Exception('database connection error');
    }
    $sql ="create database db_sdc_pawan";
    if ($connection->query($sql)){
      echo "database created";  
    }
}catch(Exception $ex){
    die($ex->getmessage());
}
?>
