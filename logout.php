<?php

require_once 'config.php';

// hapus semua session 
session_destroy();

// kembali ke login
header("Location: login.php");
exit;

?>