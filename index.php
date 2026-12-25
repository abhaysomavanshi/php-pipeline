
<?php
$version = "3.0";
$developer = "Abhay";
$date = date("d M Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PHP Application - Version 3</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
body {
    font-family: Arial, sans-serif;
    background: #080d1c;
    color: white;
}
nav {
    padding: 25px 8%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    background: #101a32;
}
nav h2 { color: #38bdf8; }
nav span { color: #cbd5e1; }
.hero {
    padding: 100px 20px;
    text-align: center;
    background: radial-gradient(circle at top,#164e83,#080d1c 70%);
}
.hero h1 {
    font-size: 48px;
    margin-bottom: 20px;
}
.hero h1 span { color: #38bdf8; }
.hero p {
    color: #cbd5e1;
    font-size: 18px;
    line-height: 1.7;
}
.button {
    display: inline-block;
    margin-top: 30px;
    background: #0284c7;
    color: white;
    padding: 15px 30px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
}
.container {
    max-width: 1100px;
    margin: 50px auto;
    padding: 20px;
}
.heading {
    text-align: center;
    margin-bottom: 30px;
    color: #38bdf8;
}
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(230px,1fr));
    gap: 22px;
}
.card {
    background: #14213b;
    border: 1px solid #263b5e;
    padding: 32px 25px;
    border-radius: 16px;
    transition: 0.3s;
}
.card:hover {
    transform: translateY(-8px);
    border-color: #38bdf8;
}
.card h2 {
    color: #38bdf8;
    margin-bottom: 15px;
}
.card p {
    color: #cbd5e1;
    line-height: 1.6;
}
.release {
    margin-top: 35px;
    padding: 25px;
    text-align: center;
    background: #14213b;
    border-radius: 15px;
    border: 1px solid #38bdf8;
}
.release h2 {
    color: #4ade80;
    margin-bottom: 10px;
}
footer {
    background: #101a32;
    text-align: center;
    padding: 30px;
    color: #cbd5e1;
    line-height: 2;
    margin-top: 60px;
}
</style>
</head>

<body>

<nav>
    <h2>ABHAY TECH</h2>
    <span>PHP Application | Version <?php echo $version; ?></span>
</nav>

<section class="hero">
    <h1>Welcome to <span>Version 3.0</span></h1>
    <p>
        Next Generation PHP Docker Application.<br>
        Built with Jenkins CI/CD and Docker Automation.
    </p>
    <a href="#features" class="button">Explore Features</a>
</section>

<div class="container" id="features">

    <h1 class="heading">Our Technology Stack</h1>

    <div class="grid">

        <div class="card">
            <h2>01. PHP</h2>
            <p>Dynamic backend application powered by PHP 8.3.</p>
        </div>

        <div class="card">
            <h2>02. Docker</h2>
            <p>Containerized deployment with consistent runtime.</p>
        </div>

        <div class="card">
            <h2>03. Jenkins</h2>
            <p>Automated build, image push and deployment pipeline.</p>
        </div>

        <div class="card">
            <h2>04. DevOps</h2>
            <p>Continuous Integration and Continuous Deployment.</p>
        </div>

    </div>

    <div class="release">
        <h2>✓ Successfully Deployed</h2>
        <p>Current Application Release: <?php echo $version; ?></p>
    </div>

</div>

<footer>
    <h3>ABHAY TECH</h3>
    <p>Developer: <?php echo $developer; ?></p>
    <p>Release: <?php echo $version; ?></p>
    <p>Deployment Date: <?php echo $date; ?></p>
    <p>Powered by Jenkins + Docker + PHP</p>
</footer>

</body>
</html>
