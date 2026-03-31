<?php
include '../code/connect.php';

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];

    // 🔐 Password hashing
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO users (name,email,password) VALUES ('$name','$email','$password')");

    echo "<p style='color:green; text-align:center;'>Registered Successfully</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

    <!-- ✅ CSS -->
    <link rel="stylesheet" href="../code/style.css">

    <!-- ✅ Bootstrap (optional but good) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container">

<h2>Register Page</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button name="register" class="btn btn-primary">Register</button>
</form>

</div>

</body>
</html>