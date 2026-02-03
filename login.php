<?php
session_start();
if (isset($_SESSION['login'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Sistem Keamanan Data Penilaian Pegawai</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            background: url('assets/img/bg-login.jpg') no-repeat center center/cover;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            width: 420px;
            padding: 40px 35px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.10);
            backdrop-filter: blur(15px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35);
            text-align: center;
        }

        /* ====== HEADER TEXT ====== */
        .login-container h2 {
            font-size: 20px;
            margin-bottom: 6px;
            color: #0a2a66;
            font-weight: 800;
            line-height: 1.4;
        }

        .project {
            font-weight: 700;
            margin-bottom: 28px;
            font-size: 15px;
            color: #0a2a66;
        }

        /* ====== FORM ====== */
        form {
            width: 100%;
        }

        .input-group {
            text-align: left;
            margin-bottom: 18px;
            width: 100%;
        }

        label {
    font-size: 13px;
    color: #0a2a66; /* biru tua */
    font-weight: 600;
}

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 14px;
            margin-top: 6px;
            border: none;
            border-radius: 8px;
            background: rgba(255,255,255,0.25);
            color: #0a2a66;
            font-size: 14px;
            outline: none;
        }

        input::placeholder {
            color: #e0e0e0;
        }

        /* ====== BUTTON LOGIN (SEJAJAR) ====== */
        button {
            width: 100%;
            padding: 13px;
            margin-top: 5px;
            border: none;
            border-radius: 8px;
            background: linear-gradient(45deg, #00c6ff, #0072ff);
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            transform: scale(1.03);
        }
    </style>
</head>

<body>

<div class="login-container">
    <h2>
        SISTEM KEAMANAN DATA PENILAIAN PEGAWAI  
        DISKOMINFO LOMBOK TENGAH
    </h2>

    <div class="project">Project Praktik Kerja Lapangan</div>

    <form action="proses_login.php" method="POST">
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit">LOGIN</button>
    </form>
</div>

</body>
</html>
