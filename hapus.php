<?php

include 'koneksi.php';

$id = $_GET['id'];

$stmt = $conn->prepare(
"DELETE FROM mahasiswa
WHERE id=?"
);

$stmt->bind_param(
"i",
$id
);

if($stmt->execute()){

    header("Location:index.php");

}else{

    echo "Gagal menghapus data : "
    . $stmt->error;

}

$stmt->close();

?>