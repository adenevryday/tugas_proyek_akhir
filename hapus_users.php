<?php
include 'koneksi.php';
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
}

if($_SESSION['role'] != 'admin'){
    echo "Akses ditolak!";
    exit;
}

$id = $_GET['id'];

/* cegah hapus akun sendiri (opsional sederhana) */
$data = mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");
$user = mysqli_fetch_array($data);

if($user['username'] == $_SESSION['username']){
    echo "<script>
    alert('Tidak bisa menghapus akun yang sedang login');
    window.location='users.php';
    </script>";
    exit;
}

mysqli_query($conn,"DELETE FROM users WHERE id='$id'");

header("location:users.php");
?>