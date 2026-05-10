<?php
    require_once '../config/database.php';
    require_once '../model/Student.php';

    $databaseConnection = new DatabaseConnection();
    $dbConn = $databaseConnection->connect();
    $student = new Student($dbConn);

    // ADDING STUDENT
    if (isset($_POST['add'])) {
        $student->addStudent($_POST['name'], $_POST['course'], $_POST['year_level']);
        header("Location: ../view/index.php");
        exit();
    }

    // UPDATING STUDENT INFO
    if (isset($_POST['update'])) {
        $student->updateStudent($_POST['id'], $_POST['name'], $_POST['course'], $_POST['year_level']);
        header("Location: ../view/index.php");
        exit();
    }

    // DELETING STUDENT INFO
    if (isset($_GET['delete'])) {
        $student->deleteStudent($_GET['delete']);
        header("Location: ../view/index.php");
        exit();
    }
?>