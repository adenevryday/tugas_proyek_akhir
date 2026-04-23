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
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manajemen User</title>

<style>
body{font-family:Arial;background:#f4f6f9;padding:20px;}
.box{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 5px 10px rgba(0,0,0,.1);
}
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
table{
width:100%;
margin-top:20px;
border-collapse:collapse;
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
a{
text-decoration:none;
color:red;
}
</style>
</head>
<body>

<div class="box">
<h2>👤 Manajemen User</h2>

<form method="POST">
<input type="text" name="username" placeholder="Username" required>
<input type="text" name="password" placeholder="Password" required>

<select name="role" required>
<option value="">Pilih Role</option>
<option value="admin">Admin</option>
<option value="kasir">Kasir</option>
<option value="owner">Owner</option>
</select>

<button type="submit" name="simpan">Tambah User</button>
</form>

<?php
if(isset($_POST['simpan'])){
    $u = $_POST['username'];
    $p = $_POST['password'];
    $r = $_POST['role'];

    mysqli_query($conn,"
    INSERT INTO users(username,password,role)
    VALUES('$u','$p','$r')
    ");

    echo "<script>window.location='users.php';</script>";
}
?>

<table>
<tr>
<th>No</th>
<th>Username</th>
<th>Password</th>
<th>Role</th>
<th>Aksi</th>
</tr>

<?php
$no=1;
$data = mysqli_query($conn,"SELECT * FROM users");
while($d=mysqli_fetch_array($data)){
?>
<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $d['username']; ?></td>
<td><?php echo $d['password']; ?></td>
<td><?php echo $d['role']; ?></td>
<td>
<a href="hapus_user.php?id=<?php echo $d['id']; ?>">Hapus</a>
</td>
</tr>
<?php } ?>

</table>

<br>
<a href="dashboard.php">⬅ Kembali</a>

</div>
</body>
</html>