<?php
    require_once '../config/database.php';
    require_once '../model/Student.php';

    $databaseConnection = new DatabaseConnection();
    $dbConn = $databaseConnection->connect();
    $student = new Student($dbConn);

    $result = $student->getAllStudents();
?>

<!DOCTYPE html>
<html>
<head>
    <title>MVC Student App</title>
    <link rel = "stylesheet" href = "style.css">
</head>
<body>

<h2>Student Management System</h2>

<!-- ADDING STUDENT FORM -->
<form method="POST" action="../controller/StudentController.php">
    <input type="text" name="name" placeholder="Name" required>
    <input type="text" name="course" placeholder="Course" required>
    <input type="number" name="year_level" placeholder="Year Level" required>
    <button type="submit" name="add">Add Student</button>
</form>

<!-- TABLE -->
<?php
    $edit_id = isset($_GET['edit']) ? $_GET['edit'] : null;
?>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Course</th>
    <th>Year</th>
    <th>Actions</th>
</tr>

<?php while($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
<tr>

<?php if ($edit_id == $row['id']): ?>
    <!-- EDITING STUDENT INFO -->
    <form method="POST" action="../controller/StudentController.php">
        <td><?= $row['id'] ?></td>
        <td><input type="text" name="name" value="<?= $row['name'] ?>"></td>
        <td><input type="text" name="course" value="<?= $row['course'] ?>"></td>
        <td><input type="number" name="year_level" value="<?= $row['year_level'] ?>"></td>

        <td>
            <input type="hidden" name="id" value="<?= $row['id'] ?>">
            <button type="submit" name="update">Update</button>
            <button><a href="../view/index.php">Cancel</a></button>
        </td>
    </form>

<?php else: ?>
    <!-- THE ORIGINAL TABLE WHEN NOT IN EDITING INFO -->
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['course'] ?></td>
    <td><?= $row['year_level'] ?></td>

    <td>
        <button><a href="../view/index.php?edit=<?= $row['id'] ?>">Edit</a></button>
        <button><a href="../controller/StudentController.php?delete=<?= $row['id'] ?>">Delete</a></button>
    </td>
<?php endif; ?>

</tr>
<?php endwhile; ?>
</table>

</body>
</html>
