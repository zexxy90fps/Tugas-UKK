<?php

/**
 * Helper: kirim JSON response standar
 */
function jsonResponse(bool $status, string $message, $data = null, int $httpCode = 200): void
{
    http_response_code($httpCode);
    header('Content-Type: application/json');
    echo json_encode([
        'status'  => $status,
        'message' => $message,
        'data'    => $data,
    ]);
    exit;
}

/**
 * Helper: kirim JSON error dengan HTTP status code
 */
function jsonError(int $httpCode, string $message): void
{
    http_response_code($httpCode);
    header('Content-Type: application/json');
    echo json_encode([
        'status'  => false,
        'message' => $message,
        'data'    => null,
    ]);
    exit;
}
