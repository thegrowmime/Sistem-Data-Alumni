<?php

require_once 'config.php';

cekLogin();
cekAdmin();

// cek id
if(!isset($_GET['id'])){

    header("Location: index.php");
    exit;

}

$id = $_GET['id'];

// hapus data
$stmt = $conn->prepare("
    DELETE FROM alumni
    WHERE id_alumni = ?
");

$stmt->bind_param("i", $id);

$stmt->execute();

// kembali ke dashboard
header("Location: index.php");
exit;

?>