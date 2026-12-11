<?php
header('Content-Type: application/json; charset=utf-8');
include 'koneksi.php';

$input    = json_decode(file_get_contents('php://input'), true);
$username = trim($input['username'] ?? '');
$password = trim($input['password'] ?? '');

if ($username === '' || $password === '') {
    http_response_code(422);
    echo json_encode([
        'status' => false,
        'pesan'  => 'Username dan Password wajib diisi'
    ]);
    exit;
}

$uSafe = mysqli_real_escape_string($conn, $username);
$pSafe = mysqli_real_escape_string($conn, $password);

$cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$uSafe'");
if (mysqli_num_rows($cek) > 0) {
    http_response_code(409);
    echo json_encode([
        'status' => false,
        'pesan'  => 'Username sudah terdaftar'
    ]);
    exit;
}

$insert = mysqli_query($conn, "INSERT INTO users (username, password) VALUES ('$uSafe', '$pSafe')");
if ($insert) {
    echo json_encode([
        'status' => true,
        'pesan'  => 'Registrasi berhasil! Silakan login.'
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'status' => false,
        'pesan'  => 'Gagal menyimpan data ke database'
    ]);
}