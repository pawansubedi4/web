<?php
class Student{
    private $connection;
    public function __construct($connection)
    {
        $this->connection = $connection;
    }

    public function insertStudent($name,$email,$phone,$course,$username,$password,$semester) {
        $sql = "INSERT INTO student
                (name, email, phone, course, username, password, semester)
                VALUES ('$name','$email','$phone','$course','$username','$password','$semester')";
        return $this->connection->query($sql);
    }

    public function getAllStudents()
    {
        $sql = "SELECT * FROM student";
        $result = $this->connection->query($sql);
        $data = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }
    public function getStudentById($id)
    {
        $sql = "SELECT * FROM student WHERE id = $id";

        $result = $this->connection->query($sql);

        return $result->fetch_assoc();
    }

    public function updateStudent($id,$name,$email,$phone,$course,$username,$password,$semester) {
        $sql = "UPDATE student SET
                name = '$name',
                email = '$email',
                phone = '$phone',
                course = '$course',
                username = '$username',
                password = '$password',
                semester = '$semester' WHERE id = $id";
        return $this->connection->query($sql);
    }
    
    public function deleteStudent($id)
    {
        $sql = "DELETE FROM student WHERE id = $id";
        return $this->connection->query($sql);
    }
}
?>