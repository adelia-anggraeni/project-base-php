<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Mahasiswa</title>

<style>
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    height: 100vh;
    margin: 0;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    display: flex;
    justify-content: center;
    align-items: center;
}

.card {
    width: 360px;
    background: white;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 12px 30px rgba(0,0,0,.25);
    animation: fadeIn 0.8s ease;
}

.card h2 {
    text-align: center;
    color: #2f80ed;
}

.card p {
    text-align: center;
    color: #777;
    margin-bottom: 25px;
}

.input-group {
    margin-bottom: 15px;
}

.input-group label {
    font-size: 14px;
}

.input-group input {
    width: 100%;
    padding: 11px;
    border-radius: 8px;
    border: 1px solid #ccc;
}

.input-group input:focus {
    outline: none;
    border-color: #2f80ed;
}

.btn {
    width: 100%;
    padding: 11px;
    background: #2f80ed;
    border: none;
    color: white;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
}

.btn:hover {
    background: #1c5fd4;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(25px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<script>
function validasiLogin() {
    const nim = document.getElementById("nim").value;
    const password = document.getElementById("password").value;

    if (nim === "" || password === "") {
        alert("NIM dan Password wajib diisi!");
        return false;
    }
    return true;
}
</script>

</head>
<body>

<div class="card">
    <h2>Login Sistem Nilai</SAmp></h2>
    <p>Sistem Penilaian Akademik</p>

    <form action="proses_login.php" method="post" onsubmit="return validasiLogin()">
        <div class="input-group">
            <label>USERNAME</label>
            <input type="text" id="username" name="username" placeholder="Masukkan Username">
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan Password">
        </div>

        <button class="btn" type="submit">Masuk</button>
    </form>
</div>

</body>
</html>

