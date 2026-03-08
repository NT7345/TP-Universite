<?php
include 'config.php';

if(isset($_POST['submit'])){

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$age = $_POST['age'];

mysqli_query($conn, "INSERT INTO etudiants(nom,prenom,age) VALUES('$nom','$prenom','$age')");

header("Location:index.php");

}
?>

<h2>Ajouter un étudiant</h2>

<form method="POST">

Nom: <input type="text" name="nom"><br>

Prenom: <input type="text" name="prenom"><br>

Age: <input type="number" name="age"><br>

<button type="submit" name="submit">Ajouter</button>

</form>