<?php
session_start();
header('Content-Type: application/json');

require_once dirname(__DIR__, 2) . "/data/config.php";
require_once dirname(__DIR__, 2) . "/data/db_helper.php";

function reply($ok, $message = '', $data = [], $code = 200)
{
    http_response_code($code);
    echo json_encode(['ok' => $ok, 'message' => $message, 'data' => $data]);
    exit;
}

// Same check as login
if (empty($_SESSION['loggedIn']) || empty($_SESSION['id'])) {
    reply(false, 'Not logged in.', [], 401);
}

$userId = (int) $_SESSION['id'];

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['csrf'] ?? '') !== $_SESSION['csrf']) {
    reply(false, 'Session expired, reload the page.');
}

// Make sure a settings row exists
$conn->prepare("INSERT OR IGNORE INTO user_settings (user_id) VALUES (?)")->execute([$userId]);

$avatarDir = dirname(__DIR__, 2) . "/media/avatars/";

function avatarUrl($userId, $dir)
{
    foreach (['jpg', 'png', 'gif', 'webp'] as $ext) {
        $file = $dir . $userId . "." . $ext;
        if (file_exists($file)) {
            return "../../media/avatars/$userId.$ext?v=" . filemtime($file);
        }
    }
    return null;
}

function numberOrNull($value)
{
    return ($value === '' || $value === null) ? null : $value;
}

switch ($action) {

    case 'load':
        $stmt = $conn->prepare("SELECT u.display_name, s.*
                                FROM users u
                                LEFT JOIN user_settings s ON s.user_id = u.id
                                WHERE u.id = ?");
        $stmt->execute([$userId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        reply(true, '', [
            'csrf'         => $_SESSION['csrf'],
            'display_name' => $row['display_name'],
            'timezone'     => $row['timezone'],
            'weight'       => $row['weight'],
            'calorie_goal' => $row['daily_calorie_goal'],
            'workout_goal' => $row['weekly_workout_goal'],
            'theme'        => $row['theme'] ?: 'system',
            'animations'   => (bool) $row['animations_enabled'],
            'rainbow'      => (bool) $row['rainbow_buttons_enabled'],
            'avatar'       => avatarUrl($userId, $avatarDir),
        ]);

    case 'account':
        $name = trim($_POST['display_name'] ?? '');
        $timezone = $_POST['timezone'] ?? '';

        if ($name === '' || strlen($name) > 50) {
            reply(false, 'Display name must be 1–50 characters.');
        }
        if ($timezone === '') {
            $timezone = 'UTC';
        }

        $conn->prepare("UPDATE users SET display_name = ?, updated_at = ? WHERE id = ?")
            ->execute([$name, gmdate('Y-m-d H:i:s'), $userId]);
        $conn->prepare("UPDATE user_settings SET timezone = ? WHERE user_id = ?")
            ->execute([$timezone, $userId]);

        $_SESSION['display_name'] = $name;
        reply(true, 'Account saved.');

    case 'password':
        $pw = $_POST['password'] ?? '';
        $pw2 = $_POST['confirm_password'] ?? '';

        if (strlen($pw) < 8) {
            reply(false, 'Password must be at least 8 characters.');
        }
        if ($pw !== $pw2) {
            reply(false, 'Passwords do not match.');
        }

        $conn->prepare("UPDATE users SET password_hash = ?, updated_at = ? WHERE id = ?")
            ->execute([password_hash($pw, PASSWORD_DEFAULT), gmdate('Y-m-d H:i:s'), $userId]);

        reply(true, 'Password changed.');

    case 'preferences':
        $theme = $_POST['dark_mode'] ?? 'system';
        if (!in_array($theme, ['system', 'light', 'dark'])) {
            $theme = 'system';
        }

        $conn->prepare("UPDATE user_settings
                        SET weight = ?, daily_calorie_goal = ?, weekly_workout_goal = ?,
                            theme = ?, animations_enabled = ?, rainbow_buttons_enabled = ?
                        WHERE user_id = ?")
            ->execute([
                numberOrNull($_POST['weight'] ?? ''),
                numberOrNull($_POST['calorie_goal'] ?? ''),
                numberOrNull($_POST['workout_goal'] ?? ''),
                $theme,
                isset($_POST['animations']) ? 1 : 0,
                isset($_POST['rainbow_buttons']) ? 1 : 0,
                $userId,
            ]);

        reply(true, 'Preferences saved.');

    case 'avatar':
        $file = $_FILES['fileToUpload'] ?? null;

        if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
            reply(false, 'Upload failed.');
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            reply(false, 'Image must be smaller than 2 MB.');
        }

        $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif', IMAGETYPE_WEBP => 'webp'];
        $info = @getimagesize($file['tmp_name']);

        if (!$info || !isset($types[$info[2]])) {
            reply(false, 'Only JPG, PNG, GIF or WEBP images.');
        }

        if (!is_dir($avatarDir)) {
            mkdir($avatarDir, 0775, true);
        }
        foreach (glob($avatarDir . $userId . ".*") as $old) {
            unlink($old);
        }

        move_uploaded_file($file['tmp_name'], $avatarDir . $userId . "." . $types[$info[2]]);
        reply(true, 'Profile picture updated.', ['avatar' => avatarUrl($userId, $avatarDir)]);

    case 'logout':
        $_SESSION = [];
        session_destroy();
        reply(true, 'Logged out.', ['redirect' => '../signInPage/signInPage.php']);

    default:
        reply(false, 'Unknown action.');
}
