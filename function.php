<?php

// koneksi ke database
// var conn = fungsi koneksi("nama_host", "username", "password", "nama_db"); 
// cara cek username di db mysql dengan CMD --> select user();
$conn = mysqli_connect("localhost", "root", "", "simbs");


// fungsi untuk menampilkan data dari database
function query($query){
    global $conn;

	$result = mysqli_query($conn, $query);
	$rows = [];
	while( $row = mysqli_fetch_assoc($result) ) {
		$rows[] = $row;
	}
	return $rows;
}

// fungsi untuk menambahkan data buku ke database
function tambah_data($data){
	global $conn;
	 $nama = $data['nama'];
	 $deskripsi = $data['deskripsi'];
	 $penulis = $data['penulis'];
	 $penerbit = $data['penerbit'];
     $tahun_terbit = $data['tahun_terbit'];
     $id_kategori = $data['id_kategori'];
	 $gambar = $data['gambar'];
     

    // UPLOAD GAMBAR
    $gambar = upload_gambar($nama);
    if( !$gambar){
        return false;
    }

	$query = "INSERT INTO buku 
				(nama, deskripsi, penulis, penerbit, tahun_terbit, id_kategori, gambar)
			  VALUES 
				('$nama', '$deskripsi', '$penulis', '$penerbit', '$tahun_terbit', '$id_kategori', '$gambar')"; 
	mysqli_query($conn, $query);

    return mysqli_affected_rows($conn); 

}

// fungsi untuk menambahkan data kategori ke database
function tambah_data_kategori($data){
    global $conn;
    $nama_kategori = $data['nama_kategori'];
	$deskripsi = $data['deskripsi'];


    $query = "INSERT INTO kategori 
				(nama_kategori, deskripsi)
			  VALUES 
				('$nama_kategori', '$deskripsi')"; 
	mysqli_query($conn, $query);

    return mysqli_affected_rows($conn); 
}

// fungsi untuk mengubah data dari database
function ubah_data($data){
    global $conn;

    $id = $data['id'];
    $nama = $data['nama'];
    $deskripsi = $data['deskripsi'];
    $penulis = $data['penulis'];
    $penerbit = $data['penerbit'];
    $tahun_terbit = $data['tahun_terbit'];
    $id_kategori = $data['id_kategori'];
    $gambar = $data['gambar'];

        // gambar lama
    $gambarLama = $data['gambarLama'];

    // cek apakah user upload gambar baru
    if( $_FILES['gambar']['error'] === 4 ){
        // tidak upload → pakai gambar lama
        $gambar = $gambarLama;
    }else{
        // upload gambar baru
        $namaFile = $_FILES['gambar']['name'];
        $tmpName = $_FILES['gambar']['tmp_name'];

        // pindahkan file
        move_uploaded_file($tmpName, 'img/' . $namaFile);

        $gambar = $namaFile;
    }

    $query = "UPDATE buku SET
                nama = '$nama',
                deskripsi = '$deskripsi',
                penulis = '$penulis',
                penerbit = '$penerbit',
                tahun_terbit = '$tahun_terbit',
                id_kategori = '$id_kategori',
                gambar = '$gambar'
              WHERE id = $id
             ";

     $result = mysqli_query($conn, $query);
     
     return mysqli_affected_rows($conn); 
}

// fungsi untuk mengubah data kategori dari database
function ubah_data_kategori($data){
    global $conn;

    $id = $data['id'];
    $nama_kategori = $data['nama_kategori'];
    $deskripsi = $data['deskripsi'];
 
    $query = "UPDATE kategori SET
                nama_kategori = '$nama_kategori',
                deskripsi = '$deskripsi'
              WHERE id = $id
             ";

     $result = mysqli_query($conn, $query);
     
     return mysqli_affected_rows($conn); 
}


// fungsi untuk menghapus data dari database
function hapus_data($id){
    global $conn;

    $query = "DELETE FROM buku WHERE id = $id";

    $result = mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}


// fungsi untuk menghapus data kategori dari database
function hapus_data_kategori($id){
    global $conn;

    $query = "DELETE FROM kategori WHERE id = $id";

    $result = mysqli_query($conn, $query);

    return mysqli_affected_rows($conn);    
}

// fungsi untuk mencari data
function cari_buku($keyword){
    global $conn;

    $query = "SELECT * FROM buku
              WHERE
              nama LIKE '%$keyword%' OR
              penulis LIKE '%$keyword%' OR
              penerbit LIKE '%$keyword%' 
              
            ";
    return query($query);
    
}

// fungsi untuk mencari data kategori
function search_data_kategori($keyword){
    global $conn;

    $query = "SELECT * FROM kategori
              WHERE
              nama_kategori LIKE '%$keyword%'  
             ";
    return query($query);
}


// FUNGSI UNTUK UPLOAD GAMBAR
function upload_gambar($nama){

    // SETTING GAMBAR
    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    // cek apakah tidak ada gambar yang diupload
    if( $error === 4 ) {
        echo "<script>
                alert('pilih gambar terlebih dahulu!');
              </script>";
        return false;
    }

    // cek apakah yang diupload adalah gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));
    if( !in_array($ekstensiGambar, $ekstensiGambarValid) ) {
        echo "<script>
                alert('yang anda upload bukan gambar!');
              </script>";
        return false;
    }

    // cek jika ukurannya terlalu besar
    // maks --> 2MB
    if( $ukuranFile > 2000000 ) {
        echo "<script>
                alert('ukuran gambar terlalu besar!');
              </script>";
        return false;
    }

    // lolos pengecekan, gambar siap diupload
    // generate nama gambar baru
    $namaFileBaru = preg_replace('/\s+/', '_', $nama);
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;
}

// REGISTER
function register($data_register){
    global $conn;

   // tampung data
    $username = strtolower($data_register['username']);
    $email    = $data_register['email'];
    $password = mysqli_real_escape_string($conn, $data_register['password']);

    // cek username sudah ada atau belum
    $query  = "SELECT * FROM user WHERE username = '$username' OR email = '$email'";
    $result = mysqli_query($conn, $query);

    // jika ada user dengan username atau email tersebut
    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);

        // cek username duplikat
        if($row['username'] == $username){
            return "Username sudah terdaftar!";
        }
        // cek email duplikat
        if($row['email'] == $email){
            return "Email sudah terdaftar. Gunakan email lain!";
        }
    }

    // cek panjang password
    if(strlen($password) < 8){
        return "Password harus lebih atau sama dengan 8!";
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($conn, "INSERT INTO user (id, username, email, password) VALUES('', '$username', '$email', '$password')");

    return true;
}

// LOGIN
function login($data){
    global $conn;
     
    $username = $data['username'];
    $password = $data['password'];

    // cek username sudah ada atau belum
    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    // var_dump($result);
    // die;


     // Cek user ada atau tidak
    if(mysqli_num_rows($result) === 1){
        $row = mysqli_fetch_assoc($result);


        // var_dump($row);
        // die;

                // Verify password
        if(password_verify($password, $row["password"])) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $row['username'];
            // echo "masuk sini";
            return true;
        } else {
            // echo "tidak masuk";
            return "Password salah!";
        }
    }else {
        return "Username tidak ditemukan!"; // username tidak ditemukan
    }

}




?>
