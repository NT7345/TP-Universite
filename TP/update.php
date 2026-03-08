<?php
include 'config.php';

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM etudiants WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$age = $_POST['age'];

mysqli_query($conn,"UPDATE etudiants SET nom='$nom',prenom='$prenom',age='$age' WHERE id=$id");

header("Location:index.php");
}
?>

<h2>Modifier étudiant</h2>

<form method="POST">

Nom: <input type="text" name="nom" value="<?php echo $row['nom']; ?>"><br>

Prenom: <input type="text" name="prenom" value="<?php echo $row['prenom']; ?>"><br>

Age: <input type="number" name="age" value="<?php echo $row['age']; ?>"><br>

<button type="submit" name="update">Modifier</button>

</form>
