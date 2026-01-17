<?php
// Set header agar output dibaca sebagai JSON oleh Retrofit
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

include_once "koneksi.php";

// Pengecekan koneksi database
if (!$conn) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Koneksi database gagal"]);
    exit;
}

// Ambil input JSON dari body request Android
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Pastikan data tidak null sebelum diakses menggunakan isset
// Bagian query di login.php
// REVISI: Hapus LOWER() dan strtolower() agar login wajib sama persis
$username = isset($data['username']) ? trim($data['username']) : '';
$password = isset($data['password']) ? $data['password'] : '';

// Query murni tanpa manipulasi huruf
$sql = "SELECT * FROM users WHERE username = '$username'";

if (empty($username) || empty($password)) {
    // Jika data kosong, kirim status 400 (Bad Request)
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Username dan Password tidak boleh kosong"]);
    exit;
} else {
    // Mencari user berdasarkan username
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    $user = mysqli_fetch_assoc($result);

    // Verifikasi password menggunakan password_verify
    if ($user && password_verify($password, $user['password'])) {
        // Jika sukses, kirim status 200 dan data user
        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "message" => "Login Berhasil",
            "user" => [
                "id_user" => $user['id_user'],
                "username" => $user['username'],
                "role" => $user['role']
            ]
        ]);
    } else {
        // Jika gagal, kirim kode status 401 (Unauthorized)
        http_response_code(401);
        echo json_encode([
            "status" => "error",
            "message" => "Username atau Password salah!"
        ]);
    }
}

// Menutup koneksi database
mysqli_close($conn);
?>