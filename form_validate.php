<?php
$error = [];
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
   if (isset($_POST['add'])){
        $address=trim($_POST['add']);
        if(empty($address)){
            $error['add']='Enter Address';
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
    if (isset($_POST['email'])){
        $email=trim($_POST['email']);
        if(empty($email)){
            $error['email']='Enter Email';
        }
    }
    if (!isset($_POST['gender'])){
        $error['gender']='Select Gender';
    }
    if (isset($_POST['state'])){
        if(empty($_POST['state'])){
            $error['state']='Select Provience';
        }
    }
    if (!isset($_POST['term'])){
        $error['term']='Accept terms and condition';
    }
    if(isset($_POST['password'])){
        $password=$_POST['password'];
        if(!preg_match('/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[!@#$%^&*])[A-Za-z0-9!@#$%^&*]+$/', $password)){
            $error['password']='Enter valid Password';
        }
    }
    if(isset($_POST['cpassword'])){
        $cpassword=$_POST['cpassword'];
        if($cpassword!=$password){
            $error['cpassword']='password didnt match';
        }

    }
}
?>
<html>
<head><title>Form Validation</title></head>
<body>
<form action="" method="POST">
<label for="name">name<label><br>
<input type="text" name="name" value="<?php echo $name??'' ?>"> &nbsp;
<?php echo $error['name']??''; ?><br><br>

<label for="add">address<label><br>
<input type="text" name="add" value="<?php echo $address??'' ?>"> &nbsp;
<?php echo $error['add']??''; ?><br><br>

<label for="phone">phone number</label><br>
<input type="text" name="phone" value="<?php echo $phone??'' ?>"> &nbsp;
<?php echo $error['phone']??''; ?><br><br>

<label for="email">Email </label><br>
<input type="email" name="email" value="<?php echo $email??'' ?>"> &nbsp;
<?php echo $error['email']??''; ?><br><br>

<label for="gender">Gender</label><br>
<input type="radio" name="gender" value="male"> Male
<input type="radio" name="gender" value="female">Female &nbsp;
<?php echo $error['gender']??''; ?><br><br>

<label for="state">Provience</label><br>
<select name="state">
<option value="">Select State</option>
<option value="koshi">Koshi</option>
<option value="madesh">Madesh</option>
<option value="bagmati">Bagmati</option>
<option value="gandaki">Gandaki</option>
</select> &nbsp;
<?php echo $error['state']??''; ?><br><br>

<input type="checkbox" name="term" value="done"> I accept term & conditions &nbsp;
<?php echo $error['term']??''; ?><br><br>

<label for="password">Password</label><br>
<input type="password" name="password" value="<?php echo $password??'' ?>"> &nbsp;
<?php echo $error['password']??''; ?><br><br>

<label for="password">Confirm Password</label>
<input type="password" name="cpassword" value="<?php echo $cpassword??'' ?>"> &nbsp;
<?php echo $error['cpassword']??''; ?><br><br>

<button type="submit" value="register" name="register">Register</button>
</form>
</body>
</html>

