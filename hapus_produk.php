<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? '';

    if (empty($id)) {
        echo json_encode([
            "success" => false,
            "message" => "ID tidak boleh kosong"
        ]);
        exit();
    }

    // 1. Ambil nama file foto sebelum dihapus dari database
    $stmt_foto = $conn->prepare("SELECT foto FROM produk WHERE id = ?");
    $stmt_foto->bind_param("i", $id);
    $stmt_foto->execute();
    $result = $stmt_foto->get_result();
    if ($row = $result->fetch_assoc()) {
        $foto_lama = $row['foto'];
        if (!empty($foto_lama)) {
            $path_foto = "uploads/" . $foto_lama;
            if (file_exists($path_foto)) {
                unlink($path_foto);
            }
        }
    }
    $stmt_foto->close();

    // 2. Hapus data dari database
    $stmt = $conn->prepare("DELETE FROM produk WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Produk berhasil dihapus"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Gagal menghapus produk: " . $stmt->error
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
