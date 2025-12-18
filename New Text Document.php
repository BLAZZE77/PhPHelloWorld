<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<h1>

    <h1> Exo 1</h1>
    <?php
        for ($i = 0; $i <= 25; $i++) {
            echo $i.'<br>';

        }
    ?>


   <h1> Exo 2</h1>
    <?php 
        $i = 25;
        while ($i >= 0 ) {
            echo $i.'<br>';
            $i--;
        }

    ?>


<h1>Exo 3</h1>

 <p><?php
    for ($i = 1; $i <= 25; $i++) {
        for ($j = 1; $j <= $i; $j++) {
            echo $j . " ";
        }
        echo "<br>";
    }
    ?></p>

<h1>Exo 4</h1>

    <?php
         $i = 0;
         $s = 0;
        for ($i = 0; $i <= 30; $i++) {
            $s= $s+$i;
        }
        echo $s;
    ?>
</h1>

<h1>Exo 5


 <?php

    function estpair($nb) {
        return $nb % 2 == 0;
    }
?>

<h1>Exo 6</h1>
    <?php 

    for ($i = 0; $i <= 20; $i++) {
        if (estpair($i)){
            echo $i;
        }
    }
    ?>


<h2>EXERCICE7</h2>
 <?php 
    $b = 3;
    $c = 6;
    $a = 0;
    function racine($b, $c, $a){
        $a = $c + $b;
        $a = sqrt($a**2);
        return $a;
    }
    echo racine($b, $c, $a);
?>


<h1> Exo 8</h1>

<?php 
      $heure = "12";

        if ($heure < 13) {
            echo "matin";
        } elseif ($heure < 18) {
            echo "apres-midi";
        }
        else {
            echo "soir";
        }
?>


<h1> Exo 9 </h1>
<?php 

        $nb = 21;
        if (estpair($nb)){
            echo "Pair";
        }
        else {
            echo "Impair";
        }

?>


<h1> Exo 10</h1>
<?php 
for ($i = 1; $i <= 100; $i++) {
    if ($i % 5 == 0 && $i %3 == 0) {
        echo "foobar <br>";
    }elseif ($i % 5 == 0) { 
        echo "foo <br>";
    }
    elseif ($i % 3 == 0) { 
        echo "bar <br>";
    }
}
?>

<h1> Exo 11</h1>
<?php
   $identitePersonne = [
         'nom' => 'Croft',
         'prenom' => 'Lara',
         'metier' => 'Archeologue',
   ];
   echo "C'est un plaisir de vous voir ".$identitePersonne['prenom']." ".$identitePersonne['nom']."!(".$identitePersonne['metier'].") ";
?>

<h1> Exo 12</h1>
<?php

    $fighters=['Zelda','Samus','Bowser','Peach','Lucina'] ;
    
    foreach($fighters as $nomfighters){
        if  (strlen($nomfighters)  == 6) {
            echo $nomfighters."<br>";
        }
    }
?>

<h1> Exo 13</h1>
<?php
$smallestnbnrcontest=[93,5,3,4,20,2,7,8,9,100] ;
$plusgrandevaleur = 100000000;

foreach($smallestnbnrcontest as $newChallengernbr){
    if  ($newChallengernbr < $plusgrandevaleur) { 
        $plusgrandevaleur = $newChallengernbr;
    }
}
echo $plusgrandevaleur;


?>



</body>
</html>