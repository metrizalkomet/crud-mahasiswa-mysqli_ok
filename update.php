<?php

include 'koneksi.php';

$id = $_POST['id'];
$nim = $_POST['nim'];
$nama = $_POST['nama'];
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];

$stmt = $conn->prepare(
"UPDATE mahasiswa
SET nim=?,
    nama=?,
    jurusan=?,
    alamat=?
WHERE id=?"
);

if(!$stmt){
    die("Prepare gagal : " . $conn->error);
}

$stmt->bind_param(
"ssssi",
$nim,
$nama,
$jurusan,
$alamat,
$id
);

if($stmt->execute()){

    header("Location:index.php");

}else{

    echo "Gagal update data : "
    . $stmt->error;

}

$stmt->close();

?>