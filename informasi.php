<?php
session_start();
require_once 'classes/User.php';
require_once 'config/db.php';

$user = null;
if (isset($_SESSION['user_id'])) {
    $userObj = new User($pdo);
    $user = $userObj->getUserById($_SESSION['user_id']);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi - PPDB Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <i class="fas fa-graduation-cap text-2xl mr-2"></i>
                    <span class="text-xl font-bold">PPDB Online</span>
                </div>
                
                <div class="hidden md:flex space-x-6">
                    <a href="index.php" class="hover:text-blue-200 transition"><i class="fas fa-home mr-1"></i> Beranda</a>
                    <?php if ($user): ?>
                        <a href="pendaftaran.php" class="hover:text-blue-200 transition"><i class="fas fa-user-plus mr-1"></i> Pendaftaran</a>
                        <a href="unggah-berkas.php" class="hover:text-blue-200 transition"><i class="fas fa-file-upload mr-1"></i> Unggah Berkas</a>
                        <?php if ($user['role'] === 'admin'): ?>
                            <a href="admin/dashboard.php" class="hover:text-blue-200 transition"><i class="fas fa-tachometer-alt mr-1"></i> Dashboard</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <a href="daftar.php" class="hover:text-blue-200 transition"><i class="fas fa-user-plus mr-1"></i> Daftar</a>
                        <a href="login.php" class="hover:text-blue-200 transition"><i class="fas fa-sign-in-alt mr-1"></i> Login</a>
                    <?php endif; ?>
                    <a href="pengumuman.php" class="hover:text-blue-200 transition"><i class="fas fa-bullhorn mr-1"></i> Pengumuman</a>
                    <a href="informasi.php" class="hover:text-blue-200 transition"><i class="fas fa-info-circle mr-1"></i> Informasi</a>
                </div>
                
                <div>
                    <?php if ($user): ?>
                        <div class="relative group">
                            <button class="flex items-center space-x-1">
                                <i class="fas fa-user-circle text-xl"></i>
                                <span><?php echo htmlspecialchars($user['username']); ?></span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white text-gray-800 rounded-md shadow-lg py-2 hidden group-hover:block z-10">
                                <a href="profil.php" class="block px-4 py-2 hover:bg-gray-100"><i class="fas fa-user mr-2"></i> Profil</a>
                                <a href="logout.php" class="block px-4 py-2 hover:bg-gray-100"><i class="fas fa-sign-out-alt mr-2"></i> Logout</a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Information Section -->
    <div class="container mx-auto px-4 py-12">
        <h1 class="text-3xl font-bold text-center text-blue-600 mb-8">Informasi PPDB</h1>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Syarat dan Ketentuan -->
            <div class="lg:col-span-2 bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold mb-4 text-blue-600"><i class="fas fa-file-contract mr-2"></i> Syarat dan Ketentuan</h2>
                
                <div class="mb-6">
                    <h3 class="text-xl font-bold mb-3">Syarat Umum</h3>
                    <ul class="list-disc list-inside space-y-2">
                        <li>Warga Negara Indonesia (WNI)</li>
                        <li>Berusia maksimal 7 tahun pada 1 Juli 2023 untuk jenjang SD</li>
                        <li>Berusia maksimal 13 tahun pada 1 Juli 2023 untuk jenjang SMP</li>
                        <li>Berusia maksimal 16 tahun pada 1 Juli 2023 untuk jenjang SMA/SMK</li>
                        <li>Memenuhi persyaratan khusus setiap jalur pendaftaran</li>
                    </ul>
                </div>
                
                <div class="mb-6">
                    <h3 class="text-xl font-bold mb-3">Dokumen yang Diperlukan</h3>
                    <ul class="list-disc list-inside space-y-2">
                        <li>Kartu Keluarga (KK)</li>
                        <li>Akta Kelahiran</li>
                        <li>Rapor semester 1-5 (untuk SMP, SMA, SMK)</li>
                        <li>Ijazah (jika sudah tersedia)</li>
                        <li>Sertifikat prestasi (untuk jalur prestasi)</li>
                        <li>Surat Keterangan Sehat (khusus SMK)</li>
                        <li>Surat Pernyataan Tanggung Jawab Mutlak (SPTJM)</li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-3">Persyaratan Khusus per Jalur</h3>
                    <div class="space-y-4">
                        <div>
                            <h4 class="font-bold text-lg">1. Zonasi</h4>
                            <ul class="list-disc list-inside ml-5 space-y-1">
                                <li>Domisili sesuai zona sekolah</li>
                                <li>KK yang sesuai dengan alamat zona sekolah</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg">2. Afirmasi</h4>
                            <ul class="list-disc list-inside ml-5 space-y-1">
                                <li>Terdaftar di DTKS/KIS/KIP/PKH</li>
                                <li>Surat keterangan tidak mampu dari kelurahan</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg">3. Prestasi</h4>
                            <ul class="list-disc list-inside ml-5 space-y-1">
                                <li>Sertifikat prestasi tingkat kabupaten/kota/provinsi/nasional</li>
                                <li>Rapor semester 1-5</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg">4. Perpindahan Orang Tua</h4>
                            <ul class="list-disc list-inside ml-5 space-y-1">
                                <li>Surat tugas orang tua</li>
                                <li>Surat mutasi dari sekolah sebelumnya</li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg">5. Minat/Bakat (Khusus SMK)</h4>
                            <ul class="list-disc list-inside ml-5 space-y-1">
                                <li>Surat keterangan sehat dari dokter</li>
                                <li>Hasil tes minat/bakat</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div>
                <!-- Jadwal Penting -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                    <h2 class="text-2xl font-bold mb-4 text-blue-600"><i class="far fa-calendar-alt mr-2"></i> Jadwal Penting</h2>
                    <ul class="space-y-4">
                        <li class="border-b pb-3">
                            <p class="font-semibold">Pembukaan Pendaftaran</p>
                            <p class="text-gray-600">1 Juli 2023</p>
                        </li>
                        <li class="border-b pb-3">
                            <p class="font-semibold">Penutupan Pendaftaran</p>
                            <p class="text-gray-600">31 Juli 2023</p>
                        </li>
                        <li class="border-b pb-3">
                            <p class="font-semibold">Verifikasi Berkas</p>
                            <p class="text-gray-600">1-10 Agustus 2023</p>
                        </li>
                        <li class="border-b pb-3">
                            <p class="font-semibold">Tes Minat/Bakat (SMK)</p>
                            <p class="text-gray-600">5-7 Agustus 2023</p>
                        </li>
                        <li class="border-b pb-3">
                            <p class="font-semibold">Pengumuman Hasil</p>
                            <p class="text-gray-600">15 Agustus 2023</p>
                        </li>
                        <li>
                            <p class="font-semibold">Daftar Ulang</p>
                            <p class="text-gray-600">16-20 Agustus 2023</p>
                        </li>
                    </ul>
                </div>
                
                <!-- Kontak -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold mb-4 text-blue-600"><i class="fas fa-phone-alt mr-2"></i> Kontak</h2>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-phone mt-1 mr-3 text-blue-600"></i>
                            <div>
                                <p class="font-semibold">Telepon</p>
                                <p>(021) 12345678</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-envelope mt-1 mr-3 text-blue-600"></i>
                            <div>
                                <p class="font-semibold">Email</p>
                                <p>info@ppdbonline.go.id</p>
                            </div>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-3 text-blue-600"></i>
                            <div>
                                <p class="font-semibold">Alamat</p>
                                <p>Jl. Pendidikan No. 123, Kota Pendidikan</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- FAQ Section -->
        <div class="mt-12 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold mb-6 text-blue-600"><i class="fas fa-question-circle mr-2"></i> Pertanyaan Umum (FAQ)</h2>
            
            <div class="space-y-6">
                <div>
                    <h3 class="text-lg font-bold mb-2">Bagaimana cara mendaftar?</h3>
                    <p class="text-gray-700">Anda dapat mendaftar melalui website ini dengan langkah-langkah berikut: 1) Daftar akun, 2) Lengkapi data pendaftaran, 3) Unggah dokumen persyaratan, 4) Menunggu verifikasi admin, 5) Lihat pengumuman hasil seleksi.</p>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-2">Apakah ada biaya pendaftaran?</h3>
                    <p class="text-gray-700">Tidak, pendaftaran melalui sistem PPDB Online ini sepenuhnya gratis.</p>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-2">Berapa kuota penerimaan setiap jalur?</h3>
                    <p class="text-gray-700">Kuota setiap jalur berbeda-beda tergantung pada sekolah tujuan. Secara umum, pembagian kuota adalah: Zonasi 50%, Afirmasi 15%, Prestasi 10%, Perpindahan 5%, dan Minat/Bakat 20% (khusus SMK).</p>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-2">Apa yang harus dilakukan jika dokumen ditolak?</h3>
                    <p class="text-gray-700">Jika dokumen Anda ditolak, Anda akan menerima notifikasi melalui sistem. Anda dapat mengunggah ulang dokumen yang sesuai dengan catatan kesalahan yang diberikan oleh admin.</p>
                </div>
                
                <div>
                    <h3 class="text-lg font-bold mb-2">Bagaimana jika saya tidak memiliki semua dokumen yang diperlukan?</h3>
                    <p class="text-gray-700">Dokumen yang wajib seperti KK dan Akta Kelahiran harus dilengkapi. Untuk dokumen lain seperti ijazah, jika belum tersedia dapat diganti dengan surat keterangan dari sekolah sebelumnya.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">PPDB Online</h3>
                    <p>Sistem pendaftaran peserta didik baru yang terpercaya dan terintegrasi untuk semua jenjang pendidikan.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Kontak</h3>
                    <ul class="space-y-2">
                        <li><i class="fas fa-phone mr-2"></i> (021) 12345678</li>
                        <li><i class="fas fa-envelope mr-2"></i> info@ppdbonline.go.id</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Jl. Pendidikan No. 123</li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Tautan Cepat</h3>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="hover:text-blue-300 transition"><i class="fas fa-chevron-right mr-2"></i> Beranda</a></li>
                        <li><a href="informasi.php" class="hover:text-blue-300 transition"><i class="fas fa-chevron-right mr-2"></i> Informasi</a></li>
                        <li><a href="pengumuman.php" class="hover:text-blue-300 transition"><i class="fas fa-chevron-right mr-2"></i> Pengumuman</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-6 text-center">
                <p>&copy; 2023 PPDB Online. Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </footer>
</body>
</html>