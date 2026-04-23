<?php
include 'koneksi.php';
session_start();

/* cek login */
if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit;
}

/* hanya admin */
if($_SESSION['role'] != 'admin'){
    echo "Akses ditolak!";
    exit;
}

/* ambil id */
$id = $_GET['id'];

/* ambil data user */
$query = mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");
$data  = mysqli_fetch_array($query);

/* proses update */
if(isset($_POST['update'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    mysqli_query($conn,"
        UPDATE users SET
        username='$username',
        password='$password',
        role='$role'
        WHERE id='$id'
    ");

    header("Location: users.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit User</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    padding:20px;
}
.box{
    max-width:500px;
    margin:auto;
    background:white;
    padding:20px;
    border-radius:15px;
    box-shadow:0 5px 10px rgba(0,0,0,.1);
}
h2{
    color:#ff4b5c;
}
input,select,button{
    width:100%;
    padding:10px;
    margin:8px 0;
    border:1px solid #ddd;
    border-radius:10px;
}
button{
    background:#ff4b5c;
    color:white;
    border:none;
    cursor:pointer;
}
button:hover{
    opacity:.9;
}
a{
    text-decoration:none;
    color:#555;
}
</style>
</head>
<body>

<div class="box">
<h2>✏️ Edit User</h2>

<form method="POST">
    <input type="text" name="username" value="<?php echo $data['username']; ?>" required>

    <input type="text" name="password" value="<?php echo $data['password']; ?>" required>

    <select name="role" required>
        <option value="admin" <?php if($data['role']=='admin') echo 'selected'; ?>>Admin</option>
        <option value="kasir" <?php if($data['role']=='kasir') echo 'selected'; ?>>Kasir</option>
        <option value="owner" <?php if($data['role']=='owner') echo 'selected'; ?>>Owner</option>
    </select>

    <button type="submit" name="update">💾 Simpan</button>
</form>

<br>
<a href="users.php">⬅ Kembali</a>
</div>

</body>
</html>