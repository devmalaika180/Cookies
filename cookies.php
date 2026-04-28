<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookies</title>
</head>
<body>
   <h1>Cookies</h1> 
   <?php
   setcookie("user", "Malaika", time() + 3600, "/");

   //Access Cookie
   if(isset($_COOKIE['user'])){
    echo "Welcome " .$_COOKIE['user'];    
    }

    //Delete Cookie
    setcookie("user", "", time() - 3600);
   ?>
</body>
</html>