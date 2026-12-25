
<?php
$version = "1.0";
?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP Docker Project</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #141e30, #243b55);
            color: white;
            text-align: center;
            padding: 80px 20px;
        }
        .card {
            background: white;
            color: #222;
            max-width: 550px;
            margin: auto;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px #0005;
        }
        h1 { color: #243b55; }
        .version {
            background: #16a085;
            color: white;
            display: inline-block;
            padding: 12px 25px;
            border-radius: 30px;
            font-size: 22px;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>PHP Docker Application</h1>
    <h2>Welcome to My Project</h2>

    <p class="version">
        Version <?php echo $version; ?>
    </p>

    <p>Successfully deployed using Jenkins & Docker.</p>
    <p>Developer: Abhay</p>
</div>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>PHP Jenkins Pipeline</title>
</head>
<body>

    <h1>PHP PIPELINE PROJECT</h1>

    <h2>Jenkins Build Successful</h2>

    <p>This website is deployed using Jenkins Pipeline.</p>

    <p>GitHub → Jenkins → Build → Test → Deploy</p>

    <?php
        echo "<p>PHP Version: " . phpversion() . "</p>";
        echo "<p>PHP Pipeline is working successfully!</p>";
    ?>

</body>
</html>
