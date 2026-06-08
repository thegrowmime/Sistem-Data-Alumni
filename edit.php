<?php

require_once 'config.php';

cekLogin();
cekAdmin();

// ambil id
$id = $_GET['id'];

// ambil data dari alumni
$stmt = $conn->prepare("
    SELECT * FROM alumni
    WHERE id_alumni = ?
");

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

$data = $result->fetch_assoc();

// jika data tidak ada
if(!$data){

    header("Location: index.php");
    exit;

}

$error = "";

// proses update
if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $npm = trim($_POST['npm']);
    $nama = trim($_POST['nama']);
    $jurusan = trim($_POST['jurusan']);
    $tahun_lulus = trim($_POST['tahun_lulus']);
    $no_telp = trim($_POST['no_telp']);
    $alamat = trim($_POST['alamat']);

    // validasi data
    if(
        $npm == "" ||
        $nama == "" ||
        $jurusan == "" ||
        $tahun_lulus == "" ||
        $no_telp == "" ||
        $alamat == ""
    ){

        $error = "Semua field wajib diisi!";

    }else{

        // update data
        $update = $conn->prepare("
            UPDATE alumni
            SET
                npm = ?,
                nama = ?,
                jurusan = ?,
                tahun_lulus = ?,
                no_telp = ?,
                alamat = ?
            WHERE id_alumni = ?
        ");

        $update->bind_param(
            "ssssssi",
            $npm,
            $nama,
            $jurusan,
            $tahun_lulus,
            $no_telp,
            $alamat,
            $id
        );

        $update->execute();

        header("Location: index.php");
        exit;

    }

}

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Alumni</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f1f5f9;
    font-family:Arial,sans-serif;
}

.form-card{
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.form-control{
    border-radius:10px;
    height:50px;
}

textarea.form-control{
    height:120px;
}

.btn{
    border-radius:10px;
}

</style>

</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="form-card">

                <h3 class="fw-bold mb-4">
                    Edit Data Alumni
                </h3>

                <?php if($error != "") : ?>

                    <div class="alert alert-danger">

                        <?= $error; ?>

                    </div>

                <?php endif; ?>

                <form method="POST">

                    <div class="mb-3">

                        <label>NPM</label>

                        <input type="text"
                               name="npm"
                               class="form-control"
                               value="<?= $data['npm']; ?>"
                               required>

                    </div>

                    <div class="mb-3">

                        <label>Nama Alumni</label>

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

                        <label>Tahun Lulus</label>

                        <input type="number"
                               name="tahun_lulus"
                               class="form-control"
                               value="<?= $data['tahun_lulus']; ?>"
                               required>

                    </div>

                    <div class="mb-3">

                        <label>No Telepon</label>

                        <input type="text"
                               name="no_telp"
                               class="form-control"
                               value="<?= $data['no_telp']; ?>"
                               required>

                    </div>

                    <div class="mb-4">

                        <label>Alamat</label>

                        <textarea name="alamat"
                                  class="form-control"
                                  required><?= $data['alamat']; ?></textarea>

                    </div>

                    <button type="submit"
                            class="btn btn-warning">

                        Update

                    </button>

                    <a href="index.php"
                       class="btn btn-secondary">

                       Kembali

                    </a>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>