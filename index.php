<?php

require_once 'config.php';

cekLogin();

// ambil data alumni sama users
$result = $conn->query("
    SELECT *
    FROM alumni
    ORDER BY id_alumni DESC
");

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Alumni</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f1f5f9;
    font-family:Arial,sans-serif;
}

.navbar{
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

.card-table{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.table th{
    background:#0d6efd;
    color:white;
}

.btn{
    border-radius:10px;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

    <div class="container">

        <a class="navbar-brand fw-bold" href="#">
            Sistem Alumni
        </a>

        <div class="d-flex align-items-center">

            <span class="text-white me-3">

                Halo,
                <?= $_SESSION['nama']; ?>

            </span>

            <a href="logout.php"
               class="btn btn-light btn-sm">

               Logout

            </a>

        </div>

    </div>

</nav>

<div class="container mt-5">

    <div class="card-table">

        <div class="d-flex justify-content-between mb-4">

            <h3 class="fw-bold">
                Data Alumni
            </h3>

            <?php if($_SESSION['role'] == 'admin') : ?>

                <a href="add.php"
                   class="btn btn-primary">

                   + Tambah Alumni

                </a>

            <?php endif; ?>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead>

                    <tr>

                        <th>No</th>
                        <th>Nama</th>
                        <th>NPM</th>
                        <th>Jurusan</th>
                        <th>Tahun Lulus</th>
                        <th>No Telp</th>
                        <th>Alamat</th>

                        <?php if($_SESSION['role'] == 'admin') : ?>

                            <th>Aksi</th>

                        <?php endif; ?>

                    </tr>

                </thead>

                <tbody>

                <?php $no = 1; ?>

                <?php while($row = mysqli_fetch_assoc($result)) : ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td><?= $row['nama']; ?></td>

                        <td><?= $row['npm']; ?></td>

                        <td><?= $row['jurusan']; ?></td>

                        <td><?= $row['tahun_lulus']; ?></td>

                        <td><?= $row['no_telp']; ?></td>

                        <td><?= $row['alamat']; ?></td>

                        <?php if($_SESSION['role'] == 'admin') : ?>

                        <td>

                            <a href="edit.php?id=<?= $row['id_alumni']; ?>"
                               class="btn btn-warning btn-sm">

                               Edit

                            </a>

                            <a href="delete.php?id=<?= $row['id_alumni']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin hapus data?')">

                               Hapus

                            </a>

                        </td>

                        <?php endif; ?>

                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>