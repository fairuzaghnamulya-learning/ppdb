<?php
session_start();
require_once 'classes/User.php';
require_once 'classes/CSRFToken.php';
require_once 'config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userObj = new User($pdo);
$user = $userObj->getUserById($_SESSION['user_id']);

// Check if user is admin
if ($user['role'] === 'admin') {
    header('Location: admin/dashboard.php');
    exit;
}

// Check if user has registration data
$stmt = $pdo->prepare("SELECT * FROM pendaftar WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$pendaftar = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pendaftar) {
    header('Location: pendaftaran.php');
    exit;
}

$message = '';
$messageType = '';

// Handle document upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_type'])) {
    if (!isset($_POST['csrf_token']) || !CSRFToken::validateToken($_POST['csrf_token'])) {
        $message = 'Token tidak valid. Silakan coba lagi.';
        $messageType = 'error';
    } else {
        $upload_type = $_POST['upload_type'];
        $allowed_types = ['kk', 'akta_kelahiran', 'rapor', 'ijazah', 'sertifikat', 'sptjm', 'surat_kesehatan'];
        
        if (in_array($upload_type, $allowed_types)) {
            if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['document'];
                $file_name = $file['name'];
                $file_tmp = $file['tmp_name'];
                $file_size = $file['size'];
                $file_type = $file['type'];
                
                // Validate file
                $max_size = 5 * 1024 * 1024; // 5MB
                $allowed_extensions = ['pdf', 'jpg', 'jpeg', 'png'];
                $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                
                if ($file_size > $max_size) {
                    $message = 'Ukuran file maksimal 5MB.';
                    $messageType = 'error';
                } elseif (!in_array($file_extension, $allowed_extensions)) {
                    $message = 'Format file tidak didukung. Gunakan PDF, JPG, JPEG, atau PNG.';
                    $messageType = 'error';
                } else {
                    // Create upload directory if not exists
                    $upload_dir = 'uploads/' . $pendaftar['id'] . '/';
                    if (!is_dir($upload_dir)) {
                        mkdir($upload_dir, 0755, true);
                    }
                    
                    // Generate unique file name
                    $new_file_name = $upload_type . '_' . time() . '.' . $file_extension;
                    $file_path = $upload_dir . $new_file_name;
                    
                    // Move uploaded file
                    if (move_uploaded_file($file_tmp, $file_path)) {
                        // Check if document already exists
                        $stmt = $pdo->prepare("SELECT id FROM berkas WHERE pendaftar_id = ? AND jenis = ?");
                        $stmt->execute([$pendaftar['id'], $upload_type]);
                        $existing_doc = $stmt->fetch(PDO::FETCH_ASSOC);
                        
                        if ($existing_doc) {
                            // Update existing document
                            $stmt = $pdo->prepare("UPDATE berkas SET file_path = ?, status = 'menunggu' WHERE id = ?");
                            $stmt->execute([$file_path, $existing_doc['id']]);
                        } else {
                            // Insert new document
                            $stmt = $pdo->prepare("INSERT INTO berkas (pendaftar_id, jenis, file_path) VALUES (?, ?, ?)");
                            $stmt->execute([$pendaftar['id'], $upload_type, $file_path]);
                        }
                        
                        $message = 'Dokumen berhasil diunggah.';
                        $messageType = 'success';
                    } else {
                        $message = 'Gagal mengunggah dokumen. Silakan coba lagi.';
                        $messageType = 'error';
                    }
                }
            } else {
                $message = 'Silakan pilih file untuk diunggah.';
                $messageType = 'error';
            }
        } else {
            $message = 'Jenis dokumen tidak valid.';
            $messageType = 'error';
        }
    }
}

$csrf_token = CSRFToken::generateToken();

// Get uploaded documents
$stmt = $pdo->prepare("SELECT * FROM berkas WHERE pendaftar_id = ?");
$stmt->execute([$pendaftar['id']]);
$documents = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Document types
$document_types = [
    'kk' => 'Kartu Keluarga',
    'akta_kelahiran' => 'Akta Kelahiran',
    'rapor' => 'Rapor',
    'ijazah' => 'Ijazah',
    'sertifikat' => 'Sertifikat Prestasi',
    'sptjm' => 'Surat Pernyataan Tanggung Jawab Mutlak',
    'surat_kesehatan' => 'Surat Kesehatan (Khusus SMK)'
];

// Filter document types based on jenjang
$required_documents = ['kk', 'akta_kelahiran'];
if ($pendaftar['jenjang'] !== 'SD') {
    $required_documents[] = 'rapor';
}
if (in_array($pendaftar['jenjang'], ['SMP', 'SMA', 'SMK'])) {
    $required_documents[] = 'ijazah';
}
if ($pendaftar['jalur_daftar'] === 'prestasi') {
    $required_documents[] = 'sertifikat';
}
if ($pendaftar['jenjang'] === 'SMK') {
    $required_documents[] = 'surat_kesehatan';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unggah Berkas - PPDB Online</title>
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
                <div>
                    <a href="index.php" class="hover:text-blue-200 transition"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Document Upload Section -->
    <div class="container mx-auto px-4 py-12">
        <div class="max-w-4xl mx-auto">
            <h1 class="text-3xl font-bold text-center text-blue-600 mb-6">Unggah Dokumen</h1>
            
            <?php if ($message): ?>
                <div class="mb-6 p-4 rounded <?php echo $messageType === 'error' ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>
            
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-xl font-bold mb-4">Informasi Pendaftar</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-gray-600">Nama: <span class="font-semibold"><?php echo htmlspecialchars($pendaftar['nama']); ?></span></p>
                        <p class="text-gray-600">NISN: <span class="font-semibold"><?php echo htmlspecialchars($pendaftar['nisn']); ?></span></p>
                        <p class="text-gray-600">Jenjang: <span class="font-semibold"><?php echo htmlspecialchars($pendaftar['jenjang']); ?></span></p>
                    </div>
                    <div>
                        <p class="text-gray-600">Jalur: <span class="font-semibold"><?php echo htmlspecialchars($pendaftar['jalur_daftar']); ?></span></p>
                        <?php if ($pendaftar['jurusan']): ?>
                            <p class="text-gray-600">Jurusan: <span class="font-semibold"><?php echo htmlspecialchars($pendaftar['jurusan']); ?></span></p>
                        <?php endif; ?>
                        <p class="text-gray-600">Status Verifikasi: 
                            <span class="font-semibold <?php echo $pendaftar['status_verifikasi'] === 'diverifikasi' ? 'text-green-600' : ($pendaftar['status_verifikasi'] === 'ditolak' ? 'text-red-600' : 'text-yellow-600'); ?>">
                                <?php echo ucfirst($pendaftar['status_verifikasi']); ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Upload Form -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold mb-4">Unggah Dokumen Baru</h2>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                        
                        <div class="mb-4">
                            <label for="upload_type" class="block text-gray-700 font-bold mb-2">Jenis Dokumen</label>
                            <select id="upload_type" name="upload_type" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                                <option value="">Pilih Jenis Dokumen</option>
                                <?php foreach ($document_types as $key => $label): ?>
                                    <!-- Show surat_kesehatan only for SMK -->
                                    <?php if ($key === 'surat_kesehatan' && $pendaftar['jenjang'] !== 'SMK'): ?>
                                        <?php continue; ?>
                                    <?php endif; ?>
                                    <option value="<?php echo $key; ?>"><?php echo $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-6">
                            <label for="document" class="block text-gray-700 font-bold mb-2">File Dokumen</label>
                            <input type="file" id="document" name="document" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" accept=".pdf,.jpg,.jpeg,.png" required>
                            <p class="text-gray-500 text-sm mt-1">Format: PDF, JPG, JPEG, PNG. Maksimal 5MB.</p>
                        </div>
                        
                        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 px-4 rounded-lg hover:bg-blue-700 transition duration-300">
                            Unggah <i class="fas fa-upload ml-2"></i>
                        </button>
                    </form>
                </div>
                
                <!-- Uploaded Documents -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold mb-4">Dokumen yang Telah Diunggah</h2>
                    <?php if (count($documents) > 0): ?>
                        <div class="space-y-4">
                            <?php foreach ($documents as $doc): ?>
                                <div class="border rounded-lg p-4 <?php echo $doc['status'] === 'diterima' ? 'border-green-500 bg-green-50' : ($doc['status'] === 'ditolak' ? 'border-red-500 bg-red-50' : 'border-yellow-500 bg-yellow-50'); ?>">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h3 class="font-bold"><?php echo htmlspecialchars($document_types[$doc['jenis']]); ?></h3>
                                            <p class="text-sm text-gray-600"><?php echo date('d M Y H:i', strtotime($doc['uploaded_at'])); ?></p>
                                        </div>
                                        <span class="px-2 py-1 rounded text-xs font-bold <?php echo $doc['status'] === 'diterima' ? 'bg-green-500 text-white' : ($doc['status'] === 'ditolak' ? 'bg-red-500 text-white' : 'bg-yellow-500 text-white'); ?>">
                                            <?php echo ucfirst($doc['status']); ?>
                                        </span>
                                    </div>
                                    <div class="mt-2">
                                        <a href="<?php echo htmlspecialchars($doc['file_path']); ?>" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                                            <i class="fas fa-eye mr-1"></i> Lihat Dokumen
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-600">Belum ada dokumen yang diunggah.</p>
                    <?php endif; ?>
                    
                    <div class="mt-6">
                        <h3 class="font-bold mb-2">Dokumen yang Diperlukan:</h3>
                        <ul class="list-disc list-inside space-y-1">
                            <?php foreach ($required_documents as $doc_type): ?>
                                <li><?php echo htmlspecialchars($document_types[$doc_type]); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2023 PPDB Online. Hak Cipta Dilindungi.</p>
        </div>
    </footer>
</body>
</html>