<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Bekzodbek's Fun Cyber Portfolio</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:'Segoe UI',sans-serif;background:#0d0d0d;color:#f0f0f0;overflow-x:hidden;transition:0.5s;}
body.light{background:#fdf6f0;color:#111;}
canvas{position:fixed;top:0;left:0;z-index:-1;}

/* Loader */
#loader{position:fixed;top:0;left:0;width:100%;height:100%;background:#0d0d0d;display:flex;justify-content:center;align-items:center;z-index:3000;}
#loader div{width:60px;height:60px;border:6px solid #ff5555;border-top:6px solid #55ffdd;border-radius:50%;animation:spin 1s linear infinite;}
@keyframes spin{0%{transform:rotate(0deg);}100%{transform:rotate(360deg);}}

/* Controls */
.controls{position:fixed;right:20px;bottom:20px;z-index:2000;}
.controls button{display:block;margin:10px 0;padding:12px 20px;background:#111;color:#ff5555;border:2px solid #ff5555;border-radius:12px;cursor:pointer;font-weight:bold;box-shadow:0 0 15px #ff5555;transition:0.3s;}
.controls button:hover{box-shadow:0 0 30px #55ffdd,0 0 50px #ff5555;color:#55ffdd;}
.controls input[type="range"]{width:100%;margin-top:8px;}

/* Navigation */
nav{position:fixed;top:0;width:100%;background:rgba(20,20,20,0.85);padding:15px;text-align:center;border-bottom:2px solid #ff5555;z-index:1000;border-radius:0 0 15px 15px;}
body.light nav{background:rgba(250,250,250,0.85);}
nav a{color:#ff5555;margin:0 15px;text-decoration:none;font-weight:bold;letter-spacing:1.5px;text-shadow:0 0 8px #ff5555;}
body.light nav a{color:#111;text-shadow:none;}

/* Header */
header{height:100vh;display:flex;justify-content:center;align-items:center;flex-direction:column;text-align:center;background:linear-gradient(135deg,#ff5555,#55ffdd);}
header h1{font-size:4rem;color:white;text-shadow:0 0 15px #ff5555,0 0 35px #55ffdd;animation:glow 2s infinite alternate;}
header p{font-size:1.5rem;margin-top:15px;}
.typing{border-right:3px solid #ff5555;padding-right:6px;}

/* Sections */
section{padding:90px 12%;opacity:0;transform:translateY(60px);transition:1s;}
section.show{opacity:1;transform:translateY(0);}
h2{color:#ff5555;text-shadow:0 0 12px #ff5555;margin-bottom:18px;}
.card{background:rgba(255,85,85,0.05);border:2px solid #ff5555;padding:25px;border-radius:18px;margin-bottom:28px;box-shadow:0 0 18px #ff5555;transition:0.4s;}
.card:hover{transform:scale(1.05);box-shadow:0 0 35px #55ffdd;}
body.light .card{border:2px solid #111;box-shadow:0 0 12px #888;}

/* Footer */
footer{text-align:center;padding:20px;border-top:2px solid #ff5555;}

/* Animations */
@keyframes glow{from{ text-shadow:0 0 10px #ff5555,0 0 20px #55ffdd;} to{ text-shadow:0 0 30px #ff5555,0 0 60px #55ffdd;}}
html{scroll-behavior:smooth;}
</style>
</head>
<body>

<!-- Loader -->
<div id="loader"><div></div></div>

<!-- Canvas for Matrix effect -->
<canvas id="bg"></canvas>

<!-- Background Music -->
<audio id="bgMusic" loop>
  <source src="music.mp3" type="audio/mpeg">
</audio>

<!-- Controls -->
<div class="controls">
  <button onclick="toggleMusic()">🎧 Music ON</button>
  <input type="range" id="volume" min="0" max="1" step="0.01" value="0.5">
  <button onclick="toggleMode()">🌙 / ☀️ Night-Day</button>
</div>

<!-- Navigation -->
<nav>
  <a href="#home">HOME</a>
  <a href="#about">ABOUT</a>
  <a href="#interests">INTERESTS</a>
  <a href="#goals">GOALS</a>
  <a href="#skills">SKILLS</a>
  <a href="#contact">CONTACT</a>
</nav>

<!-- Header -->
<header id="home">
<h1>Bekzodbek's Fun Portfolio</h1>
<p class="typing" id="typingText"></p>
</header>

<!-- About -->
<section id="about">
<h2>About Me</h2>
<div class="card">
<p>Hello! My name is <strong>Bekzodbek Ramatov</strong>. I am 15 years old and already dreaming of taking over the IT world! 💻</p>
<p>I love programming, playing video games, and occasionally pretending to be a coding wizard 🧙‍♂️. I also enjoy learning English — mostly to understand memes better 😎.</p>
<p>Fun fact: I once tried to code a game that made the cat walk across my keyboard. It didn’t work, but the cat looked happy.</p>
</div>
</section>

<!-- Interests -->
<section id="interests">
<h2>My Interests</h2>
<div class="card">
<ul>
<li>🎮 Playing & analyzing games (yes, I judge them harshly)</li>
<li>💻 Programming & IT (sometimes my code talks back!)</li>
<li>📘 Learning English (for memes & epic quotes)</li>
<li>🎨 Digital creativity (photoshop + meme-making)</li>
<li>🎵 Ambient music & chill vibes (keeps my brain from exploding)</li>
</ul>
</div>
</section>

<!-- Goals -->
<section id="goals">
<h2>My Goals</h2>
<div class="card">
<p>Become a coding wizard 🧙‍♂️, create fun games, learn everything about IT, and maybe teach my cat to code (just kidding… maybe 😼).</p>
<p>Long term: build an app so cool that even my mom says “Wow!” (high bar, I know).</p>
</div>
</section>

<!-- Skills -->
<section id="skills">
<h2>My Skills</h2>
<div class="card">
<ul>
<li>HTML, CSS, JS (basic to medium)</li>
<li>PHP & MySQL (learning fast!)</li>
<li>Problem-solving & logic puzzles (I love a challenge)</li>
<li>Creative thinking & meme-level humor</li>
<li>English (Intermediate, enough for jokes & memes)</li>
</ul>
</div>
</section>

<!-- Contact -->
<section id="contact">
<h2>Contact Me</h2>
<div class="card">
<p>Email: bekzodbek@example.com</p>
<p>Telegram: @bekzodbek</p>
<p>Fun messages accepted 😉</p>
</div>
</section>

<footer>
<p>© 2026 Bekzodbek Ramatov | Fun Cyber Portfolio</p>
</footer>

<script>
// Loader fade
window.addEventListener("load",()=>{document.getElementById("loader").style.display="none";});

// Music toggle & volume
let music=document.getElementById("bgMusic");let playing=false;
function toggleMusic(){
if(!playing){music.play();playing=true;document.querySelector(".controls button").innerHTML="⏸ Music OFF";}
else{music.pause();playing=false;document.querySelector(".controls button").innerHTML="🎧 Music ON";}
}
document.getElementById("volume").addEventListener("input",function(){music.volume=this.value;});

// Day/Night toggle
function toggleMode(){document.body.classList.toggle("light");}

// Typing effect
const text="15-year-old | Future IT Developer | Meme Lover | Cyber Fun";
let i=0;
function typing(){if(i<text.length){document.getElementById("typingText").innerHTML+=text.charAt(i);i++;setTimeout(typing,70);}}
typing();

// Scroll animation
const sections=document.querySelectorAll("section");
window.addEventListener("scroll",()=>{sections.forEach(sec=>{const top=sec.getBoundingClientRect().top;if(top<window.innerHeight-100){sec.classList.add("show");}});});

// Matrix background effect
const canvas=document.getElementById("bg");const ctx=canvas.getContext("2d");
canvas.width=window.innerWidth;canvas.height=window.innerHeight;
let letters="ABCDEFGHIJKLMNOPQRSTUVWXYZ123456789@#$%^&*()*&^%".split("");
let fontSize=18;
let columns=Math.floor(canvas.width/fontSize);
let drops=[];for(let x=0;x<columns;x++){drops[x]=1;}
function drawMatrix(){
ctx.fillStyle="rgba(13,13,13,0.05)";
ctx.fillRect(0,0,canvas.width,canvas.height);
ctx.fillStyle="#ff5555";
ctx.font=fontSize+"px monospace";
for(let i=0;i<drops.length;i++){
let text=letters[Math.floor(Math.random()*letters.length)];
ctx.fillText(text,i*fontSize,drops[i]*fontSize);
if(drops[i]*fontSize>canvas.height||Math.random()>0.975)drops[i]=0;
drops[i]++;
}
requestAnimationFrame(drawMatrix);
}
drawMatrix();
window.addEventListener("resize",()=>{canvas.width=window.innerWidth;canvas.height=window.innerHeight;columns=Math.floor(canvas.width/fontSize);drops=[];for(let x=0;x<columns;x++){drops[x]=1;}});
</script>

</body>
</html>
