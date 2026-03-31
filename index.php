<?php
session_start();

if(isset($_SESSION['user'])){
    header("Location: code/homepage.php");
} else {
    header("Location: auth/login.php");
}
?>