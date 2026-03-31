<?php
session_start();
include 'connect.php';

//  Login check
if(!isset($_SESSION['user'])){
    header("Location: ../auth/login.php");
    exit();
}

//  Fetch students & books
$students = mysqli_query($conn, "SELECT * FROM students");
$books = mysqli_query($conn, "SELECT * FROM books");

//  Issue book
if(isset($_POST['issue'])){
    $student = $_POST['student'];
    $book = $_POST['book'];

    //  Duplicate check
    $check = mysqli_query($conn, "
        SELECT * FROM issued_books 
        WHERE student_id='$student' 
        AND book_id='$book' 
        AND return_date IS NULL
    ");

    if(mysqli_num_rows($check) > 0){
        echo "<p style='color:red; text-align:center;'>⚠️ This book is already issued to this student!</p>";
    } else {
        mysqli_query($conn, "
            INSERT INTO issued_books(student_id, book_id, issue_date) 
            VALUES('$student','$book', NOW())
        ");

        echo "<p style='color:green; text-align:center;'>✅ Book Issued Successfully</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Issue Book</title>

    <!-- ✅ CSS add kiya -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Issue Book</h2>

<form method="POST">

    <!-- 👤 Student Dropdown -->
    <select name="student" required>
        <option value="">Select Student</option>
        <?php while($s = mysqli_fetch_assoc($students)){ ?>
            <option value="<?php echo $s['id']; ?>">
                <?php echo $s['name']; ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <!--  Book Dropdown -->
    <select name="book" required>
        <option value="">Select Book</option>
        <?php while($b = mysqli_fetch_assoc($books)){ ?>
            <option value="<?php echo $b['id']; ?>">
                <?php echo $b['name']; ?>
            </option>
        <?php } ?>
    </select>

    <br><br>

    <button name="issue">Issue Book</button>

</form>

</div>

</body>
</html>