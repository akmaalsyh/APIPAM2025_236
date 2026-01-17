<?php
include 'koneksi.php';

// Set header agar Retrofit menerima format JSON secara konsisten
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json; charset=utf-8');

// Ambil input JSON dari body request Android
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// Tangkap data dari Android
$nim      = isset($data['nim']) ? $data['nim'] : '';
$nama     = isset($data['nama']) ? $data['nama'] : '';
$prodi    = isset($data['prodi']) ? $data['prodi'] : '';
$angkatan = isset($data['angkatan']) ? $data['angkatan'] : '';
$status   = isset($data['status']) ? $data['status'] : '';

// 1. Validasi: Pastikan data wajib tidak kosong
if (empty($nim) || empty($nama) || empty($prodi)) {
    http_response_code(400);
    echo json_encode(['status' => 'failed', 'message' => 'Data NIM, Nama, dan Prodi tidak boleh kosong']);
    exit;
}

// 2. VALIDASI DUPLIKASI: Cek apakah NIM atau Nama sudah ada di tabel 'kader'
$checkSql = "SELECT nim, nama FROM kader WHERE nim = '$nim' OR nama = '$nama' LIMIT 1";
$checkQuery = mysqli_query($conn, $checkSql);

if (mysqli_num_rows($checkQuery) > 0) {
    $row = mysqli_fetch_assoc($checkQuery);
    
    // Tentukan pesan spesifik berdasarkan apa yang duplikat
    if ($row['nim'] == $nim) {
        $pesan = "NIM $nim sudah terdaftar di sistem!";
    } else {
        $pesan = "Kader dengan nama tersebut sudah ada!";
    }

    // Gunakan status 409 (Conflict) untuk menandakan duplikasi data
    http_response_code(409);
    echo json_encode(['status' => 'failed', 'message' => $pesan]);
} else {
    // 3. Query Insert jika data unik
    $sql = "INSERT INTO kader (nim, nama, prodi, angkatan, status) 
            VALUES ('$nim', '$nama', '$prodi', '$angkatan', '$status')";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        http_response_code(201); // Created
        echo json_encode(['status' => 'success', 'message' => 'Data kader berhasil ditambahkan']);
    } else {
        http_response_code(500);
        echo json_encode(['status' => 'failed', 'message' => 'Gagal query: ' . mysqli_error($conn)]);
    }
}

mysqli_close($conn);
?>