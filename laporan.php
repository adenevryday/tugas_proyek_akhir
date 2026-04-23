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
<title>Laporan Penjualan</title>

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

h2{
color:#ff4b5c;
margin-bottom:15px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:15px;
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

.total{
margin-top:15px;
padding:15px;
background:#fff3f4;
border-radius:10px;
font-size:18px;
font-weight:bold;
}

a{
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
<h2>📄 Laporan Penjualan</h2>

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
<td>Rp <?php echo number_format($d['total']); ?></td>
<td><?php echo $d['tanggal']; ?></td>
</tr>
<?php } ?>
</table>

<?php
$total = mysqli_query($conn,"SELECT SUM(total) as semua FROM penjualan");
$t = mysqli_fetch_array($total);
?>

<div class="total">
💰 Total Pemasukan: Rp <?php echo number_format($t['semua']); ?>
</div>

<a href="dashboard.php">⬅ Kembali</a>

</div>
</body>
</html>