<?php
// Gedeelde functies voor de site en het beheer.

define('ROOT', dirname(__DIR__));
define('CONTENT_FILE', ROOT . '/data/content.json');
define('USERS_FILE', ROOT . '/data/admin.json');
define('UPLOAD_DIR', ROOT . '/uploads');

function e($s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function load_json(string $file, $default = [])
{
    if (!is_file($file)) {
        return $default;
    }
    $fp = fopen($file, 'r');
    flock($fp, LOCK_SH);
    $raw = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    $data = json_decode($raw, true);
    return is_array($data) ? $data : $default;
}

function save_json(string $file, array $data): bool
{
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $tmp = $file . '.tmp';
    if (file_put_contents($tmp, $json, LOCK_EX) === false) {
        return false;
    }
    return rename($tmp, $file);
}

function content(): array
{
    static $c = null;
    if ($c === null) {
        $c = load_json(CONTENT_FILE);
    }
    return $c;
}

function prijs($p): string
{
    return '€ ' . number_format((float)$p, 2, ',', '.');
}

function paragraphs(string $text): string
{
    $out = '';
    foreach (preg_split("/\n\s*\n/", trim($text)) as $p) {
        $out .= '<p>' . nl2br(e(trim($p))) . '</p>';
    }
    return $out;
}

function base_url(): string
{
    // Pad naar de map van de site (werkt ook in een submap).
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $dir = preg_replace('#/(admin|over-ons|producten|de-winkel|actie|contact)$#', '', $dir);
    return rtrim($dir, '/') . '/';
}

function asset(string $path): string
{
    if (preg_match('#^https?://#', $path)) {
        return $path;
    }
    $full = ROOT . '/' . ltrim($path, '/');
    $v = is_file($full) ? '?v=' . filemtime($full) : '';
    return base_url() . ltrim($path, '/') . $v;
}

function tel_link(string $tel): string
{
    $digits = preg_replace('/[^0-9+]/', '', $tel);
    if (str_starts_with($digits, '0')) {
        $digits = '+31' . substr($digits, 1);
    }
    return 'tel:' . $digits;
}

/* ---------- Sessies, login en CSRF ---------- */

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_name('vdp_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => base_url(),
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Strict',
    ]);
    session_start();
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function check_csrf(): void
{
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Ongeldige aanvraag. Ververs de pagina en probeer het opnieuw.');
    }
}

function is_logged_in(): bool
{
    if (empty($_SESSION['user'])) {
        return false;
    }
    // Automatisch uitloggen na 2 uur inactiviteit.
    if (time() - ($_SESSION['last'] ?? 0) > 7200) {
        $_SESSION = [];
        return false;
    }
    $_SESSION['last'] = time();
    return true;
}

function login_throttled(): bool
{
    $f = ROOT . '/data/login_attempts.json';
    $a = load_json($f);
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'x';
    $now = time();
    $list = array_filter($a[$ip] ?? [], fn($t) => $now - $t < 900);
    return count($list) >= 5;
}

function login_failed(): void
{
    $f = ROOT . '/data/login_attempts.json';
    $a = load_json($f);
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'x';
    $now = time();
    foreach ($a as $k => $list) {
        $a[$k] = array_values(array_filter($list, fn($t) => $now - $t < 900));
        if (!$a[$k]) unset($a[$k]);
    }
    $a[$ip][] = $now;
    save_json($f, $a);
}

/* ---------- Uploads ---------- */

function handle_upload(string $field): ?string
{
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Uploaden mislukt (code ' . $f['error'] . ').');
    }
    if ($f['size'] > 8 * 1024 * 1024) {
        throw new RuntimeException('Afbeelding is te groot (max 8 MB).');
    }
    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($types[$mime]) || @getimagesize($f['tmp_name']) === false) {
        throw new RuntimeException('Alleen JPG, PNG, WEBP of GIF afbeeldingen zijn toegestaan.');
    }
    $name = $field . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.' . $types[$mime];
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . '/' . $name)) {
        throw new RuntimeException('Kon de afbeelding niet opslaan. Controleer de schrijfrechten van de map uploads.');
    }
    return 'uploads/' . $name;
}

function url(string $path = ''): string
{
    return base_url() . ltrim($path, '/');
}
