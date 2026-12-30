<?php
include "baglanti.php";
// Oturumu kapat ve ana sayfaya dön
session_destroy();
header("Location: index.php");
exit;
?>