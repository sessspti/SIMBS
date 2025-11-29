<?php

    session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }                                                                                                      
     require("function.php");
  
    // pagination
    // konfigurasi
    $jumlahDataPerHalaman = 5;
    $jumlahData = count(query("SELECT * FROM buku"));
    $jumlahHalaman = ceil($jumlahData / $jumlahDataPerHalaman);
    $halamanAktif = ( isset($_GET["halaman"]) ) ? $_GET["halaman"] : 1;
    $awalData = ( $jumlahDataPerHalaman * $halamanAktif ) - $jumlahDataPerHalaman;

    $query = query("
          SELECT
          buku.*,
          kategori.nama_kategori
          FROM buku
          INNER JOIN kategori ON buku.id_kategori = kategori.id
          ORDER BY buku.tahun_terbit DESC
          LIMIT $awalData, $jumlahDataPerHalaman
       ");

$buku = $query;

    if(isset($_POST['tombol_search'])){
      $buku = cari_buku($_POST['keyword']);
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMBS</title>
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
      <style>
    body {
        background: url('img/bg.jpg') no-repeat center center fixed;
        background-size: cover;
    }
        .login-card {
            margin-top: 5%;
            margin-bottom : 10%;
            padding: 30px;
            border-radius: 10px;
            background: white; 
            backdrop-filter: blur(10px); 
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 18px rgba(0,0,0,0.1);
        }
        .btn-login {
            background-color: #d2b48c;
            border: none;
            color: white;
            padding: 10px;
            border-radius: 6px;
            transition: 0.2s;
        }

        .btn-login:hover {
            background-color: #c2a07d; 
        }

    </style>
</head>
<body>
 

<!-- NAVBAR SECTION START -->
  <nav class="navbar navbar-expand-lg" style="background-color: #e8dac8; font-size: 20px">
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
            <form class="mb-2" action="" method="POST">
              <div class="input-group">
                <input type="text" class="form-control" name="keyword" placeholder="Cari produk..." autocomplete="off">
                  <button class="btn btn-primary" type="submit" name="tombol_search">
                    <i class="bi bi-search"></i> Cari
                  </button>
              </div>
            </form>
    </div>
  </nav>
<!-- NAVBAR SECTON END -->
 

<!-- CONTENT SECTION START -->
<section>
    <h1 class="text-center mb-4" style= "background-color: #e8dac8">Haloo, Selamat Datang <?= $_SESSION['username']?> 👋🏻</h1>
  <div class="container">
    
    <div class="login-card">
    <h1  class="text-center mb-4">Data Buku</h1>
    <div class="d-flex justify-content-between align-items-center">
           <!-- PAGINATION -->
                <nav aria-label="Page navigation example">
                    <ul class="pagination">
                            <!-- Tombol Previous -->
                        <?php if ($halamanAktif > 1) : ?>
                            <li class="page-item">
                                <a class="page-link" href="?halaman=<?= $halamanAktif - 1; ?>">&laquo;</a>
                            </li>
                        <?php endif; ?>


                        <!-- Daftar halaman -->
                        <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
                            <?php if ($i == $halamanAktif) : ?>
                                <li class="page-item active">
                                    <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                                </li>
                            <?php else : ?>
                                <li class="page-item">
                                    <a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a>
                                </li>
                            <?php endif; ?>
                        <?php endfor; ?>


                        <!-- Tombol Next -->
                        <?php if ($halamanAktif < $jumlahHalaman) : ?>
                            <li class="page-item">
                                <a class="page-link" href="?halaman=<?= $halamanAktif + 1; ?>">&raquo;</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
    </div>
    <table class="table  table-striped table-hover">
      <tr>
        <th>No.</th>
        <th>Nama</th>
        <th>Deskripsi</th>
        <th>Penulis</th>
        <th>Penerbit</th>
        <th>Tahun Terbit</th>
        <th>Kategori</th>
        <th>Gambar</th>
        <th>Aksi</th>
      </tr>

      <?php $no=1 ?>
      <?php foreach($buku as $data): ?>

      <tr>
        <td> <?= $no ?> </td>
        <td> <?= $data['nama'] ?> </td>
        <td> <?= $data['deskripsi'] ?> </td>
        <td> <?= $data['penulis'] ?> </td>
        <td> <?= $data['penerbit'] ?> </td>
        <td> <?= $data['tahun_terbit'] ?> </td>
        <td> <?= $data['nama_kategori'] ?> </td>
        <td> 
         <img src="img/<?= $data['gambar'] ?>" height="70" width="70" alt="">
        </td>
         <td>
          <a href="ubah_data.php?id=<?= $data['id'] ?>">
            <button class="btn-sm btn-success">Edit</button>
          </a>
                        
          <a href="hapus_data.php?id=<?= $data['id'] ?>">
            <button class="btn-sm btn-danger">Hapus</button>
          </a>
        </td>
      </tr>
      <?php $no++; ?>
      <?php endforeach; ?>
    </table>
          <a href="tambah_data.php">
            <button class="mb-2 btn-sm btn-primary">Tambah Data</button>
          </a>


    </div>
    
  </div>
 </section>
 <!-- CONTETNT SECTION END  -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>