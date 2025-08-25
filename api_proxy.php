<?php
// FILE: api_proxy.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Mengizinkan akses dari domain manapun

$api_url = 'http://202.90.198.87'; // URL API yang Anda sebutkan
$endpoint = '/path/to/your/api/data'; // Ganti dengan path endpoint yang benar jika ada

// Hapus bagian endpoint jika URL API langsung mengembalikan data
// $api_url = 'http://202.90.198.87';
// $endpoint = '';

// Ambil data dari API
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url . $endpoint);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_TIMEOUT, 10); // Batasan waktu untuk request
$response = curl_exec($ch);

if (curl_errno($ch)) {
    http_response_code(500);
    echo json_encode(['error' => 'cURL Error: ' . curl_error($ch)]);
} else {
    // Pastikan respons dari API valid
    $data = json_decode($response, true);
    if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(500);
        echo json_encode(['error' => 'API returned invalid JSON.', 'raw_response' => $response]);
    } else {
        echo $response;
    }
}

curl_close($ch);
?>