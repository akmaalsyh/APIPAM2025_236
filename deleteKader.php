<?php 
include_once "koneksi.php"; 

// Set header agar output dibaca sebagai JSON oleh Retrofit
header('Content-Type: application/json; charset=utf-8');

// Ambil ID dari URL sesuai parameter ServiceApiKader.kt (@Query("id_kader"))
$id = isset($_GET['id_kader']) ? intval($_GET['id_kader']) : 0; 

if($id > 0) { 
    // Query untuk menghapus data kader berdasarkan id_kader
    $sql = "DELETE FROM kader WHERE id_kader = '$id'";
    $query = mysqli_query($conn, $sql); 

    // Cek apakah ada baris yang terhapus di database
    if(mysqli_affected_rows($conn) > 0){ 
        http_response_code(200); // OK
        echo json_encode(['message' => 'Data kader berhasil dihapus']); 
    } else { 
        // Jika ID tidak ditemukan di tabel
        http_response_code(404); // Not Found
        echo json_encode(['message' => 'Data tidak ditemukan']); 
    } 
} else { 
    // Jika ID yang dikirim tidak valid atau kosong
    http_response_code(400); // Bad Request
    echo json_encode(['error' => 'Invalid ID']); 
} 

// Menutup koneksi database
mysqli_close($conn);
?>