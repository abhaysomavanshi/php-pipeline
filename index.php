
<?php
$version = "2.0";
$developer = "Abhay";
$date = date("d M Y");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>PHP Project - Version 2</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}
body {
    font-family: Arial, sans-serif;
    background: #eef2f7;
    color: #222;
}
header {
    background: #172554;
    color: white;
    padding: 25px 8%;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
}
header h2 { font-size: 25px; }
.hero {
    text-align: center;
    padding: 70px 20px;
    background: linear-gradient(120deg,#2563eb,#06b6d4);
    color: white;
}
.hero h1 { font-size: 42px; margin-bottom: 15px; }
.hero p { font-size: 18px; }
.container {
    max-width: 1000px;
    margin: 35px auto;
    padding: 20px;
}
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
    gap: 20px;
}
.card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 5px 18px #0001;
}
.card h2 {
    color: #2563eb;
    margin-bottom: 12px;
}
.version {
    display: inline-block;
    margin-top: 25px;
    background: #16a34a;
    color: white;
    padding: 12px 25px;
    border-radius: 30px;
    font-weight: bold;
}
footer {
    background: #172554;
    color: white;
    text-align: center;
    padding: 25px;
    margin-top: 50px;
}
</style>
</head>

<body>

<header>
    <h2>PHP Docker Application</h2>
    <span>Dashboard | Version <?php echo $version; ?></span>
</header>

<section class="hero">
    <h1>Welcome to Version 2.0</h1>
    <p>Modern PHP Application Successfully Deployed!</p>
</section>

<div class="container">
    <div class="cards">

        <div class="card">
            <h2>PHP</h2>
            <p>Backend Application Running Successfully.</p>
        </div>

        <div class="card">
            <h2>Docker</h2>
            <p>Application Containerized with Docker.</p>
        </div>

        <div class="card">
            <h2>Jenkins</h2>
            <p>Automated CI/CD Pipeline Enabled.</p>
        </div>

    </div>

    <center>
        <div class="version">
            RELEASE VERSION <?php echo $version; ?>
        </div>
    </center>
</div>

<footer>
    <p>Developer: <?php echo $developer; ?></p>
    <p>Deployment Date: <?php echo $date; ?></p>
    <p>PHP Docker Project | Version <?php echo $version; ?></p>
</footer>

</body>
</html>
