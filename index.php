<?php
include 'koneksi.php';

$result = $conn->query("SELECT * FROM mahasiswa ORDER BY id DESC");

if (!$result) {
    die("Query gagal : " . $conn->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Data Mahasiswa</h2>

    <a href="tambah.php" class="btn btn-primary mb-3">
        Tambah Mahasiswa
    </a>

    <table class="table table-bordered table-striped">

        <thead>
            <tr>
                <th>No</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php
        $no = 1;
        while($row = $result->fetch_assoc()){
        ?>

            <tr>

                <td><?= $no++; ?></td>

                <td><?= $row['nim']; ?></td>

                <td><?= $row['nama']; ?></td>

                <td><?= $row['jurusan']; ?></td>

                <td><?= $row['alamat']; ?></td>

                <td>

                    <a href="edit.php?id=<?= $row['id']; ?>"
                       class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <a href="hapus.php?id=<?= $row['id']; ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus data?')">
                        Hapus
                    </a>

                </td>

            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>