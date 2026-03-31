<?php
include 'connect.php';

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $author = $_POST['author'];

    mysqli_query($conn, "UPDATE books SET name='$name', author='$author' WHERE id=$id");

    header("Location: searchbook.php");
}
?>

<form method="POST">
<input type="text" name="name" value="<?php echo $row['name']; ?>">
<input type="text" name="author" value="<?php echo $row['author']; ?>">
<button name="update">Update</button>
</form>
