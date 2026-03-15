<?php

session_start();
include "config.php";

if(!isset($_SESSION["user_id"])){
header("Location: signin.php");
exit();
}

$user_id = $_SESSION["user_id"];


/* handle plan selection */

if(isset($_POST["plan_id"])){

$plan_id = $_POST["plan_id"];

/* remove previous plan if exists */

$delete = $conn->prepare("DELETE FROM user_plan WHERE user_id=?");
$delete->bind_param("i",$user_id);
$delete->execute();

/* insert new plan */

$stmt = $conn->prepare("INSERT INTO user_plan(user_id,plan_id) VALUES(?,?)");
$stmt->bind_param("ii",$user_id,$plan_id);
$stmt->execute();

header("Location: dashboard.php");
exit();

}

?>


<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Select Plan</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

body{
background:#050505;
color:white;
font-family:Inter;
padding:40px;
}

h1{
margin-bottom:30px;
}

.plans{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:30px;
}

.plan-card{

background:rgba(255,255,255,0.04);
border:1px solid rgba(255,255,255,0.08);
padding:30px;
border-radius:16px;
text-align:center;

}

.plan-card h2{
margin-bottom:15px;
}

.plan-card p{
opacity:.7;
margin-bottom:20px;
}

button{

padding:12px 22px;
background:#ff2d2d;
border:none;
border-radius:8px;
color:white;
cursor:pointer;

}

</style>

</head>

<body>

<h1>Select Your Workout Plan</h1>

<div class="plans">

<form method="POST" class="plan-card">

<h2>Basic</h2>

<p>Perfect for beginners starting their fitness journey.</p>

<input type="hidden" name="plan_id" value="1">

<button type="submit">Choose Plan</button>

</form>


<form method="POST" class="plan-card">

<h2>Intermediate</h2>

<p>For people with some fitness experience.</p>

<input type="hidden" name="plan_id" value="2">

<button type="submit">Choose Plan</button>

</form>


<form method="POST" class="plan-card">

<h2>Advanced</h2>

<p>High intensity workouts for advanced athletes.</p>

<input type="hidden" name="plan_id" value="3">

<button type="submit">Choose Plan</button>

</form>

</div>

</body>

</html>