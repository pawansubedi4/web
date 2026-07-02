<?php
$name ='rajesh';
echo gettype($name);
echo '<br>';
$age =12;
echo gettype($age);
echo '<br>';
$children =null;
echo gettype($children);
echo '<br>';
$fp=fopen('datatype.php','r');
echo gettype($fp);
echo '<br>';
$subject =['os','web','CA'];
echo gettype($subject);
echo '<br>';
class student{
    public $name;
    private $dob;
}
$ram=new student();
echo gettype($ram);
echo '<br>';

var_dump($ram);
echo '<br>';