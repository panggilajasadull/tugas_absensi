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
        echo "<script>alert('Data absensi tidak ditemukan!');window.location='index.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Silakan pilih data absensi terlebih dahulu.');window.location='index.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Absensi - <?php echo $data['nama_mahasiswa']; ?></title>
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

        <!-- Detail Container -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Photo Section -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                    <div class="p-6 flex flex-col items-center">
                        <img src="gambar/<?php echo htmlspecialchars($data['bukti_foto']); ?>" alt="Bukti Kehadiran <?php echo htmlspecialchars($data['nama_mahasiswa']); ?>" class="w-full rounded-lg border border-gray-300 mb-4">
                        <p class="text-sm text-gray-600 italic text-center">Bukti Foto Kehadiran/Surat</p>
                    </div>
                </div>
            </div>

            <!-- Info Section -->
            <div class="md:col-span-2">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                    <div class="bg-gradient-to-r from-purple-600 to-purple-700 text-white px-6 py-4">
                        <h2 class="text-2xl font-bold"><?php echo htmlspecialchars($data['nama_mahasiswa']); ?></h2>
                    </div>
                    
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="border-b pb-4">
                                <p class="text-gray-600 text-sm">Status Kehadiran</p>
                                <p class="text-2xl font-bold text-green-600"><?php echo htmlspecialchars($data['status_kehadiran']); ?></p>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-600 text-sm font-semibold">NPM</p>
                                    <p class="text-lg text-gray-800"><?php echo htmlspecialchars($data['npm']); ?></p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-sm font-semibold">Kelas</p>
                                    <p class="text-lg text-gray-800"><?php echo htmlspecialchars($data['kelas']); ?></p>
                                </div>
                            </div>

                            <div>
                                <p class="text-gray-600 text-sm font-semibold">ID Data Absensi</p>
                                <p class="text-lg text-gray-800"><?php echo htmlspecialchars($data['id']); ?></p>
                            </div>

                            <div class="pt-4 border-t">
                                <p class="text-gray-600 text-sm font-semibold mb-2">Keterangan</p>
                                <p class="text-gray-700">Data ini mencatat kehadiran mahasiswa dalam praktikum. Status: <strong><?php echo htmlspecialchars($data['status_kehadiran']); ?></strong>.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>