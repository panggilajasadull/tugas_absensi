<?php include('koneksi.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM absensi_ukri WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id); 
    $stmt->execute();
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    if (!$data) {
        echo "<script>alert('Data absensi tidak ditemukan');window.location='index.php';</script>";
    }
} else {
     echo "<script>alert('ID tidak ditemukan');window.location='index.php';</script>";
     exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Absensi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap');
        * {
            font-family: 'Poppins', sans-serif;
        }
        .gradient-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <div class="gradient-header text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-4xl font-bold mb-2">Sistem Absensi UKRI</h1>
                    <p class="text-purple-100">Kelola Data Absensi Praktikum Mahasiswa</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-6 py-12">
        
        <!-- Back Button -->
        <div class="mb-8">
            <a href="index.php" class="hover-lift bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md flex items-center gap-2 w-fit">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Absensi
            </a>
        </div>

        <!-- Form Container -->
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <div class="bg-gradient-to-r from-purple-600 to-purple-700 text-white px-6 py-4">
                    <h2 class="text-2xl font-bold">
                        <i class="fas fa-edit mr-2"></i>Edit Data Absensi
                    </h2>
                </div>
                
                <form method="POST" action="proses_edit.php" enctype="multipart/form-data" class="p-6">
                    <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                    
                    <!-- Nama Mahasiswa -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-user text-purple-500 mr-2"></i>Nama Mahasiswa
                        </label>
                        <input type="text" name="nama_mahasiswa" value="<?php echo htmlspecialchars($data['nama_mahasiswa']); ?>" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                    </div>
                    
                    <!-- NPM -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-id-card text-purple-500 mr-2"></i>NPM
                        </label>
                        <input type="text" name="npm" value="<?php echo htmlspecialchars($data['npm']); ?>" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                    </div>
                    
                    <!-- Kelas -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-chalkboard text-purple-500 mr-2"></i>Kelas
                        </label>
                        <input type="text" name="kelas" value="<?php echo htmlspecialchars($data['kelas']); ?>" required
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                    </div>
                    
                    <!-- Status Kehadiran -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-check-circle text-purple-500 mr-2"></i>Status Kehadiran
                        </label>
                        <select name="status_kehadiran" required
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                            <option value="Hadir" <?php if ($data['status_kehadiran'] == 'Hadir') echo 'selected'; ?>>Hadir</option>
                            <option value="Sakit" <?php if ($data['status_kehadiran'] == 'Sakit') echo 'selected'; ?>>Sakit</option>
                            <option value="Izin" <?php if ($data['status_kehadiran'] == 'Izin') echo 'selected'; ?>>Izin</option>
                        </select>
                    </div>
                    
                    <!-- Bukti Foto Saat Ini -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-image text-purple-500 mr-2"></i>Bukti Foto Saat Ini
                        </label>
                        <div class="bg-gray-100 rounded-lg p-4 flex justify-center">
                            <img src="gambar/<?php echo htmlspecialchars($data['bukti_foto']); ?>" alt="Bukti Foto" class="max-w-xs rounded-lg border border-gray-300">
                        </div>
                    </div>
                    
                    <!-- Ganti Bukti Foto -->
                    <div class="mb-8">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-upload text-purple-500 mr-2"></i>Ganti Bukti Foto (Opsional)
                        </label>
                        <input type="file" name="bukti_foto"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition cursor-pointer">
                        <p class="text-sm text-gray-600 mt-2">Biarkan kosong jika tidak ingin mengubah foto</p>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex gap-3">
                        <button type="submit" class="hover-lift flex-1 bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md flex items-center justify-center gap-2">
                            <i class="fas fa-save"></i> Update Data Absensi
                        </button>
                        <a href="index.php" class="hover-lift flex-1 bg-gray-500 hover:bg-gray-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md flex items-center justify-center gap-2">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>