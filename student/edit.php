<?php
error_reporting(E_ERROR);
$error = [];
$id=$_GET['id'];
    try{
        $connection1=new mysqli('localhost','root','','dbcollage');
        if($connection1->connect_errno!=0){
            throw new Exception('database connection error');
        }
        $sql3 = "SELECT * FROM student where id=$id";
        $result = $connection1 -> query($sql3);
        $row = $result -> fetch_assoc();
    }catch(Exception $ex){
        die($ex -> getMessage());
    }
    $name=$row['name'];
    $email=$row['email'];
    $phone=$row['phone'];
    $course=$row['course'];
    $username=$row['username'];
    $password=$row['password'];
    $semester=$row['semester'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['name'])){
        $name=trim($_POST['name']);
        if(empty($name)){
            $error['name']='Enter Name';
        }
        else if(!preg_match('/^[A-Z][a-z]+(\s[A-Z][a-z]+)*$/',$name)){
            $error['name']='Enter valid Name';
        }
    }

    if (isset($_POST['email'])){
        $email=trim($_POST['email']);
        if(empty($email)){
            $error['email']='Enter Email';
        }
    }

    if(isset($_POST['phone'])){
        $phone=trim($_POST['phone']);
        if(empty($phone)){
            $error['phone']='Enter Phone Number';
        }
        else if(!preg_match('/^(97|98|94)[0-9]{8}$/',$phone)){
            $error['phone']='Enter valid Phone Number';
        }
    }

    if (isset($_POST['course'])){
        $course=$_POST['course'];
        if(empty($_POST['course'])){
            $error['course']='Select course';
        }
    }

    if(isset($_POST['username'])){
        $username=$_POST['username'];
        if(empty($username)){
            $error['username']='password didnt match';
        }
        else if(!preg_match('/^[a-zA-Z0-9]+$/',$username)){
            $error['username']='enter valid username';
        }
    }

    if(isset($_POST['password'])){
        $password=$_POST['password'];
        if(!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[!@#$%^&*])[A-Za-z0-9!@#$%^&*]+$/', $password)){
            $error['password']='Enter valid Password';
        }
    }

    if (isset($_POST['semester'])){
        $semester=trim($_POST['semester']);
        if(empty($semester)){
            $error['semester']='Enter semester';
        }
        else if(!preg_match('/^[1-8]$/',$semester)){
            $error['semester']='Enter valid semester';
        }
    }
       
    if(count($error)===0){
    try{
        $connection1=new mysqli('localhost','root','','dbcollage');
        if($connection1->connect_errno!=0){
            throw new Exception('database connection error');
         }
        $sql2 = "UPDATE student SET name='$name',email='$email',phone='$phone',
            course='$course',username='$username',password='$password',
            semester='$semester' WHERE id=$id"; 
        if($connection1 -> query($sql2) == true){
            $success= 'record updated successfully';?>
                <script>
                setTimeout(function() {
                window.location.href = 'display.php';
                }, 1000);
                </script>
        <?php
        }else{
            throw new Exception('failed to update record');
        }
    }catch(Exception $ex){
        $fail= $ex -> getMessage();
    }
    }    
}
?>
<html>
<head><title>Update</title></head>
<body>
    <h1>Update Records</h1>
<?php if(isset($success)) { echo "<p style='color:green;'>$success</p>"; } ?>
<?php if(isset($fail)) { echo "<p style='color:red;'>$fail</p>"; } ?>
<form action="" method="POST">
<label for="name">name<label><br>
<input type="text" name="name" value="<?php echo $name??'' ?>"> &nbsp;
<?php echo $error['name']??''; ?><br><br>

<label for="email">Email </label><br>
<input type="email" name="email" value="<?php echo $email??'' ?>"> &nbsp;
<?php echo $error['email']??''; ?><br><br>

<label for="phone">phone number</label><br>
<input type="text" name="phone" value="<?php echo $phone??'' ?>"> &nbsp;
<?php echo $error['phone']??''; ?><br><br>

<label for="course">course</label><br>
<select name="course">
    <option value="">Select Courses</option>
    <option value="BBA">BBA</option>
    <option value="BITM">BITM</option>
    <option value="BHM">BHM</option>
</select>
<?php echo $error['course']??''; ?><br><br>

<label for="username">username</label>
<input type="username" name="username" value="<?php echo $username??'' ?>"> &nbsp;
<?php echo $error['username']??''; ?><br><br>

<label for="password">Password</label><br>
<input type="password" name="password" value="<?php echo $password??'' ?>"> &nbsp;
<?php echo $error['password']??''; ?><br><br>

<label for="semester">semester<label><br>
<input type="text" name="semester" value="<?php echo $semester??'' ?>"> &nbsp;
<?php echo $error['semester']??''; ?><br><br>

<button type="submit" value="register" name="register">Register</button>
</form>
</body>
</html>