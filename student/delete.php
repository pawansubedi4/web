<?php
error_reporting(E_ERROR);
$id = $_GET['id'];
try {
    $connection = new mysqli('localhost','root','','dbcollage');
    if ($connection->connect_errno != 0) {
    throw new Exception('Database connection error');
    }
    $sql = "delete from student where id=$id";
    //query to insert data
    $connection->query($sql);
    //insert confirmation
    if ($connection->affected_rows == 1) {
    ?>
    <script>
    alert('Record deleted successfully');
    setTimeout(function() {
    window.location.href = 'display.php';
    }, 100);
    </script>
    <?php
    } else {
    throw new Exception('Record deletion Error');
    }
} catch (Exception $ex) {
die($ex->getMessage());
}
?>