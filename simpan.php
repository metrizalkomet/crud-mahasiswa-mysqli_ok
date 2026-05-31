<?php

include 'koneksi.php';

$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];

$stmt = $conn->prepare(
"INSERT INTO mahasiswa
(nim,nama,jurusan,alamat)
VALUES (?,?,?,?)"
);

if(!$stmt){
    die("Prepare gagal : " . $conn->error);
}

$stmt->bind_param(
"ssss",
$nim,
$nama,
$jurusan,
$alamat
);

if($stmt->execute()){

    header("Location:index.php");

}else{

    echo "Gagal menyimpan data : "
    . $stmt->error;

}

$stmt->close();

?>