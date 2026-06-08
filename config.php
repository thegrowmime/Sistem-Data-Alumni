<?php

// koneksi ke database
$conn = new mysqli(
    "localhost",
    "root",
    "",
    "sistem_alumni"
);

// cek koneksi
if($conn->connect_error){
    die("Koneksi gagal : " . $conn->connect_error);
}
session_start();


// cek login
function cekLogin(){

    if(!isset($_SESSION['login'])){

        header("Location: login.php");
        exit;

    }

}

// buat ngecek role admin
function cekAdmin(){

    if(!isset($_SESSION['role'])){

        header("Location: login.php");
        exit;

    }
    if($_SESSION['role'] != 'admin'){

        header("Location: index.php");
        exit;

    }

}

?>