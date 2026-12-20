<?php
declare(strict_types=1);

/**
 * RBarut33AK Live Preview Loader
 * Upload this single file to the website's document root and open it.
 * It fetches the current v1 Release PHP on every request and runs it locally.
 */
const RBAK_PREVIEW_RELEASE_URL = 'https://github.com/rbarut33/RBarut33AK/releases/download/v1/rbarut33ak.php';
const RBAK_PREVIEW_CACHE = __DIR__ . DIRECTORY_SEPARATOR . '.rbarut33ak-live-preview-core.php';

if (!extension_loaded('curl')) {
    http_response_code(500);
    exit('Canlı önizleme için PHP cURL uzantısı etkin olmalıdır.');
}
$lock = @fopen(__DIR__ . DIRECTORY_SEPARATOR . '.rbarut33ak-live-preview.lock', 'c');
if (!$lock || !flock($lock, LOCK_EX)) {
    http_response_code(503);
    exit('Canlı önizleme güncelleme kilidi alınamadı. Biraz sonra yeniden deneyin.');
}
$tempPath = @tempnam(__DIR__, '.rbarut33ak-update-');
if ($tempPath === false) {
    flock($lock, LOCK_UN); fclose($lock);
    http_response_code(500);
    exit('Geçici güncelleme dosyası oluşturulamadı.');
}
$fp = @fopen($tempPath, 'wb');
$downloaded = false;
if ($fp) {
    $ch = curl_init(RBAK_PREVIEW_RELEASE_URL);
    curl_setopt_array($ch, [
        CURLOPT_FILE => $fp,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_CONNECTTIMEOUT => 20,
        CURLOPT_TIMEOUT => 90,
        CURLOPT_USERAGENT => 'RBarut33AK-Live-Preview/1.0',
        CURLOPT_FAILONERROR => true,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
    ]);
    $ok = curl_exec($ch);
    $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $effective = (string)curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    $size = (int)curl_getinfo($ch, CURLINFO_SIZE_DOWNLOAD);
    curl_close($ch);
    fflush($fp); fclose($fp);
    $head = @file_get_contents($tempPath, false, null, 0, 32);
    $downloaded = $ok === true && $http === 200 && str_starts_with($effective, 'https://')
        && $size > 0 && $size <= 10 * 1024 * 1024
        && is_string($head) && str_starts_with(ltrim($head), '<?php');
}
if ($downloaded && @rename($tempPath, RBAK_PREVIEW_CACHE)) {
    // Updated Release code is ready.
} else {
    @unlink($tempPath);
    flock($lock, LOCK_UN); fclose($lock);
    http_response_code(502);
    exit('Güncel kurulum aracı GitHub Release üzerinden alınamadı. Lütfen daha sonra yeniden deneyin.');
}
flock($lock, LOCK_UN); fclose($lock);
if (!defined('RBAK_PREVIEW_WRAPPER')) define('RBAK_PREVIEW_WRAPPER', __FILE__);
require RBAK_PREVIEW_CACHE;
