<?php
// Set header agar output dibaca sebagai JSON oleh Retrofit
header('Content-Type: application/json; charset=utf-8');

include_once "koneksi.php";

// Pengecekan koneksi agar tidak mengirim error HTML jika database mati
if (!$conn) {
    http_response_code(500);
    echo json_encode(["error" => "Koneksi database gagal"]);
    exit;
}

// Query mengambil data kader, diurutkan berdasarkan id terbaru
$query = "SELECT * FROM kader ORDER BY id_kader DESC";
$result = mysqli_query($conn, $query);

$array_data = array();

if ($result) {
    // Memasukkan setiap baris hasil query ke dalam array
    while($row = mysqli_fetch_assoc($result)){
        $array_data[] = $row;
    }
    // Pastikan output selalu berupa array JSON yang valid
    echo json_encode($array_data);
} else {
    // Jika query gagal atau data kosong, kirim array kosong
    echo json_encode([]);
}

// Menutup koneksi database
mysqli_close($conn);
?>