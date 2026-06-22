<?php

$name = $_POST["name"];
$email = $_POST["email"];
$message = $_POST["message"];

echo "<!DOCTYPE html>";
echo "<html>";
echo "<head>";
echo "<title>Contact Result</title>";

echo "<style>
body{
    background:black;
    color:white;
    font-family:Arial;
    text-align:center;
    padding:50px;
}

h1{
    color:red;
}

.container{
    background:#111;
    border:2px solid darkred;
    padding:30px;
    width:500px;
    margin:auto;
    border-radius:10px;
}

a{
    color:red;
    text-decoration:none;
    font-size:20px;
}

a:hover{
    color:white;
}
</style>";

echo "</head>";
echo "<body>";

echo "<div class='container'>";

echo "<h1>MESSAGE RECEIVED</h1>";

echo "<p><strong>Name:</strong> " . htmlspecialchars($name) . "</p>";
echo "<p><strong>Email:</strong> " . htmlspecialchars($email) . "</p>";
echo "<p><strong>Message:</strong> " . htmlspecialchars($message) . "</p>";

echo "<br>";

echo "<a href='index.html'>Return to Home</a>";

echo "</div>";

echo "</body>";
echo "</html>";

?>