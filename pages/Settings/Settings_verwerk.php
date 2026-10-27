<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__, 2) . '/data/config.php';
require_once dirname(__DIR__, 2) . '/data/db_helper.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('PRAGMA foreign_keys = ON');

function respond(bool $ok, string $message = '', array $data = [], int $code = 200): void {
    http_response_code($code);
    echo json_encode(['ok' => $ok, 'message' => $message, 'data' => $data]);
    exit;
}

if (empty($_SESSION['user_id'])) {
    respond(false, 'Not logged in.', [], 401);
}
$userId = (int) $_SESSION['user_id'];

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    respond(false, 'Invalid session, please reload the page.', [], 403);
}

/* ---------- value conversion between HTML and DB ---------- */
function tzToDb(string $v): ?string {
    if (!preg_match('/^UTC(min)?(\d{1,2})$/', $v, $m)) return null;
    $n = (int) $m[2];
    if ($n === 0) return 'UTC';
    if ($m[1] && $n > 12 || !$m[1] && $n > 14) return null;
    return 'UTC' . ($m[1] ? '-' : '+') . $n;
}
function tzFromDb(?string $v): string {
    if (!$v || $v === 'UTC') return 'UTC0';
    if (preg_match('/^UTC([+-])(\d{1,2})$/', $v, $m)) {
        return 'UTC' . ($m[1] === '-' ? 'min' : '') . $m[2];
    }
    return '';
}
const THEME_TO_DB   = ['Default' => 'system', 'Light' => 'light', 'Dark' => 'dark'];
const THEME_FROM_DB = ['system' => 'Default', 'light' => 'Light', 'dark' => 'Dark'];

function upsertSettings(PDO $pdo, int $userId, array $fields): void {
    $cols   = array_keys($fields);
    $insert = implode(', ', $cols);
    $params = implode(', ', array_map(fn($c) => ":$c", $cols));
    $update = implode(', ', array_map(fn($c) => "$c = excluded.$c", $cols));
    $sql = "INSERT INTO user_settings (user_id, $insert) VALUES (:user_id, $params)
            ON CONFLICT(user_id) DO UPDATE SET $update";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['user_id' => $userId] + $fields);
}

function touchUser(PDO $pdo, int $userId): void {
    $pdo->prepare("UPDATE users SET updated_at = CAST(strftime('%s','now') AS INTEGER) WHERE id = ?")
        ->execute([$userId]);
}

try {
    switch ($action) {

        case 'load':
            $stmt = $pdo->prepare(
                'SELECT u.display_name, u.avatar_path,
                        s.timezone, s.theme, s.daily_calorie_goal,
                        s.weekly_workout_goal, s.weight, s.animations_enabled
                 FROM users u
                 LEFT JOIN user_settings s ON s.user_id = u.id
                 WHERE u.id = ?'
            );
            $stmt->execute([$userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) respond(false, 'User not found.', [], 404);

            respond(true, '', [
                'csrf'          => $_SESSION['csrf'],
                'display_name'  => $row['display_name'] ?? '',
                'avatar'        => $row['avatar_path'],
                'timezone'      => tzFromDb($row['timezone']),
                'theme'         => THEME_FROM_DB[$row['theme'] ?? 'system'] ?? 'Default',
                'calorie_goal'  => $row['daily_calorie_goal'],
                'workout_goal'  => $row['weekly_workout_goal'],
                'weight'        => $row['weight'],
                'animations'    => $row['animations_enabled'] === null ? true : (bool) $row['animations_enabled'],
            ]);

        case 'account':
            $name = trim($_POST['display_name'] ?? '');
            if (mb_strlen($name) > 50) respond(false, 'Display name is too long (max 50).');

            $tzRaw = $_POST['timezone'] ?? '';
            $tz = $tzRaw === '' ? 'UTC' : tzToDb($tzRaw);
            if ($tz === null) respond(false, 'Invalid time zone.');

            $pdo->beginTransaction();
            if ($name !== '') {
                $pdo->prepare('UPDATE users SET display_name = ? WHERE id = ?')->execute([$name, $userId]);
            }
            upsertSettings($pdo, $userId, ['timezone' => $tz]);
            touchUser($pdo, $userId);
            $pdo->commit();
            respond(true, 'Account saved.');

        case 'password':
            $pw  = $_POST['password'] ?? '';
            $pw2 = $_POST['confirm_password'] ?? '';
            if (strlen($pw) < 8)  respond(false, 'Password must be at least 8 characters.');
            if ($pw !== $pw2)     respond(false, 'Passwords do not match.');

            $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
                ->execute([password_hash($pw, PASSWORD_DEFAULT), $userId]);
            touchUser($pdo, $userId);
            session_regenerate_id(true);
            respond(true, 'Password changed.');

        case 'preferences':
            $num = function (string $key, bool $float = false) {
                $v = $_POST[$key] ?? '';
                if ($v === '') return null;
                if (!is_numeric($v)) respond(false, "Invalid value for $key.");
                return $float ? round((float) $v, 1) : (int) $v;
            };
            $weight  = $num('weight', true);
            $calorie = $num('calorie_goal');
            $workout = $num('workout_goal');

            if ($weight  !== null && ($weight <= 0 || $weight > 700)) respond(false, 'Weight is out of range.');
            if ($calorie !== null && ($calorie < 1 || $calorie > 20000)) respond(false, 'Calorie goal is out of range.');
            if ($workout !== null && ($workout < 0 || $workout > 50))    respond(false, 'Workout goal is out of range.');

            $theme = THEME_TO_DB[$_POST['dark_mode'] ?? 'Default'] ?? null;
            if ($theme === null) respond(false, 'Invalid theme.');

            upsertSettings($pdo, $userId, [
                'weight'              => $weight,
                'daily_calorie_goal'  => $calorie,
                'weekly_workout_goal' => $workout,
                'theme'               => $theme,
                'animations_enabled'  => isset($_POST['animations']) ? 1 : 0,
            ]);
            respond(true, 'Preferences saved.');

        case 'avatar':
            $f = $_FILES['fileToUpload'] ?? null;
            if (!$f || $f['error'] !== UPLOAD_ERR_OK) respond(false, 'Upload failed.');
            if ($f['size'] > 2 * 1024 * 1024)         respond(false, 'Image must be smaller than 2 MB.');

            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
            $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$mime] ?? null;
            if (!$ext) respond(false, 'Only JPG, PNG, WEBP or GIF allowed.');

            $dir = __DIR__ . '/uploads/avatars';
            if (!is_dir($dir)) mkdir($dir, 0755, true);

            foreach (glob("$dir/$userId.*") as $old) unlink($old);
            $file = "$userId.$ext";
            if (!move_uploaded_file($f['tmp_name'], "$dir/$file")) respond(false, 'Could not save image.');

            $path = "uploads/avatars/$file";
            $pdo->prepare('UPDATE users SET avatar_path = ? WHERE id = ?')->execute([$path, $userId]);
            touchUser($pdo, $userId);
            respond(true, 'Profile picture updated.', ['avatar' => $path . '?v=' . time()]);

        case 'logout':
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $p = session_get_cookie_params();
                setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
            }
            session_destroy();
            respond(true, 'Logged out.', ['redirect' => '../../index.php']); // adjust to your login page

        default:
            respond(false, 'Unknown action.', [], 400);
    }
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('Settings error: ' . $e->getMessage());
    respond(false, 'Something went wrong while saving.', [], 500);
}
