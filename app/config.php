<?php
declare(strict_types=1);
date_default_timezone_set('Asia/Jakarta');

define('PROJECT_ROOT', dirname(__DIR__));
define('DB_PATH', PROJECT_ROOT . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'sava_cell.sqlite');
define('WHATSAPP_NUMBER', '6285736278191');

function baseUrl(): string {
    $publicRoot = realpath(PROJECT_ROOT . DIRECTORY_SEPARATOR . 'public');
    $documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath($_SERVER['DOCUMENT_ROOT']) : false;
    if (!$publicRoot || !$documentRoot) return '';
    $publicRoot = str_replace('\\', '/', $publicRoot);
    $documentRoot = rtrim(str_replace('\\', '/', $documentRoot), '/');
    if (stripos($publicRoot, $documentRoot) === 0) {
        $relative = substr($publicRoot, strlen($documentRoot));
        return $relative === '' ? '' : '/' . trim($relative, '/');
    }
    return '';
}
define('BASE_URL', rtrim(baseUrl(), '/'));
