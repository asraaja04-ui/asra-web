<!DOCTYPE html>
<html>
<head>
<title>Website Ramadhan Asra</title>

<style>

/* ================= GLOBAL ================= */
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#f8fafc;
    color:#0f172a;
}

/* ================= NAVBAR GLASS ================= */
nav{
    position:fixed;
    top:0;
    width:100%;
    z-index:1000;

    background:rgba(4, 99, 1, 0.85);
    backdrop-filter:blur(20px);
    padding:18px;
    text-align:center;
}

nav a{
    margin:25px;
    text-decoration:none;
    font-weight:600;
    color:white;
    transition:0.3s;
}

nav a:hover{
    color:#d4af37;
}

/* ================= HERO ================= */
.hero{
    position:relative;
    height:90vh;
    margin-top:70px;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:white;
    overflow:hidden;
}

.hero::before{
    content:"";
    position:absolute;
    inset:0;
    background:url("@yield('hero-bg')") center/110% no-repeat;
    animation:zoomHero 13s ease-in-out infinite alternate;
    z-index:-2;
}

.hero::after{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(rgba(0,0,0,.4),rgba(0,0,0,.7));
    z-index:-1;
}

@keyframes zoomHero{
    from{transform:scale(1);}
    to{transform:scale(1.07);}
}

.hero h1{
    font-size:46px;
    text-shadow:0 0 15px rgba(212,175,55,.9);
}

/* ================= CONTAINER ================= */
.container{
    padding:60px 8%;
}

/* ================= GRID ================= */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
}

/* ================= CARD ================= */
.card{
    background:white;
    border-radius:14px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,.12);
    transition:.35s;
}

.card:hover{
    transform:translateY(-8px);
}

.card img,
.card video{
    width:100%;
    height:220px;
    object-fit:cover;
}

/* ================= GALERI ================= */
.gallery-item{
    overflow:hidden;
    border-radius:14px;
}

.gallery-item img,
.gallery-item video{
    width:100%;
    height:230px;
    object-fit:cover;
    transition:.4s;
}

.gallery-item:hover img,
.gallery-item:hover video{
    transform:scale(1.1);
}

/* ================= MUSIC BUTTON ================= */
#music-btn{
    position:fixed;
    bottom:25px;
    right:25px;
    z-index:9999;

    background:#d4af37;
    border:none;
    color:white;
    font-size:20px;
    padding:12px 15px;
    border-radius:50%;
    cursor:pointer;
    box-shadow:0 5px 15px rgba(0,0,0,.3);
}

#music-btn:hover{
    transform:scale(1.1);
}

</style>
</head>

<body>

<nav>
    <a href="/">Home</a>
    <a href="/kegiatan">Kegiatan</a>
    <a href="/galeri">Galeri</a>
</nav>

@yield('content')


<!-- ================= MUSIC PLAYER ================= -->
<audio id="bg-music" loop>
    <source src="{{ asset('music/ramadhan.mp3') }}" type="audio/mpeg">
</audio>

<button id="musicBtn">🔊</button>

<style>
#musicBtn{
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    background: #16a34a;
    border: none;
    color: white;
    padding: 12px 15px;
    border-radius: 50%;
    font-size: 18px;
    cursor: pointer;
    box-shadow: 0 5px 15px rgba(0,0,0,.3);
    transition: .3s;
}

#musicBtn:hover{
    transform: scale(1.1);
    background:#15803d;
}
</style>

<script>
const music = document.getElementById("bg-music");
const btn = document.getElementById("musicBtn");

/*
====================================
SAVE STATUS MUSIC (LOCAL STORAGE)
====================================
*/

let isPlaying = localStorage.getItem("musicPlaying");

if(isPlaying === "true"){
    music.volume = 0.5;
    music.play().catch(()=>{});
}

/*
====================================
BUTTON CONTROL
====================================
*/

btn.onclick = function(){

    if(music.paused){
        music.play();
        localStorage.setItem("musicPlaying","true");
        btn.innerHTML = "🔊";
    }else{
        music.pause();
        localStorage.setItem("musicPlaying","false");
        btn.innerHTML = "🔈";
    }
};

/*
====================================
KEEP MUSIC WHEN PAGE CHANGE
====================================
*/

document.addEventListener("DOMContentLoaded", () => {

    let time = localStorage.getItem("musicTime");
    if(time){
        music.currentTime = time;
    }

    setInterval(()=>{
        localStorage.setItem("musicTime", music.currentTime);
    },1000);

});
</script>
<!-- ================= END MUSIC ================= -->
</body>
</html>