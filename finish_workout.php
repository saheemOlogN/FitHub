<?php

session_start();
include "config.php";

if(!isset($_SESSION["user_id"])){
header("Location: signin.php");
exit();
}

$user_id = $_SESSION["user_id"];
$workout_id = $_POST["workout_id"];

$stmt = $conn->prepare("
UPDATE workout_logs
SET
check_out = NOW(),
duration_minutes = TIMESTAMPDIFF(MINUTE, check_in, NOW()),
active_session = 0
WHERE user_id=? AND workout_id=? AND active_session=1
");

$stmt->bind_param("ii",$user_id,$workout_id);
$stmt->execute();

header("Location: dashboard.php");
exit();