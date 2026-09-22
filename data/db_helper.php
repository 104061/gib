<?php


function SingUp($username, $password){

   // global $conn;
   // $query = "INSERT INTO user (username, password, 'Start datum', 'daily calories') VALUES (:username, :password, :date, :calories)";
   // $stmt = $conn->prepare($query);
   // $date = date("Y-m-d");
   // $calories = 0;
   // $stmt->bindParam(':username', $username);
   // $stmt->bindParam(':password', $password);
   // $stmt->bindParam(':date', $date);
   // $stmt->bindParam(':calories', $calories);
   // return $stmt->execute();
    global $conn;

$query = "INSERT INTO user (username, password, `Start datum`, `daily calories`) VALUES (:username, :password, :date, :calories)";
$stmt = $conn->prepare($query);

$date = '2026-01-01';
$calories = 0;

$stmt->bindParam(':username', $username);
$stmt->bindParam(':password', $password);
$stmt->bindParam(':date', $date);
$stmt->bindParam(':calories', $calories, PDO::PARAM_INT);

return $stmt->execute();




}
function Login($username, $password){
    global $conn;
    $query = "SELECT * FROM user WHERE username = :username AND password = :password";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $password);
    return $stmt->execute();

}
function AddFriend($user1, $user2){

    global $conn;
    $query = "INSERT INTO friend (user1, user2) VALUES ('$user1', '$user2')";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':user1', $user1);
    $stmt->bindParam(':user2', $user2);
    return $stmt->execute();

}
function GetAllUserFriends($user)
{
    global $conn;

    $query = "SELECT * FROM friends WHERE user1ID = :user OR user2ID = :user";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(':user', $user);
    $stmt->execute();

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
function CheckForFriendRequist(){}
function AddFriendRequist(){}
function AcceptFriendRequest(){}
function RemoveFriend(){}
function SetMaxDailyCaloriesAmount(){}
function GetMaxDailyCaloriesAmount(){}
function GetTodayCaloriesAmount(){}

function GetUserIDAfterLogin()
{
    global $conn;

    $query = "SELECT id FROM user WHERE username = :username";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(':username', $_SESSION['username']);

    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result['id'];
}
function GetUser($id){
  global $conn;
  $query = "SELECT * FROM user WHERE id = :id";
  $stmt = $conn->prepare($query);
  $stmt->bindParam(':id', $id);
  $stmt->execute();
 return $stmt->fetch(PDO::FETCH_ASSOC);;
}
