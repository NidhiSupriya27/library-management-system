<?php
include 'connect.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){
    $name = $_POST['name'];
    $course = $_POST['course'];

    mysqli_query($conn, "UPDATE students SET name='$name', course='$course' WHERE id=$id");

    echo "Updated Successfully";
}
?>

<form method="POST">
    <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>
    <input type="text" name="course" value="<?php echo $row['course']; ?>"><br><br>
    <button name="update">Update</button>
</form>