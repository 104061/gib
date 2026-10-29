
<?php


function SignUp($email, $password, $displayName, $voorNaam, $achternaam)
{
    global $conn;

    try {
        $query = "SELECT id FROM users WHERE email = :email";
        $stmt = $conn->prepare($query);
        $stmt->execute(['email' => $email]);

        if ($stmt->fetch()) {
         return false;
            exit;
        }



        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $date = date('Y-m-d H:i:s');

        $query = "INSERT INTO users
            (email, display_name, password_hash, created_at, updated_at)
            VALUES
            (:email, :display_name, :password_hash, :created_at, :updated_at)";

        $stmt = $conn->prepare($query);

        $result = $stmt->execute([
            'email' => $email,
            'display_name' => $displayName,
            'password_hash' => $password_hash,
            'created_at' => $date,
            'updated_at' => $date
        ]);

        echo "DEBUG: Insert result: " . ($result ? "success" : "failed");
        return true;
        exit;

    } catch (PDOException $e) {
        die("DATABASE ERROR: " . $e->getMessage());
        return false;
    }
}


function Login($email, $password)
{
    global $conn;

    try {
        $query = "SELECT password_hash FROM users WHERE email = :email";
        $stmt = $conn->prepare($query);
        $stmt->execute(['email' => $email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        return password_verify($password, $user['password_hash']);

    } catch (PDOException $e) {
        error_log($e->getMessage());
        return false;
    }
}


function LogOut(){
    session_start();
    session_destroy();


}


function AddFriend($user1, $user2)
{
    global $conn;

    try {
        $query = "INSERT INTO friends (user1ID, user2ID)
                  VALUES (:user1, :user2)";

        $stmt = $conn->prepare($query);

        return $stmt->execute([
            'user1' => $user1,
            'user2' => $user2
        ]);

    } catch (PDOException $e) {
        error_log($e->getMessage());
        return false;
    }
}


function GetAllUserFriends($user)
{
    global $conn;

    $query = "SELECT *
              FROM friends
              WHERE user1ID = :user1 OR user2ID = :user2";

    $stmt = $conn->prepare($query);
    $stmt->execute([
        'user1' => $user,
        'user2' => $user
    ]);

    $friends = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $friendIDs = [];

    foreach ($friends as $friend) {
        if ($friend['user1ID'] == $user) {
            $friendIDs[] = $friend['user2ID'];
        } else {
            $friendIDs[] = $friend['user1ID'];
        }
    }

    $friendUsers = [];

    foreach ($friendIDs as $friendID) {
        $friendUsers[] = GetUser($friendID);
    }

    return $friendUsers;
}


function CheckForFriendRequist() {}
function AddFriendRequist() {}
function AcceptFriendRequest() {}
function RemoveFriend() {}
function SetMaxDailyCaloriesAmount() {}
function GetMaxDailyCaloriesAmount() {}

function SendEmail($userID)
{
    global $conn;

    $query = "SELECT email FROM users WHERE id = :userID";
    $stmt = $conn->prepare($query);
    $stmt->execute(['userID' => $userID]);


    $email = $stmt->fetchColumn();

    if (!$email) {
        error_log("SendEmail: No email found for user ID " . $userID);
        return false;
    }

    $subject = "one time verification mail";
    $message = "Hello! This is a one time verification email." . CreateOneTimeVerificationCode($_SESSION['id']) . " please be sure to tye it in corectly. if not we will be happy to send you a new verification mail.     has there been some kind of mistake? contact us via our contact page on our website! no login needed.";

    $headers = [
        'From' => 'Your App <no-reply@yourdomain.com>',
        'Reply-To' => 'adamIsCool@coolguys.com',
        'Content-Type' => 'text/plain; charset=UTF-8'
    ];

    $sent = mail($email, $subject, $message, $headers);

    if (!$sent) {
        error_log("SendEmail: PHP mail() failed for " . $email);
        return false;
    }

    return true;
}



function GetTodayCaloriesAmount()
{
    // Implement your calorie tracking query here.
}


function GetUserIDAfterLogin($email = null)
{
    global $conn;

    if ($email === null) {
        $email = $_SESSION['email'] ?? null;
    }

    if ($email === null) {
        return false;
    }

    $query = "SELECT id FROM users WHERE email = :email";
    $stmt = $conn->prepare($query);
    $stmt->execute(['email' => $email]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result ? $result['id'] : false;
}


function GetUser($id)
{
    global $conn;

    $query = "SELECT * FROM users WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->execute(['id' => $id]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}


function GetFoodEntries($userId, $entryDate)
{
    global $conn;

    $query = "SELECT id, meal_type, food_name, serving_description,
                     calories, protein_g, carbs_g, fat_g
              FROM food_entries
              WHERE user_id = :user_id AND entry_date = :entry_date
              ORDER BY id";

    $stmt = $conn->prepare($query);
    $stmt->execute([
        'user_id' => $userId,
        'entry_date' => $entryDate
    ]);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function AddFoodEntry($userId, $entryDate, $mealType, $foodName, $servingDescription,
                      $calories, $proteinG, $carbsG, $fatG)
{
    global $conn;

    $query = "INSERT INTO food_entries
              (user_id, entry_date, meal_type, food_name, serving_description,
               calories, protein_g, carbs_g, fat_g)
              VALUES
              (:user_id, :entry_date, :meal_type, :food_name, :serving_description,
               :calories, :protein_g, :carbs_g, :fat_g)";

    $stmt = $conn->prepare($query);

    $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
    $stmt->bindValue(':entry_date', $entryDate, PDO::PARAM_STR);
    $stmt->bindValue(':meal_type', $mealType, PDO::PARAM_STR);
    $stmt->bindValue(':food_name', $foodName, PDO::PARAM_STR);
    $stmt->bindValue(
        ':serving_description',
        $servingDescription === '' ? null : $servingDescription,
        $servingDescription === '' ? PDO::PARAM_NULL : PDO::PARAM_STR
    );
    $stmt->bindValue(':calories', $calories, PDO::PARAM_STR);

    foreach ([':protein_g' => $proteinG, ':carbs_g' => $carbsG, ':fat_g' => $fatG] as $param => $value) {
        $stmt->bindValue($param, $value, $value === null ? PDO::PARAM_NULL : PDO::PARAM_STR);
    }

    return $stmt->execute();
}


function DeleteFoodEntry($userId, $entryId)
{
    global $conn;

    $query = "DELETE FROM food_entries WHERE id = :id AND user_id = :user_id";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        'id' => $entryId,
        'user_id' => $userId
    ]);

    return $stmt->rowCount() > 0;
}


function GetDailyCalorieGoal($userId)
{
    global $conn;

    $query = "SELECT daily_calorie_goal FROM user_settings WHERE user_id = :user_id";
    $stmt = $conn->prepare($query);
    $stmt->execute(['user_id' => $userId]);

    $goal = $stmt->fetchColumn();

    return $goal === false || $goal === null ? 2000 : (int)$goal;
}


function SetDailyCalorieGoal($userId, $goal)
{
    global $conn;

    $query = "INSERT INTO user_settings (user_id, daily_calorie_goal)
              VALUES (:user_id, :goal)
              ON CONFLICT(user_id) DO UPDATE
              SET daily_calorie_goal = excluded.daily_calorie_goal";

    $stmt = $conn->prepare($query);

    return $stmt->execute([
        'user_id' => $userId,
        'goal' => $goal
    ]);
}

function CheckOneTimeVerificationCode($userId, $verificationCode): bool   {

    global $conn;
    $query = "SELECT * FROM user_settings WHERE user_id = :user_id AND verification_code = :verification_code";
    $stmt = $conn->prepare($query);
    $stmt->execute(['user_id' => $userId, 'verification_code' => $verificationCode]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
   return $result !== false;
}



function CreateOneTimeVerificationCode($userId)
{
    global $conn;

    $verificationCode = (string) random_int(1000, 9999);
    $verificationCodeHash = password_hash(
        $verificationCode,
        PASSWORD_DEFAULT
    );

    $query = "INSERT INTO email_verification_tokens
              (user_id, token_hash)
              VALUES (:user_id, :token_hash)";

    $stmt = $conn->prepare($query);
    $stmt->execute([
        'user_id' => $userId,
        'token_hash' => $verificationCodeHash
    ]);

    return $verificationCode;
}


function GetWeeklyCalorieTotals($userId, $startDate, $endDate)
{
    global $conn;

    $query = "SELECT entry_date, SUM(calories) AS total_calories
              FROM food_entries
              WHERE user_id = :user_id
                AND entry_date BETWEEN :start_date AND :end_date
              GROUP BY entry_date";

    $stmt = $conn->prepare($query);
    $stmt->execute([
        'user_id' => $userId,
        'start_date' => $startDate,
        'end_date' => $endDate
    ]);

    $totals = [];

    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $totals[$row['entry_date']] = (float)$row['total_calories'];
    }

    return $totals;
}
