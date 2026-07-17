<?php
error_reporting(E_ERROR);
    // Database creation
    // try{
    //     $connection =new mysqli('localhost','root',''); 
    //     if($connection->connect_errno!=0){
    //         throw new Exception('database connection error');
    //     }
    //     $sql ="create database dbcollage";
    //     if ($connection->query($sql)){
    //     echo "database created";  
    //     }
    // }catch(Exception $ex){
    //     die($ex->getmessage());
    // }
    // table creation
    // try{
    // $connection1=new mysqli('localhost','root','','dbcollage');
    // if($connection1->connect_errno!=0){
    //     throw new Exception('database connection error');
    // }
    // $sql1 = "create table student(
    // id int primary key auto_increment,
    // name varchar(20) not null,
    // email varchar(20),
    // phone varchar(20),
    // course varchar(20),
    // username varchar(20) unique,
    // password varchar(20),
    // semester int)";
    //     if($connection1 -> query($sql1) == true){
    //         echo "Table Created Successfully";
    //     }else{
    //         throw new Exception('Table Creation Failed');
    //     }
    // }catch(Exception $ex){
    //     die($ex -> getMessage());
    // }
    // record inserted
    //     $sql2 = "insert into student(name,email,phone,course,username,password,semester)
    //     values('pawan','pawan1@gmail.com','98473827481','bim','pawan','passwoed1',1),
    //     ('parbin','parbin@gmail.com','9847382282','bim','parbin','passwoed2',2),
    //     ('ram','ram@gmail.com','98473828483','bim','ram','passwoed3',3),
    //     ('hari','hari@gmail.com','98473826484','bim','hari','passwoed4',4)";
    // try{
    //     if($connection1 -> query($sql2) == true){
    //         echo "record inserted successfully";
    //     }else{
    //         throw new Exception('failed to insert record');
    //     }
    // }catch(Exception $ex){
    //     die($ex -> getMessage());
    // }
    // fetch data from table;
    // try{
    //     $connection1=new mysqli('localhost','root','','dbcollage');
    //     if($connection1->connect_errno!=0){
    //         throw new Exception('database connection error');
    //     }
    //     $sql3 = "SELECT * FROM student";
    //     $result = $connection1 -> query($sql3);
    //     $data = [];
    //     if($result -> num_rows > 0){
    //         while ($row = $result -> fetch_assoc()){
    //             array_push($data,$row);
    //         }
    //     }
    //     print_r($data);
    // }catch(Exception $ex){
    //     die($ex -> getMessage());
    // }

    // try{
    //     $connection1=new mysqli('localhost','root','','dbcollage');
    //     if($connection1->connect_errno!=0){
    //         throw new Exception('database connection error');
    //     }
    //     $sql4="update student set name='jpt' where id=4 ";
    //     if($connection1 -> query($sql4) == true){
    //         echo "record updated successfully";
    //     }else{
    //         throw new Exception('failed to update record');
    //     }

    // }catch(Exception $ex){
    //     die($ex -> getMessage());
    // }

    try{
        $connection1=new mysqli('localhost','root','','dbcollage');
        if($connection1->connect_errno!=0){
            throw new Exception('database connection error');
        }
        $sql4="delete from student where id=3";
        if($connection1 -> query($sql4) == true){
            echo "record deleted successfully";
        }else{
            throw new Exception('failed to delete record');
        }

    }catch(Exception $ex){
        die($ex -> getMessage());
    }