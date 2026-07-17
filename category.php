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
    if(isset($_POST['rank'])){
        $rank=trim($_POST['rank']);
        if(empty($rank)){
            $error['rank']='Enter rank Number';
        }
        else if(!preg_match('/^[0-9]+$/',$rank)){
            $error['rank']='Enter valid rank';
        }
    }
    if (!isset($_POST['status'])){
        $error['status']='Select status';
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

<label for="rank">rank number</label><br>
<input type="text" name="rank" value="<?php echo $rank??'' ?>"> &nbsp;
<?php echo $error['rank']??''; ?><br><br>

<label for="status">status</label><br>
<input type="radio" name="status" value="publish"> Publish
<input type="radio" name="status" value="unpublish">UnPublish &nbsp;
<?php echo $error['status']??''; ?><br><br>

<button type="submit" value="register" name="register">Register</button>
<button type="reset" value="reset" name="reset">Reset</button>
</form>
</body>
</html>

