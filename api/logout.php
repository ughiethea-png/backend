<?php
//File logout.php
session_start(); 
$_SESSION = []; //ambil sesion
session_destroy(); // hapus sesion
header("Location: ../index.html");
exit;

