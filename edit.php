<?php
include 'koneksi.php';
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
}

$id = $_GET['id'];
$data = mysqli_query($conn,"SELECT * FROM produk WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($conn,"UPDATE produk SET 
        nama_produk='$nama',
        harga='$harga',
        stok='$stok'
        WHERE id='$id'
    ");

    header("location:produk.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Produk</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}
body{
background:linear-gradient(135deg,#ff9a9e,#fad0c4);
height:100vh;
display:flex;
justify-content:center;
align-items:center;
}
.box{
width:380px;
background:white;
padding:25px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,.15);
animation:fade 1s;
}
h2{
text-align:center;
margin-bottom:15px;
color:#ff4b5c;
}
input,button{
width:100%;
padding:12px;
margin:8px 0;
border:1px solid #ddd;
border-radius:10px;
}
button{
background:#ff4b5c;
color:white;
border:none;
cursor:pointer;
transition:.3s;
}
button:hover{
transform:translateY(-3px);
}
a{
display:block;
text-align:center;
margin-top:10px;
text-decoration:none;
color:#555;
}
@keyframes fade{
from{opacity:0;transform:translateY(20px);}
to{opacity:1;transform:translateY(0);}
}
</style>
</head>
<body>

<div class="box">
<h2>✏ Edit Produk</h2>

<form method="POST">
<input type="text" name="nama_produk" value="<?php echo $d['nama_produk']; ?>" required>
<input type="number" name="harga" value="<?php echo $d['harga']; ?>" required>
<input type="number" name="stok" value="<?php echo $d['stok']; ?>" required>

<button type="submit" name="update">Simpan Perubahan</button>
</form>

<a href="produk.php">⬅ Kembali</a>
</div>

</body>
</html>