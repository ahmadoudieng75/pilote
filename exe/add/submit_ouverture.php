<?php
if(isset($_POST['valider2'])){



$mois=$_POST['mois'];
$error=[];
if(empty($_POST['mois'])){
   $error[]="une champ est vide";
}
else{

$sql="SELECT ouv FROM mois where mois='".$mois."' ";
$exe=$bdd->query($sql);
$nbre=$exe->rowcount();

if($nbre!=0){
    $line=$exe->FETCH(PDO::FETCH_ASSOC);
        extract($line);
        $etat=$line['ouv'];
 
     
 
          $up="UPDATE mois set ouv='0' where mois!='".$mois."' ";
        $ex=$bdd->query($up);

          $req_up="UPDATE mois set ouv='1' where mois='".$mois."'";
          $exe_up=$bdd->query($req_up);


           
       $succes="Reussi !";
        }

else if($nbre==0){
 
   $error[]="Echec de fixation d'ouvertures";
}

}

}
?>