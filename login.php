<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Toko Indah Lestari</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, sans-serif;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#ff9a9e,#fad0c4);
}

.box{
    width:350px;
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.15);
    animation:fade 1s ease;
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#ff4b5c;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border:1px solid #ddd;
    border-radius:10px;
    outline:none;
}

input:focus{
    border-color:#ff4b5c;
}

button{
    width:100%;
    padding:12px;
    background:#ff4b5c;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#e63e50;
}

@keyframes fade{
    from{
        opacity:0;
        transform:translateY(-20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}
</style>
</head>
<body>

<div class="box">
    <h2>🍰 Login Admin</h2>

    <form action="cek_login.php" method="POST">
        <input type="text" name="username" placeholder="Masukkan Username" required>

        <input type="password" name="password" placeholder="Masukkan Password" required>

        <button type="submit">Masuk</button>
    </form>
</div>

</body>
</html>