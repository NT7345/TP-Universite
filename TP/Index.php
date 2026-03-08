<?php
include 'config.php';
$result = mysqli_query($conn, "SELECT * FROM etudiants");
?>

<h2>Liste des étudiants</h2>

<a href="create.php">Ajouter un étudiant</a>

<table border="1">
<tr>
<th>ID</th>
<th>Nom</th>
<th>Prénom</th>
<th>Age</th>
<th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['nom']; ?></td>
<td><?php echo $row['prenom']; ?></td>
<td><?php echo $row['age']; ?></td>

<td>
<a href="update.php?id=<?php echo $row['id']; ?>">Modifier</a>
<a href="delete.php?id=<?php echo $row['id']; ?>">Supprimer</a>
</td>
</tr>

<?php } ?>

</table>