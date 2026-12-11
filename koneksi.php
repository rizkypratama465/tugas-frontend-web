<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_tugas";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status' => false,
        'pesan'  => 'Koneksi database gagal: ' . mysqli_connect_error()
    ]);
    exit;
}