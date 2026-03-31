<?php
include 'connect.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $author = $_POST['author'];

    mysqli_query($conn,"INSERT INTO books (name,author) VALUES ('$name','$author')");
}
?>

<form method="POST">
<input type="text" name="name" placeholder="Book Name">
<input type="text" name="author" placeholder="Author">
<button name="submit">Add Book</button>
</form>