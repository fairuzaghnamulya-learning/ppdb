<?php
// Perbaiki path dan session handling
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include file dengan path yang benar
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$userObj = new User($pdo);
$user = $userObj->getUserById($_SESSION['user_id']);

// Check if user is admin
if ($user['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}

// Get all students with their data
$stmt = $pdo->prepare("SELECT s.*, j.nama_jurusan, u.username FROM siswa s LEFT JOIN jurusan j ON s.jurusan_pilihan = j.id JOIN users u ON s.user_id = u.id ORDER BY s.created_at");
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="data_siswa_ppdb_' . date('Y-m-d') . '.csv"');

// Open output stream
$output = fopen('php://output', 'w');

// Add CSV headers
fputcsv($output, [
    'No',
    'Username',
    'NISN',
    'Nama',
    'Tanggal Lahir',
    'Jenis Kelamin',
    'Alamat',
    'Asal Sekolah',
    'Jurusan Pilihan',
    'Status Pendaftaran',
    'Tanggal Daftar'
]);

// Add data rows
foreach ($students as $index => $student) {
    fputcsv($output, [
        $index + 1,
        $student['username'],
        $student['nisn'],
        $student['nama'],
        $student['ttl'],
        $student['jenis_kelamin'] === 'L' ? 'Laki-laki' : 'Perempuan',
        $student['alamat'],
        $student['asal_sekolah'],
        $student['nama_jurusan'] ?? '',
        ucfirst($student['status_pendaftaran']),
        $student['created_at']
    ]);
}

// Close output stream
fclose($output);
exit;
?>