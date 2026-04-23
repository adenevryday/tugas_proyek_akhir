<?php
include 'koneksi.php';
session_start();

if(!isset($_SESSION['username'])){
    header("location:login.php");
}

$id = $_GET['id'] ?? '';
$data = null;

if($id != ''){
    $q = mysqli_query($conn,"SELECT * FROM penjualan WHERE id='$id'");
    $data = mysqli_fetch_array($q);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pembayaran</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}
body{
background:#f4f6f9;
padding:20px;
}
.box{
max-width:600px;
margin:auto;
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 5px 10px rgba(0,0,0,.1);
animation:fade .8s;
}
h2{color:#ff4b5c;margin-bottom:15px;}
.item{margin:10px 0;padding:10px;background:#fafafa;border-radius:10px;}
input,select,button{
width:100%;
padding:12px;
margin-top:10px;
border:1px solid #ddd;
border-radius:10px;
}
button{
background:#ff4b5c;
color:white;
border:none;
cursor:pointer;
}
button:hover{transform:translateY(-2px);}
a{
display:inline-block;
margin-top:15px;
text-decoration:none;
background:#555;
color:white;
padding:10px 15px;
border-radius:10px;
}
.struk{
margin-top:20px;
padding:15px;
border:2px dashed #ccc;
border-radius:10px;
background:#fffaf9;
}
@keyframes fade{
from{opacity:0;transform:translateY(20px);}
to{opacity:1;transform:translateY(0);}
}
</style>
</head>
<body>

<div class="box">
<h2>💳 Modul Pembayaran</h2>

<?php if($data){ ?>
<div class="item">👤 Pembeli: <?php echo $data['nama_pembeli']; ?></div>
<div class="item">🍰 Produk: <?php echo $data['produk']; ?></div>
<div class="item">📦 Qty: <?php echo $data['qty']; ?></div>
<div class="item">💰 Total: Rp <?php echo number_format($data['total']); ?></div>

<form method="POST">
<select name="metode" required>
<option value="">Pilih Metode Bayar</option>
<option>Cash</option>
<option>Transfer</option>
<option>QRIS</option>
</select>

<input type="number" name="bayar" placeholder="Uang Dibayar" required>
<button type="submit" name="proses">Proses Pembayaran</button>
</form>
<?php } else { ?>
<p>Pilih transaksi dari halaman penjualan.</p>
<?php } ?>

<?php
if(isset($_POST['proses']) && $data){
    $bayar = $_POST['bayar'];
    $kembali = $bayar - $data['total'];
    $metode = $_POST['metode'];
?>
<div class="struk">
<h3>🧾 STRUK PEMBAYARAN</h3>
<hr><br>
Toko : Indah Lestari <br>
Pembeli : <?php echo $data['nama_pembeli']; ?><br>
Produk : <?php echo $data['produk']; ?><br>
Qty : <?php echo $data['qty']; ?><br>
Metode : <?php echo $metode; ?><br>
Total : Rp <?php echo number_format($data['total']); ?><br>
Bayar : Rp <?php echo number_format($bayar); ?><br>
Kembali : Rp <?php echo number_format($kembali); ?><br><br>
Terima kasih 🙏
</div>
<?php } ?>

<a href="penjualan.php">⬅ Kembali</a>

</div>
</body>
</html>