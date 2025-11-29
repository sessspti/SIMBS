<?php
    session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }  
 require("function.php");
    $query = query("SELECT * FROM kategori");
    $kategori = $query;

    // untuk search
    if(isset($_POST['tombol_search'])){
        
        $kategori = search_data_kategori($_POST['keyword']);
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori</title>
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
<body style>
<!-- navbar start -->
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
<!-- navbar end  -->

<!-- main start -->
<section>
    <div class="container">
            <div class="login-card">
                <h1  class="text-center mb-4 mt-4">Data Kategori</h1>
                <table class="table  table-striped table-hover">
                <tr>
                    <th>No.</th>
                    <th>kategori</th>
                    <th>Deskripsi</th>
                    <th>Tanggal Input</th>
                    <th>Aksi</th>
                </tr>

                <?php $no=1 ?>
                <?php foreach($kategori as $k): ?>

                <tr>
                    <td> <?= $no ?> </td>
                    <td> <?= $k['nama_kategori'] ?> </td>
                    <td> <?= $k['deskripsi'] ?> </td>
                    <td> <?= $k['tanggal_input'] ?> </td> 
                    <td>
                        <a href="ubah_data_kategori.php?id=<?= $k['id'] ?>">
                            <button class="btn-sm btn-success">Edit</button>
                        </a>
                                        
                        <a href="hapus_data_kategori.php?id=<?= $k['id'] ?>">
                            <button class="btn-sm btn-danger">Hapus</button>
                        </a>
                    </td>
                </tr>
                <?php $no++; ?>
                <?php endforeach; ?>
            </table>
                <a href="tambah_data_kategori.php">
                    <button class="mb-2 btn-sm btn-primary">Tambah Data</button>
                </a>
            </div>
            

    </div>
</section>
<!-- main end -->  
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>