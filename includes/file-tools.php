<?php
// Funksione për shkrim skedarësh dhe ngarkim fotosh.

// Shto një regjistrim JSON në fund të skedarit të specifikuar brenda data/.
function appendRecord(string $path, array $data): bool
{
    $line = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . PHP_EOL;
    return file_put_contents(
        __DIR__ . '/../data/' . $path,
        $line,
        FILE_APPEND | LOCK_EX
    ) !== false;
}

// Ngarko posterin e shfaqjes dhe kthe emrin e skedarit të ri, null nëse nuk u zgjodh, ose false nëse ka gabim.
function uploadPoster(array $file): string|null|false
{
    // Nuk u zgjodh foto.
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    // Gabim ngarkimi ose skedari tejkalon 2 MB.
    if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2097152) {
        return false;
    }

    $tmp = $file['tmp_name'];

    // Kontrollo llojin MIME të vërtetë të skedarit (jo vetëm emrin).
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png'][$mime] ?? null;

    // Kontrollo se edhe shtesa e emrit të skedarit përputhet.
    $clientExt   = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $validExts   = $ext === 'jpg' ? ['jpg', 'jpeg'] : ['png'];
    $extMismatch = !$ext || !in_array($clientExt, $validExts, true);

    if ($extMismatch || !getimagesize($tmp)) {
        return false;
    }

    // Gjenero emër të rastit për të shmangur konflikte dhe sulme path traversal.
    $name = bin2hex(random_bytes(16)) . '.' . $ext;
    return move_uploaded_file($tmp, __DIR__ . '/../public/uploads/posters/' . $name)
        ? $name
        : false;
}
