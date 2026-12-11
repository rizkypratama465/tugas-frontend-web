<?php
session_start();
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

$query = mysqli_query($conn, "SELECT id, username, password FROM users WHERE username='$uSafe' AND password='$pSafe'");
if ($data = mysqli_fetch_assoc($query)) {
    $_SESSION['user_id'] = $data['id'];
    echo json_encode([
        'status' => true,
        'pesan'  => 'Login berhasil',
        'user'   => [
            'id'       => $data['id'],
            'username' => $data['username'],
            'password' => $data['password']
        ]
    ]);
} else {
    http_response_code(401);
    echo json_encode([
        'status' => false,
        'pesan'  => 'Username atau Password salah'
    ]);
}