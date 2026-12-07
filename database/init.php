<?php
declare(strict_types=1);
require_once __DIR__ . '/../app/config.php';

function initDatabase(bool $reset = false): void {
    $dbFile = DB_PATH;
    if (!$reset && file_exists($dbFile)) return;
    if ($reset && file_exists($dbFile)) unlink($dbFile);
    $pdo = null;
    try {
        $pdo = new PDO('sqlite:' . $dbFile);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->exec('PRAGMA foreign_keys = OFF');
        $pdo->beginTransaction();
        $pdo->exec((string)file_get_contents(__DIR__ . '/schema.sql'));
        $pdo->exec((string)file_get_contents(__DIR__ . '/seed.sql'));
        $hash = password_hash('12345', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO pegawai (id_pegawai,nama_pegawai,username,password,level) VALUES (?,?,?, ?,?)');
        $stmt->execute([1,'Administrator','admin',$hash,'admin']);
        $stmt->execute([2,'Kasir Utama','kasir1',$hash,'kasir']);
        $pdo->commit();
    } catch (Throwable $e) {
        if ($pdo instanceof PDO && $pdo->inTransaction()) $pdo->rollBack();
        if (file_exists($dbFile)) unlink($dbFile);
        throw new RuntimeException('Gagal membuat database: ' . $e->getMessage());
    }
}

if (realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    try {
        initDatabase(in_array('--reset', $argv ?? [], true));
        echo "Database berhasil dibuat: " . DB_PATH . PHP_EOL;
    } catch (Throwable $e) {
        fwrite(STDERR, $e->getMessage() . PHP_EOL);
        exit(1);
    }
}
