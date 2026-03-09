<?php
$host = "localhost";
$user = "root";
$password = "root"; 
$dbname = "GlowDress"; 
$port = 8889; 
$conn = new mysqli($host, $user, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Erreur connexion : " . $conn->connect_error);
}
?>