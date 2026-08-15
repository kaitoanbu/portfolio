<?php
    $title = "My Portfolio - Home";
    $header = "Welcome to My Portfolio";
?>
<html>
    <head>
        <title><?php echo $title; ?></title>
    </head>
    <body>
        <h1><?php echo $header; ?></h1>
         echo "<h1>My name is james ryan</h1>" > 
        <p>This is the home pages of my portfolio where I showcase my projects and tell you a bit about myself.</p>
        <img src="Images/home.png" alt="Home Image">
        <nav>
            <a href="about.php">About Me</a> | 
            <a href="projects.php">Projects</a>
        </nav>
    </body>
</html>
