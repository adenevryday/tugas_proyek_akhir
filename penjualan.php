<?php
include 'koneksi.php';
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Penjualan</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}
body{background:#f4f6f9;padding:20px;}

.box{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 5px 10px rgba(0,0,0,.1);
animation:fade 1s;
}

h2{color:#ff4b5c;margin-bottom:15px;}

input,select,button{
padding:10px;
margin:5px;
border:1px solid #ddd;
border-radius:10px;
}

button{
background:#ff4b5c;
color:white;
border:none;
cursor:pointer;
}

button:hover{transform:scale(1.05);}

table{
width:100%;
margin-top:20px;
border-collapse:collapse;
background:white;
}

th,td{
padding:10px;
border:1px solid #eee;
text-align:center;
}

th{
background:#ff4b5c;
color:white;
}

.back{
display:inline-block;
margin-top:15px;
padding:10px 15px;
background:#555;
color:white;
text-decoration:none;
border-radius:10px;
}

@keyframes fade{
from{opacity:0;transform:translateY(20px);}
to{opacity:1;transform:translateY(0);}
}
</style>
</head>
<body>

<div class="box">
<h2>🛒 Modul Penjualan</h2>

<form method="POST">
<input type="text" name="nama_pembeli" placeholder="Nama Pembeli" required>

<select name="produk" required>
<option value="">Pilih Produk</option>
<?php
$p = mysqli_query($conn,"SELECT * FROM produk");
while($pr = mysqli_fetch_array($p)){
?>
<option value="<?php echo $pr['nama_produk']; ?>">
<?php echo $pr['nama_produk']; ?>
</option>
<?php } ?>
</select>

<input type="number" name="qty" placeholder="Qty" required>
<input type="number" name="total" placeholder="Total Bayar" required>

<button type="submit" name="simpan">Simpan</button>
</form>

<?php
if(isset($_POST['simpan'])){
    $nama = $_POST['nama_pembeli'];
    $produk = $_POST['produk'];
    $qty = $_POST['qty'];
    $total = $_POST['total'];

    mysqli_query($conn,"INSERT INTO penjualan VALUES(
        '',
        '$nama',
        '$produk',
        '$qty',
        '$total',
        NOW()
    )");

    echo "<script>window.location='penjualan.php';</script>";
}
?>

<table>
<tr>
<th>No</th>
<th>Pembeli</th>
<th>Produk</th>
<th>Qty</th>
<th>Total</th>
<th>Tanggal</th>
</tr>

<?php
$no=1;
$data = mysqli_query($conn,"SELECT * FROM penjualan ORDER BY id DESC");
while($d=mysqli_fetch_array($data)){
?>
<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $d['nama_pembeli']; ?></td>
<td><?php echo $d['produk']; ?></td>
<td><?php echo $d['qty']; ?></td>
<td>Rp <?php echo $d['total']; ?></td>
<td><?php echo $d['tanggal']; ?></td>
</tr>
<?php } ?>
</table>

<a class="back" href="dashboard.php">⬅ Kembali</a>

</div>
</body>
</html>