<?php 
include_once "koneksi.php"; 

// Set header agar Retrofit menerima format JSON secara konsisten
header('Content-Type: application/json; charset=utf-8');

// Ambil ID dari URL sesuai parameter ServiceApiKader.kt (@Query("id_kader"))
$id = isset($_GET['id_kader']) ? intval($_GET['id_kader']) : 0; 

if ($id > 0) { 
    // Ambil data JSON dari body request
    $inputData = json_decode(file_get_contents('php://input'), true); 
    
    if ($inputData !== null) { 
        // Mengamankan input dengan isset sesuai struktur tabel kader
        $nim      = isset($inputData['nim'])      ? $inputData['nim'] : ''; 
        $nama     = isset($inputData['nama'])     ? $inputData['nama'] : ''; 
        $prodi    = isset($inputData['prodi'])    ? $inputData['prodi'] : ''; 
        $angkatan = isset($inputData['angkatan']) ? $inputData['angkatan'] : ''; 
        $status   = isset($inputData['status'])   ? $inputData['status'] : ''; 

        // Query UPDATE menggunakan id_kader
        $sql = "UPDATE kader SET 
                nim = '$nim', 
                nama = '$nama', 
                prodi = '$prodi', 
                angkatan = '$angkatan', 
                status = '$status' 
                WHERE id_kader = '$id'";

        $query = mysqli_query($conn, $sql); 
        
        // Cek apakah data berhasil diubah atau setidaknya baris tersebut ditemukan
        if($query){ 
            echo json_encode(['message' => 'Data kader berhasil di-update']); 
        } else { 
            http_response_code(404); 
            echo json_encode(['error' => 'Gagal mengupdate data atau data tidak ditemukan']); 
        } 
    } else { 
        http_response_code(400); 
        echo json_encode(['error' => 'Invalid JSON data']); 
    } 
} else { 
    http_response_code(400); 
    echo json_encode(['error' => 'ID Kader tidak valid']); 
} 

mysqli_close($conn); 
?>