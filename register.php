<?php
include_once "koneksi.php";

// Set header agar Retrofit menerima format JSON
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

// Ambil input JSON dari body request Android
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Tangkap data yang dikirim dari Android
$nama     = isset($data['nama'])     ? trim($data['nama'])     : '';
$username = isset($data['username']) ? trim($data['username']) : '';
$password = isset($data['password']) ? $data['password'] : '';
$role     = isset($data['role'])     ? $data['role']           : 'user';

// Validasi input wajib
if (empty($nama) || empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(["status" => "failed", "message" => "Nama, Username, dan Password wajib diisi"]);
    exit;
}

// --- REVISI: VALIDASI GANDA (CEK USERNAME DAN NAMA) ---
$checkSql = "SELECT username, nama FROM users WHERE username = '$username' OR nama = '$nama' LIMIT 1";
$checkQuery = mysqli_query($conn, $checkSql);

if (mysqli_num_rows($checkQuery) > 0) {
    $row = mysqli_fetch_assoc($checkQuery);
    
    // Tentukan pesan spesifik agar user tidak bingung
    if ($row['username'] == $username) {
        $pesan = "Username '$username' sudah digunakan!";
    } else {
        $pesan = "Nama '$nama' sudah terdaftar!";
    }

    http_response_code(409); // Conflict
    echo json_encode(["status" => "failed", "message" => $pesan]);
} else {
    // 2. Jika tersedia, lakukan INSERT
    // Catatan: Jika login Anda menggunakan password_verify, gunakan hashed_password. 
    // Jika login Anda masih plain text, ganti $hashed_password menjadi $password.
    $hashed_password = password_hash($password, PASSWORD_DEFAULT); 
    
    $sql = "INSERT INTO users (nama, username, password, role) VALUES ('$nama', '$username', '$hashed_password', '$role')";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        http_response_code(201); // Created
        echo json_encode(["status" => "success", "message" => "Akun berhasil terdaftar"]);
    } else {
        http_response_code(500);
        echo json_encode(["status" => "failed", "message" => "Gagal mendaftar: " . mysqli_error($conn)]);
    }
}

mysqli_close($conn);
?>