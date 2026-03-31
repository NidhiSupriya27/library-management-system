<?php
session_start();
include '../code/connect.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 🔍 email se user fetch karo
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $row = mysqli_fetch_assoc($result);

    // 🔐 password verify
    if($row && password_verify($password, $row['password'])){
        $_SESSION['user'] = $email;

        header("Location: ../code/homepage.php");
        exit();
    } else {
        $error = "Invalid Credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <!-- ✅ CSS -->
    <link rel="stylesheet" href="../code/style.css">

    <!-- ✅ Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container">

<h2>Login Page</h2>

<?php
// 🔥 error message show
if(isset($error)){
    echo "<p style='color:red;'>$error</p>";
}
?>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>

    <button name="login" class="btn btn-success">Login</button>
</form>

</div>

</body>
</html>