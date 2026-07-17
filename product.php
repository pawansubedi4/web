<?php
$error = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['name'])){
        $name=trim($_POST['name']);
        if(empty($name)){
            $error['name']='Enter Name';
        }
        else if(!preg_match('/^([A-Z][a-z]+||[A-Z][a-z]+(\s[A-Z][a-z]+))*$/',$name)){
            $error['name']='Enter valid Name';
        }
    }
   if (isset($_POST['description'])){
        $descriptionress=trim($_POST['description']);
        if(empty($descriptionress)){
            $error['description']='Enter descriptionress';
        }
    } 
    if(isset($_POST['price'])){
        $price=trim($_POST['price']);
        if(empty($price)){
            $error['price']='Enter price Number';
        }
    }
    if (!isset($_POST['status'])){
        $error['status']='Select status';
    }
    if (isset($_POST['category'])){
        if(empty($_POST['category'])){
            $error['category']='Select Provience';
        }
    }
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $types = [
            'image/png',
            'image/jpeg',
            'image/gif'
        ];
        if(!in_array($_FILES['image']['type'], $types)) {
            $error['image']="Only png, jpeg and gif files are allowed.";
        }
    }else{
        $error['image']="Please select a image.";
    }
}
?>
<html>
<head><title>Form Validation</title></head>
<body>
<form action="" method="POST" enctype="multipart/form-data">

<label for="category">Provience</label><br>
<select name="category">
<option value="">Select category</option>
<option value="koshi">Koshi</option>
<option value="madesh">Madesh</option>
<option value="bagmati">Bagmati</option>
<option value="gandaki">Gandaki</option>
</select> &nbsp;
<?php echo $error['category']??''; ?><br><br>

<label for="name">name<label><br>
<input type="text" name="name" value="<?php echo $name??'' ?>"> &nbsp;
<?php echo $error['name']??''; ?><br><br>

<label for="price">price number</label><br>
<input type="text" name="price" value="<?php echo $price??'' ?>"> &nbsp;
<?php echo $error['price']??''; ?><br><br>

<label for="status">status</label><br>
<input type="radio" name="status" value="publish"> publish
<input type="radio" name="status" value="unpublish">unpublish &nbsp;
<?php echo $error['status']??''; ?><br><br>

<label for="description">description<label><br>
<input type="text" name="description" value="<?php echo $descriptionress??'' ?>"> &nbsp;
<?php echo $error['description']??''; ?><br><br>

<label for="image">Image<label><br>
<input type="file" name="image"><br>
<?php echo $error['image'] ?? ''; ?><br><br>

<button type="submit" value="register" name="register">Register</button>
<button type="reset" value="reset" name="reset">Reset</button>
</form>
</body>
</html>

