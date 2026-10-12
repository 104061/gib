<?php


function SignIn($email, $password, $display_name){


    global $conn;

$query = "INSERT INTO users (email, display_name, password_hash, created_at, updated_at) VALUES (:email, :display_name, :password_hash, :created_at, :updated_at)";
$stmt = $conn->prepare($query);

$date = "00:00:00";
$password_hash = password_hash($password, PASSWORD_DEFAULT);
$stmt->bindParam(':display_name', $display_name);
$stmt->bindParam(':password_hash', $password_hash);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':created_at', $date);
$stmt->bindParam(':updated_at', $date);


echo $stmt->execute();
return false;




}
function Login($email, $password){
    global $conn;
    $query = "SELECT * FROM users WHERE email = :email AND password_hash = :password";
    $stmt = $conn->prepare($query);
    password_verify($password, PASSWORD_DEFAULT);
    $stmt->bindParam(':email', $email);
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
function GetTodayCaloriesAmount(){
   // session_start();
   // global $conn;
   // $query = "SELECT * FROM users WHERE ID = :id";
   // $stmt = $conn->prepare($query);
   // $stmt->bindParam(':id', $_SESSION['id']);
   // $stmt->execute();



}

function GetUserIDAfterLogin()
{
    global $conn;

    $query = "SELECT id FROM users WHERE email = :email";

    $stmt = $conn->prepare($query);

    $stmt->bindParam(':email', $_SESSION['email']);

    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result['id'];
}
function GetUser($id){
  global $conn;
  $query = "SELECT * FROM users WHERE id = :id";
  $stmt = $conn->prepare($query);
  $stmt->bindParam(':id', $id);
  $stmt->execute();
 return $stmt->fetch(PDO::FETCH_ASSOC);
}
