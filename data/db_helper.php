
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
        }



        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        $now = gmdate('Y-m-d H:i:s');

        $query = "INSERT INTO users
            (email, display_name, first_name, last_name, password_hash, created_at, updated_at)
            VALUES
            (:email, :display_name, :first_name, :last_name, :password_hash, :created_at, :updated_at)";

        $stmt = $conn->prepare($query);

        $result = $stmt->execute([
            'email' => $email,
            'display_name' => $displayName,
            'first_name' => $voorNaam,
            'last_name' => $achternaam,
            'password_hash' => $password_hash,
            'created_at' => $now,
            'updated_at' => $now
        ]);

        return $result;

    } catch (PDOException $e) {
        error_log($e->getMessage());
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

    $verificationCode = CreateOneTimeVerificationCode($userID);
    if ($verificationCode === false) {
        return false;
    }

    $subject = "one time verification mail";
    $message = "Your email verification code is: " . $verificationCode . "\n\n"
        . "This code expires in 5 minutes. If you did not request it, you can ignore this email.";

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


function SendContactEmail($voornaam, $tussenVoegsel, $achternaam, $email, $telefoonNummer, $bericht) {
    // global $conn; // Niet nodig als je geen database gebruikt in deze functie

    $subject = "Contact mail";

    // Voeg spaties toe tussen de naamdelen voor een nette opmaak
    $volledigeNaam = trim($voornaam . ' ' . $tussenVoegsel . ' ' . $achternaam);

    // Gebruik dubbele aanhalingstekens voor \n, anders worden het letters in plaats van regeleinden
    $message = "Naam: " . $volledigeNaam . "\n" .
        "Email: " . $email . "\n" .
        "Telefoon: " . $telefoonNummer . "\n\n" .
        "Bericht:\n" . $bericht . "\n";

    // Zorg dat de array-syntax en aanhalingstekens kloppen
    $headers = [
        "From"         => "Your App <" . $email . ">",
        "Reply-To"     => "adamIsCool@coolguys.com",
        "Content-Type" => "text/plain; charset=UTF-8"
    ];

    $emailToSendTo = "103989@glr.nl";

    // De mail() functie accepteert headers als string of vanaf PHP 7.2 als array
    $sent = mail($emailToSendTo, $subject, $message, $headers);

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

function CheckOneTimeVerificationCode($userId, $verificationCode): bool
{
    global $conn;

    if (!is_string($verificationCode) || !preg_match('/^\d{6}$/D', $verificationCode)) {
        return false;
    }

    try {
        $now = gmdate('Y-m-d H:i:s');
        $query = "SELECT id, token_hash
                  FROM email_verification_tokens
                  WHERE user_id = :user_id
                    AND used_at IS NULL
                    AND expires_at > :now
                  ORDER BY created_at DESC";
        $stmt = $conn->prepare($query);
        $stmt->execute([
            'user_id' => $userId,
            'now' => $now
        ]);

        $matchingToken = null;
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $token) {
            if (password_verify($verificationCode, $token['token_hash'])) {
                $matchingToken = $token;
                break;
            }
        }

        if ($matchingToken === null) {
            return false;
        }

        $conn->beginTransaction();

        $query = "UPDATE email_verification_tokens
                  SET used_at = :now
                  WHERE id = :id
                    AND user_id = :user_id
                    AND used_at IS NULL
                    AND expires_at > :now";
        $stmt = $conn->prepare($query);
        $stmt->execute([
            'now' => $now,
            'id' => $matchingToken['id'],
            'user_id' => $userId
        ]);

        if ($stmt->rowCount() !== 1) {
            $conn->rollBack();
            return false;
        }

        $query = "UPDATE users
                  SET email_verified_at = :now
                  WHERE id = :user_id AND email_verified_at IS NULL";
        $stmt = $conn->prepare($query);
        $stmt->execute([
            'now' => $now,
            'user_id' => $userId
        ]);

        $conn->commit();
        return true;
    } catch (PDOException $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        error_log($e->getMessage());
        return false;
    }
}


function GetValueFromUser($ValueName, $userId){
    global $conn;
    $query = "SELECT " . $ValueName . " FROM users WHERE id = :user_id";
    $stmt = $conn->prepare($query);
    $stmt->execute(['user_id' => $userId]);
    $value = $stmt->fetchColumn();
    return $value;
}


function CreateOneTimeVerificationCode($userId)
{
    global $conn;

    $query = "SELECT email FROM users WHERE id = :user_id";
    $stmt = $conn->prepare($query);
    $stmt->execute(['user_id' => $userId]);
    $email = $stmt->fetchColumn();

    if (!$email) {
        error_log("CreateOneTimeVerificationCode: No user found for ID " . $userId);
        return false;
    }

    $verificationCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    $verificationCodeHash = password_hash(
        $verificationCode,
        PASSWORD_DEFAULT
    );

    $query = "DELETE FROM email_verification_tokens
              WHERE user_id = :user_id AND used_at IS NULL";
    $stmt = $conn->prepare($query);
    $stmt->execute(['user_id' => $userId]);

    $query = "INSERT INTO email_verification_tokens
              (user_id, email, token_hash, expires_at)
              VALUES (:user_id, :email, :token_hash, :expires_at)";

    $stmt = $conn->prepare($query);
    $stmt->execute([
        'user_id' => $userId,
        'email' => $email,
        'token_hash' => $verificationCodeHash,
        'expires_at' => gmdate('Y-m-d H:i:s', time() + 300)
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



function GetTodayWorkoutSqedual($userId = null)
{


    global $conn;
    $query = "SELECT id, title, starts_at, sets, target, status FROM agenda_events
              WHERE event_type = 'workout'
                AND starts_at >= :start AND starts_at < :end";
    $params = [
        'start' => date('Y-m-d 00:00:00'),
        'end' => date('Y-m-d 00:00:00', strtotime('tomorrow'))
    ];

    if ($userId !== null) {
        $query .= " AND user_id = :user";
        $params['user'] = (int) $userId;
    }

    $query .= " ORDER BY starts_at";

    $stmt = $conn->prepare($query);
    $stmt->execute($params);

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function CreateWorkoutSqedual($userId, $title, $startDate, $endDate = null, $sets = null, $target = null)
{
    global $conn;
    $query = "INSERT INTO agenda_events (user_id, title, event_type, starts_at, ends_at, sets, target)
              VALUES (:user, :title, 'workout', :start, :end, :sets, :target)";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        'user' => (int) $userId,
        'title' => $title,
        'start' => $startDate,
        'end' => $endDate,
        'sets' => $sets,
        'target' => $target
    ]);

    return (int) $conn->lastInsertId();
}


function avatarUrl($userId, $dir)
{
    foreach (['jpg', 'png', 'gif', 'webp'] as $ext) {
        $file = $dir. $userId . "." . $ext;
        if (file_exists($file)) {
            return "../../media/avatars/$userId.$ext?v=" . filemtime($file);
        }
    }
    return null;
}