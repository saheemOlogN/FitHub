<?php

session_start();
include "config.php";

if(!isset($_SESSION["user_id"])){
header("Location: signin.php");
exit();
}

$user_id = $_SESSION["user_id"];

/* USER INFO */

$userQuery = $conn->prepare("SELECT name FROM users WHERE id=?");
$userQuery->bind_param("i",$user_id);
$userQuery->execute();
$user = $userQuery->get_result()->fetch_assoc();

/* USER PLAN */

$planQuery = $conn->prepare("SELECT plan_id,start_date FROM user_plan WHERE user_id=?");
$planQuery->bind_param("i",$user_id);
$planQuery->execute();
$planResult = $planQuery->get_result();

if($planResult->num_rows == 0){
header("Location: plans.php");
exit();
}

$planData = $planResult->fetch_assoc();

$plan_id = $planData["plan_id"];
$start_date = $planData["start_date"];

/* PLAN NAME */

$p = $conn->prepare("SELECT plan_type FROM plans WHERE id=?");
$p->bind_param("i",$plan_id);
$p->execute();
$planName = $p->get_result()->fetch_assoc()["plan_type"];

/* PLAN LOCK */

$daysPassed = floor((time() - strtotime($start_date)) / 86400);
$planLocked = $daysPassed < 30;

/* CURRENT WORKOUT DAY */

$today = new DateTime();
$start = new DateTime($start_date);

$interval = $start->diff($today);

$currentDay = $interval->days + 1;
$currentDay = (($currentDay - 1) % 7) + 1;

/* HOURS TRAINED */

$hoursQuery = $conn->prepare("
SELECT SUM(duration_minutes) as total
FROM workout_logs
WHERE user_id=? 
AND MONTH(check_in)=MONTH(CURDATE())
AND YEAR(check_in)=YEAR(CURDATE())
");

$hoursQuery->bind_param("i",$user_id);
$hoursQuery->execute();

$hoursRow = $hoursQuery->get_result()->fetch_assoc();
$totalHours = round(($hoursRow["total"] ?? 0) / 60,1);

/* STREAK */

$streakQuery = $conn->prepare("
SELECT current_streak,highest_streak
FROM user_streaks
WHERE user_id=?
");

$streakQuery->bind_param("i",$user_id);
$streakQuery->execute();

$streakResult = $streakQuery->get_result();

if($streakResult->num_rows > 0){

$streak = $streakResult->fetch_assoc();
$currentStreak = $streak["current_streak"];
$highestStreak = $streak["highest_streak"];

}else{

$currentStreak = 0;
$highestStreak = 0;

}

/* HEATMAP DATA */

$heatmapQuery = $conn->prepare("
SELECT DATE(check_in) as day, SUM(duration_minutes) as minutes
FROM workout_logs
WHERE user_id=? 
AND check_in >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
GROUP BY DATE(check_in)
");

$heatmapQuery->bind_param("i",$user_id);
$heatmapQuery->execute();

$heatmapResult = $heatmapQuery->get_result();

$heatmap = [];

while($row = $heatmapResult->fetch_assoc()){
$heatmap[$row["day"]] = $row["minutes"];
}

/* TODAY WORKOUTS */

$workoutQuery = $conn->prepare("
SELECT id,workout_name,sets,reps,workout_link
FROM workouts
WHERE plan_id=? AND day_number=?
");

$workoutQuery->bind_param("ii",$plan_id,$currentDay);
$workoutQuery->execute();

$workouts = $workoutQuery->get_result();

/* TOTAL WORKOUTS TODAY */

$totalQuery = $conn->prepare("
SELECT COUNT(*) as total
FROM workouts
WHERE plan_id=? AND day_number=?
");

$totalQuery->bind_param("ii",$plan_id,$currentDay);
$totalQuery->execute();

$totalWorkouts = $totalQuery->get_result()->fetch_assoc()["total"];

/* COMPLETED WORKOUTS TODAY */

$completedQuery = $conn->prepare("
SELECT COUNT(DISTINCT workout_id) as done
FROM workout_logs
WHERE user_id=? AND DATE(check_in)=CURDATE() AND active_session=0
");

$completedQuery->bind_param("i",$user_id);
$completedQuery->execute();

$completedWorkouts = $completedQuery->get_result()->fetch_assoc()["done"];

$progressPercent = $totalWorkouts > 0 ? round(($completedWorkouts/$totalWorkouts)*100) : 0;

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>FitHub Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Inter',sans-serif;
}

body{
background:#050505;
color:white;
padding:40px;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:40px;
}

.header h1{
font-size:28px;
font-weight:600;
}

.logout{
border:1px solid rgba(255,255,255,.2);
padding:8px 18px;
border-radius:20px;
text-decoration:none;
color:white;
}

.stats{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:25px;
margin-bottom:40px;
}

.card{
background:rgba(255,255,255,0.04);
border:1px solid rgba(255,255,255,0.08);
padding:28px;
border-radius:14px;
}

.big{
font-size:26px;
font-weight:600;
}

.progress-bar{
width:100%;
height:10px;
background:#1f1f1f;
border-radius:20px;
margin-top:10px;
overflow:hidden;
}

.progress-fill{
height:100%;
background:#ff2d2d;
border-radius:20px;
}

.heatmap{
display:grid;
grid-template-columns:repeat(15,20px);
gap:6px;
margin-top:20px;
}

.square{
width:20px;
height:20px;
border-radius:4px;
background:#1b1b1b;
}

.level1{background:#ffb199;}
.level2{background:#ff784f;}
.level3{background:#ff2d2d;}

.workout{
background:rgba(255,255,255,0.04);
border:1px solid rgba(255,255,255,0.08);
padding:30px;
border-radius:14px;
}

.exercise{
display:flex;
justify-content:space-between;
padding:14px 0;
border-bottom:1px solid rgba(255,255,255,.08);
}

button{
background:#ff2d2d;
border:none;
padding:6px 14px;
border-radius:6px;
color:white;
cursor:pointer;
margin-left:10px;
}

.guide{
margin-right:10px;
text-decoration:none;
color:#ff2d2d;
}

.timer{
color:#4ade80;
font-weight:600;
margin-right:10px;
}

</style>

</head>

<body>


<div class="header">

<h1>Welcome <?php echo htmlspecialchars($user["name"]); ?></h1>

<a class="logout" href="logout.php">Logout</a>

</div>



<div class="stats">

<div class="card">

<h3>Current Streak</h3>
<div class="big"><?php echo $currentStreak; ?> days</div>
<p>Highest: <?php echo $highestStreak; ?></p>

</div>


<div class="card">

<h3>Hours Trained This Month</h3>
<div class="big"><?php echo $totalHours; ?> hrs</div>

</div>


<div class="card">

<h3>Current Plan</h3>
<div class="big"><?php echo $planName; ?></div>

</div>

</div>



<div class="card">

<h3>Today's Progress</h3>

<p><?php echo $completedWorkouts; ?> / <?php echo $totalWorkouts; ?> exercises completed</p>

<div class="progress-bar">
<div class="progress-fill" style="width:<?php echo $progressPercent; ?>%"></div>
</div>

<p><?php echo $progressPercent; ?>%</p>

</div>



<div class="card">

<h3>Workout Activity</h3>

<div class="heatmap">

<?php

for($i=29;$i>=0;$i--){

$date = date("Y-m-d", strtotime("-$i days"));
$minutes = $heatmap[$date] ?? 0;

if($minutes == 0){$level="";}
elseif($minutes < 20){$level="level1";}
elseif($minutes < 40){$level="level2";}
else{$level="level3";}

echo "<div class='square $level'></div>";

}

?>

</div>

</div>



<div class="workout">

<h2>Today's Workout (Day <?php echo $currentDay; ?>)</h2>

<?php

while($row = $workouts->fetch_assoc()){

$sessionCheck = $conn->prepare("
SELECT check_in
FROM workout_logs
WHERE user_id=? AND workout_id=? AND active_session=1
");

$sessionCheck->bind_param("ii",$user_id,$row["id"]);
$sessionCheck->execute();

$sessionResult = $sessionCheck->get_result();
$activeSession = $sessionResult->fetch_assoc();

?>

<div class="exercise">

<span>

<?php echo $row["workout_name"]; ?>
(<?php echo $row["sets"]; ?> x <?php echo $row["reps"]; ?>)

</span>

<span>

<a class="guide" href="<?php echo $row["workout_link"]; ?>" target="_blank">Guide</a>

<?php if(!$activeSession){ ?>

<form method="POST" action="start_workout.php" style="display:inline;">
<input type="hidden" name="workout_id" value="<?php echo $row["id"]; ?>">
<button type="submit">Start</button>
</form>

<?php } else { ?>

<span class="timer" data-start="<?php echo $activeSession['check_in']; ?>">00:00</span>

<form method="POST" action="finish_workout.php" style="display:inline;">
<input type="hidden" name="workout_id" value="<?php echo $row["id"]; ?>">
<button type="submit">Finish</button>
</form>

<?php } ?>

</span>

</div>

<?php } ?>

</div>



<script>

function updateTimers(){

document.querySelectorAll(".timer").forEach(timer => {

let startTime = new Date(timer.dataset.start);
let now = new Date();

let diff = Math.floor((now - startTime)/1000);

let minutes = Math.floor(diff/60);
let seconds = diff % 60;

timer.innerText =
String(minutes).padStart(2,"0")+":"+
String(seconds).padStart(2,"0");

});

}

setInterval(updateTimers,1000);
updateTimers();

</script>

</body>
</html>