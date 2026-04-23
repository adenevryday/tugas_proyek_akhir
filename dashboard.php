<?php
include 'koneksi.php';
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
}

$jmlProduk = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(*) as total FROM produk"));
$jmlJual   = mysqli_fetch_array(mysqli_query($conn,"SELECT COUNT(*) as total FROM penjualan"));
$omzet     = mysqli_fetch_array(mysqli_query($conn,"SELECT SUM(total) as total FROM penjualan"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}
body{display:flex;background:#f4f6f9;}

.sidebar{
width:220px;
height:100vh;
background:linear-gradient(180deg,#ff4b5c,#ff7b54);
padding:20px;
color:white;
position:fixed;
}

.sidebar h2{margin-bottom:25px;text-align:center;}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px;
margin:8px 0;
border-radius:10px;
}

.sidebar a:hover{
background:rgba(255,255,255,.2);
}

.content{
margin-left:220px;
padding:20px;
width:100%;
}

.top{
background:white;
padding:15px;
border-radius:15px;
box-shadow:0 5px 10px rgba(0,0,0,.1);
}

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:15px;
margin-top:20px;
}

.card{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 5px 10px rgba(0,0,0,.1);
transition:.3s;
}

.card:hover{
transform:translateY(-5px);
}

.chart-box{
margin-top:20px;
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 5px 10px rgba(0,0,0,.1);
}
</style>
</head>
<body>

<div class="sidebar">
<h2>🍰 Indah Lestari</h2>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="produk.php">📦 Produk</a>
<a href="penjualan.php">🛒 Penjualan</a>
<a href="laporan.php">📄 Laporan</a>
<a href="logout.php">🚪 Logout</a>
</div>

<div class="content">

<div class="top">
<h2>Selamat Datang, <?php echo $_SESSION['username']; ?> 👋</h2>
<p>Sistem Penjualan Toko Kue</p>
</div>

<div class="cards">
<div class="card">
<h3>📦 Total Produk</h3>
<p><?php echo $jmlProduk['total']; ?></p>
</div>

<div class="card">
<h3>🛒 Total Transaksi</h3>
<p><?php echo $jmlJual['total']; ?></p>
</div>

<div class="card">
<h3>💰 Omzet</h3>
<p>Rp <?php echo number_format($omzet['total']); ?></p>
</div>
</div>

<div class="chart-box">
<h3>📊 Grafik Penjualan</h3>
<canvas id="grafik"></canvas>
</div>

</div>

<script>
const ctx = document.getElementById('grafik');

new Chart(ctx, {
type: 'bar',
data: {
labels: ['Produk','Transaksi','Omzet'],
datasets: [{
label: 'Data Toko',
data: [
<?php echo $jmlProduk['total']; ?>,
<?php echo $jmlJual['total']; ?>,
<?php echo $omzet['total'] ?: 0; ?>
],
borderWidth:1
}]
}
});
</script>

</body>
</html>