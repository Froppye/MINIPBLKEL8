<?php
// koneksi ke database
$connection = mysqli_connect("localhost", "root", "", "aplikasi");

if (!$connection) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function query($query){
	global $connection;
	$result = mysqli_query($connection, $query);
	if (!$result) {
        die(mysqli_error($connection));
    }
	$rows = [];
    while( $row = mysqli_fetch_assoc($result) ){
    	$rows[] = $row;
    }
    return $rows;
}

function tambah($data){
    global $connection;

    $nama = htmlspecialchars($data["nama"]);
	$nrp = htmlspecialchars($data["nrp"]);
	$email = htmlspecialchars($data["email"]);
	$jurusan = htmlspecialchars($data["jurusan"]);

    $gambar = upload();
    if( !$gambar ){
    	return false;
    }

	$queryMhs = "INSERT INTO mahasiswa (id, nama, nrp, email, jurusan, gambar)
	             VALUES
	             ('', '$nama', '$nrp', '$email', '$jurusan', '$gambar')";

	 mysqli_query($connection, $queryMhs);

	 return mysqli_affected_rows($connection);
}

function upload() {

    $namaFile = $_FILES['gambar']['name'];
    $ukuranFile = $_FILES['gambar']['size'];
    $error = $_FILES['gambar']['error'];
    $tmpName = $_FILES['gambar']['tmp_name'];

    if( $error == 4) {
    	echo "<script>alert('pilih gambar terlebih dahulu');</script>";
        return false;	
    } 

    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $namaFile);
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    if( !in_array($ekstensiGambar, $ekstensiGambarValid) ){
    	echo "<script>alert('yang anda upload bukan gambar!');</script>";
    	return false;      
    }

    if( $ukuranFile > 1000000 ) {
    	echo "<script>alert('ukuran gambar terlalu besar');</script>";
    	return false;
    }

    if (!is_dir('img')) {
        mkdir('img');
    }

    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiGambar;

    move_uploaded_file($tmpName, 'img/' . $namaFileBaru);

    return $namaFileBaru;
}

function hapus($id){
	global $connection;
	$id = (int)$id;
	mysqli_query($connection, "DELETE FROM mahasiswa WHERE id = $id");
	return mysqli_affected_rows($connection);
}

function ubah($data)  {
    global $connection;

    $id = $data["id"];
    $nama = htmlspecialchars($data["nama"]);
	$nrp = htmlspecialchars($data["nrp"]);
	$email = htmlspecialchars($data["email"]);
	$jurusan = htmlspecialchars($data["jurusan"]);
	$gambarLama = htmlspecialchars($data["gambarLama"]);

    if( $_FILES['gambar']['error'] === 4){
    	$gambar = $gambarLama;
    } else {
    	$gambar = upload();
        if (!$gambar) {
            return false;
        }
    }

	$queryMhs = "UPDATE mahasiswa SET 
                 nrp = '$nrp',
                 nama = '$nama',
                 email = '$email',
                 jurusan = '$jurusan',
                 gambar = '$gambar' 
                 WHERE id = $id";

	 mysqli_query($connection, $queryMhs);

	 return mysqli_affected_rows($connection);
}

function cari($keyword){
    global $connection;
    $keyword = mysqli_real_escape_string($connection, $keyword);

	$queryKeyword = "SELECT * FROM mahasiswa
	          WHERE
	          nama LIKE '%$keyword%' OR 
	          nrp LIKE '%$keyword%' OR
	          email LIKE '%$keyword%' OR
	          jurusan LIKE '%$keyword%'";
    return query($queryKeyword);
}

function registrasi($data) {
    global $connection;

    // 🔴 FIX UTAMA LOGIN
    $username = strtolower(stripcslashes($data["username"]));
    $password = mysqli_real_escape_string($connection, $data["password"]);
    $password2 = mysqli_real_escape_string($connection, $data["password2"]);

    $result = mysqli_query($connection, "SELECT username FROM user WHERE username ='$username'");
    
    if( mysqli_fetch_assoc($result) ) {
        echo "<script>
            alert('username sudah terdaftar')
            document.location.href = 'registrasi.php';
        </script>";
        return false;     
    }

    // 🔴 PASSWORD CONFIRMATION DIHIDUPKAN KEMBALI
    if( $password !== $password2 ){
        echo "<script>
                alert('konfirmasi password tidak sesuai');
                document.location.href = 'registrasi.php';
              </script>";
        return false;
    }

    $password = password_hash($password, PASSWORD_DEFAULT);

    mysqli_query($connection, "INSERT INTO user (id, username, password)
                               VALUES('', '$username', '$password')");

    return mysqli_affected_rows($connection);
}
?>
