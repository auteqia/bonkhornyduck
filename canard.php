<?php
$canard = file_get_contents('https://apikokwak.auteqia.garden/canard/'.$_GET['numero']);
//$ducks= json_decode(file_get_contents("http://dev.h2prog.com/API_TEST/formations"));

$canard = str_replace("https://apikokwak.auteqia.garden/", "", $canard);
$canard = json_decode($canard);

//var_dump($ducks);

ob_start();
?>
<link rel="stylesheet" href="main.css">



<?php 

echo '
<div class="card-allonge-name">
<h1><p> Canard '.$canard->libelle.' </p></h1>
</div>
<img src="'.$canard->image.'" class="card-allonge-image" />

<div>
   
</div>
<div>
    
</div>
 


<table class="table">
    <tr>
        
        <td> Nom </td>
        <td> Nom Latin </td>
        <td> Alimentation </td>
        <td> Habitat </td>
        <td> Catégorie </td>
    </tr>

        
    <tr>
   

    
    <td>'. $canard->libelle .'</td>
    <td>'.$canard->libelle2.' </td>
    <td>'.$canard->alimentation.'</td>
    <td>'.$canard->habitat.'</td>
    <td><a href="canardsCategorie.php?categorie='.$canard->categorie.'">'.$canard->categorie.'</a></td>

    </tr>
    </table>';
 ?>




<?php
$content = ob_get_clean();
require_once('template.php');
?>
