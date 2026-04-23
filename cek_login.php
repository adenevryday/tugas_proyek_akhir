error_reporting(E_ALL);
ini_set('display_errors', 1);
<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$query = mysqli_query($conn, $sql);

if(mysqli_num_rows($query) > 0){
    $data = mysqli_fetch_assoc($query);

    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = $data['role'];

    header("Location: dashboard.php");
    exit;
}else{
    echo "<script>alert('Login gagal');window.location='login.php';</script>";
}
?>