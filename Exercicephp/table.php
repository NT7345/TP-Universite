<?php
// pqrcourir un tqbleau avec la boucle for
for ($i=0; $i<count ($etudiants); $i++){
    echo $etudiants[$i]."</br>";
}

//ajouter des numeros
for ($i=0; $i<count ($etudiants); $i++){
    $numero=$i+1;
    echo $numero.".".$etudiants[$i]."</br>";
}

// parcourir un tableau avec la boucle while

echo "Affichage avec while </br>";
$j=0;
while ($j<count($etudiants)){
    $numero=$j+1;
    echo $numero.".".$etudiants[$j]."</br>";
    $j++;
}

//Parcourir un tableau avec la boucle Do while

echo "Affiche avec Do While </br>";
$j=0;
do{
    $numero=$j+1;
    echo $numero.".".$etudiants[$j]."</br>";
    $j++;
} while ($j<count($etudiants));

//parcourir un tableau avec la boucle Foreach

echo "Affichege avec Foreach </br>";
foreach($etudiants as $x){
    echo $x."</br>";
}
//pour la table $eleves(table associatif)
foreach ($eleves as $key=>$value){
    echo $key."=".$value."</br>";
}