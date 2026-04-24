<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $jenis = $_POST['jenis'] ?? '';
    $kuantitas = $_POST['kuantitas'] ?? '';
    $harga = $_POST['harga'] ?? '';

    if (empty($nama) || empty($kategori) || empty($jenis) || empty($kuantitas) || empty($harga)) {
        echo json_encode([
            "success" => false,
            "message" => "Semua field harus diisi"
        ]);
        exit();
    }

    $foto_name = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $foto_name = time() . "_" . $_FILES['foto']['name'];
        if (!move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $foto_name)) {
            echo json_encode(["success" => false, "message" => "Gagal upload foto"]);
            exit();
        }
    }

    $stmt = $conn->prepare("INSERT INTO produk (nama, kategori, jenis, kuantitas, harga, foto) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssids", $nama, $kategori, $jenis, $kuantitas, $harga, $foto_name);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Produk berhasil ditambahkan"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Gagal menambahkan produk: " . $stmt->error
        ]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode([
        "success" => false,
        "message" => "Method not allowed"
    ]);
}
?>
