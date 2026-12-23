<?php

declare(strict_types=1);

class PythonService
{
    private string $baseUrl;
    private string $token;
    private int $timeout;

    public function __construct()
    {
        $cfg = require dirname(__DIR__, 2) . '/config/app.php';
        $this->baseUrl = $cfg['python']['url'];
        $this->token = $cfg['python']['token'];
        $this->timeout = $cfg['python']['timeout'];
    }

    public function health(): bool
    {
        try {
            $res = $this->request('GET', '/health', null, 3);
            return ($res['status'] ?? '') === 'success';
        } catch (Throwable) {
            return false;
        }
    }

    public function runRegression(array $payload): array
    {
        return $this->request('POST', '/regression/analyze', $payload, $this->timeout);
    }

    public function runProphet(array $payload): array
    {
        return $this->request('POST', '/prophet/forecast', $payload, $this->timeout);
    }

    public function parseXlsx(string $base64Content): array
    {
        return $this->request('POST', '/pihps/parse', ['file_base64' => $base64Content], 30);
    }

    private function request(string $method, string $endpoint, ?array $payload, int $timeout): array
    {
        $url = $this->baseUrl . $endpoint;

        if (!function_exists('curl_init')) {
            throw new RuntimeException('Ekstensi cURL PHP belum aktif.');
        }

        $ch = curl_init($url);
        $headers = [
            'Accept: application/json',
            'X-Internal-Token: ' . $this->token,
        ];

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_HTTPHEADER => $headers,
        ]);

        if ($method === 'POST' && $payload !== null) {
            $body = json_encode($payload, JSON_UNESCAPED_UNICODE);
            $headers[] = 'Content-Type: application/json';
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $body);
        }

        $raw = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            app_log('ERROR', 'Koneksi Python service gagal', ['endpoint' => $endpoint, 'error' => $curlErr]);
            throw new RuntimeException('Layanan pengolahan Python tidak dapat dihubungi. Pastikan python-service/main.py sedang berjalan.');
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            app_log('ERROR', 'Respons Python service bukan JSON valid', ['endpoint' => $endpoint, 'http_code' => $httpCode]);
            throw new RuntimeException('Respons dari layanan Python tidak valid.');
        }

        if ($httpCode >= 400 || ($decoded['status'] ?? '') !== 'success') {
            $msg = (string) ($decoded['message'] ?? 'Proses pemodelan gagal.');
            throw new RuntimeException($msg);
        }

        return $decoded;
    }
}
