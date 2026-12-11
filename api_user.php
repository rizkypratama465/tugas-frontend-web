<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'status' => false,
        'pesan'  => 'Sesi tidak ditemukan, silakan login ulang'
    ]);
    exit;
}

$id = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $q = mysqli_query($conn, "SELECT id, username, password FROM users WHERE id=$id");
    if ($user = mysqli_fetch_assoc($q)) {
        echo json_encode([
            'status' => true,
            'user'   => $user
        ]);
    } else {
        http_response_code(404);
        echo json_encode([
            'status' => false,
            'pesan'  => 'User tidak ditemukan'
        ]);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

    $update = mysqli_query($conn, "UPDATE users SET username='$uSafe', password='$pSafe' WHERE id=$id");
    if ($update) {
        echo json_encode([
            'status' => true,
            'pesan'  => 'Data berhasil diubah'
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'status' => false,
            'pesan'  => 'Gagal mengubah data'
        ]);
    }
    exit;
}