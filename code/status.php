<?php
session_start();
include 'connect.php';

// 🔒 Login check
if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Issued Books Status</title>

<!-- ✅ Custom CSS -->
<link rel="stylesheet" href="style.css">

<!-- 🔥 Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-4">Issued Books Status</h2>

<?php
$query = mysqli_query($conn, "
    SELECT 
        issued_books.id,
        students.name AS student_name,
        books.name AS book_name,
        issued_books.issue_date,
        issued_books.return_date
    FROM issued_books
    JOIN students ON issued_books.student_id = students.id
    JOIN books ON issued_books.book_id = books.id
");

echo "<table class='table table-bordered table-striped'>";
echo "<tr>
        <th>Student</th>
        <th>Book</th>
        <th>Issue Date</th>
        <th>Status</th>
        <th>Return Date</th>
      </tr>";

while($row = mysqli_fetch_assoc($query)){
    echo "<tr>";
    echo "<td>".$row['student_name']."</td>";
    echo "<td>".$row['book_name']."</td>";
    echo "<td>".$row['issue_date']."</td>";

    if($row['return_date']){
        echo "<td class='text-success'>Returned</td>";
        echo "<td>".$row['return_date']."</td>";
    } else {
        echo "<td class='text-danger'>Not Returned</td>";
        echo "<td>---</td>";
    }

    echo "</tr>";
}

echo "</table>";
?>

</div>

</body>
</html>