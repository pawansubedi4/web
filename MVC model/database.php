<?php
$connection = new mysqli("localhost","root","","dbcollage");
if ($connection->connect_error) {
    die("Database connection error");
}
?>