<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "Universite";

$conn = mysqli_connect($host, $user, $password, $db);

if (!$conn) {
    die("Connexion échouée: " . mysqli_connect_error());
}
?>