<?php
session_start();
include 'connect.php';

// 🔒 Login check
if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}

// 🔁 RETURN LOGIC
if(isset($_GET['return_id'])){
    $id = $_GET['return_id'];

    mysqli_query($conn, "UPDATE issued_books SET return_date=NOW() WHERE id='$id'");

    header("Location: returnbook.php");
    exit();
}

// 📊 FETCH DATA
$result = mysqli_query($conn, "
    SELECT issued_books.*, 
           students.name AS student_name, 
           books.name AS book_name
    FROM issued_books
    JOIN students ON issued_books.student_id = students.id
    JOIN books ON issued_books.book_id = books.id
    WHERE issued_books.return_date IS NULL
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Book</title>

    <!-- ✅ Custom CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- 🔥 Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2 class="text-center mb-4">Return Book</h2>

<?php
echo "<table class='table table-bordered table-striped'>";
echo "<tr><th>Student</th><th>Book</th><th>Issue Date</th><th>Action</th></tr>";

while($row = mysqli_fetch_assoc($result)){
    echo "<tr>";
    echo "<td>".$row['student_name']."</td>";
    echo "<td>".$row['book_name']."</td>";
    echo "<td>".$row['issue_date']."</td>";
    echo "<td>
        <a href='returnbook.php?return_id=".$row['id']."' class='btn btn-success btn-sm'>Return</a>
    </td>";
    echo "</tr>";
}

echo "</table>";
?>

</div>

</body>
</html>