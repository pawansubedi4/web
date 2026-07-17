<?php
    try{
        $connection1=new mysqli('localhost','root','','dbcollage');
        if($connection1->connect_errno!=0){
            throw new Exception('database connection error');
        }
        $sql3 = "SELECT * FROM student";
        $result = $connection1 -> query($sql3);
        $data = [];
        if($result -> num_rows > 0){
            while ($row = $result -> fetch_assoc()){
                array_push($data,$row);
            }
        }
    }catch(Exception $ex){
        die($ex -> getMessage());
    }


?>
<html>
    <head><title>Student Recordes</title></head>
    <body>
        <h1>Student Records</h1>
        <table border="1px">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone Number</th>
                <th>Course</th>
                <th>Username</th>
                <th>Password</th>
                <th>Semester</th>
                <th>Action</th>
            </tr>
            <?php foreach($data as $dta){?>
            <tr>
                <td><?php echo $dta['id'] ?></td>
                <td><?php echo $dta['name'] ?></td>
                <td><?php echo $dta['email'] ?></td>
                <td><?php echo $dta['phone'] ?></td>
                <td><?php echo $dta['course'] ?></td>
                <td><?php echo $dta['username'] ?></td>
                <td><?php echo $dta['password'] ?></td>
                <td><?php echo $dta['semester'] ?></td>
                <td>
                    <a class="delete" onclick="return confirm('Are you sure to delete?')" href="delete.php?id=<?php echo $dta['id']?>">delete</a>
                    <a class="edit" href="edit.php?id=<?php echo $dta['id']?>">Edit</a>
                </td>
            </tr>
            <?php }?>                
</table>
</body>
</html>