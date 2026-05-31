<?php

include 'koneksi.php';

$id = $_GET['id'];

$stmt = $conn->prepare(
"SELECT * FROM mahasiswa WHERE id=?"
);

$stmt->bind_param("i",$id);

$stmt->execute();

$result = $stmt->get_result();

$data = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Mahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Edit Mahasiswa</h2>

<form action="update.php" method="POST">

<input type="hidden"
       name="id"
       value="<?= $data['id']; ?>">

<div class="mb-3">
<label>NIM</label>
<input type="text"
       name="nim"
       class="form-control"
       value="<?= $data['nim']; ?>"
       required>
</div>

<div class="mb-3">
<label>Nama</label>
<input type="text"
       name="nama"
       class="form-control"
       value="<?= $data['nama']; ?>"
       required>
</div>

<div class="mb-3">
<label>Jurusan</label>
<input type="text"
       name="jurusan"
       class="form-control"
       value="<?= $data['jurusan']; ?>"
       required>
</div>

<div class="mb-3">
<label>Alamat</label>
<textarea name="alamat"
          class="form-control"><?= $data['alamat']; ?></textarea>
</div>

<button type="submit"
        class="btn btn-primary">
Update
</button>

<a href="index.php"
   class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</body>
</html>