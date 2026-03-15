<?php

session_start();
include "config.php";

if(!isset($_SESSION["user_id"])){
header("Location: signin.php");
exit();
}

$user_id = $_SESSION["user_id"];
$workout_id = $_POST["workout_id"];

/* check if already running */

$check = $conn->prepare("
SELECT id FROM workout_logs
WHERE user_id=? AND workout_id=? AND active_session=1
");

$check->bind_param("ii",$user_id,$workout_id);
$check->execute();
$result = $check->get_result();

if($result->num_rows == 0){

$stmt = $conn->prepare("
INSERT INTO workout_logs
(user_id,workout_id,check_in,active_session)
VALUES (?, ?, NOW(),1)
");

$stmt->bind_param("ii",$user_id,$workout_id);
$stmt->execute();

}

header("Location: dashboard.php");
exit();