<?php
// Inisialisasi koneksi ke supabase
$project_url = "isi url masing2";
$anon_key    = "isi anon key public masing2";

// Endpoint (Tujuan)
// Kita tambahkan path /rest/v1/ agar PHP tahu kita mengakses tabel
$base_url = $project_url . "/rest/v1/";

function koneksi_supabase($method, $endpoint, $payload = null) {
    global $base_url, $anon_key;

    $url = $base_url . $endpoint;
    $ch  = curl_init($url);

    // Izin Akses
    $headers = [
        "apikey: " . $anon_key,
        "Authorization: Bearer " . $anon_key,
        "Content-Type: application/json",
        "Prefer: return=representation"
    ];

    // Konfigurasi cURL
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

    if ($payload) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    }

    // Eksekusi
    $response = curl_exec($ch);
    
    // Cek jika ada error koneksi (Internet mati/URL salah)
    if (curl_errno($ch)) {
        die("Error Koneksi: " . curl_error($ch));
    }

    curl_close($ch);
    return json_decode($response, true);
}
?>