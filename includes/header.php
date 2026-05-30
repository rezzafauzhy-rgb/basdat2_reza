<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SIAKAD UNIPI</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f4f6f9;
        }

        .navbar{
            background:#007bff;
            padding:15px;
        }

        .navbar ul{
            list-style:none;
            display:flex;
            flex-wrap:wrap;
            gap:15px;
        }

        .navbar ul li{
            list-style:none;
        }

        .navbar ul li a{
            color:white;
            text-decoration:none;
            font-weight:bold;
            padding:8px 12px;
            border-radius:5px;
            display:block;
        }

        .navbar ul li a:hover{
            background:#0056b3;
            color:white;
        }

        .container{
            width:95%;
            margin:20px auto;
            background:white;
            padding:20px;
            border-radius:10px;
            box-shadow:0 2px 8px rgba(0,0,0,0.1);
        }

        h2{
            margin-bottom:20px;
            color:#333;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:15px;
        }

        table th{
            background:#007bff;
            color:white;
            padding:12px;
            text-align:center;
        }

        table td{
            padding:10px;
            text-align:center;
        }

        table,
        th,
        td{
            border:1px solid #ddd;
        }

        tr:nth-child(even){
            background:#f8f9fa;
        }

        tr:hover{
            background:#e9ecef;
        }

        input,
        select{
            padding:8px;
            width:100%;
            border:1px solid #ccc;
            border-radius:5px;
        }

        button{
            background:#007bff;
            color:white;
            border:none;
            padding:10px 15px;
            border-radius:5px;
            cursor:pointer;
        }

        button:hover{
            background:#0056b3;
        }

        .card{
            background:white;
            border-left:5px solid #007bff;
            padding:20px;
            margin-bottom:15px;
            box-shadow:0 2px 5px rgba(0,0,0,0.1);
        }

    </style>

</head>

<body>

<div class="navbar">

    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="mahasiswa.php">Mahasiswa</a></li>
        <li><a href="dosen.php">Dosen</a></li>
        <li><a href="matkul.php">Mata Kuliah</a></li>
        <li><a href="kelas.php">Kelas</a></li>
        <li><a href="nilai.php">Nilai</a></li>
        <li><a href="transkrip.php">Transkrip</a></li>
        <li><a href="laporan.php">Laporan</a></li>
        <li><a href="log_nilai.php">Log Nilai</a></li>
        <li><a href="tentang.php">Tentang</a></li>
    </ul>

</div>

<div class="container">