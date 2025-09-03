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
    header('Location: admin/index.php');
    exit;
}

$title = 'Pendaftaran - PPDB SMA/SMK';
include 'includes/header.php';

$message = '';
$messageType = '';

// Get student data if exists
$stmt = $pdo->prepare("SELECT * FROM siswa WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

// Get all majors
$stmt = $pdo->prepare("SELECT * FROM jurusan ORDER BY nama_jurusan");
$stmt->execute();
$majors = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !CSRFToken::validateToken($_POST['csrf_token'])) {
        $message = 'Token tidak valid. Silakan coba lagi.';
        $messageType = 'error';
    } else {
        $nisn = trim($_POST['nisn']);
        $nama = trim($_POST['nama']);
        $ttl = $_POST['ttl'];
        $jenis_kelamin = $_POST['jenis_kelamin'];
        $alamat = trim($_POST['alamat']);
        $asal_sekolah = trim($_POST['asal_sekolah']);
        $jurusan_pilihan = $_POST['jurusan_pilihan'];
        
        // Validation
        if (empty($nisn) || empty($nama) || empty($ttl) || empty($jenis_kelamin) || 
            empty($alamat) || empty($asal_sekolah) || empty($jurusan_pilihan)) {
            $message = 'Semua field wajib diisi.';
            $messageType = 'error';
        } elseif (!preg_match('/^[0-9]{10}$/', $nisn)) {
            $message = 'NISN harus terdiri dari 10 digit angka.';
            $messageType = 'error';
        } else {
            try {
                if ($student) {
                    // Update existing data
                    $stmt = $pdo->prepare("UPDATE siswa SET nisn = ?, nama = ?, ttl = ?, jenis_kelamin = ?, alamat = ?, asal_sekolah = ?, jurusan_pilihan = ? WHERE user_id = ?");
                    $stmt->execute([$nisn, $nama, $ttl, $jenis_kelamin, $alamat, $asal_sekolah, $jurusan_pilihan, $_SESSION['user_id']]);
                } else {
                    // Insert new data
                    $stmt = $pdo->prepare("INSERT INTO siswa (user_id, nisn, nama, ttl, jenis_kelamin, alamat, asal_sekolah, jurusan_pilihan) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$_SESSION['user_id'], $nisn, $nama, $ttl, $jenis_kelamin, $alamat, $asal_sekolah, $jurusan_pilihan]);
                }
                
                // Log activity
                $siswa_id = $student ? $student['id'] : $pdo->lastInsertId();
                $stmt = $pdo->prepare("INSERT INTO log_pendaftaran (id_siswa, aktivitas) VALUES (?, ?)");
                $stmt->execute([$siswa_id, $student ? 'Mengupdate data pendaftaran' : 'Mendaftar sebagai siswa baru']);
                
                $message = $student ? 'Data berhasil diperbarui.' : 'Data berhasil disimpan.';
                $messageType = 'success';
                
                // Refresh student data
                $stmt = $pdo->prepare("SELECT * FROM siswa WHERE user_id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $student = $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                if (strpos($e->getMessage(), 'Duplicate entry') !== false && strpos($e->getMessage(), 'nisn') !== false) {
                    $message = 'NISN sudah terdaftar. Silakan gunakan NISN lain.';
                } else {
                    $message = 'Terjadi kesalahan saat menyimpan data.';
                }
                $messageType = 'error';
            }
        }
    }
}

$csrf_token = CSRFToken::generateToken();
?>

<div class="py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Formulir Pendaftaran</h1>
        <p class="text-gray-600 dark:text-gray-400">Lengkapi data diri Anda untuk proses pendaftaran</p>
    </div>
    
    <!-- Stepper -->
    <div class="mb-8">
        <div class="flex justify-between relative">
            <!-- Progress line -->
            <div class="absolute top-4 left-0 right-0 h-1 bg-gray-200 dark:bg-dark-700 z-0"></div>
            <div class="absolute top-4 left-0 w-1/3 h-1 bg-primary z-0"></div>
            
            <!-- Steps -->
            <div class="relative z-10 flex-1 text-center">
                <div class="mx-auto w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white font-bold mb-2">1</div>
                <p class="text-sm font-medium text-gray-900 dark:text-white">Data Diri</p>
            </div>
            
            <div class="relative z-10 flex-1 text-center">
                <div class="mx-auto w-8 h-8 rounded-full bg-gray-200 dark:bg-dark-700 flex items-center justify-center text-gray-500 font-bold mb-2">2</div>
                <p class="text-sm font-medium text-gray-500">Upload Berkas</p>
            </div>
            
            <div class="relative z-10 flex-1 text-center">
                <div class="mx-auto w-8 h-8 rounded-full bg-gray-200 dark:bg-dark-700 flex items-center justify-center text-gray-500 font-bold mb-2">3</div>
                <p class="text-sm font-medium text-gray-500">Verifikasi</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-800 rounded-2xl shadow-lg p-6 neumorphic">
        <?php if ($message): ?>
            <div class="mb-6 p-4 rounded-2xl <?php echo $messageType === 'error' ? 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-200' : 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-200'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" x-data="{
            nisn: '<?php echo $student ? htmlspecialchars($student['nisn']) : ''; ?>',
            checkNISN() {
                if (this.nisn.length === 10 && /^\d+$/.test(this.nisn)) {
                    fetch('check_nisn.php?nisn=' + this.nisn)
                        .then(response => response.json())
                        .then(data => {
                            if (data.exists && data.id != <?php echo $student ? $student['id'] : 'null'; ?>) {
                                alert('NISN sudah terdaftar!');
                            }
                        });
                }
            }
        }">
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="nisn" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">NISN</label>
                    <input type="text" id="nisn" name="nisn" x-model="nisn" @blur="checkNISN" 
                           class="w-full px-4 py-3 border border-gray-300 dark:border-dark-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-700 dark:text-white" 
                           placeholder="Masukkan 10 digit NISN" maxlength="10" value="<?php echo $student ? htmlspecialchars($student['nisn']) : ''; ?>" required>
                </div>
                
                <div>
                    <label for="nama" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" 
                           class="w-full px-4 py-3 border border-gray-300 dark:border-dark-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-700 dark:text-white" 
                           placeholder="Masukkan nama lengkap" value="<?php echo $student ? htmlspecialchars($student['nama']) : ''; ?>" required>
                </div>
                
                <div>
                    <label for="ttl" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Tanggal Lahir</label>
                    <input type="date" id="ttl" name="ttl" 
                           class="w-full px-4 py-3 border border-gray-300 dark:border-dark-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-700 dark:text-white" 
                           value="<?php echo $student ? htmlspecialchars($student['ttl']) : ''; ?>" required>
                </div>
                
                <div>
                    <label class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Jenis Kelamin</label>
                    <div class="flex space-x-4">
                        <label class="flex items-center">
                            <input type="radio" name="jenis_kelamin" value="L" 
                                   class="h-5 w-5 text-primary focus:ring-primary" 
                                   <?php echo ($student && $student['jenis_kelamin'] === 'L') ? 'checked' : ''; ?> required>
                            <span class="ml-2 text-gray-700 dark:text-gray-300">Laki-laki</span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="jenis_kelamin" value="P" 
                                   class="h-5 w-5 text-primary focus:ring-primary" 
                                   <?php echo ($student && $student['jenis_kelamin'] === 'P') ? 'checked' : ''; ?> required>
                            <span class="ml-2 text-gray-700 dark:text-gray-300">Perempuan</span>
                        </label>
                    </div>
                </div>
                
                <div class="md:col-span-2">
                    <label for="alamat" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" 
                              class="w-full px-4 py-3 border border-gray-300 dark:border-dark-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-700 dark:text-white" 
                              placeholder="Masukkan alamat lengkap" required><?php echo $student ? htmlspecialchars($student['alamat']) : ''; ?></textarea>
                </div>
                
                <div>
                    <label for="asal_sekolah" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Asal Sekolah</label>
                    <input type="text" id="asal_sekolah" name="asal_sekolah" 
                           class="w-full px-4 py-3 border border-gray-300 dark:border-dark-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-700 dark:text-white" 
                           placeholder="Masukkan nama sekolah asal" value="<?php echo $student ? htmlspecialchars($student['asal_sekolah']) : ''; ?>" required>
                </div>
                
                <div>
                    <label for="jurusan_pilihan" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">Jurusan Pilihan</label>
                    <select id="jurusan_pilihan" name="jurusan_pilihan" 
                            class="w-full px-4 py-3 border border-gray-300 dark:border-dark-700 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary dark:bg-dark-700 dark:text-white" required>
                        <option value="">Pilih Jurusan</option>
                        <?php foreach ($majors as $major): ?>
                            <option value="<?php echo $major['id']; ?>" <?php echo ($student && $student['jurusan_pilihan'] == $major['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($major['nama_jurusan']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="mt-8 flex flex-wrap gap-4">
                <button type="submit" class="btn-primary bg-primary text-white font-bold py-3 px-6 rounded-2xl hover:bg-blue-700 shadow-lg">
                    <?php echo $student ? 'Update Data' : 'Simpan Data'; ?> <i class="fas fa-save ml-2"></i>
                </button>
                <a href="dashboard.php" class="bg-gray-500 text-white font-bold py-3 px-6 rounded-2xl hover:bg-gray-600 shadow-lg">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>