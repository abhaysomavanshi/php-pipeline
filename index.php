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
