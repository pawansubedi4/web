<?php
require_once "model.php";
class StudentController
{
    private $studentModel;
    public function __construct($connection)
    {
        $this->studentModel = new Student($connection);
    }
    //registration form
    public function register()
    {
        $error = [];
        $success = "";
        $fail = "";

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $phone = trim($_POST['phone']);
            $course = $_POST['course'];
            $username = $_POST['username'];
            $password = $_POST['password'];
            $semester = trim($_POST['semester']);

            // Name validation
            if (empty($name)) {
                $error['name'] = "Enter Name";
            } elseif (!preg_match(
                '/^[A-Z][a-z]+(\s[A-Z][a-z]+)*$/',
                $name
            )) {
                $error['name'] = "Enter valid Name";
            }

            // Email
            if (empty($email)) {
                $error['email'] = "Enter Email";
            }

            // Phone
            if (empty($phone)) {
                $error['phone'] = "Enter Phone Number";
            } elseif (!preg_match(
                '/^(97|98|94)[0-9]{8}$/',
                $phone
            )) {
                $error['phone'] = "Enter valid Phone Number";
            }

            // Course
            if (empty($course)) {
                $error['course'] = "Select course";
            }

            // Username
            if (empty($username)) {
                $error['username'] = "Enter username";
            } elseif (!preg_match(
                '/^[a-zA-Z0-9]+$/',
                $username
            )) {
                $error['username'] = "Enter valid username";
            }

            // Password
            if (empty($password)) {
                $error['password'] = "Enter password";
            } elseif (!preg_match(
                '/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[!@#$%^&*])[A-Za-z0-9!@#$%^&*]+$/',
                $password
            )) {
                $error['password'] = "Enter valid Password";
            }

            // Semester
            if (empty($semester)) {
                $error['semester'] = "Enter semester";
            } elseif (!preg_match('/^[1-8]$/', $semester)) {
                $error['semester'] = "Enter valid semester";
            }

            // If no error
            if (count($error) == 0) {
                $result = $this->studentModel->insertStudent($name,$email,$phone,$course,$username,
                $password,$semester);
                if ($result) {
                    $success = "Record inserted successfully";
                } else {
                    $fail = "Failed to insert record";
                }
            }
        }
        require "views/register.php";
    }

    // Display all students
    public function display()
    {
        $students = $this->studentModel->getAllStudents();
        require "views/display.php";
    }

    // Edit student
    public function edit($id)
    {
        $student = $this->studentModel->getStudentById($id);
        $error = [];
        $success = "";
        $fail = "";
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $phone = trim($_POST['phone']);
            $course = $_POST['course'];
            $username = $_POST['username'];
            $password = $_POST['password'];
            $semester = trim($_POST['semester']);

            // Validation
            if (empty($name)) {
                $error['name'] = "Enter Name";
            } elseif (!preg_match(
                '/^[A-Z][a-z]+(\s[A-Z][a-z]+)*$/',
                $name
            )) {
                $error['name'] = "Enter valid Name";
            }

            if (empty($email)) {
                $error['email'] = "Enter Email";
            }

            if (empty($phone)) {
                $error['phone'] = "Enter Phone Number";
            } elseif (!preg_match(
                '/^(97|98|94)[0-9]{8}$/',
                $phone
            )) {
                $error['phone'] = "Enter valid Phone Number";
            }

            if (empty($course)) {
                $error['course'] = "Select course";
            }

            if (empty($username)) {
                $error['username'] = "Enter username";
            } elseif (!preg_match(
                '/^[a-zA-Z0-9]+$/',
                $username
            )) {
                $error['username'] = "Enter valid username";
            }

            if (empty($password)) {
                $error['password'] = "Enter password";
            } elseif (!preg_match(
                '/^(?=.*[A-Z])(?=.*[a-z])(?=.*[0-9])(?=.*[!@#$%^&*])[A-Za-z0-9!@#$%^&*]+$/',
                $password
            )) {
                $error['password'] = "Enter valid Password";
            }

            if (empty($semester)) {
                $error['semester'] = "Enter semester";
            } elseif (!preg_match('/^[1-8]$/', $semester)) {
                $error['semester'] = "Enter valid semester";
            }

            if (count($error) == 0) {

                $result = $this->studentModel->updateStudent($id,$name,$email,$phone,$course,
                    $username,$password,$semester);
                if ($result) {
                    header("Location: index.php?action=display");
                    exit;
                } else {
                    $fail = "Failed to update record";
                }
            }
            $student['name'] = $name;
            $student['email'] = $email;
            $student['phone'] = $phone;
            $student['course'] = $course;
            $student['username'] = $username;
            $student['password'] = $password;
            $student['semester'] = $semester;
        }
        require "views/edit.php";
    }
    // Delete student
    public function delete($id)
    {
        $result = $this->studentModel->deleteStudent($id);
        if ($result) {
            header("Location: index.php?action=display");
            exit;
        } else {
            die("Failed to delete record");
        }
    }
}
?>