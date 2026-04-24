<?php
require_once 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'] ?? '';
    $nama = $_POST['nama'] ?? '';
    $kategori = $_POST['kategori'] ?? '';
    $jenis = $_POST['jenis'] ?? '';
    $kuantitas = $_POST['kuantitas'] ?? '';
    $harga = $_POST['harga'] ?? '';

    if (empty($id) || empty($nama) || empty($kategori) || empty($jenis) || empty($kuantitas) || empty($harga)) {
        echo json_encode([
            "success" => false,
            "message" => "Semua field harus diisi"
        ]);
        exit();
    }

    $new_photo_name = "";
    $upload_success = true;

    // Cek jika ada upload foto baru
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        // 1. Ambil nama foto lama untuk dihapus
        $stmt_old = $conn->prepare("SELECT foto FROM produk WHERE id = ?");
        $stmt_old->bind_param("i", $id);
        $stmt_old->execute();
        $res_old = $stmt_old->get_result();
        if ($row_old = $res_old->fetch_assoc()) {
            $foto_lama = $row_old['foto'];
            if (!empty($foto_lama) && file_exists("uploads/" . $foto_lama)) {
                unlink("uploads/" . $foto_lama);
            }
        }
        $stmt_old->close();

        // 2. Upload foto baru
        $new_photo_name = time() . "_" . $_FILES['foto']['name'];
        if (!move_uploaded_file($_FILES['foto']['tmp_name'], "uploads/" . $new_photo_name)) {
            $upload_success = false;
        }
    }

    if (!$upload_success) {
        echo json_encode(["success" => false, "message" => "Gagal upload foto baru"]);
        exit();
    }

    // 3. Update database
    if (!empty($new_photo_name)) {
        $stmt = $conn->prepare("UPDATE produk SET nama = ?, kategori = ?, jenis = ?, kuantitas = ?, harga = ?, foto = ? WHERE id = ?");
        $stmt->bind_param("sssidsi", $nama, $kategori, $jenis, $kuantitas, $harga, $new_photo_name, $id);
    } else {
        $stmt = $conn->prepare("UPDATE produk SET nama = ?, kategori = ?, jenis = ?, kuantitas = ?, harga = ? WHERE id = ?");
        $stmt->bind_param("sssidi", $nama, $kategori, $jenis, $kuantitas, $harga, $id);
    }

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Produk berhasil diupdate"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Gagal mengupdate produk: " . $stmt->error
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
