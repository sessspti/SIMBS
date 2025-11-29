<?php
    session_start();
    if( !isset($_SESSION["login"]) ) {
        header("Location: login.php");
        exit;
    }  
require("function.php");
    if(isset($_POST['tombol_submit'])){
        if(tambah_data_kategori($_POST) > 0){
            echo "
                <script>
                    alert('Data berhasil ditambahkan ke database!');
                    document.location.href = 'index_kategori.php';
                </script>
            ";
        }else{
            echo "
                <script>
                    alert('Data gagal ditambahkan ke database!');
                    document.location.href = 'index_kategori.php';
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

    <!-- MAIN SECTION START  -->
     <section>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="login-card">
                        <h1 class="text-center mb-4">Tambah Data Kategori</h1>
                        <form action="" method = "POST">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Kategori</label>
                                    <input type="text" class="form-control" name="nama_kategori" id="nama_kategori" placeholder="nama_kategori" autocomplete="off" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Deskripsi</label>
                                    <input type="text" class="form-control" name="deskripsi" id="deskripsi" placeholder="deskripsi" autocomplete="off" required>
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