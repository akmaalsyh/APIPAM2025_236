<?php 
include_once "koneksi.php"; 

// Mengambil parameter 'id_kader' dari URL (sesuai ServiceApiKader.kt @Query("id_kader"))
$id = isset($_GET['id_kader']) ? intval($_GET['id_kader']) : 0; 

// Header agar dibaca sebagai JSON
header('Content-Type: application/json; charset=utf-8');

if ($id > 0) { 
    // Query mencari satu kader berdasarkan ID
    $query = "SELECT * FROM kader WHERE id_kader = '$id'";
    $result = mysqli_query($conn, $query); 
    
    if ($result && mysqli_num_rows($result) > 0) { 
        $kader = mysqli_fetch_assoc($result); 
        // Mengirim data satu kader dalam format JSON
        echo json_encode($kader); 
    } else { 
        // Jika ID tidak ada di database
        http_response_code(404); 
        echo json_encode(['error' => 'Data kader tidak ditemukan']); 
    } 
} 
else { 
    // Jika parameter ID tidak dikirim atau tidak valid
    http_response_code(400); 
    echo json_encode(['error' => 'ID Kader tidak valid']); 
} 

// Menutup koneksi
mysqli_close($conn); 
?>