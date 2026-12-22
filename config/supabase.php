<?php
require_once __DIR__ . '/credentials.php';

function supabase_request(string $method, string $path, $payload = null, ?string $token = null, array $extraHeaders = []): array
{
    $url = rtrim(SUPABASE_URL, '/') . '/rest/v1/' . ltrim($path, '/');
    $headers = [
        'apikey: ' . SUPABASE_ANON_KEY,
        'Accept: application/json',
        'Content-Type: application/json',
    ];
    if ($token)
        $headers[] = 'Authorization: Bearer ' . $token;
    else
        $headers[] = 'Authorization: Bearer ' . SUPABASE_ANON_KEY;
    $headers = array_merge($headers, $extraHeaders);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => strtoupper($method),
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 25,
    ]);
    if ($payload !== null) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, is_string($payload) ? $payload : json_encode($payload, JSON_UNESCAPED_UNICODE));
    }
    $body = curl_exec($ch);
    $curlError = curl_error($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $decoded = json_decode((string) $body, true);
    return [
        'ok' => $status >= 200 && $status < 300,
        'status' => $status,
        'data' => $decoded,
        'raw' => $body,
        'error' => $curlError ?: (is_array($decoded) ? ($decoded['message'] ?? $decoded['msg'] ?? $decoded['error_description'] ?? $decoded['error'] ?? null) : null),
    ];
}

function sb_auth_request(string $endpoint, array $payload = [], ?string $token = null): array
{
    $url = rtrim(SUPABASE_URL, '/') . '/auth/v1/' . ltrim($endpoint, '/');
    $headers = ['apikey: ' . SUPABASE_ANON_KEY, 'Content-Type: application/json'];
    if ($token)
        $headers[] = 'Authorization: Bearer ' . $token;
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 25,
    ]);
    $body = curl_exec($ch);
    $error = curl_error($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $data = json_decode((string) $body, true);
    return ['ok' => $status >= 200 && $status < 300, 'status' => $status, 'data' => $data, 'error' => $error ?: ($data['msg'] ?? $data['message'] ?? $data['error_description'] ?? $data['error'] ?? null)];
}

/**
 * Request ke Supabase Auth Admin API menggunakan service_role key.
 * Hanya untuk operasi server-side seperti membuat/menghapus user.
 */
function sb_admin_auth(string $method, string $endpoint, array $payload = []): array
{
    if (!defined('SUPABASE_SERVICE_KEY') || SUPABASE_SERVICE_KEY === '') {
        return ['ok' => false, 'status' => 0, 'data' => null, 'error' => 'SUPABASE_SERVICE_KEY belum diisi di credentials.php'];
    }
    $url = rtrim(SUPABASE_URL, '/') . '/auth/v1/' . ltrim($endpoint, '/');
    $headers = [
        'apikey: ' . SUPABASE_SERVICE_KEY,
        'Authorization: Bearer ' . SUPABASE_SERVICE_KEY,
        'Content-Type: application/json',
    ];
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => strtoupper($method),
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => 25,
    ]);
    if (!empty($payload)) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_UNICODE));
    }
    $body = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $data = json_decode((string) $body, true);
    return [
        'ok' => $status >= 200 && $status < 300,
        'status' => $status,
        'data' => $data,
        'error' => is_array($data) ? ($data['msg'] ?? $data['message'] ?? $data['error_description'] ?? $data['error'] ?? null) : null,
    ];
}
