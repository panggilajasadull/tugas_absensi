<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Absensi</title>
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
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <div class="gradient-header text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-6 py-8">
            <h1 class="text-4xl font-bold mb-2"> Tambah Data Absensi</h1>
            <p class="text-purple-100">Masukkan data absensi mahasiswa baru</p>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-2xl mx-auto px-6 py-12">
        
        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-8">
            
            <form method="POST" action="proses_tambah.php" enctype="multipart/form-data" class="space-y-6">
                
                <!-- Nama Mahasiswa -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-user text-purple-500 mr-2"></i>Nama Mahasiswa
                    </label>
                    <input type="text" name="nama_mahasiswa" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition"
                           placeholder="Masukkan nama mahasiswa">
                </div>

                <!-- NPM -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-id-card text-purple-500 mr-2"></i>NPM
                    </label>
                    <input type="text" name="npm" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition"
                           placeholder="Masukkan NPM mahasiswa">
                </div>

                <!-- Kelas -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-graduation-cap text-purple-500 mr-2"></i>Kelas
                    </label>
                    <input type="text" name="kelas" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition"
                           placeholder="Masukkan kelas (contoh: 1A, 2B)">
                </div>

                <!-- Status Kehadiran -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-check-circle text-purple-500 mr-2"></i>Status Kehadiran
                    </label>
                    <select name="status_kehadiran" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition bg-white">
                        <option value="">-- Pilih Status --</option>
                        <option value="Hadir"> Hadir</option>
                        <option value="Sakit"> Sakit</option>
                        <option value="Izin"> Izin</option>
                    </select>
                </div>

                <!-- Bukti Foto -->
                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-image text-purple-500 mr-2"></i>Bukti Foto
                    </label>
                    <p class="text-sm text-gray-600 mb-3">Selfie kehadiran / Surat sakit / Surat izin</p>
                    
                    <div class="relative">
                        <input type="file" name="bukti_foto" required accept="image/*"
                               class="w-full px-4 py-2 border-2 border-dashed border-purple-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition cursor-pointer file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-purple-500 file:text-white hover:file:bg-purple-600">
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG, GIF (Max 5MB)</p>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4 pt-6 border-t border-gray-200">
                    <button type="submit" 
                            class="flex-1 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-semibold py-3 rounded-lg transition shadow-md flex items-center justify-center gap-2">
                        <i class="fas fa-save"></i> Simpan Data Absensi
                    </button>
                    <a href="index.php" 
                       class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 rounded-lg transition text-center flex items-center justify-center gap-2">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>

            </form>
        </div>

        <!-- Info Box -->
        <div class="mt-8 bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
            <p class="text-blue-800 font-semibold mb-2">
                <i class="fas fa-info-circle mr-2"></i>Informasi Penting
            </p>
            <ul class="text-blue-700 text-sm space-y-1">
                <li>✓ Pastikan semua data terisi dengan benar</li>
                <li>✓ Foto bukti harus jelas dan terlihat</li>
                <li>✓ Gunakan foto terbaru untuk bukti kehadiran</li>
            </ul>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8 text-gray-600">
            <p>© 2024 Sistem Absensi UKRI - Semua Hak Dilindungi</p>
        </div>

    </div>

</body>
</html>