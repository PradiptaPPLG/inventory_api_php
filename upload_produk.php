<?php

header("Content-Type: application/json");

include "koneksi.php";

$response = array();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Validasi input untuk menghindari error undefined index
    $nama = $_POST['nama'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $jenis = $_POST['jenis'] ?? '';
    $kuantitas = $_POST['kuantitas'] ?? '';
    $harga = $_POST['harga'] ?? '';

    if (isset($_FILES['foto']) && !empty($nama)) {

        $file_name = time() . "_" . $_FILES['foto']['name'];
        $file_tmp = $_FILES['foto']['tmp_name'];

        $upload_path = "uploads/" . $file_name;

        if (move_uploaded_file($file_tmp, $upload_path)) {

            // Menggunakan Prepared Statement untuk keamanan (mencegah SQL Injection)
            $stmt = $conn->prepare("INSERT INTO produk (nama, kategori, jenis, kuantitas, harga, foto) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssids", $nama, $kategori, $jenis, $kuantitas, $harga, $file_name);

            if ($stmt->execute()) {
                $response["success"] = true;
                $response["message"] = "Produk berhasil ditambahkan";
            } else {
                $response["success"] = false;
                $response["message"] = "Gagal simpan ke database: " . $stmt->error;
            }

            $stmt->close();

        } else {
            $response["success"] = false;
            $response["message"] = "Upload gambar gagal";
        }

    } else {
        $response["success"] = false;
        $response["message"] = "Data tidak lengkap atau foto tidak ditemukan";
    }

} else {
    $response["success"] = false;
    $response["message"] = "Method tidak diizinkan";
}

echo json_encode($response);
$conn->close();
?>
