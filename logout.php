<?php
session_start();
session_destroy();

// Redirect ke halaman login atau halaman utama
header("Location: index.php"); // Ganti login.php dengan halaman login Anda
exit;
