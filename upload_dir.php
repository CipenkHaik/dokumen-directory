

<?php
// 1. Konfigurasi Database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_dokumen";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// 2. Tentukan folder tujuan upload
$target_dir = "uploads/";

// Buat folder jika belum ada
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['dokumen'])) {
    
    $file = $_FILES['dokumen'];
    $nama_asli = $file['name'];
    $tmp_name = $file['tmp_name'];
    $error = $file['error'];

    // 3. Validasi Error
    if ($error === UPLOAD_ERR_OK) {
        
        // 4. Mencegah nama file kembar dengan menambahkan timestamp/uniqid
        // Contoh: dokumen_rahasia.pdf menjadi 1698765432_dokumen_rahasia.pdf
        $ekstensi = pathinfo($nama_asli, PATHINFO_EXTENSION);
        $nama_disimpan = time() . "_" . uniqid() . "." . $ekstensi;
        $lokasi_file = $target_dir . $nama_disimpan;

        // 5. Validasi Ekstensi File (Keamanan)
        $ekstensi_diizinkan = ['pdf', 'doc', 'docx', 'jpg', 'png'];
        if (!in_array(strtolower($ekstensi), $ekstensi_diizinkan)) {
            die("Error: Tipe file tidak diizinkan.");
        }

        // 6. Pindahkan file dari folder sementara (TMP) ke folder tujuan server
        if (move_uploaded_file($tmp_name, $lokasi_file)) {
            
            // 7. Simpan HANYA TEKS (nama & lokasi) ke dalam Database
            $sql = "INSERT INTO dokumen_path (nama_asli, nama_disimpan, lokasi_file) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $nama_asli, $nama_disimpan, $lokasi_file);

            if ($stmt->execute()) {
                echo "<script>
                        alert('File berhasil diupload ke direktori dan data disimpan!');
                        window.location.href = 'index.html';
                      </script>";
            } else {
                echo "Gagal menyimpan ke database: " . $stmt->error;
            }
            $stmt->close();

        } else {
            echo "Gagal memindahkan file ke direktori target.";
        }
    } else {
        echo "Terjadi kesalahan saat upload. Kode error: " . $error;
    }
}

$conn->close();
?>


