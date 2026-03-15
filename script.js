const canvas = document.getElementById("dotCanvas")
const ctx = canvas.getContext("2d")

canvas.width = window.innerWidth
canvas.height = window.innerHeight

let mouse = {x:0,y:0}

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



/* typewriter */

const words=["Unstoppable.","Relentless.","Limitless.","Elite.","Powerful."]
let wordIndex=0
let charIndex=0
let deleting=false

function type(){

let current=words[wordIndex]

if(!deleting){
charIndex++
}
else{
charIndex--
}

document.getElementById("typewriter").textContent=current.substring(0,charIndex)

if(!deleting && charIndex===current.length){
deleting=true
setTimeout(type,1200)
return
}

if(deleting && charIndex===0){
deleting=false
wordIndex=(wordIndex+1)%words.length
}

setTimeout(type,deleting?40:80)

}

type()



/* banner slider */

const bannerImages=[
"./assets/gym1.jpg",
"./assets/gym2.jpg",
"./assets/gym3.jpg",
"./assets/gym4.jpg"
]

let bannerIndex=0
const banner=document.getElementById("bannerImage")

setInterval(()=>{

bannerIndex++

if(bannerIndex>=bannerImages.length){
bannerIndex=0
}

banner.style.opacity=0

setTimeout(()=>{
banner.src=bannerImages[bannerIndex]
banner.style.opacity=1
},400)

},5000)