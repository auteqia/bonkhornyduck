<?php
$canards = file_get_contents('https://apikokwak.auteqia.garden/canards');
//$canards= json_decode(file_get_contents("http://dev.h2prog.com/API_TEST/formations"));

//$canards = str_replace("http://localhost/APIkokwak/API/", "", $canards);
$canards = json_decode($canards);


//var_dump($canards);

ob_start();
?>



<link rel="stylesheet" href="main.css">



<h1 class="centre">Quelques petits canards </h1>

<?php 

foreach ($canards as $canard){ 


echo '
    <section class="container">
    <div class="card">
        <img src="'.$canard->image.'" class="card-image" >
        <h2> Canard '.$canard->libelle.' </h2>
        <p> '.$canard->libelle2.' </p>
        <a href="canard.php?numero='.$canard->id.'">En savoir plus</a>
    </div>
    </section>';

  
}

?>














<?php
$content = ob_get_clean();
require_once('template.php');
?>

		
