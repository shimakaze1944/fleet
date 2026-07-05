<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pakai Kendaraan - Fleet</title>

    <link rel="stylesheet" href="../css/style.css">

    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background:#f5f6fa;
            margin:0;
            padding:0;
        }

        .container{
            width:90%;
            max-width:500px;
            margin:60px auto;
            background:#fff;
            padding:30px;
            border-radius:12px;
            box-shadow:0 5px 15px rgba(0,0,0,.1);
        }

        h2{
            text-align:center;
            margin-bottom:30px;
        }

        .menu{
            display:flex;
            flex-direction:column;
            gap:15px;
        }

        .menu button{
            padding:15px;
            font-size:16px;
            cursor:pointer;
            border:none;
            border-radius:8px;
            transition:.2s;
        }

        .btn-pinjam{
            background:#198754;
            color:white;
        }

        .btn-pinjam:hover{
            background:#157347;
        }

        .btn-kembali{
            background:#0d6efd;
            color:white;
        }

        .btn-kembali:hover{
            background:#0b5ed7;
        }

        .btn-home{
            background:#6c757d;
            color:white;
        }

        .btn-home:hover{
            background:#5c636a;
        }
    </style>

</head>

<body>

<div class="container">

    <h2>Pakai Kendaraan</h2>

    <div class="menu">

        <button
            class="btn-pinjam"
            onclick="location.href='pinjam.php'">
            Pinjam Kendaraan
        </button>

        <button
            class="btn-kembali"
            onclick="location.href='kembali.php'">
            Kembalikan Kendaraan
        </button>

        <button
            class="btn-home"
            onclick="location.href='../index.php'">
            Kembali ke Home
        </button>

    </div>

</div>

</body>
</html>