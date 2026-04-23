<?php
include 'koneksi.php';
session_start();

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['simpan'])){
    $nama  = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    mysqli_query($conn,"
        INSERT INTO produk(nama_produk,harga,stok)
        VALUES('$nama','$harga','$stok')
    ");

    header("Location: produk.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Produk Kue</title>

<style>
*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:linear-gradient(135deg,#ffe0e6,#fff5f7);
padding:20px;
}

.box{
max-width:1000px;
margin:auto;
background:white;
padding:25px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,.1);
animation:fade 1s;
}

h2{
text-align:center;
color:#ff4b5c;
margin-bottom:20px;
}

.form{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:10px;
}

input,button{
padding:12px;
border:1px solid #ddd;
border-radius:12px;
font-size:15px;
}

input:focus{
border-color:#ff4b5c;
outline:none;
}

button{
background:#ff4b5c;
color:white;
border:none;
cursor:pointer;
transition:.3s;
}

button:hover{
transform:translateY(-2px);
background:#e63e50;
}

table{
width:100%;
margin-top:20px;
border-collapse:collapse;
overflow:hidden;
border-radius:15px;
}

th{
background:#ff4b5c;
color:white;
padding:12px;
}

td{
padding:12px;
border-bottom:1px solid #eee;
text-align:center;
}

tr:hover{
background:#fff3f5;
}

a{
text-decoration:none;
padding:6px 10px;
border-radius:8px;
color:white;
font-size:14px;
}

.edit{
background:#28a745;
}

.hapus{
background:#dc3545;
}

.back{
display:inline-block;
margin-top:15px;
background:#555;
}

@keyframes fade{
from{opacity:0;transform:translateY(20px);}
to{opacity:1;transform:translateY(0);}
}
</style>
</head>
<body>

<div class="box">
<h2>🍰 Produk Toko Indah Lestari</h2>

<form method="POST" class="form">
<input type="text" name="nama_produk" placeholder="Nama Kue" required>
<input type="number" name="harga" placeholder="Harga" required>
<input type="number" name="stok" placeholder="Stok" required>
<button type="submit" name="simpan">➕ Tambah</button>
</form>

<table>
<tr>
<th>No</th>
<th>Nama Kue</th>
<th>Harga</th>
<th>Stok</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
$data = mysqli_query($conn,"SELECT * FROM produk ORDER BY id DESC");
while($d=mysqli_fetch_array($data)){
?>
<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $d['nama_produk']; ?></td>
<td>Rp <?php echo number_format($d['harga']); ?></td>
<td><?php echo $d['stok']; ?></td>
<td>
<a class="edit" href="edit.php?id=<?php echo $d['id']; ?>">Edit</a>
<a class="hapus" href="hapus.php?id=<?php echo $d['id']; ?>">Hapus</a>
</td>
</tr>
<?php } ?>

</table>

<a class="back" href="dashboard.php">⬅ Kembali</a>
</div>

</body>
</html>