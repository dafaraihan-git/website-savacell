<?php
declare(strict_types=1);

function e(mixed $value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function rupiah(int|float $angka): string {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}
function tglIndo(string $tanggal): string {
    $timestamp = strtotime($tanggal);
    return $timestamp ? date('d/m/Y H:i', $timestamp) : $tanggal;
}
function url(string $path = ''): string {
    return BASE_URL . '/' . ltrim($path, '/');
}
function asset(string $path = ''): string {
    return url('assets/' . ltrim($path, '/'));
}
