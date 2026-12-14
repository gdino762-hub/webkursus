<?php include 'counter.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body, html{
            overflow-x: hidden;
            width: 100%;
        }
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="navbar navbar-expand-lg navbar-dark fixed-top" style="background-color: #df8f0d;">
        <div class="container">
            <a href="index.php" class="navbar-brand"><img src="img/logo.png" style="width: 42px; height: 42px;">NextGen Course</a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
            <div class="navbar-collapse collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="index.php" class="nav-link">Profile</a></li>
                    <li class="nav-item"><a href="kursus.php" class="nav-link">Pilihan Kursus</a></li>
                    <li class="nav-item"><a href="galeri.php" class="nav-link">Galeri Kami</a></li>
                    <li class="nav-item"><a href="testimoni.php" class="nav-link">Testimoni Pelanggan</a></li>
                    <li class="nav-item"><a href="#" class="nav-link">Jumlah Pengunjung: <?php echo $jumlah; ?></a></li>
                </ul>
            </div>
        </div>
    </div>
