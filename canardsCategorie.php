<?php
$canards = file_get_contents('https://apikokwak.auteqia.garden/canards/'.$_GET['categorie']);

$canards = str_replace("https://apikokwak.auteqia.garden/", "", $canards);
$canards = json_decode($canards);

//var_dump($canards);

ob_start();
?>

<link rel="stylesheet" href="main.css">

<h1 class="centre">Quelques petits canards <?= $_GET['categorie']; //faire du filtrage avec !empty ?> </h1>
<?php 

foreach ($canards as $canard){ 
    //foreach ($canards as $key => $canard){ 
    //var_dump(0%2==0);
   // if($key%2==0){
    //    echo "<section class='container'>";
    //}
 


echo '
    <section class="container">
    <div class="card">
        <img src="'.$canard->image.'" class="card-image">
        <h2> Canard '.$canard->libelle.' </h2>
        <p> '.$canard->libelle2.'text </p>
        <a href="canard.php?numero='.$canard->id.'">En savoir plus</a>
    </div>
    </section>';

    //if($key%4==0){
    //    echo "</section>";
        
     //   }
    
}

?>

<?php
$content = ob_get_clean();
require_once('template.php');
?>
