<?php

    session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }
    require("function.php");

    $query = query('SELECT * FROM kategori');
    $kategori = $query;

    if(isset($_POST['tombol_submit'])){
        if(tambah_data($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil ditambahkan ke database!');
                    document.location.href = 'index.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Data gagal ditambahkan ke database!');
                    document.location.href = 'index.php';
                </script>
            ";
        }
    }






?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data</title>

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
     <style>
        body {
            /* Ganti 'img/bg.jpg' dengan path gambar latar belakang Anda */
            background: url('img/bg.jpg') no-repeat center center fixed; 
            background-size: cover;
        }
        .login-card {
            margin-top: 10%;
            margin-bottom : 10%;
            padding: 30px;
            border-radius: 10px;
            background: white; 
            backdrop-filter: blur(10px); 
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 18px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>

<!-- NAVBAR SECTION START -->
<nav class="navbar navbar-expand-lg" style="background-color: #e8dac8;">
  <div class="container-fluid">
    <a class="navbar-brand" style="color: black; font-size: 35px">SIMBS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
            <li class="nav-item">
            <a class="nav-link active" style="color: black;" href="index.php">Data Buku</a>
            </li>
            <li class="nav-item">
            <a class="nav-link" style="color: black;" href="index_kategori.php">Data Kategori</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" style="color: black;" href="logout.php">Logout</a>
            </li>
      </ul>
    </div>
  </div>
</nav>
<!-- NAVBAR SECTION END -->

<!-- MAIN SECTION START -->
 <section class="pt-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="login-card">
                <h1 class="text-center mb-4 mt-3">Tambah Data Buku</h1>
                 <form action="" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama</label>
                        <input type="text" class="form-control" name="nama" id="nama" placeholder="nama" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi"  id="deskripsi" placeholder="deskripsi" autocomplete="off" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Penulis</label>
                        <input type="text" class="form-control" name="penulis" id="penulis" placeholder="penulis" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Penerbit</label>
                        <input type="text" class="form-control" name="penerbit" id="penerbit" placeholder="penerbit" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Tahun Terbit</label>
                        <input type="number" class="form-control" name="tahun_terbit" id="tahun_terbit" placeholder="tahun_terbit" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori</label>
                            <select class="form-control" name="id_kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                <?php foreach ($kategori as $k): ?>
                                    <option value="<?= $k['id'];?>"><?= $k['nama_kategori'];?></option>
                                <?php endforeach ?>
                            </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Gambar</label>
                        <input type="file" class="form-control" name="gambar"  id="gambar" required >
                    </div>
                    <div class="mb-3">
                            <button class="btn-sm btn btn-primary" name="tombol_submit">Submit</button>
                    </div>
                </form>

            </div>

            </div>

            
        </div>
    </div>
 </section>
 
<!-- MAIN SECTION END -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>