<?php include('koneksi.php'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Absensi Mahasiswa UKRI</title>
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
        
        <!-- Action Bar -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <a href="tambah.php" class="hover-lift bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-3 rounded-lg font-semibold shadow-md flex items-center gap-2">
                <i class="fas fa-plus"></i> Tambah Data Absensi
            </a>
        </div>

        <!-- Search Form -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-8 border border-gray-200">
            <form action="" method="get" class="flex flex-col md:flex-row gap-3 items-end">
                <div class="flex-1">
                    <label class="block text-gray-700 font-semibold mb-2">
                        <i class="fas fa-search text-purple-500 mr-2"></i>Cari Data
                    </label>
                    <input type="text" name="cari" placeholder="Cari nama mahasiswa atau NPM..." 
                           value="<?php echo isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition">
                </div>
                <button type="submit" class="bg-purple-500 hover:bg-purple-600 text-white px-6 py-2 rounded-lg font-semibold transition">
                    <i class="fas fa-search mr-2"></i>Cari
                </button>
                <?php if (isset($_GET['cari'])): ?>
                    <a href="index.php" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg font-semibold transition">
                        <i class="fas fa-redo mr-2"></i>Reset
                    </a>
                <?php endif; ?>
            </form>
        </div>

        <!-- Table Container -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-purple-600 to-purple-700 text-white">
                            <th class="px-6 py-4 text-left font-semibold">No</th>
                            <th class="px-6 py-4 text-left font-semibold">NPM</th>
                            <th class="px-6 py-4 text-left font-semibold">Nama Mahasiswa</th>
                            <th class="px-6 py-4 text-left font-semibold">Kelas</th>
                            <th class="px-6 py-4 text-center font-semibold">Status</th>
                            <th class="px-6 py-4 text-center font-semibold">Bukti Foto</th>
                            <th class="px-6 py-4 text-center font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    
                    <?php
                    
                    $sql_query = "SELECT * FROM absensi_ukri ORDER BY id DESC";

                    if (isset($_GET['cari'])) {
                        $cari = $_GET['cari'];
                        $sql_query = "SELECT * FROM absensi_ukri WHERE nama_mahasiswa LIKE '%$cari%' OR npm LIKE '%$cari%' ORDER BY id DESC";
                    }
                    
                    $result = mysqli_query($koneksi, $sql_query);
                    
                    $no = 1;
                    
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_assoc($result)) {
                            $status = htmlspecialchars($row['status_kehadiran']);
                            $statusClass = ($status === 'Hadir') ? 'bg-green-100 text-green-800' : (($status === 'Sakit') ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800');
                    ?>
                    
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-gray-800 font-medium"><?php echo $no; ?></td>
                            <td class="px-6 py-4 text-gray-700"><?php echo htmlspecialchars($row['npm']); ?></td>
                            <td class="px-6 py-4 text-gray-700 font-medium"><?php echo htmlspecialchars($row['nama_mahasiswa']); ?></td>
                            <td class="px-6 py-4 text-gray-700"><?php echo htmlspecialchars($row['kelas']); ?></td>
                            
                            <td class="px-6 py-4 text-center">
                                <span class="px-3 py-1 rounded-full text-sm font-semibold <?php echo $statusClass; ?>">
                                    <?php echo $status; ?>
                                </span>
                            </td>
                            
                            <td class="px-6 py-4 text-center">
                                <img src="gambar/<?php echo htmlspecialchars($row['bukti_foto']); ?>" 
                                     alt="Bukti Foto" 
                                     class="w-16 h-16 object-cover rounded-lg border-2 border-purple-300 hover:border-purple-500 transition cursor-pointer"
                                     onclick="window.open(this.src, '_blank')">
                            </td>
                            
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <a href="edit.php?id=<?php echo $row['id']; ?>" 
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-lg text-sm font-semibold transition">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="detail.php?id=<?php echo $row['id']; ?>" 
                                       class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded-lg text-sm font-semibold transition">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    <a href="hapus.php?id=<?php echo $row['id']; ?>" 
                                       class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg text-sm font-semibold transition"
                                       onclick="return confirm('Yakin hapus data absensi ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </div>
                            </td>
                            
                        </tr>
                    
                    <?php
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='7' class='px-6 py-8 text-center text-gray-500'><i class='fas fa-inbox text-2xl mb-2 block'></i>Data absensi tidak ditemukan.</td></tr>";
                    }
                    
                    ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8 text-gray-600">
            <p>© 2024 Sistem Absensi UKRI - Semua Hak Dilindungi</p>
        </div>

    </div>

</body>
</html>