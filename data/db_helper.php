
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

    session_destroy();
    header("Location: ../Settings/Settings.php?error=");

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
