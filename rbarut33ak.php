<?php
/* RBarut33AK */
/* RBarut33AK Dosya No: 9 */
/**
 * RBarut33AK | Web platform and site installation tool
 * Upload to the target directory as rbarut33ak.php and open it in a browser.
 * A temporary access key protects Drupal setup and is removed when setup finishes.
 * No Composer, Git, SSH, PHP CLI or proc_open is used.
 */


define('RBAK_FILE_NO', 9);
define('RBAK_SELF', (string)preg_replace('/\(\d+\) : eval\(\)\'d code$/', '', __FILE__));
/* PHP 7.4 uyumu: 8.0/8.1 fonksiyonlarinin karsiligi */
if(!function_exists('str_contains')){function str_contains(string $h,string $n):bool{return $n===''||strpos($h,$n)!==false;}}
if(!function_exists('str_starts_with')){function str_starts_with(string $h,string $n):bool{return $n===''||strncmp($h,$n,strlen($n))===0;}}
if(!function_exists('str_ends_with')){function str_ends_with(string $h,string $n):bool{return $n===''||substr($h,-strlen($n))===$n;}}
if(!function_exists('array_is_list')){function array_is_list(array $a):bool{$i=0;foreach($a as $k=>$v){if($k!==$i++)return false;}return true;}}
if(($_GET['rbak_clear']??'')==='1'){header('Clear-Site-Data: "cookies", "cache", "storage"');header('Cache-Control: no-store');echo 'OK';exit;}


$PLATFORMS = [
'drupal'=>['label'=>'Drupall','archive'=>'https://github.com/rbarut33/RBarut33-DrupAll/archive/refs/heads/package.zip','archive_fallbacks'=>['https://github.com/rbarut33/RBarut33-DrupAll/archive/refs/heads/main.zip','https://github.com/rbarut33/RBarut33-DrupAll/archive/refs/heads/master.zip'],'home'=>'/','size'=>82000000],
'grav'=>['label'=>'Grav','archive'=>'https://getgrav.org/download/core/grav-admin/latest','archive_fallbacks'=>['https://site.getgrav.org/download/core/grav-admin/latest'],'home'=>'/'],
'joomla'=>['label'=>'Joomla','archive'=>'https://downloads.joomla.org/cms/joomla6/6-2-2/Joomla_6-2-2-Stable-Full_Package.zip?format=zip','archive_fallbacks'=>['https://github.com/joomla/joomla-cms/releases/download/6.2.2/Joomla_6-2-2-Stable-Full_Package.zip'],'home'=>'/'],
'moodle'=>['label'=>'Moodle','archive'=>'https://download.moodle.org/download.php/direct/stable503/moodle-latest-503.zip','archive_fallbacks'=>['https://sourceforge.net/projects/moodle/files/Moodle/stable503/moodle-latest-503.zip/download'],'home'=>'/'],
'opencart'=>['label'=>'OpenCart','archive'=>'https://github.com/opencart/opencart/archive/refs/heads/master.zip','archive_fallbacks'=>['https://codeload.github.com/opencart/opencart/zip/refs/heads/master'],'home'=>'/'],
'phpbb'=>['label'=>'phpBB','archive'=>'https://download.phpbb.com/pub/release/3.3/3.3.20/phpBB-3.3.20.zip','archive_fallbacks'=>['https://downloads.sourceforge.net/project/phpbb/phpBB%203/phpBB%203.3.20/phpBB-3.3.20.zip','https://download.phpbb.com/pub/release/3.3/3.3.19/phpBB-3.3.19.zip','https://www.phpbb.com/files/release/phpBB-3.3.20.zip','https://sourceforge.net/projects/phpbb/files/phpBB%203/phpBB%203.3.20/phpBB-3.3.20.zip/download','https://github.com/phpbb/phpbb/archive/refs/tags/release-3.3.20.zip'],'home'=>'/'],
'prestashop'=>['label'=>'PrestaShop','archive'=>'https://assets.prestashop3.com/dst/edition/corporate/9.2.2-2.0/prestashop_edition_classic_version_9.2.2-2.0.zip?source=rbarut33ak','archive_fallbacks'=>['https://assets.prestashop3.com/dst/edition/corporate/9.2.2-3.0/prestashop_edition_classic_version_9.2.2-3.0.zip?source=rbarut33ak','https://assets.prestashop3.com/dst/edition/corporate/9.2.2-4.0/prestashop_edition_classic_version_9.2.2-4.0.zip?source=rbarut33ak','https://assets.prestashop3.com/dst/edition/corporate/9.2.2-5.0/prestashop_edition_classic_version_9.2.2-5.0.zip?source=rbarut33ak','https://assets.prestashop3.com/dst/edition/corporate/9.2.2-6.0/prestashop_edition_classic_version_9.2.2-6.0.zip?source=rbarut33ak','https://assets.prestashop3.com/dst/edition/corporate/9.2.2-7.0/prestashop_edition_classic_version_9.2.2-7.0.zip?source=rbarut33ak','https://assets.prestashop3.com/dst/edition/corporate/9.2.2-8.0/prestashop_edition_classic_version_9.2.2-8.0.zip?source=rbarut33ak','https://assets.prestashop3.com/dst/edition/corporate/9.2.0-6.0/prestashop_edition_classic_version_9.2.0-6.0.zip?source=rbarut33ak'],'home'=>'/'],
'processwire'=>['label'=>'ProcessWire','archive'=>'https://github.com/processwire/processwire/archive/refs/heads/master.zip','archive_fallbacks'=>['https://codeload.github.com/processwire/processwire/zip/refs/heads/master'],'home'=>'/'],
'smf'=>['label'=>'SMF','archive'=>'https://www.simplemachines.org/download/index.php/latest/install/','archive_fallbacks'=>['https://download.simplemachines.org/index.php/smf_2-1-8_install.zip','https://github.com/SimpleMachines/SMF2.1/archive/refs/heads/release-2.1.zip'],'home'=>'/'],
'concrete'=>['label'=>'Concrete','archive'=>'https://github.com/concretecms/concretecms/releases/download/9.5.7/concrete-cms-9.5.7.zip','archive_fallbacks'=>['https://github.com/concretecms/concretecms/releases/download/9.3.0/concrete-cms-9.3.0.zip'],'home'=>'/'],
'mybb'=>['label'=>'MyBB','archive'=>'https://www.mybb.com/download/latest','archive_fallbacks'=>['https://resources.mybb.com/downloads/mybb_1841.zip'],'home'=>'/'],
'abantecart'=>['label'=>'AbanteCart','archive'=>'https://github.com/abantecart/abantecart-src/archive/refs/heads/master.zip','archive_fallbacks'=>['https://codeload.github.com/abantecart/abantecart-src/zip/refs/heads/master'],'home'=>'/'],
'piwigo'=>['label'=>'Piwigo','archive'=>'https://piwigo.org/download/dlcounter.php?code=latest','archive_fallbacks'=>['https://github.com/Piwigo/Piwigo/archive/refs/heads/master.zip'],'home'=>'/'],
'wordpress'=>['label'=>'WordPress','archive'=>'https://wordpress.org/latest.zip','archive_fallbacks'=>['https://downloads.wordpress.org/release/wordpress-7.2.zip'],'home'=>'/'],
];
function platformConfig(): array { global $PLATFORMS; $key=(string)($_SESSION['selected_platform']??''); $cfg=$PLATFORMS[$key]??[];  return $cfg; }


function githubSourceConfig(string $platform): ?array {
    $sources = [
        'opencart' => ['repository' => 'opencart/opencart', 'branch' => '4.1.x.x', 'branch_fallbacks' => ['4.0.x.x', 'master'], 'prefix' => 'upload/', 'required' => ['upload/system/framework.php', 'upload/install/index.php', 'upload/index.php']],
        'processwire' => ['repository' => 'processwire/processwire', 'branch' => 'master', 'required' => ['wire/core/ProcessWire.php', 'install.php', 'index.php']],
    ];
    return $sources[$platform] ?? null;
}






function fetchGithubSourceManifest(string $platform): array {
    $source = githubSourceConfig($platform);
    if ($source === null) return [];
    $__branches=array_values(array_unique(array_merge([$source['branch']],$source['branch_fallbacks']??[])));
    foreach($__branches as $__branch){$source['branch']=$__branch;$__result=fetchGithubSourceManifestBranch($platform,$source);if($__result!==null)return $__result;}
    throw new RuntimeException('Kaynak deposunda gerekli dosyaları içeren dal bulunamadı: '.$source['repository'].' (denenen dallar: '.implode(', ',$__branches).'; gerekli: '.implode(', ',$source['required']).')');
}
function fetchGithubSourceManifestBranch(string $platform,array $source): ?array {
    $url = 'https://api.github.com/repos/' . $source['repository'] . '/git/trees/' . rawurlencode($source['branch']) . '?recursive=1';
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 3,
        CURLOPT_CONNECTTIMEOUT => 20,
        CURLOPT_TIMEOUT => 90,
        CURLOPT_FAILONERROR => true,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',
        CURLOPT_HTTPHEADER => ['Accept: application/vnd.github+json'],
    ]);
    $body = curl_exec($ch);
    $error = curl_error($ch);
    $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if (!is_string($body) || $http !== 200) { if($http===404)return null; throw new RuntimeException('Kaynak deposunun dosya listesi alınamadı. HTTP ' . $http . ($error !== '' ? ' — ' . $error : '')); }
    $data = json_decode($body, true);
    unset($body);
    if (!is_array($data) || !isset($data['tree']) || !is_array($data['tree']) || !empty($data['truncated'])) {
        throw new RuntimeException('Kaynak deposunun dosya listesi eksik veya kesilmiş. İndirme güvenlik için başlatılmadı.');
    }
    $manifest = [];
    foreach ($data['tree'] as $entry) {
        if (!is_array($entry) || ($entry['type'] ?? '') !== 'blob') continue;
        $path = (string)($entry['path'] ?? '');
        $size = $entry['size'] ?? null;
        $blob = (string)($entry['sha'] ?? '');
        if ($path === '' || str_starts_with($path, '/') || str_contains($path, '\\') || str_contains($path, "\0") || in_array('..', explode('/', $path), true) || !is_int($size) || $size < 0 || !preg_match('/^[a-f0-9]{40}$/', $blob)) {
            throw new RuntimeException('Kaynak deposunda geçersiz dosya kaydı bulundu: ' . $path);
        }
        $manifest[$path] = ['size' => $size, 'sha' => $blob];
    }
    if (!$manifest) throw new RuntimeException('Kaynak deposunda indirilebilir dosya bulunamadı.');
    foreach ($source['required'] as $required) {
        if (!isset($manifest[$required]) || $manifest[$required]['size'] <= 0) return null;
    }
    return $manifest;
}


function encodeArchivePath(string $value): string {
    return implode('/', array_map('rawurlencode', explode('/', $value)));
}


function fetchRepositoryMetadata(string $apiUrl): array {
    $ch = curl_init($apiUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 25,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',
        CURLOPT_HTTPHEADER => ['Accept: application/json'],
    ]);
    $body = curl_exec($ch);
    $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    if (!is_string($body) || $http !== 200) {
        if ($http === 404) throw new RuntimeException('Depo bulunamadı veya herkese açık değil. Özel depolar desteklenmiyor.');
        if ($http === 403) throw new RuntimeException('Depo sağlayıcısı API isteğini sınırlandırdı. Bir süre sonra yeniden deneyin.');
        throw new RuntimeException('Depo bilgileri alınamadı (HTTP ' . $http . ').' . ($error !== '' ? ' ' . $error : ''));
    }
    $data = json_decode($body, true);
    if (!is_array($data)) throw new RuntimeException('Depo sağlayıcısından geçerli JSON bilgisi alınamadı.');
    return $data;
}


function repositoryArchiveFromUrl(string $input): ?array {
    $parts = parse_url(trim($input));
    if (!is_array($parts) || strtolower((string)($parts['scheme'] ?? '')) !== 'https'
        || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) return null;
    $host = strtolower((string)$parts['host']);
    $path = trim((string)($parts['path'] ?? ''), '/');
    if (preg_match('/\\.zip$/i', $path)) return null;
    if (!in_array($host, ['github.com', 'gitlab.com', 'bitbucket.org', 'codeberg.org'], true)) return null;
    $segments = array_values(array_filter(explode('/', $path), static fn($v) => $v !== ''));
    if (count($segments) < 2) return null;
    $branch = '';
    $projectSegments = $segments;
    if ($host === 'github.com' && count($segments) >= 4 && $segments[2] === 'tree') {
        $branch = implode('/', array_slice($segments, 3));
        $projectSegments = array_slice($segments, 0, 2);
    } elseif ($host === 'gitlab.com') {
        $treeMarker = false;
        for ($j = 0; $j < count($segments) - 2; $j++) {
            if ($segments[$j] === '-' && ($segments[$j + 1] ?? '') === 'tree') {
                $treeMarker = $j;
                break;
            }
        }
        if ($treeMarker !== false) {
            $projectSegments = array_slice($segments, 0, $treeMarker);
            $branch = implode('/', array_slice($segments, $treeMarker + 2));
        }
    } elseif ($host === 'bitbucket.org' && count($segments) >= 4 && $segments[2] === 'src') {
        $branch = $segments[3];
        $projectSegments = array_slice($segments, 0, 2);
    } elseif ($host === 'codeberg.org' && count($segments) >= 5 && $segments[2] === 'src' && $segments[3] === 'branch') {
        $branch = implode('/', array_slice($segments, 4));
        $projectSegments = array_slice($segments, 0, 2);
    }
    if (count($projectSegments) < 2) return null;
    $projectSegments[count($projectSegments) - 1] = preg_replace('/\.git$/i', '', $projectSegments[count($projectSegments) - 1]);
    foreach ($projectSegments as $segment) {
        if ($segment === '' || $segment === '.' || $segment === '..' || !preg_match('/^[A-Za-z0-9_.-]+$/', $segment)) return null;
    }
    $project = implode('/', $projectSegments);
    if ($host === 'github.com') {
        $meta = fetchRepositoryMetadata('https://api.github.com/repos/' . $project);
        $defaultBranch = (string)($meta['default_branch'] ?? '');
        if ($branch === '') $branch = $defaultBranch;
        $archive = 'https://github.com/' . $project . '/archive/refs/heads/' . encodeArchivePath($branch) . '.zip';
    } elseif ($host === 'gitlab.com') {
        $meta = fetchRepositoryMetadata('https://gitlab.com/api/v4/projects/' . rawurlencode($project));
        if ($branch === '') $branch = (string)($meta['default_branch'] ?? '');
        $repoName = (string)end($projectSegments);
        $archive = 'https://gitlab.com/' . $project . '/-/archive/' . encodeArchivePath($branch) . '/' . rawurlencode($repoName) . '-' . encodeArchivePath($branch) . '.zip';
    } elseif ($host === 'bitbucket.org') {
        $meta = fetchRepositoryMetadata('https://api.bitbucket.org/2.0/repositories/' . $project);
        if ($branch === '') $branch = (string)($meta['mainbranch']['name'] ?? '');
        $archive = 'https://bitbucket.org/' . $project . '/get/' . encodeArchivePath($branch) . '.zip';
    } else {
        $meta = fetchRepositoryMetadata('https://codeberg.org/api/v1/repos/' . $project);
        if ($branch === '') $branch = (string)($meta['default_branch'] ?? '');
        $archive = 'https://codeberg.org/' . $project . '/archive/' . encodeArchivePath($branch) . '.zip';
    }
    if ($branch === '' || strlen($branch) > 255) throw new RuntimeException('Deponun varsayılan dalı belirlenemedi. Depo adresine dal bağlantısı ekleyerek yeniden deneyin.');
    validatePublicArchiveUrl($archive);
    return ['url' => $archive, 'branch' => $branch, 'repository' => $host . '/' . $project];
}


function checkArchiveSourceBeforeDownload(string $url): array {
    // GitHub'ın iki yaygın dal arşivi adres biçimini sırayla dene.
    $candidates = [$url];
    $parts = parse_url($url);
    if (is_array($parts) && strtolower((string)($parts['host'] ?? '')) === 'github.com') {
        $path = (string)($parts['path'] ?? '');
        if (preg_match('~^/([^/]+)/([^/]+)/archive/(?:refs/heads/)?(.+)\\.zip$~', $path, $match)) {
            $owner = $match[1];
            $repo = $match[2];
            $branch = $match[3];
            $legacy = 'https://github.com/' . $owner . '/' . $repo . '/archive/' . $branch . '.zip';
            $modern = 'https://github.com/' . $owner . '/' . $repo . '/archive/refs/heads/' . $branch . '.zip';
            $candidates = array_values(array_unique([$url, $legacy, $modern]));
        }
    }
    $lastError = null;
    foreach ($candidates as $candidate) {
        try {
            return checkSingleArchiveSourceBeforeDownload($candidate);
        } catch (Throwable $error) {
            $lastError = $error;
        }
    }
    throw $lastError ?? new RuntimeException('ZIP bağlantısı doğrulanamadı.');
}


function checkSingleArchiveSourceBeforeDownload(string $url): array {
    // HEAD yalnızca dosya boyutu gibi metadata içindir; asıl erişilebilirlik gerçek GET ile sınanır.
    $head = curl_init($url);
    curl_setopt_array($head, [
        CURLOPT_NOBODY => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_CONNECTTIMEOUT => 20,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',
        CURLOPT_HTTPHEADER => ['Accept: application/zip, application/octet-stream, */*'],
    ]);
    curl_exec($head);
    $headHttp = (int)curl_getinfo($head, CURLINFO_HTTP_CODE);
    $headLength = (int)curl_getinfo($head, CURLINFO_CONTENT_LENGTH_DOWNLOAD);
    curl_close($head);


    if ($headLength > MAX_ARCHIVE_BYTES) {
        throw new RuntimeException('Paket kaynağının bildirdiği boyut izin verilen sınırı aşıyor (' . $headLength . ' bayt).');
    }


    // Range desteklenmese ve sunucu HTTP 200 dönse bile yalnızca ilk gövde parçası alınır.
    $received = 0;
    $firstBytes = '';
    $get = curl_init($url);
    curl_setopt_array($get, [
        CURLOPT_RETURNTRANSFER => false,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_CONNECTTIMEOUT => 20,
        CURLOPT_TIMEOUT => 45,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',
        CURLOPT_HTTPHEADER => ['Accept: application/zip, application/octet-stream, */*'],
        CURLOPT_WRITEFUNCTION => static function ($curl, string $chunk) use (&$received, &$firstBytes): int {
            if (strlen($firstBytes) < 4) $firstBytes .= substr($chunk, 0, 4 - strlen($firstBytes));
            $received += strlen($chunk);
            return 0; // Bir parça alındıktan sonra aktarımı kasıtlı olarak kes.
        },
    ]);
    $getResult = curl_exec($get);
    $getHttp = (int)curl_getinfo($get, CURLINFO_HTTP_CODE);
    $getError = curl_error($get);
    $getErrno = curl_errno($get);
    $getLength = (int)curl_getinfo($get, CURLINFO_CONTENT_LENGTH_DOWNLOAD);
    $effectiveUrl = (string)curl_getinfo($get, CURLINFO_EFFECTIVE_URL);
    $primaryIp = (string)curl_getinfo($get, CURLINFO_PRIMARY_IP);
    curl_close($get);
    if ($effectiveUrl !== '') validatePublicArchiveUrl($effectiveUrl);
    if ($primaryIp !== '' && !filter_var($primaryIp, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
        throw new RuntimeException('Paket bağlantısı özel veya ayrılmış bir IP adresine yönlendirildi.');
    }


    $length = $headLength > 0 ? $headLength : $getLength;
    if ($length > MAX_ARCHIVE_BYTES) {
        throw new RuntimeException('Paket kaynağının bildirdiği boyut izin verilen sınırı aşıyor (' . $length . ' bayt).');
    }
    // CURLOPT_WRITEFUNCTION aktarımı ilk parçada bilerek durdurduğu için CURLE_WRITE_ERROR beklenir.
    $probeStoppedEarly = $getErrno === CURLE_WRITE_ERROR && $received > 0;
    $probeOk = ($getHttp === 200 || $getHttp === 206) && $received > 0
        && ($getResult === true || $probeStoppedEarly);
    if ($probeOk && !in_array(substr($firstBytes, 0, 4), ["PK\x03\x04", "PK\x05\x06", "PK\x07\x08"], true)) {
        throw new RuntimeException('Bağlantı ZIP dosyası vermiyor; indirme sayfası veya HTML içerik döndü. Doğrudan dosya bağlantısı gerekiyor.');
    }
    if (!$probeOk) {
        if ($getHttp === 404) {
            throw new RuntimeException('Sunucu HTTP 404 yanıtı verdi: ZIP dosyası bu adreste bulunamadı. Bağlantının tamamını, depo adını ve dal adını kontrol edin. GitHub arşivlerinde /archive/main.zip veya /archive/refs/heads/main.zip biçimini deneyin.');
        }
        if ($getHttp === 403 || $getHttp === 401) {
            throw new RuntimeException('Sunucu HTTP ' . $getHttp . ' yanıtı verdi: Paket herkese açık olmayabilir, erişim kısıtlanmış olabilir veya indirme isteği sınırlandırılmış olabilir.');
        }
        if ($getHttp >= 500) {
            throw new RuntimeException('Paket sağlayıcısı geçici bir sunucu hatası verdi (HTTP ' . $getHttp . '). Bir süre sonra yeniden deneyin.');
        }
        if ($getHttp === 0) {
            throw new RuntimeException('Paket sunucusuna ulaşılamadı. İnternet bağlantısını, HTTPS erişimini ve alan adının durumunu kontrol edin.');
        }
        throw new RuntimeException('Sunucu ZIP içeriğini doğrulayamadı (HTTP ' . $getHttp . ', alınan veri ' . $received . ' bayt). Bağlantı doğrudan indirilebilir bir ZIP dosyasına yönelmeli ve dosya boş olmamalıdır.');
    }
    return ['http' => $getHttp, 'length' => $length, 'probe_bytes' => $received];
}


function validatePublicArchiveUrl(string $url): array {
    if (strlen($url) > 2048) throw new RuntimeException('Bağlantı 2048 karakterden uzun olamaz.');
    $parts = parse_url($url);
    if (!is_array($parts) || strtolower((string)($parts['scheme'] ?? '')) !== 'https'
        || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])) {
        throw new RuntimeException('Yalnızca kullanıcı bilgisi içermeyen HTTPS bağlantıları kabul edilir.');
    }
    $host = strtolower(rtrim((string)$parts['host'], '.'));
    if ($host === 'localhost' || str_ends_with($host, '.localhost') || str_ends_with($host, '.local')) {
        throw new RuntimeException('Yerel ağ ve localhost bağlantıları kabul edilmez.');
    }
    if (filter_var($host, FILTER_VALIDATE_IP)) {
        if (!filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            throw new RuntimeException('Özel veya ayrılmış IP adreslerine bağlantı kurulamaz.');
        }
    } else {
        $records = @dns_get_record($host, DNS_A | DNS_AAAA);
        if (!is_array($records) || !$records) throw new RuntimeException('Bağlantı alan adının DNS kaydı çözümlenemedi.');
        foreach ($records as $record) {
            $ip = (string)($record['ip'] ?? $record['ipv6'] ?? '');
            if ($ip !== '' && !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                throw new RuntimeException('Bağlantı özel veya ayrılmış bir IP adresine yöneliyor.');
            }
        }
    }
    return ['host' => $host];
}


function verifyZipEntryCrc(ZipArchive $zip, int $index): bool {
    $stat = $zip->statIndex($index);
    if (!is_array($stat) || !isset($stat['size'], $stat['crc'])) return false;
    $name = $stat['name'] ?? '';
    if (!is_string($name) || $name === '' || str_ends_with($name, '/')) return true;
    $input = $zip->getStream($name);
    if (!$input) return false;
    $ctx = hash_init('crc32b');
    $size = 0;
    while (!feof($input)) {
        $chunk = fread($input, 1024 * 1024);
        if ($chunk === false) { fclose($input); return false; }
        $size += strlen($chunk);
        if ($chunk !== '') hash_update($ctx, $chunk);
    }
    fclose($input);
    $crc = strtolower(hash_final($ctx));
    return $size === (int)$stat['size'] && hash_equals(str_pad(strtolower(dechex((int)$stat['crc'])), 8, '0', STR_PAD_LEFT), $crc);
}


function detectPartialInstallations(): array {
    $root = rtrim(TARGET_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    $markers = [
        'Drupal' => ['composer.json','web/core/install.php','web/core/lib/Drupal.php'],
        'WordPress' => ['wp-load.php','wp-settings.php','wp-includes/version.php'],
        'Joomla' => ['administrator/index.php','includes/defines.php','installation/index.php'],
        'ProcessWire' => ['.rbarut33-new-index.php','wire/core/ProcessWire.php','install.php'],
        'Grav' => ['.rbarut33-new-index.php','system/defines.php','system/src/Grav/Common/Grav.php','user/config/system.yaml'],
        'Moodle' => ['.rbarut33-new-index.php','version.php','admin/index.php','config-dist.php'],
        'OpenCart' => ['.rbarut33-new-index.php','system/framework.php','install/index.php'],
        'phpBB' => ['.rbarut33-new-index.php','common.php','includes/functions.php'],
        'PrestaShop' => ['.rbarut33-new-index.php','config/defines.inc.php','classes/PrestaShopAutoload.php'],
        'SMF' => ['.rbarut33-new-index.php','SSI.php','Sources/Load.php'],
        'Concrete CMS' => ['.rbarut33-new-index.php','concrete/dispatcher.php','application/bootstrap/start.php'],
        'MyBB' => ['.rbarut33-new-index.php','global.php','inc/class_core.php'],
        'AbanteCart' => ['.rbarut33-new-index.php','core/init.php','install/index.php'],
        'Piwigo' => ['.rbarut33-new-index.php','admin.php','include/config_default.inc.php'],
    ];
    $found = [];
    foreach ($markers as $platform => $files) {
        $present = [];
        foreach ($files as $file) {
            if (is_file($root . str_replace('/', DIRECTORY_SEPARATOR, $file))) $present[] = $file;
        }
        if ($present) $found[$platform] = ['count' => count($present), 'files' => $present];
    }
    return $found;
}


function rbForeignItems(): array {
    $items=[];$self=basename(RBAK_SELF);
    foreach(scandir(TARGET_DIR)?:[] as $item){
        if($item==='.'||$item==='..'||$item===$self)continue;
        if(str_starts_with($item,'.rbarut33-'))continue;
        if($item==='index.html'&&is_file(TARGET_DIR.DIRECTORY_SEPARATOR.$item)){$__ic=(string)@file_get_contents(TARGET_DIR.DIRECTORY_SEPARATOR.$item);if(str_contains($__ic,$self)||str_contains($__ic,'rbarut33-gecici'))continue;}
        $items[]=$item;
    }
    sort($items);return $items;
}
function rbForeignMessage(array $items): string {
    $shown=implode(', ',array_slice($items,0,8)).(count($items)>8?' ve '.(count($items)-8).' öğe daha':'');
    return '⚠️ Yayın dizininde kurulum dosyası dışında '.count($items).' öğe var: '.$shown.'. Kalıntı dosyalar yeni kurulumla birbirini tetikleyip bozabilir; kurulumdan önce tamamı silinmeli.';
}


function detectInstalledPlatforms(): array {
    $root = rtrim(TARGET_DIR, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    $markers = [
        'Drupal' => is_file($root . 'web' . DIRECTORY_SEPARATOR . 'core' . DIRECTORY_SEPARATOR . 'install.php'),
        'WordPress' => is_file($root . 'wp-includes' . DIRECTORY_SEPARATOR . 'version.php') || is_file($root . 'wp-config.php'),
        'Joomla' => is_file($root . 'administrator' . DIRECTORY_SEPARATOR . 'manifests' . DIRECTORY_SEPARATOR . 'files' . DIRECTORY_SEPARATOR . 'joomla.xml') || is_file($root . 'installation' . DIRECTORY_SEPARATOR . 'index.php') && is_file($root . 'libraries' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'Version.php'),
        'ProcessWire' => is_file($root . 'wire' . DIRECTORY_SEPARATOR . 'core' . DIRECTORY_SEPARATOR . 'ProcessWire.php'),
        'Grav' => is_file($root . 'system' . DIRECTORY_SEPARATOR . 'defines.php') || is_file($root . 'system' . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'Grav.php') || is_file($root . 'user' . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'system.yaml'),
        'Moodle' => is_file($root . 'lib' . DIRECTORY_SEPARATOR . 'moodlelib.php'),
        'OpenCart' => is_file($root . 'system' . DIRECTORY_SEPARATOR . 'framework.php'),
        'phpBB' => is_file($root . 'phpbb' . DIRECTORY_SEPARATOR . 'class_loader.php') || is_file($root . 'includes' . DIRECTORY_SEPARATOR . 'functions.php'),
        'PrestaShop' => is_file($root . 'config' . DIRECTORY_SEPARATOR . 'defines.inc.php') || is_file($root . 'classes' . DIRECTORY_SEPARATOR . 'PrestaShopAutoload.php'),
        'SMF' => is_file($root . 'SSI.php') && is_file($root . 'Sources' . DIRECTORY_SEPARATOR . 'Load.php'),
        'Concrete CMS' => is_file($root . 'concrete' . DIRECTORY_SEPARATOR . 'dispatcher.php'),
        'MyBB' => is_file($root . 'global.php') && is_file($root . 'inc' . DIRECTORY_SEPARATOR . 'class_core.php'),
        'AbanteCart' => is_file($root . 'core' . DIRECTORY_SEPARATOR . 'init.php'),
        'Piwigo' => is_file($root . 'admin.php') && is_file($root . 'include' . DIRECTORY_SEPARATOR . 'config_default.inc.php'),
    ];
    if (is_file($root . '.rbarut33-custom.php')) $markers = ['Custom' => true] + $markers;
return array_keys(array_filter($markers));
}
$installerDirectory = __DIR__;
$targetDirectory = (basename($installerDirectory) === 'web' && is_file($installerDirectory . DIRECTORY_SEPARATOR . 'index.php'))
    ? dirname($installerDirectory)
    : $installerDirectory;


define('TARGET_DIR', $targetDirectory);
const MAX_ARCHIVE_BYTES = 1024 * 1024 * 1024; // 1 GiB safety limit


$requestMethod = strtoupper((string)($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if ($requestMethod === 'POST') {
    $postedSessionId = (string)($_POST['rbarut33_sid'] ?? '');
    if ($postedSessionId === '' || !preg_match('/^[A-Za-z0-9,-]{16,128}$/', $postedSessionId)) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        exit("Kurulum oturumu doğrulanamadı. Sayfayı yenileyip yeniden deneyin.\\n");
    }
    session_id($postedSessionId);
}
// Kurulum oturumu PHP tarafında tutulur; tarayıcı çerezi oluşturulmaz veya okunmaz.
@ini_set('session.use_cookies', '0');
@ini_set('session.use_only_cookies', '0');
@ini_set('session.use_trans_sid', '0');
session_start();


function respond(string $message, int $status = 200): void {
    if (!headers_sent()) { http_response_code($status); header('Content-Type: text/plain; charset=utf-8'); }
    echo $message . "\n";
    exit;
}






if ($requestMethod === 'POST' && (string)($_POST['action'] ?? '') === 'rbak_server_check') {
    header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store');
    try {
    $S=[]; $add=static function(string $t,string $n,$v,string $s) use (&$S): void { $S[$t][]=['name'=>$n,'value'=>is_bool($v)?($v?'Evet':'Hayır'):(string)($v??''),'status'=>$s]; };
    $on=static fn(bool $b): string => $b?'Etkin':'Devre Dışı';
    $disabled=array_filter(array_map('trim',explode(',',(string)ini_get('disable_functions'))));
    $disabledClasses=array_filter(array_map('trim',explode(',',(string)ini_get('disable_classes'))));
    $add('PHP','PHP versiyonu',PHP_VERSION,'Etkin');
    $add('PHP','Çalışma şekli (SAPI)',PHP_SAPI,'Etkin');
    $add('PHP','İşletim sistemi',PHP_OS_FAMILY.(function_exists('php_uname')?' / '.php_uname('s').' '.php_uname('r'):''),'Etkin');
    $add('PHP','Mimari',(PHP_INT_SIZE*8).' bit','Etkin');
    $add('PHP','Sunucu yazılımı',(string)($_SERVER['SERVER_SOFTWARE']??'bilinmiyor'),'Etkin');
    $add('PHP','Protokol',(string)($_SERVER['SERVER_PROTOCOL']??''),'Etkin');
    $add('PHP','HTTPS',!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off',$on(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off'));
    $add('PHP','php.ini dosyası',(string)((function_exists('php_ini_loaded_file')?php_ini_loaded_file():false)?:'yok'),(function_exists('php_ini_loaded_file')&&php_ini_loaded_file())?'Etkin':'Desteklenmiyor');
    $add('PHP','Ek ini dosyaları',(string)((function_exists('php_ini_scanned_files')?php_ini_scanned_files():false)?:'yok'),(function_exists('php_ini_scanned_files')&&php_ini_scanned_files())?'Etkin':'Desteklenmiyor');
    $loaded=function_exists('get_loaded_extensions')?get_loaded_extensions():[]; sort($loaded,SORT_STRING|SORT_FLAG_CASE);
    $known=['apcu','bcmath','bz2','calendar','ctype','curl','date','dom','exif','ffi','fileinfo','filter','ftp','gd','gettext','gmp','hash','iconv','imagick','imap','intl','json','ldap','mbstring','memcached','mysqli','mysqlnd','openssl','pcntl','pcre','pdo','pdo_mysql','pdo_pgsql','pdo_sqlite','pgsql','phar','posix','redis','session','shmop','simplexml','soap','sockets','sodium','sqlite3','sysvmsg','sysvsem','sysvshm','tidy','tokenizer','xml','xmlreader','xmlwriter','xsl','zip','zlib','Zend OPcache'];
    foreach($loaded as $e){ $v=phpversion($e); $add('PHP eklentileri',$e,$v?:'yüklü','Etkin'); }
    foreach($known as $e){ if(!in_array($e,$loaded,true)&&!extension_loaded($e)) $add('PHP eklentileri',$e,'yüklü değil','Desteklenmiyor'); }
    $funcs=['exec','shell_exec','system','passthru','proc_open','popen','proc_close','curl_init','curl_exec','file_get_contents','file_put_contents','fopen','fwrite','mkdir','rmdir','rename','copy','unlink','chmod','chown','symlink','link','readlink','mail','fsockopen','stream_socket_client','stream_socket_server','dns_get_record','gethostbyname','imagecreate','imagewebp','zip_open','gzopen','hash','password_hash','openssl_encrypt','random_bytes','session_start','set_time_limit','ini_set','putenv','getenv','dl','apache_get_modules','posix_getuid','pcntl_fork','sodium_crypto_secretbox','mb_strlen','iconv','simplexml_load_file','dom_import_simplexml','ftp_connect','ssh2_connect','imap_open','ldap_connect','redis_connect'];
    foreach($funcs as $f){ $dis=in_array($f,$disabled,true); $ex=function_exists($f); $add('Fonksiyonlar',$f,$dis?'disable_functions içinde':($ex?'kullanılabilir':'tanımlı değil'),$dis?'Devre Dışı':($ex?'Etkin':'Desteklenmiyor')); }
    foreach(['ZipArchive','Phar','PDO','SQLite3','Imagick','DOMDocument','SimpleXMLElement','ReflectionClass','IntlDateFormatter','NumberFormatter','Redis','Memcached','FFI','WeakMap','Fiber','CurlHandle','GdImage'] as $c){ $dis=in_array(strtolower($c),array_map('strtolower',$disabledClasses),true); $ex=class_exists($c,false); $add('Sınıflar',$c,$dis?'disable_classes içinde':($ex?'var':'yok'),$dis?'Devre Dışı':($ex?'Etkin':'Desteklenmiyor')); }
    $testDir=static function(string $label,string $p) use ($add): void {
        $add('Dosya ve dizin izinleri',$label.' yolu',$p,file_exists($p)?'Etkin':'Desteklenmiyor');
        $add('Dosya ve dizin izinleri',$label.' okuma',is_readable($p),is_readable($p)?'Etkin':'Kısıtlı');
        $add('Dosya ve dizin izinleri',$label.' yazma',is_writable($p),is_writable($p)?'Etkin':'Kısıtlı');
        $add('Dosya ve dizin izinleri',$label.' çalıştırma',is_executable($p),is_executable($p)?'Etkin':'Kısıtlı');
        $add('Dosya ve dizin izinleri',$label.' izin numarası',file_exists($p)?substr(sprintf('%o',fileperms($p)),-4):'yok',file_exists($p)?'Etkin':'Desteklenmiyor');
        $ok=false; $tmp=rtrim($p,DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR.'.rbak-test-'.bin2hex(random_bytes(4));
        if(is_dir($p)&&@file_put_contents($tmp,'rbak')===4){ $ok=@file_get_contents($tmp)==='rbak'; @unlink($tmp); }
        $add('Dosya ve dizin izinleri',$label.' dosya oluşturma testi',$ok?'oluşturuldu, okundu, silindi':'başarısız',$ok?'Etkin':'Kısıtlı');
    };
    $testDir('Yayın dizini',TARGET_DIR); $testDir('Geçici dizin',sys_get_temp_dir());
    $add('Dosya ve dizin izinleri','Bu dosya yolu',RBAK_SELF,'Etkin');
    $add('Dosya ve dizin izinleri','Bu dosya yazma',is_writable(RBAK_SELF),is_writable(RBAK_SELF)?'Etkin':'Kısıtlı');
    $add('Dosya ve dizin izinleri','Bu dosya izin numarası',substr(sprintf('%o',fileperms(RBAK_SELF)),-4),'Etkin');
    $fmt=static function($b): string { if($b===false||$b===null)return 'bilinmiyor'; $u=['B','KB','MB','GB','TB'];$i=0;while($b>=1024&&$i<4){$b/=1024;$i++;}return round($b,2).' '.$u[$i]; };
    foreach(['memory_limit','upload_max_filesize','post_max_size','max_execution_time','max_input_time','max_input_vars','max_file_uploads','default_socket_timeout'] as $k) $add('Kaynak sınırları',$k,(string)ini_get($k),'Etkin');
    $add('Kaynak sınırları','Boş disk alanı',$fmt(function_exists('disk_free_space')?@disk_free_space(TARGET_DIR):false),'Etkin');
    $add('Kaynak sınırları','Toplam disk alanı',$fmt(function_exists('disk_total_space')?@disk_total_space(TARGET_DIR):false),'Etkin');
    $add('Kaynak sınırları','Şu anki bellek kullanımı',$fmt(function_exists('memory_get_usage')?memory_get_usage(true):false),'Etkin');
    $add('Kaynak sınırları','Tepe bellek kullanımı',$fmt(function_exists('memory_get_peak_usage')?memory_get_peak_usage(true):false),'Etkin');
    $curlV=function_exists('curl_version')?curl_version():null;
    $add('Bağlantılar','cURL',$curlV?$curlV['version']:'yok',$curlV?'Etkin':'Desteklenmiyor');
    $add('Bağlantılar','cURL SSL',$curlV?($curlV['ssl_version']??''):'yok',$curlV?'Etkin':'Desteklenmiyor');
    $add('Bağlantılar','OpenSSL',defined('OPENSSL_VERSION_TEXT')?OPENSSL_VERSION_TEXT:'yok',defined('OPENSSL_VERSION_TEXT')?'Etkin':'Desteklenmiyor');
    $add('Bağlantılar','allow_url_fopen',(bool)ini_get('allow_url_fopen'),$on((bool)ini_get('allow_url_fopen')));
    $add('Bağlantılar','allow_url_include',(bool)ini_get('allow_url_include'),$on((bool)ini_get('allow_url_include')));
    $ip=function_exists('gethostbyname')?@gethostbyname('raw.githubusercontent.com'):false; $dns=$ip&&$ip!=='raw.githubusercontent.com';
    $add('Bağlantılar','DNS çözümleme testi',$dns?$ip:'başarısız',$dns?'Etkin':'Kısıtlı');
    $errno=0;$errstr='';$sock=function_exists('stream_socket_client')?@stream_socket_client('ssl://raw.githubusercontent.com:443',$errno,$errstr,2):false;
    $add('Bağlantılar','Dış HTTPS bağlantı testi',$sock?'bağlanıldı':($errstr?:'başarısız'),$sock?'Etkin':'Kısıtlı'); if($sock)fclose($sock);
    $httpOk=false;$httpInfo='yapılamadı';
    if(function_exists('curl_init')){ $ch=curl_init('https://raw.githubusercontent.com/rbarut33/RBarut33AK/main/README.md'); curl_setopt_array($ch,[CURLOPT_NOBODY=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>2,CURLOPT_TIMEOUT=>3,CURLOPT_USERAGENT=>'RBarut33AK']); curl_exec($ch); $code=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE); $httpOk=$code>=200&&$code<400; $httpInfo='HTTP '.$code; curl_close($ch); }
    $add('Bağlantılar','Uzak dosya indirme testi (GitHub)',$httpInfo,$httpOk?'Etkin':'Kısıtlı');
    $drivers=class_exists('PDO')?PDO::getAvailableDrivers():[];
    $add('Veritabanı','PDO sürücüleri',$drivers?implode(', ',$drivers):'yok',$drivers?'Etkin':'Desteklenmiyor');
    $add('Veritabanı','MySQLi',function_exists('mysqli_get_client_info')?mysqli_get_client_info():'yok',function_exists('mysqli_get_client_info')?'Etkin':'Desteklenmiyor');
    $add('Veritabanı','SQLite3',class_exists('SQLite3')?SQLite3::version()['versionString']:'yok',class_exists('SQLite3')?'Etkin':'Desteklenmiyor');
    $add('Veritabanı','PostgreSQL (pgsql)',extension_loaded('pgsql')?'yüklü':'yok',extension_loaded('pgsql')?'Etkin':'Desteklenmiyor');
    $errno=0;$errstr='';$db=function_exists('fsockopen')?@fsockopen('127.0.0.1',3306,$errno,$errstr,1):false; $dbInfo='3306 portuna ulaşılamadı'; $dbOk=false;
    if($db){ stream_set_timeout($db,2); $hand=@fread($db,128); fclose($db); $dbOk=true; $dbInfo='MySQL/MariaDB cevap verdi'; if(is_string($hand)&&preg_match('/(\d+\.\d+\.\d+[^\x00]*)/',$hand,$m))$dbInfo.=': '.trim($m[1]); }
    $add('Veritabanı','Yerel MySQL/MariaDB sunucusu',$dbInfo,$dbOk?'Etkin':'Kısıtlı');
    $errno=0;$errstr='';$pg=function_exists('fsockopen')?@fsockopen('127.0.0.1',5432,$errno,$errstr,1):false; $add('Veritabanı','Yerel PostgreSQL sunucusu',$pg?'5432 portu açık':'5432 portuna ulaşılamadı',$pg?'Etkin':'Kısıtlı'); if($pg)fclose($pg);
    $add('Veritabanı','Bağlantı durumu','Kullanıcı adı ve şifre olmadan giriş denenmez, sadece sunucu varlığı kontrol edilir','Kısıtlı');
    foreach(['open_basedir','disable_functions','disable_classes','expose_php','display_errors','display_startup_errors','log_errors','file_uploads','session.cookie_httponly','session.cookie_secure','session.cookie_samesite','session.use_strict_mode','upload_tmp_dir','sys_temp_dir','error_reporting'] as $k){ $v=(string)ini_get($k); $add('Güvenlik ve erişim',$k,$v===''?'boş':$v,$v===''?'Devre Dışı':'Etkin'); }
    if(function_exists('apache_get_modules')){ foreach(apache_get_modules() as $m)$add('Apache modülleri',$m,'yüklü','Etkin'); }
    else $add('Apache modülleri','Modül listesi','Bu çalışma şeklinde alınamıyor','Desteklenmiyor');
    $all=function_exists('ini_get_all')?(ini_get_all(null,false)?:[]):[]; ksort($all);
    foreach($all as $k=>$v){ $v=(string)$v; $add('Tüm php.ini ayarları',$k,$v===''?'boş':$v,$v===''?'Devre Dışı':'Etkin'); }
    $sections=[]; foreach($S as $t=>$items)$sections[]=['title'=>$t,'items'=>$items];
    echo json_encode(['ok'=>true,'sections'=>$sections],JSON_UNESCAPED_UNICODE);
    } catch (Throwable $e) { http_response_code(500); echo json_encode(['ok'=>false,'message'=>get_class($e).': '.$e->getMessage().' | satir: '.$e->getLine()],JSON_UNESCAPED_UNICODE); }
    exit;
}
if ($requestMethod === 'POST' && in_array((string)($_POST['action'] ?? ''), ['rbak_self_update_check','rbak_self_update'], true)) {
    $rbakJson = static function (array $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    };
    $rbakFetch = static function (): ?string {
        $url = 'https://docs.google.com/document/d/1TCX63j892nvpv7dscMF-BwT4ufsfztd-qlRdGEvplFY/export?format=txt&t=' . time();
        $body = null;
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>true,CURLOPT_MAXREDIRS=>3,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>30,CURLOPT_USERAGENT=>'RBarut33AK']);
            $body = curl_exec($ch);
            $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
            curl_close($ch);
            if ($code !== 200 || !is_string($body)) $body = null;
        }
        if ($body === null) {
            $ctx = stream_context_create(['http'=>['timeout'=>30,'header'=>"User-Agent: RBarut33AK\r\n"],'ssl'=>['verify_peer'=>true,'verify_peer_name'=>true]]);
            $body = @file_get_contents($url, false, $ctx);
        }
    if (is_string($body)) { $body = preg_replace('/^(\xEF\xBB\xBF)+/', '', $body); $body = preg_replace('/declare\s*\(\s*strict_types\s*=\s*1\s*\)\s*;/', '', $body, 1); }
        if (!is_string($body) || strlen($body) < 1000 || strlen($body) > 2097152) return null;
        return $body;
    };
    $rbakRemote = $rbakFetch();
    if ($rbakRemote === null) $rbakJson(['ok'=>false,'message'=>'Depodaki dosyaya ulaşılamadı.'], 502);
    if (!preg_match('/RBarut33AK Dosya No:\s*(\d+)/', $rbakRemote, $rbakM)) $rbakJson(['ok'=>false,'message'=>'Depodaki dosyada versiyon numarası bulunamadı.'], 502);
    $rbakLatest = (int)$rbakM[1];
    if ((string)$_POST['action'] === 'rbak_self_update_check') {
        $rbakJson(['ok'=>true,'current'=>RBAK_FILE_NO,'latest'=>$rbakLatest,'update'=>$rbakLatest > RBAK_FILE_NO]);
    }
    if ($rbakLatest < RBAK_FILE_NO) $rbakJson(['ok'=>false,'message'=>'Depodaki versiyon daha eski, kurulmadı.']);
    if (!str_starts_with(ltrim($rbakRemote), '<?php')) $rbakJson(['ok'=>false,'message'=>'Depodaki dosya PHP dosyası değil.'], 502);
    if (preg_match("/hash_equals\('([a-f0-9]{64})'/", $rbakRemote, $rbakH) && preg_match('/\$__k=\s*(.*?)\$__d=/s', $rbakRemote, $rbakP)) {
        preg_match_all("/'([^']*)'/", $rbakP[1], $rbakChunks);
        $rbakDecoded = base64_decode(strrev(implode('', $rbakChunks[1])), true);
        if ($rbakDecoded === false || !hash_equals($rbakH[1], hash('sha256', $rbakDecoded))) $rbakJson(['ok'=>false,'message'=>'Depodaki dosyanın bütünlük kontrolü başarısız.'], 502);
        $rbakInner = @gzuncompress($rbakDecoded);
        if ($rbakInner === false || !str_contains($rbakInner, 'RBarut33AK')) $rbakJson(['ok'=>false,'message'=>'Depodaki dosya bozuk.'], 502);
    } elseif (!str_contains($rbakRemote, 'RBAK_SELF')) {
        $rbakJson(['ok'=>false,'message'=>'Depodaki dosya tanınmadı.'], 502);
    }
    if (function_exists('token_get_all')) {
        try { token_get_all($rbakRemote, TOKEN_PARSE); }
        catch (Throwable $rbakE) { $rbakJson(['ok'=>false,'message'=>'Güncelleme yapılmadı, sayfadaki kodda sözdizimi hatası var, satır ' . $rbakE->getLine() . ': ' . $rbakE->getMessage()], 502); }
    }
    $rbakSelf = RBAK_SELF;
    if (!is_file($rbakSelf) || !is_writable(dirname($rbakSelf))) $rbakJson(['ok'=>false,'message'=>'Dosyanın bulunduğu dizine yazılamıyor.'], 500);
    /* Deneme calistirmasi: yeni dosya 500 veya olumcul hata veriyorsa mevcut dosyaya dokunulmaz. */
    $rbakName = 'rbak-test-' . bin2hex(random_bytes(12)) . '.php';
    $rbakTest = dirname($rbakSelf) . DIRECTORY_SEPARATOR . $rbakName;
    if (@file_put_contents($rbakTest, $rbakRemote, LOCK_EX) !== strlen($rbakRemote)) { @unlink($rbakTest); $rbakJson(['ok'=>false,'message'=>'Güncelleme yapılmadı, deneme dosyası yazılamadı.'], 500); }
    @chmod($rbakTest, 0644);
    $rbakHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    $rbakUrl = ($rbakHttps ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost') . rtrim(str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/'))), '/') . '/' . $rbakName;
    $rbakCode = 0; $rbakPage = '';
    if (function_exists('curl_init')) {
        $ch = curl_init($rbakUrl);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>20]);
        $rbakPage = (string)curl_exec($ch);
        $rbakCode = curl_errno($ch) ? 0 : (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
    } else {
        $rbakPage = (string)@file_get_contents($rbakUrl, false, stream_context_create(['http'=>['timeout'=>20,'ignore_errors'=>true]]));
        if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\b/', $http_response_header[0], $rbakS)) $rbakCode = (int)$rbakS[1];
    }
    @unlink($rbakTest);
    if ($rbakCode >= 500 || ($rbakCode === 200 && !str_contains($rbakPage, '</html>'))) $rbakJson(['ok'=>false,'message'=>'Güncelleme yapılmadı, yeni dosya deneme çalıştırmasında hata verdi (HTTP ' . $rbakCode . '). Mevcut dosya korundu.'], 502);
    /* Sunucu kendine baglanamiyorsa deneme yapilamaz; onay ile devam edilir. */
    if ($rbakCode !== 200 && ($_POST['rbak_force'] ?? '') !== '1') $rbakJson(['ok'=>false,'untested'=>true,'message'=>'Yeni dosya deneme çalıştırmasından geçirilemedi (HTTP ' . $rbakCode . ').'], 200);
    $rbakTmp = dirname($rbakSelf) . DIRECTORY_SEPARATOR . '.rbak-update-' . bin2hex(random_bytes(6)) . '.tmp';
    if (@file_put_contents($rbakTmp, $rbakRemote, LOCK_EX) !== strlen($rbakRemote)) { @unlink($rbakTmp); $rbakJson(['ok'=>false,'message'=>'Güncelleme dosyası yazılamadı.'], 500); }
    @chmod($rbakTmp, 0644);
    if (!@rename($rbakTmp, $rbakSelf)) {
        $rbakOk = @file_put_contents($rbakSelf, $rbakRemote, LOCK_EX) === strlen($rbakRemote);
        @unlink($rbakTmp);
        if (!$rbakOk) $rbakJson(['ok'=>false,'message'=>'Dosya güncellenemedi.'], 500);
    }
    $rbakJson(['ok'=>true,'current'=>RBAK_FILE_NO,'latest'=>$rbakLatest,'message'=>'Güncellendi.']);
}


function progress(string $stage, int $percent, string $detail = ''): void {
    $line = $stage . ':' . max(0, min(100, $percent)) . ':' . $detail . "\n";
    echo $line;
    @ob_flush();
    flush();
}


function removeTree(string $path): void {
    if (is_link($path) || is_file($path)) {
        @unlink($path);
        return;
    }
    if (!is_dir($path)) return;
    foreach (scandir($path) ?: [] as $item) {
        if ($item === '.' || $item === '..') continue;
        removeTree($path . DIRECTORY_SEPARATOR . $item);
    }
    @rmdir($path);
}


function failInstall(string $message, string $archive = '', bool $removeTarget = false): void {
    if ($archive !== '' && is_file($archive)) @unlink($archive);
    if ($removeTarget) { /* Kök dizindeki mevcut dosyalar korunur; başarısız kurulumda yalnızca bu işlemde oluşturulan dosyalar ayrıca temizlenmelidir. */ }
    respond('ERROR:0:' . $message, 500);
}


function runPreflight(): array {
    $checks = [];
    $documentRoot = (string)($_SERVER['DOCUMENT_ROOT'] ?? '');
    $documentRootReal = $documentRoot !== '' ? realpath($documentRoot) : false;
    $installerDirReal = realpath(__DIR__);
    $isSiteDocumentRoot = $documentRootReal !== false
        && $installerDirReal !== false
        && rtrim($documentRootReal, DIRECTORY_SEPARATOR) === rtrim($installerDirReal, DIRECTORY_SEPARATOR);
    $rootDetail = $isSiteDocumentRoot
        ? 'Doğru konum: ' . basename(__DIR__)
        : 'index.php, alan adınızın yayın yaptığı dizinde olmalıdır. Örnek: public_html, htdocs, httpdocs, www veya wwwroot. Algılanan yayın dizini: ' . ($documentRoot !== '' ? $documentRoot : 'Sunucu tarafından bildirilmedi') . ' — dosyanın bulunduğu dizin: ' . __DIR__;
    $checks[] = ['Yayın dizininde bulunma', $isSiteDocumentRoot, $rootDetail];
    $checks[] = ['RBarut33AK', true, 'v' . intdiv(RBAK_FILE_NO,10) . '.' . (RBAK_FILE_NO % 10)];
    $checks[] = ['PHP 7.4 veya üzeri (bu araç için)', PHP_VERSION_ID >= 70400, 'Mevcut: ' . PHP_VERSION . ' — araç ok fonksiyonları ve tip bildirimleri kullandığı için 7.4 ister; kurulacak platform daha yüksek versiyon istiyorsa o ayrıca aşağıda yazılır'];
    $checks[] = ['PHP cURL uzantısı', extension_loaded('curl'), extension_loaded('curl') ? 'Etkin' : 'Etkin değil'];
    $needsZip = true;
    $checks[] = ['PHP ZipArchive uzantısı', !$needsZip || class_exists('ZipArchive'), $needsZip ? (class_exists('ZipArchive') ? 'Etkin' : 'Etkin değil') : 'Eksik dosya kontrolünde gerekli değil'];
    $checks[] = ['Güvenli rastgele üretim', function_exists('random_bytes'), function_exists('random_bytes') ? 'Destekleniyor' : 'Desteklenmiyor'];
    $checks[] = ['Oturum desteği', function_exists('session_start'), function_exists('session_start') ? 'Destekleniyor' : 'Desteklenmiyor'];
    $checks[] = ['Kurulum dizinine yazma izni', is_writable(TARGET_DIR), is_writable(TARGET_DIR) ? 'Yazılabilir' : 'Yazılamıyor'];


    $writeTest = TARGET_DIR . DIRECTORY_SEPARATOR . '.rbarut33-write-test-' . bin2hex(random_bytes(4));
    $written = @file_put_contents($writeTest, 'ok', LOCK_EX);
    $writeOk = $written === 2;
    if (is_file($writeTest)) @unlink($writeTest);
    $checks[] = ['Dosya oluşturma ve silme testi', $writeOk, $writeOk ? 'Başarılı' : 'Başarısız'];
    $platformReq = [
        'wordpress' => [70400, '7.4', ['curl','dom','exif','fileinfo','gd','hash','intl','mbstring','mysqli','openssl','pcre','xml','zip']],
        'drupal' => [80300, '8.3', ['ctype','dom','filter','gd','hash','json','mbstring','openssl','pcre','pdo','pdo_mysql','session','simplexml','tokenizer','xml','zip']],
        'joomla' => [80300, '8.3', ['ctype','dom','fileinfo','filter','gd','hash','iconv','intl','json','mbstring','mysqli','openssl','pcre','session','simplexml','tokenizer','xml','zip','zlib']],
        'moodle' => [80300, '8.3', ['ctype','curl','dom','fileinfo','gd','hash','iconv','intl','json','mbstring','openssl','pcre','simplexml','soap','sodium','tokenizer','xml','xmlreader','zip','zlib']],
        'prestashop' => [80100, '8.1', ['bcmath','ctype','curl','dom','fileinfo','gd','iconv','intl','json','mbstring','openssl','pdo_mysql','simplexml','tokenizer','xml','zip']],
        'opencart' => [80000, '8.0', ['curl','gd','mbstring','mysqli','openssl','zip','zlib']],
        'phpbb' => [70200, '7.2', ['hash','json','mbstring','pcre','xml','zlib']],
        'grav' => [80000, '8.0', ['ctype','curl','dom','fileinfo','gd','json','mbstring','openssl','simplexml','xml','zip','zlib']],
        'smf' => [70200, '7.2', ['gd','json','mbstring','mysqli','xml']],
        'concrete' => [80100, '8.1', ['ctype','curl','dom','fileinfo','gd','iconv','intl','json','mbstring','openssl','pdo_mysql','simplexml','tokenizer','xml','zip']],
        'mybb' => [70200, '7.2', ['gd','json','mbstring','mysqli','xml']],
        'abantecart' => [80200, '8.2', ['curl','gd','json','mbstring','mysqli','openssl','xml','zip']],
        'piwigo' => [70400, '7.4', ['gd','json','mbstring','mysqli']],
        'processwire' => [80000, '8.0', ['ctype','dom','fileinfo','gd','hash','iconv','json','mbstring','pdo_mysql','openssl','pcre','session','simplexml','xml','zip','zlib']],
    ];
    $reqKey = strtolower((string)($_SESSION['selected_platform'] ?? ''));
    if (isset($platformReq[$reqKey]) && empty($_SESSION['package_source'])) {
        [$minPhp, $minPhpLabel, $reqExts] = $platformReq[$reqKey];
        $missing = [];
        try {
        if (PHP_VERSION_ID < $minPhp) $missing[] = 'PHP ' . $minPhpLabel . '+';
        foreach ($reqExts as $ext) if (!extension_loaded($ext)) $missing[] = $ext . ' uzantısı';
        $reqFuncs = ['drupal' => ['proc_open'], 'phpbb' => ['getimagesize']];
        foreach ($reqFuncs[$reqKey] ?? [] as $fn) if (!function_exists($fn)) $missing[] = $fn . ' fonksiyonu';
        $iniBytes = static function (string $v): int { $v = trim($v); if ($v === '' || $v === '-1') return PHP_INT_MAX; $n = (int)$v; $u=strtolower(substr($v,-1)); return $u==='g'?$n*1073741824:($u==='m'?$n*1048576:($u==='k'?$n*1024:$n)); };
        $memNeed = in_array($reqKey, ['drupal','moodle','prestashop'], true) ? 256 : 128;
        if ($iniBytes((string)ini_get('memory_limit')) < $memNeed * 1048576) $missing[] = 'memory_limit en az ' . $memNeed . 'M';
        $execTime = (int)ini_get('max_execution_time');
        if ($execTime > 0 && $execTime < 60) $missing[] = 'max_execution_time en az 60 sn';
        $inputTime = (int)ini_get('max_input_time');
        if ($inputTime > 0 && $inputTime < 60) $missing[] = 'max_input_time en az 60 sn';
        if ($iniBytes((string)ini_get('upload_max_filesize')) < 16 * 1048576) $missing[] = 'upload_max_filesize en az 16M';
        if ($iniBytes((string)ini_get('post_max_size')) < 16 * 1048576) $missing[] = 'post_max_size en az 16M';
        if (!filter_var((string)ini_get('file_uploads'), FILTER_VALIDATE_BOOLEAN)) $missing[] = 'file_uploads açık olmalı';
        if ($reqKey === 'moodle' && filter_var((string)ini_get('session.auto_start'), FILTER_VALIDATE_BOOLEAN)) $missing[] = 'session.auto_start kapalı olmalı';
        $free = @disk_free_space(TARGET_DIR);
        if ($free !== false && $free < 150 * 1048576) $missing[] = 'boş disk alanı en az 150 MB';
        $checks[] = ['Platform gereksinimleri hostingde karşılanıyor mu', !$missing,
            $missing ? 'Eksik: ' . implode(', ', $missing) . '; hosting panelinden açılması gerekir'
                     : 'Minimum gereksinimler karşılanıyor'];
        } catch (Throwable $reqError) {
            $checks[] = ['Platform gereksinimleri hostingde karşılanıyor mu', false, 'Sorgulanamadı: ' . $reqError->getMessage()];
        }
    }


    $networkOk = false;
    $networkDetail = 'Bağlantı kurulamadı';
    $selectedSource = $_SESSION['package_source'] ?? null;
    if (is_array($selectedSource) && ($selectedSource['type'] ?? '') === 'upload') {
        $uploadedPath = (string)($selectedSource['path'] ?? '');
        $tempDir = realpath(sys_get_temp_dir());
        $networkOk = $tempDir !== false
            && str_starts_with($uploadedPath, $tempDir . DIRECTORY_SEPARATOR . 'rbarut33-upload-')
            && is_file($uploadedPath) && !is_link($uploadedPath) && is_readable($uploadedPath);
        $networkDetail = $networkOk ? 'Seçilen ZIP sunucuya yüklendi ve arşiv doğrulaması tamamlandı.' : 'Seçilen ZIP geçici alanda bulunamadı; yeniden seçin.';
    } elseif (is_array($selectedSource) && ($selectedSource['type'] ?? '') === 'url') {
        try {
            $checkUrl = (string)($selectedSource['url'] ?? '');
            validatePublicArchiveUrl($checkUrl);
            $sourceProbe = checkArchiveSourceBeforeDownload($checkUrl);
            $networkOk = true;
            $networkDetail = 'Seçilen ZIP bağlantısı başarılı (HTTP ' . $sourceProbe['http'] . ', ilk veri alındı'
                . ($sourceProbe['length'] > 0 ? ', paket boyutu ' . $sourceProbe['length'] . ' bayt' : ', paket boyutu sunucu tarafından bildirilmedi') . ').';
        } catch (Throwable $networkError) {
            $networkDetail = $networkError->getMessage();
        }
    } elseif (function_exists('curl_init') && githubSourceConfig(strtolower((string)($_SESSION['selected_platform'] ?? ''))) !== null) {
        try {
            $manifest = fetchGithubSourceManifest(strtolower((string)($_SESSION['selected_platform'] ?? '')));
            $networkOk = true;
            $networkDetail = 'Kaynak deposu doğrulandı; ' . count($manifest) . ' dosya listelendi, gerekli dosyalar mevcut.';
        } catch (Throwable $networkError) {
            $networkDetail = $networkError->getMessage();
        }
    } elseif (function_exists('curl_init')) {
        $cfg = platformConfig();
        $candidates = array_merge([$cfg['archive']], $cfg['archive_fallbacks'] ?? []);
        $errors = [];
        foreach ($candidates as $idx => $checkUrl) {
            try {
                validatePublicArchiveUrl($checkUrl);
                $sourceProbe = checkArchiveSourceBeforeDownload($checkUrl);
                $networkOk = true;
                $networkDetail = ($idx === 0 ? 'Ana paket bağlantısı' : 'Yedek paket bağlantısı (' . $idx . ')') . ' başarılı (HTTP ' . $sourceProbe['http'] . ', ilk veri alındı'
                    . ($sourceProbe['length'] > 0 ? ', paket boyutu ' . $sourceProbe['length'] . ' bayt' : ', paket boyutu sunucu tarafından bildirilmedi') . ').';
                break;
            } catch (Throwable $networkError) {
                $errors[] = $networkError->getMessage();
            }
        }
        if (!$networkOk) $networkDetail = 'Ana ve yedek bağlantıların hiçbiri çalışmadı. ' . implode(' | ', array_unique($errors));
    }
    $checks[] = ['Kaynak doğrulaması (bağlantı hâlâ geçerli mi)', $networkOk, $networkDetail];


    $ok = true;
    foreach ($checks as $check) if (!$check[1]) $ok = false;
    return ['ok' => $ok, 'checks' => $checks];
}










if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    unset($_SESSION['repair_mode']);
    $defaultPlatform=strtolower((string)($_SESSION['selected_platform']??''));
    if(!in_array($defaultPlatform,['custom','drupal','grav','joomla','moodle','opencart','phpbb','smf','concrete','mybb','abantecart','piwigo','prestashop','processwire','wordpress'],true))$defaultPlatform='';
    $_SESSION['selected_platform']=$defaultPlatform;
    $preflight = ['ok' => false, 'checks' => []];
    try { $initialInstalled = detectInstalledPlatforms(); } catch (Throwable $e) { $initialInstalled = []; }
    $initialInstalledJson = htmlspecialchars(json_encode($initialInstalled, JSON_UNESCAPED_UNICODE) ?: '[]', ENT_QUOTES, 'UTF-8');
    try { $initialPartial = detectPartialInstallations(); } catch (Throwable $e) { $initialPartial = []; }
    $initialPartialJson = htmlspecialchars(json_encode($initialPartial, JSON_UNESCAPED_UNICODE) ?: '{}', ENT_QUOTES, 'UTF-8');
    $_SESSION['install_csrf'] = bin2hex(random_bytes(24));
    $csrf = htmlspecialchars($_SESSION['install_csrf'], ENT_QUOTES, 'UTF-8');
    $sessionId = htmlspecialchars(session_id(), ENT_QUOTES, 'UTF-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');header('Pragma: no-cache');header('Expires: 0');
    header('Content-Type: text/html; charset=utf-8');
    echo '<!doctype html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>RBarut33AK – Aktarma ve Kurulum Aracı</title><link rel="icon" type="image/png" href="https://cdn.jsdelivr.net/gh/rbarut33/RBarut33-tema@main/assets/img/icon.png"><link rel="apple-touch-icon" href="https://cdn.jsdelivr.net/gh/rbarut33/RBarut33-tema@main/assets/img/icon.png">';
    echo '<style>/* Satır içi stiller */
.rbak-s1{background:#800020;color:#FAF3E0;border:2px solid #5c0017;width:34px;height:34px;min-width:34px;min-height:34px;flex:none;padding:0;margin:0 5px 0 0;line-height:1;border-radius:9px;display:flex;align-items:center;justify-content:center}
.rbak-s2{width:100%;box-sizing:border-box;margin:8px 0;padding:8px}
.rbak-s3{height:12px;background:#eadfc8;border-radius:7px;overflow:hidden;margin:12px 0 6px}
.rbak-s4{height:100%;width:0;background:#800020;border-radius:7px;transition:width .3s}
.rbak-s5{margin:0 0 10px;font-weight:800;color:#800020}
.rbak-s6{width:44px;height:44px;min-width:44px;min-height:44px;flex:none;padding:0;margin:0;font-size:19px;line-height:1;border-radius:9px}
.rbak-s7{display:flex;align-items:center;justify-content:space-between;gap:8px}
.rbak-s8{margin-left:auto}
.rbak-s9{margin-top:6px}
.rbak-s10{flex:1}
.rbak-s11{font-size:20px;font-weight:700}
.rbak-s12{display:flex;align-items:center;gap:10px;text-align:left}
.rbak-s13{flex:none;width:34px;height:34px;min-width:34px;min-height:34px;padding:0;margin:0;border-radius:8px;font-size:20px;font-weight:800;line-height:1;display:flex;align-items:center;justify-content:center}
.rbak-s14{color:#006400;margin:0;text-align:left}
.rbak-s15{overflow-wrap:anywhere}
.rbak-s16{max-height:240px;overflow:auto}
.rbak-s17{margin:0;font-weight:900;color:#800020;letter-spacing:.04em}
.rbak-s18{width:44px;height:44px;min-width:44px;min-height:44px;flex:none;padding:0;margin:0 0 0 auto;font-size:19px;line-height:1;border-radius:9px}
.rbak-s19{display:flex;gap:8px;align-items:center}
.rbak-s20{flex:1;min-width:0}
.rbak-s21{width:44px;height:44px;min-width:44px;min-height:44px;flex:none;padding:0;margin:0;line-height:1;border-radius:9px}
.rbak-s22{height:10px;background:#eadfc8;border-radius:6px;overflow:hidden;margin:10px 0 6px}
.rbak-s23{height:100%;width:0%;background:#800020;border-radius:6px;transition:width .3s}
.rbak-s24{margin:0 0 8px;font-weight:700;color:#800020}
.rbak-s25{margin:10px 0 0;text-align:center}
.rbak-s26{color:#800020;font-weight:800;text-decoration:none}
.rbak-s27{justify-content:center}
.rbak-s28{color:#006400;font-weight:700}
.rbak-s29{display:flex;align-items:center;gap:8px}
.rbak-s30{flex:none;width:44px;height:44px;margin:0;padding:0;font-size:22px}
.rbak-s31{color:#006400;flex:1;margin:0;font-size:19px}
.rbak-s32{flex:none;width:44px;height:44px;margin:0;padding:9px;background:#FAF3E0;color:#800020;border:2px solid #800020}
.rbak-s33{flex:none;width:44px;height:44px;margin:0;padding:9px;background:#006400;color:#FAF3E0;border:2px solid #004d00}
.rbak-s34{width:52px;height:52px;flex:0 0 52px;object-fit:contain}
.rbak-s35{display:inline-flex;align-items:center;justify-content:center;text-decoration:none}
.rbak-s36{white-space:pre-line;overflow-wrap:anywhere}
.rbak-s37{width:auto;min-width:84px;gap:6px;font-weight:800}
/* Genel */
*,*::before,*::after{box-sizing:border-box}
html{min-height:100%;background:#FAF3E0}
h1,h2,h3{color:#800020;line-height:1.25;margin:0 0 12px}
p{margin:9px 0 14px}
form{width:100%;margin:0}
.panel{padding:15px;border:1px solid #e8c98a;border-radius:10px;background:#fffaf0;margin:12px 0}
.actions{display:flex;gap:10px;margin-top:18px}
.actions button{flex:1}
input,select,button{display:block;width:100%;max-width:100%;min-height:46px;margin:8px 0 14px;padding:11px;border:1px solid #b9a98c;border-radius:7px;font:inherit;color:#29231f;background:#fffdf7}
input[type=checkbox],input[type=radio]{display:inline-block;width:20px;min-height:20px;margin:0 8px 0 0;padding:0;vertical-align:middle;accent-color:#006400}
.panel label{display:block;margin:9px 0}
button{background:#800020;color:#fff;border:0;font-weight:700;cursor:pointer}
button.secondary{background:#6c6259}
button.green{background:#006400}
button:disabled{opacity:.55;cursor:wait}
.progress-summary{position:sticky;top:0;z-index:5;background:#fffaf0;border:1px solid #e8c98a;border-radius:9px;padding:10px 12px;margin:12px 0}
.progress-summary strong{display:block;color:#800020;font-size:15px}
.progress-summary span{font-size:13px;color:#51483f}
.stage{display:flex;justify-content:space-between;align-items:center;gap:10px;margin:15px 0 6px;font-weight:700;color:#006400}
.stage-percent{flex:none;color:#800020;font-variant-numeric:tabular-nums}
.track{height:10px;background:#e8c98a;border-radius:20px;overflow:hidden}
.fill{height:100%;width:0;background:#006400;transition:width .15s}
.sweeping{display:inline-block;animation:rb-pulse 1s ease-in-out infinite}
.log-head{display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:14px}
.log-head button{width:auto;min-height:38px;margin:6px 0;padding:8px 12px;font-size:13px}
pre{white-space:pre-wrap;overflow-wrap:anywhere;background:#fffaf0;border:1px solid #e8c98a;padding:12px;border-radius:7px;min-height:80px;height:150px;max-height:150px;overflow-y:auto;overflow-x:hidden;font-size:12px;margin-top:6px;overscroll-behavior:contain}
small{color:#555}
.mode-card{border:1px solid #e8c98a;border-radius:12px;background:#fffaf0;padding:16px;margin:12px 0}
.mode-card p{margin-bottom:0;color:#51483f}
#packageSourceToolbar.is-locked{opacity:.45;filter:grayscale(1)}
.spin::before{content:"";display:inline-block;width:14px;height:14px;margin-right:8px;vertical-align:-2px;border:2px solid #e8c98a;border-top-color:#800020;border-radius:50%;animation:rb-pulse 1s ease-in-out infinite;background:#800020;border-color:#800020}
#packageSourceFile{display:none}
.danger{background:#8b1e1e}
.transfer-grid .transfer-section{width:100%;min-width:0}
.transfer-grid .transfer-control{padding:12px;margin-bottom:10px}
#packageSourceHelpButton{display:grid;place-items:center;flex:none;width:34px;min-width:34px;height:34px;min-height:34px;margin:4px 4px 4px 0;padding:0;border:1px solid #e8c98a;border-radius:7px;background:#fffaf0;color:#800020;font:700 16px Arial,sans-serif}
.head-back{position:absolute;left:0;top:0;width:38px;height:38px;min-width:38px;min-height:38px;margin:0;padding:0;border-radius:9px;background:#800020;color:#fff;font:700 20px Arial,sans-serif;display:grid;place-items:center;z-index:2}
input[type=file]{display:none}
.panel,.mode-card,.transfer-control{max-width:100%;box-sizing:border-box}
#copyPreflightReport{display:inline-flex;align-items:center;justify-content:center;width:44px;height:44px;min-width:44px;min-height:44px;padding:0;margin:4px 0;border-radius:9px;font-size:19px;line-height:1}
#copyPreflightMsg{margin-left:8px;font-size:14px}
.test-icon{display:block;width:23px;height:23px;margin:auto}
.broom-icon{display:block;width:30px;height:30px;margin:auto}
.rbak-update-btn{width:auto;min-width:0;min-height:40px;margin:0;padding:8px 12px;border:1px solid #004d00;border-radius:8px;background:#006400;color:#fff;font:700 13px Arial,sans-serif;white-space:nowrap;cursor:pointer}
.rbak-update-btn:hover{background:#008000}
.rbak-update-btn[hidden]{display:none}
.rbak-update-btn:disabled{opacity:.6;cursor:wait}
.sc-ok{color:#006400}
.sc-no{color:#b00020}
.sc-warn{color:#b26a00}
0%,100%{opacity:.2}
50%{opacity:1}
from{opacity:.65}
to{opacity:1}
.secim-alani{flex:1 1 auto;min-width:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;font-size:16px;line-height:1.5;width:min(calc(100% - 24px),1000px);margin:0;padding:20px;color:#514333;background:#fffaf0;display:block;text-align:left;transition:background .25s,color .25s}
button:focus-visible,input:focus-visible,select:focus-visible{outline:2px solid #800020;outline-offset:2px;box-shadow:0 0 0 4px rgba(128,0,32,.18)}
/* Üst bölüm */
.brand-header[hidden]{display:none}
.brand-header span{font-family:Arial,sans-serif;font-size:clamp(18px,4vw,22px);font-weight:800;letter-spacing:.2px;color:#800020}
.brand-header{gap:12px;min-width:0;display:flex;align-items:center;flex-wrap:nowrap;justify-content:flex-start;margin:0 auto 18px;padding:8px 4px 14px;border-bottom:1px solid #e8c98a;max-width:1180px;box-shadow:0 10px 18px -14px rgba(128,0,32,.45)}
.brand-header>span{min-width:0;flex:1 1 auto}
.header-help{flex:none;display:flex;flex-direction:row;align-items:center;justify-content:center;gap:8px;margin-left:auto;font-family:Arial,sans-serif}
.header-donate{display:flex;align-items:center;gap:5px;padding:6px 9px;border:1px solid #d8b66a;border-radius:8px;background:#800020;color:#fff;text-decoration:none;font-size:11px;font-weight:700;line-height:1.2}
.header-donate:hover{background:#600018}
.header-donate svg{width:16px;height:16px;flex:none}
.header-guide{color:#800020;text-decoration:underline;text-underline-offset:2px;font-size:11px;line-height:1.3;font-weight:700}
.header-help a:focus-visible{outline:3px solid #006400;outline-offset:2px}
.header-help a.header-donate,.header-help a.header-donate:visited{background:#800020;color:#ffffff;border:1px solid #d8b66a;padding:6px 10px;text-decoration:none}
.header-help a.header-donate svg{width:40px;height:40px;color:#ffffff;flex:none}
.header-help a.header-donate:hover{background:#600018;color:#ffffff}
.brand-header .brand-title{display:flex;flex-direction:column;align-items:flex-start;justify-content:center;gap:3px;text-align:left;margin-left:2px}
.brand-header .brand-title>span{font-family:Arial,sans-serif;font-size:20px;font-weight:800;color:#800020;line-height:1.15;white-space:nowrap}
.brand-header .brand-title .header-guide{font-size:12px;font-weight:700;color:#800020;line-height:1.2}
.header-help a.header-donate{background:#800020;color:#fff;border-radius:8px;padding:6px 10px;display:flex}
.header-help .rbak-version{align-self:center;width:auto;min-width:0;min-height:0;margin:0;padding:0;border:0;background:none;font:700 12px Arial,sans-serif;color:#800020;white-space:nowrap;cursor:pointer}
.header-help .rbak-version:hover{text-decoration:underline}
.header-help .rbak-version[hidden]{display:none}
.header-help .rbak-version:disabled{opacity:.6;cursor:wait}
.duyuru-alani{margin:0 0 10px;padding:6px 12px;color:#006400;font:600 12px Arial,sans-serif;text-align:center;border:1px solid #d8b66a;box-shadow:0 2px 8px rgba(128,0,32,.12),inset 0 1px 0 rgba(255,255,255,.7)}
.duyuru-alani[hidden]{display:none}
.brand-header img{display:block;width:175px;height:64px;object-fit:contain;flex:none;object-position:left center;cursor:pointer}
.header-help .rbak-theme{width:auto;min-width:0;min-height:0;margin:0;padding:0;border:0;background:none;font-size:16px;line-height:1;color:#800020;cursor:pointer}
/* Ana sayfa */
.platform-tools{display:flex;gap:8px;justify-content:flex-end}
.platform-scroll{width:100%;max-width:100%;overflow-x:hidden;overflow-y:visible;padding:0;box-sizing:border-box;position:relative}
.platform-choice .platform-icon{order:0}
.platform-choice .platform-name{order:1;display:block;margin-top:2px;text-align:center}
.platform-choice.is-installed{position:relative;border:2px solid #8b1e1e;background:#fff4f4;color:#8b1e1e;padding-top:4px}
.platform-choice.selected{border:1px solid #e8c98a;background:#fffdf7;color:inherit;box-shadow:0 0 0 2px #006400,0 8px 20px rgba(0,100,0,.25)}
.platform-choice.is-disabled{opacity:.48;filter:grayscale(1);cursor:not-allowed;background:#f5f5f5;pointer-events:none}
.platform-choice:focus-visible{outline:3px solid #006400;outline-offset:2px}
.platform-choice:not(.is-disabled):active{transform:scale(.98)}
.step[data-step="8"] .platform-tools{margin-left:auto}
.platform-intro{margin:0 0 14px;padding:14px;border:1px solid #e8c98a;border-radius:10px;background:#fffaf0}
.platform-intro[hidden]{display:none}
.platform-intro h4{margin:14px 0 4px;font:700 14px Arial,sans-serif;color:#800020}
.platform-intro h4:first-child{margin-top:0}
.platform-intro p{margin:0 0 10px;font:14px/1.55 Arial,sans-serif;color:#514333}
.platform-intro .platform-intro-note{font-size:12px;color:#766b5d}
.platform-intro-lang{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin:14px 0 10px;font:700 13px Arial,sans-serif;color:#800020}
.platform-intro-lang select{width:auto;flex:1 1 160px;margin:0;min-height:42px;font-size:14px}
.platform-intro-lang .intro-install-icon{flex:0 0 46px;width:46px;min-width:46px;height:42px;min-height:42px;margin:0;padding:8px;display:flex;align-items:center;justify-content:center}
.platform-intro-lang .intro-install-icon svg{width:24px;height:24px}
.home-tools{display:flex;gap:8px;justify-content:flex-end;margin:0 0 8px}
.home-tool{flex:0 0 42px;width:42px;min-width:42px;height:42px;min-height:42px;margin:0;padding:8px;display:flex;align-items:center;justify-content:center;color:#800020;background:#fffaf0;border:1px solid #e8c98a;border-radius:9px;box-shadow:0 3px 10px rgba(90,60,20,.18),inset 0 1px 0 rgba(255,255,255,.8);transition:transform .15s,box-shadow .15s}
.home-tool svg{width:24px;height:24px;display:block}
.home-tool.active{background:#800020;color:#fff}
.platform-choice.compare-selected{outline:none;outline-offset:-3px;border:2px solid #006400;background:#edf8ed;color:#006400}
.step[data-step="8"].intro-mode .platform-tools{display:none}
.step[data-step="8"] .platform-intro-lang{display:none;align-items:center;gap:6px;margin:0 0 0 auto;flex:none}
.step[data-step="8"].intro-mode .platform-intro-lang{display:flex}
.step[data-step="8"] .platform-intro-lang select{flex:none;width:62px;min-width:62px;height:42px;min-height:42px;margin:0;padding:4px;font:700 13px Arial,sans-serif;text-align:center}
.step[data-step="8"] .platform-intro-lang .intro-install-icon{flex:none;width:42px;min-width:42px;height:42px;min-height:42px}
.source-toolbar .home-tools{display:flex;gap:6px;margin:0 0 0 10px;padding-left:10px;border-left:1px solid #e8c98a;flex:none}
.source-toolbar .home-tool{width:42px;min-width:42px;height:42px;min-height:42px}
.step[data-step="8"]:not(.intro-mode) .platform-tools{display:flex;gap:8px;margin-left:auto}
.step[data-step="1"].compare-mode .platform-choice.is-disabled{opacity:1;filter:none;cursor:pointer;background:linear-gradient(180deg,#fff 0%,#fffaf0 100%);color:#29231f;pointer-events:auto}
.step[data-step="1"].compare-mode .platform-choice.is-disabled:active{transform:scale(.98)}
.ana-satir{display:flex;gap:8px;align-items:flex-start}
.ana-satir>.home-tools{display:flex;flex-direction:column;gap:6px;flex:none;margin:0}
.platform-choice{width:100%;max-width:100%;margin:0;min-height:94px;padding:4px 2px 5px;position:relative;min-width:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:2px;text-align:center;box-sizing:border-box;overflow:hidden;background:linear-gradient(180deg,#fffdf7,#fdf3d8);color:#29231f;border:1px solid #eadfc8;border-radius:8px;box-shadow:0 3px 10px rgba(90,60,20,.14),inset 0 1px 0 rgba(255,255,255,.85);transition:transform .15s,border-color .15s}
.ana-satir>.home-tools .home-tool{width:auto;min-width:0;height:auto;min-height:0;padding:6px}
.ana-satir>.home-tools .home-tool svg{width:30px;height:30px}
#platformList{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:5px;width:100%;max-width:100%;min-width:0;box-sizing:border-box}
.platform-group{margin:0;min-width:0;max-width:100%}
.platform-group h4{margin:0 0 4px;color:#800020;font-size:13px;line-height:1.15;text-align:center;white-space:nowrap}
.platform-list{display:flex;flex-direction:column;gap:4px;margin:0;min-width:0}
.platform-icon{width:56px;height:56px;max-width:100%;display:block;object-fit:contain;object-position:center;padding:0;margin:0 auto;border:0;border-radius:0;background:transparent;box-shadow:none;flex:0 0 auto}
.platform-name{display:block;width:100%;max-width:100%;font-size:12px;font-weight:700;line-height:1.05;overflow-wrap:anywhere;text-align:center}
.platform-choice:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(128,0,32,.22),inset 0 1px 0 #fff}
.platform-choice::after{content:"";position:absolute;top:0;left:-80%;width:55%;height:100%;background:linear-gradient(105deg,transparent,rgba(255,255,255,.75),transparent);transform:skewX(-18deg);transition:left .45s ease;pointer-events:none}
.platform-choice:hover::after{left:130%}
.home-tool:hover{transform:translateY(-2px);box-shadow:0 8px 18px rgba(128,0,32,.25)}
.home-tool:active,.platform-choice:active{transform:translateY(0) scale(.98)}
/* Yükleme satırı */
.source-url-wrap{display:flex;align-items:center;flex:1 1 250px;min-width:0;gap:0;border:1px solid #b9a98c;border-radius:8px;background:#fffdf7;overflow:hidden}
.source-url-wrap input[type=url]{flex:1 1 0;min-width:0;width:0;margin:0;min-height:44px;padding:9px 8px;border:0;border-radius:0;background:transparent;font:14px Arial,sans-serif;box-shadow:none}
.source-url-wrap:focus-within{outline:2px solid #006400;outline-offset:1px}
.source-upload-trigger,.source-help-trigger{display:grid;place-items:center;flex:none;width:44px;height:44px;min-height:44px;margin:0;padding:9px;border-radius:8px}
.source-upload-trigger{background:#006400}
.source-upload-trigger svg{width:23px;height:23px}
.source-help-trigger{width:34px;height:34px;min-height:34px;padding:0;border-radius:50%;background:#6c6259;font:700 18px Arial,sans-serif}
.source-help-popover{position:absolute;z-index:20;top:calc(100% + 7px);left:0;right:auto;box-sizing:border-box;width:min(calc(100vw - 32px),390px);max-width:calc(100vw - 32px);padding:13px 14px;border:1px solid #d9c49c;border-radius:10px;background:#fffdf7;box-shadow:0 8px 24px rgba(40,25,15,.18);font:13px/1.45 Arial,sans-serif;color:#29231f}
.source-help-popover[hidden]{display:none}
.source-help-popover strong{display:block;color:#800020;font-size:14px;margin-bottom:6px}
.source-help-popover ul{padding-left:18px;margin:6px 0 9px}
.source-help-popover li{margin:4px 0}
.source-help-popover p{margin:7px 0}
.source-status{flex:1 0 100%;margin:0;padding:2px 3px;font-size:12px;color:#665b50;overflow-wrap:anywhere}
.source-validation{display:inline-grid;place-items:center;flex:none;width:25px;height:25px;border-radius:50%;font:700 17px/1 Arial,sans-serif}
.source-validation.is-valid{color:#006400;background:#e5f4e5;border:1px solid #006400}
.source-validation.is-invalid{color:#a00000;background:#fff0f0;border:1px solid #a00000}
.source-validation.is-pending{color:#765d00;background:#fff7d6;border:1px solid #b58b00}
.source-help-popover[hidden],.source-status[hidden]{display:none}
.compare-panel{margin-top:10px;padding:12px;border:1px solid #e8c98a;border-radius:10px;background:#fffaf0}
.compare-panel[hidden]{display:none}
.compare-panel table{width:100%;border-collapse:collapse;font:13px Arial,sans-serif}
.compare-panel th,.compare-panel td{padding:7px 6px;border-top:1px solid #eee4d2;text-align:left;vertical-align:top}
.compare-panel th{color:#800020;white-space:nowrap}
.compare-panel thead th{border-top:0;font-size:14px}
.transfer-section .source-toolbar{display:flex;min-width:0;max-width:100%}
.transfer-section .source-toolbar input{flex:1 1 auto;min-width:0;width:100%}
.source-toolbar{position:relative;display:flex;align-items:stretch;gap:6px;width:100%;margin:0 0 12px;padding:9px;border:1px solid #e8c98a;border-radius:10px;background:#fffaf0;flex-wrap:nowrap;box-shadow:0 4px 14px rgba(90,60,20,.14),inset 0 1px 0 rgba(255,255,255,.8)}
/* Kontrol ve adımlar */
.step{display:none;position:relative}
.step.active{display:block;animation:rb-fade .16s ease-out}
.step[hidden]{display:none}
.step-count{font-size:13px;color:#665b50;margin-bottom:10px}
.check-list{padding-left:22px;margin:12px 0;list-style:none;padding:0}
.check-list li{margin:7px 0;display:flex;align-items:flex-start;gap:8px;text-align:left}
.step-help{font-size:12px;color:#665b50;margin:0 0 10px}
.step-help a{color:#800020;font-weight:700;text-decoration:underline;text-underline-offset:2px}
.step[data-step="7"]{width:100%;max-width:100%;box-sizing:border-box}
.step[data-step="8"] .export-row{display:flex;flex-direction:row;flex-wrap:nowrap;align-items:center;gap:8px;width:100%}
.step[data-step="8"] .export-row #exportContent{flex:1 1 auto;min-width:0;width:auto;min-height:44px;margin:0}
.step[data-step="8"] .download-icon{display:grid;place-items:center;flex:none;width:44px;min-width:44px;height:44px;min-height:44px;margin:0;padding:9px;border-radius:8px}
.step[data-step="8"] .download-icon svg{width:23px;height:23px}
.step[data-step="8"] .export-check-text{flex:1 1 auto;min-width:0;font:12px/1.35 Arial,sans-serif;color:#514333;cursor:pointer}
.step[data-step="8"] .export-check{flex:none;width:24px;height:24px;min-width:24px;margin:0;cursor:pointer}
.step[data-step="8"] .export-note{display:block;margin-top:6px;font:11px/1.35 Arial,sans-serif;color:#766b5f}
.step[data-step="1"] .actions{display:none}
.step.has-head-back .step-count{margin-left:48px;min-height:38px;display:flex;align-items:center}
.step[data-step="1"]>.actions{display:none}
.step[data-step="2"] .check-list{margin:10px 0}
.step[data-step="8"] select,.step[data-step="8"] input[type=url],.step[data-step="8"] input[type=text]{min-width:0;width:100%}
.step[data-step="8"] .export-row,.step[data-step="8"] .transfer-control{min-width:0;max-width:100%;overflow:hidden}
.step input[type=url],.step input[type=text],.step input[type=search]{max-width:100%;box-sizing:border-box;min-width:0}
.check-mark{flex:0 0 22px;width:22px;text-align:center;font-weight:800;line-height:1.5}
.check-body{flex:1 1 auto;min-width:0;overflow-wrap:anywhere}
.check-ok{color:#006400}
.check-bad{color:#a00000}
.check-wait{color:#665b50}
body:has(.step[data-step="8"].active:not(.intro-mode)){width:min(calc(100% - 48px),1000px);margin-left:auto;margin-right:auto;box-sizing:border-box}
/* Yönetim paneli */
.platform-tools>.component-remove-platform{position:static;margin:0}
\n \n .component-manager-card{min-height:0;padding:16px;background:#fffdf7;border:1px solid #e8c98a;border-radius:14px;box-shadow:0 5px 18px rgba(60,35,20,.08)}
\n .component-manager-head{padding:0 0 13px;margin:0 0 14px;border-bottom:1px solid #e8c98a}
\n .component-manager-identity{gap:12px}
\n .component-manager-head img{width:58px;height:58px;flex:0 0 58px}
\n .component-manager-platform-meta{align-items:flex-start}
\n .component-group{min-width:0;padding:12px;border:1px solid #e8c98a;border-radius:10px;background:#fffaf0}
\n .component-group h3{margin:0 0 10px;color:#800020;font-size:16px;font-weight:700}
\n .component-source-toolbar{display:flex;flex-wrap:nowrap;align-items:center;gap:8px;margin:0 0 9px;padding:0;border:0;background:transparent}
.component-source-toolbar>.component-url-field input[type=url]{display:block;width:100%;min-width:0;box-sizing:border-box}
.component-content-loader{display:flex;align-items:center;justify-content:center;gap:9px;min-height:38px;margin:10px 0;padding:7px 12px;border:1px solid #eadcc5;border-radius:9px;background:#fffaf0;color:#800020;font:600 11px Arial,sans-serif}
.component-content-loader[hidden]{display:none}
.component-loader-orbit{width:17px;height:17px;flex:none;border:2px solid #e8c98a;border-top-color:#800020;border-right-color:#800020;border-radius:50%;animation:rb-pulse 1s ease-in-out infinite;background:#800020;border-color:#800020}
.component-manager-grid .component-source-toolbar{grid-template-columns:58px minmax(0,1fr)}
.component-manager-grid .component-source-toolbar>.component-upload-trigger{width:58px;min-width:58px}
.component-manager-grid .component-group-title{display:flex;align-items:center;gap:7px}
.component-manager-grid .component-group-title svg{width:17px;height:17px;flex:none}
.cleanup-manager>.step-count{margin-bottom:8px}
.cleanup-manager>h3{margin:5px 0 9px;color:#800020}
.cleanup-manager>.cleanup-intro{max-width:620px;margin:0 auto 16px;line-height:1.5}
.cleanup-manager .panel{margin:0 auto 14px;text-align:left;max-width:100%;box-sizing:border-box}
.cleanup-manager .cleanup-inventory{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:5px 18px;max-height:300px;overflow:auto;padding:10px 12px;margin:10px 0 0;background:#fff;border:1px solid #eee2cc;border-radius:9px}
.cleanup-manager .cleanup-inventory li{overflow-wrap:anywhere}
.cleanup-manager .actions{display:flex;justify-content:center;align-items:stretch;gap:10px}
.cleanup-manager .actions>button{flex:0 1 180px;width:180px;max-width:100%;min-width:0;margin:0}
.cleanup-manager .progress-summary{max-width:100%;margin:0 auto 14px;text-align:left}
.cleanup-manager #cleanupDonePanel{text-align:center}
.cleanup-manager #cleanupDonePanel .actions{justify-content:center}
.component-list li .component-item-meta{display:flex;align-items:center;gap:7px;min-width:0;flex-wrap:wrap}
.component-list li .component-item-kind{font-size:10px;color:#766b5f;background:#f1eadc;border-radius:10px;padding:2px 7px;white-space:nowrap}
.component-list li .component-item-name{overflow-wrap:anywhere}
.transfer-grid .component-manager-message{font-size:12px}
.component-manager-grid .component-group,.component-manager-grid .source-url-wrap,.component-manager-grid input{min-width:0;max-width:100%}
.component-list li{min-width:0;overflow-wrap:anywhere;word-break:break-word}
.step[data-step="8"] .component-manager-head{display:flex;justify-content:flex-start;align-items:center;gap:8px;padding-top:10px;padding-bottom:10px;margin-top:0;margin-bottom:10px}
.step[data-step="8"] .component-back{flex:none;width:34px;height:34px;min-width:34px;padding:0;margin:0;border-radius:8px;font-size:20px;font-weight:800;line-height:1;display:flex;align-items:center;justify-content:center}
.step[data-step="8"] .component-manager-identity{margin:0 auto 0 0;justify-content:flex-start;text-align:left;display:flex;align-items:center;gap:10px;min-width:0}
.step[data-step="8"] .component-manager-platform-meta{align-items:flex-start;text-align:left;display:flex;flex-direction:column;gap:1px;min-width:0}
.step[data-step="8"] .component-manager-grid>.component-group{min-width:0}
.step[data-step="8"] .component-source-toolbar{display:flex;flex-direction:row;flex-wrap:nowrap;align-items:center;gap:8px;width:100%;margin:0 0 12px;padding:9px;border:1px solid #e8c98a;border-radius:10px;background:#fffaf0;box-sizing:border-box}
.step[data-step="8"] .component-source-toolbar>.component-upload-trigger{display:grid;place-items:center;flex:none;width:44px;min-width:44px;height:44px;min-height:44px;margin:0;padding:9px;border-radius:8px;background:#006400;color:#fff}
.step[data-step="8"] .component-source-toolbar>.component-upload-trigger span{display:none}
.step[data-step="8"] .component-source-toolbar>.component-upload-trigger svg{width:23px;height:23px}
.step[data-step="8"] .component-source-toolbar .source-url-wrap{display:flex;align-items:center;flex:1 1 auto;width:auto;min-width:0;border:1px solid #b9a98c;border-radius:8px;background:#fffdf7;overflow:hidden;position:relative}
.step[data-step="8"] .component-source-toolbar .source-url-wrap input[type=url]{flex:1 1 auto;min-width:0;width:100%;margin:0;min-height:44px;padding:9px 8px;border:0;background:transparent;font:14px Arial,sans-serif;box-shadow:none;box-sizing:border-box}
.step[data-step="8"] .component-list li{display:flex;align-items:center;gap:6px;min-width:0}
.step[data-step="8"] .component-list li .component-activate-toggle{flex:none;width:24px;height:24px;min-width:24px;margin:0}
.step[data-step="8"] .component-list li .component-item-meta{flex:1 1 auto;min-width:0;display:flex;align-items:center;gap:6px;flex-wrap:nowrap}
.step[data-step="8"] .component-list li .component-item-name{flex:1 1 auto;min-width:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;overflow-wrap:normal}
.step[data-step="8"] .component-list li .component-item-kind{flex:none}
.step[data-step="8"] .component-list li button.component-remove-item{flex:none;margin-left:0;width:28px;min-width:28px;height:28px;min-height:28px;padding:5px}
.step[data-step="8"] .component-list li button.component-remove-item svg{width:16px;height:16px}
.step[data-step="8"] .component-manager-grid[hidden]{display:none}
.step[data-step="8"] .component-manager-head img{width:52px;height:52px;flex:0 0 52px;object-fit:contain;margin:0}
.step[data-step="8"] .component-manager-platform-meta strong{font-size:20px;line-height:1.15;white-space:nowrap}
.step[data-step="8"] .component-manager-platform-meta span{font-size:12px;color:#766b5d}
.step[data-step="8"] .component-manager-platform-meta small{display:inline-flex;align-items:center;gap:5px;font-size:12px;color:#2e7d32}
.step[data-step="8"] .component-manager-platform-meta small[hidden]{display:none}
.step[data-step="8"] .component-manager-platform-meta small i{width:8px;height:8px;border-radius:50%;background:#2e7d32}
.step[data-step="8"] .platform-tools .component-remove-platform{width:40px;height:40px;min-width:40px;min-height:40px;margin:0;padding:8px;display:flex;align-items:center;justify-content:center;color:#800020;background:#fffaf0;border:1px solid #e8c98a;border-radius:9px}
.step[data-step="8"] .platform-tools .component-remove-platform svg{width:22px;height:22px;display:block}
.platform-tools[hidden],.platform-tools .component-remove-platform[hidden]{display:none}
.cleanup-manager .head-back{left:18px;top:18px}
.cleanup-manager.has-head-back .step-count{margin-left:48px}
.step[data-step="8"] .component-manager-grid[hidden],.step[data-step="8"] .platform-tools[hidden],.step[data-step="8"] .platform-intro[hidden],.step[data-step="8"] .component-platform-info[hidden],.step[data-step="8"] .component-content-loader[hidden]{display:none}
.step[data-step="8"] .component-group{border:1px solid #e8c98a;border-radius:12px;background:#fffaf0;padding:10px;box-sizing:border-box;min-width:0;max-width:100%;overflow:hidden}
.step[data-step="8"] .component-manager-grid{min-width:0;max-width:100%}
.step[data-step="8"] .component-group *{box-sizing:border-box;max-width:100%}
.component-source-toolbar,.source-toolbar{display:flex;flex-wrap:nowrap;align-items:center;width:100%;max-width:100%;box-sizing:border-box;gap:8px}
.component-source-toolbar>.component-url-field,.source-toolbar>.source-url-wrap{flex:1 1 auto;min-width:0;width:auto;max-width:100%}
body:has(.step[data-step="8"].active:not(.intro-mode)) .step[data-step="8"] .component-manager-card{display:block;width:100%;max-width:1000px;margin:0 auto;box-sizing:border-box}
body:has(.step[data-step="8"].active:not(.intro-mode)) .step[data-step="8"] .component-manager-grid,body:has(.step[data-step="8"].active:not(.intro-mode)) .step[data-step="8"] .component-manager-grid.transfer-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;width:100%;max-width:100%;box-sizing:border-box}
body:has(.step[data-step="8"].active:not(.intro-mode)) .step[data-step="8"] .component-manager-grid.transfer-grid{margin-top:12px}
body:has(.step[data-step="8"].active:not(.intro-mode)) .step[data-step="8"] .component-manager-grid>.component-group{grid-column:auto;width:auto;max-width:100%;min-width:0;margin:0;box-sizing:border-box}
.step[data-step="8"] .component-list{max-height:420px;overflow-y:auto;overflow-x:hidden;overscroll-behavior:contain;-webkit-overflow-scrolling:touch;scrollbar-width:thin}
.step[data-step="8"] .component-manager-card,.step[data-step="8"] .component-group{box-shadow:none;filter:none;transform:none}
.component-source-toolbar{display:flex;grid-template-columns:40px minmax(0,1fr);align-items:stretch;gap:6px;width:100%;flex-wrap:nowrap}
.component-source-toolbar>.component-upload-trigger{grid-column:1;grid-row:1;flex:0 0 42px;width:42px;min-width:42px;padding:0}
.component-source-toolbar>.component-url-field{grid-column:2;grid-row:1;width:auto;min-width:0;max-width:100%;flex:1 1 0;display:flex}
.cleanup-manager{width:min(100%,760px);margin:0 auto;padding:18px;background:#fffdf7;border:1px solid #e8c98a;border-radius:14px;box-shadow:0 5px 18px rgba(60,35,20,.08);text-align:center;position:relative}
.component-group{min-width:0;overflow:hidden;min-height:0}
.component-url-field button{flex:0 0 38px;position:static;width:38px;min-width:38px;padding:6px}
.component-manager-grid{grid-template-columns:minmax(0,1fr) minmax(0,1fr)}
.component-url-field input{flex:1 1 0;width:0;min-width:0;box-sizing:border-box}
/* Temizleme */
#cleanupFilter{width:100%;box-sizing:border-box;margin:8px 0}
.cleanup-inventory{max-height:45vh;overflow:auto;padding:0 0 0 22px;margin:10px 0;overflow-wrap:anywhere;font:12px/1.45 Arial,sans-serif}
.cleanup-inventory li{padding:3px 0;border-bottom:1px solid #eee4d2}
.cleanup-inventory .directory{font-weight:700;color:#800020}
.cleanup-inventory .file{color:#29231f}
.cleanup-inventory .link{color:#8b1e1e}
.cleanup-inventory-empty{color:#006400;font-weight:700}
/* Pencereler */
.modal-backdrop{position:fixed;inset:0;z-index:30;background:rgba(30,20,15,.42);display:flex;align-items:center;justify-content:center;padding:18px}
.modal-backdrop[hidden]{display:none}
.modal-panel{width:min(100%,340px);padding:16px;border:1px solid #e8c98a;border-radius:12px;background:#fffaf0;box-shadow:0 12px 40px rgba(0,0,0,.2)}
.modal-panel p{margin:8px 0 14px}
.modal-panel .actions button{margin:0}
.server-check-panel{width:min(100%,560px);max-height:86vh;overflow:auto;padding:16px;border:1px solid #e8c98a;border-radius:12px;background:#fffaf0;box-shadow:0 12px 40px rgba(0,0,0,.2);font:13px/1.5 Arial,sans-serif;color:#29231f}
.server-check-head{display:flex;align-items:center;justify-content:space-between;gap:10px;position:sticky;top:0;z-index:5;background:#fffaf0;padding:10px 0;margin:-6px 0 4px;border-bottom:1px solid #e8c98a}
.server-check-head b{font-size:16px;color:#800020}
.server-check-actions{display:flex;gap:6px;margin-left:auto}
.server-check-actions button{width:34px;min-width:34px;min-height:34px;margin:0;padding:0;font-size:18px;line-height:1}
.server-check-panel h4{margin:14px 0 6px;color:#800020;font-size:14px}
.server-check-panel ul{list-style:none;margin:0;padding:0}
.server-check-panel li{display:flex;justify-content:space-between;gap:12px;padding:4px 0;border-top:1px solid #eee4d2;overflow-wrap:anywhere}
.server-check-panel li span:last-child{text-align:right;font-weight:700}
.server-check-panel li.sc-long{flex-direction:column;align-items:stretch;gap:2px}
.server-check-panel li.sc-long>span:first-child{font-weight:700;color:#800020}
.server-check-panel li.sc-long>span:last-child{text-align:left;overflow-wrap:anywhere}
button,.platform-choice,.source-toolbar,.source-url-wrap,.compare-panel,.panel,.mode-card,.duyuru-alani,input,select,textarea,.modal-panel,.server-check-panel{border-radius:4px}
/* Gece teması */
html[data-theme="dark"],html[data-theme="dark"] body{background:#14100d;color:#f3e5c8}
body[data-theme="dark"]{background:#1d1410;color:#f3e5c8}
body[data-theme="dark"] .brand-header{border-bottom-color:#5c3a2a}
body[data-theme="dark"] .brand-header .brand-title>span,body[data-theme="dark"] .brand-header .brand-title .header-guide,body[data-theme="dark"] .platform-group h4,body[data-theme="dark"] .duyuru-alani{color:#e8b4b8}
body[data-theme="dark"] .header-help .rbak-version,body[data-theme="dark"] .header-help .rbak-theme{color:#e8b4b8}
body[data-theme="dark"] .source-toolbar,body[data-theme="dark"] .compare-panel,body[data-theme="dark"] .panel,body[data-theme="dark"] .mode-card{background:#2a1c16;border-color:#5c3a2a;color:#f3e5c8}
body[data-theme="dark"] .source-url-wrap{background:#1d1410;border-color:#5c3a2a}
body[data-theme="dark"] .source-url-wrap input[type=url]{background:transparent;color:#f3e5c8}
body[data-theme="dark"] .platform-choice{background:linear-gradient(180deg,#33221a,#241711);border-color:#5c3a2a;color:#f3e5c8;box-shadow:0 4px 14px rgba(0,0,0,.5),inset 0 1px 0 rgba(255,235,200,.14)}
body[data-theme="dark"] .platform-choice.selected,body[data-theme="dark"] .platform-choice.compare-selected{border-color:#2e7d32;background:#1e2b1e;color:#a5d6a7}
body[data-theme="dark"] .platform-choice.is-installed{border-color:#c62828;background:#2b1a1a;color:#ef9a9a}
body[data-theme="dark"] .home-tool{background:#2a1c16;border-color:#5c3a2a;color:#e8b4b8}
body[data-theme="dark"] .home-tool.active{background:#800020;color:#fff}
body[data-theme="dark"] input,body[data-theme="dark"] select,body[data-theme="dark"] textarea{background:#1d1410;color:#f3e5c8;border-color:#5c3a2a}
body[data-theme="dark"] .modal-panel,body[data-theme="dark"] .server-check-panel{background:#2a1c16;color:#f3e5c8;border-color:#5c3a2a}
body[data-theme="dark"] .server-check-head{background:#2a1c16;border-bottom-color:#5c3a2a}
body[data-theme="dark"] .platform-choice::after{background:linear-gradient(105deg,transparent,rgba(255,235,200,.22),transparent)}
body[data-theme="dark"] .source-toolbar{box-shadow:0 4px 14px rgba(0,0,0,.45),inset 0 1px 0 rgba(255,235,200,.12)}
/* Ekran boyutları */
@media(max-width:520px){.brand-header span{font-size:17px}.platform-choice[data-platform="grav"] .platform-icon{width:42px;height:42px}.panel,.mode-card{padding:12px}.actions{gap:8px}.actions button,.mode-choice button{padding:10px 7px;font-size:14px}.ana-satir>.home-tools .home-tool{padding:5px}.ana-satir>.home-tools .home-tool svg{width:22px;height:22px}body{padding:16px 12px;overflow-x:hidden;width:min(100% - 24px,1000px);margin:20px auto;box-sizing:border-box}.brand-header{gap:8px;margin-bottom:12px;padding:4px 2px 10px}.brand-header img{width:108px;height:44px}#platformList{grid-template-columns:repeat(5,minmax(0,1fr));gap:3px}.platform-group h4{font-size:11px;margin-bottom:4px;white-space:normal;line-height:1.15}.platform-list{gap:5px}.platform-choice{min-height:78px;padding:4px;gap:3px;border-radius:7px}.platform-icon{width:34px;height:34px}.platform-name{font-size:8.5px;line-height:1.1;overflow-wrap:anywhere;padding:0 2px}}
@media(prefers-reduced-motion:reduce){.component-loader-orbit{animation:none;border-color:#800020}.platform-choice,.home-tool,body{transition:none}.platform-choice::after{display:none}}
@media(max-width:560px){.component-manager-grid .component-source-toolbar{grid-template-columns:58px minmax(0,1fr)}.component-manager-grid .component-source-toolbar>.component-upload-trigger{width:58px;min-width:58px;padding:3px}.component-manager-grid .component-upload-trigger span{font-size:9px;letter-spacing:0}.cleanup-manager .cleanup-inventory{grid-template-columns:1fr;max-height:240px}.cleanup-manager>.cleanup-intro{font-size:12px}.brand-header>span{font-size:clamp(12px,3.4vw,17px);line-height:1.2}.header-donate{padding:6px 5px;font-size:10px;gap:3px}.header-donate svg{width:14px;height:14px}.header-guide{font-size:10px}.component-manager-grid:not(.transfer-grid)>.component-group{padding:7px 5px}.component-manager-grid:not(.transfer-grid) .component-group-title{font-size:13px;gap:4px}.component-manager-grid:not(.transfer-grid) .component-group-title svg{width:14px;height:14px}.component-manager-grid:not(.transfer-grid) .component-source-toolbar .source-url-wrap{width:100%;flex:0 0 auto}.component-manager-grid:not(.transfer-grid) .source-url-wrap input[type=url]{min-height:32px;font-size:10px;padding:4px}.component-manager-grid:not(.transfer-grid) .component-list{padding-left:0}.transfer-grid .transfer-control{padding:10px}.transfer-grid .transfer-control>button{font-size:12px;padding:9px}.cleanup-manager{padding:11px}body{width:min(100% - 12px,1000px);padding:12px 6px;margin:8px auto;box-sizing:border-box}.brand-header{gap:6px;padding:5px 0 10px;flex-wrap:nowrap}.brand-header img{width:clamp(55px,19vw,95px);height:45px}}
@media(max-width:420px){}
@media(max-width:700px){.brand-header .brand-title>span{font-size:clamp(13px,3.8vw,17px)}.brand-header .brand-title .header-guide{font-size:11px}.header-help a.header-donate{padding:5px 8px}.header-help a.header-donate svg{width:36px;height:36px}.step[data-step="8"] .component-manager-grid{gap:6px}.step[data-step="8"] .component-source-toolbar{gap:5px;padding:6px}.step[data-step="8"] .component-source-toolbar>.component-upload-trigger{width:38px;min-width:38px;height:38px;min-height:38px;padding:7px}.step[data-step="8"] .component-source-toolbar>.component-upload-trigger svg{width:20px;height:20px}.step[data-step="8"] .component-source-toolbar .source-url-wrap input[type=url]{min-height:38px;padding:7px 5px;font-size:11px}.step[data-step="8"] .export-row{gap:5px}.step[data-step="8"] .export-row #exportContent{min-height:38px;font-size:12px}.step[data-step="8"] .download-icon{width:38px;min-width:38px;height:38px;min-height:38px;padding:7px}.step[data-step="8"] .download-icon svg{width:20px;height:20px}.step[data-step="8"] .export-check{width:22px;height:22px;min-width:22px}.step[data-step="8"] .component-list li .component-activate-toggle{width:22px;height:22px;min-width:22px}body:has(.step[data-step="8"].active:not(.intro-mode)){width:min(calc(100% - 12px),1000px);padding:12px 6px;margin:8px auto}body:has(.step[data-step="8"].active:not(.intro-mode)) .step[data-step="8"] .component-manager-card{padding:10px}body:has(.step[data-step="8"].active:not(.intro-mode)) .step[data-step="8"] .component-manager-grid,body:has(.step[data-step="8"].active:not(.intro-mode)) .step[data-step="8"] .component-manager-grid.transfer-grid{gap:8px}body:has(.step[data-step="8"].active:not(.intro-mode)) .step[data-step="8"] .component-group{padding:8px}body:has(.step[data-step="8"].active:not(.intro-mode)) .step[data-step="8"] .component-source-toolbar{gap:5px;padding:6px}body:has(.step[data-step="8"].active:not(.intro-mode)) .step[data-step="8"] .component-source-toolbar>.component-upload-trigger{width:38px;min-width:38px;height:38px;min-height:38px;padding:7px}body:has(.step[data-step="8"].active:not(.intro-mode)) .step[data-step="8"] .component-source-toolbar .source-url-wrap{min-width:0}body:has(.step[data-step="8"].active:not(.intro-mode)) .step[data-step="8"] .component-source-toolbar .source-url-wrap input[type=url]{min-width:0;min-height:38px;padding:7px 5px;font-size:11px}.rbak-update-btn{min-height:36px;padding:6px 8px;font-size:11px}.step[data-step="8"] .component-list{max-height:340px}.brand-header{gap:5px;padding:5px 0 10px}.brand-header img{width:clamp(88px,27vw,128px);height:54px}}
@media(max-width:900px){.ana-satir>.home-tools .home-tool svg{width:26px;height:26px}#platformList{grid-template-columns:repeat(5,minmax(0,1fr));gap:4px}.platform-group{min-width:0}.platform-group h4{font-size:12px;white-space:normal;line-height:1.15;margin-bottom:4px}.platform-list{gap:5px}.platform-choice{min-height:82px;padding:5px 3px;min-width:0}.platform-icon{width:44px;height:44px;max-width:100%}.platform-name{font-size:10px;line-height:1.1;word-break:break-word;text-align:center}}
@media (max-width:700px){.component-manager-grid{grid-template-columns:minmax(0,1fr)}.component-group{overflow:hidden}.component-source-toolbar{display:flex;flex-wrap:nowrap;gap:6px}.component-source-toolbar>.component-upload-trigger{flex:0 0 42px;width:42px;min-width:42px}.component-source-toolbar>.component-url-field{flex:1 1 0;width:auto;display:flex}.component-url-field input{flex:1 1 0;width:0;min-width:0;box-sizing:border-box}.component-url-field button{flex:0 0 38px;width:38px;min-width:38px}}
@media (min-width:701px){.component-manager-grid{grid-template-columns:minmax(0,1fr) minmax(0,1fr)}.component-group{overflow:hidden}.component-source-toolbar{display:flex;flex-wrap:nowrap;gap:6px}.component-source-toolbar>.component-upload-trigger{flex:0 0 42px;width:42px;min-width:42px}.component-source-toolbar>.component-url-field{flex:1 1 0;width:auto;display:flex}.component-url-field input{flex:1 1 0;width:0;min-width:0;box-sizing:border-box}.component-url-field button{flex:0 0 38px;width:38px;min-width:38px}}/* Duzeltmeler */
html{background:#FAF3E0}
body{width:min(100% - 24px,1000px);margin:0 auto;padding:12px;box-sizing:border-box;background:#FAF3E0;text-align:left}
.brand-header{width:100%;max-width:1000px;margin:0 auto;box-sizing:border-box;display:flex;align-items:center;gap:10px;flex-wrap:nowrap}
.brand-header .brand-title{flex:1 1 auto;min-width:0}
.header-help{flex:none;display:flex;align-items:center;gap:8px;margin-left:auto}
.step,.panel,.mode-card,.compare-panel,.source-toolbar{text-align:left}
h3,p,li,label{text-align:left}
.platform-choice{padding:2px;gap:2px}
.platform-choice .platform-icon{width:100%;height:auto;max-height:64px;object-fit:contain;margin:0}
.home-tools{display:flex;gap:6px;justify-content:flex-end}
.source-toolbar{display:flex;flex-wrap:nowrap;align-items:center;gap:6px}
.source-toolbar .source-url-wrap{flex:1 1 auto;min-width:0}
.source-toolbar button{flex:none}
#fileManagerPanel button{width:auto}
#fmList{columns:1}
.server-check-head{position:sticky;top:0;z-index:5;margin-top:0}
body[data-theme="dark"]{background:#14100d;color:#f3e5c8}
body[data-theme="dark"] .panel,body[data-theme="dark"] .mode-card,body[data-theme="dark"] .compare-panel,body[data-theme="dark"] .source-toolbar,body[data-theme="dark"] .component-manager-card,body[data-theme="dark"] .component-group,body[data-theme="dark"] .transfer-control{background:#211812;color:#f3e5c8;border-color:#4a3226}
body[data-theme="dark"] .platform-choice{background:#211812;color:#f3e5c8;border-color:#4a3226}
body[data-theme="dark"] input,body[data-theme="dark"] select,body[data-theme="dark"] textarea{background:#14100d;color:#f3e5c8;border-color:#4a3226}
body[data-theme="dark"] .cleanup-inventory li{border-bottom-color:#4a3226}
body[data-theme="dark"] button{background:#3a1414;color:#f3e5c8}


body{margin:0 auto!important;padding:12px!important;box-sizing:border-box}
.brand-header{margin:0 auto 10px!important;max-width:1000px}
.duyuru-alani{position:static!important;transform:none!important;width:auto!important;margin:0 auto 10px!important;max-width:1000px;box-sizing:border-box}
.step{margin-top:0!important}
.platform-tools>*{background:#800020!important;color:#fff!important;border:1px solid #5c0017!important}
.platform-tools>*:nth-child(1){background:#123a6d!important}
.platform-tools>*:nth-child(2){background:#006400!important}
.platform-tools>*:nth-child(4){background:#a00000!important}
.platform-tools svg{color:#fff!important}
.home-tool{background:#800020!important;color:#fff!important}
.home-tool svg{color:#fff!important}
</style></head><body>';
    echo '<header class="brand-header" id="brandHeader"><img width="175" height="64" src="https://raw.githubusercontent.com/rbarut33/RBarut33-tema/main/assets/img/logo.png" alt="RBarut33 logosu" onerror="this.onerror=null;this.src=&quot;https://raw.githubusercontent.com/rbarut33/RBarut33-tema/main/assets/img/icon-192.png&quot;"><div class="brand-title"><span>Aktarma ve Kurulum</span><a class="header-guide" href="https://rbarut33.wordpress.com/2026/12/21/rbarut33ak-aktarma-ve-kurulum-araci/" target="_blank" rel="noopener noreferrer">Rehber</a></div><nav class="header-help" aria-label="Destek ve rehber"><button type="button" class="rbak-theme" id="rbakTheme" title="Gece / gündüz" aria-label="Gece gündüz teması">☾</button><button type="button" class="rbak-version" id="rbakVersion" title="Aynı versiyonu tekrar kur">v' . intdiv(RBAK_FILE_NO,10) . '.' . (RBAK_FILE_NO % 10) . '</button><button type="button" id="rbakUpdateBtn" class="rbak-update-btn" hidden title="Yeni versiyona yükselt">↑ v</button><a class="header-donate" href="https://rbarut33.wordpress.com/destekle/" target="_blank" rel="noopener noreferrer" aria-label="Projeye bağış yaparak destekle" title="Destekle"><svg viewBox="0 0 512 512" aria-hidden="true"><path fill="currentColor" d="M256 416c114.9 0 208-93.1 208-208S370.9 0 256 0S48 93.1 48 208s93.1 208 208 208M233.8 97.4V80.6c0-9.2 7.4-16.6 16.6-16.6h11.1c9.2 0 16.6 7.4 16.6 16.6v17c15.5.8 30.5 6.1 43 15.4c5.6 4.1 6.2 12.3 1.2 17.1L306 145.6c-3.8 3.7-9.5 3.8-14 1c-5.4-3.4-11.4-5.1-17.8-5.1h-38.9c-9 0-16.3 8.2-16.3 18.3c0 8.2 5 15.5 12.1 17.6l62.3 18.7c25.7 7.7 43.7 32.4 43.7 60.1c0 34-26.4 61.5-59.1 62.4v16.8c0 9.2-7.4 16.6-16.6 16.6h-11.1c-9.2 0-16.6-7.4-16.6-16.6v-17c-15.5-.8-30.5-6.1-43-15.4c-5.6-4.1-6.2-12.3-1.2-17.1l16.3-15.5c3.8-3.7 9.5-3.8 14-1c5.4 3.4 11.4 5.1 17.8 5.1h38.9c9 0 16.3-8.2 16.3-18.3c0-8.2-5-15.5-12.1-17.6l-62.3-18.7c-25.7-7.7-43.7-32.4-43.7-60.1c.1-34 26.4-61.5 59.1-62.4M480 352h-32.5c-19.6 26-44.6 47.7-73 64h63.8c5.3 0 9.6 3.6 9.6 8v16c0 4.4-4.3 8-9.6 8H73.6c-5.3 0-9.6-3.6-9.6-8v-16c0-4.4 4.3-8 9.6-8h63.8c-28.4-16.3-53.3-38-73-64H32c-17.7 0-32 14.3-32 32v96c0 17.7 14.3 32 32 32h448c17.7 0 32-14.3 32-32v-96c0-17.7-14.3-32-32-32"/></svg></a></nav></header>';
    echo '<div id="duyuruAlani" class="duyuru-alani" role="status" aria-live="polite" hidden></div>';
    echo '<script>(function(){
var KEY="rbakSonHata";
function goster(m){var k=document.getElementById("duyuruAlani");if(!k||!m)return;k.textContent=String(m);k.hidden=false;k.style.cursor="pointer";k.title="Kapatmak için dokunun";k.onclick=function(){k.hidden=true;};k.scrollIntoView({block:"nearest"});}
window.alert=function(m){goster(m);try{sessionStorage.setItem(KEY,String(m));setTimeout(function(){sessionStorage.removeItem(KEY);},3000);}catch(e){}};
try{var eski=sessionStorage.getItem(KEY);if(eski){sessionStorage.removeItem(KEY);goster(eski);}}catch(e){}
window.addEventListener("error",function(e){if(e.message)goster("Hata: "+e.message+(e.lineno?" (satır "+e.lineno+")":""));});
window.addEventListener("unhandledrejection",function(e){var r=e.reason;goster("Hata: "+((r&&r.message)||r));});
var asil=window.fetch;
window.fetch=function(){var a=arguments;return asil.apply(this,a).then(function(r){
if(String((a[0]&&a[0].url)||a[0]).indexOf(location.host)===-1&&/^https?:/.test(String(a[0])))return r;
if(r.status>=500)goster("Sunucu hatası: HTTP "+r.status);
if(a[1]&&a[1].method==="POST")r.clone().text().then(function(t){var m=t.match(/^ERROR:[0-9]+:(.*)$/m);if(m){goster(m[1]);return;}try{var j=JSON.parse(t);if(j&&j.ok===false&&!j.untested)goster(j.message||j.error);}catch(e){}}).catch(function(){});
return r;},function(err){if(!err||err.name!=="AbortError")goster("Bağlantı hatası: "+((err&&err.message)||err));throw err;});};
})();</script>';


    echo '<form id="installer" autocomplete="off" enctype="multipart/form-data"><input type="hidden" name="csrf" value="' . $csrf . '"><input type="hidden" name="rbarut33_sid" value="' . $sessionId . '"><input type="hidden" id="selected_platform" name="selected_platform" value="' . htmlspecialchars($defaultPlatform, ENT_QUOTES, 'UTF-8') . '"><input type="hidden" id="updateCustom" name="update_custom" value=""><input type="hidden" id="initialInstalledPlatforms" value="' . $initialInstalledJson . '"><input type="hidden" id="initialPartialInstallations" value="' . $initialPartialJson . '">';
    echo '<section class="step active" data-step="1"><div class="ana-satir"><div class="secim-alani"><div class="source-toolbar" id="packageSourceToolbar"><input type="hidden" id="packageSourceState" value="' . htmlspecialchars((string)(($_SESSION['package_source']['type']??'')), ENT_QUOTES, 'UTF-8') . '"><button type="button" class="source-upload-trigger" id="choosePackageFile" aria-label="Özel ZIP dosyası seç" title="Özel ZIP dosyası seç"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V3m0 0L7.5 7.5M12 3l4.5 4.5M4 15v5h16v-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></button><div class="source-url-wrap"><input type="url" id="packageSourceUrl" name="package_source_url" inputmode="url" placeholder="ZIP veya tekil sayfa bağlantısını yapıştırın" aria-label="ZIP bağlantısı (HTTPS)" autocomplete="off" autocapitalize="off" spellcheck="false" data-lpignore="true" data-1p-ignore data-form-type="other"><button class="rbak-s1" type="button" id="checkPackageUrl" aria-label="ZIP bağlantısını kontrol et" title="Bağlantıyı kontrol et" title="Kontrol" aria-label="Kontrol"><svg class="test-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7.5a11 11 0 0 1 15 0"/><path d="M7 10.5a7 7 0 0 1 10 0"/><path d="M10.8 13.2l-2.5 2.5a3.2 3.2 0 1 0 4.5 4.5l2.5-2.5"/><path d="M13.2 17.8l2.5-2.5a3.2 3.2 0 1 0-4.5-4.5l-2.5 2.5"/></svg></button></div><button type="button" class="source-help-trigger" id="packageSourceHelpButton" aria-label="Paket kaynağı hakkında bilgi" aria-expanded="false" aria-controls="packageSourceHelp">?</button><div class="source-help-popover" id="packageSourceHelp" role="note" hidden><strong>Paket aktarma</strong><p>Soldaki simgeyle cihazınızdan, yanındaki alanla bağlantıdan yükleyebilirsiniz. ZIP paketi de olur, tekli sayfa da: tek bir HTML/PHP dosyası (adı ne olursa olsun index yapılır) yüklenebilir. GitHub, GitLab, Bitbucket ve Codeberg adresleri de kullanılabilir.</p><p>Bağlantı herkese açık ve doğrudan indirilebilir olmalı. Doğruysa yeşil tik, yanlışsa kırmızı çarpı görünür.</p></div><input type="file" id="packageSourceFile" name="package_source_file" accept=".zip,.html,.htm,.php,.shtml,.xhtml,.txt" hidden><p id="packageSourceStatus" class="source-status" role="status" aria-live="polite" hidden></p></div><div id="serverCheckModal" class="modal-backdrop" hidden><div class="server-check-panel" role="dialog" aria-modal="true" aria-labelledby="serverCheckTitle"><div class="server-check-head"><b id="serverCheckTitle">Sunucu kontrol</b><span class="server-check-actions"><button type="button" id="serverCheckCopy" title="Raporu kopyala" aria-label="Raporu kopyala">⎘</button><button type="button" id="serverCheckDownload" title="Raporu indir" aria-label="Raporu indir">↓</button><button type="button" id="serverCheckClose" aria-label="Kapat">×</button></span></div><p id="serverCheckStatus">Kontrol ediliyor…</p><input class="rbak-s2" type="search" id="serverCheckFilter" hidden placeholder="Ara: örn. exec, curl, memory"><div id="serverCheckBody"></div><div class="actions"><button type="button" id="serverCheckRun">Kontrol Et</button></div></div></div><div class="platform-scroll"><div id="platformList">
<div class="platform-group"><h4>CMS</h4><div class="platform-list">
<div class="platform-choice" role="button" tabindex="0" data-platform="wordpress"><img class="platform-icon" src="https://cdn.simpleicons.org/wordpress/21759B" alt="WordPress logosu" loading="lazy" referrerpolicy="no-referrer"><span class="platform-name">WordPress</span></div>
<div class="platform-choice" role="button" tabindex="0" data-platform="drupal"><img class="platform-icon" src="https://cdn.simpleicons.org/drupal/0678BE" alt="Drupal logosu" loading="lazy" referrerpolicy="no-referrer"><span class="platform-name">Drupall</span></div>
<div class="platform-choice" role="button" tabindex="0" data-platform="joomla"><img class="platform-icon" src="https://cdn.simpleicons.org/joomla/F44321" alt="Joomla logosu" loading="lazy" referrerpolicy="no-referrer"><span class="platform-name">Joomla</span></div>
<div class="platform-choice" role="button" tabindex="0" data-platform="processwire"><img class="platform-icon" src="https://www.google.com/s2/favicons?domain=processwire.com&sz=128" alt="ProcessWire logosu" loading="lazy" referrerpolicy="no-referrer"><span class="platform-name">ProcessWire</span></div> <div class="platform-choice" role="button" tabindex="0" data-platform="concrete"><img class="platform-icon" src="https://cdn.jsdelivr.net/gh/gilbarbara/logos@main/logos/concretecms-icon.svg" alt="Concrete logosu" loading="lazy" referrerpolicy="no-referrer"><span class="platform-name">Concrete</span></div></div></div>
<div class="platform-group"><h4>Blog</h4><div class="platform-list"><div class="platform-choice" role="button" tabindex="0" data-platform="grav"><img class="platform-icon" src="https://getgrav.org/user/pages/media/grav-symbol.svg" alt="Grav logosu" loading="lazy" decoding="async"><span class="platform-name">Grav</span></div><div class="platform-choice" role="button" tabindex="0" data-platform="piwigo"><img class="platform-icon" src="https://cdn.simpleicons.org/piwigo/FF7700" alt="Piwigo logosu" loading="lazy" referrerpolicy="no-referrer"><span class="platform-name">Piwigo</span></div></div></div>
<div class="platform-group"><h4>Forum</h4><div class="platform-list"><div class="platform-choice" role="button" tabindex="0" data-platform="phpbb"><img class="platform-icon" src="https://www.google.com/s2/favicons?domain=phpbb.com&sz=128" alt="phpBB logosu" loading="lazy" referrerpolicy="no-referrer"><span class="platform-name">phpBB</span></div><div class="platform-choice" role="button" tabindex="0" data-platform="smf"><img class="platform-icon" src="data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20100%20100%22%3E%3Cpath%20d%3D%22M8%2038%20L92%2014%20L95%2022%20L11%2046%20Z%22%20fill%3D%22%234a4a4a%22%2F%3E%3Cpath%20d%3D%22M50%2034%20L78%2084%20L22%2084%20Z%22%20fill%3D%22%234a4a4a%22%2F%3E%3Ccircle%20cx%3D%2250%22%20cy%3D%2246%22%20r%3D%224%22%20fill%3D%22%23FAF3E0%22%2F%3E%3C%2Fsvg%3E" alt="SMF logosu" loading="lazy" referrerpolicy="no-referrer"><span class="platform-name">SMF</span></div><div class="platform-choice" role="button" tabindex="0" data-platform="mybb"><img class="platform-icon" src="https://cdn.jsdelivr.net/gh/glincker/thesvg@main/public/icons/mybb/default.svg" alt="MyBB logosu" loading="lazy" referrerpolicy="no-referrer"><span class="platform-name">MyBB</span></div></div></div>
<div class="platform-group"><h4>Ticaret</h4><div class="platform-list">
<div class="platform-choice" role="button" tabindex="0" data-platform="prestashop"><img class="platform-icon" src="https://cdn.simpleicons.org/prestashop/DF0067" alt="PrestaShop logosu" loading="lazy" referrerpolicy="no-referrer"><span class="platform-name">PrestaShop</span></div>
<div class="platform-choice" role="button" tabindex="0" data-platform="opencart"><img class="platform-icon" src="https://upload.wikimedia.org/wikipedia/commons/1/1a/OpenCart_icon.svg" alt="OpenCart logosu" loading="lazy" referrerpolicy="no-referrer"><span class="platform-name">OpenCart</span></div> <div class="platform-choice" role="button" tabindex="0" data-platform="abantecart"><img class="platform-icon" src="https://www.google.com/s2/favicons?domain=abantecart.com&sz=128" alt="AbanteCart logosu" loading="lazy" referrerpolicy="no-referrer"><span class="platform-name">AbanteCart</span></div></div></div>
<div class="platform-group"><h4>Eğitim</h4><div class="platform-list"><div class="platform-choice" role="button" tabindex="0" data-platform="moodle"><img class="platform-icon" src="https://cdn.simpleicons.org/moodle/F98012" alt="Moodle logosu" loading="lazy" referrerpolicy="no-referrer"><span class="platform-name">Moodle</span></div></div></div>
</div></div></div><div class="home-tools"><button type="button" id="compareToggle" class="home-tool" aria-label="Karşılaştır" title="Karşılaştır" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v18M5 21h14M12 6H5m7 0h7M5 6l-2.5 6a3.5 3.5 0 0 0 5 0L5 6Zm14 0-2.5 6a3.5 3.5 0 0 0 5 0L19 6Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button><button type="button" class="home-tool" id="cleanupButton" aria-label="Dosya yöneticisi" title="Dosya yöneticisi"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></button><button type="button" class="home-tool" id="serverCheckButton" aria-label="Sunucu kontrol" title="Sunucu kontrol"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="7" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><rect x="3" y="13" width="18" height="7" rx="2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M7 7.5h.01M7 16.5h.01" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"/></svg></button></div></div><div class="compare-panel" id="comparePanel" hidden><table><thead><tr><th></th><th id="compareNameA"></th><th id="compareNameB"></th></tr></thead><tbody id="compareBody"></tbody></table></div><ul class="check-list" id="preflightChecks" hidden><li>Sunucu kontrolü başlatılıyor...</li></ul><p id="preflightStatus" role="status" hidden></p><div id="preflightProgress" hidden><div class="rbak-s3"><div class="rbak-s4" id="preflightBar"></div></div><p class="rbak-s5" id="preflightPercent">Kontrol ediliyor... %0</p></div><div class="actions"><button type="button" class="secondary back" data-back="1" disabled>Geri</button><span id="packageSourceValidation" class="source-validation" role="status" aria-live="polite" hidden></span><button type="button" class="next rbak-s6" data-next="2" id="preflightNext" disabled title="İleri" aria-label="İleri">▶</button></div></section>';
    echo '<div id="platformConfirm" class="modal-backdrop" hidden><div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="platformConfirmTitle"><b id="platformConfirmTitle">Kurulum onayı</b><p id="platformConfirmText"></p><div class="actions"><button type="button" class="secondary" id="cancelPlatformChange">Vazgeç</button><button type="button" id="confirmPlatformChange">Evet, devam et</button></div></div></div>';
    echo '<section class="step" data-step="2"><div class="step-count">AŞAMA 2 / 4</div><p class="step-help">Seçilen platform: <strong id="selectedPlatformStep2">Henüz seçilmedi</strong></p><h3 class="rbak-s7">Kurulum hazırlığı<span class="rbak-s8" id="copyPreflightSlot"></span></h3><p id="prepText">Platforma ait kurulum hazırlıkları tamamlanır.</p>';
    
    echo '<div class="actions"><button type="button" class="secondary back" data-back="1">Geri</button></div></section>';
    echo '<section class="step" data-step="3"><div class="step-count">AŞAMA 3 / 4</div><p class="step-help">Kurulacak platform: <strong id="selectedPlatformStep3">Henüz seçilmedi</strong></p><h3>Aktarma ve Kurulum</h3>';
    echo '<p>Paket indirilip dosyalar köke yerleştirilir. Sayfayı kapatmayın.<br><b>Başlatmak için yeşil ▶ tuşuna basın.</b></p>';
    
    echo '<div class="track overall-track" role="progressbar" aria-label="Toplam kurulum ilerlemesi" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><div class="fill" id="overallProgressBar"></div></div>';
    echo '<button type="button" class="secondary back" data-back="2" id="backToOptions">Geri</button><div class="log-head rbak-s9"><b class="rbak-s10">İşlem kayıtları</b><span id="overallProgressPct" class="stage-percent rbak-s11">%0</span><button class="rbak-s6" id="start" type="submit" title="Kurulumu başlat" aria-label="Kurulumu başlat">▶</button><button type="button" id="copyLogs" class="secondary rbak-s6" hidden title="Hata kayıtlarını kopyala" aria-label="Hata kayıtlarını kopyala">⎘</button></div><pre id="log">Kurulum başlatılmaya hazır.</pre></section>';
    echo '<section class="step" data-step="5"><input type="hidden" name="confirm_remove" value="yes"><div class="step-count">KALDIRMA İŞLEMİ</div><div class="mode-card"><h3><span id="removeConfirmPlatform">Kurulu platform</span> kaldırılsın mı?</h3><p>Bu işlem, bu kurulum aracının bulunduğu yayın dizinindeki kurulum dosyalarını ve klasörlerini kaldırır. İşlem geri alınamaz.</p></div><div class="progress-summary" id="removeProgress" hidden><strong id="removeProgressTitle">Temizleniyor... %0</strong><span id="removeProgressDetail">Silme işlemi bekleniyor.</span><div class="track"><div class="fill" id="removeProgressBar"></div></div></div><div class="actions"><button type="button" class="secondary" id="backFromRemove">Geri</button><button class="rbak-s6" type="button" id="confirmRemove" title="Kaldırmayı başlat" aria-label="Kaldırmayı başlat"><svg class="broom-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 11 20 4"/><path d="m13 11-4.5.5L4 16l4 4 4.5-4.5L13 11Z"/><path d="m6 14 4 4M8.5 12.5l3 3"/></svg></button></div><pre id="removeLog" hidden></pre></section>';
    echo '<section class="step" data-step="6"><div class="rbak-s12"><button type="button" class="back rbak-s13" data-back="1" aria-label="Geri" title="Geri">&lt;</button><h3 class="rbak-s14">Kaldırma işlemi tamamlandı.</h3></div><p>Yeni bir platform yüklemek için devam edebilirsiniz.</p><div class="actions"><button type="button" id="selectNewPlatform">Yeni platform seç</button></div></section>';
    $customFile=TARGET_DIR.DIRECTORY_SEPARATOR.'.rbarut33-custom.php';
    if(is_file($customFile)){
        $c=(array)(include $customFile);$h=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');
        echo '<section class="step" data-step="9"><div class="step-count">ÖZEL PAKET</div><h3 id="customName">'.$h($c['name']??'Özel paket').'</h3><div class="panel rbak-s15"><p>Kaynak: '.(!empty($c['url'])?'<a href="'.$h($c['url']).'" target="_blank" rel="noopener noreferrer">'.$h($c['url']).'</a>':'Yüklenen ZIP dosyası').'</p>'.(!empty($c['size'])?'<p>Boyut: '.$h(number_format((int)$c['size'])).' bayt</p>':'').'<p>Kurulum tarihi: '.$h($c['date']??'').'</p><p><a href="./" target="_blank" rel="noopener">Siteyi aç</a></p></div><div class="actions"><button type="button" class="secondary" id="backCustom">Geri</button><button type="button" class="danger" id="removeCustom">Paketi kaldır</button></div></section>';
    }
    echo '<section class="step" data-step="10"><div class="step-count">ONARIM</div><h3>Eksik dosyaları geri yükle</h3><div class="panel rbak-s15"><p id="repairStatus">Önce tarayın. Tarama hiçbir dosyayı değiştirmez.</p><label><input type="checkbox" id="repairReplace"> Değiştirilmiş çekirdek dosyaları da yenile (eskisi yedeklenir)</label><ul class="rbak-s16" id="repairList"></ul></div><div class="actions"><button type="button" class="secondary" id="repairBack">Geri</button><button class="rbak-s6" type="button" id="repairScan" title="Tara" aria-label="Tara">⌕</button><button class="rbak-s6" type="button" id="repairRun" disabled title="Geri yükle" aria-label="Geri yükle">↻</button></div><p><label><input type="checkbox" id="repairForce"> Versiyon farklı olsa da güncelle (veritabanı yedeği aldım)</label></p><p><button class="rbak-s6" type="button" id="repairAll" title="Güncelle" aria-label="Güncelle">↑</button></p><p id="repairNote">Güncelleme en son resmî paketin bütün dosyalarını yazar. Veritabanı, içerikler, ayarlar ve kendi tema ile eklentileriniz korunur. Bazı platformlarda sonrasında kendi panelindeki veritabanı güncelleme ekranını da çalıştırmanız gerekebilir.</p></section>';
    echo '<section class="step" data-step="7"><div class="cleanup-manager"><div class="rbak-s12"><button type="button" class="component-back rbak-s13" id="backFromCleanup" aria-label="Geri" title="Geri">&lt;</button><div class="step-count rbak-s17">DOSYA YÖNETİCİSİ</div><button class="rbak-s18" type="button" id="openCleanupConfirm" hidden disabled title="Temizliği başlat" aria-label="Temizliği başlat"><svg class="broom-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 11 20 4"/><path d="m13 11-4.5.5L4 16l4 4 4.5-4.5L13 11Z"/><path d="m6 14 4 4M8.5 12.5l3 3"/></svg></button></div><h3>Dosya yöneticisi</h3><p class="cleanup-intro">Yayın dizinindeki dosya ve klasörler taranır. İşlem öncesinde silinecek içerik listelenir; yalnızca <code>RBarut33AK.php</code> kurulum aracı korunur. Temizleme işlemi geri alınamaz.</p><div class="panel"><strong id="cleanupInventorySummary">Dosya ve klasörler taranıyor...</strong><div class="rbak-s19"><input class="rbak-s20" type="search" id="cleanupFilter" placeholder="Dosya veya klasör ara, seçip sil" aria-label="Dosya veya klasör ara"><button class="rbak-s21" type="button" id="deleteSelectedCleanup" hidden title="Seçilileri sil" aria-label="Seçilileri sil"><svg class="broom-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="m6 6 1 14h10l1-14"/><path d="M10 11v6M14 11v6"/></svg></button></div><div id="cleanupScanProgress" hidden><div class="rbak-s22"><div class="rbak-s23" id="cleanupScanBar"></div></div><p class="rbak-s24" id="cleanupScanPercent">Taranıyor...</p></div><ul id="cleanupInventoryList" class="cleanup-inventory"><li>Sunucu yanıtı bekleniyor.</li></ul><p id="cleanupInventoryStatus" role="status"></p><p class="rbak-s25"><a class="rbak-s26" href="#" id="cleanupRescan">↻ Yeniden kontrol et</a></p></div><div id="cleanupProgressPanel" class="progress-summary" hidden><strong id="cleanupProgressTitle">Temizleme başlatılıyor...</strong><span id="cleanupProgressDetail">Dosyalar kaldırılıyor.</span></div><div class="actions rbak-s27" id="cleanupActions"></div><div id="cleanupDonePanel" hidden><p class="rbak-s28">Temizleme işlemi tamamlandı. Kurulum aracı korundu.</p></div></div></section>';
    echo '<div id="cleanupConfirmModal" class="modal-backdrop" hidden><div class="modal-panel" role="dialog" aria-modal="true" aria-labelledby="cleanupConfirmTitle"><b id="cleanupConfirmTitle">Tüm site dosyaları kaldırılsın mı?</b><p>Bu işlem yayın dizinindeki listelenen bütün dosya ve klasörleri kalıcı olarak siler. Yalnızca RBarut33AK.php kurulum aracı korunur. İşlem geri alınamaz. Devam etmek istediğinizi onaylayın.</p><div class="actions"><button type="button" class="secondary" id="cancelCleanupConfirm">Vazgeç</button><button class="rbak-s6" type="button" id="confirmCleanupStart" title="Evet, temizle" aria-label="Evet, temizle"><svg class="broom-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 11 20 4"/><path d="m13 11-4.5.5L4 16l4 4 4.5-4.5L13 11Z"/><path d="m6 14 4 4M8.5 12.5l3 3"/></svg></button></div></div></div>';
    echo '<section class="step" data-step="4"><div class="rbak-s29"><button type="button" class="secondary back rbak-s30" data-back="1" aria-label="Ana sayfaya dön" title="Ana sayfaya dön">&lt;</button><h3 class="rbak-s31">Tebrikler, <span id="installedPlatformName">Platform</span> kuruldu!</h3><button class="rbak-s32" type="button" id="goManager" aria-label="Yönetim paneline geç" title="Yönetim paneline geç" onclick="openComponentManager(selectedPlatform)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h9M17 7h3M4 17h3M11 17h9"/><circle cx="15" cy="7" r="2.2"/><circle cx="9" cy="17" r="2.2"/></svg></button><button class="rbak-s33" type="button" id="goSite" aria-label="Kayıt işlemine geç" title="Kayıt işlemine geç" onclick="goToSite()"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="10" cy="8" r="3.5"/><path d="M3.5 20c.8-3.4 3.4-5 6.5-5 1.5 0 2.9.4 4 1.2M18 15v6M15 18h6"/></svg></button></div><p id="installedSummaryText"><strong id="installedPlatformSummary">Seçilen platform</strong> platformunun tam kurulum paketi yayın dizinine aktarıldı.</p><p class="step-help">Yukarıdan seç: ayar simgesi yönetim, kişi simgesi kayıt.</p></section>';
    echo '</form>';
    echo '<section class="step" data-step="8"><div class="component-manager" id="componentManager"><div class="component-manager-card"><div class="component-manager-head"><button type="button" class="component-back" id="backComponentManager" aria-label="Platformlara geri dön" title="Platformlara geri dön">&lt;</button><div class="component-manager-identity"><img class="rbak-s34" id="componentManagerLogo" alt="" width="52" height="52"><div class="component-manager-platform-meta"><strong id="componentManagerTitle">Platform</strong><span id="managerSubtitle">Kurulum platformu</span><small id="componentInstalledBadge"><i aria-hidden="true"></i> Kurulu</small></div></div><span class="platform-tools"><a class="component-remove-platform rbak-s35" id="openSiteEye" href="./" target="_blank" rel="noopener" aria-label="Siteyi aç" title="Siteyi aç"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" fill="none" stroke="currentColor" stroke-width="1.8"/></svg></a><button type="button" class="component-remove-platform" id="repairPlatform" aria-label="Eksik dosyaları onar" title="Eksik ve bozuk dosyaları geri yükle"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11a8 8 0 0 0-14-4L4 9m0-5v5h5M4 13a8 8 0 0 0 14 4l2-2m0 5v-5h-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button><button type="button" class="component-remove-platform" id="updatePlatform" aria-label="Platformu güncelle" title="En son versiyona güncelle"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5m0 0-6 6m6-6 6 6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button><button type="button" class="danger component-remove-platform" id="removeInstalledPlatform" aria-label="Platform kurulumunu kaldır" title="Platformu ve bileşenlerini kaldır"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3m-9 0 1 13h10l1-13M10 11v5m4-5v5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></button></span></div><div class="component-platform-info platform-intro" id="componentPlatformInfo"><h4 id="componentPlatformInfoName">Platform bilgileri</h4><p class="rbak-s36" id="componentPlatformInfoDescription"></p><small id="componentPlatformInfoVersion"></small></div><div class="platform-intro" id="platformIntro" hidden><div id="platformIntroAbout"></div><label class="platform-intro-lang"><button type="button" id="introInstallBtn" class="green intro-install-icon rbak-s37" aria-label="Kur" title="Kur"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.5 20 7v6l-8 4.5L4 13V7l8-4.5ZM4 7l8 4.5L20 7M12 11.5v6M3 21h18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Kur</span></button></label><p class="platform-intro-note" id="platformIntroNote"></p></div><div class="component-content-loader" id="componentContentLoader" hidden><span class="component-loader-orbit" aria-hidden="true"></span><span id="componentContentLoaderText">İçerik güncelleniyor...</span></div><div class="component-manager-grid"><section class="component-group" id="themePanel"><h3 class="component-group-title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 1 0 0 18h1.2a1.8 1.8 0 0 0 1.3-3.1 1.7 1.7 0 0 1 1.2-2.9H18a3 3 0 0 0 3-3c0-5-4-9-9-9Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="7.5" cy="11" r="1" fill="currentColor"/><circle cx="10" cy="7.5" r="1" fill="currentColor"/><circle cx="15" cy="8" r="1" fill="currentColor"/><circle cx="17" cy="12" r="1" fill="currentColor"/></svg><span id="themePanelTitle">Temalar</span></h3><div class="source-toolbar component-source-toolbar"><button type="button" class="source-upload-trigger component-upload-trigger" id="chooseThemeFile" aria-label="Tema ZIP dosyası seç" title="Tema ZIP dosyası seç"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V3m0 0L7.5 7.5M12 3l4.5 4.5M4 15v5h16v-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Yükle</span></button><div class="source-url-wrap component-url-field"><input type="url" id="themeUrlInput" placeholder="Tema ZIP bağlantısını yapıştırın" aria-label="Tema ZIP veya URL bağlantısı" autocomplete="off" autocapitalize="off" spellcheck="false" data-lpignore="true" data-1p-ignore data-form-type="other"><button class="rbak-s1" type="button" id="themeUrlCheck" title="Kontrol" aria-label="Kontrol"><svg class="test-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7.5a11 11 0 0 1 15 0"/><path d="M7 10.5a7 7 0 0 1 10 0"/><path d="M10.8 13.2l-2.5 2.5a3.2 3.2 0 1 0 4.5 4.5l2.5-2.5"/><path d="M13.2 17.8l2.5-2.5a3.2 3.2 0 1 0-4.5-4.5l-2.5 2.5"/></svg></button></div><input type="file" id="themeZipInput" accept=".zip,application/zip,application/x-zip-compressed" hidden></div><p class="component-manager-message" id="themeManagerMessage"></p><ul class="component-list" id="themeComponentList"><li class="component-empty">Yüklenmiş tema bulunamadı.</li></ul></section><section class="component-group" id="pluginPanel"><h3 class="component-group-title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 4a2 2 0 1 1 4 0v2h3a2 2 0 0 1 2 2v3h2a2 2 0 1 1 0 4h-2v3a2 2 0 0 1-2 2h-3v-2a2 2 0 1 0-4 0v2H6a2 2 0 0 1-2-2v-3h2a2 2 0 1 0 0-4H4V8a2 2 0 0 1 2-2h3V4Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg><span id="pluginPanelTitle">Eklentiler</span></h3><div class="source-toolbar component-source-toolbar"><button type="button" class="source-upload-trigger component-upload-trigger" id="choosePluginFile" aria-label="Eklenti ZIP dosyası seç" title="Eklenti ZIP dosyası seç"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V3m0 0L7.5 7.5M12 3l4.5 4.5M4 15v5h16v-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Yükle</span></button><div class="source-url-wrap component-url-field"><input type="url" id="pluginUrlInput" placeholder="Eklenti ZIP bağlantısını yapıştırın" aria-label="Eklenti ZIP veya URL bağlantısı" autocomplete="off" autocapitalize="off" spellcheck="false" data-lpignore="true" data-1p-ignore data-form-type="other"><button class="rbak-s1" type="button" id="pluginUrlCheck" title="Kontrol" aria-label="Kontrol"><svg class="test-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4.5 7.5a11 11 0 0 1 15 0"/><path d="M7 10.5a7 7 0 0 1 10 0"/><path d="M10.8 13.2l-2.5 2.5a3.2 3.2 0 1 0 4.5 4.5l2.5-2.5"/><path d="M13.2 17.8l2.5-2.5a3.2 3.2 0 1 0-4.5-4.5l-2.5 2.5"/></svg></button></div><input type="file" id="pluginZipInput" accept=".zip,application/zip,application/x-zip-compressed" hidden></div><p class="component-manager-message" id="pluginManagerMessage"></p><ul class="component-list" id="pluginComponentList"><li class="component-empty">Yüklenmiş eklenti bulunamadı.</li></ul></section></div><div class="component-manager-grid transfer-grid"><section class="component-group transfer-section" id="importSection"><h3 class="component-group-title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12m0 0-4.5-4.5M12 15l4.5-4.5M4 15v5h16v-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>İçe Aktar</h3>
<section class="transfer-control" id="importPanel"><strong>İçerikler · XML / JSON</strong><div class="source-toolbar component-source-toolbar"><button type="button" class="source-upload-trigger component-upload-trigger" id="chooseImportFile" aria-label="XML veya JSON dosyası yükle" title="XML veya JSON dosyası yükle"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V3m0 0L7.5 7.5M12 3l4.5 4.5M4 15v5h16v-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Yükle</span></button><div class="source-url-wrap component-url-field"><input type="url" id="importUrlInput" placeholder="XML / JSON bağlantısını yapıştırın" aria-label="XML veya JSON dosyası bağlantısı" autocomplete="off" autocapitalize="off" spellcheck="false" data-lpignore="true" data-1p-ignore data-form-type="other"><button class="rbak-s6" type="button" id="importUrlRun" title="Aktar" aria-label="Aktar">↓</button></div><input type="file" id="importFileInput" accept=".xml,.json,application/xml,text/xml,application/json" hidden></div><p class="component-manager-message" id="importManagerMessage"></p></section>
<section class="transfer-control" id="siteBackupPanel"><strong>Site yedeği · ZIP / SQL</strong><div class="source-toolbar component-source-toolbar"><button type="button" class="source-upload-trigger component-upload-trigger" id="backupChooseFile" aria-label="ZIP veya SQL yedeği yükle" title="ZIP veya SQL yedeği yükle"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V3m0 0L7.5 7.5M12 3l4.5 4.5M4 15v5h16v-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span>Yükle</span></button><div class="source-url-wrap component-url-field"><input type="url" id="backupUrlInput" placeholder="ZIP / SQL yedek bağlantısını yapıştırın" aria-label="Site yedeği bağlantısı" autocomplete="off" autocapitalize="off" spellcheck="false" data-lpignore="true" data-1p-ignore data-form-type="other"><button class="rbak-s6" type="button" id="backupUrlRun" title="Aktar" aria-label="Aktar">↓</button></div><input type="file" id="backupFileInput" accept=".zip,.sql,application/zip,application/sql" hidden></div><label id="backupConfirmArea" class="transfer-control"><input type="checkbox" id="backupConfirm"> İçe aktarmanın mevcut veritabanı ve dosyaların üzerine yazacağını anlıyorum (önce otomatik güvenlik yedeği alınır)</label><p class="component-manager-message" id="backupMessage"></p></section></section>
<section class="component-group transfer-section" id="exportSection"><h3 class="component-group-title"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 15V3m0 0L7.5 7.5M12 3l4.5 4.5M4 15v5h16v-5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>Dışa Aktar</h3><section class="transfer-control" id="contentExportControls"><strong>İçerikler</strong><div class="export-row"><select id="exportContent" aria-label="Dışa aktarılacak içerik"><option value="post">Yazılar</option><option value="page">Sayfalar</option><option value="all">Tüm içerik</option></select><button type="button" id="exportRun" class="download-icon" title="XML olarak indir" aria-label="XML olarak indir">↓</button></div><small class="export-note">İndirmek istediğiniz içeriği seçin, XML formatında iner.</small></section><section class="transfer-control" id="backupExportControls"><strong>Site yedeği</strong><div class="export-row"><button type="button" id="backupExportRun" class="download-icon" title="ZIP olarak indir" aria-label="ZIP olarak indir">↓</button><label class="export-check-text" for="backupWithCode">Tema ve eklentileri de dahil et</label><input type="checkbox" id="backupWithCode" class="export-check"></div><small class="export-note">Veritabanı ve dosyalar ZIP formatında iner.</small></section></section></div></div></div></section>';


    echo '<script>
    const form=document.getElementById("installer"),log=document.getElementById("log"),btn=document.getElementById("start");
    const steps=[...document.querySelectorAll(".step")];
    const overallProgressBar=document.getElementById("overallProgressBar"),overallProgressPct=document.getElementById("overallProgressPct");
    const progressTitle=null,progressDetail=null;
    const actionField=document.createElement("input");actionField.type="hidden";actionField.name="action";actionField.value="install";form.appendChild(actionField);
    const platformField=document.getElementById("selected_platform"),platformModal=document.getElementById("platformConfirm");
    let selectedPlatform=platformField.value,pendingPlatform="",preflightPassed=false;
    const platformNames={custom:"Özel ZIP",customupload:"Özel Yükleme",customlink:"Özel Bağlantı",drupal:"Drupall",grav:"Grav",joomla:"Joomla",moodle:"Moodle",opencart:"OpenCart",phpbb:"phpBB",smf:"SMF",concrete:"Concrete",mybb:"MyBB",abantecart:"AbanteCart",piwigo:"Piwigo",prestashop:"PrestaShop",processwire:"ProcessWire",wordpress:"WordPress"};
    const initialInstalled=JSON.parse(document.getElementById("initialInstalledPlatforms").value||"[]");
    const initialPartial=JSON.parse(document.getElementById("initialPartialInstallations").value||"{}");
    function partialSummary(data){return Object.entries(data||{}).map(([name,item])=>name+": "+item.count+" mevcut dosya ("+(item.files||[]).join(", ")+")").join(" · ");}
    let installedPlatformKey="";
    function applyInstalledState(names){const installedMap={"drupal":"drupal","grav":"grav","joomla":"joomla","moodle":"moodle","opencart":"opencart","phpbb":"phpbb","smf":"smf","concrete cms":"concrete","concrete":"concrete","mybb":"mybb","abantecart":"abantecart","piwigo":"piwigo","prestashop":"prestashop","wordpress":"wordpress","processwire":"processwire","custom":"custom"};const detectedList=(Array.isArray(names)?names:[]).map(v=>String(v&&typeof v==="object"?(v.platform||v.name||v.slug||""):v||"").trim().toLowerCase()).map(v=>installedMap[v]||v).filter(v=>Object.values(installedMap).includes(v));const detectedSet=new Set(detectedList);installedPlatformKey=detectedList[0]||"";const next=document.getElementById("preflightNext");document.querySelectorAll(".platform-choice").forEach(b=>{const isInstalled=detectedSet.has(b.dataset.platform);const otherInstalled=detectedSet.size>0&&!isInstalled;b.classList.toggle("is-disabled",otherInstalled);b.classList.toggle("is-installed",isInstalled);const mark=b.querySelector(".installed-menu-trigger");if(mark)mark.remove();b.title=isInstalled?platformNames[b.dataset.platform]+" yönetim, temalar ve eklentiler sayfasını aç":"";b.setAttribute("aria-label",platformNames[b.dataset.platform]+(isInstalled?" yönetim, temalar ve eklentiler alanını aç":""));const compareSelection=!!window.__compareMode;b.setAttribute("aria-disabled",otherInstalled&&!compareSelection?"true":"false");b.tabIndex=otherInstalled&&!compareSelection?-1:0;});next.disabled=detectedSet.size>0||!selectedPlatform;const bar=document.getElementById("packageSourceToolbar");if(bar){bar.inert=detectedSet.size>0;bar.classList.toggle("is-locked",detectedSet.size>0);const customPage=detectedSet.has("custom")&&!!document.getElementById("customName");bar.hidden=false;if(customPage){const u=document.querySelector("#customName")?.closest("section")?.querySelector(".panel a[href^=\"http\"]");window.__customStoredUrl=u?u.href:"";window.__customInstalled=window.__customStoredUrl?"url":"upload";bar.inert=false;bar.classList.remove("is-locked");const __bc=document.getElementById("backCustom");if(__bc)__bc.onclick=()=>showStep(1);const __rc=document.getElementById("removeCustom");if(__rc)__rc.onclick=()=>showStep(5);}}}
    applyInstalledState(initialInstalled);
    const packageSourceToolbar=document.getElementById("packageSourceToolbar");const archiveNames={"drupal": "package.zip", "grav": "latest", "joomla": "Joomla_6-2-2-Stable-Full_Package.zip", "moodle": "moodle-latest-503.zip", "opencart": "master.zip", "phpbb": "phpBB-3.3.20.zip", "prestashop": "prestashop_edition_classic_version_9.2.2-2.0.zip", "processwire": "master.zip", "smf": "install", "concrete": "concrete-cms-9.5.7.zip", "mybb": "latest", "abantecart": "master.zip", "piwigo": "dlcounter.php", "wordpress": "latest.zip"};const platformInfo={custom:{description:"Seçtiğiniz ZIP arşivi, belirli bir platform seçmeden yayın dizinine aktarılır.",version:"Kullanıcı tarafından seçilen ZIP paketi"},drupal:{description:"Kullanıcının Drupal CMS paketi. Dosyalar aktarıldıktan sonra Drupal kurulum ekranı açılır.",version:"2.3.1"},wordpress:{description:"WordPress içerik yönetimi ve site yayınlama platformu.",version:"Güncel kararlı paket"},joomla:{description:"Joomla içerik yönetim sistemi.",version:"6.2.2"},processwire:{description:"ProcessWire içerik yönetim sistemi.",version:"Güncel ana dal paketi"},grav:{description:"Grav dosya tabanlı içerik ve blog platformu.",version:"Güncel kararlı paket"},smf:{description:"Simple Machines Forum. Tema ve mod yönetimi buradan yapılır.",version:"2.1.8"},concrete:{description:"Concrete. Tema ve paket yönetimi buradan yapılır.",version:"9.5.7"},mybb:{description:"MyBB forum. Tema ve eklenti yönetimi buradan yapılır.",version:"1.8.41"},abantecart:{description:"AbanteCart mağaza. Şablon ve eklenti yönetimi buradan yapılır.",version:"Güncel ana dal paketi"},piwigo:{description:"Piwigo fotoğraf galerisi. Tema ve eklenti yönetimi buradan yapılır.",version:"Güncel kararlı paket"},phpbb:{description:"phpBB topluluk forum yazılımı.",version:"3.3.20"},prestashop:{description:"PrestaShop çevrim içi mağaza platformu.",version:"9.2.2"},opencart:{description:"OpenCart çevrim içi mağaza platformu.",version:"Güncel ana dal paketi"},moodle:{description:"Moodle öğrenme yönetim sistemi.",version:"5.3 kararlı dalı"}};function paintPlatform(){paintPlatformPackageSource();document.querySelectorAll(".platform-choice").forEach(b=>{const on=!!selectedPlatform&&b.dataset.platform===selectedPlatform;b.classList.toggle("selected",on);const name=b.querySelector(".platform-name");if(name)name.textContent=platformNames[b.dataset.platform];});const prep=document.getElementById("prepText");if(prep)prep.textContent="Platforma ait kurulum hazırlıkları tamamlanır.";["selectedPlatformStep2","selectedPlatformStep3","installedPlatformName","installedPlatformSummary"].forEach(id=>{const el=document.getElementById(id);if(el)el.textContent=selectedPlatform==="custom"?(window.__customTitle||"Özel dosya"):(platformNames[selectedPlatform]||"Henüz seçilmedi");});const __sum=document.getElementById("installedSummaryText"),__go=document.getElementById("goSite");if(__sum&&selectedPlatform==="custom"){__sum.textContent=(window.__customTitle||"Özel dosya")+" yayın dizinine yerleştirildi. Siteyi açıp kontrol edin.";if(__go){__go.title="Siteyi aç";__go.setAttribute("aria-label","Siteyi aç");}}const next=document.querySelector(".step[data-step=\"2\"] .next");if(next){next.disabled=!selectedPlatform||!preflightPassed;next.hidden=!selectedPlatform||!preflightPassed;}}
    document.querySelectorAll(".platform-choice").forEach(b=>{const choose=()=>{const next=b.dataset.platform;if(window.__compareMode){window.__comparePick(next,b);return;}if(b.classList.contains("is-installed")){openComponentManager(next);return;}if(b.classList.contains("is-disabled")||installedPlatformKey)return;openComponentManager(next,true);return;pendingPlatform=next;document.getElementById("platformConfirmTitle").textContent=platformNames[next]+" kurulumu yapılsın mı?";document.getElementById("platformConfirmText").textContent="Seçilen platform: "+platformNames[next]+". Devam ettiğinizde önce sunucu ve paket kontrolleri yapılacak.";platformModal.hidden=false;};b.addEventListener("click",choose);b.addEventListener("keydown",e=>{if(e.key==="Enter"||e.key===" "){e.preventDefault();choose();}});});
    document.getElementById("cancelPlatformChange").addEventListener("click",()=>{pendingPlatform="";platformModal.hidden=true;});
    document.getElementById("confirmPlatformChange").addEventListener("click",async()=>{if(!pendingPlatform)return;if(pendingPlatform!=="custom"&&activePackageSource){try{await removePackageSource();}catch(e){}}preflightPassed=false;sourceVerified=false;sourceUrlInput.value="";sourceStatus.hidden=true;paintSourceValidation("");selectedPlatform=pendingPlatform;platformField.value=selectedPlatform;pendingPlatform="";platformModal.hidden=true;paintPlatform();document.querySelectorAll(".platform-choice").forEach(e=>e.classList.add("is-disabled"));document.getElementById("preflightChecks").hidden=true;document.getElementById("preflightStatus").hidden=false;document.getElementById("preflightChecks").innerHTML="<li>Sunucu kontrolleri başlatılıyor...</li>";document.getElementById("preflightStatus").textContent="";document.getElementById("preflightNext").disabled=true;showStep(2);runPreflight();});
    paintPlatform();
    document.getElementById("selectNewPlatform").addEventListener("click",()=>window.location.reload());
    async function runPreflight(){
      if(!platformField.value){document.getElementById("preflightStatus").textContent="Önce yüklemek istediğiniz platformu seçin.";return;}
      const __pb=document.getElementById("preflightProgress"),__bar=document.getElementById("preflightBar"),__pct=document.getElementById("preflightPercent");let __v=0;if(__pb){__pb.hidden=false;__bar.style.width="0%";__bar.style.background="#800020";__pct.textContent="Kontrol ediliyor... %0";}
      
      const __stages=["📋 Sunucu kontrol ediliyor","🐘 PHP versiyonu kontrol ediliyor","📦 ZIP desteği kontrol ediliyor","✍️ Yazma izni kontrol ediliyor","🧩 Kurulu platform kontrol ediliyor"];let __si=0;
      const __timer=setInterval(()=>{__v=Math.min(90,__v+Math.max(1,Math.round((90-__v)/8)));if(__bar){__bar.style.width=__v+"%";__pct.textContent=__stages[Math.min(__stages.length-1,Math.floor(__v/20))]+"... %"+__v;}},300);
      try{
        window.__preflightReport=["RBarut33AK hata özeti","RBarut33AK: "+(document.getElementById("rbakVersion")?.textContent||""),"Platform: "+(platformNames[selectedPlatform]||selectedPlatform||"-"),"Aşama: Kurulum hazırlığı (2/4)","Durum: Kontrol cevabı bekleniyor, %90da kaldıysa sunucu cevap vermemiştir.","Adres: "+location.href].join("\n");let __cw=document.getElementById("copyPreflightWrap");if(!__cw){__cw=document.createElement("div");__cw.id="copyPreflightWrap";__cw.innerHTML=`<button type="button" id="copyPreflightReport" title="Hata özetini kopyala" aria-label="Hata özetini kopyala">⎘</button><span id="copyPreflightMsg" role="status"></span>`;document.getElementById("copyPreflightSlot").appendChild(__cw);document.getElementById("copyPreflightReport").addEventListener("click",async()=>{try{if(navigator.clipboard&&window.isSecureContext)await navigator.clipboard.writeText(window.__preflightReport||"");else{const tx=document.createElement("textarea");tx.value=window.__preflightReport||"";tx.style.position="fixed";tx.style.opacity="0";document.body.appendChild(tx);tx.select();const ok=document.execCommand("copy");tx.remove();if(!ok)throw new Error("copy");}document.getElementById("copyPreflightReport").textContent="✓";}catch(e){document.getElementById("copyPreflightReport").textContent="✕";}});}__cw.hidden=false;const data=new FormData(form);data.set("action","preflight");
        const __ac=new AbortController();const __to=setTimeout(()=>__ac.abort(),25000);let response;try{response=await fetch(location.href,{method:"POST",body:data,cache:"no-store",signal:__ac.signal});}catch(e){clearTimeout(__to);throw new Error(e.name==="AbortError"?"Sunucu 25 saniyede cevap vermedi (zaman aşımı)":e.message);}clearTimeout(__to);const __txt=await response.text();let result;try{result=JSON.parse(__txt);}catch(e){throw new Error("Sunucu JSON yerine başka cevap verdi. HTTP "+response.status+": "+__txt.replace(/<[^>]*>/g," ").replace(/\s+/g," ").slice(0,200));}
        const list=document.getElementById("preflightChecks");list.innerHTML="";list.hidden=false;
        const fixFor=n=>n.includes("Yayın dizini")?"Dosyayı alan adının yayın dizinine (public_html, htdocs, httpdocs, www veya wwwroot) taşıyın.":n.includes("PHP 7.4")?"Hosting panelinden PHP versiyonunu 7.4 veya üzerine yükseltin. Platform daha yüksek versiyon istiyorsa eksik listesinde ayrıca yazar.":n.includes("cURL")?"Hosting panelinden PHP cURL uzantısını etkinleştirin.":n.includes("ZipArchive")?"Hosting panelinden PHP zip (ZipArchive) uzantısını etkinleştirin.":n.includes("rastgele")||n.includes("Oturum")?"Bu PHP özelliği sunucuda kapalı; hosting sağlayıcınızdan etkinleştirilmesini isteyin.":n.includes("yazma")||n.includes("oluşturma")?"Yayın dizininin yazma iznini hosting panelinden açın (klasör izni genellikle 755).":n.includes("bağlantı")?"Bağlantıyı ve internet erişimini kontrol edip yeniden deneyin; sorun sürerse yedek paket bağlantısı otomatik denenir.":"Koşulu giderip yeniden deneyin.";
        const failed=(result.checks||[]).filter(c=>!c[1]);
        (result.checks||[]).forEach(check=>{const li=document.createElement("li");li.className=check[1]?"check-ok":"check-bad";const mark=document.createElement("span");mark.className="check-mark";mark.textContent=check[1]?"✓":"✕";const body=document.createElement("span");body.className="check-body";body.append(document.createTextNode(check[0]+": "+check[2]+(check[1]?"":" Yapılması gereken: "+fixFor(check[0]))));li.append(mark,body);list.appendChild(li);});
        if(!(result.checks||[]).length){const li=document.createElement("li");li.className="check-wait";li.innerHTML=`<span class="check-mark">–</span><span class="check-body">Henüz kontrol edilemedi: sunucudan kontrol sonucu alınamadı.</span>`;list.appendChild(li);}
        window.__preflightReport=["RBarut33AK hata özeti","RBarut33AK: "+(document.getElementById("rbakVersion")?.textContent||""),"Platform: "+(platformNames[selectedPlatform]||selectedPlatform||"-")+" | Paket: "+(archiveNames[selectedPlatform]||"-"),"Aşama: Kurulum hazırlığı (2/4)",...(failed.length?failed.map(c=>"✕ "+c[0]+": "+c[2]):["✓ Tüm koşullar uygun"]),"Geçen: "+(result.checks||[]).filter(c=>c[1]).length+"/"+(result.checks||[]).length].join("\n");
        let copyWrap=document.getElementById("copyPreflightWrap");if(!copyWrap){copyWrap=document.createElement("div");copyWrap.id="copyPreflightWrap";copyWrap.innerHTML=`<button type="button" id="copyPreflightReport" title="Kontrol raporunu kopyala" aria-label="Kontrol raporunu kopyala">⎘</button><span id="copyPreflightMsg" role="status"></span>`;document.getElementById("copyPreflightSlot").appendChild(copyWrap);document.getElementById("copyPreflightReport").addEventListener("click",async()=>{const msg=document.getElementById("copyPreflightMsg");try{if(navigator.clipboard&&window.isSecureContext)await navigator.clipboard.writeText(window.__preflightReport||"");else{const t=document.createElement("textarea");t.value=window.__preflightReport||"";t.style.position="fixed";t.style.opacity="0";document.body.appendChild(t);t.select();const ok=document.execCommand("copy");t.remove();if(!ok)throw new Error("copy");}msg.textContent="";document.getElementById("copyPreflightReport").textContent="✓";}catch(e){msg.textContent="";document.getElementById("copyPreflightReport").textContent="✕";}});}copyWrap.hidden=false;
        applyInstalledState(result.installed_platforms||[]);
        preflightPassed=!!result.ok;
        const partialText=partialSummary(result.partial_installations||{});
        document.getElementById("preflightStatus").textContent=result.installed_platforms&&result.installed_platforms.length?"Kurulu platform bulundu. Önce kaldırma işlemini kullanın.":(partialText?"Önceki denemeden kalan dosyalar bulundu: "+partialText+". Mevcut dosyalar korunacak, yalnızca eksik dosyalar eklenecek.":(result.ok?"Tüm koşullar uygun.":"Kurulum hazırlığı aşamasında duruldu. Uygun olmayan koşullar: "+failed.map(c=>c[0]).join(", ")+". Yukarıdaki yapılması gerekenleri tamamlayıp yeniden deneyin."));
        document.getElementById("preflightStatus").style.color=result.ok?"#006400":"#a00000";
        if(result.foreign_items&&result.foreign_items.length){document.getElementById("preflightStatus").textContent="⚠️ Kalıntı dosya var, yeni kurulum başlamaz. Tamamı silinmeli.";if(confirm("⚠️ Yayın dizininde kurulum dosyası dışında "+result.foreign_items.length+" öğe var:\n"+result.foreign_items.slice(0,8).join(", ")+(result.foreign_items.length>8?" ve "+(result.foreign_items.length-8)+" öğe daha":"")+"\n\nKalıntı dosyalar yeni kurulumla birbirini tetikleyip bozabilir. Kurulumdan önce tamamı silinmeli.\n\nDosya yöneticisinin temizleme bölümüne gidilsin mi?")){if(window.openFileManager)window.openFileManager("cleanup");}}
        clearInterval(__timer);if(__bar){__bar.style.width="100%";__bar.style.background=result.ok?"#006400":"#a00000";__pct.textContent=result.ok?"✅ Kontrol tamamlandı. %100":"⚠️ Kontrol tamamlandı, eksikler var. %100";setTimeout(()=>{__pb.hidden=true;},1500);}if(result.ok&&selectedPlatform&&!document.querySelector(".step[data-step=\"2\"]").hidden)setTimeout(()=>{if(!document.querySelector(".step[data-step=\"2\"]").hidden)showStep(3);},900);try{updateUrlNextState();}catch(e){}document.getElementById("preflightNext").disabled=!result.ok||!selectedPlatform;const __s2=document.querySelector(".step[data-step=\"2\"] .next");if(__s2)__s2.disabled=!result.ok||!selectedPlatform;
        return preflightPassed;
      }catch(error){clearInterval(__timer);if(__bar){__bar.style.background="#a00000";__pct.textContent="Kontrol yapılamadı.";}preflightPassed=false;document.getElementById("preflightNext").disabled=true;const step2Next=document.querySelector(".step[data-step=\"2\"] .next");if(step2Next)step2Next.disabled=true;document.getElementById("preflightStatus").hidden=false;document.getElementById("preflightStatus").style.color="#a00000";const __l=document.getElementById("preflightChecks");__l.hidden=false;__l.innerHTML=`<li class="check-bad"><span class="check-mark">✕</span><span class="check-body">Kontrol isteği: `+error.message+`</span></li><li class="check-wait"><span class="check-mark">–</span><span class="check-body">Diğer koşullar henüz kontrol edilemedi.</span></li>`;window.__preflightReport="RBarut33AK Kurulum Kontrol Raporu\nAşama: Kurulum hazırlığı (Aşama 2 / 4) — bu aşamada duruldu\n✕ Kontrol isteği: "+error.message+"\nDiğer koşullar henüz kontrol edilemedi.";document.getElementById("preflightStatus").textContent="Kurulum hazırlığı aşamasında duruldu. Kontrol yapılamadı: "+error.message+" Geri dönüp tekrar deneyin.";return false;}


    }
    
    const cleanupButton=document.getElementById("cleanupButton");
    const cleanupList=document.getElementById("cleanupInventoryList"),cleanupSummary=document.getElementById("cleanupInventorySummary"),cleanupStatus=document.getElementById("cleanupInventoryStatus");
    const cleanupConfirmModal=document.getElementById("cleanupConfirmModal"),cleanupStartButton=document.getElementById("openCleanupConfirm"),cleanupConfirmStart=document.getElementById("confirmCleanupStart");
    async function loadCleanupInventory(){
      document.getElementById("cleanupProgressPanel").hidden=true;cleanupList.innerHTML="<li class=spin>Yayın dizini taranıyor...</li>";cleanupSummary.textContent="Dosya ve klasörler taranıyor...";cleanupStatus.textContent="";cleanupStartButton.disabled=true;cleanupStartButton.hidden=true;const scanBox=document.getElementById("cleanupScanProgress"),scanBar=document.getElementById("cleanupScanBar"),scanPct=document.getElementById("cleanupScanPercent");let scanVal=0;scanBox.hidden=false;scanBar.style.width="0%";scanPct.textContent="Taranıyor...";const scanTimer=setInterval(()=>{scanVal=Math.min(90,scanVal+Math.max(1,Math.round((90-scanVal)/8)));scanBar.style.width=scanVal+"%";scanPct.textContent="Taranıyor...";},300);
      try{
        const data=new FormData(form);data.set("action","cleanup_preview");
        const response=await fetch(location.href,{method:"POST",body:data,cache:"no-store",signal:AbortSignal.timeout?AbortSignal.timeout(30000):undefined});
        const raw=await response.text();let result;
        try{result=JSON.parse(raw);}catch(parseError){throw new Error(raw.replace(/^ERROR:[^:]*:/,"").trim()||"Yayın dizini taranamadı.");}
        if(!response.ok||!result.ok)throw new Error(result.message||"Yayın dizini taranamadı.");
        cleanupList.innerHTML="";
        const items=result.items||[];window.__cleanupTotal=items.length;
        if(!items.length){const li=document.createElement("li");li.className="cleanup-inventory-empty";li.textContent="Temizlenecek hiçbir dosya bulunamadı.";cleanupList.appendChild(li);}
        [...new Map(items.map(i=>[i.name+"|"+(i.kind||""),i])).values()].forEach(item=>{const li=document.createElement("li");li.className=item.type==="directory"?"directory":item.type==="link"?"link":"file";const kind=item.type==="directory"?"Klasör":item.type==="link"?"Bağlantı":"Dosya";const lab=document.createElement("label");lab.style.cssText="display:flex;gap:8px;align-items:flex-start;cursor:pointer";const cb=document.createElement("input");cb.type="checkbox";cb.className="cleanup-select";cb.value=item.path;cb.style.cssText="flex:none;width:18px;height:18px;margin:1px 0 0;accent-color:#800020";const sp=document.createElement("span");sp.textContent=kind+" · "+item.path+(item.type==="file"?" · "+Number(item.size||0).toLocaleString("tr-TR")+" bayt":"");lab.appendChild(cb);lab.appendChild(sp);li.appendChild(lab);cleanupList.appendChild(li);});updateCleanupSelection();
        
        const files=items.filter(x=>x.type==="file"||x.type==="link").length,dirs=items.filter(x=>x.type==="directory").length;
        cleanupSummary.textContent=items.length?items.length+" öğe bulundu · "+files+" dosya/bağlantı · "+dirs+" klasör. RBarut33AK.php korunacak.":"";
        cleanupStartButton.disabled=items.length===0;cleanupStartButton.hidden=items.length===0;clearInterval(scanTimer);scanBar.style.width="100%";scanBox.hidden=true;
      }catch(error){clearInterval(scanTimer);scanBox.hidden=true;cleanupList.innerHTML="";const li=document.createElement("li");li.textContent=error.message;cleanupList.appendChild(li);cleanupStartButton.hidden=true;cleanupSummary.textContent="Tarama başarısız.";cleanupStatus.textContent="Temizleme başlatılamadı.";}
    }
    document.getElementById("cleanupFilter")?.addEventListener("input",e=>{const q=e.target.value.toLocaleLowerCase("tr");cleanupList.querySelectorAll("li").forEach(li=>{li.hidden=!li.textContent.toLocaleLowerCase("tr").includes(q);});});


    /* Dosya yöneticisi */
    (function(){
      const host=document.getElementById("cleanupInventoryList");if(!host)return;
      const panel=document.createElement("div");panel.className="panel";panel.id="fileManagerPanel";
      panel.innerHTML=`<strong>Dosya yöneticisi</strong><p>Taşıma, kopyalama, yeniden adlandırma ve ZIP çıkarma buradan yapılır. Hedef klasörü yazın, boş bırakırsanız yayın dizini olur.</p><div style="display:flex;gap:6px;flex-wrap:wrap;margin:8px 0"><input id="fmDir" placeholder="Klasör (boş = yayın dizini)" style="flex:1;min-width:160px"><button type="button" id="fmOpen">Aç</button><button type="button" id="fmUp">Üst klasör</button></div><ul id="fmList" class="cleanup-inventory"></ul><div style="display:flex;gap:6px;flex-wrap:wrap;margin:8px 0"><input id="fmDest" placeholder="Hedef klasör" style="flex:1;min-width:140px"><button type="button" id="fmMove">Taşı</button><button type="button" id="fmCopy">Kopyala</button><button type="button" id="fmExtract">ZIP çıkar</button></div><div style="display:flex;gap:6px;flex-wrap:wrap;margin:8px 0"><input id="fmNewName" placeholder="Yeni ad" style="flex:1;min-width:140px"><button type="button" id="fmRename">Yeniden adlandır</button></div><div style="display:flex;gap:6px;flex-wrap:wrap;margin:8px 0"><input type="file" id="fmZipFile" accept=".zip" style="flex:1;min-width:160px"><button type="button" id="fmUploadExtract">ZIP yükle ve çıkar</button></div><p id="fmStatus" role="status"></p>`;
      host.parentNode.parentNode.insertBefore(panel,host.parentNode.nextSibling);
      const step7=host.closest(".step"),manager=step7.querySelector(".cleanup-manager");
      const cleanupSub=document.createElement("div");cleanupSub.id="cleanupSubPage";cleanupSub.hidden=true;
      const cleanupHead=document.createElement("h3");cleanupHead.textContent="Yayın dizini temizliği";cleanupSub.appendChild(cleanupHead);
      [...manager.children].forEach(node=>{if(node===panel)return;if(node.querySelector&&node.querySelector("#backFromCleanup"))return;if(node.tagName==="H3")return;cleanupSub.appendChild(node);});
      const tabs=document.createElement("div");tabs.style.cssText="display:flex;gap:6px;margin:8px 0";
      tabs.innerHTML=`<button type="button" id="fmTabFiles">Dosyalar</button><button type="button" id="fmTabCleanup">Temizleme</button>`;
      manager.appendChild(tabs);manager.appendChild(panel);manager.appendChild(cleanupSub);
      window.openFileManager=function(sub){
        showStep(7);
        const clean=sub==="cleanup";
        panel.hidden=clean;cleanupSub.hidden=!clean;const __oc=document.getElementById("openCleanupConfirm");if(__oc&&clean===false)__oc.hidden=true;
        document.getElementById("fmTabFiles").style.fontWeight=clean?"400":"700";
        document.getElementById("fmTabCleanup").style.fontWeight=clean?"700":"400";
        const start=document.getElementById("openCleanupConfirm");if(start&&!clean)start.hidden=true;
        if(clean)loadCleanupInventory();else if(window.__fmRefresh)window.__fmRefresh();
      };
      tabs.querySelector("#fmTabFiles").addEventListener("click",()=>window.openFileManager("files"));
      tabs.querySelector("#fmTabCleanup").addEventListener("click",()=>window.openFileManager("cleanup"));


      const $=id=>document.getElementById(id);
      const fmCall=async(op,extra)=>{const data=new FormData(form);data.set("action","file_manager");data.set("op",op);Object.entries(extra||{}).forEach(([k,v])=>data.set(k,v));const r=await fetch(location.href,{method:"POST",body:data,cache:"no-store"});const t=await r.text();try{return JSON.parse(t);}catch(e){throw new Error(t.replace(/^ERROR:[^:]*:/,"").trim()||"İşlem yapılamadı.");}};
      const fmSelected=()=>[...panel.querySelectorAll(".fm-select:checked")].map(x=>x.value);
      async function fmList(dir){
        $("fmStatus").textContent="Listeleniyor...";
        try{
          const d=await fmCall("list",{dir:dir||""});
          if(!d.ok)throw new Error(d.message||"Listelenemedi.");
          $("fmDir").value=d.dir||"";
          const list=$("fmList");list.innerHTML="";
          if(!d.items.length)list.innerHTML="<li>Klasör boş.</li>";
          d.items.forEach(item=>{
            const li=document.createElement("li");li.className=item.type==="directory"?"directory":"file";
            const lab=document.createElement("label");lab.style.cssText="display:flex;gap:8px;align-items:flex-start;cursor:pointer";
            const cb=document.createElement("input");cb.type="checkbox";cb.className="fm-select";cb.value=item.path;
            const span=document.createElement("span");span.textContent=(item.type==="directory"?"📁 ":"📄 ")+item.name+(item.type==="file"?" ("+item.size+" bayt)":"")+(item.zip?" · ZIP":"");
            if(item.type==="directory"){span.style.cursor="pointer";span.title="Klasörü aç";span.addEventListener("click",e=>{e.preventDefault();fmList(item.path);});}
            lab.append(cb,span);li.appendChild(lab);list.appendChild(li);
          });
          $("fmStatus").textContent=(d.dir?"/"+d.dir:"Yayın dizini")+" · "+d.items.length+" öğe";
        }catch(e){$("fmStatus").textContent=e.message;}
      }
      const fmAct=async(op,extra)=>{
        try{const d=await fmCall(op,Object.assign({selected:JSON.stringify(fmSelected()),dest:$("fmDest").value.trim()},extra||{}));$("fmStatus").textContent=d.message||(d.ok?"Tamam.":"Olmadı.");await fmList($("fmDir").value.trim());}
        catch(e){$("fmStatus").textContent=e.message;}
      };
      $("fmOpen").addEventListener("click",()=>fmList($("fmDir").value.trim()));
      $("fmUp").addEventListener("click",()=>{const p=$("fmDir").value.trim().split("/").filter(Boolean);p.pop();fmList(p.join("/"));});
      $("fmMove").addEventListener("click",()=>fmAct("move"));
      $("fmCopy").addEventListener("click",()=>fmAct("copy"));
      $("fmExtract").addEventListener("click",()=>fmAct("extract"));
      $("fmRename").addEventListener("click",()=>fmAct("rename",{new_name:$("fmNewName").value.trim()}));
      $("fmUploadExtract").addEventListener("click",async()=>{
        const f=$("fmZipFile").files[0];if(!f){$("fmStatus").textContent="Önce ZIP seçin.";return;}
        try{const d=await fmCall("upload_extract",{dest:$("fmDest").value.trim(),zip_file:f});$("fmStatus").textContent=d.message||"Tamam.";await fmList($("fmDir").value.trim());}
        catch(e){$("fmStatus").textContent=e.message;}
      });
      window.__fmRefresh=()=>fmList(document.getElementById("fmDir").value.trim());
      fmList("");
    })();
    const deleteSelectedButton=document.getElementById("deleteSelectedCleanup");
    function updateCleanupSelection(){const n=cleanupList.querySelectorAll(".cleanup-select:checked").length;if(deleteSelectedButton){deleteSelectedButton.hidden=n===0;deleteSelectedButton.title=n+" seçili öğeyi sil";deleteSelectedButton.setAttribute("aria-label",n+" seçili öğeyi sil");}}
    cleanupList.addEventListener("change",updateCleanupSelection);
    deleteSelectedButton?.addEventListener("click",async()=>{const sel=[...cleanupList.querySelectorAll(".cleanup-select:checked")].map(x=>x.value);if(!sel.length)return;if(!confirm("⚠️ Seçili "+sel.length+" öğe silinsin mi?\n"+sel.slice(0,10).join("\n")+(sel.length>10?"\n…":"")+"\nİşlem geri alınamaz."))return;deleteSelectedButton.disabled=true;cleanupStartButton.hidden=true;const ttl=document.getElementById("cleanupProgressTitle"),det=document.getElementById("cleanupProgressDetail");document.getElementById("cleanupProgressPanel").hidden=false;ttl.textContent="Seçililer siliniyor...";det.textContent=sel.length+" öğe kaldırılıyor.";try{let removed=0,stalls=0,failedCount=0;while(true){const data=new FormData(form);data.set("action","cleanup_execute");data.set("confirm_cleanup","yes");data.set("selected",JSON.stringify(sel));const response=await fetch(location.href,{method:"POST",body:data,cache:"no-store"});const raw=(await response.text()).trim();let d;try{d=JSON.parse(raw);}catch(e){throw new Error(raw.replace(/^ERROR:[^:]*:/,"").slice(0,300)||"Sunucudan geçersiz yanıt geldi.");}if(!response.ok||!d.ok)throw new Error(d.message||"Silme tamamlanamadı.");removed+=d.removed;failedCount=d.failedCount||0;ttl.textContent="Seçililer siliniyor... %"+Math.min(100,Math.round(removed/Math.max(1,sel.length)*100));det.textContent=removed+" öğe kaldırıldı"+(d.done?"":" · devam ediyor");if(d.done)break;if(d.removed===0){if(++stalls>=3)throw new Error("Silme ilerlemiyor. Sunucu izinlerini kontrol edin.");}else stalls=0;}if(failedCount>0)throw new Error(failedCount+" öğe kaldırılamadı.");ttl.textContent="✅ Seçililer silindi";det.textContent=sel.length+" seçili öğe kaldırıldı.";await loadCleanupInventory();}catch(error){ttl.textContent="⚠️ Silme durdu";det.textContent=error.message;loadCleanupInventory();}finally{deleteSelectedButton.disabled=false;updateCleanupSelection();}});if(cleanupButton)cleanupButton.addEventListener("click",event=>{event.preventDefault();if(window.openFileManager)window.openFileManager("files");else{showStep(7);}});
    document.getElementById("backFromCleanup").addEventListener("click",()=>showStep(1));document.getElementById("cleanupRescan").addEventListener("click",e=>{e.preventDefault();document.getElementById("cleanupDonePanel").hidden=true;document.getElementById("cleanupProgressPanel").hidden=true;cleanupStartButton.hidden=true;loadCleanupInventory();});
    cleanupStartButton.addEventListener("click",()=>{cleanupConfirmModal.hidden=false;});
    document.getElementById("cancelCleanupConfirm").addEventListener("click",()=>{cleanupConfirmModal.hidden=true;});
    cleanupConfirmStart.addEventListener("click",async()=>{
      cleanupConfirmStart.disabled=true;cleanupConfirmStart.innerHTML="<span class=\"sweeping\"><svg class=\"broom-icon\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.8\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\"><path d=\"M13 11 20 4\"/><path d=\"m13 11-4.5.5L4 16l4 4 4.5-4.5L13 11Z\"/><path d=\"m6 14 4 4M8.5 12.5l3 3\"/></svg></span>";cleanupConfirmModal.hidden=true;
      const progressPanel=document.getElementById("cleanupProgressPanel");progressPanel.hidden=false;cleanupStartButton.hidden=true;document.getElementById("cleanupProgressTitle").classList.add("spin");
      document.getElementById("cleanupProgressTitle").textContent="Temizleniyor... %0";
      document.getElementById("cleanupProgressDetail").textContent="Yayın dizinindeki dosya ve klasörler kaldırılıyor; kurulum aracı korunuyor.";
      try{
        const total=Math.max(1,window.__cleanupTotal||1);const oldBar=document.getElementById("cleanupBar");if(oldBar)oldBar.style.width="0";let removed=0,stalls=0,failedCount=0,firstFailed="";
        const ttl=document.getElementById("cleanupProgressTitle"),det=document.getElementById("cleanupProgressDetail");
        let bar=document.getElementById("cleanupBar");
        if(!bar){const w=document.createElement("div");w.style.cssText="height:10px;background:#eee4d2;border-radius:6px;overflow:hidden;margin-top:8px";bar=document.createElement("div");bar.id="cleanupBar";bar.style.cssText="height:100%;width:0;background:#800020;transition:width .3s";w.appendChild(bar);det.parentNode.appendChild(w);}
        while(true){
          const data=new FormData(form);data.set("action","cleanup_execute");data.set("confirm_cleanup","yes");
          const response=await fetch(location.href,{method:"POST",body:data,cache:"no-store"});
          const raw=(await response.text()).trim();let d;
          try{d=JSON.parse(raw);}catch(e){throw new Error(raw.replace(/^ERROR:[^:]*:/,"").slice(0,300)||"Sunucudan geçersiz yanıt geldi.");}
          if(!response.ok||!d.ok)throw new Error(d.message||"Temizleme tamamlanamadı.");
          removed+=d.removed;failedCount=d.failedCount||0;if(d.failed&&d.failed[0])firstFailed=d.failed[0];
          const pct=d.done?100:Math.min(99,Math.floor(removed/total*100));
          ttl.textContent="Temizleniyor... %"+pct;bar.style.width=pct+"%";
          det.textContent=removed+" öğe kaldırıldı"+(d.done?"":" · devam ediyor");
          if(d.done)break;
          if(d.removed===0){if(++stalls>=3)throw new Error("Temizleme ilerlemiyor. Sunucu izinlerini kontrol edin.");}else stalls=0;
        }
        if(failedCount>0)throw new Error(removed+" öğe kaldırıldı; "+failedCount+" öğe kaldırılamadı. İlk sorunlu öğe: "+firstFailed);
        ttl.classList.remove("spin");ttl.textContent="Temizleme tamamlandı · %100";
        det.textContent=removed+" dosya ve klasör öğesi kaldırıldı. Yalnızca rbarut33ak.php kurulum aracı korundu.";
        cleanupStartButton.hidden=true;document.getElementById("cleanupDonePanel").hidden=false;await loadCleanupInventory();
        cleanupConfirmModal.hidden=true;
      }catch(error){
        document.getElementById("cleanupProgressTitle").classList.remove("spin");document.getElementById("cleanupProgressTitle").textContent="Temizleme tamamlanamadı";
        document.getElementById("cleanupProgressDetail").textContent=error.message;
        cleanupConfirmStart.disabled=false;cleanupConfirmStart.innerHTML="<svg class=\"broom-icon\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.8\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\"><path d=\"M13 11 20 4\"/><path d=\"m13 11-4.5.5L4 16l4 4 4.5-4.5L13 11Z\"/><path d=\"m6 14 4 4M8.5 12.5l3 3\"/></svg>";cleanupConfirmStart.title="Yeniden dene";loadCleanupInventory();
        cleanupConfirmModal.hidden=true;
      }
    });
    
    const sourceUrlInput=document.getElementById("packageSourceUrl"),sourceFileInput=document.getElementById("packageSourceFile"),checkPackageUrl=document.getElementById("checkPackageUrl");
    const sourceStatus=document.getElementById("packageSourceStatus"),choosePackageFile=document.getElementById("choosePackageFile"),sourceValidation=document.getElementById("packageSourceValidation");
    const sourceHelpButton=document.getElementById("packageSourceHelpButton"),sourceHelp=document.getElementById("packageSourceHelp");
    
    function paintPlatformPackageSource(){if(packageSourceToolbar)packageSourceToolbar.hidden=!!document.getElementById("customSiteButton")||!!selectedPlatform&&selectedPlatform!=="custom";}
    const sourceInitial=document.getElementById("packageSourceState");
    let activePackageSource=sourceInitial?sourceInitial.value:"";
    let sourceVerified=false;
    function paintSourceValidation(state,message){
      if(!sourceValidation)return;
      sourceValidation.hidden=!state;
      sourceValidation.className="source-validation"+(state==="valid"?" is-valid":state==="invalid"?" is-invalid":state==="pending"?" is-pending":"");
      sourceValidation.textContent=state==="valid"?"✓":state==="invalid"?"✕":state==="pending"?"…":"";
      sourceValidation.title=message||"";
      sourceValidation.setAttribute("aria-label",message||"");
      const __cb=document.getElementById("checkPackageUrl");if(__cb&&window.__sourceType!=="upload"){if(!__cb.dataset.icon)__cb.dataset.icon=__cb.innerHTML;if(state==="valid"){__cb.innerHTML="✓";__cb.style.background="#1a8f3c";__cb.style.borderColor="#146c2e";__cb.style.fontSize="20px";__cb.style.fontWeight="800";}else if(state==="invalid"){__cb.innerHTML="✕";__cb.style.background="#a00000";__cb.style.borderColor="#7a0000";__cb.style.fontSize="20px";__cb.style.fontWeight="800";}else if(state==="pending"){__cb.innerHTML="…";__cb.style.background="#800020";__cb.style.borderColor="#5c0017";}else{__cb.innerHTML=__cb.dataset.icon;__cb.style.background="#800020";__cb.style.borderColor="#5c0017";__cb.style.fontSize="";__cb.style.fontWeight="";}}
      const __ub=document.getElementById("choosePackageFile");if(__ub&&window.__sourceType==="upload"){if(!__ub.dataset.icon)__ub.dataset.icon=__ub.innerHTML;if(state==="valid"){__ub.innerHTML="✓";__ub.style.background="#1a8f3c";__ub.style.color="#fff";__ub.style.fontSize="22px";__ub.style.fontWeight="800";}else if(state==="invalid"){__ub.innerHTML="✕";__ub.style.background="#a00000";__ub.style.color="#fff";__ub.style.fontSize="22px";__ub.style.fontWeight="800";}else{__ub.innerHTML=__ub.dataset.icon;__ub.style.background="";__ub.style.color="";__ub.style.fontSize="";__ub.style.fontWeight="";}}
    }
    async function __clearSiteData(){}
    let sourceSelectionBusy=false;
    function paintPackageSource(){
      if(window.__customInstalled){const nm=document.getElementById("customName");const label=nm?nm.textContent+" sayfasını aç":"Özel dosya sayfasını aç";if(window.__customInstalled==="upload"){choosePackageFile.disabled=false;choosePackageFile.title=label;choosePackageFile.setAttribute("aria-label",label);choosePackageFile.style.boxShadow="0 0 0 3px #800020";sourceUrlInput.disabled=true;sourceFileInput.disabled=true;if(checkPackageUrl)checkPackageUrl.disabled=true;}else{sourceUrlInput.disabled=false;sourceUrlInput.readOnly=true;sourceUrlInput.value=window.__customStoredUrl||sourceUrlInput.value;sourceUrlInput.title=label;sourceUrlInput.style.boxShadow="0 0 0 3px #800020";sourceUrlInput.style.cursor="pointer";choosePackageFile.disabled=true;sourceFileInput.disabled=true;if(checkPackageUrl)checkPackageUrl.disabled=true;}sourceStatus.hidden=true;return;}
      const hasUrl=!!sourceUrlInput.value.trim();
      const hasFile=!!(sourceFileInput.files&&sourceFileInput.files.length);
      const locked=!!activePackageSource||sourceSelectionBusy;
      sourceUrlInput.disabled=sourceSelectionBusy||activePackageSource==="upload"||hasFile;
      sourceUrlInput.readOnly=false;
      sourceFileInput.disabled=sourceSelectionBusy||activePackageSource==="url"||hasUrl;
      choosePackageFile.disabled=sourceSelectionBusy||!!activePackageSource||hasUrl;
      if(checkPackageUrl)checkPackageUrl.disabled=sourceSelectionBusy||!!activePackageSource||hasFile||!hasUrl;
      choosePackageFile.setAttribute("aria-label",locked?"Seçili ZIP kaynağı":"Özel ZIP dosyası seç");
      choosePackageFile.title=locked?"Seçili ZIP kaynağı":"Özel ZIP dosyası seç";
      sourceStatus.style.cursor=locked?"pointer":"default";sourceStatus.title=locked?"Seçimi kaldırmak için dokunun":"";
      sourceStatus.hidden=true;sourceStatus.textContent="";
    }
    async function removePackageSource(){
      if(!activePackageSource)return true;
      const data=new FormData(form);data.set("action","remove_package_source");
      try{
        const response=await fetch(location.href,{method:"POST",body:data,cache:"no-store"});
        const result=(await response.text()).trim();
        if(!response.ok||!result.startsWith("SUCCESS:"))throw new Error(result.replace(/^ERROR:[^:]*:/,"")||"Seçili kaynak kaldırılamadı.");
        activePackageSource="";sourceSelectionBusy=false;sourceUrlInput.value="";sourceFileInput.value="";paintPackageSource();
        selectedPlatform="";platformField.value="";paintPlatformPackageSource();preflightPassed=false;
        document.querySelectorAll(".platform-choice").forEach(e=>e.classList.remove("is-disabled"));
        document.getElementById("preflightChecks").hidden=true;document.getElementById("preflightStatus").hidden=true;
        preflightNextButton.disabled=true;paintPlatform();sourceStatus.textContent="";sourceStatus.hidden=true;sourceVerified=false;paintSourceValidation("");updateUrlNextState();paintPackageSource();return true;
      }catch(error){sourceStatus.hidden=true;paintSourceValidation("invalid",error.message);return false;}
    }
    async function sourceAction(type){window.__sourceType=type;
      const data=new FormData(form);data.set("action","set_package_source");data.set("package_source_type",type);
      sourceVerified=false;sourceSelectionBusy=true;paintPackageSource();paintSourceValidation("pending","Paket kaynağı doğrulanıyor.");sourceStatus.hidden=true;updateUrlNextState();
      try{
        const response=await fetch(location.href,{method:"POST",body:data,cache:"no-store"});
        const result=(await response.text()).trim();
        if(!response.ok||!result.startsWith("SUCCESS:"))throw new Error(result.replace(/^ERROR:[^:]*:/,"")||"Paket kaynağı seçilemedi.");
        activePackageSource=type;sourceSelectionBusy=false;window.__customSourceDetail=result.replace(/^SUCCESS:[^:]*:/,"");window.__customDate=new Date().toLocaleString("tr-TR");if(type==="upload"&&sourceFileInput.files&&sourceFileInput.files[0]){window.__customTitle=sourceFileInput.files[0].name;window.__customSize=sourceFileInput.files[0].size;}else{try{const __u=new URL(sourceUrlInput.value.trim());window.__customTitle=decodeURIComponent(__u.pathname.split("/").filter(Boolean).pop()||__u.hostname);window.__customUrl=__u.href;}catch(e){window.__customTitle=sourceUrlInput.value.trim();}const __m=window.__customSourceDetail.match(/([0-9.]+) bayt/);window.__customSize=__m?__m[1]+" bayt":"";}sourceStatus.hidden=true;
        if(sourceFileInput&&type!=="upload")sourceFileInput.value="";
        selectedPlatform="custom";platformField.value="custom";preflightPassed=false;
        document.querySelectorAll(".platform-choice").forEach(e=>e.classList.add("is-disabled"));document.getElementById("preflightChecks").hidden=true;document.getElementById("preflightStatus").hidden=false;
        paintPlatform();paintPackageSource();
        const checked=await runPreflight();
        sourceVerified=!!checked;
        paintSourceValidation(checked?"valid":"invalid",checked?"Paket kaynağı ve sunucu ön kontrolleri başarılı.":"Ön kontroller başarısız. Hataları giderip yeniden deneyin.");if(!checked)setTimeout(()=>{activePackageSource="";paintSourceValidation("");sourceUrlInput.value="";sourceFileInput.value="";paintPackageSource();updateUrlNextState();},1800);
        updateUrlNextState();if(checked)setTimeout(()=>{showStep(3);form.requestSubmit();},500);
        return checked;
      }catch(error){
        sourceSelectionBusy=false;activePackageSource="";paintPackageSource();sourceVerified=false;paintSourceValidation("invalid","Geçersiz kaynak: "+error.message);setTimeout(()=>{paintSourceValidation("");sourceUrlInput.value="";sourceFileInput.value="";paintPackageSource();updateUrlNextState();},1800);
        sourceStatus.hidden=true;
        
        sourceUrlInput.disabled=false;sourceUrlInput.readOnly=false;choosePackageFile.disabled=false;if(checkPackageUrl)checkPackageUrl.disabled=false;
        if(type==="upload")sourceFileInput.value="";
        updateUrlNextState();
        return false;
      }
    }
    choosePackageFile.addEventListener("click",()=>{if(window.__customInstalled==="upload"){openComponentManager("customupload",false);return;}if(activePackageSource&&!sourceSelectionBusy){openComponentManager(activePackageSource==="url"?"customlink":"customupload",true);return;}if(!sourceSelectionBusy)sourceFileInput.click();});
    sourceUrlInput.addEventListener("click",()=>{if(window.__customInstalled==="url")openComponentManager("customlink",false);});
    sourceStatus.addEventListener("click",()=>{if(activePackageSource&&!sourceSelectionBusy)openComponentManager(activePackageSource==="url"?"customlink":"customupload",true);});
    sourceStatus.addEventListener("dblclick",async()=>{if(activePackageSource&&!sourceSelectionBusy)await removePackageSource();});
    sourceFileInput.addEventListener("change",()=>{if(sourceFileInput.files&&sourceFileInput.files.length)sourceAction("upload");});
    const preflightNextButton=document.getElementById("preflightNext");
    function updateUrlNextState(){
      const customAttempt=!!activePackageSource||!!sourceUrlInput.value.trim()||platformField.value==="custom"||!!(sourceValidation&&!sourceValidation.hidden);
      if(customAttempt){
        const ready=!!activePackageSource&&sourceVerified&&preflightPassed&&!installedPlatformKey;
        preflightNextButton.hidden=!ready;
        preflightNextButton.disabled=!ready;
        return;
      }
      preflightNextButton.hidden=false;
      preflightNextButton.disabled=!!installedPlatformKey||!preflightPassed;
    }
    sourceUrlInput.addEventListener("input",()=>{sourceVerified=false;paintSourceValidation("");sourceStatus.hidden=true;paintPackageSource();updateUrlNextState();});
    sourceUrlInput.addEventListener("paste",()=>setTimeout(updateUrlNextState,0));
    if(checkPackageUrl)checkPackageUrl.addEventListener("click",()=>{if(activePackageSource)return;if(!sourceUrlInput.value.trim()){paintSourceValidation("invalid","Önce bir ZIP bağlantısı girin.");sourceUrlInput.focus();return;}sourceAction("url");});
    sourceUrlInput.addEventListener("keydown",event=>{
      if(event.key==="Enter"){
        event.preventDefault();
        if(activePackageSource){if(!preflightNextButton.disabled&&!preflightNextButton.hidden)preflightNextButton.click();}
        else if(sourceUrlInput.value.trim())sourceAction("url");
      }
    });
    sourceHelpButton.addEventListener("click",()=>{const open=sourceHelp.hidden;sourceHelp.hidden=!open;sourceHelpButton.setAttribute("aria-expanded",String(open));});
    document.addEventListener("click",event=>{if(!sourceHelp.contains(event.target)&&!sourceHelpButton.contains(event.target)){sourceHelp.hidden=true;sourceHelpButton.setAttribute("aria-expanded","false");}});
    paintPackageSource();
    if(activePackageSource){selectedPlatform="custom";platformField.value="custom";document.querySelectorAll(".platform-choice").forEach(e=>e.classList.add("is-disabled"));document.getElementById("preflightChecks").hidden=true;document.getElementById("preflightStatus").hidden=false;paintPlatform();runPreflight().then(ok=>{sourceVerified=!!ok;paintSourceValidation(ok?"valid":"invalid",ok?"Paket kaynağı ve sunucu ön kontrolleri başarılı.":"Paket kaynağı veya sunucu ön kontrolleri başarısız.");updateUrlNextState();}).catch(error=>{sourceVerified=false;paintSourceValidation("invalid",error.message);updateUrlNextState();});}else{updateUrlNextState();}


    if(initialInstalled.length){document.getElementById("preflightStatus").textContent="Kurulu platform otomatik tespit edildi.";document.getElementById("preflightChecks").innerHTML="<li>Kurulu platform: "+initialInstalled.join(", ")+"</li>";}
    else if(Object.keys(initialPartial).length){document.getElementById("preflightStatus").textContent="Önceki denemeden kalan dosyalar bulundu. "+partialSummary(initialPartial)+". Devam edildiğinde mevcut dosyalar korunacak, yalnızca eksik dosyalar eklenecek.";document.getElementById("preflightStatus").style.color="#8b1e1e";document.getElementById("preflightChecks").innerHTML="<li>Mevcut dosyalar tespit edildi; bunlar yeniden yüklenmeyecek.</li>";}
    showStep(1);
    document.getElementById("backFromRemove").addEventListener("click",()=>showStep(1));
    document.getElementById("confirmRemove").addEventListener("click",async()=>{if(!confirm("⚠️ Kurulu uygulama kaldırılsın mı?\nDosyalar ve klasörler silinecek, işlem geri alınamaz."))return;
      const button=document.getElementById("confirmRemove"),box=document.getElementById("removeProgress"),title=document.getElementById("removeProgressTitle"),detail=document.getElementById("removeProgressDetail"),bar=document.getElementById("removeProgressBar"),logBox=document.getElementById("removeLog");
      button.disabled=true;button.innerHTML="<span class=\"sweeping\"><svg class=\"broom-icon\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.8\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\"><path d=\"M13 11 20 4\"/><path d=\"m13 11-4.5.5L4 16l4 4 4.5-4.5L13 11Z\"/><path d=\"m6 14 4 4M8.5 12.5l3 3\"/></svg></span>";button.title="Temizleniyor...";document.getElementById("backFromRemove").disabled=true;box.hidden=false;logBox.hidden=false;logBox.textContent="Kaldırma işlemi başlatıldı.\\n";
      actionField.value="remove";
      try{
        const controller=new AbortController();
        const response=await fetch(location.href,{method:"POST",body:new FormData(form),cache:"no-store",signal:controller.signal});
        if(!response.body)throw new Error("Sunucu ilerleme akışını desteklemiyor.");
        const reader=response.body.getReader(),decoder=new TextDecoder();let pending="",done=false,idleTimer=null;
        const readChunk=()=>Promise.race([reader.read(),new Promise((_,reject)=>{idleTimer=setTimeout(()=>reject(new Error("Sunucu 60 saniyedir ilerleme bilgisi göndermedi. Temizleme bağlantısı zaman aşımına uğradı; sayfayı yenileyip dosyaların durumunu yeniden kontrol edin.")),60000);})]).finally(()=>{if(idleTimer!==null)clearTimeout(idleTimer);});
        while(true){let part;try{part=await readChunk();}catch(streamError){controller.abort();try{await reader.cancel();}catch(ignore){}throw streamError;}if(part.done)break;pending+=decoder.decode(part.value,{stream:true});const rows=pending.split("\\n");pending=rows.pop();
          for(const row of rows){if(!row)continue;if(row.startsWith("REMOVE:")){logBox.textContent+=row.replace(/^REMOVE:/,"Temizleniyor: %")+"\\n";logBox.scrollTop=logBox.scrollHeight;}
            if(row.startsWith("REMOVE:")){const bits=row.split(":"),pct=Math.max(0,Math.min(100,Number(bits[1])||0));title.textContent="Temizleniyor... %"+pct;detail.textContent=bits.slice(2).join(":");bar.style.width=pct+"%";}
            if(row.startsWith("SUCCESS:"))done=true;
            if(row.startsWith("ERROR:"))throw new Error(row.replace(/^ERROR:[^:]*:/,""));
          }
        }
        if(pending.startsWith("SUCCESS:"))done=true;
        if(!done)throw new Error("Kaldırma işlemi tamamlanamadı.");
        title.textContent="Temizleme tamamlandı · %100";bar.style.width="100%";detail.textContent="Dosya ve klasörlerin kaldırılması tamamlandı.";button.innerHTML="✓";button.style.fontSize="26px";button.style.fontWeight="800";await __clearSiteData();showStep(6);
      }catch(error){button.disabled=false;button.innerHTML="<svg class=\"broom-icon\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"1.8\" stroke-linecap=\"round\" stroke-linejoin=\"round\" aria-hidden=\"true\"><path d=\"M13 11 20 4\"/><path d=\"m13 11-4.5.5L4 16l4 4 4.5-4.5L13 11Z\"/><path d=\"m6 14 4 4M8.5 12.5l3 3\"/></svg>";button.title="Yeniden dene";document.getElementById("backFromRemove").disabled=false;title.textContent="Temizleme durdu";detail.textContent=error.message;logBox.textContent+="HATA: "+error.message;}
      finally{actionField.value="install";}
    });
    const stageNames={SOURCE:"Paket kaynağı ve bağlantı kontrolü",DOWNLOAD:"Paket veya eksik dosyalar indiriliyor",EXTRACT:"Dosyalar hedef dizine yerleştiriliyor",DONE:"Kurulum tamamlandı"};
    function updateProgress(stage,pct,detail){const value=Math.max(0,Math.min(100,pct));let total=null,phase="";if(stage==="SOURCE"){total=value/3;phase="1/3 · Dosyalar var mı, kökte mi kontrol ediliyor";}else if(stage==="DOWNLOAD"){total=100/3+value/3;phase="2/3 · Paket indiriliyor";}else if(stage==="EXTRACT"){total=200/3+value/3;phase="3/3 · Dosyalar köke yerleştiriliyor";}else if(stage==="DONE"){total=100;phase="Tamamlandı";}if(total!==null){const shown=Math.max(window.__shownPct||0,Math.min(100,Math.floor(total)));window.__shownPct=shown;if(overallProgressBar)overallProgressBar.style.width=shown+"%";if(overallProgressPct)overallProgressPct.textContent="%"+shown;const track=overallProgressBar?overallProgressBar.parentElement:null;if(track)track.setAttribute("aria-valuenow",String(shown));if(progressTitle)progressTitle.textContent="Kurulum ilerlemesi · %"+shown;}else if(progressTitle){progressTitle.textContent=(stageNames[stage]||stage)+" · işlem kontrol ediliyor";}if(progressDetail)progressDetail.textContent=detail||"İşlem sürüyor.";}


    function showStep(n){const target=Number(n);if(target===1){const ps=document.querySelector(".platform-scroll");if(ps)ps.hidden=false;}const currentSteps=[...document.querySelectorAll(".step[data-step]")];let found=false;currentSteps.forEach(section=>{const active=Number(section.dataset.step)===target;section.hidden=!active;section.classList.toggle("active",active);section.setAttribute("aria-hidden",active?"false":"true");if(active)found=true;});const header=document.getElementById("brandHeader");if(header)header.hidden=false;if(!found){const first=currentSteps.find(section=>Number(section.dataset.step)===1);if(first){currentSteps.forEach(section=>{const active=section===first;section.hidden=!active;section.classList.toggle("active",active);section.setAttribute("aria-hidden",active?"false":"true");});}}if(!window.__hashNav){const __names={2:"kurulum-hazirlik",3:"kurulum-aktarim",4:"kurulum-tamamlandi",5:"kaldirma",6:"kaldirma-tamamlandi",7:"temizleme",8:"platform",9:"ozel-paket",10:"onarim"};const __h=__names[target]?"#"+__names[target]:"";if(location.hash!==__h)history.pushState(null,"",location.pathname+location.search+__h);}window.scrollTo({top:0,behavior:"auto"});}
    document.addEventListener("click",e=>{const b=e.target.closest("button");if(!b||b.disabled)return;const map={backFromCleanup:1,backComponentManager:1,backFromRemove:1,backCustom:1,repairBack:8};let target=map[b.id];if(target===undefined&&b.dataset.back)target=Number(b.dataset.back);if(target===undefined)return;e.preventDefault();e.stopImmediatePropagation();const names={2:"kurulum-hazirlik",3:"kurulum-aktarim",4:"kurulum-tamamlandi",5:"kaldirma",6:"kaldirma-tamamlandi",7:"temizleme",8:"platform",9:"ozel-paket",10:"onarim"};location.replace(location.pathname+"?yenile="+Date.now()+(names[target]?"#"+names[target]:""));},true);
   
    document.querySelectorAll("button").forEach(b=>{if(b.textContent.trim()!=="Geri")return;const sec=b.closest(".step");if(!sec||sec.dataset.step==="1"){b.remove();return;}b.textContent="<";b.setAttribute("aria-label","Geri");b.title="Geri";b.className=b.className.replace("secondary","").trim();b.style.cssText="flex:none;width:34px;height:34px;min-width:34px;min-height:34px;padding:0;margin:0;border-radius:8px;font-size:20px;font-weight:800;line-height:1;display:flex;align-items:center;justify-content:center";const row=document.createElement("div");row.style.cssText="display:flex;align-items:center;gap:10px;text-align:left;margin-bottom:8px";sec.insertBefore(row,sec.firstChild);row.appendChild(b);const head=sec.querySelector("h3")||sec.querySelector(".step-count");if(head){head.style.margin="0";head.style.textAlign="left";row.appendChild(head);}if(sec.dataset.step==="5"){const __cr=document.getElementById("confirmRemove");if(__cr){__cr.title="Evet, kaldır";__cr.setAttribute("aria-label","Evet, kaldır");__cr.style.marginLeft="auto";row.appendChild(__cr);}}});document.querySelector(".brand-header img")?.addEventListener("click",()=>location.replace(location.pathname+"?yenile="+Date.now()));
    const __stepNames={"kurulum-hazirlik":2,"kurulum-aktarim":3,"kurulum-tamamlandi":4,"kaldirma":5,"kaldirma-tamamlandi":6,"temizleme":7,"platform":8,"ozel-paket":9,"onarim":10};
    function __goHash(){const __m=location.hash.match(/^#(?:tanitim|yonetim)-([a-z]+)$/);if(__m&&platformNames[__m[1]]&&__m[1]!=="custom"){window.__hashNav=true;if(!installedPlatformKey)openComponentManager(__m[1],true);else openComponentManager(installedPlatformKey);window.__hashNav=false;return;}const __n=__stepNames[location.hash.replace("#","")]||1;window.__hashNav=true;const __home=()=>{history.replaceState(null,"",location.pathname+location.search);showStep(1);};if(__n===8){if(installedPlatformKey&&installedPlatformKey!=="custom")openComponentManager(installedPlatformKey);else __home();}else if(__n===5){if(installedPlatformKey&&installedPlatformKey!=="custom"){selectedPlatform=installedPlatformKey;platformField.value=installedPlatformKey;const __c=document.getElementById("removeConfirmPlatform");if(__c)__c.textContent=platformNames[installedPlatformKey];showStep(5);}else __home();}else if(__n===2||__n===3||__n===4){if(!selectedPlatform||installedPlatformKey)__home();else{paintPlatform();showStep(__n);if(__n!==4)runPreflight();}}else if(__n===6||__n===10){if(installedPlatformKey)showStep(__n);else __home();}else if(__n===9){if(document.getElementById("customName"))showStep(9);else __home();}else{showStep(__n);}window.__hashNav=false;}
    window.addEventListener("popstate",__goHash);window.addEventListener("hashchange",__goHash);
    if(location.search.includes("yenile="))history.replaceState(null,"",location.pathname+location.hash);
    if(location.hash)__goHash();
    const manager=document.getElementById("componentManager");let managerPlatform="";const managerLogos={"wordpress":"https://cdn.simpleicons.org/wordpress/21759B","drupal":"https://cdn.simpleicons.org/drupal/0678BE","joomla":"https://cdn.simpleicons.org/joomla/F44321","processwire":"https://www.google.com/s2/favicons?domain=processwire.com&sz=128","grav":"https://getgrav.org/user/pages/media/grav-symbol.svg","phpbb":"https://www.google.com/s2/favicons?domain=phpbb.com&sz=128","prestashop":"https://cdn.simpleicons.org/prestashop/DF0067","opencart":"https://upload.wikimedia.org/wikipedia/commons/1/1a/OpenCart_icon.svg","moodle":"https://cdn.simpleicons.org/moodle/F98012","smf":"data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20100%20100%22%3E%3Cpath%20d%3D%22M8%2038%20L92%2014%20L95%2022%20L11%2046%20Z%22%20fill%3D%22%234a4a4a%22%2F%3E%3Cpath%20d%3D%22M50%2034%20L78%2084%20L22%2084%20Z%22%20fill%3D%22%234a4a4a%22%2F%3E%3Ccircle%20cx%3D%2250%22%20cy%3D%2246%22%20r%3D%224%22%20fill%3D%22%23FAF3E0%22%2F%3E%3C%2Fsvg%3E","concrete":"https://cdn.jsdelivr.net/gh/gilbarbara/logos@main/logos/concretecms-icon.svg","mybb":"https://cdn.jsdelivr.net/gh/glincker/thesvg@main/public/icons/mybb/default.svg","abantecart":"https://www.google.com/s2/favicons?domain=abantecart.com&sz=128","piwigo":"https://cdn.simpleicons.org/piwigo/FF7700"};
    async function managerPost(d){d.set("csrf",form.querySelector("[name=csrf]").value);d.set("rbarut33_sid",form.querySelector("[name=rbarut33_sid]").value);const r=await fetch(location.href,{method:"POST",body:d,cache:"no-store"});const t=await r.text();let j;try{j=JSON.parse(t)}catch(_){throw Error(t.trim().startsWith("<")?"Sunucu güvenlik kontrolü yanıtı döndürdü. Sayfayı yenileyip tekrar deneyin.":t.replace(/^ERROR:[^:]*:/,"")||"Sunucu yanıtı okunamadı.")}if(!r.ok||!j.ok)throw Error(j.error||"İşlem başarısız.");return j;}
    function renderComponentList(type,items){const ul=document.getElementById(type+"ComponentList");ul.innerHTML="";if(!items.length){const li=document.createElement("li");li.className="component-empty";li.textContent="Yüklü "+((window.__componentLabels||[])[type==="theme"?2:3]||"bileşen").toLocaleLowerCase("tr-TR")+" yok.";ul.append(li);return;}items.forEach(item=>{const li=document.createElement("li"),meta=document.createElement("span"),name=document.createElement("span");meta.className="component-item-meta";name.className="component-item-name";const activate=document.createElement("input");activate.type="checkbox";activate.className="component-activate-toggle";activate.checked=!!item.active;activate.disabled=!["grav","wordpress"].includes(managerPlatform)||item.activatable!==true;activate.setAttribute("aria-label",(item.label||item.name)+(type==="theme"?" temasını etkinleştir":" eklentisini etkinleştir"));activate.title=activate.disabled?"Bu platform için güvenli etkinleştirme henüz desteklenmiyor.":(item.active?"Etkin":"Etkinleştirmek için işaretleyin");activate.onchange=async()=>{const wanted=activate.checked;activate.disabled=true;setComponentLoader(true,"Bileşen durumu güncelleniyor...");const d=new FormData();d.set("action","component_activate");d.set("platform",managerPlatform);d.set("type",type);d.set("name",item.name.split("/").pop());d.set("enabled",wanted?"true":"false");try{await managerPost(d);await refreshComponentLists();document.getElementById(type+"ManagerMessage").textContent="✓ "+(wanted?"Etkinleştirildi.":"Devre dışı bırakıldı.");}catch(e){activate.checked=!wanted;activate.disabled=false;document.getElementById(type+"ManagerMessage").textContent="✕ "+e.message;}finally{window.__compLoading=false;setComponentLoader(false);}};li.append(activate);if(type==="theme"){const themeIcon=document.createElement("span");themeIcon.className="component-theme-icon";themeIcon.setAttribute("aria-hidden","true");themeIcon.innerHTML=`<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 1 0 0 18h1.2a1.8 1.8 0 0 0 1.3-3.1 1.7 1.7 0 0 1 1.2-2.9H18a3 3 0 0 0 3-3c0-5-4-9-9-9Z" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="7.5" cy="11" r="1" fill="currentColor"/><circle cx="10" cy="7.5" r="1" fill="currentColor"/><circle cx="15" cy="8" r="1" fill="currentColor"/><circle cx="17" cy="12" r="1" fill="currentColor"/></svg>`;meta.append(themeIcon);}name.textContent=item.label||item.name;name.title=name.textContent;li.title=name.textContent;meta.append(name);if(item.kind){const kind=document.createElement("small");kind.className="component-item-kind";kind.textContent=item.kind;meta.append(kind);}if(item.removable!==false){const button=document.createElement("button");button.type="button";button.className="component-remove-item";button.setAttribute("aria-label",item.name+" bileşenini kaldır");button.title="Yalnızca bu bileşeni kaldır";button.innerHTML=`<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M9 7V4h6v3m-9 0 1 13h10l1-13M10 11v5m4-5v5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>`;button.onclick=async()=>{if(button.disabled)return;if(!confirm((item.label||item.name)+" "+(type==="theme"?"teması":"eklentisi")+" ve tüm dosyaları kaldırılsın mı?"))return;button.disabled=true;li.style.opacity=".45";const d=new FormData();d.set("action","component_remove");d.set("platform",managerPlatform);d.set("type",type);d.set("name",item.name);try{await managerPost(d);li.remove();document.getElementById(type+"ManagerMessage").textContent="✓ Kaldırıldı.";await refreshComponentLists();}catch(e){button.disabled=false;li.style.opacity="";document.getElementById(type+"ManagerMessage").textContent="✕ "+e.message;}};li.append(meta,button);}else li.append(meta);ul.append(li);});}
    function setComponentLoader(show,message){const loader=document.getElementById("componentContentLoader");if(!loader)return;loader.hidden=!show;if(show){document.querySelectorAll(".component-list").forEach(el=>{el.innerHTML="<li class=\"component-empty\"><span class=\"rb-spin\"></span></li>";});}if(message)document.getElementById("componentContentLoaderText").textContent=message;}
    async function refreshComponentLists(){if(window.__compLoading)return;window.__compLoading=true;setComponentLoader(true,(window.__componentLabels?window.__componentLabels[0]+" ve "+window.__componentLabels[1].toLocaleLowerCase("tr-TR"):"Bileşenler")+" yükleniyor...");try{const d=new FormData();d.set("action","component_list");d.set("platform",managerPlatform);const j=await managerPost(d);renderComponentList("theme",j.themes||[]);renderComponentList("plugin",j.plugins||[]);if(!j.activation_supported){document.getElementById("themeManagerMessage").textContent="Bu platformda "+window.__componentLabels[0].toLocaleLowerCase("tr-TR")+" ve "+window.__componentLabels[1].toLocaleLowerCase("tr-TR")+" listeleniyor; etkinleştirme işlemi platformun kendi panelinden yapılır.";}}catch(e){document.getElementById("themeManagerMessage").textContent="✕ "+e.message;}finally{window.__compLoading=false;setComponentLoader(false);}}
    function openComponentManager(platform,intro){if(!platformNames[platform]||platform==="custom")return;managerPlatform=platform;const __labels={wordpress:["Temalar","Eklentiler","Tema","Eklenti"],drupal:["Temalar","Modüller","Tema","Modül"],joomla:["Şablonlar","Uzantılar","Şablon","Uzantı"],processwire:["Şablonlar","Modüller","Şablon","Modül"],grav:["Temalar","Eklentiler","Tema","Eklenti"],phpbb:["Stiller","Uzantılar","Stil","Uzantı"],prestashop:["Temalar","Modüller","Tema","Modül"],opencart:["Temalar","Uzantılar","Tema","Uzantı"],moodle:["Temalar","Eklentiler","Tema","Eklenti"],smf:["Temalar","Modlar","Tema","Mod"],concrete:["Temalar","Paketler","Tema","Paket"],mybb:["Temalar","Eklentiler","Tema","Eklenti"],abantecart:["Şablonlar","Uzantılar","Şablon","Uzantı"],piwigo:["Temalar","Eklentiler","Tema","Eklenti"]}[platform]||["Temalar","Eklentiler","Tema","Eklenti"];const __tt=document.getElementById("themePanelTitle"),__pt=document.getElementById("pluginPanelTitle");if(__tt)__tt.textContent=__labels[0];if(__pt)__pt.textContent=__labels[1];const __tu=document.getElementById("themeUrlInput"),__pu=document.getElementById("pluginUrlInput");if(__tu)__tu.placeholder=__labels[2]+" ZIP bağlantısını yapıştırın";if(__pu)__pu.placeholder=__labels[3]+" ZIP bağlantısını yapıştırın";window.__componentLabels=__labels;const __bk=document.querySelector(".export-check-text");if(__bk)__bk.textContent=__labels[0]+" ve "+__labels[1].toLocaleLowerCase("tr-TR")+"i de dahil et";const importPanel=document.getElementById("importPanel"),contentExport=document.getElementById("contentExportControls");if(importPanel)importPanel.hidden=platform!=="wordpress";if(contentExport)contentExport.hidden=platform!=="wordpress";const __sup={theme:["wordpress","drupal","joomla","processwire","grav","phpbb","prestashop","opencart","moodle","smf","concrete","mybb","abantecart","piwigo"],plugin:["wordpress","drupal","joomla","processwire","grav","phpbb","prestashop","opencart","moodle","smf","concrete","mybb","abantecart","piwigo"]};const __tp=document.getElementById("themePanel"),__pp=document.getElementById("pluginPanel");if(__tp)__tp.hidden=!__sup.theme.includes(platform);if(__pp)__pp.hidden=!__sup.plugin.includes(platform);if(__tp&&__pp)__tp.parentElement.hidden=__tp.hidden&&__pp.hidden;const managerStep=document.querySelector(".step[data-step=\"8\"]");if(!managerStep||!manager){alert("Platform yönetim bölümü bulunamadı. Sayfayı yenileyip yeniden deneyin.");return;}document.getElementById("componentManagerTitle").textContent=platformNames[platform];const info=platformInfo[platform]||{};document.getElementById("componentPlatformInfoName").textContent=platformNames[platform]+" sistem bilgileri";document.getElementById("componentPlatformInfoDescription").textContent=info.description||"Kurulu platform ve bileşen yönetimi.";document.getElementById("componentPlatformInfoVersion").textContent=info.version?"Kurulan paket: "+(archiveNames[selectedPlatform]||archiveNames[platform]||info.version)+" · Versiyon: "+info.version:"";const logo=document.getElementById("componentManagerLogo");logo.onerror=()=>{logo.onerror=null;logo.removeAttribute("src");};if(platform.indexOf("custom")===0){logo.removeAttribute("src");logo.style.display="none";}else{logo.style.display="";if(managerLogos[platform])logo.src=managerLogos[platform];else{logo.removeAttribute("src");logo.style.display="none";}}const __about={"customupload":"<h4>Ne işe yarar?</h4><p>Cihazınızdan ZIP paketi veya tekil HTML/PHP sayfası yükleyip yayın dizinine kurar.</p><h4>Nasıl çalışır?</h4><p>Dosya önce doğrulanır; tekil sayfa index.html veya index.php olarak yerleştirilir, geçici indexin üzerine yazılır. ZIP ise kök yapısına göre açılır.</p><h4>Kimler için uygun?</h4><p>Kendi paketini veya tek sayfalık sitesini kurmak isteyenler için.</p>","customlink":"<h4>Ne işe yarar?</h4><p>HTTPS bağlantısındaki ZIP paketini veya tekil HTML/PHP sayfasını indirip yayın dizinine kurar.</p><h4>Nasıl çalışır?</h4><p>Bağlantı önce doğrulanır; depo adresleri indirilebilir ZIP arşivine çevrilir. Tekil sayfa index.html veya index.php olarak yerleştirilir, geçici indexin üzerine yazılır.</p><h4>Kimler için uygun?</h4><p>Paketi internette barınanlar için; bağlantının herkese açık olması gerekir.</p>","wordpress": "<h4>Ne işe yarar?</h4><p>Blog, kişisel site, kurumsal site, haber sitesi ve eklentilerle e-ticaret için kullanılan, dünyanın en yaygın içerik yönetim sistemidir. Yazı ve sayfaları kod bilmeden panelden eklersiniz.</p><h4>Neden seçilir?</h4><p>On binlerce ücretsiz tema ve eklenti vardır, Türkçe desteği tamdır, sorun yaşarsanız cevabı internette bulunur. Kurulum birkaç dakika sürer.</p><h4>Kimler için uygun, kimler için değil?</h4><p>İlk sitesini kuranlar, blog yazarları ve küçük işletmeler için uygundur. Sadece forum ya da sadece mağaza isteniyorsa o işe özel platform daha doğru olur.</p><h4>Boyut ve gereksinim</h4><p>Paket yaklaşık 25 MB. PHP ve MySQL ya da MariaDB ister, çoğu paylaşımlı hostingde çalışır.</p><h4>Kurulumdan sonra</h4><p>Seçtiğiniz dilin paketi iner. Sihirbazda veritabanı, site başlığı ve yönetici hesabı girilir.</p>", "drupal": "<h4>Ne işe yarar?</h4><p>Büyük ve karmaşık siteler için güçlü bir içerik yönetim sistemidir. Kamu, üniversite, büyük haber ve kurumsal sitelerde kullanılır.</p><h4>Neden seçilir?</h4><p>İçerik türleri ve kullanıcı yetkileri çok ince ayarlanır, güvenlik ve ölçek tarafı güçlüdür. Bedeli öğrenmesinin zor olmasıdır.</p><h4>Kimler için uygun, kimler için değil?</h4><p>Büyüyecek, çok yazarlı, yetki ayrımı gereken projeler için uygundur. Basit blog için gereğinden ağırdır.</p><h4>Boyut ve gereksinim</h4><p>Paket büyüktür, kurulu hâli yüzlerce MB olabilir. PHP ve MySQL/MariaDB ya da PostgreSQL ister.</p><h4>Kurulumdan sonra</h4><p>Sihirbazda dil seçilir, çeviri oradan iner. Sonra veritabanı ve yönetici tanımlanır.</p>", "joomla": "<h4>Ne işe yarar?</h4><p>Kurumsal site, portal, dernek ve topluluk siteleri için içerik yönetim sistemidir. WordPress ile Drupal arasındadır.</p><h4>Neden seçilir?</h4><p>Kullanıcı grupları, yetkiler ve çok dillilik çekirdekte hazır gelir, eklentiye daha az ihtiyaç duyulur. Türkçe paketi vardır.</p><h4>Kimler için uygun, kimler için değil?</h4><p>Üyelikli ve çok dilli siteler için uygundur. Sadece blog için WordPress, sadece mağaza için e-ticaret platformu daha pratiktir.</p><h4>Boyut ve gereksinim</h4><p>Paket yaklaşık 30 MB. PHP ve MySQL/MariaDB ister.</p><h4>Kurulumdan sonra</h4><p>Sihirbazda site adı, yönetici ve veritabanı girilir, dil paketi eklenir.</p>", "processwire": "<h4>Ne işe yarar?</h4><p>Geliştiricilere esneklik veren hafif ve hızlı bir içerik yönetim sistemidir. Sayfa ve alanları tamamen siz tanımlarsınız.</p><h4>Neden seçilir?</h4><p>Hızlıdır, paneli sadedir, güvenlik geçmişi iyidir. Karşılığında hazır tema sayısı azdır, tasarımı çoğu zaman kendiniz yaparsınız.</p><h4>Kimler için uygun, kimler için değil?</h4><p>Kod bilenler ve özel tasarımlı site isteyenler için uygundur. Hazır tema seçip hemen yayınlamak isteyenler için değildir.</p><h4>Boyut ve gereksinim</h4><p>Paket yaklaşık 10 MB. PHP ve MySQL/MariaDB ister.</p><h4>Kurulumdan sonra</h4><p>Sihirbaz veritabanı ve yönetici sorar. Türkçe dil paketi sonradan yüklenir.</p>", "grav": "<h4>Ne işe yarar?</h4><p>Veritabanı kullanmayan, dosya tabanlı site ve blog platformudur. İçerik düz metin dosyalarında tutulur.</p><h4>Neden seçilir?</h4><p>Hızlıdır, yedeği ve taşınması kolaydır, güvenlik riski düşüktür. Yönetim paneli paketle gelir.</p><h4>Kimler için uygun, kimler için değil?</h4><p>Blog, kişisel site ve tanıtım sitesi için uygundur. Üyelik ve mağaza gibi işlerde yetersiz kalır.</p><h4>Boyut ve gereksinim</h4><p>Paket yaklaşık 15 MB. Sadece PHP ister, veritabanı gerekmez.</p><h4>Kurulumdan sonra</h4><p>Veritabanı sorulmaz, ilk açılışta yönetici hesabı oluşturulur. Dil panelden seçilir.</p>", "phpbb": "<h4>Ne işe yarar?</h4><p>Topluluk forumu kurmak için forum yazılımıdır. Konu, mesaj, üyelik, özel mesaj ve moderasyon hazır gelir.</p><h4>Neden seçilir?</h4><p>Ücretsiz, olgun ve Türkçe dil paketi olan bir forum sistemidir, eklentilerle genişletilir.</p><h4>Kimler için uygun, kimler için değil?</h4><p>Tartışma topluluğu ve destek forumu için uygundur. Blog ya da tanıtım sitesi için değildir.</p><h4>Boyut ve gereksinim</h4><p>Paket yaklaşık 8 MB, en hafiflerdendir. PHP ve MySQL/MariaDB ister.</p><h4>Kurulumdan sonra</h4><p>Sihirbazda veritabanı ve yönetici girilir. Türkçe paketi panelden eklenir.</p>", "prestashop": "<h4>Ne işe yarar?</h4><p>Çevrim içi mağaza platformudur. Ürün, sipariş, kargo, ödeme ve müşteri yönetimi hazır gelir.</p><h4>Neden seçilir?</h4><p>Mağaza işini baştan sona çözer, çok dil ve para birimi desteği güçlüdür. Modüllerin bir kısmı ücretlidir.</p><h4>Kimler için uygun, kimler için değil?</h4><p>Ciddi satış yapacak, ürün sayısı fazla mağazalar için uygundur. Birkaç ürün için ağır gelir.</p><h4>Boyut ve gereksinim</h4><p>Paket yaklaşık 80-100 MB. PHP ve MySQL/MariaDB ister, hızlı hosting önerilir.</p><h4>Kurulumdan sonra</h4><p>Sihirbazda dil ve ülke seçilir, dil paketi oradan iner.</p>", "opencart": "<h4>Ne işe yarar?</h4><p>Hafif bir çevrim içi mağaza platformudur. Ürün, sipariş ve müşteri yönetimi sade panelden yapılır.</p><h4>Neden seçilir?</h4><p>PrestaShopa göre hafif ve sadedir, küçük ve orta mağazada hızlı çalışır. Türkçe paketi eklentiyle eklenir.</p><h4>Kimler için uygun, kimler için değil?</h4><p>Yeni başlayan mağazalar için uygundur. Çok büyük katalogda sınırlarına çabuk ulaşılır.</p><h4>Boyut ve gereksinim</h4><p>Paket yaklaşık 15-20 MB. PHP ve MySQL/MariaDB ister.</p><h4>Kurulumdan sonra</h4><p>Sihirbaz veritabanı ve yönetici sorar. Dil paketi sonradan yüklenir.</p>", "moodle": "<h4>Ne işe yarar?</h4><p>Okul, kurs ve şirket içi eğitim için öğrenme yönetim sistemidir. Ders, ödev, sınav ve not hazır gelir.</p><h4>Neden seçilir?</h4><p>Eğitim işinin standardıdır, ücretsizdir, Türkçe paketi ve yüzlerce dil desteği vardır.</p><h4>Kimler için uygun, kimler için değil?</h4><p>Uzaktan eğitim ve kurs için uygundur. Tanıtım sitesi ya da mağaza için değildir.</p><h4>Boyut ve gereksinim</h4><p>Paket yaklaşık 70 MB. PHP ve veritabanı ister, ders dosyaları için bol disk gerekir.</p><h4>Kurulumdan sonra</h4><p>Sihirbazda dil seçilir, paketi oradan iner. Sonra veritabanı ve yönetici tanımlanır.</p>", "smf": "<h4>Ne işe yarar?</h4><p>Forum kurmak içindir. Konu, mesaj, üye ve yetki yönetimi hazır gelir.</p><h4>Neden seçilir?</h4><p>Hafif ve hızlıdır, Türkçe paketi vardır. Mod kurulumu panelden yapılır.</p><h4>Kimler için uygun, kimler için değil?</h4><p>Topluluk forumu için uygundur. Site veya mağaza için değildir.</p><h4>Boyut ve gereksinim</h4><p>Paket yaklaşık 5 MB. PHP ve MySQL/MariaDB ister.</p><h4>Kurulumdan sonra</h4><p>Sihirbaz veritabanı ve yönetici sorar. Dil paketi panelden eklenir.</p>","concrete": "<h4>Ne işe yarar?</h4><p>Sayfayı üzerinde düzenleyerek site kurulan bir CMSdir. Blokları sürükleyip bırakırsınız.</p><h4>Neden seçilir?</h4><p>Kurumsal site ve tanıtım sayfasında düzenleme kolaydır, Türkçe desteği vardır.</p><h4>Kimler için uygun, kimler için değil?</h4><p>Şirket ve kurum siteleri için uygundur. Blog ağırlıklı işte WordPress daha pratiktir.</p><h4>Boyut ve gereksinim</h4><p>Paket yaklaşık 40 MB. PHP ve MySQL/MariaDB ister.</p><h4>Kurulumdan sonra</h4><p>Sihirbazda dil, veritabanı ve yönetici tanımlanır.</p>","mybb": "<h4>Ne işe yarar?</h4><p>Forum kurmak içindir. Konu, mesaj, üye ve eklenti yönetimi hazır gelir.</p><h4>Neden seçilir?</h4><p>Çok hafiftir, eski hostingde bile hızlı çalışır. Türkçe paketi vardır.</p><h4>Kimler için uygun, kimler için değil?</h4><p>Küçük ve orta forumlar için uygundur. Site veya mağaza için değildir.</p><h4>Boyut ve gereksinim</h4><p>Paket yaklaşık 3 MB. PHP ve MySQL/MariaDB ister.</p><h4>Kurulumdan sonra</h4><p>Sihirbaz veritabanı ve yönetici sorar. Dil paketi sonradan yüklenir.</p>","abantecart": "<h4>Ne işe yarar?</h4><p>Çevrim içi mağaza platformudur. Ürün, sipariş ve müşteri yönetimi panelden yapılır.</p><h4>Neden seçilir?</h4><p>Hafiftir, çok dil ve para birimi hazır gelir. Türkçe paketi eklentiyle eklenir.</p><h4>Kimler için uygun, kimler için değil?</h4><p>Küçük ve orta mağazalar için uygundur. Çok büyük katalogda PrestaShop daha güçlüdür.</p><h4>Boyut ve gereksinim</h4><p>Paket yaklaşık 20 MB. PHP ve MySQL/MariaDB ister.</p><h4>Kurulumdan sonra</h4><p>Sihirbaz veritabanı ve yönetici sorar.</p>","piwigo": "<h4>Ne işe yarar?</h4><p>Fotoğraf galerisi kurmak içindir. Albüm, etiket ve toplu yükleme hazır gelir.</p><h4>Neden seçilir?</h4><p>Çok sayıda fotoğrafı düzenli gösterir, Türkçe paketi vardır.</p><h4>Kimler için uygun, kimler için değil?</h4><p>Fotoğraf arşivi ve galeri için uygundur. Blog veya mağaza için değildir.</p><h4>Boyut ve gereksinim</h4><p>Paket yaklaşık 15 MB. PHP ve MySQL/MariaDB ister, fotoğraflar için disk gerekir.</p><h4>Kurulumdan sonra</h4><p>Sihirbazda dil, veritabanı ve yönetici tanımlanır.</p>"};const __intro=!!intro;document.getElementById("platformIntro").hidden=!__intro;document.getElementById("componentPlatformInfo").hidden=__intro;document.getElementById("platformIntroAbout").innerHTML=__about[platform]||"";document.getElementById("introInstallBtn").title=platformNames[platform]+" kur";document.getElementById("platformIntroNote").textContent=platform.indexOf("custom")===0?(window.__customSourceDetail||"Seçim yapılırsa ayrıntısı burada görünür."):platform==="wordpress"?"Seçtiğiniz dilin WordPress paketi indirilir.":"Seçtiğiniz dili, kurulum bitince açılan sihirbazda da seçin; dil paketi oradan iner.";document.querySelectorAll(".step[data-step=\"8\"] .component-manager-grid").forEach(g=>g.hidden=__intro);document.querySelector(".step[data-step=\"8\"] .platform-tools").hidden=__intro;document.getElementById("componentInstalledBadge").hidden=__intro;document.querySelector(".step[data-step=\"8\"]").classList.toggle("intro-mode",__intro);const __head=document.querySelector(".step[data-step=\"8\"] .component-manager-head");const __lang=document.querySelector(".platform-intro-lang");if(__head&&__lang&&__lang.parentNode!==__head)__head.appendChild(__lang);if(__intro){if(platform.indexOf("custom")===0){selectedPlatform="custom";platformField.value="custom";}else{selectedPlatform=platform;platformField.value=platform;}paintPlatform();}showStep(8);history.replaceState(null,"",location.pathname+location.search+(__intro?"#tanitim-":"#yonetim-")+platform);managerStep.hidden=false;managerStep.classList.add("active");managerStep.setAttribute("aria-hidden","false");if(!intro)setComponentLoader(true,"Platform bilgileri, temalar ve eklentiler yükleniyor...");managerStep.scrollIntoView({block:"start",behavior:"smooth"});if(!intro)refreshComponentLists().catch(e=>{document.getElementById("themeManagerMessage").textContent=e.message;});}
    document.getElementById("introInstallBtn").addEventListener("click",()=>{if(managerPlatform==="customupload"&&!activePackageSource){showStep(1);sourceFileInput.click();return;}if(managerPlatform==="customlink"&&!activePackageSource){window.__linkArmed=true;showStep(1);sourceUrlInput.focus();return;}if(managerPlatform&&managerPlatform.indexOf("custom")===0){pendingPlatform="custom";}else pendingPlatform=selectedPlatform;document.getElementById("platformConfirmTitle").textContent=platformNames[selectedPlatform]+" kurulsun mu?";document.getElementById("platformConfirmText").textContent="Onaylarsanız önce kontroller yapılır, sonra dosyalar aktarılır. Vazgeçerseniz hiçbir şey değişmez.";platformModal.hidden=false;});window.__compareMode=false;let __cmpSel=[];const __cmp={"wordpress": ["Blog, kurumsal, haber, mağaza (eklentiyle)", "Kolay", "~25 MB", "Gerekli", "Tema ve eklenti çok"], "drupal": ["Büyük, karmaşık site", "Zor", "Büyük", "Gerekli", "Yetki yapısı güçlü"], "joomla": ["Kurumsal, portal, üyelikli", "Orta", "~30 MB", "Gerekli", "Çok dillilik hazır"], "processwire": ["Özel tasarımlı site", "Orta, kod ister", "~10 MB", "Gerekli", "Hafif ve hızlı"], "grav": ["Blog, kişisel site", "Kolay", "~15 MB", "Gerekmez", "Dosya tabanlı"], "smf": ["Topluluk forumu", "Kolay", "~5 MB", "Gerekli", "Hafif ve hızlı"], "concrete": ["Kurumsal, içerik ağırlıklı site", "Orta", "~40 MB", "Gerekli", "Sayfa üstünde düzenleme"], "mybb": ["Topluluk forumu", "Kolay", "~3 MB", "Gerekli", "Eklenti yapısı güçlü"], "abantecart": ["Çevrimiçi mağaza", "Orta", "~20 MB", "Gerekli", "Çok mağazalı yapı"], "piwigo": ["Fotoğraf galerisi", "Kolay", "~10 MB", "Gerekli", "Galeri standardı"], "phpbb": ["Topluluk forumu", "Kolay", "~8 MB", "Gerekli", "Forum standardı"], "prestashop": ["Büyük mağaza", "Orta", "~80-100 MB", "Gerekli", "Mağaza hazır"], "opencart": ["Küçük ve orta mağaza", "Kolay", "~15-20 MB", "Gerekli", "Hafif, sade panel"], "moodle": ["Kurs, uzaktan eğitim", "Orta", "~70 MB", "Gerekli", "Ders ve sınav hazır"]};const __cmpRows=["Ne için", "Zorluk", "Paket boyutu", "Veritabanı", "Öne çıkan"];const __compareButton=document.getElementById("compareToggle"),__compareHint=document.getElementById("duyuruAlani"),__homeStep=document.querySelector(".step[data-step=\"1\"]"),__comparePanel=document.getElementById("comparePanel");const __clearCompareSelection=()=>{__cmpSel=[];document.querySelectorAll(".compare-selected").forEach(e=>e.classList.remove("compare-selected"));};const __syncCompareMode=()=>{const active=!!window.__compareMode;__compareButton.classList.toggle("active",active);__compareButton.setAttribute("aria-pressed",String(active));__compareHint.textContent=active?"Karşılaştırmak için iki platform seçin.":"";__compareHint.hidden=!active;__homeStep.classList.toggle("compare-mode",active);document.querySelectorAll(".platform-choice").forEach(e=>{const blocked=e.classList.contains("is-disabled")&&!active;e.setAttribute("aria-disabled",blocked?"true":"false");e.tabIndex=blocked?-1:0;});};const __finishCompare=()=>{window.__compareMode=false;__syncCompareMode();};window.__comparePick=(p,b)=>{if(!window.__compareMode)return;const i=__cmpSel.indexOf(p);if(i>=0){return;}else{if(__cmpSel.length>=2){const old=__cmpSel.shift();document.querySelector(".platform-choice[data-platform=\""+old+"\"]")?.classList.remove("compare-selected");}__cmpSel.push(p);b.classList.add("compare-selected");}if(__cmpSel.length===2){const[a,c]=__cmpSel;document.getElementById("compareNameA").textContent=platformNames[a];document.getElementById("compareNameB").textContent=platformNames[c];document.getElementById("compareBody").innerHTML=__cmpRows.map((r,x)=>"<tr><th>"+r+"</th><td>"+__cmp[a][x]+"</td><td>"+__cmp[c][x]+"</td></tr>").join("");__comparePanel.hidden=false;__finishCompare();}else __comparePanel.hidden=true;};__compareButton.addEventListener("click",()=>{if(window.__compareMode){window.__compareMode=false;__clearCompareSelection();__comparePanel.hidden=true;}else{__clearCompareSelection();__comparePanel.hidden=true;window.__compareMode=true;}__syncCompareMode();});__syncCompareMode();document.querySelectorAll("button").forEach(b=>{if(b.textContent.trim()!=="Geri")return;const step=b.closest(".step");if(!step||step.dataset.step==="1")return;b.textContent="‹";b.classList.add("head-back");b.setAttribute("aria-label","Geri");b.title="Geri";const host=step.querySelector(".cleanup-manager")||step;host.classList.add("has-head-back");host.insertBefore(b,host.firstChild);step.classList.add("has-head-back");});const __ht=document.querySelector(".home-tools");const __tb=document.getElementById("packageSourceToolbar");const __help=document.getElementById("packageSourceHelpButton");const __wrap=document.querySelector("#packageSourceToolbar .source-url-wrap");if(__help&&__wrap)__wrap.appendChild(__help);if(__ht&&__tb){const __row=document.createElement("div");__row.className="home-toolbar-row";__tb.parentNode.insertBefore(__row,__tb);__row.appendChild(__tb);__row.appendChild(__ht);__ht.querySelectorAll("button").forEach(b=>{b.disabled=false;b.removeAttribute("disabled");});}const __checks=document.getElementById("preflightChecks");const __status=document.getElementById("preflightStatus");const __prog=document.getElementById("preflightProgress");const __step2=document.querySelector(".step[data-step=\"2\"]");const __step2Actions=__step2?__step2.querySelector(".actions"):null;if(__step2&&__checks){if(__step2Actions){__step2.insertBefore(__checks,__step2Actions);if(__status)__step2.insertBefore(__status,__step2Actions);if(__prog)__step2.insertBefore(__prog,__step2Actions);}else{__step2.appendChild(__checks);if(__status)__step2.appendChild(__status);if(__prog)__step2.appendChild(__prog);}}document.getElementById("backComponentManager").onclick=()=>showStep(1);document.getElementById("removeInstalledPlatform").onclick=()=>{selectedPlatform=managerPlatform;platformField.value=managerPlatform;document.getElementById("removeConfirmPlatform").textContent=platformNames[managerPlatform];showStep(5);};function setComponentSourceBusy(type,busy){const group=document.getElementById(type+"Panel"),fileButton=document.getElementById(type==="theme"?"chooseThemeFile":"choosePluginFile"),fileInput=document.getElementById(type+"ZipInput"),urlInput=document.getElementById(type+"UrlInput"),urlButton=document.getElementById(type+"UrlCheck");if(group)group.dataset.uploading=busy?"1":"0";[fileButton,fileInput,urlInput,urlButton].forEach(el=>{if(el)el.disabled=!!busy;});}
    function syncComponentSource(type){const group=document.getElementById(type+"Panel"),fileInput=document.getElementById(type+"ZipInput"),urlInput=document.getElementById(type+"UrlInput"),fileButton=document.getElementById(type==="theme"?"chooseThemeFile":"choosePluginFile"),urlButton=document.getElementById(type+"UrlCheck");const busy=!!((group&&group.dataset.uploading==="1")||(fileInput&&fileInput.dataset.uploading==="1")),hasFile=!!(fileInput&&fileInput.files&&fileInput.files.length),hasUrl=!!(urlInput&&urlInput.value.trim());if(fileButton)fileButton.disabled=busy||hasUrl;if(fileInput)fileInput.disabled=busy||hasUrl;if(urlInput)urlInput.disabled=busy||hasFile;if(urlButton)urlButton.disabled=busy||hasFile||!hasUrl;}
    document.getElementById("chooseThemeFile").onclick=()=>document.getElementById("themeZipInput").click();document.getElementById("choosePluginFile").onclick=()=>document.getElementById("pluginZipInput").click();
    async function sendComponent(type,file,url){const msg=document.getElementById(type+"ManagerMessage"),fileInput=document.getElementById(type+"ZipInput"),urlInput=document.getElementById(type+"UrlInput");if(fileInput&&fileInput.dataset.uploading==="1")return;if(fileInput)fileInput.dataset.uploading="1";setComponentSourceBusy(type,true);msg.textContent="Paket yükleniyor ve doğrulanıyor...";const d=new FormData();d.set("action","component_upload");d.set("platform",managerPlatform);d.set("type",type);if(file)d.set("component_file",file);else d.set("component_url",url);try{const j=await managerPost(d);msg.textContent="✓ "+j.message;const __ub=document.getElementById(type+"UrlCheck");if(__ub&&url){if(!__ub.dataset.icon)__ub.dataset.icon=__ub.innerHTML;__ub.innerHTML="✓";__ub.style.background="#1a8f3c";__ub.style.borderColor="#146c2e";__ub.style.fontSize="20px";__ub.style.fontWeight="800";}await refreshComponentLists();}catch(e){msg.textContent="✕ "+e.message;const __ub=document.getElementById(type+"UrlCheck");if(__ub&&url){if(!__ub.dataset.icon)__ub.dataset.icon=__ub.innerHTML;__ub.innerHTML="✕";__ub.style.background="#a00000";__ub.style.borderColor="#7a0000";__ub.style.fontSize="20px";__ub.style.fontWeight="800";}}finally{if(fileInput){fileInput.value="";delete fileInput.dataset.uploading;}if(urlInput)urlInput.value="";setComponentSourceBusy(type,false);syncComponentSource(type);}}
    ["theme","plugin"].forEach(type=>{const input=document.getElementById(type+"ZipInput"),urlInput=document.getElementById(type+"UrlInput"),urlButton=document.getElementById(type+"UrlCheck");input.onchange=()=>{if(input.files[0])sendComponent(type,input.files[0],"");else syncComponentSource(type);};urlInput.addEventListener("input",()=>{const __ub=document.getElementById(type+"UrlCheck");if(__ub&&__ub.dataset.icon){__ub.innerHTML=__ub.dataset.icon;__ub.style.background="#800020";__ub.style.borderColor="#5c0017";}syncComponentSource(type);});urlButton.onclick=()=>{const u=urlInput.value.trim();if(u)sendComponent(type,null,u);else document.getElementById(type+"ManagerMessage").textContent="ZIP bağlantısını girin.";};syncComponentSource(type);});
    document.querySelectorAll(".next").forEach(b=>b.addEventListener("click",async()=>{
      if(b.disabled)return;
      if(b.id==="preflightNext"){
        if(!selectedPlatform&&sourceUrlInput.value.trim()){
          selectedPlatform="custom";platformField.value="custom";document.querySelectorAll(".platform-choice").forEach(e=>e.classList.add("is-disabled"));paintPlatform();
        }
        if(!selectedPlatform){
          document.getElementById("preflightStatus").hidden=false;
          document.getElementById("preflightStatus").textContent="Bir platform seçin veya cihazınızdan ZIP paketi yükleyin ya da ZIP bağlantısı girin.";
          return;
        }
        if(!activePackageSource&&sourceUrlInput.value.trim()){
          b.disabled=true;
          const chosen=await sourceAction("url");
          if(!chosen){updateUrlNextState();return;}
          if(!preflightPassed)return;
        }else if(!preflightPassed){
          document.getElementById("preflightStatus").textContent="Önce platform ve paket kaynağı kontrolleri tamamlanmalıdır.";
          return;
        }
        if(preflightPassed)showStep(Number(b.dataset.next));
        return;
      }
      if(b.dataset.next==="3"&&(!selectedPlatform||!preflightPassed))return;
      showStep(Number(b.dataset.next));
    }));
    document.querySelectorAll(".back").forEach(b=>b.addEventListener("click",()=>{if(b.disabled)return;const target=Number(b.dataset.back);if(target===1&&b.closest(".step")?.dataset.step!=="1"){selectedPlatform="";platformField.value="";preflightPassed=false;paintPlatform();document.querySelectorAll(".platform-choice").forEach(e=>e.classList.remove("is-disabled"));document.getElementById("preflightChecks").hidden=true;document.getElementById("preflightStatus").hidden=true;document.getElementById("preflightNext").disabled=true;}showStep(target);}));
    function addLine(s){if(log){log.textContent+=s+"\\n";log.scrollTop=log.scrollHeight;}if(/^(ERROR|HATA)/.test(s)||s.includes("tamamlanamadı")){const cb=document.getElementById("copyLogs");if(cb)cb.hidden=false;}}
    const copyLogsButton=document.getElementById("copyLogs");
    if(copyLogsButton){copyLogsButton.addEventListener("click",async()=>{const textToCopy="RBarut33AK kurulum kaydı\nRBarut33AK: "+(document.getElementById("rbakVersion")?.textContent||"")+"\n"+(log?log.textContent:"");try{if(navigator.clipboard&&window.isSecureContext){await navigator.clipboard.writeText(textToCopy);}else{const temp=document.createElement("textarea");temp.value=textToCopy;temp.style.position="fixed";temp.style.opacity="0";document.body.appendChild(temp);temp.select();const ok=document.execCommand("copy");temp.remove();if(!ok)throw new Error("Kopyalama başarısız");}copyLogsButton.textContent="✓";copyLogsButton.title="Kayıtlar kopyalandı";}catch(err){if(log){log.focus();const range=document.createRange();range.selectNodeContents(log);const selection=window.getSelection();selection.removeAllRanges();selection.addRange(range);}copyLogsButton.textContent="!";copyLogsButton.title="Kayıtları seçin";}});}
    async function goToSite(){const __p=installedPlatformKey||selectedPlatform;const __c={wordpress:["wp-admin/install.php","wp-admin/setup-config.php"],drupal:["core/install.php"],joomla:["installation/index.php"],grav:["admin"],processwire:["install.php"],moodle:["install.php"],opencart:["install/index.php"],phpbb:["install/app.php","install/index.php","phpBB/install/app.php"],prestashop:["install/index.php"],mybb:["install/index.php"],smf:["install.php"],concrete:["index.php/install"],abantecart:["install/index.php"],piwigo:["install.php","index.php"]}[__p]||["index.php"];const __base=location.pathname.replace(/\/(install|installation|wp-admin|core|admin)(\/.*)?$/,"/").replace(/[^/]*$/,"");for(const __x of __c){try{const __r=await fetch(location.origin+__base+__x,{method:"GET",cache:"no-store"});if(__r.ok){location.href=location.origin+__base+__x;return;}}catch(e){}}alert("Kayıt sayfası bulunamadı: "+__c.join(", "));}
    document.getElementById("goSite").addEventListener("click",goToSite);
    form.addEventListener("submit",async e=>{e.preventDefault();if(!btn||!selectedPlatform||!preflightPassed)return;if(selectedPlatform!=="custom"&&!confirm((selectedPlatform==="custom"?(window.__customTitle||"Özel dosya"):platformNames[selectedPlatform])+" yayın dizinine aktarılacak. Devam edilsin mi?"))return;actionField.value="install";window.__shownPct=0;if(overallProgressPct){overallProgressPct.textContent="%0";overallProgressPct.style.color="";}if(overallProgressBar)overallProgressBar.style.background="";btn.disabled=true;document.getElementById("backToOptions").disabled=true;log.textContent="Sunucuya bağlanılıyor.\\n";if(progressDetail)progressDetail.innerHTML=`<span class="rb-spin"></span>Sunucuya bağlanılıyor...`;
      try{
        const __ic=new AbortController();const r=await fetch(location.href,{method:"POST",body:new FormData(form),cache:"no-store",signal:__ic.signal});
        if(!r.body)throw new Error("Sunucu canlı çıktı akışını desteklemiyor.");
        const reader=r.body.getReader(),decoder=new TextDecoder();let pending="",success=false;
        while(true){
          let x;try{x=await Promise.race([reader.read(),new Promise((_,reject)=>{setTimeout(()=>{if(progressDetail)progressDetail.textContent="⚠️ Bağlantı bekleniyor, sunucudan ilerleme gelmiyor...";},20000);setTimeout(()=>reject(new Error("Sunucu 60 saniyedir ilerleme göndermedi, bağlantı kesildi sayıldı ve işlem durduruldu.")),60000);})]);}catch(__se){__ic.abort();try{await reader.cancel();}catch(e){}throw __se;}if(x.done)break;
          pending+=decoder.decode(x.value,{stream:true});
          const lines=pending.split("\\n");pending=lines.pop();
          for(const line of lines){
            if(!line)continue;
            const p=line.split(":");const stage=p[0],pct=Math.max(0,Math.min(100,Number(p[1])||0)),detail=p.slice(2).join(":");
            if(stage==="SOURCE"||stage==="DOWNLOAD"||stage==="EXTRACT"||stage==="DONE"){if(stage==="DONE")success=true;updateProgress(stage,pct,detail);if(stage!=="SOURCE"&&(pct%10===0||stage==="DONE"))addLine((stageNames[stage]||stage)+": "+pct+"% — "+detail);if(stage==="DONE"){try{reader.cancel();}catch(e){}break;}}
            else{if(stage==="SUCCESS"){success=true;updateProgress("DONE",100,detail||"Bütün kurulum adımları tamamlandı.");try{reader.cancel();}catch(e){}break;}if(stage==="ERROR"){success=false;if(progressTitle)progressTitle.textContent="Kurulum durdu · Hata";if(progressDetail)progressDetail.textContent=detail;}}
          }
        }
        if(pending){if(pending.startsWith("SUCCESS:")){success=true;updateProgress("DONE",100,"Bütün kurulum adımları tamamlandı.");if(overallProgressPct){overallProgressPct.textContent="✅ %100";overallProgressPct.style.color="#146c2e";}}if(pending.startsWith("ERROR:")){success=false;if(overallProgressPct){overallProgressPct.textContent="⚠️ %"+(window.__shownPct||0);overallProgressPct.style.color="#b00020";}if(overallProgressBar)overallProgressBar.style.background="#800020";if(progressTitle)progressTitle.textContent="Kurulum durdu · Hata";if(progressDetail)progressDetail.textContent=pending;}}
        if(!success){if(overallProgressPct){overallProgressPct.textContent="⚠️ %"+(window.__shownPct||0);overallProgressPct.style.color="#b00020";}if(overallProgressBar)overallProgressBar.style.background="#800020";addLine("HATA: Sunucu bağlantısı kapandı, son ilerleme yukarıda. Kurulum tamamlanamadı. Hata satırını inceleyin. Kayıtları kopyalayıp destek talebinize ekleyebilirsiniz.");if(progressTitle)progressTitle.textContent="Kurulum tamamlanamadı";if(progressDetail)progressDetail.textContent="Ayrıntılar aşağıdaki kaydırılabilir işlem kayıtlarında. Kopyalama düğmesini kullanabilirsiniz.";btn.disabled=false;document.getElementById("backToOptions").disabled=false;}
        else{document.getElementById("backToOptions").disabled=false;applyInstalledState([selectedPlatform]);__clearSiteData();showStep(4);}
      }catch(err){if(overallProgressPct){overallProgressPct.textContent="⚠️ %"+(window.__shownPct||0);overallProgressPct.style.color="#b00020";}if(overallProgressBar)overallProgressBar.style.background="#800020";addLine("HATA: "+err.message);if(progressTitle)progressTitle.textContent="Bağlantı veya aktarım hatası";if(progressDetail)progressDetail.textContent=err.message+" — Hata kayıtlarını kopyalayabilirsiniz.";btn.disabled=false;document.getElementById("backToOptions").disabled=false;}
    });
    (function(){const el=id=>document.getElementById(id);const msg=el("importManagerMessage");if(!msg)return;async function run(file,url){const b1=el("chooseImportFile"),b2=el("importUrlRun");b1.disabled=b2.disabled=true;msg.textContent="İçerik okunuyor ve aktarılıyor... (büyük dosyalarda birkaç dakika sürebilir)";const d=new FormData();d.set("action","post_import");d.set("platform","wordpress");if(file)d.set("import_file",file);else d.set("import_url",url);try{const j=await managerPost(d);msg.textContent="✓ "+j.message;const __ub=document.getElementById(type+"UrlCheck");if(__ub&&url){if(!__ub.dataset.icon)__ub.dataset.icon=__ub.innerHTML;__ub.innerHTML="✓";__ub.style.background="#1a8f3c";__ub.style.borderColor="#146c2e";__ub.style.fontSize="20px";__ub.style.fontWeight="800";}}catch(e){msg.textContent="✕ "+e.message;const __ub=document.getElementById(type+"UrlCheck");if(__ub&&url){if(!__ub.dataset.icon)__ub.dataset.icon=__ub.innerHTML;__ub.innerHTML="✕";__ub.style.background="#a00000";__ub.style.borderColor="#7a0000";__ub.style.fontSize="20px";__ub.style.fontWeight="800";}}finally{b1.disabled=b2.disabled=false;el("importFileInput").value="";el("importUrlInput").value="";}}el("exportRun").onclick=()=>{const f=document.createElement("form");f.method="post";f.action=location.href;[["action","post_export"],["export_content",el("exportContent").value],["csrf",document.querySelector("input[name=csrf]").value],["rbarut33_sid",document.querySelector("input[name=rbarut33_sid]").value]].forEach(([n,v])=>{const i=document.createElement("input");i.type="hidden";i.name=n;i.value=v;f.appendChild(i);});document.body.appendChild(f);f.submit();f.remove();msg.textContent="✓ İndirme başlatıldı. Dosya birkaç saniye içinde tarayıcınıza inecek.";};el("chooseImportFile").onclick=()=>el("importFileInput").click();el("importFileInput").onchange=e=>{const f=e.target.files[0];if(f)run(f,"");};el("importUrlRun").onclick=()=>{const u=el("importUrlInput").value.trim();if(!/^https:[/][/]/i.test(u)){msg.textContent="✕ Yalnızca https:// bağlantıları kabul edilir.";return;}run(null,u);};})();
(function(){const el=id=>document.getElementById(id);const msg=el("backupMessage");if(!msg)return;const btns=()=>["backupExportRun","backupChooseFile","backupUrlRun"].map(el);const busy=b=>btns().forEach(x=>x.disabled=b);
async function exportRun(){busy(true);msg.textContent="Veritabanı ve dosyalar paketleniyor... (büyük sitelerde birkaç dakika sürebilir)";try{const d=new FormData();d.set("action","site_export_build");d.set("platform",managerPlatform);d.set("with_code",el("backupWithCode").checked?"1":"0");const j=await managerPost(d);const f=document.createElement("form");f.method="post";f.action=location.href;[["action","site_export_download"],["token",j.token],["name",j.name],["csrf",document.querySelector("input[name=csrf]").value],["rbarut33_sid",document.querySelector("input[name=rbarut33_sid]").value]].forEach(([n,v])=>{const i=document.createElement("input");i.type="hidden";i.name=n;i.value=v;f.appendChild(i);});document.body.appendChild(f);f.submit();f.remove();msg.textContent="✓ İndirme başlatıldı ("+(j.size/1048576).toFixed(1)+" MB · "+j.tables+" tablo, "+j.rows+" satır, "+j.files+" dosya).";}catch(e){msg.textContent="✕ "+e.message;const __ub=document.getElementById(type+"UrlCheck");if(__ub&&url){if(!__ub.dataset.icon)__ub.dataset.icon=__ub.innerHTML;__ub.innerHTML="✕";__ub.style.background="#a00000";__ub.style.borderColor="#7a0000";__ub.style.fontSize="20px";__ub.style.fontWeight="800";}}finally{busy(false);}}
async function importRun(file,url){if(!el("backupConfirm").checked){msg.textContent="✕ Önce üzerine yazma onay kutusunu işaretleyin.";return;}if(!confirm("Mevcut veritabanı ve dosyaların üzerine yazılacak. Devam edilsin mi?"))return;busy(true);msg.textContent="Paket alınıyor, güvenlik yedeği oluşturuluyor ve içe aktarılıyor... Sayfayı kapatmayın.";try{const d=new FormData();d.set("action","site_import");d.set("platform",managerPlatform);d.set("confirm_overwrite","yes");if(file)d.set("import_file",file);else d.set("import_url",url);const j=await managerPost(d);msg.textContent="✓ "+j.message;const __ub=document.getElementById(type+"UrlCheck");if(__ub&&url){if(!__ub.dataset.icon)__ub.dataset.icon=__ub.innerHTML;__ub.innerHTML="✓";__ub.style.background="#1a8f3c";__ub.style.borderColor="#146c2e";__ub.style.fontSize="20px";__ub.style.fontWeight="800";}}catch(e){msg.textContent="✕ "+e.message;const __ub=document.getElementById(type+"UrlCheck");if(__ub&&url){if(!__ub.dataset.icon)__ub.dataset.icon=__ub.innerHTML;__ub.innerHTML="✕";__ub.style.background="#a00000";__ub.style.borderColor="#7a0000";__ub.style.fontSize="20px";__ub.style.fontWeight="800";}}finally{busy(false);el("backupFileInput").value="";el("backupUrlInput").value="";}}
el("backupExportRun").onclick=exportRun;el("backupChooseFile").onclick=()=>el("backupFileInput").click();el("backupFileInput").onchange=e=>{const f=e.target.files[0];if(f)importRun(f,"");};el("backupUrlRun").onclick=()=>{const u=el("backupUrlInput").value.trim();if(!/^https:[/][/]/i.test(u)){msg.textContent="✕ Yalnızca https:// bağlantıları kabul edilir.";return;}importRun(null,u);};})();
(function(){const el=id=>document.getElementById(id);async function repair(mode,all){const scan=el("repairScan"),run=el("repairRun"),st=el("repairStatus"),list=el("repairList");scan.disabled=run.disabled=el("repairBack").disabled=true;st.className="spin";st.textContent=mode==="fix"?"Geri yükleniyor...":"Resmî paket indirilip dosyalar karşılaştırılıyor...";list.textContent="";try{const f=new FormData();f.append("action","repair");f.append("mode",mode);f.append("platform",managerPlatform);f.append("replace",all||el("repairReplace").checked?"1":"0");f.append("force",all&&el("repairForce").checked?"1":"0");f.append("csrf",document.querySelector("input[name=csrf]").value);f.append("rbarut33_sid",document.querySelector("input[name=rbarut33_sid]").value);const raw=await (await fetch(location.href,{method:"POST",body:f})).text();let d;try{d=JSON.parse(raw);}catch(e){throw new Error(raw.replace(/<[^>]*>/g," ").trim().slice(0,300)||"Sunucudan geçersiz yanıt geldi.");}if(!d.ok)throw new Error(d.message);[["Eksik",d.missing],["Farklı",d.changed]].forEach(g=>g[1].slice(0,500).forEach(n=>{const li=document.createElement("li");li.textContent=g[0]+": "+n;list.appendChild(li);}));const verNote=d.sameVersion?"":" Kurulu versiyon resmî paketten farklı: bu yüzden yazma için \"Versiyon farklı olsa da güncelle\" kutusunu işaretleyip \"Güncelle\" düğmesini kullanın.";if(mode==="fix"){st.textContent=!d.written?"Versiyon farklı olduğu için hiçbir dosya yazılmadı."+verNote:d.done+" dosya yazıldı, "+d.failed+" dosya yazılamadı. Kontrol için yeniden tarayın.";}else{st.textContent=d.missing.length+" eksik, "+d.changed.length+" farklı dosya bulundu."+verNote+(d.changed.length&&!(el("repairReplace").checked)?" Farklı dosyaları da yenilemek için kutuyu işaretleyin.":"");}run.disabled=mode==="fix"||!d.sameVersion||!(d.missing.length||(d.changed.length&&el("repairReplace").checked));}catch(e){st.textContent="İşlem tamamlanamadı: "+e.message;}finally{st.classList.remove("spin");scan.disabled=el("repairBack").disabled=false;}}if(el("repairPlatform"))el("repairPlatform").onclick=()=>{el("repairList").textContent="";el("repairRun").disabled=true;el("repairStatus").textContent="Önce tarayın. Tarama hiçbir dosyayı değiştirmez.";showStep(10);};el("repairScan").onclick=()=>repair("scan");el("repairRun").onclick=()=>{if(confirm("Eksik ve bozuk dosyalar geri yüklenecek. Devam edilsin mi?"))repair("fix");};el("repairAll").onclick=()=>{if(!el("repairForce").checked){alert("Önce veritabanı yedeği aldığınızı işaretleyin.");return;}if(confirm("Platform en son versiyona güncellenecek, bütün dosyalar yeniden yazılacak. Devam edilsin mi?"))repair("fix",true);};if(el("updatePlatform"))el("updatePlatform").onclick=()=>{el("repairList").textContent="";el("repairRun").disabled=true;el("repairStatus").textContent="Güncelleme için önce yedek aldığınızı işaretleyip Güncelle düğmesine basın. İsterseniz önce tarama da yapabilirsiniz.";showStep(10);};el("repairBack").onclick=()=>showStep(8);})();
    (function(){const origOpen=openComponentManager;openComponentManager=function(platform,intro){origOpen(platform,intro);const custom=platform==="customupload"||platform==="customlink";let panel=document.getElementById("customUpdatePanel");if(!panel){panel=document.createElement("div");panel.id="customUpdatePanel";const __p=document.createElement("p");__p.id="customUpdateInfo";__p.hidden=true;const __b=document.createElement("button");__b.type="button";__b.id="customUpdateBtn";__b.hidden=true;const __f=document.createElement("input");__f.type="file";__f.id="customUpdateFile";__f.accept=".zip,.html,.htm,.php";__f.hidden=true;panel.append(__p,__b,__f);document.getElementById("componentPlatformInfo").appendChild(panel);
      document.getElementById("customUpdateBtn").onclick=async()=>{window.__customUpdate=true;document.getElementById("updateCustom").value="1";if(managerPlatform==="customlink"){const u=window.__customStoredUrl||"";if(!u){alert("Kayıtlı bağlantı bulunamadı.");return;}sourceUrlInput.value=u;await sourceAction("url");}else{document.getElementById("customUpdateFile").click();}};
      document.getElementById("customUpdateFile").addEventListener("change",async e=>{const f=e.target.files&&e.target.files[0];if(!f)return;const dt=new DataTransfer();dt.items.add(f);sourceFileInput.files=dt.files;await sourceAction("upload");});}
      panel.hidden=!(custom&&!intro);
      if(custom){const __nm=document.getElementById("customName");const __title=window.__customTitle||(__nm?__nm.textContent:"")||platformNames[platform];document.getElementById("componentManagerTitle").textContent=platformNames[platform];document.getElementById("managerSubtitle").textContent="Özel dosya";document.getElementById("introInstallBtn").hidden=platform==="customupload";const __lines=[];__lines.push((platform==="customlink"?"Bağlantı adı: ":"Dosya adı: ")+__title);if(window.__customUrl)__lines.push("Bağlantı: "+window.__customUrl);if(window.__customSize)__lines.push("Boyut: "+(typeof window.__customSize==="number"?window.__customSize.toLocaleString("tr-TR")+" bayt":window.__customSize));if(window.__customDate)__lines.push("Yükleme tarihi: "+window.__customDate);const __sec=__nm?__nm.closest("section"):null;if(!__lines.length||!window.__customTitle){if(__sec)__sec.querySelectorAll(".panel p").forEach(p=>{if(p.textContent.trim()!=="Siteyi aç")__lines.push(p.textContent);});}if(intro){const __about=document.getElementById("platformIntroAbout");__about.textContent="";const __hh=document.createElement("h4");__hh.textContent=platform==="customlink"?"Özel Bağlantı":"Özel Yükleme";__about.appendChild(__hh);__lines.forEach(t=>{const __pp=document.createElement("p");__pp.textContent=t;__about.appendChild(__pp);});}else{document.getElementById("componentPlatformInfoName").textContent=__title;document.getElementById("componentPlatformInfoDescription").textContent=__lines.join("\n");}}
      document.querySelectorAll(".step[data-step=\"8\"] .component-manager-grid").forEach(g=>{if(custom&&!intro)g.hidden=true;});
      const repair=document.getElementById("repairPlatform"),upd=document.getElementById("updatePlatform");
      if(repair)repair.hidden=custom;
      if(upd){if(!upd.dataset.icon)upd.dataset.icon=upd.innerHTML;if(custom){upd.innerHTML=`<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11a8 8 0 0 0-14-4L4 9m0-5v5h5M4 13a8 8 0 0 0 14 4l2-2m0 5v-5h-5" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>`;upd.title=platform==="customlink"?"Aynı bağlantıdan yeniden yükle":"Yeni dosyayla yeniden yükle";upd.setAttribute("aria-label",upd.title);upd.onclick=()=>document.getElementById("customUpdateBtn").click();}else{upd.innerHTML=upd.dataset.icon;upd.title="En son versiyona güncelle";upd.setAttribute("aria-label","Platformu güncelle");}}
      
    };})();




(function(){const btn=document.getElementById("rbakUpdateBtn");if(!btn)return;
const post=async(action,extra)=>{const d=new FormData();d.append("action",action);Object.entries(extra||{}).forEach(([k,v])=>d.append(k,v));d.append("csrf",document.querySelector("input[name=csrf]")?.value||"");d.append("rbarut33_sid",document.querySelector("input[name=rbarut33_sid]")?.value||"");const r=await fetch(location.href,{method:"POST",body:d,cache:"no-store"});return r.json();};
const ver=document.getElementById("rbakVersion");const fmt=n=>"v"+Math.floor(n/10)+"."+(n%10);
const checkUpdate=()=>post("rbak_self_update_check").then(x=>{if(x&&x.ok&&x.update){btn.textContent="↑ "+fmt(x.latest);btn.title=fmt(x.latest)+" versiyonuna yükselt";btn.dataset.latest=fmt(x.latest);if(ver)ver.hidden=true;btn.hidden=false;}}).catch(()=>{setTimeout(checkUpdate,3000);});checkUpdate();
const runUpdate=async el=>{if(!confirm("Uygulama depodaki versiyonla değiştirilsin mi? Sadece bu PHP dosyası güncellenir."))return;const old=el.textContent;el.disabled=true;el.textContent="Güncelleniyor…";try{let x=await post("rbak_self_update");if(x&&x.untested&&confirm(x.message+" Yine de güncellensin mi?"))x=await post("rbak_self_update",{rbak_force:"1"});if(!x||!x.ok)throw new Error((x&&x.message)||"Güncellenemedi.");alert("Kuruldu: "+fmt(x.latest));location.replace(location.pathname+"?guncellendi="+x.latest);}catch(e){alert(e.message);el.disabled=false;el.textContent=old;}};
btn.addEventListener("click",()=>runUpdate(btn));if(ver)ver.addEventListener("click",()=>runUpdate(ver));
})();
(function(){const btn=document.getElementById("serverCheckButton"),modal=document.getElementById("serverCheckModal");if(!btn||!modal)return;
const body=document.getElementById("serverCheckBody"),status=document.getElementById("serverCheckStatus"),run=document.getElementById("serverCheckRun"),filter=document.getElementById("serverCheckFilter");
const esc=s=>String(s??"").replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;");
const cls=s=>s==="Etkin"?"sc-ok":(s==="Kısıtlı"?"sc-warn":"sc-no");
btn.addEventListener("click",()=>{modal.hidden=false;run.click();});
document.getElementById("serverCheckClose").addEventListener("click",()=>{modal.hidden=true;});
const scText=()=>"Sunucu kontrol\nRBarut33AK: "+(document.getElementById("rbakVersion")?.textContent||"")+"\n"+(document.getElementById("serverCheckStatus").textContent||"")+"\n\n"+body.innerText.trim()+"\n";
const scCopy=document.getElementById("serverCheckCopy");
scCopy.addEventListener("click",async()=>{try{await navigator.clipboard.writeText(scText());}catch(e){const t=document.createElement("textarea");t.value=scText();document.body.appendChild(t);t.select();document.execCommand("copy");t.remove();}scCopy.textContent="✓";setTimeout(()=>{scCopy.textContent="⎘";},1500);});
document.getElementById("serverCheckDownload").addEventListener("click",()=>{const a=document.createElement("a");a.href=URL.createObjectURL(new Blob([scText()],{type:"text/plain;charset=utf-8"}));a.download="sunucu-kontrol.txt";a.click();setTimeout(()=>URL.revokeObjectURL(a.href),2000);});
modal.addEventListener("click",e=>{if(e.target===modal)modal.hidden=true;});
filter.addEventListener("input",()=>{const q=filter.value.toLocaleLowerCase("tr");body.querySelectorAll("li").forEach(li=>{li.style.display=li.textContent.toLocaleLowerCase("tr").includes(q)?"":"none";});body.querySelectorAll("h4").forEach(h=>{let n=h.nextElementSibling,any=false;while(n&&n.tagName!=="H4"){if(n.querySelectorAll&&[...n.querySelectorAll("li")].some(li=>li.style.display!=="none"))any=true;n=n.nextElementSibling;}h.style.display=any?"":"none";});});
run.addEventListener("click",async()=>{run.disabled=true;status.textContent="Kontrol ediliyor, bekle…";body.innerHTML="";filter.hidden=true;
try{const d=new FormData();d.append("action","rbak_server_check");d.append("csrf",document.querySelector("input[name=csrf]")?.value||"");d.append("rbarut33_sid",document.querySelector("input[name=rbarut33_sid]")?.value||"");
const r=await fetch(location.href,{method:"POST",body:d,cache:"no-store"});const t=await r.text();let x;try{x=JSON.parse(t);}catch(e){throw new Error(t.trim().slice(0,300)||"Sunucu boş cevap verdi.");}if(!x.ok)throw new Error(x.message||"Kontrol yapılamadı.");
let total=0,active=0;x.sections.forEach(s=>s.items.forEach(i=>{total++;if(i.status==="Etkin")active++;}));
status.textContent="Kontrol tamamlandı: "+total+" madde, "+active+" etkin.";
body.innerHTML=x.sections.map(s=>"<h4>"+esc(s.title)+" ("+s.items.length+")</h4><ul>"+s.items.map(i=>"<li class=\""+(String(i.value).length>45?"sc-long":"")+"\"><span>"+esc(i.name)+"</span><span>"+esc(i.value)+"<br><span class=\""+cls(i.status)+"\">"+esc(i.status)+"</span></span></li>").join("")+"</ul>").join("");
filter.hidden=false;filter.dispatchEvent(new Event("input"));
}catch(e){status.textContent=e.message;}run.disabled=false;});
})();


    </script><script>(function(){var b=document.getElementById("rbakTheme");function uygula(t,kaydet){document.documentElement.dataset.theme=t;document.body.dataset.theme=t;document.documentElement.style.background=t==="dark"?"#14100d":"#FAF3E0";document.body.style.background=t==="dark"?"#14100d":"#FAF3E0";if(b)b.textContent=t==="dark"?"☀":"☾";if(kaydet){try{localStorage.setItem("rbakTheme",t)}catch(e){}}}var saat=new Date().getHours();uygula((saat>=19||saat<7)?"dark":"light",false);if(b)b.addEventListener("click",function(){uygula(document.body.dataset.theme==="dark"?"light":"dark",true)});})();
    /* Ek duzeltmeler */
    (function(){
      const tools=document.querySelector(".platform-tools");
      if(tools&&!document.getElementById("openRegisterBtn")){
        const b=document.createElement("button");b.type="button";b.id="openRegisterBtn";b.title="Kayıt sayfası";b.setAttribute("aria-label","Kayıt sayfası");
        b.innerHTML=`<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10" cy="8" r="3.5" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M3.5 20c.8-3.2 3.4-5 6.5-5s5.7 1.8 6.5 5M18 8v6M15 11h6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>`;
        b.addEventListener("click",()=>{if(typeof goToSite==="function")goToSite();else window.open("./","_blank");});
        tools.appendChild(b);
      }
      const upd=document.getElementById("repairAll");
      if(upd){
        upd.innerHTML=`<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12a8 8 0 1 1-2.3-5.6M20 3v4h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
        const head=document.querySelector(".step[data-step=\"10\"] .rbak-s12")||document.querySelector(".step[data-step=\"10\"]");
        if(head){upd.style.marginLeft="auto";head.appendChild(upd);}
      }
      const addCopy=el=>{
        if(!el||el.dataset.copyAdded)return;
        const t=(el.textContent||"").trim();
        if(!/HATA:|İşlem tamamlanamadı|tamamlanamadı|desteklenmiyor/.test(t))return;
        el.dataset.copyAdded="1";
        const b=document.createElement("button");b.type="button";b.textContent="⎘";b.title="Hatayı kopyala";b.setAttribute("aria-label","Hatayı kopyala");
        b.style.cssText="float:right;width:36px;height:36px;flex:none";
        b.addEventListener("click",async()=>{try{await navigator.clipboard.writeText("RBarut33AK: "+(document.getElementById("rbakVersion")?.textContent||"")+"\n"+t);}catch(e){}});
        el.prepend(b);
      };
      const scan=()=>document.querySelectorAll("p,li,div,span").forEach(el=>{if(el.children.length<3)addCopy(el);});
      new MutationObserver(()=>scan()).observe(document.body,{childList:true,subtree:true,characterData:true});
      scan();
    })();
(function(){var s3=document.querySelectorAll(".step")[2];if(!s3)return;var head=s3.querySelector(".step-count");var row=document.createElement("div");row.style.cssText="display:flex;align-items:center;gap:8px";var back=s3.querySelector("#backToOptions");if(back)row.appendChild(back);var h=s3.querySelector("h3");if(h){h.style.margin="0";row.appendChild(h);}var pct=document.getElementById("overallProgressPct");if(pct){pct.style.marginLeft="auto";row.appendChild(pct);}var st=document.getElementById("start");if(st){st.style.background="#006400";st.style.color="#fff";row.appendChild(st);}var cp=document.getElementById("copyLogs");if(cp)row.appendChild(cp);if(head)head.before(row);else s3.prepend(row);})();</script></html>';    exit;
}


ignore_user_abort(true);
@set_time_limit(0);
while (ob_get_level() > 0) @ob_end_flush();
header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('X-Accel-Buffering: no');
@ini_set('zlib.output_compression', '0');
if (function_exists('apache_setenv')) @apache_setenv('no-gzip', '1');






function rbarut33GravWrite(string $relative, string $content): void {
    $root = realpath(TARGET_DIR);
    if ($root === false) throw new RuntimeException('Grav yayın dizini bulunamadı.');
    $parts = explode('/', $relative);
    $file = array_pop($parts);
    $dir = $root;
    foreach ($parts as $part) {
        if ($part === '' || $part === '.' || $part === '..') throw new RuntimeException('Grav tema dosya yolu geçersiz.');
        $dir .= DIRECTORY_SEPARATOR . $part;
        if (is_link($dir)) throw new RuntimeException('Grav tema yolunda sembolik bağlantı bulundu.');
        if (!is_dir($dir) && !@mkdir($dir, 0755, true)) throw new RuntimeException('Grav tema klasörü oluşturulamadı: ' . $part);
    }
    $target = $dir . DIRECTORY_SEPARATOR . $file;
    if (is_link($target) || (file_exists($target) && !is_file($target))) throw new RuntimeException('Grav tema hedefi güvenli değil: ' . $relative);
    if (@file_put_contents($target, $content, LOCK_EX) === false) throw new RuntimeException('Grav tema dosyası yazılamadı: ' . $relative);
}


function rbarut33GravSetTheme(string $path, string $themeName): void {
    if (!preg_match('/^[A-Za-z0-9_-]{1,80}$/', $themeName)) throw new RuntimeException('Tema adı geçersiz.');
    $yaml = is_file($path) ? (string)@file_get_contents($path) : '';
    $lines = preg_split('/\r\n|\n|\r/', $yaml);
    if (!is_array($lines)) $lines = [];
    $pagesIndex = null;
    $pagesIndent = 0;
    foreach ($lines as $i => $line) {
        if (preg_match('/^(\s*)pages\s*:\s*(?:#.*)?$/', $line, $m)) {
            $pagesIndex = $i;
            $pagesIndent = strlen($m[1]);
            break;
        }
    }
    if ($pagesIndex === null) {
        if ($lines && trim((string)end($lines)) !== '') $lines[] = '';
        $lines[] = 'pages:';
        $lines[] = '  theme: ' . $themeName;
    } else {
        $end = count($lines);
        for ($i = $pagesIndex + 1; $i < count($lines); $i++) {
            $line = $lines[$i];
            if (trim($line) === '' || preg_match('/^\s*#/', $line)) continue;
            preg_match('/^(\s*)/', $line, $m);
            if (strlen($m[1]) <= $pagesIndent) { $end = $i; break; }
        }
        $themeIndex = null;
        for ($i = $pagesIndex + 1; $i < $end; $i++) {
            if (preg_match('/^(\s*)theme\s*:/', $lines[$i], $m) && strlen($m[1]) > $pagesIndent) { $themeIndex = $i; break; }
        }
        if ($themeIndex !== null) {
            preg_match('/^(\s*)/', $lines[$themeIndex], $m);
            $lines[$themeIndex] = $m[1] . 'theme: ' . $themeName;
        } else {
            array_splice($lines, $end, 0, [str_repeat(' ', $pagesIndent + 2) . 'theme: ' . $themeName]);
        }
    }
    $result = implode("\n", $lines);
    if (!str_ends_with($result, "\n")) $result .= "\n";
    rbarut33GravWrite('user/config/system.yaml', $result);
}


function rbarut33GravEnablePlugin(string $plugin): bool {
    $pluginDir = TARGET_DIR . DIRECTORY_SEPARATOR . 'user' . DIRECTORY_SEPARATOR . 'plugins' . DIRECTORY_SEPARATOR . $plugin;
    if (!is_dir($pluginDir) || is_link($pluginDir)) return false;
    $config = TARGET_DIR . DIRECTORY_SEPARATOR . 'user' . DIRECTORY_SEPARATOR . 'config' . DIRECTORY_SEPARATOR . 'plugins' . DIRECTORY_SEPARATOR . $plugin . '.yaml';
    $yaml = is_file($config) ? (string)@file_get_contents($config) : '';
    if (preg_match('/^enabled\s*:/mi', $yaml)) {
        $yaml = preg_replace('/^enabled\s*:\s*.*$/mi', 'enabled: true', $yaml, 1) ?? $yaml;
    } else {
        $yaml = "enabled: true\n" . $yaml;
    }
    rbarut33GravWrite('user/config/plugins/' . $plugin . '.yaml', $yaml);
    return true;
}


function rbarut33LoadWordPress(string $root): void {
    if(!is_file($root.'/wp-load.php')||(!is_file($root.'/wp-config.php')&&!is_file(dirname($root).'/wp-config.php')))respond('ERROR:0:Önce WordPress kurulum ekranını tamamlayın.',400);
}
if (($_POST['action'] ?? '') === 'repair') {
    header('Content-Type: application/json; charset=utf-8');
    $out=static function(array $d): void{echo json_encode($d,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);exit;};
    // versiyon dosyası ve yalnızca denetlenecek çekirdek klasörler (kullanıcı içeriği ve ayar dosyaları dışarıda)
    $rules=[
        'grav'=>['system/defines.php','#^(system/|vendor/|bin/|index\.php$)#'],
        'wordpress'=>['wp-includes/version.php','#^(wp-admin/|wp-includes/|index\.php$|wp-(?!config|content)[a-z-]+\.php$)#'],
        'joomla'=>['libraries/src/Version.php','#^(libraries/|includes/|components/|administrator/components/|layouts/|media/|api/|cli/|index\.php$)#'],
        'drupal'=>['web/core/lib/Drupal.php','#^(web/core/|vendor/|web/index\.php$)#'],
        'processwire'=>['wire/core/ProcessWire.php','#^(wire/|index\.php$)#'],
        'moodle'=>['version.php','#^(lib/|admin/|course/|mod/|blocks/|login/|theme/|index\.php$|version\.php$)#'],
        'opencart'=>['system/startup.php','#^(system/engine/|system/library/|system/helper/|catalog/controller/|catalog/model/|index\.php$)#'],
        'phpbb'=>['includes/constants.php','#^(includes/|phpbb/|vendor/|adm/|index\.php$)#'],
        'prestashop'=>['config/autoload.php','#^(classes/|controllers/|src/|vendor/|index\.php$)#'],
        'piwigo'=>['include/constants.php','#^(include/|admin/|themes/default/|index\.php$)#'],
        'smf'=>['Sources/Load.php','#^(Sources/|Themes/default/|index\.php$)#'],
        'mybb'=>['inc/class_core.php','#^(inc/|admin/|index\.php$)#'],
        'concrete'=>['concrete/bootstrap/configure.php','#^(concrete/|index\.php$)#'],
        'abantecart'=>['core/init.php','#^(core/|index\.php$)#'],
    ];
    $key=(string)($_POST['platform']??'');
    if(!isset($rules[$key],$PLATFORMS[$key]))$out(['ok'=>false,'message'=>'Bu platform için onarım desteklenmiyor.']);
    if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
    [$versionFile,$core]=$rules[$key];$fix=($_POST['mode']??'')==='fix';$replace=($_POST['replace']??'')==='1';$force=($_POST['force']??'')==='1';
    @set_time_limit(0);
    $tmp=tempnam(sys_get_temp_dir(),'rbr');$ok=false;
    foreach(array_merge([$PLATFORMS[$key]['archive']],$PLATFORMS[$key]['archive_fallbacks']??[]) as $url){
        $h=fopen($tmp,'wb');$ch=curl_init($url);
        curl_setopt_array($ch,[CURLOPT_FILE=>$h,CURLOPT_FOLLOWLOCATION=>true,CURLOPT_MAXREDIRS=>5,CURLOPT_CONNECTTIMEOUT=>30,CURLOPT_TIMEOUT=>600,CURLOPT_FAILONERROR=>true,CURLOPT_USERAGENT=>'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36']);
        $ok=curl_exec($ch);curl_close($ch);fclose($h);if($ok)break;
    }
    $zip=new ZipArchive();
    if(!$ok||$zip->open($tmp)!==true){@unlink($tmp);$out(['ok'=>false,'message'=>'Resmî paket indirilemedi veya açılamadı.']);}
    $inner=$zip->locateName('prestashop.zip')!==false?tempnam(sys_get_temp_dir(),'rbi'):'';
    if($inner!==''){$zip->extractTo(dirname($inner).'/'.basename($inner).'-d','prestashop.zip');$zip->close();@unlink($tmp);@unlink($inner);
        $tmp=$inner.'-d/prestashop.zip';if($zip->open($tmp)!==true)$out(['ok'=>false,'message'=>'İç paket açılamadı.']);}
    $prefix=null;
    for($i=0;$i<$zip->numFiles;$i++){$n=(string)$zip->getNameIndex($i);
        if($n===$versionFile||str_ends_with($n,'/'.$versionFile)){$pre=substr($n,0,-strlen($versionFile));if($prefix===null||strlen($pre)<strlen($prefix))$prefix=$pre;}}
    if($prefix===null){$zip->close();@unlink($tmp);$out(['ok'=>false,'message'=>'Paketin yapısı tanınmadı; hiçbir dosyaya dokunulmadı.']);}
    $root=rtrim(TARGET_DIR,'/\\').'/';
    $vst=$zip->statName($prefix.$versionFile);$sameVersion=!is_file($root.$versionFile)||($vst!==false&&hash_file('crc32b',$root.$versionFile)===sprintf('%08x',$vst['crc']));
    $missing=[];$changed=[];
    for($i=0;$i<$zip->numFiles;$i++){
        $st=$zip->statIndex($i);$n=$st['name'];
        if(!str_starts_with($n,$prefix)||str_ends_with($n,'/'))continue;
        $rel=substr($n,strlen($prefix));
        if(!preg_match($core,$rel)||str_contains('/'.$rel.'/','/../')||str_contains($rel,'\\'))continue;
        if($rel==='vendor/symfony/http-client/HttpClient.php')if(is_file($root.$rel))continue; // sunucu için elle yapılan düzeltme korunur
        if(!is_file($root.$rel))$missing[$rel]=$i;
        elseif(filesize($root.$rel)!==$st['size']||hash_file('crc32b',$root.$rel)!==sprintf('%08x',$st['crc']))$changed[$rel]=$i;
    }
    $done=0;$failed=0;
    if($fix&&($sameVersion||$force)){
        $stamp=date('Ymd-His');
        foreach($missing+($replace?$changed:[]) as $rel=>$i){
            $dest=$root.$rel;$data=$zip->getFromIndex($i);
            if($data===false||is_link($dest)||(!is_dir(dirname($dest))&&!@mkdir(dirname($dest),0755,true))){$failed++;continue;}
            if(is_file($dest)){$bak=$root.'.rbarut33-yedek-'.$stamp.'/'.$rel.'.bak';if((!is_dir(dirname($bak))&&!@mkdir(dirname($bak),0755,true))||!@copy($dest,$bak)){$failed++;continue;}}
            if(@file_put_contents($dest,$data)===strlen($data))$done++;else $failed++;
        }
    }
    $zip->close();@unlink($tmp);
    $out(['ok'=>true,'sameVersion'=>$sameVersion,'written'=>$fix&&($sameVersion||$force),'missing'=>array_keys($missing),'changed'=>array_keys($changed),'done'=>$done,'failed'=>$failed]);
}
// ===== Site yedeği: veritabanı + içerik klasörleri (tüm platformlar) =====
function rbCfgClean(string $src): string {
    $src = (string)preg_replace('#/\*.*?\*/#s', '', $src);
    return (string)preg_replace('#^[ \t]*(?://|\#|\*).*$#m', '', $src);
}
function rbCfgValue(string $src, string $keyRegex): ?string {
    if (!preg_match('/' . $keyRegex . '\s*(?:=>|=|,)\s*(?:([\'"])((?:\\\\.|(?!\1).)*)\1|(\d+))/s', $src, $m)) return null;
    if (isset($m[3]) && $m[3] !== '') return $m[3];
    $v = $m[2];
    return $m[1] === "'" ? strtr($v, ["\\\\" => "\\", "\\'" => "'"]) : stripcslashes($v);
}
function rbDbConfig(string $platform, string $root): ?array {
    $root = rtrim($root, '/\\');
    $files = ['wordpress' => ['wp-config.php', '../wp-config.php'], 'joomla' => ['configuration.php'], 'drupal' => ['web/sites/default/settings.php', 'sites/default/settings.php'],
        'moodle' => ['config.php'], 'opencart' => ['config.php'], 'phpbb' => ['config.php'], 'prestashop' => ['app/config/parameters.php', 'config/settings.inc.php'], 'processwire' => ['site/config.php']];
    if (!isset($files[$platform])) return null;
    $q = '[\'"]';
    $def = static fn(string $n): string => 'define\(\s*' . $q . $n . $q;
    $sets = [
        'wordpress' => [['host' => $def('DB_HOST'), 'name' => $def('DB_NAME'), 'user' => $def('DB_USER'), 'pass' => $def('DB_PASSWORD'), 'prefix' => '\$table_prefix']],
        'joomla' => [['host' => 'public\s+\$host\b', 'name' => 'public\s+\$db\b', 'user' => 'public\s+\$user\b', 'pass' => 'public\s+\$password\b', 'prefix' => 'public\s+\$dbprefix\b', 'driver' => 'public\s+\$dbtype\b']],
        'drupal' => [['host' => $q . 'host' . $q, 'port' => $q . 'port' . $q, 'name' => $q . 'database' . $q, 'user' => $q . 'username' . $q, 'pass' => $q . 'password' . $q, 'prefix' => $q . 'prefix' . $q, 'driver' => $q . 'driver' . $q]],
        'moodle' => [['host' => '\$CFG->dbhost', 'name' => '\$CFG->dbname', 'user' => '\$CFG->dbuser', 'pass' => '\$CFG->dbpass', 'prefix' => '\$CFG->prefix', 'driver' => '\$CFG->dbtype']],
        'opencart' => [['host' => $def('DB_HOSTNAME'), 'port' => $def('DB_PORT'), 'name' => $def('DB_DATABASE'), 'user' => $def('DB_USERNAME'), 'pass' => $def('DB_PASSWORD'), 'prefix' => $def('DB_PREFIX'), 'driver' => $def('DB_DRIVER')]],
        'phpbb' => [['host' => '\$dbhost', 'port' => '\$dbport', 'name' => '\$dbname', 'user' => '\$dbuser', 'pass' => '\$dbpasswd', 'prefix' => '\$table_prefix', 'driver' => '\$dbms']],
        'prestashop' => [
            ['host' => $q . 'database_host' . $q, 'port' => $q . 'database_port' . $q, 'name' => $q . 'database_name' . $q, 'user' => $q . 'database_user' . $q, 'pass' => $q . 'database_password' . $q, 'prefix' => $q . 'database_prefix' . $q],
            ['host' => $def('_DB_SERVER_'), 'name' => $def('_DB_NAME_'), 'user' => $def('_DB_USER_'), 'pass' => $def('_DB_PASSWD_'), 'prefix' => $def('_DB_PREFIX_')]],
        'processwire' => [['host' => '\$config->dbHost', 'port' => '\$config->dbPort', 'name' => '\$config->dbName', 'user' => '\$config->dbUser', 'pass' => '\$config->dbPass']],
    ];
    foreach ($files[$platform] as $rel) {
        $path = $root . '/' . $rel;
        if (!is_file($path) || !is_readable($path)) continue;
        $src = rbCfgClean((string)file_get_contents($path));
        foreach ($sets[$platform] as $keys) {
            $name = rbCfgValue($src, $keys['name']);
            $user = rbCfgValue($src, $keys['user']);
            if ($name === null || $name === '' || $user === null) continue;
            return ['host' => rbCfgValue($src, $keys['host']) ?: 'localhost', 'port' => isset($keys['port']) ? (string)rbCfgValue($src, $keys['port']) : '',
                'name' => $name, 'user' => $user, 'pass' => (string)rbCfgValue($src, $keys['pass']),
                'prefix' => isset($keys['prefix']) ? (string)rbCfgValue($src, $keys['prefix']) : '', 'driver' => isset($keys['driver']) ? (string)rbCfgValue($src, $keys['driver']) : ''];
        }
    }
    return null;
}
function rbDbConnect(array $c, bool $unbuffered = false): PDO {
    if ($c['driver'] !== '' && preg_match('/pgsql|postgres|sqlite|sqlsrv|mssql|oci/i', $c['driver'])) throw new RuntimeException('Yalnızca MySQL/MariaDB veritabanları desteklenir (' . $c['driver'] . ').');
    $host = $c['host'] ?: 'localhost';
    $port = $c['port'];
    $sock = '';
    if (str_contains($host, ':')) {
        [$h, $rest] = explode(':', $host, 2);
        if ($rest !== '' && $rest[0] === '/') $sock = $rest; elseif (ctype_digit($rest)) $port = $rest;
        $host = $h !== '' ? $h : 'localhost';
    }
    $dsn = $sock !== '' ? 'mysql:unix_socket=' . $sock . ';dbname=' . $c['name'] . ';charset=utf8mb4'
        : 'mysql:host=' . $host . ';' . ($port !== '' ? 'port=' . $port . ';' : '') . 'dbname=' . $c['name'] . ';charset=utf8mb4';
    return new PDO($dsn, $c['user'], $c['pass'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => !$unbuffered]);
}
function rbDumpDb(array $c, string $file): array {
    $pdo = rbDbConnect($c);
    $pdoU = rbDbConnect($c, true);
    $out = fopen($file, 'wb');
    if (!$out) throw new RuntimeException('Yedek dosyası oluşturulamadı.');
    fwrite($out, "-- RBarut33AK veritabanı yedeği\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n\n");
    $tables = [];
    foreach ($pdo->query("SHOW FULL TABLES WHERE Table_type='BASE TABLE'", PDO::FETCH_NUM) as $r) {
        $t = (string)$r[0];
        if ($c['prefix'] === '' || str_starts_with($t, $c['prefix'])) $tables[] = $t;
    }
    $rows = 0;
    foreach ($tables as $t) {
        $q = '`' . str_replace('`', '``', $t) . '`';
        $cr = $pdo->query('SHOW CREATE TABLE ' . $q)->fetch(PDO::FETCH_NUM);
        fwrite($out, 'DROP TABLE IF EXISTS ' . $q . ";\n" . $cr[1] . ";\n\n");
        $bin = [];
        foreach ($pdo->query('SHOW COLUMNS FROM ' . $q, PDO::FETCH_ASSOC) as $col) $bin[] = (bool)preg_match('/binary|blob|bit/i', (string)$col['Type']);
        $st = $pdoU->query('SELECT * FROM ' . $q);
        $batch = [];
        $size = 0;
        while (($row = $st->fetch(PDO::FETCH_NUM)) !== false) {
            $vals = [];
            foreach ($row as $i => $v) {
                if ($v === null) $vals[] = 'NULL';
                elseif (!empty($bin[$i]) && $v !== '') $vals[] = '0x' . bin2hex((string)$v);
                elseif (is_int($v) || is_float($v)) $vals[] = (string)$v;
                else $vals[] = $pdo->quote((string)$v);
            }
            $line = '(' . implode(',', $vals) . ')';
            $batch[] = $line;
            $size += strlen($line);
            $rows++;
            if ($size > 524288 || count($batch) >= 250) {
                fwrite($out, 'INSERT INTO ' . $q . ' VALUES ' . implode(",\n", $batch) . ";\n");
                $batch = [];
                $size = 0;
            }
        }
        $st->closeCursor();
        if ($batch) fwrite($out, 'INSERT INTO ' . $q . ' VALUES ' . implode(",\n", $batch) . ";\n");
        fwrite($out, "\n");
    }
    fwrite($out, "SET FOREIGN_KEY_CHECKS=1;\n");
    fclose($out);
    return ['tables' => count($tables), 'rows' => $rows];
}
/** $exec: işlevsel olarak bir SQL ifadesi çalıştırır. Dönüş: [çalışan, atlanan, hatalar] */
function rbRunSqlFile(string $file, callable $exec): array {
    $h = fopen($file, 'rb');
    if (!$h) throw new RuntimeException('SQL dosyası açılamadı.');
    $stmt = '';
    $state = '';
    $done = 0;
    $skipped = 0;
    $errors = [];
    $run = static function (string $sql) use ($exec, &$done, &$skipped, &$errors): void {
        $sql = trim($sql);
        if ($sql === '' || count($errors) >= 20) return;
        if (preg_match('/^\s*(DROP\s+DATABASE|CREATE\s+DATABASE|USE\s|GRANT\s|REVOKE\s|CREATE\s+USER|ALTER\s+USER|DROP\s+USER|SET\s+PASSWORD|INSTALL\s+PLUGIN|DELIMITER\s)/i', $sql)
            || preg_match('/INTO\s+(OUT|DUMP)FILE|LOAD_FILE\s*\(|LOAD\s+DATA/i', $sql)) { $skipped++; return; }
        try { $exec($sql); $done++; } catch (Throwable $e) { $errors[] = mb_substr($e->getMessage(), 0, 200); }
    };
    while (($line = fgets($h)) !== false) {
        if ($state === '' && $stmt === '') {
            $t = ltrim($line);
            if ($t === '' || str_starts_with($t, '--') || $t[0] === '#') continue;
        }
        $len = strlen($line);
        $i = 0;
        while ($i < $len) {
            if ($state === '') {
                $j = $i + strcspn($line, "'\"`;#-/", $i);
                if ($j >= $len) { $stmt .= substr($line, $i); break; }
                $c = $line[$j];
                if ($c === ';') { $stmt .= substr($line, $i, $j - $i); $run($stmt); $stmt = ''; $i = $j + 1; continue; }
                if ($c === "'" || $c === '"' || $c === '`') { $state = $c; $stmt .= substr($line, $i, $j - $i + 1); $i = $j + 1; continue; }
                if ($c === '#' || ($c === '-' && ($line[$j + 1] ?? '') === '-')) { $stmt .= substr($line, $i, $j - $i) . "\n"; break; }
                if ($c === '/' && ($line[$j + 1] ?? '') === '*') { $state = '/*'; $stmt .= substr($line, $i, $j - $i + 2); $i = $j + 2; continue; }
                $stmt .= substr($line, $i, $j - $i + 1);
                $i = $j + 1;
            } elseif ($state === '/*') {
                $j = strpos($line, '*/', $i);
                if ($j === false) { $stmt .= substr($line, $i); break; }
                $stmt .= substr($line, $i, $j - $i + 2);
                $i = $j + 2;
                $state = '';
            } else {
                $j = $i + strcspn($line, $state . '\\', $i);
                if ($j >= $len) { $stmt .= substr($line, $i); break; }
                if ($line[$j] === '\\' && $state !== '`') { $stmt .= substr($line, $i, $j - $i + 2); $i = $j + 2; continue; }
                $stmt .= substr($line, $i, $j - $i + 1);
                $i = $j + 1;
                $state = '';
            }
        }
    }
    fclose($h);
    $run($stmt);
    return [$done, $skipped, $errors];
}
function rbBackupDirs(string $platform): array {
    $content = ['grav' => ['user/pages', 'user/data', 'user/config', 'user/accounts'], 'wordpress' => ['wp-content/uploads'], 'joomla' => ['images'],
        'drupal' => ['web/sites/default/files', 'sites/default/files'], 'processwire' => ['site/assets/files'], 'moodle' => [], 'opencart' => ['image'],
        'phpbb' => ['files', 'images'], 'prestashop' => ['img', 'upload']];
    $code = ['grav' => ['user/themes', 'user/plugins'], 'wordpress' => ['wp-content/themes', 'wp-content/plugins'], 'drupal' => ['web/themes/custom', 'web/modules/custom', 'themes/custom', 'modules/custom'],
        'joomla' => ['templates', 'plugins'], 'processwire' => ['site/templates', 'site/modules'], 'moodle' => ['theme', 'local'],
        'opencart' => ['catalog/view/theme', 'extension'], 'phpbb' => ['styles', 'ext'], 'prestashop' => ['themes', 'modules']];
    return ['content' => $content[$platform] ?? [], 'code' => $code[$platform] ?? []];
}
function rbSiteBase(): string {
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $path = rtrim(str_replace('\\', '/', dirname((string)($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
    return ($https ? 'https' : 'http') . '://' . (string)($_SERVER['HTTP_HOST'] ?? 'localhost') . $path;
}
function rbFetchToFile(string $url, string $dest, int $max): void {
    for ($hop = 0;; $hop++) {
        if ($hop > 3) throw new RuntimeException('Çok fazla yönlendirme.');
        validatePublicArchiveUrl($url);
        $h = fopen($dest, 'wb');
        if (!$h) throw new RuntimeException('Geçici dosya oluşturulamadı.');
        $location = '';
        $size = 0;
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 20, CURLOPT_TIMEOUT => 900, CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36', CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_HEADERFUNCTION => static function ($c, $hd) use (&$location) { if (stripos($hd, 'location:') === 0) $location = trim(substr($hd, 9)); return strlen($hd); },
            CURLOPT_WRITEFUNCTION => static function ($c, $d) use ($h, &$size, $max) { $size += strlen($d); return $size > $max ? 0 : fwrite($h, $d); }]);
        curl_exec($ch);
        $code = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $err = curl_error($ch);
        curl_close($ch);
        fclose($h);
        if ($code >= 300 && $code < 400 && $location !== '') {
            if (!preg_match('#^https?://#i', $location)) { $u = parse_url($url); $location = $u['scheme'] . '://' . $u['host'] . (isset($u['port']) ? ':' . $u['port'] : '') . ($location[0] === '/' ? $location : '/' . $location); }
            $url = $location;
            continue;
        }
        if ($size > $max) { @unlink($dest); throw new RuntimeException('Uzak dosya boyut sınırını aşıyor.'); }
        if ($code !== 200) { @unlink($dest); throw new RuntimeException('Bağlantıdan veri alınamadı (HTTP ' . $code . ($err !== '' ? ': ' . $err : '') . ').'); }
        return;
    }
}
function rbBuildBackup(string $platform, string $root, bool $withCode): array {
    $root = rtrim($root, '/\\');
    $tmpDir = sys_get_temp_dir();
    foreach (glob($tmpDir . '/rbarut33-export-*.zip') ?: [] as $old) if (@filemtime($old) < time() - 3600) @unlink($old);
    $dirs = rbBackupDirs($platform);
    $list = array_merge($dirs['content'], $withCode ? $dirs['code'] : []);
    $cfg = $platform === 'grav' ? null : rbDbConfig($platform, $root);
    if ($platform !== 'grav' && $cfg === null) throw new RuntimeException('Veritabanı bilgileri yapılandırma dosyasından okunamadı. Kurulum tamamlanmış olmalı.');
    $sqlFile = '';
    $stat = ['tables' => 0, 'rows' => 0];
    if ($cfg !== null) {
        $sqlFile = tempnam($tmpDir, 'rbq');
        try { $stat = rbDumpDb($cfg, $sqlFile); } catch (Throwable $e) { @unlink($sqlFile); throw new RuntimeException('Veritabanı yedeği alınamadı: ' . $e->getMessage()); }
    }
    $zipPath = tempnam($tmpDir, 'rbz');
    $zip = new ZipArchive();
    if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) { if ($sqlFile !== '') @unlink($sqlFile); throw new RuntimeException('ZIP oluşturulamadı.'); }
    $manifest = ['tool' => 'rbarut33ak', 'format' => 1, 'platform' => $platform, 'created' => gmdate('c'), 'prefix' => $cfg['prefix'] ?? '', 'hasDb' => $sqlFile !== '', 'siteUrl' => rbSiteBase(), 'includeCode' => $withCode, 'dirs' => []];
    if ($sqlFile !== '') $zip->addFile($sqlFile, 'database.sql');
    $n = 0;
    $files = 0;
    foreach ($list as $rel) {
        $abs = $root . '/' . $rel;
        if (!is_dir($abs) || is_link($abs)) continue;
        $manifest['dirs'][] = $rel;
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($abs, FilesystemIterator::SKIP_DOTS | FilesystemIterator::CURRENT_AS_FILEINFO), RecursiveIteratorIterator::LEAVES_ONLY, RecursiveIteratorIterator::CATCH_GET_CHILD);
        foreach ($it as $f) {
            if ($f->isLink() || !$f->isFile() || !$f->isReadable()) continue;
            $entry = 'files/' . $rel . '/' . str_replace('\\', '/', substr($f->getPathname(), strlen($abs) + 1));
            $zip->addFile($f->getPathname(), $entry);
            $files++;
            if (++$n % 300 === 0) { $zip->close(); $zip->open($zipPath); }
        }
    }
    $zip->addFromString('manifest.json', json_encode($manifest, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    $zip->close();
    if ($sqlFile !== '') @unlink($sqlFile);
    $token = bin2hex(random_bytes(16));
    $final = $tmpDir . '/rbarut33-export-' . $token . '.zip';
    if (!@rename($zipPath, $final) && !@copy($zipPath, $final)) { @unlink($zipPath); throw new RuntimeException('Yedek dosyası kaydedilemedi.'); }
    @unlink($zipPath);
    return ['token' => $token, 'size' => (int)filesize($final), 'name' => $platform . '-yedek-' . date('Ymd-His') . '.zip', 'tables' => $stat['tables'], 'rows' => $stat['rows'], 'files' => $files];
}
function rbSafeEntry(string $name): bool {
    return $name !== '' && !str_contains($name, "\0") && !str_contains($name, '\\') && $name[0] !== '/' && !preg_match('/^[A-Za-z]:/', $name)
        && !in_array('..', explode('/', $name), true);
}


if (in_array(($_POST['action'] ?? ''), ['site_export_build', 'site_export_download', 'site_import'], true)) {
    $act = (string)$_POST['action'];
    $json = static function (array $d): void { header('Content-Type: application/json; charset=utf-8'); echo json_encode($d, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE); exit; };
    $fail = static function (string $m) use ($json): void { $json(['ok' => false, 'error' => $m]); };
    if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
    @set_time_limit(0);
    @ignore_user_abort(true);
    if ($act === 'site_export_download') {
        $token = (string)($_POST['token'] ?? '');
        $file = sys_get_temp_dir() . '/rbarut33-export-' . $token . '.zip';
        if (!preg_match('/^[a-f0-9]{32}$/', $token) || !is_file($file)) respond('ERROR:0:Yedek dosyası bulunamadı veya süresi doldu. Yeniden oluşturun.', 404);
        $name = preg_replace('/[^A-Za-z0-9._-]/', '', (string)($_POST['name'] ?? 'yedek.zip')) ?: 'yedek.zip';
        while (ob_get_level() > 0) @ob_end_clean();
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Content-Length: ' . filesize($file));
        header('Cache-Control: no-store');
        readfile($file);
        @unlink($file);
        exit;
    }
    $platform = strtolower((string)($_POST['platform'] ?? ''));
    $known = ['grav', 'wordpress', 'joomla', 'drupal', 'processwire', 'moodle', 'opencart', 'phpbb','smf','concrete','mybb','abantecart','piwigo', 'prestashop'];
    if (!in_array($platform, $known, true) || !in_array($platform, array_map('strtolower', detectInstalledPlatforms()), true)) $fail('Platform kurulu olarak doğrulanamadı.');
    $root = realpath(TARGET_DIR);
    if ($root === false) $fail('Yayın dizini bulunamadı.');
    if ($act === 'site_export_build') {
        try { $r = rbBuildBackup($platform, $root, ($_POST['with_code'] ?? '') === '1'); } catch (Throwable $e) { $fail($e->getMessage()); }
        $json(['ok' => true] + $r);
    }
    // ---- site_import ----
    if (($_POST['confirm_overwrite'] ?? '') !== 'yes') $fail('İçe aktarma mevcut içeriğin üzerine yazar; onay kutusunu işaretleyin.');
    $tmp = tempnam(sys_get_temp_dir(), 'rbi');
    $cleanup = [$tmp];
    $backupDir = '';
    try {
        if (isset($_FILES['import_file']) && is_array($_FILES['import_file']) && (int)$_FILES['import_file']['error'] !== UPLOAD_ERR_NO_FILE) {
            $f = $_FILES['import_file'];
            if ((int)$f['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Dosya yüklenemedi veya sunucunun yükleme sınırını aşıyor (hata kodu ' . (int)$f['error'] . '). Dosyayı URL ile aktarmayı deneyin.');
            if (!is_uploaded_file((string)$f['tmp_name']) || (int)$f['size'] > MAX_ARCHIVE_BYTES) throw new RuntimeException('Dosya geçersiz veya 1 GiB sınırını aşıyor.');
            if (!in_array(strtolower(pathinfo((string)$f['name'], PATHINFO_EXTENSION)), ['zip', 'sql'], true)) throw new RuntimeException('Yalnızca .zip (bu araçla alınan yedek) ve .sql dosyaları kabul edilir.');
            if (!move_uploaded_file((string)$f['tmp_name'], $tmp)) throw new RuntimeException('Yüklenen dosya taşınamadı.');
        } elseif (trim((string)($_POST['import_url'] ?? '')) !== '') {
            rbFetchToFile(trim((string)$_POST['import_url']), $tmp, MAX_ARCHIVE_BYTES);
        } else throw new RuntimeException('Dosya seçin veya bir bağlantı girin.');
        $head = (string)file_get_contents($tmp, false, null, 0, 4);
        $isZip = str_starts_with($head, 'PK');
        $zip = null;
        $manifest = [];
        $sqlPath = '';
        $dirs = rbBackupDirs($platform);
        $allowedDirs = array_merge($dirs['content'], $dirs['code']);
        $entries = [];
        if ($isZip) {
            $zip = new ZipArchive();
            if ($zip->open($tmp, ZipArchive::CHECKCONS) !== true) throw new RuntimeException('Geçerli bir ZIP arşivi değil.');
            $mf = $zip->getFromName('manifest.json');
            $manifest = $mf !== false ? (json_decode($mf, true) ?: []) : [];
            if (isset($manifest['platform']) && strtolower((string)$manifest['platform']) !== $platform) throw new RuntimeException('Bu yedek ' . $manifest['platform'] . ' platformuna ait; seçili platform ' . $platform . '.');
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $n = (string)$zip->getNameIndex($i);
                if (str_ends_with($n, '/')) continue;
                if ($n === 'database.sql' || $n === 'manifest.json') continue;
                if (!rbSafeEntry($n) || !str_starts_with($n, 'files/')) throw new RuntimeException('Arşivde güvenli olmayan veya tanınmayan yol var: ' . $n);
                $rel = substr($n, 6);
                $ok = false;
                $isCode = false;
                foreach ($allowedDirs as $d) if (str_starts_with($rel, $d . '/')) { $ok = true; $isCode = in_array($d, $dirs['code'], true); break; }
                if (!$ok) throw new RuntimeException('Arşiv bu platformda izin verilmeyen bir klasöre yazmak istiyor: ' . $rel);
                $entries[$i] = [$rel, $isCode];
            }
            if ($zip->locateName('database.sql') !== false) {
                $sqlPath = tempnam(sys_get_temp_dir(), 'rbs');
                $cleanup[] = $sqlPath;
                $in = $zip->getStream('database.sql');
                $o = fopen($sqlPath, 'wb');
                if (!$in || !$o) throw new RuntimeException('database.sql çıkarılamadı.');
                stream_copy_to_stream($in, $o);
                fclose($in);
                fclose($o);
            }
        } else {
            $sqlPath = $tmp;
        }
        $cfg = null;
        if ($sqlPath !== '') {
            if ($platform === 'grav') { if ($isZip) $sqlPath = ''; else throw new RuntimeException('Grav veritabanı kullanmaz; .sql yüklenemez.'); }
            else {
                $cfg = rbDbConfig($platform, $root);
                if ($cfg === null) throw new RuntimeException('Veritabanı bilgileri yapılandırma dosyasından okunamadı. Önce kurulumu tamamlayın.');
                if (isset($manifest['prefix']) && (string)$manifest['prefix'] !== $cfg['prefix']) throw new RuntimeException('Tablo öneki uyuşmuyor: yedekte "' . $manifest['prefix'] . '", bu sitede "' . $cfg['prefix'] . '". Aksi halde site tabloları göremez; işlem yapılmadı.');
                $pdo = rbDbConnect($cfg);
            }
        }
        if ($sqlPath === '' && !$entries) throw new RuntimeException('Paket içinde aktarılacak veritabanı veya dosya bulunamadı.');
        // Güvenlik yedeği: üzerine yazılmadan önce mevcut durum erişime kapalı bir klasöre alınır.
        $backupDir = $root . '/.rbarut33-yedek-' . date('Ymd-His') . '-' . bin2hex(random_bytes(6));
        if (!@mkdir($backupDir, 0755, true)) throw new RuntimeException('Güvenlik yedeği klasörü oluşturulamadı; işlem yapılmadı.');
        @file_put_contents($backupDir . '/.htaccess', "Require all denied\nDeny from all\n");
        @file_put_contents($backupDir . '/index.html', '');
        if ($cfg !== null) { try { rbDumpDb($cfg, $backupDir . '/onceki-veritabani.sql'); } catch (Throwable $e) { throw new RuntimeException('Mevcut veritabanının güvenlik yedeği alınamadı; işlem yapılmadı: ' . $e->getMessage()); } }
        $wrote = 0; $skipFiles = 0; $failFiles = 0;
        foreach ($entries as $i => [$rel, $isCode]) {
            $dest = $root . '/' . $rel;
            if (!$isCode && (preg_match('/\.(php\d?|phtml|phar|pht|shtml)$/i', $rel) || str_starts_with(basename($rel), '.ht'))) { $skipFiles++; continue; }
            if (is_link($dest) || (is_dir($dest))) { $skipFiles++; continue; }
            if (!is_dir(dirname($dest)) && !@mkdir(dirname($dest), 0755, true)) { $failFiles++; continue; }
            if (is_file($dest)) {
                $bak = $backupDir . '/files/' . $rel;
                if (!is_dir(dirname($bak))) @mkdir(dirname($bak), 0755, true);
                @copy($dest, $bak);
            }
            $in = $zip->getStream((string)$zip->getNameIndex($i));
            $o = $in ? @fopen($dest, 'wb') : false;
            if (!$in || !$o) { if ($in) fclose($in); $failFiles++; continue; }
            stream_copy_to_stream($in, $o);
            fclose($in);
            fclose($o);
            @chmod($dest, 0644);
            $wrote++;
        }
        if ($zip) $zip->close();
        $dbMsg = '';
        if ($sqlPath !== '' && $cfg !== null) {
            [$done, $skippedSql, $errs] = rbRunSqlFile($sqlPath, static function (string $sql) use ($pdo) { $pdo->exec($sql); });
            $dbMsg = ' Veritabanı: ' . $done . ' SQL ifadesi çalıştı' . ($skippedSql ? ', ' . $skippedSql . ' tehlikeli ifade atlandı' : '') . (count($errs) ? ', ' . count($errs) . ' hata (ilki: ' . $errs[0] . ')' : '') . '.';
            // Adres düzeltme: taşınan sitenin kayıtlı adresi bu adrese çevrilir.
            $base = rbSiteBase();
            try {
                if ($platform === 'wordpress' && !empty($manifest['siteUrl']) && rtrim((string)$manifest['siteUrl'], '/') !== $base) {
                    $pdo->prepare('UPDATE `' . str_replace('`', '``', $cfg['prefix']) . 'options` SET option_value=? WHERE option_name IN (\'siteurl\',\'home\')')->execute([$base]);
                    $dbMsg .= ' Site adresi ' . $base . ' olarak güncellendi (yazı içindeki eski bağlantılar değişmez).';
                } elseif ($platform === 'prestashop' && !empty($manifest['siteUrl']) && rtrim((string)$manifest['siteUrl'], '/') !== $base) {
                    $p = parse_url($base);
                    $pdo->prepare('UPDATE `' . str_replace('`', '``', $cfg['prefix']) . 'shop_url` SET domain=?, domain_ssl=?, physical_uri=?')->execute([$p['host'], $p['host'], ($p['path'] ?? '') . '/']);
                    $dbMsg .= ' Mağaza adresi güncellendi.';
                }
            } catch (Throwable $e) { $dbMsg .= ' Adres güncellenemedi: ' . mb_substr($e->getMessage(), 0, 120); }
        }
        foreach ($cleanup as $c) @unlink($c);
        $json(['ok' => true, 'message' => $wrote . ' dosya yazıldı' . ($skipFiles ? ', ' . $skipFiles . ' dosya güvenlik nedeniyle atlandı (içerik klasörlerinde PHP/.htaccess)' : '') . ($failFiles ? ', ' . $failFiles . ' dosya yazılamadı' : '') . '.' . $dbMsg . ' Önceki durumun yedeği ' . basename($backupDir) . ' klasöründe (erişime kapalı).']);
    } catch (Throwable $e) {
        foreach ($cleanup as $c) @unlink($c);
        $fail($e->getMessage());
    }
}


if (($_POST['action'] ?? '') === 'post_export') {
    if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
    @set_time_limit(0);
    if(!in_array('wordpress',array_map('strtolower',detectInstalledPlatforms()),true))respond('ERROR:0:WordPress kurulu olarak doğrulanamadı.',400);
    $root=realpath(TARGET_DIR);
    if($root===false)respond('ERROR:0:Yayın dizini bulunamadı.',500);
    rbarut33LoadWordPress($root);
    define('WP_USE_THEMES',false);ob_start();require_once $root.'/wp-load.php';require_once ABSPATH.'wp-admin/includes/export.php';ob_end_clean();
    if(!is_blog_installed())respond('ERROR:0:Önce WordPress kurulum ekranını tamamlayın.',400);
    $what=(string)($_POST['export_content']??'all');if(!in_array($what,['all','post','page'],true))$what='all';
    $admins=get_users(['role'=>'administrator','number'=>1,'orderby'=>'ID','fields'=>'ID']);if($admins)wp_set_current_user((int)$admins[0]);
    // WordPress'in kendi dışa aktarıcısı (WXR 1.2): eklenti gerekmez; güncel yazılar, sayfalar, kategoriler, etiketler ve yorumlar dahildir.
    export_wp(['content'=>$what]);
    exit;
}
if (($_POST['action'] ?? '') === 'post_import') {
    header('Content-Type: application/json; charset=utf-8');
    $fail=static function(string $m): void{echo json_encode(['ok'=>false,'error'=>$m],JSON_UNESCAPED_UNICODE);exit;};
    if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
    @set_time_limit(0);@ignore_user_abort(true);
    if(!in_array('wordpress',array_map('strtolower',detectInstalledPlatforms()),true))$fail('WordPress kurulu olarak doğrulanamadı. Yazı aktarma yalnızca WordPress için desteklenir.');
    $root=realpath(TARGET_DIR);
    if($root===false||!is_file($root.'/wp-load.php')||(!is_file($root.'/wp-config.php')&&!is_file(dirname($root).'/wp-config.php')))$fail('Önce WordPress kurulum ekranını tamamlayın.');
    $maxBytes=50*1024*1024;$raw='';
    try{
        if(isset($_FILES['import_file'])&&is_array($_FILES['import_file'])&&(int)$_FILES['import_file']['error']!==UPLOAD_ERR_NO_FILE){
            $f=$_FILES['import_file'];
            if((int)$f['error']!==UPLOAD_ERR_OK)throw new RuntimeException('Dosya yüklenemedi veya sunucunun yükleme sınırını aşıyor (hata kodu '.(int)$f['error'].'). Dosyayı URL ile aktarmayı deneyin.');
            if(!is_uploaded_file((string)$f['tmp_name'])||(int)$f['size']>$maxBytes)throw new RuntimeException('Dosya geçersiz veya 50 MB sınırını aşıyor.');
            if(!in_array(strtolower(pathinfo((string)$f['name'],PATHINFO_EXTENSION)),['xml','json'],true))throw new RuntimeException('Yalnızca .xml (WordPress dışa aktarma) ve .json dosyaları kabul edilir.');
            $raw=(string)file_get_contents((string)$f['tmp_name']);
        }elseif(trim((string)($_POST['import_url']??''))!==''){
            $url=trim((string)$_POST['import_url']);
            for($hop=0;;$hop++){
                if($hop>3)throw new RuntimeException('Çok fazla yönlendirme.');
                validatePublicArchiveUrl($url);
                $buf='';$location='';$ch=curl_init($url);
                curl_setopt_array($ch,[CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>20,CURLOPT_TIMEOUT=>300,CURLOPT_USERAGENT=>'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,
                    CURLOPT_HEADERFUNCTION=>static function($c,$h) use (&$location){if(stripos($h,'location:')===0)$location=trim(substr($h,9));return strlen($h);},
                    CURLOPT_WRITEFUNCTION=>static function($c,$d) use (&$buf,$maxBytes){$buf.=$d;return strlen($buf)>$maxBytes?0:strlen($d);}]);
                curl_exec($ch);$code=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);$err=curl_error($ch);curl_close($ch);
                if($code>=300&&$code<400&&$location!==''){
                    if(!preg_match('#^https?://#i',$location)){$u=parse_url($url);$location=$u['scheme'].'://'.$u['host'].(isset($u['port'])?':'.$u['port']:'').($location[0]==='/'?$location:'/'.$location);}
                    $url=$location;continue;
                }
                if(strlen($buf)>$maxBytes)throw new RuntimeException('Uzak dosya 50 MB sınırını aşıyor.');
                if($code!==200)throw new RuntimeException('Bağlantıdan veri alınamadı (HTTP '.$code.($err!==''?': '.$err:'').').');
                $raw=$buf;break;
            }
        }else throw new RuntimeException('Dosya seçin veya bir bağlantı girin.');
    }catch(Throwable $e){$fail($e->getMessage());}
    $trim=ltrim($raw,"\xEF\xBB\xBF \t\r\n");$posts=[];
    if($trim!==''&&$trim[0]==='<'){
        libxml_use_internal_errors(true);
        $xml=@simplexml_load_string($trim,'SimpleXMLElement',LIBXML_NONET|LIBXML_COMPACT|LIBXML_PARSEHUGE);
        if(!$xml||!isset($xml->channel))$fail('Geçerli bir WordPress dışa aktarma (WXR) XML dosyası değil.');
        $ns=$xml->getNamespaces(true);$wpNs=$ns['wp']??'http://wordpress.org/export/1.2/';$cNs=$ns['content']??'http://purl.org/rss/1.0/modules/content/';$eNs=$ns['excerpt']??'http://wordpress.org/export/1.2/excerpt/';
        foreach($xml->channel->item as $it){
            $wp=$it->children($wpNs);$cats=[];$tags=[];
            foreach($it->category as $c){$dom=(string)$c['domain'];if($dom==='category')$cats[]=(string)$c;elseif($dom==='post_tag')$tags[]=(string)$c;}
            $posts[]=['title'=>(string)$it->title,'content'=>(string)$it->children($cNs)->encoded,'excerpt'=>(string)$it->children($eNs)->encoded,'date'=>(string)$wp->post_date,'status'=>(string)$wp->status,'slug'=>(string)$wp->post_name,'type'=>(string)$wp->post_type,'categories'=>$cats,'tags'=>$tags];
        }
    }elseif($trim!==''&&($trim[0]==='{'||$trim[0]==='[')){
        $j=json_decode($trim,true);
        if(!is_array($j))$fail('JSON dosyası okunamadı.');
        $list=isset($j['posts'])&&is_array($j['posts'])?$j['posts']:(array_is_list($j)?$j:[$j]);
        $str=static function($v):string{if(is_array($v))$v=$v['rendered']??'';return is_scalar($v)?(string)$v:'';};
        $names=static function($v):array{if(is_string($v))$v=explode(',',$v);return is_array($v)?array_values(array_filter(array_map(static fn($x)=>trim(is_scalar($x)?(string)$x:''),$v),'strlen')):[];};
        foreach($list as $it){
            if(!is_array($it))continue;
            $posts[]=['title'=>$str($it['title']??''),'content'=>$str($it['content']??''),'excerpt'=>$str($it['excerpt']??''),'date'=>$str($it['date']??''),'status'=>$str($it['status']??'publish'),'slug'=>$str($it['slug']??''),'type'=>$str($it['type']??'post'),'categories'=>$names($it['categories']??[]),'tags'=>$names($it['tags']??[])];
        }
    }else $fail('Dosya biçimi tanınmadı. WordPress XML (WXR) veya JSON gerekir.');
    if(!$posts)$fail('Dosyada aktarılacak yazı bulunamadı.');
    define('WP_USE_THEMES',false);ob_start();require_once $root.'/wp-load.php';require_once ABSPATH.'wp-admin/includes/post.php';require_once ABSPATH.'wp-admin/includes/taxonomy.php';ob_end_clean();
    if(!is_blog_installed())$fail('Önce WordPress kurulum ekranını tamamlayın.');
    $admins=get_users(['role'=>'administrator','number'=>1,'orderby'=>'ID','fields'=>'ID']);
    if(!$admins)$fail('WordPress yönetici kullanıcısı bulunamadı.');
    $authorId=(int)$admins[0];wp_set_current_user($authorId);
    $imported=0;$dupes=0;$bad=0;$other=0;$errs=[];
    foreach($posts as $pp){
        $type=strtolower(trim($pp['type']))?:'post';$status=strtolower(trim($pp['status']))?:'publish';
        if(!in_array($type,['post','page'],true)||!in_array($status,['publish','draft','pending','private','future'],true)){$other++;continue;}
        $title=trim($pp['title']);
        if($title===''&&trim($pp['content'])===''){$bad++;continue;}
        $ts=($pp['date']!==''&&strpos($pp['date'],'0000-00-00')!==0)?strtotime($pp['date']):false;
        $date=$ts?gmdate('Y-m-d H:i:s',$ts):'';
        if($ts&&preg_match('/^\d{4}-\d\d-\d\d \d\d:\d\d:\d\d$/',trim($pp['date'])))$date=trim($pp['date']);
        if($title!==''&&post_exists($title,'',$date,$type)){$dupes++;continue;}
        $arr=['post_title'=>$title,'post_content'=>$pp['content'],'post_excerpt'=>$pp['excerpt'],'post_status'=>$status,'post_type'=>$type,'post_author'=>$authorId];
        if($pp['slug']!=='')$arr['post_name']=sanitize_title($pp['slug']);
        if($date!=='')$arr['post_date']=$date;
        $id=wp_insert_post(wp_slash($arr),true);
        if(is_wp_error($id)||!$id){$bad++;if(count($errs)<3)$errs[]=is_wp_error($id)?$id->get_error_message():'bilinmeyen hata';continue;}
        if($type==='post'){
            if($pp['categories']){$ids=[];foreach($pp['categories'] as $cn){$cid=wp_create_category($cn);if($cid)$ids[]=(int)$cid;}if($ids)wp_set_post_categories($id,$ids);}
            if($pp['tags'])wp_set_post_tags($id,$pp['tags']);
        }
        $imported++;
    }
    echo json_encode(['ok'=>true,'imported'=>$imported,'message'=>$imported.' içerik aktarıldı, '.$dupes.' tanesi zaten vardı (atlandı), '.$bad.' tanesi aktarılamadı, '.$other.' desteklenmeyen öğe (ek dosya, menü, taslak çöp vb.) yok sayıldı.'.($errs?' Hata: '.implode(' | ',$errs):'')],JSON_UNESCAPED_UNICODE);
    exit;
}
if (in_array(($_POST['action'] ?? ''), ['component_list','component_remove','component_upload','component_activate'], true)) {
    $platform=strtolower((string)($_POST['platform']??''));$type=(string)($_POST['type']??'');
    $known=['grav'=>'Grav','wordpress'=>'WordPress','joomla'=>'Joomla','drupal'=>'Drupall','processwire'=>'ProcessWire','moodle'=>'Moodle','opencart'=>'OpenCart','phpbb'=>'phpBB','smf'=>'SMF','concrete'=>'Concrete','mybb'=>'MyBB','abantecart'=>'AbanteCart','piwigo'=>'Piwigo','prestashop'=>'PrestaShop'];
    $__alias=['concrete cms'=>'concrete','drupall'=>'drupal'];$installed=array_map(static fn($n)=>$__alias[strtolower($n)]??strtolower($n),detectInstalledPlatforms());if(!isset($known[$platform])||!in_array($platform,$installed,true))respond('ERROR:0:Platform kurulu olarak doğrulanamadı.',400);
    $map=['grav'=>['theme'=>'user/themes','plugin'=>'user/plugins'],'wordpress'=>['theme'=>'wp-content/themes','plugin'=>'wp-content/plugins'],'drupal'=>['theme'=>'web/themes/custom','plugin'=>'web/modules/custom'],'joomla'=>['theme'=>'templates','plugin'=>'plugins'],'processwire'=>['theme'=>'site/templates','plugin'=>'site/modules'],'moodle'=>['theme'=>'theme','plugin'=>'local'],'opencart'=>['theme'=>'catalog/view/theme','plugin'=>'extension'],'phpbb'=>['theme'=>'styles','plugin'=>'ext'],'smf'=>['theme'=>'Themes','plugin'=>'Packages'],'concrete'=>['theme'=>'application/themes','plugin'=>'application/packages'],'mybb'=>['theme'=>'inc/themes','plugin'=>'inc/plugins'],'abantecart'=>['theme'=>'storefront/view','plugin'=>'extensions'],'piwigo'=>['theme'=>'themes','plugin'=>'plugins'],'prestashop'=>['theme'=>'themes','plugin'=>'modules']];
    if(!isset($map[$platform]))respond('ERROR:0:Bu platformun tema/eklenti klasör eşlemesi henüz etkinleştirilmedi; hiçbir dosya değiştirilmedi.',400);
    $root=realpath(TARGET_DIR);if($root===false)respond('ERROR:0:Yayın dizini bulunamadı.',500);
    if($platform==='wordpress'&&in_array($_POST['action'],['component_list','component_activate'],true)){
        rbarut33LoadWordPress($root);
        $rbRequest=['action'=>(string)$_POST['action'],'type'=>$type,'name'=>(string)($_POST['name']??''),'enabled'=>(string)($_POST['enabled']??'')];
        define('WP_USE_THEMES',false);ob_start();require_once $root.'/wp-load.php';require_once ABSPATH.'wp-admin/includes/plugin.php';ob_end_clean();
        if(!is_blog_installed())respond('ERROR:0:Önce WordPress kurulum ekranını tamamlayın.',400);
        if($rbRequest['action']==='component_activate'){
            $rbName=$rbRequest['name'];$rbOn=$rbRequest['enabled']==='true';
            if($rbRequest['type']==='theme'){
                if(!$rbOn)respond('ERROR:0:Etkin temayı kapatmak için önce başka bir tema seçin.',400);
                if(!wp_get_theme($rbName)->exists())respond('ERROR:0:Tema bulunamadı.',400);
                switch_theme($rbName);
            }else{
                $rbFile='';foreach(array_keys(get_plugins()) as $f){if($f===$rbName||dirname($f)===$rbName){$rbFile=$f;break;}}
                if($rbFile==='')respond('ERROR:0:Eklenti bulunamadı.',400);
                if($rbOn){$result=activate_plugin($rbFile);if(is_wp_error($result))respond('ERROR:0:'.$result->get_error_message(),400);}else deactivate_plugins($rbFile);
            }
            header('Content-Type: application/json; charset=utf-8');echo json_encode(['ok'=>true]);exit;
        }
    }
    if($_POST['action']==='component_list'){
        $scan=[
            'grav'=>['theme'=>[['user/themes',true,'Kullanıcı teması',false],['system/themes',false,'Grav varsayılanı',false]],'plugin'=>[['user/plugins',true,'Kullanıcı eklentisi',false],['system/plugins',false,'Grav varsayılanı',false]]],
            'wordpress'=>['theme'=>[['wp-content/themes',true,'Tema',false]],'plugin'=>[['wp-content/plugins',true,'Eklenti',false],['wp-content/mu-plugins',false,'Zorunlu eklenti',false]]],
            'drupal'=>['theme'=>[['web/themes/custom',true,'Özel tema',false],['web/themes/contrib',true,'Katkı teması',false],['web/core/themes',false,'Drupal çekirdeği',false]],'plugin'=>[['web/modules/custom',true,'Özel modül',false],['web/modules/contrib',true,'Katkı modülü',false],['web/core/modules',false,'Drupal çekirdeği',false]]],
            'joomla'=>['theme'=>[['templates',true,'Site şablonu',false],['administrator/templates',false,'Yönetim varsayılanı',false]],'plugin'=>[['plugins',true,'Eklenti',true]]],
            'processwire'=>['theme'=>[['site/templates',true,'Site teması',false]],'plugin'=>[['site/modules',true,'Site modülü',false],['wire/modules',false,'ProcessWire çekirdeği',true]]],
            'moodle'=>['theme'=>[['theme',true,'Tema',false]],'plugin'=>[['local',true,'Yerel eklenti',true],['mod',false,'Moodle yerleşik etkinlikleri',true],['blocks',false,'Moodle yerleşik blokları',true],['auth',false,'Moodle yerleşik kimlik doğrulama',true],['enrol',false,'Moodle yerleşik kayıt eklentileri',true],['filter',false,'Moodle yerleşik filtreleri',true],['report',false,'Moodle yerleşik raporları',true],['admin/tool',false,'Moodle yönetim araçları',true]]],
            'opencart'=>['theme'=>[['catalog/view/theme',true,'Tema',false]],'plugin'=>[['extension',true,'Eklenti',true]]],
            'phpbb'=>['theme'=>[['styles',true,'Stil',false]],'plugin'=>[['ext',true,'Eklenti',true]]],
            'prestashop'=>['theme'=>[['themes',true,'Tema',false]],'plugin'=>[['modules',true,'Modül',false]]],
            'smf'=>['theme'=>[['Themes',true,'Tema',false]],'plugin'=>[['Packages',true,'Mod paketi',false]]],
            'concrete'=>['theme'=>[['application/themes',true,'Tema',false]],'plugin'=>[['application/packages',true,'Paket',false]]],
            'mybb'=>['theme'=>[['inc/themes',true,'Tema',false]],'plugin'=>[['inc/plugins',true,'Eklenti',false]]],
            'abantecart'=>['theme'=>[['storefront/view',true,'Şablon',false]],'plugin'=>[['extensions',true,'Eklenti',true]]],
            'piwigo'=>['theme'=>[['themes',true,'Tema',false]],'plugin'=>[['plugins',true,'Eklenti',false]]]
        ];
        $out=['themes'=>[],'plugins'=>[]];$seen=['themes'=>[],'plugins'=>[]];
        foreach(['theme'=>'themes','plugin'=>'plugins'] as $kind=>$plural){
            foreach($scan[$platform][$kind]??[] as [$relativePath,$canRemove,$label,$nested]){
                $basePath=$root.DIRECTORY_SEPARATOR.str_replace('/',DIRECTORY_SEPARATOR,$relativePath);
                if(!is_dir($basePath)||is_link($basePath))continue;
                foreach(scandir($basePath)?:[] as $entry){
                    if($entry==='.'||$entry==='..')continue;
                    if($platform==='wordpress'&&$kind==='plugin'&&is_file($basePath.DIRECTORY_SEPARATOR.$entry)&&!is_link($basePath.DIRECTORY_SEPARATOR.$entry)&&strtolower(pathinfo($entry,PATHINFO_EXTENSION))==='php'){$fileHead=(string)@file_get_contents($basePath.DIRECTORY_SEPARATOR.$entry,false,null,0,8192);if(preg_match('/Plugin Name\\s*:/i',$fileHead)){$relativeName=$relativePath.'/'.$entry;$key=strtolower($relativeName);if(!isset($seen[$plural][$key])){$seen[$plural][$key]=true;$out[$plural][]=['name'=>$relativeName,'label'=>$entry,'kind'=>'Dosya tabanlı eklenti','removable'=>false];}}continue;}
                    $entryPath=$basePath.DIRECTORY_SEPARATOR.$entry;
                    if(!is_dir($entryPath)||is_link($entryPath))continue;
                    if($nested){
                        foreach(scandir($entryPath)?:[] as $child){
                            if($child==='.'||$child==='..')continue;
                            $childPath=$entryPath.DIRECTORY_SEPARATOR.$child;
                            if(!is_dir($childPath)||is_link($childPath))continue;
                            $relativeName=$relativePath.'/'.$entry.'/'.$child;$key=strtolower($relativeName);
                            if(isset($seen[$plural][$key]))continue;$seen[$plural][$key]=true;
                            $out[$plural][]=['name'=>$relativeName,'label'=>$entry.'/'.$child,'kind'=>$label,'removable'=>$canRemove];
                        }
                        continue;
                    }
                    $relativeName=$relativePath.'/'.$entry;$key=strtolower($relativeName);
                    if(isset($seen[$plural][$key]))continue;$seen[$plural][$key]=true;
                    $default=$platform==='wordpress'&&$kind==='theme'&&preg_match('/^twenty/i',$entry);if($platform==='moodle'&&$kind==='theme'&&in_array(strtolower($entry),['boost','classic'],true))$default=true;
                    if($platform==='joomla'&&$kind==='theme'&&in_array(strtolower($entry),['atum','cassiopeia'],true))$default=true;
                    if($platform==='phpbb'&&$kind==='theme'&&strtolower($entry)==='prosilver')$default=true;
                    if($platform==='prestashop'&&$kind==='theme'&&strtolower($entry)==='classic')$default=true;
                    $out[$plural][]=['name'=>$relativeName,'label'=>$entry,'kind'=>$default?'Varsayılan':$label,'removable'=>$canRemove&&!$default];
                }
            }
        }
        if($platform==='grav'){
            $systemConfig=$root.DIRECTORY_SEPARATOR.'user'.DIRECTORY_SEPARATOR.'config'.DIRECTORY_SEPARATOR.'system.yaml';
            $systemYaml=is_file($systemConfig)?(string)@file_get_contents($systemConfig):'';
            $activeTheme='';$configLines=preg_split('/\\r\\n|\\n|\\r/',$systemYaml);$inPages=false;$pagesIndent=0;
            foreach($configLines as $configLine){
                if(!$inPages&&preg_match('/^(\\s*)pages\\s*:/',$configLine,$pm)){$inPages=true;$pagesIndent=strlen($pm[1]);continue;}
                if(!$inPages)continue;
                if(trim($configLine)===''||preg_match('/^\\s*#/',$configLine))continue;
                preg_match('/^(\\s*)/',$configLine,$im);$indent=strlen($im[1]);
                if($indent<=$pagesIndent)break;
                if(preg_match('/^\\s+theme\\s*:\\s*([A-Za-z0-9_-]+)/',$configLine,$tm)){$activeTheme=$tm[1];break;}
            }
            foreach($out['themes'] as &$item){$item['active']=($item['name']==='user/themes/'.$activeTheme);$item['activatable']=str_starts_with($item['name'],'user/themes/');}unset($item);
            foreach($out['plugins'] as &$item){
                $pluginName=substr($item['name'],strlen('user/plugins/'));
                $cfg=$root.DIRECTORY_SEPARATOR.'user'.DIRECTORY_SEPARATOR.'config'.DIRECTORY_SEPARATOR.'plugins'.DIRECTORY_SEPARATOR.$pluginName.'.yaml';
                $cfgText=is_file($cfg)?(string)@file_get_contents($cfg):'';
                $item['active']=preg_match('/^enabled\\s*:\\s*(?:true|1|yes)\\s*$/mi',$cfgText)===1;
                $item['activatable']=str_starts_with($item['name'],'user/plugins/');
            }unset($item);
        }elseif($platform==='wordpress'){
            $rbActive=array_map(static fn($f)=>dirname($f)==='.'?$f:dirname($f),(array)get_option('active_plugins',[]));
            foreach($out['themes'] as &$item){$item['active']=basename($item['name'])===get_option('stylesheet');$item['activatable']=true;}unset($item);
            foreach($out['plugins'] as &$item){$item['active']=in_array(basename($item['name']),$rbActive,true);$item['activatable']=!str_starts_with($item['name'],'wp-content/mu-plugins/');}unset($item);
        }else{
            foreach($out['themes'] as &$item){$item['active']=false;$item['activatable']=false;}unset($item);
            foreach($out['plugins'] as &$item){$item['active']=false;$item['activatable']=false;}unset($item);
        }
        header('Content-Type: application/json; charset=utf-8');echo json_encode(['ok'=>true,'activation_supported'=>in_array($platform,['grav','wordpress'],true)]+$out,JSON_UNESCAPED_UNICODE);exit;
    }
    if($_POST['action']==='component_activate'){
        if($platform!=='grav')respond('ERROR:0:Bu platform için güvenli etkinleştirme yöntemi henüz tanımlanmadı; hiçbir ayar değiştirilmedi.',400);
        if(!in_array($type,['theme','plugin'],true))respond('ERROR:0:Bileşen türü geçersiz.',400);
        $name=(string)($_POST['name']??'');$enabled=filter_var($_POST['enabled']??null,FILTER_VALIDATE_BOOLEAN,FILTER_NULL_ON_FAILURE);
        if($enabled===null||!preg_match('/^[A-Za-z0-9_-]{1,80}$/',$name))respond('ERROR:0:Bileşen seçimi geçersiz.',400);
        if($type==='theme'){
            $themeDir=$root.DIRECTORY_SEPARATOR.'user'.DIRECTORY_SEPARATOR.'themes'.DIRECTORY_SEPARATOR.$name;
            if(!is_dir($themeDir)||is_link($themeDir))respond('ERROR:0:Yalnızca user/themes altındaki kurulu temalar etkinleştirilebilir.',400);
            if(!$enabled)respond('ERROR:0:Etkin temayı kapatmak için önce başka bir tema seçin.',400);
            rbarut33GravSetTheme($root.DIRECTORY_SEPARATOR.'user'.DIRECTORY_SEPARATOR.'config'.DIRECTORY_SEPARATOR.'system.yaml',$name);
            $themeConfig='user/config/themes/'.$name.'.yaml';
            rbarut33GravWrite($themeConfig,"enabled: true\n");
        }else{
            $pluginDir=$root.DIRECTORY_SEPARATOR.'user'.DIRECTORY_SEPARATOR.'plugins'.DIRECTORY_SEPARATOR.$name;
            if(!is_dir($pluginDir)||is_link($pluginDir))respond('ERROR:0:Yalnızca user/plugins altındaki kurulu eklentiler etkinleştirilebilir.',400);
            $config='user/config/plugins/'.$name.'.yaml';
            $yaml=is_file($root.DIRECTORY_SEPARATOR.str_replace('/',DIRECTORY_SEPARATOR,$config))?(string)@file_get_contents($root.DIRECTORY_SEPARATOR.str_replace('/',DIRECTORY_SEPARATOR,$config)):'';
            if(preg_match('/^enabled\\s*:/mi',$yaml))$yaml=preg_replace('/^enabled\\s*:\\s*.*$/mi','enabled: '.($enabled?'true':'false'),$yaml,1)??$yaml;
            else $yaml="enabled: ".($enabled?'true':'false')."\n".$yaml;
            rbarut33GravWrite($config,$yaml);
        }
        header('Content-Type: application/json; charset=utf-8');echo json_encode(['ok'=>true,'message'=>($enabled?'Etkinleştirildi: ':'Devre dışı bırakıldı: ').$name],JSON_UNESCAPED_UNICODE);exit;
    }
    if(!in_array($type,['theme','plugin'],true))respond('ERROR:0:Bileşen türü geçersiz.',400);
    $relative=$map[$platform][$type];$base=$root.DIRECTORY_SEPARATOR.str_replace('/',DIRECTORY_SEPARATOR,$relative);
    if(!is_dir($base)&&!@mkdir($base,0755,true))respond('ERROR:0:Hedef klasör oluşturulamadı.',500);$baseReal=realpath($base);
    if($baseReal===false||!str_starts_with($baseReal,$root.DIRECTORY_SEPARATOR))respond('ERROR:0:Hedef klasör güvenli değil.',403);
    if($_POST['action']==='component_remove'){$name=(string)($_POST['name']??'');if(!preg_match('#^[^/\\\\]{1,120}(?:/[^/\\\\]{1,120}){0,3}$#u',$name)||in_array('..',explode('/',$name),true))respond('ERROR:0:Bileşen adı geçersiz.',400);$target=$root.DIRECTORY_SEPARATOR.str_replace('/',DIRECTORY_SEPARATOR,$name);$real=realpath($target);$allowed=false;$allowedPaths=['grav'=>['user/themes','user/plugins'],'wordpress'=>['wp-content/themes','wp-content/plugins'],'drupal'=>['web/themes/custom','web/themes/contrib','web/modules/custom','web/modules/contrib'],'joomla'=>['templates','plugins'],'processwire'=>['site/templates','site/modules'],'moodle'=>['theme','local'],'opencart'=>['catalog/view/theme','extension'],'phpbb'=>['styles','ext'],'prestashop'=>['themes','modules'],'smf'=>['Themes'],'concrete'=>['application/themes','application/packages','packages'],'mybb'=>['inc/plugins'],'abantecart'=>['extensions'],'piwigo'=>['themes','plugins']];foreach($allowedPaths[$platform] as $allowedPath){$prefix=$root.DIRECTORY_SEPARATOR.str_replace('/',DIRECTORY_SEPARATOR,$allowedPath).DIRECTORY_SEPARATOR;if(str_starts_with($target,$prefix)){$allowed=true;break;}}if(!$allowed||$real===false||!is_dir($real)||is_link($target)||!str_starts_with($real,$root.DIRECTORY_SEPARATOR))respond('ERROR:0:Bileşen bulunamadı veya güvenli değil.',404);$rel=str_replace('\\','/',substr($real,strlen($root)+1));if(preg_match('#^(?:system/|web/core/|wire/|wp-content/mu-plugins/|administrator/templates/|mod/|blocks/|auth/|enrol/|filter/|report/|admin/tool/)#',$rel))respond('ERROR:0:Varsayılan veya çekirdek bileşenler bu ekrandan kaldırılamaz.',403);removeTree($real);if(is_dir($real))respond('ERROR:0:Bileşen klasörü kaldırılamadı.',500);header('Content-Type: application/json; charset=utf-8');echo json_encode(['ok'=>true],JSON_UNESCAPED_UNICODE);exit;}
    $tmp='';$original='';if(isset($_FILES['component_file'])&&($_FILES['component_file']['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_OK){$tmp=(string)$_FILES['component_file']['tmp_name'];$original=basename((string)$_FILES['component_file']['name']);if(!is_uploaded_file($tmp)||strtolower(pathinfo($original,PATHINFO_EXTENSION))!=='zip')respond('ERROR:0:Geçerli ZIP dosyası seçin.',400);}
    elseif(trim((string)($_POST['component_url']??''))!==''){try{$url=trim((string)$_POST['component_url']);$repo=repositoryArchiveFromUrl($url);if($repo)$url=$repo['url'];validatePublicArchiveUrl($url);$tmp=tempnam(sys_get_temp_dir(),'rbarut33-comp-');$fp=fopen($tmp,'wb');$ch=curl_init($url);curl_setopt_array($ch,[CURLOPT_FILE=>$fp,CURLOPT_FOLLOWLOCATION=>true,CURLOPT_MAXREDIRS=>5,CURLOPT_CONNECTTIMEOUT=>20,CURLOPT_TIMEOUT=>180,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_REDIR_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_USERAGENT=>'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36']);$ok=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);$err=curl_error($ch);curl_close($ch);fclose($fp);if(!$ok||$status<200||$status>=300)throw new RuntimeException('ZIP indirilemedi (HTTP '.$status.'). '.$err);$original=basename((string)(parse_url($url,PHP_URL_PATH)?:'package.zip'));}catch(Throwable $e){if($tmp!=='')@unlink($tmp);respond('ERROR:0:URL paketi alınamadı: '.$e->getMessage(),400);}}
    else respond('ERROR:0:Özel ZIP seçin veya URL bağlantısı girin.',400);
    if($tmp===''||!is_file($tmp)||filesize($tmp)>MAX_ARCHIVE_BYTES){if($tmp!=='')@unlink($tmp);respond('ERROR:0:ZIP bulunamadı veya 1 GiB sınırını aşıyor.',400);}
    $zip=new ZipArchive();$opened=$zip->open($tmp,ZipArchive::CHECKCONS);if($opened!==true||$zip->numFiles<1){if($opened===true)$zip->close();@unlink($tmp);respond('ERROR:0:Geçerli ZIP arşivi değil.',400);}
    $entries=[];for($i=0;$i<$zip->numFiles;$i++){$n=str_replace('\\','/',(string)$zip->getNameIndex($i));if($n===''||str_contains($n,"\0")||str_starts_with($n,'/')||preg_match('/^[A-Za-z]:/',$n)||in_array('..',explode('/',$n),true)){$zip->close();@unlink($tmp);respond('ERROR:0:ZIP içinde güvenli olmayan yol var.',400);}$entries[]=$n;}
    $prefix=$relative.'/';$candidate=null;foreach($entries as $n){$pos=strpos($n,$prefix);if($pos!==false){$tail=substr($n,$pos+strlen($prefix));$parts=explode('/',$tail);if(count($parts)>1&&$parts[0]!=='')$candidate=$parts[0];}}
    if($candidate===null){$roots=[];foreach($entries as $n){$parts=explode('/',$n);if(count($parts)>1)$roots[$parts[0]]=true;}if(count($roots)===1)$candidate=(string)array_key_first($roots);}
    $__rootFiles=false;if($candidate===null){$candidate=preg_replace('/[^A-Za-z0-9._-]+/','-',pathinfo($original,PATHINFO_FILENAME));$candidate=trim((string)$candidate,'.-');$__rootFiles=true;}if($candidate===''||!preg_match('/^[A-Za-z0-9._-]{1,100}$/',$candidate)){$zip->close();@unlink($tmp);respond('ERROR:0:Paketin bileşen klasörü belirlenemedi.',400);}
    $zip->close();$stage=sys_get_temp_dir().DIRECTORY_SEPARATOR.'rbarut33-stage-'.bin2hex(random_bytes(8));if(!@mkdir($stage,0700)){@unlink($tmp);respond('ERROR:0:Geçici klasör oluşturulamadı.',500);}$zip=new ZipArchive();$zip->open($tmp);$ok=$zip->extractTo($stage);$zip->close();@unlink($tmp);if(!$ok){removeTree($stage);respond('ERROR:0:ZIP açılamadı.',400);}
    $source=$__rootFiles?$stage:$stage.DIRECTORY_SEPARATOR.$candidate;if(!is_dir($source)){$it=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($stage,FilesystemIterator::SKIP_DOTS));foreach($it as $f){if($f->isDir()&&$f->getFilename()===$candidate){$source=$f->getPathname();break;}}}
    if(!is_dir($source)){removeTree($stage);respond('ERROR:0:Paket klasörü bulunamadı.',400);}if($platform==='grav'&&preg_match('/^grav-(?:plugin|theme)-(.+?)(?:-(?:develop|master|main|v?\d+(?:\.\d+)+(?:-[A-Za-z0-9.]+)?))?$/',$candidate,$gm))$candidate=$gm[1];$valid=false;$it=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source,FilesystemIterator::SKIP_DOTS));foreach($it as $f){if(!$f->isFile())continue;$rel=str_replace('\\\\','/',substr($f->getPathname(),strlen($source)+1));$baseName=strtolower(basename($rel));$ext=strtolower(pathinfo($rel,PATHINFO_EXTENSION));$head=(string)@file_get_contents($f->getPathname(),false,null,0,8192);if($platform==='grav'&&$type==='theme'&&$baseName==='blueprints.yaml')$valid=true;if($platform==='grav'&&$type==='plugin'&&$ext==='php')$valid=true;if($platform==='wordpress'&&$type==='theme'&&$baseName==='style.css')$valid=true;if($platform==='wordpress'&&$type==='plugin'&&$ext==='php'&&preg_match('/Plugin Name\\s*:/i',$head))$valid=true;if($platform==='drupal'&&$type==='theme'&&$ext==='yml'&&str_ends_with($rel,'.info.yml'))$valid=true;if($platform==='drupal'&&$type==='plugin'&&$ext==='yml'&&str_ends_with($rel,'.info.yml'))$valid=true;if($platform==='joomla'&&$type==='theme'&&$baseName==='templatedetails.xml')$valid=true;if($platform==='joomla'&&$type==='plugin'&&$ext==='xml'&&str_contains(strtolower($head),'<extension'))$valid=true;if($platform==='processwire'&&$type==='theme'&&($baseName==='config.php'||$baseName==='init.php'))$valid=true;if($platform==='processwire'&&$type==='plugin'&&$ext==='php'&&preg_match('/(class\\s+.*Module|\\*\\s*title\\s*=)/i',$head))$valid=true;if($platform==='moodle'&&$type==='theme'&&$baseName==='config.php')$valid=true;if($platform==='moodle'&&$type==='plugin'&&($baseName==='version.php'||$baseName==='lib.php'))$valid=true;if($platform==='opencart'&&$type==='theme'&&($ext==='twig'||$baseName==='theme.php'))$valid=true;if($platform==='opencart'&&$type==='plugin'&&($baseName==='install.json'||$baseName==='composer.json'||$ext==='php'))$valid=true;if($platform==='phpbb'&&$type==='theme'&&($baseName==='style.cfg'||$baseName==='stylesheet.css'))$valid=true;if($platform==='phpbb'&&$type==='plugin'&&$baseName==='composer.json')$valid=true;if($platform==='prestashop'&&$type==='theme'&&($baseName==='theme.yml'||$baseName==='config.xml'))$valid=true;if($platform==='prestashop'&&$type==='plugin'&&$ext==='php'&&preg_match('/class\\s+[A-Za-z0-9_]+\\s+extends\\s+Module/i',$head))$valid=true;}if(!$valid){removeTree($stage);respond('ERROR:0:ZIP içeriği seçilen platform ve bileşen türüyle eşleşmiyor. Platformun tema/eklenti dosya yapısı doğrulanamadı.',400);}$dest=$base.DIRECTORY_SEPARATOR.$candidate;if(!is_dir($dest)&&!@mkdir($dest,0755,true)){removeTree($stage);respond('ERROR:0:Hedef oluşturulamadı.',500);}
    $copiedFiles=0;$copy=function($from,$to)use(&$copy,&$copiedFiles){foreach(scandir($from)?:[] as $f){if($f==='.'||$f==='..')continue;$a=$from.DIRECTORY_SEPARATOR.$f;$b=$to.DIRECTORY_SEPARATOR.$f;if(is_link($a))throw new RuntimeException('Paket içinde sembolik bağlantı bulundu: '.$f);if(is_dir($a)){if(file_exists($b)&&!is_dir($b))throw new RuntimeException('Hedefte klasör yerine dosya bulundu: '.$f);if(!is_dir($b)&&!@mkdir($b,0755,true))throw new RuntimeException('Klasör oluşturulamadı: '.$f);$copy($a,$b);}elseif(is_file($a)){if(is_link($b))throw new RuntimeException('Hedefte güvenli olmayan bağlantı bulundu: '.$f);if(is_dir($b)||!@copy($a,$b))throw new RuntimeException('Bileşen dosyası hedefe yazılamadı: '.$f);$copiedFiles++;}}};try{$copy($source,$dest);}catch(Throwable $e){removeTree($stage);respond('ERROR:0:Bileşen dosyaları hedefe yüklenemedi: '.$e->getMessage(),500);}removeTree($stage);if($copiedFiles<1)respond('ERROR:0:Paket içinde hedefe aktarılabilir dosya bulunamadı.',400);header('Content-Type: application/json; charset=utf-8');echo json_encode(['ok'=>true,'message'=>$candidate.' yüklendi. '.$copiedFiles.' dosya hedef klasöre aktarıldı ve diğer bileşenler korundu.'],JSON_UNESCAPED_UNICODE);exit;
}


if (($_POST['action'] ?? '') === 'preflight') {
    $requestedPlatform=strtolower((string)($_POST['selected_platform']??''));
    if(!in_array($requestedPlatform,['custom','drupal','grav','joomla','moodle','opencart','phpbb','smf','concrete','mybb','abantecart','piwigo','prestashop','processwire','wordpress'],true))respond('ERROR:0:Önce geçerli bir platform seçin.',400);
    if($requestedPlatform==='custom'&&!is_array($_SESSION['package_source']??null))respond('ERROR:0:ZIP bağlantısı veya Özel ZIP kaynağı seçilmedi.',400);
    $_SESSION['selected_platform']=$requestedPlatform;
    $preflightCsrf = (string)($_POST['csrf'] ?? '');
    $installed=detectInstalledPlatforms();
    $partial=detectPartialInstallations();
    $preflight=runPreflight();
    $__upd=(($_POST['update_custom']??'')==='1'&&$requestedPlatform==='custom'&&is_file(TARGET_DIR.DIRECTORY_SEPARATOR.'.rbarut33-custom.php')&&$installed===['Custom']);if($__upd){$preflight['checks'][]=['Mevcut platform kontrolü ('.($PLATFORMS[$requestedPlatform]['label']??'Özel').')',true,'Özel paket güncellenecek; mevcut dosyaların üzerine yazılır.'];}elseif($installed){$preflight['checks'][]=['Mevcut platform kontrolü ('.($PLATFORMS[$requestedPlatform]['label']??'Özel').')',false,implode(', ',$installed).' dosyaları bulundu. Önce Kaldırmak işlemini kullanın.'];$preflight['ok']=false;}
    else{$preflight['checks'][]=['Mevcut platform kontrolü ('.($PLATFORMS[$requestedPlatform]['label']??'Özel').')',true,'Kurulu platform tespit edilmedi; seçilen: '.($PLATFORMS[$requestedPlatform]['label']??'Özel').'.'];}
    $__foreign=$__upd?[]:rbForeignItems();
    if($__foreign){$preflight['checks'][]=['Klasör kontrolü',false,rbForeignMessage($__foreign)];$preflight['ok']=false;}
    else{$preflight['checks'][]=['Klasör kontrolü',true,'Yayın dizininde kurulum dosyası dışında öğe yok.'];}
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok'=>$preflight['ok'],'checks'=>$preflight['checks'],'installed_platforms'=>$installed,'partial_installations'=>$partial,'foreign_items'=>$__foreign],JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}




if (($_POST['action'] ?? '') === 'file_manager') {
    $fmCsrf=(string)($_POST['csrf']??'');
    $fmRoot=realpath(TARGET_DIR);
    $fmDoc=realpath((string)($_SERVER['DOCUMENT_ROOT']??''));
    if($fmRoot===false||$fmDoc===false||rtrim($fmRoot,DIRECTORY_SEPARATOR)!==rtrim($fmDoc,DIRECTORY_SEPARATOR))respond('ERROR:0:Güvenlik doğrulaması başarısız. Yalnızca yayın dizininde çalışılır.',403);
    $fmJson=static function(array $d):void{header('Content-Type: application/json; charset=utf-8');echo json_encode($d,JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);exit;};
    $fmSafe=static function(string $rel) use ($fmRoot): string {
        $rel=str_replace('\\','/',trim($rel,'/'));
        if($rel===''||$rel==='.')return $fmRoot;
        $parts=[];
        foreach(explode('/',$rel) as $p){if($p===''||$p==='.')continue;if($p==='..')return ''; $parts[]=$p;}
        return $fmRoot.DIRECTORY_SEPARATOR.implode(DIRECTORY_SEPARATOR,$parts);
    };
    $fmRel=static function(string $abs) use ($fmRoot): string {return trim(str_replace('\\','/',substr($abs,strlen($fmRoot))),'/');};
    $fmProtected=[basename(RBAK_SELF),'rbarut33ak.php','rbarut33ak-korumasiz-yedek.php'];
    $op=(string)($_POST['op']??'list');
    if($op==='list'){
        $dir=$fmSafe((string)($_POST['dir']??''));
        if($dir===''||!is_dir($dir))$fmJson(['ok'=>false,'message'=>'Klasör bulunamadı.']);
        $items=[];
        foreach(scandir($dir)?:[] as $name){
            if($name==='.'||$name==='..')continue;
            $p=$dir.DIRECTORY_SEPARATOR.$name;
            $items[]=['name'=>$name,'path'=>$fmRel($p),'type'=>is_dir($p)&&!is_link($p)?'directory':'file','size'=>is_file($p)?(int)filesize($p):0,'zip'=>strtolower(pathinfo($name,PATHINFO_EXTENSION))==='zip'];
        }
        usort($items,static fn($a,$b)=>($a['type']===$b['type'])?strcasecmp($a['name'],$b['name']):($a['type']==='directory'?-1:1));
        $fmJson(['ok'=>true,'dir'=>$fmRel($dir),'items'=>$items]);
    }
    $selected=json_decode((string)($_POST['selected']??'[]'),true);
    $selected=is_array($selected)?array_values(array_filter($selected,'is_string')):[];
    if($op==='move'||$op==='copy'){
        $destDir=$fmSafe((string)($_POST['dest']??''));
        if($destDir===''||!is_dir($destDir))$fmJson(['ok'=>false,'message'=>'Hedef klasör bulunamadı. Önce hedef klasörü yazın, yoksa oluşturulmaz.']);
        $done=0;$failed=[];
        $copyRec=static function(string $from,string $to) use (&$copyRec): bool {
            if(is_dir($from)&&!is_link($from)){
                if(!is_dir($to)&&!@mkdir($to,0755,true))return false;
                foreach(scandir($from)?:[] as $c){if($c==='.'||$c==='..')continue;if(!$copyRec($from.DIRECTORY_SEPARATOR.$c,$to.DIRECTORY_SEPARATOR.$c))return false;}
                return true;
            }
            return @copy($from,$to);
        };
        foreach($selected as $rel){
            $from=$fmSafe($rel);
            if($from===''||!file_exists($from)||in_array(basename($from),$fmProtected,true)&&dirname($from)===$fmRoot){$failed[]=$rel;continue;}
            $to=$destDir.DIRECTORY_SEPARATOR.basename($from);
            if(file_exists($to)){$failed[]=$rel.' (hedefte var)';continue;}
            if(strpos($to.DIRECTORY_SEPARATOR,$from.DIRECTORY_SEPARATOR)===0){$failed[]=$rel.' (kendi içine)';continue;}
            $ok=$op==='move'?@rename($from,$to):$copyRec($from,$to);
            if($ok)$done++;else $failed[]=$rel;
        }
        $fmJson(['ok'=>$failed===[],'done'=>$done,'failed'=>$failed,'message'=>$done.' öğe '.($op==='move'?'taşındı':'kopyalandı').($failed?'. Olmayanlar: '.implode(', ',$failed):'.')]);
    }
    if($op==='rename'){
        if(count($selected)!==1)$fmJson(['ok'=>false,'message'=>'Yeniden adlandırmak için tek öğe seçin.']);
        $from=$fmSafe($selected[0]);$newName=basename((string)($_POST['new_name']??''));
        if($from===''||!file_exists($from)||$newName===''||in_array(basename($from),$fmProtected,true)&&dirname($from)===$fmRoot)$fmJson(['ok'=>false,'message'=>'Öğe veya yeni ad geçerli değil.']);
        $to=dirname($from).DIRECTORY_SEPARATOR.$newName;
        if(file_exists($to))$fmJson(['ok'=>false,'message'=>'Bu ad zaten var.']);
        $fmJson(['ok'=>@rename($from,$to),'message'=>@file_exists($to)?'Adı değiştirildi: '.$newName:'Adı değiştirilemedi.']);
    }
    if($op==='extract'||$op==='upload_extract'){
        if(!class_exists('ZipArchive'))$fmJson(['ok'=>false,'message'=>'Sunucuda ZIP desteği yok.']);
        $destDir=$fmSafe((string)($_POST['dest']??''));
        if($destDir===''||!is_dir($destDir))$fmJson(['ok'=>false,'message'=>'Çıkarılacak klasör bulunamadı.']);
        $zipPath='';
        if($op==='upload_extract'){
            if(empty($_FILES['zip_file']['tmp_name'])||!is_uploaded_file($_FILES['zip_file']['tmp_name']))$fmJson(['ok'=>false,'message'=>'ZIP dosyası seçilmedi.']);
            $zipPath=(string)$_FILES['zip_file']['tmp_name'];
        }else{
            if(count($selected)!==1)$fmJson(['ok'=>false,'message'=>'Çıkarmak için tek ZIP seçin.']);
            $zipPath=$fmSafe($selected[0]);
            if($zipPath===''||!is_file($zipPath))$fmJson(['ok'=>false,'message'=>'ZIP bulunamadı.']);
        }
        $zip=new ZipArchive();
        if($zip->open($zipPath)!==true)$fmJson(['ok'=>false,'message'=>'ZIP açılamadı.']);
        for($i=0;$i<$zip->numFiles;$i++){
            $n=str_replace('\\','/',(string)$zip->getNameIndex($i));
            if(strpos($n,'../')!==false||strpos($n,'/')===0){$zip->close();$fmJson(['ok'=>false,'message'=>'ZIP içinde güvenli olmayan yol var, çıkarılmadı.']);}
        }
        $ok=$zip->extractTo($destDir);$count=$zip->numFiles;$zip->close();
        $fmJson(['ok'=>$ok,'message'=>$ok?$count.' öğe çıkarıldı: '.($fmRel($destDir)?:'yayın dizini'):'ZIP çıkarılamadı.']);
    }
    $fmJson(['ok'=>false,'message'=>'Bilinmeyen işlem.']);
}


if (($_POST['action'] ?? '') === 'cleanup_preview') {
    $cleanupCsrf=(string)($_POST['csrf']??'');
    $root=realpath(TARGET_DIR);
    $documentRoot=realpath((string)($_SERVER['DOCUMENT_ROOT']??''));
    if($root===false||$documentRoot===false||rtrim($root,DIRECTORY_SEPARATOR)!==rtrim($documentRoot,DIRECTORY_SEPARATOR))respond('ERROR:0:Güvenlik doğrulaması başarısız. Yalnızca yayın dizini taranabilir.',403);
    $protectedPaths=array_values(array_filter([realpath(RBAK_SELF),defined('RBAK_PREVIEW_WRAPPER')?realpath((string)constant('RBAK_PREVIEW_WRAPPER')):false]));$protectedNames=[basename(RBAK_SELF),'rbarut33ak.php','rbarut33ak-korumasiz-yedek.php'];
    $items=[];
    $walk=static function(string $path,string $relative) use (&$walk,&$items,$protectedPaths,$protectedNames): void {if(dirname($path)===TARGET_DIR&&in_array(basename($path),$protectedNames,true))return;
        $real=realpath($path);
        if($real!==false&&in_array($real,$protectedPaths,true))return;
        if(is_dir($path)&&!is_link($path)){
            $items[]=['path'=>$relative,'type'=>'directory','size'=>0];
            return;
        }
        $items[]=['path'=>$relative,'type'=>is_link($path)?'link':'file','size'=>is_file($path)?(int)filesize($path):0];
    };
    foreach(scandir(TARGET_DIR)?:[] as $item){
        if($item==='.'||$item==='..')continue;
        $path=TARGET_DIR.DIRECTORY_SEPARATOR.$item;
        if(($real=realpath($path))!==false&&in_array($real,$protectedPaths,true))continue;
        $walk($path,$item);
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok'=>true,'items'=>$items,'count'=>count($items),'installer'=>'rbarut33ak.php'],JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}


if (($_POST['action'] ?? '') === 'cleanup_execute') {
    $cleanupCsrf=(string)($_POST['csrf']??'');
    if(($_POST['confirm_cleanup']??'')!=='yes')respond('ERROR:0:Temizleme işlemi onaylanmadı.',400);
    $root=realpath(TARGET_DIR);
    $documentRoot=realpath((string)($_SERVER['DOCUMENT_ROOT']??''));
    if($root===false||$documentRoot===false||rtrim($root,DIRECTORY_SEPARATOR)!==rtrim($documentRoot,DIRECTORY_SEPARATOR))respond('ERROR:0:Güvenlik doğrulaması başarısız. Yalnızca yayın dizini temizlenebilir.',403);
    if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
    $protectedPaths=array_values(array_filter([realpath(RBAK_SELF),defined('RBAK_PREVIEW_WRAPPER')?realpath((string)constant('RBAK_PREVIEW_WRAPPER')):false]));$protectedNames=[basename(RBAK_SELF),'rbarut33ak.php','rbarut33ak-korumasiz-yedek.php'];
    @set_time_limit(0);@ignore_user_abort(true);
    // Parçalı temizlik: her istek en fazla ~8 sn çalışır, tarayıcı ilerlemeyi görür ve kalan işi yeni istekle sürdürür.
    $deadline=microtime(true)+1.5;$removed=0;$failed=[];$timedOut=false;
    // Dönüş: 1 silindi, 0 korundu, -1 silinemedi
    $purge=static function(string $path) use (&$purge,&$removed,&$failed,&$timedOut,$deadline,$protectedPaths,$protectedNames): int {if(dirname($path)===TARGET_DIR&&in_array(basename($path),$protectedNames,true))return 0;
        if($timedOut)return 0;
        $real=realpath($path);
        if($real!==false&&in_array($real,$protectedPaths,true))return 0;
        if(is_dir($path)&&!is_link($path)){
            $state=1;
            foreach(scandir($path)?:[] as $child){
                if($child==='.'||$child==='..')continue;
                if(microtime(true)>$deadline){$timedOut=true;return 0;}
                $r=$purge($path.DIRECTORY_SEPARATOR.$child);
                if($r!==1&&$state===1)$state=$r;
                elseif($r===-1)$state=-1;
            }
            if($timedOut||$state!==1)return $state;
            $ok=@rmdir($path);
            if(!$ok){@chmod(dirname($path),0755);@chmod($path,0755);$ok=@rmdir($path);}
        }else{
            $ok=@unlink($path);
            if(!$ok){if(dirname($path)!==TARGET_DIR)@chmod(dirname($path),0755);if(!is_link($path))@chmod($path,0644);$ok=@unlink($path);}
        }
        if($ok||(!file_exists($path)&&!is_link($path))){$removed++;return 1;}
        $failed[]=str_replace(TARGET_DIR.DIRECTORY_SEPARATOR,'',$path);
        return -1;
    };
    $selected=json_decode((string)($_POST['selected']??''),true);
    $targets=is_array($selected)&&$selected!==[]?array_values(array_filter($selected,static fn($v)=>is_string($v)&&$v!==''&&$v!=='.'&&$v!=='..'&&basename($v)===$v)):(scandir(TARGET_DIR)?:[]);
    foreach($targets as $item){
        if($item==='.'||$item==='..')continue;
        if($timedOut)break;
        if(microtime(true)>$deadline){$timedOut=true;break;}
        if(!file_exists(TARGET_DIR.DIRECTORY_SEPARATOR.$item)&&!is_link(TARGET_DIR.DIRECTORY_SEPARATOR.$item))continue;
        $purge(TARGET_DIR.DIRECTORY_SEPARATOR.$item);
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok'=>true,'done'=>!$timedOut,'removed'=>$removed,'failedCount'=>count($failed),'failed'=>array_slice($failed,0,5)],JSON_UNESCAPED_UNICODE|JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}


function verifySinglePageFile(string $name,string $content): void {
    $lower=strtolower(pathinfo($name,PATHINFO_EXTENSION));
    if(trim($content)===''||str_contains($content,"\0"))throw new RuntimeException('Dosya boş veya ikili veri içeriyor; gerçek bir sayfa dosyası değil.');
    $head=ltrim(substr($content,0,4096),"\xEF\xBB\xBF \t\r\n");
    if(str_contains($content,'<?php')||str_contains($content,'<?='))return;
    if(!preg_match('/<[a-z][^>]*>/i',$content))throw new RuntimeException('Bu bir HTML dosyası değil; içinde HTML etiketi yok.');
    
}
if (($_POST['action'] ?? '') === 'set_package_source') {
    $sourceCsrf=(string)($_POST['csrf']??'');
    unset($_SESSION['package_source']);
    $sourceType=(string)($_POST['package_source_type']??'');
    if($sourceType==='url'){
        $url=trim((string)($_POST['package_source_url']??''));
        $urlExt=strtolower(pathinfo((string)parse_url($url,PHP_URL_PATH),PATHINFO_EXTENSION));
        if(in_array($urlExt,['html','htm','php','shtml','xhtml','txt',''],true)){
            try{
                $urlName=basename((string)parse_url($url,PHP_URL_PATH));
                validatePublicArchiveUrl($url);
                $respHeaders='';
                $ch=curl_init($url);
                curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>true,CURLOPT_MAXREDIRS=>5,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_REDIR_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_CONNECTTIMEOUT=>20,CURLOPT_TIMEOUT=>60,CURLOPT_USERAGENT=>'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',CURLOPT_MAXFILESIZE=>20971520,CURLOPT_HEADERFUNCTION=>static function($c,string $line)use(&$respHeaders):int{if(stripos($line,'HTTP/')===0)$respHeaders='';$respHeaders.=$line;return strlen($line);}]);
                $content=curl_exec($ch);$http=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);$err=curl_error($ch);$effective=(string)curl_getinfo($ch,CURLINFO_EFFECTIVE_URL);curl_close($ch);
                if($content===false||$http<200||$http>=300||trim((string)$content)==='')throw new RuntimeException('Tekil sayfa indirilemedi. HTTP '.$http.($err!==''?' · '.$err:''));
                if(strlen((string)$content)>20971520)throw new RuntimeException('Tekil sayfa 20 MiB sınırını aşıyor.');
                $ctype='';$disposition='';
                if(preg_match('/^Content-Type:\s*([^;\r\n]+)/im',$respHeaders,$m))$ctype=strtolower(trim($m[1]));
                if(preg_match('/^Content-Disposition:\s*([^\r\n]+)/im',$respHeaders,$m))$disposition=strtolower(trim($m[1]));
                $effHost=strtolower((string)parse_url($effective,PHP_URL_HOST));
                $rawHosts=['raw.githubusercontent.com','raw.gitlab.com','gist.githubusercontent.com','objects.githubusercontent.com','media.githubusercontent.com'];
                $isFile=str_contains($disposition,'attachment')||in_array($effHost,$rawHosts,true)||in_array($ctype,['text/plain','application/octet-stream','application/x-httpd-php','application/x-httpd-php-source','text/x-php','application/php'],true);
                
                verifySinglePageFile($urlName,(string)$content);
                $tempDir=realpath(sys_get_temp_dir());
                if($tempDir===false||!is_writable($tempDir))throw new RuntimeException('Sunucunun geçici dosya dizinine yazılamıyor.');
                $stored=$tempDir.DIRECTORY_SEPARATOR.'rbarut33-upload-'.bin2hex(random_bytes(12)).'.zip';
                $entry='index.'.(($urlExt==='php'||(!in_array($urlExt,['html','htm','shtml','xhtml'],true)&&str_contains((string)$content,'<?php')))?'php':'html');
                $zip=new ZipArchive();
                if($zip->open($stored,ZipArchive::CREATE|ZipArchive::OVERWRITE)!==true||!$zip->addFromString($entry,(string)$content)){$zip->close();@unlink($stored);throw new RuntimeException('Tekil sayfa paketlenemedi.');}
                $zip->close();
                $name=basename((string)parse_url($url,PHP_URL_PATH))?:$entry;
                $_SESSION['package_source']=['type'=>'upload','source_kind'=>'singlepage','entry'=>$entry,'path'=>$stored,'name'=>$name,'size'=>strlen((string)$content),'entries'=>1,'selected_at'=>time()];
                respond('SUCCESS:100:Tekil sayfa bağlantısı · '.$name.' doğrulandı, '.$entry.' olarak kurulacak. Seçimi kaldırmak için bağlantı alanına dokunun.');
            }catch(Throwable $e){respond('ERROR:0:Kaynak doğrulanamadı: '.$e->getMessage(),400);}
        }
        try{
            $repository=repositoryArchiveFromUrl($url);
            $sourceKind=$repository!==null?'repo':'urlzip';
            $archiveUrl=$repository['url']??$url;
            validatePublicArchiveUrl($archiveUrl);
            $probe=checkArchiveSourceBeforeDownload($archiveUrl);
            validatePublicArchiveUrl($archiveUrl);
            $_SESSION['package_source']=[
                'type'=>'url',
                'url'=>$archiveUrl,
                'original_url'=>$url,
                'source_kind'=>$sourceKind,
                'repository'=>$repository['repository']??'',
                'branch'=>$repository['branch']??'',
                'selected_at'=>time()
            ];
            $sourceLabel='ZIP bağlantısı';
            $detail=$sourceKind==='repo'
                ? 'ZIP bağlantısı çözümlendi · '.$repository['repository'].' · '.$repository['branch'].' dalı'
                : 'Doğrudan ZIP bağlantısı doğrulandı';
            respond('SUCCESS:100:'.$sourceLabel.' · '.$detail.' · HTTP '.$probe['http'].($probe['length']>0?' · '.number_format($probe['length']).' bayt':'').' · Seçimi kaldırmak için bağlantı alanına dokunun.');
        }catch(Throwable $e){respond('ERROR:0:Kaynak doğrulanamadı: '.$e->getMessage(),400);}
    }
    if($sourceType==='upload'){
        if(!isset($_FILES['package_source_file'])||!is_array($_FILES['package_source_file']))respond('ERROR:0:Önce bir ZIP dosyası seçin.',400);
        $file=$_FILES['package_source_file'];
        if(($file['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK)respond('ERROR:0:Dosya yüklenemedi. PHP upload_max_filesize ve post_max_size sınırlarını kontrol edin. Kod: '.(int)$file['error'],400);
        $size=(int)($file['size']??0);
        if($size<1||$size>MAX_ARCHIVE_BYTES||!is_uploaded_file((string)($file['tmp_name']??'')))respond('ERROR:0:Dosya boyutu geçersiz veya yükleme doğrulanamadı. ZIP üst sınırı 1 GiB.',400);
        $original=basename((string)($file['name']??'paket.zip'));
        $ext=strtolower(pathinfo($original,PATHINFO_EXTENSION));
        if($ext!=='zip'){
            if($size<1)respond('ERROR:0:Tekil sayfa boş görünüyor.',400);
            $content=file_get_contents((string)$file['tmp_name']);
            if($content===false)respond('ERROR:0:Tekil sayfa okunamadı.',400);
            try{verifySinglePageFile($original,(string)$content);}catch(Throwable $e){respond('ERROR:0:'.$e->getMessage(),400);}
            $tempDir=realpath(sys_get_temp_dir());
            if($tempDir===false||!is_writable($tempDir))respond('ERROR:0:Sunucunun geçici dosya dizinine yazılamıyor.',500);
            $stored=$tempDir.DIRECTORY_SEPARATOR.'rbarut33-upload-'.bin2hex(random_bytes(12)).'.zip';
            $entry='index.'.(($ext==='php'||(!in_array($ext,['html','htm','shtml','xhtml'],true)&&str_contains((string)$content,'<?php')))?'php':'html');
            $zip=new ZipArchive();
            if($zip->open($stored,ZipArchive::CREATE|ZipArchive::OVERWRITE)!==true||!$zip->addFromString($entry,$content)){$zip->close();@unlink($stored);respond('ERROR:0:Tekil sayfa paketlenemedi.',500);}
            $zip->close();
            $_SESSION['package_source']=['type'=>'upload','source_kind'=>'singlepage','entry'=>$entry,'path'=>$stored,'name'=>$original,'size'=>$size,'entries'=>1,'selected_at'=>time()];
            respond('SUCCESS:100:Tekil sayfa · '.$original.' doğrulandı, '.$entry.' olarak kurulacak. Seçimi kaldırmak için bu alana dokunun.');
        }
        if($ext!=='zip')respond('ERROR:0:Yalnızca .zip paketi veya tekil .html/.php sayfası kabul edilir.',400);
        $tempDir=realpath(sys_get_temp_dir());
        if($tempDir===false||!is_writable($tempDir))respond('ERROR:0:Sunucunun geçici dosya dizinine yazılamıyor.',500);
        $stored=$tempDir.DIRECTORY_SEPARATOR.'rbarut33-upload-'.bin2hex(random_bytes(12)).'.zip';
        if(!move_uploaded_file((string)$file['tmp_name'],$stored))respond('ERROR:0:Özel ZIP geçici alana kaydedilemedi.',500);
        $zip=new ZipArchive();
        $opened=$zip->open($stored,ZipArchive::CHECKCONS);
        if($opened!==true||$zip->numFiles<1){if($opened===true)$zip->close();@unlink($stored);respond('ERROR:0:Yüklenen dosya geçerli veya boş olmayan bir ZIP arşivi değil.',400);}
        for($i=0;$i<$zip->numFiles;$i++){
            $entry=$zip->getNameIndex($i);
            if(!is_string($entry)||$entry===''||str_contains($entry,"\0")||str_starts_with(str_replace('\\','/',$entry),'/')||preg_match('/^[A-Za-z]:/',str_replace('\\','/',$entry))||in_array('..',explode('/',str_replace('\\','/',$entry)),true)||!verifyZipEntryCrc($zip,$i)){
                $zip->close();@unlink($stored);respond('ERROR:0:ZIP içinde güvenli olmayan yol veya bozuk dosya bulundu: '.(is_string($entry)?$entry:'bilinmeyen öğe'),400);
            }
        }
        $entries=$zip->numFiles;$zip->close();
        $_SESSION['package_source']=['type'=>'upload','source_kind'=>'customzip','path'=>$stored,'name'=>$original,'size'=>$size,'entries'=>$entries,'selected_at'=>time()];
        respond('SUCCESS:100:Özel ZIP · '.$original.' doğrulandı ('.number_format($size).' bayt, '.$entries.' arşiv öğesi). Seçimi kaldırmak için bu alana dokunun.');
    }
    respond('ERROR:0:Geçersiz kaynak türü.',400);
}


if (($_POST['action'] ?? '') === 'remove_package_source') {
    $sourceCsrf=(string)($_POST['csrf']??'');
    $source=$_SESSION['package_source']??null;
    if(is_array($source)&&($source['type']??'')==='upload'&&isset($source['path'])){
        $tempDir=realpath(sys_get_temp_dir());$path=(string)$source['path'];
        if($tempDir!==false&&str_starts_with($path,$tempDir.DIRECTORY_SEPARATOR.'rbarut33-upload-')&&is_file($path)&&!is_link($path))@unlink($path);
    }
    unset($_SESSION['package_source']);
    respond('SUCCESS:100:Seçili kaynak kaldırıldı. Artık başka bir bağlantı veya ZIP dosyası seçebilirsiniz.');
}


if (($_POST['action'] ?? '') === 'remove') {
    $removeCsrf = (string)($_POST['csrf'] ?? '');
    if (($_POST['confirm_remove'] ?? '') !== 'yes') {
        respond('ERROR:0:Kaldırma işlemi onaylanmadı.', 400);
    }
    $root = realpath(TARGET_DIR);
    $documentRoot = realpath((string)($_SERVER['DOCUMENT_ROOT'] ?? ''));
    if ($root === false || $documentRoot === false || rtrim($root, DIRECTORY_SEPARATOR) !== rtrim($documentRoot, DIRECTORY_SEPARATOR)) {
        respond('ERROR:0:Güvenlik doğrulaması başarısız. Yalnızca yayın dizinindeki içerik kaldırılabilir.', 403);
    }
    if (session_status() === PHP_SESSION_ACTIVE) session_write_close();
    echo "REMOVE:0:Temizlenecek dosya ve klasörler taranıyor.\n";
    @ob_flush(); flush();
    $items = [];
    $collect = static function(string $path) use (&$collect, &$items): void {
        if (is_dir($path) && !is_link($path)) {
            foreach (scandir($path) ?: [] as $child) {
                if ($child === '.' || $child === '..') continue;
                $collect($path . DIRECTORY_SEPARATOR . $child);
            }
        }
        $items[] = $path;
    };
    $protectedPaths=array_values(array_filter([realpath(RBAK_SELF),defined('RBAK_PREVIEW_WRAPPER')?realpath((string)constant('RBAK_PREVIEW_WRAPPER')):false]));$protectedNames=[basename(RBAK_SELF),'rbarut33ak.php','rbarut33ak-korumasiz-yedek.php'];
    foreach (scandir(TARGET_DIR) ?: [] as $item) {
        if ($item === '.' || $item === '..') continue;
        $itemPath = TARGET_DIR . DIRECTORY_SEPARATOR . $item;
        // Kurulum aracı kendisini silmez; böylece boş dizinde tekrar çalıştırılabilir.
        if (($real = realpath($itemPath)) !== false && in_array($real, $protectedPaths, true)) continue;
        $collect($itemPath);
    }
    $total = count($items);
    if ($total === 0) {
        echo "REMOVE:100:Temizlenecek başka dosya veya klasör yok; yayın dizini zaten boş.\n";
        @ob_flush(); flush();
        respond('SUCCESS:100:Yayın dizini zaten boş; kaldırılacak içerik bulunamadı.');
    }
    $removed = 0;
    $failed = [];
    $lastRemovePct = -1;
    foreach ($items as $path) {
        // Drupal sites/default gibi salt okunur klasorler icin ust klasore yazma izni ver.
        if (dirname($path) !== TARGET_DIR && !is_writable(dirname($path))) @chmod(dirname($path), 0755);
        $ok = (is_dir($path) && !is_link($path)) ? @rmdir($path) : @unlink($path);
        if (!$ok && file_exists($path)) {
            $failed[] = $path;
        } else {
            $removed++;
        }
        $remaining = $total - $removed - count($failed);
        $percent = (int)floor((($removed + count($failed)) / $total) * 100);
        if ($percent !== $lastRemovePct) {
            $lastRemovePct = $percent;
            echo 'REMOVE:' . $percent . ':' . $removed . ' / ' . $total . ' öğe kaldırıldı; ' . $remaining . ' öğe kaldı; başarısız: ' . count($failed) . "\n";
            @ob_flush(); flush();
        }
    }
    if ($failed) {
        $first = str_replace(TARGET_DIR . DIRECTORY_SEPARATOR, '', $failed[0]);
        respond('ERROR:0:' . count($failed) . ' öğe kaldırılamadı. İlk sorunlu öğe: ' . $first, 500);
    }
    respond('SUCCESS:100:Kaldırma işlemi tamamlandı. Kurulum aracı korundu.');
}


$csrf = (string)($_POST['csrf'] ?? '');
$selectedPlatform=strtolower((string)($_SESSION['selected_platform']??$_POST['selected_platform']??''));
$packageSource=$_SESSION['package_source']??null;
if($packageSource!==null&&!is_array($packageSource))respond('ERROR:0:Seçili paket kaynağı oturumda geçersiz.',400);
if(!in_array($selectedPlatform,['custom','drupal','grav','joomla','moodle','opencart','phpbb','smf','concrete','mybb','abantecart','piwigo','prestashop','processwire','wordpress'],true))respond('ERROR:0:Geçersiz platform seçimi.',400);
if($selectedPlatform==='custom'&&$packageSource===null)respond('ERROR:0:Özel ZIP veya ZIP bağlantısı kaynağı seçilmedi. Kaynağı yeniden seçin.',400);
$alreadyInstalled = detectInstalledPlatforms();
if((($_POST['update_custom']??'')==='1'&&$selectedPlatform==='custom'&&is_file(TARGET_DIR.DIRECTORY_SEPARATOR.'.rbarut33-custom.php')&&$alreadyInstalled===['Custom']))$alreadyInstalled=[];
if ($alreadyInstalled) respond('ERROR:0:Kurulu platform bulundu: ' . implode(', ', $alreadyInstalled) . '. Yeni kurulum engellendi. Önce Kaldırmak işlemini kullanın.', 409);
$__foreignItems=(($_POST['update_custom']??'')==='1'&&$selectedPlatform==='custom')?[]:rbForeignItems();
if ($__foreignItems) respond('ERROR:0:' . rbForeignMessage($__foreignItems), 409);
$preflight = runPreflight();
if (!$preflight['ok']) {
    $failed = [];
    foreach ($preflight['checks'] as $check) if (!$check[1]) $failed[] = $check[0] . ': ' . $check[2];
    respond('ERROR:0:Kurulum ön testleri başarısız: ' . implode(' | ', $failed), 500);
}
$repairMode=false;
$sourceTypeLabel=is_array($packageSource)&&($packageSource['type']??'')==='url'?'ZIP bağlantısı':'Özel ZIP';
$platform=$PLATFORMS[$selectedPlatform]??['label'=>$sourceTypeLabel,'archive'=>''];
unset($_SESSION['repair_mode']);


if (PHP_VERSION_ID < 70400) respond('ERROR:0:Bu kurulum aracı için PHP 7.4 veya üzeri gereklidir (ok fonksiyonları ve tip bildirimleri). Kurulacak platform daha yüksek versiyon istiyorsa kontrol ekranında ayrıca yazılır.', 500);
if (!extension_loaded('curl')) respond('ERROR:0:Sunucuda PHP cURL uzantısı etkin değil.', 500);
if (!function_exists('json_decode')) respond('ERROR:0:Sunucuda JSON desteği etkin değil.', 500);
if (!is_writable(TARGET_DIR)) respond('ERROR:0:Kurulum dizinine yazma izni yok.', 500);
$githubSourceManifest = [];
$githubSource = $packageSource===null ? githubSourceConfig($selectedPlatform) : null;
if(is_array($packageSource)&&($packageSource['type']??'')==='url'){
    $platform['archive']=(string)($packageSource['url']??'');
    try{validatePublicArchiveUrl($platform['archive']);}catch(Throwable $e){respond('ERROR:0:Seçili bağlantı artık geçerli değil: '.$e->getMessage(),400);}
}
if(is_array($packageSource)&&($packageSource['type']??'')==='upload'){
    $uploadedSourcePath=(string)($packageSource['path']??'');
    $tempRoot=realpath(sys_get_temp_dir());
    if($tempRoot===false||!str_starts_with($uploadedSourcePath,$tempRoot.DIRECTORY_SEPARATOR.'rbarut33-upload-')||!is_file($uploadedSourcePath)||is_link($uploadedSourcePath)){
        respond('ERROR:0:Seçili ZIP dosyası bulunamadı. Kaynağı kaldırıp yeniden yükleyin.',400);
    }
}
if(is_array($packageSource)&&($packageSource['source_kind']??'')==='singlepage'){foreach(['index.html','index.php'] as $__ix){$__ip=TARGET_DIR.DIRECTORY_SEPARATOR.$__ix;if(is_file($__ip))@unlink($__ip);}}$__ti=TARGET_DIR.DIRECTORY_SEPARATOR.'index.html';if(is_file(TARGET_DIR.DIRECTORY_SEPARATOR.'index.php')&&is_file($__ti)&&strpos((string)@file_get_contents($__ti),'rbarut33-gecici')!==false)@unlink($__ti);if(!is_file(TARGET_DIR.DIRECTORY_SEPARATOR.'index.php')&&!is_file(TARGET_DIR.DIRECTORY_SEPARATOR.'index.html')){@file_put_contents(TARGET_DIR.DIRECTORY_SEPARATOR.'index.html',"<!--rbarut33-gecici--><!doctype html><html lang=tr><head><meta charset=utf-8><meta name=viewport content='width=device-width,initial-scale=1'><title>Kurulum sürüyor</title><meta http-equiv=refresh content=30><style>h1{color:#800020;font-size:24px}.component-list{list-style:none;margin:8px 0 0;padding:0;display:block}.component-list li{position:static;margin:0 0 6px;padding:6px;border:1px solid #ead9ae;border-radius:8px;background:#fffdf7}.component-list li.component-empty{display:block;color:#766b5f}.component-manager-message:empty{display:none}.component-url-field button+button{display:none}.rb-spin{display:inline-block;width:14px;height:14px;border:2px solid #d8c49a;border-top-color:#800020;border-radius:50%;animation:rb-pulse 1s ease-in-out infinite;background:#800020;border-color:#800020;vertical-align:-2px;margin-right:6px}.component-url-field input[type=url]{flex:1 1 0;width:0;min-width:0}#componentPlatformInfoDescription{position:static;line-height:1.45;text-shadow:none}.component-manager-grid,.component-group,.component-source-toolbar,.component-url-field{min-width:0;max-width:100%;box-sizing:border-box}@media (max-width:700px){.component-manager-grid,.component-group,.component-source-toolbar,.component-url-field{min-width:0;max-width:100%;box-sizing:border-box}}@media (min-width:701px){.component-manager-grid,.component-group,.component-source-toolbar,.component-url-field{min-width:0;max-width:100%;box-sizing:border-box}}.transfer-control,.source-toolbar{min-width:0;max-width:100%;overflow:hidden;box-sizing:border-box}.source-toolbar>.component-upload-trigger,.source-toolbar>.source-upload-trigger{flex:0 0 42px;width:42px;min-width:42px}.source-toolbar>.component-url-field,.source-toolbar>.source-url-wrap{flex:1 1 0;min-width:0;width:auto;display:flex}.component-manager input{max-width:100%;box-sizing:border-box}@media(max-width:700px){.step[data-step=8] .component-manager-grid{display:grid;grid-template-columns:minmax(0,1fr)}.step[data-step=8] .component-source-toolbar{display:grid;grid-template-columns:52px minmax(0,1fr) 52px;max-width:100%}.step[data-step=8] .component-source-toolbar input{min-width:0;width:100%;box-sizing:border-box}.step[data-step=8] .component-group{min-width:0;overflow:hidden}}body{width:min(100%,1000px)!important;margin:0 auto!important;padding:12px 0!important;box-sizing:border-box}.platform-scroll,.platform-group,.platform-list{margin:0!important;padding:0!important}.platform-choice{border:0!important;box-shadow:none!important;margin:0!important}.platform-list{gap:2px!important}</style></head><body><div><h1>Kurulum aşamasındadır</h1><p>Site hazırlanıyor. Lütfen daha sonra tekrar deneyin.</p></div></body></html>",LOCK_EX);}
progress('SOURCE', 0, 'İndirme başlamadan önce ' . $platform['label'] . ' paket kaynağı kontrol ediliyor');
try {
    if(is_array($packageSource)&&($packageSource['type']??'')==='url'){
        $sourceCheck=checkArchiveSourceBeforeDownload($platform['archive']);
        validatePublicArchiveUrl($platform['archive']);
        progress('SOURCE',100,'Seçilen kaynak erişilebilir: '.$platform['archive'].' · HTTP '.$sourceCheck['http']);
    } elseif(is_array($packageSource)&&($packageSource['type']??'')==='upload'){
        $uploadedZip=new ZipArchive();
        if($uploadedZip->open($uploadedSourcePath,ZipArchive::CHECKCONS)!==true)throw new RuntimeException('Özel ZIP artık açılamıyor.');
        $uploadedCount=$uploadedZip->numFiles;$uploadedZip->close();
        progress('SOURCE',100,'Özel ZIP paketi doğrulandı · '.$uploadedCount.' arşiv öğesi');
    } elseif ($githubSource !== null) {
        $githubSourceManifest = fetchGithubSourceManifest($selectedPlatform);
        progress('SOURCE', 100, count($githubSourceManifest) . ' kaynak dosyası listelendi; zorunlu dosyalar ve Git nesne kayıtları doğrulandı');
    } else {
        $archiveCandidates = array_merge([$platform['archive']], $platform['archive_fallbacks'] ?? []);
        $sourceErrors = [];
        $sourceCheck = null;
        $workingArchive = '';
        foreach ($archiveCandidates as $candidateUrl) {
            try {
                $sourceCheck = checkArchiveSourceBeforeDownload($candidateUrl);
                $workingArchive = $candidateUrl;
                break;
            } catch (Throwable $candidateError) {
                $sourceErrors[] = $candidateUrl . ' — ' . $candidateError->getMessage();
            }
        }
        if ($workingArchive === '' || !is_array($sourceCheck)) {
            throw new RuntimeException('Ana paket bağlantısı ve tanımlı alternatif bağlantıların hiçbiri doğrulanamadı. ' . implode(' | ', $sourceErrors));
        }
        $platform['archive'] = $workingArchive;
        progress('SOURCE', 100, 'Çalışan paket bağlantısı doğrulandı; ' . $workingArchive . ' — HTTP ' . $sourceCheck['http'] . ($sourceCheck['length'] > 0 ? ', bildirilen paket boyutu ' . $sourceCheck['length'] . ' bayt' : ', paket boyutu sunucu tarafından bildirilmedi'));
    }
} catch (Throwable $sourceError) {
    respond('ERROR:0:Kaynak kontrolü başarısız; ana ve alternatif paket bağlantıları denendi, paket indirilmedi ve hedef dizine dokunulmadı. ' . $sourceError->getMessage(), 502);
}
if ($repairMode) {
progress('DOWNLOAD', 0, 'GitHub deposundaki güncel dosya listesi alınıyor');


$treeHandle = curl_init(TREE_URL);
curl_setopt_array($treeHandle, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_MAXREDIRS => 5,
    CURLOPT_CONNECTTIMEOUT => 30,
    CURLOPT_TIMEOUT => 120,
    CURLOPT_FAILONERROR => true,
    CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',
    CURLOPT_HTTPHEADER => ['Accept: application/vnd.github+json'],
]);
$treeBody = curl_exec($treeHandle);
$treeError = curl_error($treeHandle);
$treeHttp = (int) curl_getinfo($treeHandle, CURLINFO_HTTP_CODE);
curl_close($treeHandle);


if (!is_string($treeBody) || $treeHttp !== 200) {
    failInstall('GitHub dosya listesi alınamadı. HTTP ' . $treeHttp . ' / ' . $treeError);
}
$treeData = json_decode($treeBody, true);
unset($treeBody);
if (!is_array($treeData) || !isset($treeData['tree']) || !is_array($treeData['tree']) || !empty($treeData['truncated'])) {
    failInstall('GitHub dosya listesi eksik veya okunamadı. Güvenli aktarım için işlem durduruldu.');
}
$files = array_values(array_filter($treeData['tree'], static fn($entry) => is_array($entry) && ($entry['type'] ?? '') === 'blob' && isset($entry['path'], $entry['size'])));
unset($treeData);
$totalFiles = count($files);
if ($totalFiles === 0) failInstall('GitHub deposunda aktarılacak dosya bulunamadı.');


$processedFiles = 0;
$addedFiles = 0;
$skippedExisting = 0;
$lastDownloadPct = -1;


foreach ($files as $entry) {
    $relative = (string) $entry['path'];
    $expectedSize = (int) $entry['size'];


    if ($relative === '' || str_contains($relative, "\0") || str_starts_with($relative, '/') || str_contains($relative, '\\')) {
        failInstall('GitHub dosya listesinde güvenli olmayan yol bulundu.');
    }
    $parts = explode('/', $relative);
    if (in_array('..', $parts, true) || in_array('.', $parts, true)) {
        failInstall('GitHub dosya listesinde güvenli olmayan yol bulundu: ' . $relative);
    }
    // The standalone installer must never replace itself.
    if ($relative === 'index.php') {
        $processedFiles++;
        continue;
    }


    $destination = TARGET_DIR . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
    $parent = dirname($destination);
    $parentPath = TARGET_DIR;
    foreach (array_slice($parts, 0, -1) as $part) {
        $parentPath .= DIRECTORY_SEPARATOR . $part;
        if (is_link($parentPath)) {
            failInstall('Güvenlik nedeniyle sembolik bağlantı içeren klasöre yazılmadı: ' . $relative);
        }
        if (file_exists($parentPath) && !is_dir($parentPath)) {
            failInstall('Dosya yolu üzerinde klasör yerine aynı adlı dosya bulundu: ' . $relative);
        }
    }


    if (is_link($destination)) {
        failInstall('Güvenlik nedeniyle sembolik bağlantının üzerine yazılmadı: ' . $relative);
    }
    if (file_exists($destination)) {
        if (!is_file($destination)) {
            failInstall('Dosya yerine aynı adlı klasör veya farklı bir öğe bulundu: ' . $relative);
        }
        // Existing files are preserved even if they differ from the repository version.
        $skippedExisting++;
    } else {
        if (!is_dir($parent) && !@mkdir($parent, 0755, true)) {
            failInstall('Eksik dosya için klasör oluşturulamadı: ' . $relative);
        }
        $tempFile = tempnam(sys_get_temp_dir(), 'rbarut33-missing-');
        if ($tempFile === false) failInstall('Eksik dosya için geçici indirme dosyası oluşturulamadı: ' . $relative);
        $tempHandle = @fopen($tempFile, 'wb');
        if (!$tempHandle) {
            @unlink($tempFile);
            failInstall('Geçici indirme dosyası açılamadı: ' . $relative);
        }


        $encodedPath = implode('/', array_map('rawurlencode', $parts));
        $fileUrl = RAW_BASE_URL . $encodedPath;
        $fileCurl = curl_init($fileUrl);
        curl_setopt_array($fileCurl, [
            CURLOPT_FILE => $tempHandle,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_CONNECTTIMEOUT => 30,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FAILONERROR => true,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',
        ]);
        $fileOk = curl_exec($fileCurl);
        $fileError = curl_error($fileCurl);
        $fileHttp = (int) curl_getinfo($fileCurl, CURLINFO_HTTP_CODE);
        curl_close($fileCurl);
        fclose($tempHandle);


        clearstatcache(true, $tempFile);
        $actualSize = is_file($tempFile) ? (int) filesize($tempFile) : -1;
        if ($fileOk !== true || $fileHttp !== 200 || $actualSize !== $expectedSize) {
            @unlink($tempFile);
            failInstall('Eksik dosya indirilemedi veya boyut doğrulaması başarısız: ' . $relative . ' (HTTP ' . $fileHttp . ', beklenen ' . $expectedSize . ' bayt, gelen ' . $actualSize . ') ' . $fileError);
        }


        // Exclusive creation prevents overwriting a file created during the download.
        $targetHandle = @fopen($destination, 'xb');
        if (!$targetHandle) {
            @unlink($tempFile);
            if (is_file($destination)) {
                $skippedExisting++;
            } else {
                failInstall('Eksik dosya hedefe yazılamadı: ' . $relative);
            }
        } else {
            $sourceHandle = @fopen($tempFile, 'rb');
            $copied = $sourceHandle ? stream_copy_to_stream($sourceHandle, $targetHandle) : false;
            if (is_resource($sourceHandle)) fclose($sourceHandle);
            fclose($targetHandle);
            @unlink($tempFile);
            if ($copied === false || $copied !== $expectedSize) {
                @unlink($destination);
                failInstall('Eksik dosya hedefe eksiksiz yazılamadı: ' . $relative);
            }
            @chmod($destination, (($entry['mode'] ?? '') === '100755') ? 0755 : 0644);
            $addedFiles++;
        }
    }


    $processedFiles++;
    $pct = (int) floor(($processedFiles / $totalFiles) * 100);
    if ($pct !== $lastDownloadPct) {
        $lastDownloadPct = $pct;
        progress('DOWNLOAD', $pct, $processedFiles . ' / ' . $totalFiles . ' dosya kontrol edildi; ' . $addedFiles . ' eksik dosya eklendi');
    }
}
progress('EXTRACT', 100, 'Dosya kontrolü tamamlandı. Yeni eklenen: ' . $addedFiles . ' — mevcut olduğu için korunan: ' . $skippedExisting);




} else {
    $archive = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'rbarut33-' . $selectedPlatform . '-' . bin2hex(random_bytes(8)) . '.zip';
    $out = @fopen($archive, 'wb');
    if (!$out) respond('ERROR:0:Geçici ZIP dosyası oluşturulamadı.', 500);


    if(is_array($packageSource)&&($packageSource['type']??'')==='upload'){
        progress('DOWNLOAD',100,'Özel ZIP paketi çalışma alanına alınıyor');
        if(!@copy($uploadedSourcePath,$archive))failInstall('Özel ZIP çalışma alanına kopyalanamadı.',$archive);
        clearstatcache(true,$archive);$downloadSize=(int)filesize($archive);
        if($downloadSize<10||$downloadSize>MAX_ARCHIVE_BYTES)failInstall('Özel ZIP dosyasının boyutu geçersiz.',$archive);
        progress('DOWNLOAD',100,round($downloadSize/1048576,1).' MB · Yerel ZIP hazır');
    } else {
    progress('DOWNLOAD', 0, $platform['label'] . ' tam kurulum ZIP paketi indiriliyor');
    $ch = curl_init($platform['archive']);
    curl_setopt_array($ch, [
        CURLOPT_FILE => $out,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_CONNECTTIMEOUT => 30,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FAILONERROR => true,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0 Safari/537.36',
        CURLOPT_NOPROGRESS => false,
        CURLOPT_XFERINFOFUNCTION => static function ($curl, $downloadTotal, $downloaded) use ($platform): int {
            static $last = -1;
            static $lastMb = -1;
            if ($downloaded > MAX_ARCHIVE_BYTES) return 1;
            if ($downloadTotal <= 0 && $downloaded > 0) {
                // Sunucu boyut bildirmiyor (GitHub arsivleri): MB ve varsa tahmini yuzde goster.
                $mb = (int)floor($downloaded / 1048576);
                if ($mb !== $lastMb) {
                    $lastMb = $mb;
                    $guess = (int)($platform['size'] ?? 0);
                    progress('DOWNLOAD', $guess > 0 ? min(95, (int)floor($downloaded / $guess * 100)) : 0, $mb . ' MB indirildi' . ($guess > 0 ? ' (yüzde tahmini)' : ''));
                }
            }
            if ($downloadTotal > 0) {
                $pct = (int) floor(($downloaded / $downloadTotal) * 100);
                if ($pct !== $last) {
                    $last = $pct;
                    progress('DOWNLOAD', $pct, round($downloaded / 1048576, 1) . ' / ' . round($downloadTotal / 1048576, 1) . ' MB');
                }
                if ($downloadTotal > MAX_ARCHIVE_BYTES) return 1;
            }
            return 0;
        },
    ]);
    $downloadOk = curl_exec($ch);
    $curlError = curl_error($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $downloadSize = (int) curl_getinfo($ch, CURLINFO_SIZE_DOWNLOAD);
    curl_close($ch);
    fclose($out);


    if ($downloadOk !== true || $httpCode < 200 || $httpCode >= 300 || $downloadSize < 1000 || $downloadSize > MAX_ARCHIVE_BYTES) {
        failInstall('GitHub ZIP indirilemedi. HTTP ' . $httpCode . ' / ' . $curlError, $archive);
    }
    progress('DOWNLOAD', 100, round($downloadSize / 1048576, 1) . ' MB tamamlandı');
    }
    $zip = new ZipArchive();
    $opened = $zip->open($archive, ZipArchive::CHECKCONS);
    if ($opened !== true) failInstall('İndirilen dosya geçerli bir ZIP arşivi değil.', $archive);
    if (!$zip->numFiles) {
        $zip->close();
        failInstall('ZIP arşivi boş.', $archive);
    }




    $total = $zip->numFiles;
    // ZIP arşivinin tek bir üst klasörü varsa onu atla; Joomla gibi kök dizine
    // doğrudan dosya yerleştiren paketlerde ilk yol bileşenini koru.
    $topLevel = [];
    $rootLevelFiles = 0;
    for ($scan = 0; $scan < $total; $scan++) {
        $scanName = $zip->getNameIndex($scan);
        if (!is_string($scanName) || $scanName === '') continue;
        $scanParts = explode('/', str_replace('\\', '/', $scanName));
        if (count($scanParts) === 1) {
            $rootLevelFiles++;
        } else {
            $topLevel[$scanParts[0]] = true;
        }
    }
    $stripArchiveRoot = ($rootLevelFiles === 0 && count($topLevel) === 1);
    // Tek üst klasör varsa atılır, dosyalar doğrudan köke açılır. Kökte dosya varsa olduğu gibi açılır.
    $archiveRootPrefix = '';
    $archiveExpectedFiles = [];
    $lastExtractPct = -1;
    $addedFiles = 0;
    $skippedExisting = 0;
    for ($i = 0; $i < $total; $i++) {
        $name = $zip->getNameIndex($i);
        if (!is_string($name) || $name === '' || str_contains($name, "\0")) {
            $zip->close();
            failInstall('ZIP içinde geçersiz dosya yolu bulundu.', $archive);
        }
        $entryName = $name;
        $name = str_replace('\\', '/', $name);
        if (str_starts_with($name, '/') || preg_match('/^[A-Za-z]:/', $name)) {
            $zip->close();
            failInstall('ZIP içinde güvenli olmayan mutlak dosya yolu bulundu.', $archive);
        }
        if ($archiveRootPrefix !== '' && str_starts_with($name, $archiveRootPrefix)) {
            $name = substr($name, strlen($archiveRootPrefix));
        }
        $parts = explode('/', $name);
        if (in_array('..', $parts, true)) {
            $zip->close();
            failInstall('ZIP içinde güvenli olmayan dosya yolu bulundu.', $archive);
        }
        if ($archiveRootPrefix === '' && $stripArchiveRoot) {
            if (count($parts) < 2) continue;
            array_shift($parts);
        }
        $innerFolder = ['opencart'=>'upload','mybb'=>'Upload','abantecart'=>'public_html'][$selectedPlatform] ?? '';
        if ($innerFolder !== '') {
            if (($parts[0] ?? '') !== $innerFolder) continue;
            array_shift($parts);
        }
        $relative = implode('/', $parts);
        if ($relative === '') continue;
        $destination = TARGET_DIR . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);
        $isDirectory = str_ends_with($name, '/');
                $verifyRelative = (!$isDirectory && $relative === 'index.php') ? '.rbarut33-new-index.php' : $relative;
        if (!$isDirectory) {
            $entryStat = $zip->statIndex($i);
            if (!is_array($entryStat) || !isset($entryStat['size'], $entryStat['crc'])) { $zip->close(); failInstall('ZIP dosya bütünlüğü bilgisi okunamadı: ' . $relative, $archive); }
            $archiveExpectedFiles[$verifyRelative] = ['size' => (int)$entryStat['size'], 'crc' => sprintf('%08x', (int)$entryStat['crc'])];
        }
        if (!$isDirectory && $relative === 'index.php') $destination = TARGET_DIR . DIRECTORY_SEPARATOR . '.rbarut33-new-index.php';
        if (is_link($destination)) {
            $zip->close();
            failInstall('Güvenlik nedeniyle sembolik bağlantı hedefi kullanılmadı: ' . $relative, $archive);
        }
        if ($isDirectory) {
            if (file_exists($destination) && !is_dir($destination)) {
                $zip->close();
                failInstall('Hedefte klasör yerine aynı adlı dosya bulundu: ' . $relative, $archive);
            }
            if (!is_dir($destination) && !@mkdir($destination, 0755, true)) {
                $zip->close();
                failInstall('Klasör oluşturulamadı: ' . $relative, $archive);
            }
        } else {
            $preserveExisting = false;
            if (file_exists($destination)) {
                if (!is_file($destination)) {
                    $zip->close();
                    failInstall('Hedefte dosya yerine aynı adlı klasör bulundu: ' . $relative, $archive);
                }
                clearstatcache(true, $destination);
                $existingSize = @filesize($destination);
                $entryStat = $zip->statIndex($i);
                $existingCrc = $existingSize !== false && $existingSize > 0 ? @hash_file('crc32b', $destination) : false;
                $expectedExistingCrc = is_array($entryStat) && isset($entryStat['crc']) ? sprintf('%08x', (int)$entryStat['crc']) : '';
                $existingMatches = $existingSize !== false && $existingSize > 0
                    && is_array($entryStat) && isset($entryStat['size'])
                    && (int)$existingSize === (int)$entryStat['size']
                    && is_string($existingCrc) && $expectedExistingCrc !== ''
                    && hash_equals($expectedExistingCrc, strtolower($existingCrc));
                if ($existingMatches) {
                    // Yalnızca arşivdeki boyut ve CRC ile eşleşen mevcut dosyalar korunur.
                    $skippedExisting++;
                    $preserveExisting = true;
                } elseif (!@unlink($destination)) {
                    $zip->close();
                    failInstall('Önceki denemeden kalan boş dosya yenilenemedi: ' . $relative, $archive);
                }
            }
            if (!$preserveExisting) {
                $parent = dirname($destination);
                if (!is_dir($parent) && !@mkdir($parent, 0755, true)) {
                    $zip->close();
                    failInstall('Üst klasör oluşturulamadı: ' . $relative, $archive);
                }
                $input = $zip->getStream($entryName);
                $output = @fopen($destination, 'xb');
                if (!$input || !$output) {
                    if (is_resource($input)) fclose($input);
                    if (is_resource($output)) fclose($output);
                    $zip->close();
                    failInstall('Dosya yazılamadı: ' . $relative, $archive);
                }
                $copied = stream_copy_to_stream($input, $output);
                fclose($input);
                fclose($output);
                if ($copied === false) {
                    $zip->close();
                    failInstall('Dosya çıkarılırken hata oluştu: ' . $relative, $archive);
                }
                $addedFiles++;
            }
        }
        $pct = (int) floor((($i + 1) / $total) * 100);
        if ($pct !== $lastExtractPct || ($i % 1000 === 0)) {
            $lastExtractPct = $pct;
            progress('EXTRACT', $pct, ($i + 1) . ' / ' . $total . ' öğe; ' . $addedFiles . ' yeni dosya, ' . $skippedExisting . ' mevcut dosya korundu');
        }
    }
    $zip->close();
    @unlink($archive);
    if(is_array($packageSource)&&($packageSource['type']??'')==='upload'&&isset($packageSource['path'])){
        $tempDir=realpath(sys_get_temp_dir());$sourcePath=(string)$packageSource['path'];
        if($tempDir!==false&&str_starts_with($sourcePath,$tempDir.DIRECTORY_SEPARATOR.'rbarut33-upload-')&&is_file($sourcePath)&&!is_link($sourcePath))@unlink($sourcePath);
    }
    unset($_SESSION['package_source']);
    if ($selectedPlatform === 'prestashop') {
        $outerIndex=TARGET_DIR.DIRECTORY_SEPARATOR.'.rbarut33-new-index.php';
        if (is_file($outerIndex)) @unlink($outerIndex);
        $innerArchive=TARGET_DIR.DIRECTORY_SEPARATOR.'prestashop.zip';
        if (!is_file($innerArchive)) failInstall('PrestaShop paketinin içindeki prestashop.zip bulunamadı.');
        $inner=new ZipArchive();
        if ($inner->open($innerArchive)!==true) failInstall('PrestaShop iç kurulum arşivi açılamadı.');
        $innerCount=$inner->numFiles;
        $innerTop=[];$innerRootFiles=0;
        for($j=0;$j<$innerCount;$j++){ $n=$inner->getNameIndex($j); if(!is_string($n)||$n==='')continue; $p=explode('/',str_replace('\\','/',$n)); if(count($p)===1)$innerRootFiles++;else $innerTop[$p[0]]=true; }
        $innerStrip=($innerRootFiles===0 && count($innerTop)===1);
        $innerExpectedFiles=[];
        for($j=0;$j<$innerCount;$j++){
            $n=$inner->getNameIndex($j);
            if(!is_string($n)||$n===''||str_contains($n,"\0")){$inner->close();failInstall('PrestaShop arşivinde geçersiz yol bulundu.');}
            $n=str_replace('\\','/',$n);
            if(str_starts_with($n,'/')||preg_match('/^[A-Za-z]:/',$n)){$inner->close();failInstall('PrestaShop arşivinde mutlak yol bulundu.');}
            $parts=explode('/',$n);
            if(in_array('..',$parts,true)){$inner->close();failInstall('PrestaShop arşivinde güvenli olmayan yol bulundu.');}
            if($innerStrip){if(count($parts)<2)continue;array_shift($parts);}
            $rel=implode('/',$parts);if($rel==='')continue;
            $dest=TARGET_DIR.DIRECTORY_SEPARATOR.str_replace('/',DIRECTORY_SEPARATOR,$rel);
            if(str_ends_with($n,'/')){if(!is_dir($dest)&&!@mkdir($dest,0755,true)){$inner->close();failInstall('PrestaShop klasörü oluşturulamadı: '.$rel);}continue;}
            $innerVerifyRelative = $rel === 'index.php' ? '.rbarut33-new-index.php' : $rel;
            $innerStat=$inner->statIndex($j);
            if(!is_array($innerStat)||!isset($innerStat['size'],$innerStat['crc'])){$inner->close();failInstall('PrestaShop dosya bütünlüğü bilgisi okunamadı: '.$rel);}
            $innerExpectedFiles[$innerVerifyRelative]=['size'=>(int)$innerStat['size'],'crc'=>sprintf('%08x',(int)$innerStat['crc'])];
            if($rel==='index.php')$dest=TARGET_DIR.DIRECTORY_SEPARATOR.'.rbarut33-new-index.php';
            if(is_link($dest)){$inner->close();failInstall('PrestaShop hedefinde sembolik bağlantı bulundu: '.$rel);}
            if(file_exists($dest))continue;
            $parent=dirname($dest);if(!is_dir($parent)&&!@mkdir($parent,0755,true)){$inner->close();failInstall('PrestaShop üst klasörü oluşturulamadı: '.$rel);}
            $in=$inner->getStream($n);$out=@fopen($dest,'xb');
            if(!$in||!$out){if(is_resource($in))fclose($in);if(is_resource($out))fclose($out);$inner->close();failInstall('PrestaShop dosyası çıkarılamadı: '.$rel);}
            $copied=stream_copy_to_stream($in,$out);fclose($in);fclose($out);
            if($copied===false){$inner->close();failInstall('PrestaShop dosyası yazılamadı: '.$rel);}
        }
        $inner->close();
        @unlink($innerArchive);
        foreach(['Install_PrestaShop.html','PrestaShop_Marketplace_Modules_Themes_Support.html'] as $extra){$p=TARGET_DIR.DIRECTORY_SEPARATOR.$extra;if(is_file($p))@unlink($p);}
    }
    if ($selectedPlatform === 'opencart') {
        foreach (['config-dist.php'=>'config.php','admin/config-dist.php'=>'admin/config.php'] as $from=>$to) {
            $fromPath=TARGET_DIR.DIRECTORY_SEPARATOR.str_replace('/',DIRECTORY_SEPARATOR,$from);
            $toPath=TARGET_DIR.DIRECTORY_SEPARATOR.str_replace('/',DIRECTORY_SEPARATOR,$to);
            if (is_file($fromPath) && !file_exists($toPath) && !@copy($fromPath,$toPath)) failInstall('OpenCart yapılandırma dosyası hazırlanamadı: '.$to);
        }
    }
    if ($selectedPlatform === 'moodle') {
        $moodleDataDir=dirname(rtrim(TARGET_DIR,DIRECTORY_SEPARATOR)).DIRECTORY_SEPARATOR.'moodledata';
        if (!is_dir($moodleDataDir) && !@mkdir($moodleDataDir,0750,true)) failInstall('Moodle için yayın dizini dışında moodledata klasörü oluşturulamadı. Hosting dizin izinlerini kontrol edin.');
        if (!is_writable($moodleDataDir)) failInstall('Moodle veri klasörü yazılabilir değil: '.$moodleDataDir);
    }
    progress('EXTRACT', 100, 'İlk kurulum dosyaları yerleştirildi. Yeni eklenen: ' . $addedFiles . ' — mevcut olduğu için korunan: ' . $skippedExisting);


}


$requiredByPlatform=[
'drupal'=>['composer.json','composer.lock','vendor/autoload.php','web/index.php','web/core/lib/Drupal.php','web/core/install.php'],
'grav'=>[],
'joomla'=>['.rbarut33-new-index.php','administrator/index.php','includes/defines.php','installation/index.php'],
'moodle'=>['.rbarut33-new-index.php','version.php','admin/index.php','config-dist.php'],
'opencart'=>['.rbarut33-new-index.php','system/framework.php','install/index.php','config.php','admin/config.php'],
'phpbb'=>['.rbarut33-new-index.php','common.php','includes/functions.php','install/app.php'],
'prestashop'=>['.rbarut33-new-index.php','config/defines.inc.php','classes/PrestaShopAutoload.php','install/index.php'],
'processwire'=>['.rbarut33-new-index.php','install.php','wire/core/ProcessWire.php','site-blank/config.php'],
'smf'=>['.rbarut33-new-index.php','SSI.php','Sources/Load.php'],
'concrete'=>['.rbarut33-new-index.php','concrete/dispatcher.php'],
'mybb'=>['.rbarut33-new-index.php','global.php','inc/class_core.php'],
'abantecart'=>['.rbarut33-new-index.php','core/init.php'],
'piwigo'=>['.rbarut33-new-index.php','admin.php','include/config_default.inc.php'],
'wordpress'=>['.rbarut33-new-index.php','wp-load.php','wp-settings.php','wp-admin/index.php','wp-includes/version.php'],
];
progress('INFO', 100, 'Dosyalar yerleştirildi. Yeni eklenen: ' . $addedFiles . ' — mevcut olduğu için korunan: ' . $skippedExisting);


if ($selectedPlatform === 'smf' && !is_file(TARGET_DIR . DIRECTORY_SEPARATOR . 'install.php') && is_dir(TARGET_DIR . DIRECTORY_SEPARATOR . 'other')) {
    foreach (glob(TARGET_DIR . DIRECTORY_SEPARATOR . 'other' . DIRECTORY_SEPARATOR . 'install*.{php,sql}', GLOB_BRACE) ?: [] as $f) { @copy($f, TARGET_DIR . DIRECTORY_SEPARATOR . basename($f)); }
    foreach (['Settings.php','Settings_bak.php'] as $f) { $src = TARGET_DIR . DIRECTORY_SEPARATOR . 'other' . DIRECTORY_SEPARATOR . $f; if (is_file($src) && !is_file(TARGET_DIR . DIRECTORY_SEPARATOR . $f)) @copy($src, TARGET_DIR . DIRECTORY_SEPARATOR . $f); }
}
if ($selectedPlatform === 'grav') {
    try { $gravAdmin = rbarut33GravEnablePlugin('admin2') || rbarut33GravEnablePlugin('admin'); rbarut33GravEnablePlugin('login'); progress('INFO', 100, 'Grav Admin: ' . ($gravAdmin ? 'etkin' : 'pakette bulunamadı')); }
    catch (Throwable $e) { failInstall('Grav kuruldu ancak yönetim paneli etkinleştirilemedi: ' . $e->getMessage()); }
}


{
    $stagedIndex=TARGET_DIR.DIRECTORY_SEPARATOR.'.rbarut33-new-index.php';
    if(!is_file($stagedIndex)&&is_file(TARGET_DIR.DIRECTORY_SEPARATOR.'grav-admin'.DIRECTORY_SEPARATOR.'index.php'))@rename(TARGET_DIR.DIRECTORY_SEPARATOR.'grav-admin'.DIRECTORY_SEPARATOR.'index.php',$stagedIndex);
        
    // Yükleyici hiçbir platform kurulumunda silinmez veya taşınmaz.
    if(is_file($stagedIndex)&&!@rename($stagedIndex,TARGET_DIR.DIRECTORY_SEPARATOR.'index.php'))failInstall('Platformun ana index.php dosyası yerleştirilemedi.');
}
if($selectedPlatform==='custom'&&is_array($packageSource)&&($packageSource['source_kind']??'')==='singlepage'){$__other=TARGET_DIR.DIRECTORY_SEPARATOR.(($packageSource['entry']??'')==='index.php'?'index.html':'index.php');if(is_file($__other))@unlink($__other);}
if($selectedPlatform==='phpbb'&&is_dir(TARGET_DIR.DIRECTORY_SEPARATOR.'phpBB')){foreach(scandir(TARGET_DIR.DIRECTORY_SEPARATOR.'phpBB')?:[] as $__f){if($__f==='.'||$__f==='..')continue;@rename(TARGET_DIR.DIRECTORY_SEPARATOR.'phpBB'.DIRECTORY_SEPARATOR.$__f,TARGET_DIR.DIRECTORY_SEPARATOR.$__f);}@rmdir(TARGET_DIR.DIRECTORY_SEPARATOR.'phpBB');}$__tmpIndex=TARGET_DIR.DIRECTORY_SEPARATOR.'index.html';if(is_file(TARGET_DIR.DIRECTORY_SEPARATOR.'index.php')&&is_file($__tmpIndex)&&strpos((string)@file_get_contents($__tmpIndex),'rbarut33-gecici')!==false)@unlink($__tmpIndex);
if ($selectedPlatform === 'moodle') progress('INFO',100,'Moodle veri dizini yayın dizini dışında hazırlandı: '.$moodleDataDir);
{ $__ht=TARGET_DIR.DIRECTORY_SEPARATOR.'.htaccess'; if(is_file($__ht)&&is_writable($__ht)){ $__c=(string)@file_get_contents($__ht); $__c=preg_replace('/^\s*(Options|php_flag|php_value)\b.*$/mi','', $__c); if(!str_contains($__c,'rbarut33ak')) $__c="RewriteEngine On\nRewriteCond %{REQUEST_URI} (^|/)rbarut33ak\\.php$ [NC]\nRewriteRule ^ - [L]\n".$__c; @file_put_contents($__ht,$__c,LOCK_EX); } }
progress('DONE',100,$platform['label'].' dosyaları yerleştirildi. Yeni eklenen: '.$addedFiles.', mevcut olduğu için korunan: '.$skippedExisting);
if($selectedPlatform==='custom'&&is_array($packageSource)){
    $info=['name'=>(string)($packageSource['name']??$packageSource['repository']??''),'url'=>(string)($packageSource['original_url']??''),'size'=>(int)($packageSource['size']??0),'date'=>date('d.m.Y H:i')];
    if($info['name']==='')$info['name']=basename((string)parse_url($info['url'],PHP_URL_PATH))?:'Özel paket';
    if(@file_put_contents(TARGET_DIR.DIRECTORY_SEPARATOR.'.rbarut33-custom.php',"<?php\nreturn ".var_export($info,true).";\n",LOCK_EX)===false)respond('ERROR:0:Paket kuruldu ancak paket bilgisi kaydedilemedi.',500);
}
unset($_SESSION['install_csrf']);
respond('SUCCESS:100:'.$platform['label'].' kuruldu.');