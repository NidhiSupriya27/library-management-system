<?php
session_start();
include 'connect.php';

// 🔒 login check
if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}

// 📊 total books count
$book = mysqli_query($conn, "SELECT COUNT(*) as total FROM books");
$b = mysqli_fetch_assoc($book);

// 📊 total students count
$student = mysqli_query($conn, "SELECT COUNT(*) as total FROM students");
$s = mysqli_fetch_assoc($student);
?>

<!DOCTYPE html>
<html>
<head>
<title>Library</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <h1>Library Management System</h1>

    <!-- 📊 Dashboard -->
    <h3>Total Books: <?php echo $b['total']; ?></h3>
    <h3>Total Students: <?php echo $s['total']; ?></h3>

    <br>

    <!-- 🔘 Buttons -->
    <div class="buttons">
        <a href="addbook.php">Add Book</a><br><br>
        <a href="addstudent.php">Add Student</a><br><br>
        <a href="searchbook.php">Search Book</a><br><br>
        <a href="issuebook.php">Issue Book</a><br><br>
    <a href="returnbook.php">Return Book</a><br><br>
<a href="status.php">View Issued Books</a><br><br>


        <a href="../auth/logout.php">Logout</a>
    </div>

</div>

</body>
</html>