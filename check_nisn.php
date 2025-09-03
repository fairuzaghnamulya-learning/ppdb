<?php
// Perbaiki path dan session handling
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include file dengan path yang benar
require_once __DIR__ . '/config/db.php';

header('Content-Type: application/json');

if (isset($_GET['nisn'])) {
    $nisn = $_GET['nisn'];
    
    $stmt = $pdo->prepare("SELECT id FROM siswa WHERE nisn = ?");
    $stmt->execute([$nisn]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'exists' => $result ? true : false,
        'id' => $result ? $result['id'] : null
    ]);
} else {
    echo json_encode(['error' => 'NISN tidak ditemukan']);
}
?>