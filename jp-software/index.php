<!DOCTYPE html>
<html>
<head>
<title>JP Software Solutions</title>

<!-- Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<!-- AOS (scroll animation) -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<style>

/* GLOBAL */
body{
  margin:0;
  font-family:'Segoe UI', sans-serif;
  background:#f5f7fb;
}

/* HEADER */
header{
  background:#0d47a1;
  color:white;
  display:flex;
  justify-content:space-between;
  padding:15px 40px;
  position:sticky;
  top:0;
  z-index:1000;
}

header a{
  color:white;
  margin-left:20px;
  text-decoration:none;
  transition:0.3s;
}

header a:hover{
  color:#ffd54f;
}

/* HERO */
.hero{
  background: linear-gradient(135deg,#0d47a1,#42a5f5);
  color:white;
  text-align:center;
  padding:120px 20px;
}

.hero h1{
  font-size:45px;
  animation:fadeInDown 1s ease;
}

.hero p{
  animation:fadeInUp 1s ease;
}

.hero button{
  background:white;
  color:#0d47a1;
  border:none;
  padding:12px 25px;
  border-radius:30px;
  margin-top:20px;
  cursor:pointer;
  transition:0.3s;
}

.hero button:hover{
  transform:scale(1.1);
  background:#ffd54f;
}

/* INTERNSHIP CARDS */
.section{
  padding:60px 20px;
  text-align:center;
}

.cards{
  display:flex;
  justify-content:center;
  gap:30px;
  flex-wrap:wrap;
}

.card{
  background:white;
  padding:25px;
  border-radius:20px;
  width:300px;
  box-shadow:0 8px 25px rgba(0,0,0,0.1);
  transition:0.4s;
}

.card:hover{
  transform:translateY(-10px) scale(1.05);
  box-shadow:0 15px 35px rgba(0,0,0,0.3);
}

.card i{
  font-size:40px;
  color:#0d47a1;
  margin-bottom:10px;
}

/* BUTTON */
.apply-btn{
  display:inline-block;
  margin-top:10px;
  padding:8px 15px;
  background:linear-gradient(45deg,#4caf50,#2ecc71);
  color:white;
  border-radius:20px;
  text-decoration:none;
}

/* ROADMAP */
.roadmap{
  padding:60px 20px;
  background:#eef2f7;
  text-align:center;
}

.timeline{
  position:relative;
  max-width:900px;
  margin:auto;
}

.timeline::after{
  content:'';
  position:absolute;
  width:4px;
  background:#0d47a1;
  top:0;
  bottom:0;
  left:50%;
}

.box{
  padding:20px;
  background:white;
  position:relative;
  width:40%;
  margin:20px 0;
  border-radius:15px;
  transition:0.3s;
}

.box:hover{
  transform:scale(1.05);
}

.left{ left:0; }
.right{ left:60%; }

/* FOOTER */
footer{
  background:#0d47a1;
  color:white;
  text-align:center;
  padding:30px;
}

/* ANIMATIONS */
@keyframes fadeInDown{
  from{opacity:0; transform:translateY(-20px);}
  to{opacity:1; transform:translateY(0);}
}

@keyframes fadeInUp{
  from{opacity:0; transform:translateY(20px);}
  to{opacity:1; transform:translateY(0);}
}

</style>
</head>

<body>

<!-- HEADER -->
<header>
<h2>JP Software Solutions</h2>
<div>
<a href="#">Home</a>
<a href="#internships">Internships</a>
<a href="enroll.php">Enroll</a>
<a href="#contact">Contact</a>
<a href="admin/login.php">Login</a>
</div>
</header>

<!-- HERO -->
<section class="hero">
<h1>JP Software Solutions</h1>
<p>6-Month Online Internship Program</p>
<a href="enroll.php"><button>Enroll Now</button></a>
</section>

<!-- INTERNSHIPS -->
<section class="section" id="internships">

<h2 data-aos="fade-up">Internships</h2>

<div class="cards">

<div class="card" data-aos="zoom-in">
<i class="fas fa-code"></i>
<h3>Web Development</h3>
<p>HTML, CSS, JS, PHP</p>
<p><b>Junior Web Developer</b></p>
<p>6 Months + Online</p>
<a class="apply-btn" href="enroll.php">Apply Now</a>
</div>

<div class="card" data-aos="zoom-in" data-aos-delay="200">
<i class="fas fa-laptop-code"></i>
<h3>Software Development</h3>
<p>Python, GUI, Logic</p>
<p><b>Junior Software Developer</b></p>
<p>6 Months + Online</p>
<a class="apply-btn" href="enroll.php">Apply Now</a>
</div>

<div class="card" data-aos="zoom-in" data-aos-delay="400">
<i class="fas fa-mobile-alt"></i>
<h3>Mobile App Development</h3>
<p>Android, UI/UX</p>
<p><b>Junior Mobile Developer</b></p>
<p>6 Months + Online</p>
<a class="apply-btn" href="enroll.php">Apply Now</a>
</div>

</div>

</section>

<!-- ROADMAP -->
<section class="roadmap">

<h2 data-aos="fade-up">6-Month Training Roadmap</h2>

<div class="timeline">

<div class="box left" data-aos="fade-right">
<h3>Month 1-2</h3>
<p>Basics & Fundamentals</p>
</div>

<div class="box right" data-aos="fade-left">
<h3>Month 3</h3>
<p>Backend & Database</p>
</div>

<div class="box left" data-aos="fade-right">
<h3>Month 4</h3>
<p>Advanced Concepts</p>
</div>

<div class="box right" data-aos="fade-left">
<h3>Month 5</h3>
<p>Project Work</p>
</div>

<div class="box left" data-aos="fade-right">
<h3>Month 6</h3>
<p>Final + Interview</p>
</div>

</div>

</section>

<!-- FOOTER -->
<footer id="contact">

<h3>JP Software Solutions</h3>

<p>
03, Bazaar St, near by Canra Bank,<br>
Virudhachalam, Tamil Nadu 606001
</p>

<p>Phone: 07530067175</p>

<p>© 2026 JP Software Solutions</p>

</footer>

<!-- AOS Script -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init();
</script>

</body>
</html>