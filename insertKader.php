<?php
include 'koneksi.php';

// Set header agar Retrofit menerima format JSON secara konsisten
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

// Ambil input JSON dari body request Android
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Pastikan data tidak null sebelum diakses menggunakan isset
$nim = isset($data['nim']) ? $data['nim'] : '';
$nama = isset($data['nama']) ? $data['nama'] : '';
$prodi = isset($data['prodi']) ? $data['prodi'] : '';
$angkatan = isset($data['angkatan']) ? $data['angkatan'] : '';
$status = isset($data['status']) ? $data['status'] : '';

// Validasi: Pastikan data wajib tidak kosong
if (empty($nim) || empty($nama) || empty($prodi)) {
    // Jika data kosong, kirim status 400 (Bad Request)
    http_response_code(400);
    echo json_encode(['error' => 'Data NIM, Nama, dan Prodi tidak boleh kosong']);
    exit;
} else {
    // Query Insert ke tabel kader
    $query = mysqli_query($conn, "INSERT INTO kader (nim, nama, prodi, angkatan, status) 
                                  VALUES ('$nim', '$nama', '$prodi', '$angkatan', '$status')");

    if ($query) {
        // Jika berhasil, kirim status 201 (Created)
        http_response_code(201);
        echo json_encode(['message' => 'Data kader berhasil ditambahkan']);
    } else {
        // Jika gagal query, kirim status 500 dan detail error
        http_response_code(500);
        echo json_encode(['error' => 'Gagal menambahkan data: ' . mysqli_error($conn)]);
    }
}

// Menutup koneksi database
mysqli_close($conn);
?>