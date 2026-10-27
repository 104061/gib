<?php
session_start();

require_once "../../data/config.php";
require_once "../../data/db_helper.php";

if (empty($_SESSION['id']) && !empty($_SESSION['email'])) {
    $_SESSION['id'] = GetUserIDAfterLogin($_SESSION['email']);
}

if (empty($_SESSION['id'])) {
    header("Location: ../signInPage/signInPage.php");
    exit;
}

$userId = (int)$_SESSION['id'];

function TrackcalValidDate($value)
{
    if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        return date('Y-m-d');
    }

    $date = DateTime::createFromFormat('Y-m-d', $value);

    return $date && $date->format('Y-m-d') === $value ? $value : date('Y-m-d');
}

$selectedDate = TrackcalValidDate($_GET['date'] ?? null);
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $postDate = TrackcalValidDate($_POST['date'] ?? null);

    if ($action === 'add') {
        $mealType = $_POST['meal_type'] ?? 'snack';
        $mealTypes = ['breakfast', 'lunch', 'dinner', 'snack'];

        if (!in_array($mealType, $mealTypes, true)) {
            $mealType = 'snack';
        }

        $foodName = trim($_POST['food_name'] ?? '');
        $servingDescription = trim($_POST['serving_description'] ?? '');
        $calories = (float)($_POST['calories'] ?? 0);
        $optionalNumber = static function ($value) {
            if ($value === null || $value === '') {
                return null;
            }

            $number = (float)$value;

            return $number >= 0 ? $number : null;
        };

        if ($foodName !== '' && strlen($foodName) <= 200 && $calories >= 0) {
            AddFoodEntry(
                $userId,
                $postDate,
                $mealType,
                $foodName,
                $servingDescription,
                $calories,
                $optionalNumber($_POST['protein_g'] ?? null),
                $optionalNumber($_POST['carbs_g'] ?? null),
                $optionalNumber($_POST['fat_g'] ?? null)
            );
            $message = $foodName . ' toegevoegd aan je dagboek.';
        } else {
            $message = 'Vul een naam en een geldig aantal calorieën in.';
        }
    } elseif ($action === 'delete') {
        DeleteFoodEntry($userId, (int)($_POST['entry_id'] ?? 0));
        $message = 'Voedingsinvoer verwijderd.';
    } elseif ($action === 'goal') {
        $goal = (int)($_POST['goal'] ?? 0);

        if ($goal >= 500 && $goal <= 10000) {
            SetDailyCalorieGoal($userId, $goal);
            $message = 'Dagelijks caloriedoel bijgewerkt.';
        } else {
            $message = 'Kies een dagelijks doel tussen 500 en 10.000 calorieën.';
        }
    }

    header("Location: caltracker.php?date=" . urlencode($postDate) . "&message=" . urlencode($message));
    exit;
}

if (isset($_GET['message'])) {
    $message = (string)$_GET['message'];
}

$goal = GetDailyCalorieGoal($userId);

$entries = array_map(static function ($row) {
    return [
        'id' => (int)$row['id'],
        'meal' => $row['meal_type'],
        'name' => $row['food_name'],
        'serving' => $row['serving_description'] ?? '',
        'calories' => (float)$row['calories'],
        'protein' => $row['protein_g'] === null ? 0 : (float)$row['protein_g'],
        'carbs' => $row['carbs_g'] === null ? 0 : (float)$row['carbs_g'],
        'fat' => $row['fat_g'] === null ? 0 : (float)$row['fat_g']
    ];
}, GetFoodEntries($userId, $selectedDate));

$weekStart = date('Y-m-d', strtotime('monday this week'));
$weekEnd = date('Y-m-d', strtotime('sunday this week'));
$weeklyTotals = GetWeeklyCalorieTotals($userId, $weekStart, $weekEnd);

$trackcalData = [
    'selectedDate' => $selectedDate,
    'today' => date('Y-m-d'),
    'goal' => $goal,
    'entries' => $entries,
    'weeklyTotals' => (object)$weeklyTotals
];

include "caltracker_view.php";