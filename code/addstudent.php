<?php
session_start();
include 'connect.php';

if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}

if(isset($_POST['add'])){
    $name = $_POST['name'];
    $course = $_POST['course'];

    mysqli_query($conn, "INSERT INTO students (name, course) VALUES ('$name','$course')");

    echo "<p class='text-success text-center'>Student Added Successfully</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>

<!-- ✅ Custom CSS -->
<link rel="stylesheet" href="style.css">

<!--  Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- ✅ JS -->
<script src="../js/script.js"></script>

</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-4">Add Student</h2>

<!--  Form -->
<form method="POST" class="text-center">
    <input type="text" name="name" placeholder="Student Name" required><br><br>
    <input type="text" name="course" placeholder="Course" required><br><br>
    <button name="add" class="btn btn-primary">Add Student</button>
</form>

<br><br>

<h3 class="text-center">Student List</h3>

<?php
$result = mysqli_query($conn, "SELECT * FROM students");

echo "<table class='table table-bordered table-striped'>";
echo "<tr><th>Name</th><th>Course</th><th>Action</th></tr>";

while($row = mysqli_fetch_assoc($result)){
    echo "<tr>";
    echo "<td>".$row['name']."</td>";
    echo "<td>".$row['course']."</td>";
    echo "<td>
        <a href='removestudent.php?id=".$row['id']."' onclick='return confirmDelete()' class='btn btn-danger btn-sm'>Delete</a>
        <a href='updatestudent.php?id=".$row['id']."' class='btn btn-warning btn-sm'>Edit</a>
    </td>";
    echo "</tr>";
}

echo "</table>";
?>

</div>

</body>
</html>