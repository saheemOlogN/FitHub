<?php

include "config.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){

$name = $_POST["name"];
$email = $_POST["email"];
$password = $_POST["password"];

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$check = $conn->prepare("SELECT id FROM users WHERE email=?");
$check->bind_param("s",$email);
$check->execute();
$result = $check->get_result();

if($result->num_rows > 0){

echo "Email already registered";

}
else{

$stmt = $conn->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
$stmt->bind_param("sss",$name,$email,$hashedPassword);

if($stmt->execute()){

header("Location: signin.php");
exit();

}
else{

echo "Signup failed";

}

}

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FitHub Signup</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
font-family:Arial;
background:#050505;
color:white;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
overflow:hidden;
}

#dotCanvas{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
z-index:-1;
}

.auth-card{
width:420px;
padding:40px;
background:rgba(255,255,255,0.05);
border:1px solid rgba(255,255,255,0.08);
border-radius:16px;
backdrop-filter:blur(10px);
}

.auth-card h2{
font-size:30px;
margin-bottom:20px;
}

.auth-form{
display:flex;
flex-direction:column;
gap:16px;
}

.auth-form input{
padding:14px;
background:rgba(255,255,255,0.05);
border:1px solid rgba(255,255,255,0.1);
border-radius:10px;
color:white;
}

button{
padding:14px;
background:#ff2d2d;
border:none;
color:white;
border-radius:10px;
cursor:pointer;
}

.auth-footer{
margin-top:18px;
font-size:14px;
opacity:.7;
}

a{
color:#ff2d2d;
text-decoration:none;
}

</style>

</head>

<body>

<canvas id="dotCanvas"></canvas>

<div class="auth-card">

<h2>Create Account</h2>

<form class="auth-form" method="POST" action="signup.php">

<input type="text" name="name" placeholder="Full Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button type="submit">Signup</button>

</form>

<div class="auth-footer">
Already have an account?
<a href="signin.php">Sign in</a>
</div>

</div>

<script>

const canvas=document.getElementById("dotCanvas")
const ctx=canvas.getContext("2d")

canvas.width=window.innerWidth
canvas.height=window.innerHeight

let mouse={x:0,y:0}

window.addEventListener("mousemove",e=>{
mouse.x=e.x
mouse.y=e.y
})

const spacing=40
let dots=[]

for(let x=0;x<canvas.width;x+=spacing){
for(let y=0;y<canvas.height;y+=spacing){
dots.push({x,y,size:1.2})
}
}

function animate(){

ctx.clearRect(0,0,canvas.width,canvas.height)

dots.forEach(dot=>{

let dx=mouse.x-dot.x
let dy=mouse.y-dot.y
let dist=Math.sqrt(dx*dx+dy*dy)

let target=1.2

if(dist<120){
target=3
}

dot.size+=(target-dot.size)*0.08

ctx.beginPath()

if(dist<120){
ctx.fillStyle="#ff2d2d"
ctx.shadowColor="#ff2d2d"
ctx.shadowBlur=8
}
else{
ctx.fillStyle="#333"
ctx.shadowBlur=0
}

ctx.arc(dot.x,dot.y,dot.size,0,Math.PI*2)
ctx.fill()

})

requestAnimationFrame(animate)

}

animate()

</script>

</body>
</html>