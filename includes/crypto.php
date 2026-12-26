<?php
// Enkriptim dhe dekriptim i kodit të biletës (AES-256-GCM).
// Çelësi ruhet në config/key.bin dhe gjenerohet automatikisht herën e parë.

function ticketKey(): string
{
    $file = __DIR__ . '/../config/key.bin';

    // Krijo skedarin me çelës të rastit nëse nuk ekziston.
    if (!is_file($file)) {
        $handle = fopen($file, 'xb');
        if (!$handle) {
            throw new RuntimeException('Nuk mund të krijohet skedari i çelësit: ' . $file);
        }
        chmod($file, 0600);
        if (fwrite($handle, random_bytes(32)) !== 32) {
            fclose($handle);
            throw new RuntimeException('Nuk mund të ruhet çelësi i biletave.');
        }
        fclose($handle);
    }

    @chmod($file, 0600);
    $key = file_get_contents($file);
    if (strlen($key) !== 32) {
        throw new RuntimeException('Çelësi mungon.');
    }
    return $key;
}

// Enkrypto kodin e biletës dhe kthe si string base64.
function encryptCode(string $code): string
{
    $iv   = random_bytes(12);
    $tag  = '';
    $data = openssl_encrypt($code, 'aes-256-gcm', ticketKey(), OPENSSL_RAW_DATA, $iv, $tag);

    if ($data === false) {
        throw new RuntimeException('Enkriptimi dështoi.');
    }

    // Struktura: [12 bajte IV][16 bajte tag][të dhënat] → base64
    return base64_encode($iv . $tag . $data);
}

// Dekrypto kodin e biletës; kthe mesazh gabimi nëse nuk lexohet.
function decryptCode(string $code): string
{
    $data = base64_decode($code, true);

    if (strlen($data) < 29) {
        return tr('Kodi nuk lexohet');
    }

    $iv      = substr($data, 0, 12);
    $tag     = substr($data, 12, 16);
    $payload = substr($data, 28);

    $result = openssl_decrypt($payload, 'aes-256-gcm', ticketKey(), OPENSSL_RAW_DATA, $iv, $tag);
    return $result ?: tr('Kodi nuk lexohet');
}
