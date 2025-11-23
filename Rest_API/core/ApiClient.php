<?php

class ApiClient {
    private $baseUrl;

    public function __construct($baseUrl) {
        $this->baseUrl = $baseUrl;
    }

    public function get($endpoint): bool|string {
        $url = $this->baseUrl . $endpoint;

        // Inisialisasi cURL
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // Eksekusi dan tangkap hasil
        $response = curl_exec($ch);

        // Cek error
        if (curl_errno($ch)) {
            return json_encode(["error" => curl_error($ch)]);
        }

        curl_close($ch);
        return $response;
    }
}
