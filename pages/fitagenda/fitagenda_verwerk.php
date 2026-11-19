<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__, 2) . "/data/config.php";
require_once dirname(__DIR__, 2) . "/data/db_helper.php";

function reply($ok, $message = '', $data = [], $code = 200)
{
    http_response_code($code);
    echo json_encode(['ok' => $ok, 'message' => $message, 'data' => $data]);
    exit;
}

if (empty($_SESSION['loggedIn']) || empty($_SESSION['id'])) {
    reply(false, 'Log in om je trainingen op te slaan.', [], 401);
}

$userId = (int) $_SESSION['id'];
$categories = ['Bovenlichaam', 'Onderlichaam', 'Buikspieren', 'Cardio', 'Lenigheid', 'Overig'];

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['csrf'] ?? '') !== $_SESSION['csrf']) {
    reply(false, 'Sessie verlopen, herlaad de pagina.');
}

function text($value, $maxLength)
{
    return substr(trim((string) $value), 0, $maxLength);
}

function presetExercises()
{
    return [
        [
            'name' => 'Opdrukken',
            'category' => 'Bovenlichaam',
            'description' => 'Een oefening met je eigen lichaamsgewicht voor je borst, schouders en armen.',
            'sets' => 3,
            'target' => '12 herhalingen',
        ],
        [
            'name' => 'Kniebuigingen',
            'category' => 'Onderlichaam',
            'description' => 'Een eenvoudige krachtoefening voor je benen en billen.',
            'sets' => 3,
            'target' => '12 herhalingen',
        ],
        [
            'name' => 'Plank',
            'category' => 'Buikspieren',
            'description' => 'Houd deze houding vast om je romp- en buikspieren te trainen.',
            'sets' => 3,
            'target' => '45 sec.',
        ],
        [
            'name' => 'Uitstappen',
            'category' => 'Onderlichaam',
            'description' => 'Een oefening op één been voor je balans en beenkracht.',
            'sets' => 3,
            'target' => '12 herhalingen',
        ],
        [
            'name' => 'Roeien met dumbbells',
            'category' => 'Bovenlichaam',
            'description' => 'Een trekoefening om je rug en armen sterker te maken.',
            'sets' => 3,
            'target' => '10 herhalingen',
        ],
        [
            'name' => 'Spreidsprongen',
            'category' => 'Cardio',
            'description' => 'Een oefening voor je hele lichaam die je hartslag verhoogt.',
            'sets' => 3,
            'target' => '30 sec.',
        ],
    ];
}

function ensurePresetExercises(PDO $conn, int $userId)
{
    $conn->exec("CREATE TABLE IF NOT EXISTS exercise_presets
                 (
                     user_id   INTEGER PRIMARY KEY REFERENCES users ON DELETE CASCADE,
                     seeded_at TEXT DEFAULT (datetime('now')) NOT NULL
                 )");

    $stmt = $conn->prepare("SELECT 1 FROM exercise_presets WHERE user_id = ?");
    $stmt->execute([$userId]);

    if ($stmt->fetchColumn()) {
        return;
    }

    $insert = $conn->prepare("INSERT OR IGNORE INTO exercises
                              (user_id, name, category, description, default_sets, default_target)
                              VALUES (?, ?, ?, ?, ?, ?)");

    foreach (presetExercises() as $preset) {
        $insert->execute([
            $userId,
            $preset['name'],
            $preset['category'],
            $preset['description'],
            $preset['sets'],
            $preset['target'],
        ]);
    }

    $conn->prepare("INSERT OR IGNORE INTO exercise_presets (user_id) VALUES (?)")->execute([$userId]);
}

function validDate($value)
{
    if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
        return false;
    }

    $date = DateTime::createFromFormat('Y-m-d', $value);

    return $date && $date->format('Y-m-d') === $value;
}

function validTime($value)
{
    return is_string($value) && preg_match('/^([01]\d|2[0-3]):[0-5]\d$/D', $value) === 1;
}

function validSets($value)
{
    $sets = filter_var($value, FILTER_VALIDATE_INT);

    return ($sets === false || $sets < 1 || $sets > 100) ? null : $sets;
}

function parseWeekdays($value)
{
    $parts = array_filter(array_map('trim', explode(',', (string) $value)), static function ($part) {
        return $part !== '';
    });

    $days = [];

    foreach ($parts as $part) {
        if (!preg_match('/^[1-7]$/D', $part)) {
            return null;
        }
        $days[(int) $part] = (int) $part;
    }

    if ($days === []) {
        return null;
    }

    sort($days);

    return implode(',', $days);
}

function weekdayLabels($weekdays)
{
    $names = [1 => 'ma', 2 => 'di', 3 => 'wo', 4 => 'do', 5 => 'vr', 6 => 'za', 7 => 'zo'];
    $days = array_map('intval', explode(',', $weekdays));

    if ($days === [1, 2, 3, 4, 5]) {
        return 'Elke werkdag';
    }
    if (count($days) === 7) {
        return 'Elke dag';
    }
    if (count($days) === 1) {
        return 'Elke ' . $names[$days[0]];
    }

    return 'Elke ' . implode(', ', array_map(static function ($day) use ($names) {
        return $names[$day];
    }, $days));
}

function exerciseRow(array $row)
{
    return [
        'id' => (int) $row['id'],
        'name' => $row['name'],
        'category' => $row['category'],
        'description' => $row['description'] ?? '',
        'sets' => (int) $row['default_sets'],
        'target' => $row['default_target'],
    ];
}

function eventRow(array $row)
{
    return [
        'id' => (int) $row['id'],
        'title' => $row['title'],
        'date' => substr($row['starts_at'], 0, 10),
        'time' => substr($row['starts_at'], 11, 5),
        'starts_at' => $row['starts_at'],
        'sets' => $row['sets'] === null ? null : (int) $row['sets'],
        'target' => $row['target'],
        'status' => $row['status'] ?? 'planned',
    ];
}

function reminderRow(array $row)
{
    return [
        'id' => (int) $row['id'],
        'title' => $row['title'],
        'time' => $row['reminder_time'],
        'weekdays' => $row['weekdays'],
        'schedule' => weekdayLabels($row['weekdays']),
        'active' => (int) $row['is_active'] === 1,
    ];
}

function fetchExercises(PDO $conn, int $userId)
{
    $stmt = $conn->prepare("SELECT id, name, category, description, default_sets, default_target
                            FROM exercises
                            WHERE user_id = ?
                            ORDER BY name COLLATE NOCASE");
    $stmt->execute([$userId]);

    return array_map('exerciseRow', $stmt->fetchAll(PDO::FETCH_ASSOC));
}

function fetchEvents(PDO $conn, int $userId, string $from, string $to, int $limit)
{
    $stmt = $conn->prepare("SELECT id, title, starts_at, sets, target, status
                            FROM agenda_events
                            WHERE user_id = ?
                              AND event_type = 'workout'
                              AND starts_at >= ?
                              AND starts_at < ?
                            ORDER BY starts_at
                            LIMIT ?");
    $stmt->bindValue(1, $userId, PDO::PARAM_INT);
    $stmt->bindValue(2, $from);
    $stmt->bindValue(3, $to);
    $stmt->bindValue(4, $limit, PDO::PARAM_INT);
    $stmt->execute();

    return array_map('eventRow', $stmt->fetchAll(PDO::FETCH_ASSOC));
}

function fetchReminders(PDO $conn, int $userId)
{
    $stmt = $conn->prepare("SELECT id, title, reminder_time, weekdays, is_active
                            FROM reminders
                            WHERE user_id = ?
                            ORDER BY reminder_time, title COLLATE NOCASE");
    $stmt->execute([$userId]);

    return array_map('reminderRow', $stmt->fetchAll(PDO::FETCH_ASSOC));
}

function fetchStats(PDO $conn, int $userId)
{
    $stmt = $conn->prepare("SELECT
                                COUNT(*) AS total,
                                COALESCE(SUM(status = 'completed'), 0) AS completed
                            FROM agenda_events
                            WHERE user_id = ?
                              AND event_type = 'workout'
                              AND starts_at >= ?
                              AND starts_at < ?");
    $stmt->execute([$userId, date('Y-m-d 00:00:00'), date('Y-m-d 00:00:00', strtotime('tomorrow'))]);
    $today = $stmt->fetch(PDO::FETCH_ASSOC) ?: ['total' => 0, 'completed' => 0];

    $stmt = $conn->prepare("SELECT COALESCE(SUM(calories), 0) FROM food_entries
                            WHERE user_id = ? AND entry_date = ?");
    $stmt->execute([$userId, date('Y-m-d')]);
    $calories = (int) round((float) $stmt->fetchColumn());

    $now = new DateTime('now');
    $nextReminder = null;

    foreach (fetchReminders($conn, $userId) as $reminder) {
        if (!$reminder['active']) {
            continue;
        }

        $days = array_map('intval', explode(',', $reminder['weekdays']));
        [$hour, $minute] = array_map('intval', explode(':', $reminder['time']));

        for ($offset = 0; $offset <= 7; $offset++) {
            $candidate = (clone $now)->modify('+' . $offset . ' day');
            $candidate->setTime($hour, $minute, 0);

            if (!in_array((int) $candidate->format('N'), $days, true) || $candidate <= $now) {
                continue;
            }

            if ($nextReminder === null || $candidate < $nextReminder) {
                $nextReminder = $candidate;
            }

            break;
        }
    }

    $stmt = $conn->prepare("SELECT DISTINCT substr(starts_at, 1, 10) AS day
                            FROM agenda_events
                            WHERE user_id = ?
                              AND event_type = 'workout'
                              AND status = 'completed'
                            ORDER BY day DESC
                            LIMIT 90");
    $stmt->execute([$userId]);
    $completedDays = array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'day');

    $streak = 0;
    $cursor = new DateTime('today');

    if (!in_array($cursor->format('Y-m-d'), $completedDays, true)) {
        $cursor->modify('-1 day');
    }

    while (in_array($cursor->format('Y-m-d'), $completedDays, true)) {
        $streak++;
        $cursor->modify('-1 day');
    }

    return [
        'today_total' => (int) $today['total'],
        'today_completed' => (int) $today['completed'],
        'calories' => $calories,
        'next_reminder' => $nextReminder === null ? null : $nextReminder->format('Y-m-d H:i'),
        'streak' => $streak,
    ];
}

switch ($action) {

    case 'list':
        ensurePresetExercises($conn, $userId);

        reply(true, '', [
            'csrf' => $_SESSION['csrf'],
            'exercises' => fetchExercises($conn, $userId),
            'events' => fetchEvents(
                $conn,
                $userId,
                date('Y-m-d 00:00:00'),
                date('Y-m-d 00:00:00', strtotime('+60 days')),
                20
            ),
            'reminders' => fetchReminders($conn, $userId),
            'stats' => fetchStats($conn, $userId),
        ]);

    case 'calendar':
        $from = $_GET['from'] ?? '';
        $to = $_GET['to'] ?? '';

        if (!validDate($from) || !validDate($to)) {
            reply(false, 'Ongeldige periode.');
        }

        reply(true, '', [
            'events' => fetchEvents($conn, $userId, $from . ' 00:00:00', $to . ' 00:00:00', 300),
        ]);

    case 'exercise':
        $name = text($_POST['name'] ?? '', 100);
        $category = $_POST['category'] ?? 'Overig';
        $description = text($_POST['description'] ?? '', 300);
        $sets = validSets($_POST['sets'] ?? null);
        $target = text($_POST['target'] ?? '', 40);

        if ($name === '') {
            reply(false, 'Vul een naam voor de oefening in.');
        }
        if (!in_array($category, $categories, true)) {
            $category = 'Overig';
        }
        if ($sets === null) {
            reply(false, 'Sets moet tussen 1 en 100 liggen.');
        }
        if ($target === '') {
            reply(false, 'Vul het aantal herhalingen of de duur in.');
        }

        try {
            $stmt = $conn->prepare("INSERT INTO exercises
                                    (user_id, name, category, description, default_sets, default_target)
                                    VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $userId,
                $name,
                $category,
                $description === '' ? null : $description,
                $sets,
                $target,
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                reply(false, 'Er bestaat al een oefening met deze naam.');
            }
            error_log($e->getMessage());
            reply(false, 'Opslaan van de oefening is mislukt.');
        }

        reply(true, $name . ' is opgeslagen.', [
            'exercise' => exerciseRow([
                'id' => $conn->lastInsertId(),
                'name' => $name,
                'category' => $category,
                'description' => $description,
                'default_sets' => $sets,
                'default_target' => $target,
            ]),
        ]);

    case 'exercise-restore-presets':
        try {
            $conn->prepare("DELETE FROM exercise_presets WHERE user_id = ?")->execute([$userId]);
            ensurePresetExercises($conn, $userId);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            reply(false, 'Herstellen van de standaardoefeningen is mislukt.');
        }

        reply(true, 'De standaardoefeningen staan weer in je bibliotheek.', [
            'exercises' => fetchExercises($conn, $userId),
        ]);

    case 'exercise-delete':
        $id = (int) ($_POST['id'] ?? 0);

        try {
            $stmt = $conn->prepare("DELETE FROM exercises WHERE id = ? AND user_id = ?");
            $stmt->execute([$id, $userId]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            reply(false, 'Verwijderen van de oefening is mislukt.');
        }

        if ($stmt->rowCount() === 0) {
            reply(false, 'Deze oefening bestaat niet meer.');
        }

        reply(true, 'Oefening is verwijderd.');

    case 'plan':
        $title = text($_POST['title'] ?? '', 200);
        $date = $_POST['date'] ?? '';
        $time = $_POST['time'] ?? '';
        $sets = validSets($_POST['sets'] ?? null);
        $target = text($_POST['target'] ?? '', 40);

        if ($title === '') {
            reply(false, 'Kies een oefening.');
        }
        if (!validDate($date)) {
            reply(false, 'Kies een geldige datum.');
        }
        if ($time === '') {
            $time = '00:00';
        }
        if (!validTime($time)) {
            reply(false, 'Kies een geldige tijd.');
        }
        if ($sets === null) {
            reply(false, 'Sets moet tussen 1 en 100 liggen.');
        }
        if ($target === '') {
            reply(false, 'Vul het aantal herhalingen of de duur in.');
        }

        try {
            $stmt = $conn->prepare("INSERT INTO agenda_events
                                    (user_id, title, event_type, starts_at, sets, target)
                                    VALUES (?, ?, 'workout', ?, ?, ?)");
            $stmt->execute([$userId, $title, $date . ' ' . $time . ':00', $sets, $target]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            reply(false, 'Opslaan van de planning is mislukt.');
        }

        reply(true, $title . ' is ingepland.', [
            'event' => eventRow([
                'id' => $conn->lastInsertId(),
                'title' => $title,
                'starts_at' => $date . ' ' . $time . ':00',
                'sets' => $sets,
                'target' => $target,
                'status' => 'planned',
            ]),
        ]);

    case 'event-update':
        $id = (int) ($_POST['id'] ?? 0);
        $title = text($_POST['title'] ?? '', 200);
        $date = $_POST['date'] ?? '';
        $time = $_POST['time'] ?? '';
        $sets = validSets($_POST['sets'] ?? null);
        $target = text($_POST['target'] ?? '', 40);

        if ($title === '') {
            reply(false, 'Kies een oefening.');
        }
        if (!validDate($date)) {
            reply(false, 'Kies een geldige datum.');
        }
        if (!validTime($time)) {
            reply(false, 'Kies een geldige tijd.');
        }
        if ($sets === null) {
            reply(false, 'Sets moet tussen 1 en 100 liggen.');
        }
        if ($target === '') {
            reply(false, 'Vul het aantal herhalingen of de duur in.');
        }

        try {
            $stmt = $conn->prepare("UPDATE agenda_events
                                    SET title = ?, starts_at = ?, sets = ?, target = ?, updated_at = ?
                                    WHERE id = ? AND user_id = ? AND event_type = 'workout'");
            $stmt->execute([
                $title,
                $date . ' ' . $time . ':00',
                $sets,
                $target,
                gmdate('Y-m-d H:i:s'),
                $id,
                $userId,
            ]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            reply(false, 'Bijwerken van de training is mislukt.');
        }

        if ($stmt->rowCount() === 0) {
            reply(false, 'Deze training bestaat niet meer.');
        }

        reply(true, 'Training is bijgewerkt.');

    case 'event-status':
        $id = (int) ($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? '';

        if (!in_array($status, ['planned', 'completed'], true)) {
            reply(false, 'Onbekende status.');
        }

        try {
            $stmt = $conn->prepare("UPDATE agenda_events
                                    SET status = ?, updated_at = ?
                                    WHERE id = ? AND user_id = ? AND event_type = 'workout'");
            $stmt->execute([$status, gmdate('Y-m-d H:i:s'), $id, $userId]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            reply(false, 'Bijwerken van de training is mislukt.');
        }

        if ($stmt->rowCount() === 0) {
            reply(false, 'Deze training bestaat niet meer.');
        }

        reply(true, $status === 'completed' ? 'Training is afgerond.' : 'Training staat weer op gepland.');

    case 'event-delete':
        $id = (int) ($_POST['id'] ?? 0);

        try {
            $stmt = $conn->prepare("DELETE FROM agenda_events
                                    WHERE id = ? AND user_id = ? AND event_type = 'workout'");
            $stmt->execute([$id, $userId]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            reply(false, 'Verwijderen van de training is mislukt.');
        }

        if ($stmt->rowCount() === 0) {
            reply(false, 'Deze training bestaat niet meer.');
        }

        reply(true, 'Training is verwijderd.');

    case 'reminder':
        $title = text($_POST['title'] ?? '', 100);
        $time = $_POST['time'] ?? '';
        $weekdays = parseWeekdays($_POST['weekdays'] ?? '');

        if ($title === '') {
            reply(false, 'Vul een naam voor de herinnering in.');
        }
        if (!validTime($time)) {
            reply(false, 'Kies een geldige tijd.');
        }
        if ($weekdays === null) {
            reply(false, 'Kies minstens één dag.');
        }

        try {
            $stmt = $conn->prepare("INSERT INTO reminders (user_id, title, reminder_time, weekdays)
                                    VALUES (?, ?, ?, ?)");
            $stmt->execute([$userId, $title, $time, $weekdays]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            reply(false, 'Opslaan van de herinnering is mislukt.');
        }

        reply(true, $title . ' is toegevoegd.', [
            'reminder' => reminderRow([
                'id' => $conn->lastInsertId(),
                'title' => $title,
                'reminder_time' => $time,
                'weekdays' => $weekdays,
                'is_active' => 1,
            ]),
        ]);

    case 'reminder-toggle':
        $id = (int) ($_POST['id'] ?? 0);

        try {
            $stmt = $conn->prepare("UPDATE reminders
                                    SET is_active = CASE is_active WHEN 1 THEN 0 ELSE 1 END
                                    WHERE id = ? AND user_id = ?");
            $stmt->execute([$id, $userId]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            reply(false, 'Bijwerken van de herinnering is mislukt.');
        }

        if ($stmt->rowCount() === 0) {
            reply(false, 'Deze herinnering bestaat niet meer.');
        }

        reply(true, 'Herinnering is bijgewerkt.');

    case 'reminder-delete':
        $id = (int) ($_POST['id'] ?? 0);

        try {
            $stmt = $conn->prepare("DELETE FROM reminders WHERE id = ? AND user_id = ?");
            $stmt->execute([$id, $userId]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            reply(false, 'Verwijderen van de herinnering is mislukt.');
        }

        if ($stmt->rowCount() === 0) {
            reply(false, 'Deze herinnering bestaat niet meer.');
        }

        reply(true, 'Herinnering is verwijderd.');

    default:
        reply(false, 'Onbekende actie.');
}
