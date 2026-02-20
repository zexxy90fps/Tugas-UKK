<?php

/**
 * Cek apakah field wajib sudah ada & tidak kosong.
 * Jika ada yang kurang, langsung jsonError 400.
 */
function validateRequired(array $requiredFields, array $data): void
{
    $missing = [];
    foreach ($requiredFields as $field) {
        if (!isset($data[$field]) || trim((string)$data[$field]) === '') {
            $missing[] = $field;
        }
    }
    if (!empty($missing)) {
        jsonError(400, 'Field wajib tidak boleh kosong: ' . implode(', ', $missing));
    }
}

/**
 * Cek apakah nilai ada di dalam enum yang diizinkan.
 */
function validateEnum(string $field, string $value, array $allowed): void
{
    if (!in_array($value, $allowed, true)) {
        jsonError(400, "Nilai '$field' tidak valid. Pilihan: " . implode(', ', $allowed));
    }
}
