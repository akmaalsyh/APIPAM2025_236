<?php
include_once "koneksi.php";

header('Content-Type: application/json; charset=utf-8');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

// REVISI: Paksa username input jadi lowercase untuk pengecekan
$username = isset($data['username']) ? strtolower(trim($data['username'])) : '';
$password = isset($data['password']) ? $data['password'] : '';

if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(["status" => "failed", "message" => "Input tidak lengkap"]);
    exit;
}

// Query mencari user berdasarkan username (lowercase)
$sql = "SELECT * FROM users WHERE LOWER(username) = '$username'";
$query = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($query);

if ($user) {
    // Verifikasi password yang di-hash
    if (password_verify($password, $user['password'])) {
        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "message" => "Login Berhasil",
            "data" => [
                "id_user" => $user['id_user'], // Menggunakan nama kolom id_user
                "nama" => $user['nama'],
                "username" => $user['username'],
                "role" => $user['role']
            ]
        ]);
    } else {
        http_response_code(401);
        echo json_encode(["status" => "failed", "message" => "Password salah"]);
    }
} else {
    http_response_code(404);
    echo json_encode(["status" => "failed", "message" => "Username tidak ditemukan"]);
}

mysqli_close($conn);
?>