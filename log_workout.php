<?php

session_start();
include "config.php";

if(!isset($_SESSION["user_id"])){
header("Location: signin.php");
exit();
}

$user_id = $_SESSION["user_id"];
$workout_id = $_POST["workout_id"];


/* log workout */

$stmt = $conn->prepare("
INSERT INTO workout_logs(user_id,workout_id,check_in,check_out,duration_minutes)
VALUES(?, ?, NOW(), NOW(), 30)
");

$stmt->bind_param("ii",$user_id,$workout_id);
$stmt->execute();


/* update streak */

$today = date("Y-m-d");

$check = $conn->prepare("SELECT last_workout_date,current_streak,highest_streak FROM user_streaks WHERE user_id=?");
$check->bind_param("i",$user_id);
$check->execute();
$result = $check->get_result();
$data = $result->fetch_assoc();

if(!$data){

$conn->query("INSERT INTO user_streaks(user_id,current_streak,highest_streak,last_workout_date)
VALUES($user_id,1,1,'$today')");

}else{

$last = $data["last_workout_date"];
$current = $data["current_streak"];
$highest = $data["highest_streak"];

$diff = (strtotime($today) - strtotime($last)) / 86400;

if($diff == 1){
$current++;
}
elseif($diff > 1){
$current = 1;
}

if($current > $highest){
$highest = $current;
}

$update = $conn->prepare("
UPDATE user_streaks
SET current_streak=?, highest_streak=?, last_workout_date=?
WHERE user_id=?
");

$update->bind_param("iisi",$current,$highest,$today,$user_id);
$update->execute();

}

header("Location: dashboard.php");

?>