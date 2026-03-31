<?php
include 'connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Book</title>

    <!-- ✅ Custom CSS -->
    <link rel="stylesheet" href="style.css">

    <!-- 🔥 Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ✅ JS -->
    <script src="../js/script.js"></script>
</head>

<body>

<div class="container mt-5">

<h2 class="text-center mb-4">Search Book</h2>

<!-- 🔍 Search Form -->
<form method="POST" class="text-center">
    <input type="text" name="name" placeholder="Search Book" required>
    <button name="search" class="btn btn-success">Search</button>
</form>

<br><br>

<?php
if(isset($_POST['search'])){
    $name = trim($_POST['name']); // 🔥 trim added

    // 🔥 FIXED QUERY (case-insensitive + author search)
    $result = mysqli_query($conn, "
        SELECT * FROM books 
        WHERE LOWER(name) LIKE LOWER('%$name%')
        OR LOWER(author) LIKE LOWER('%$name%')
    ");

    if(mysqli_num_rows($result) > 0){

        echo "<table class='table table-bordered table-striped'>";
        echo "<tr><th>Book Name</th><th>Author</th><th>Action</th></tr>";

        while($row = mysqli_fetch_assoc($result)){
            echo "<tr>";
            echo "<td>".$row['name']."</td>";
            echo "<td>".$row['author']."</td>";
            echo "<td>
                <a href='delete.php?id=".$row['id']."' onclick='return confirmDelete()' class='btn btn-danger btn-sm'>Delete</a>
                <a href='updatebook.php?id=".$row['id']."' class='btn btn-warning btn-sm'>Edit</a>
            </td>";
            echo "</tr>";
        }

        echo "</table>";

    } else {
        echo "<p class='text-danger text-center'>No book found</p>";
    }
}
?>

</div>

</body>
</html>