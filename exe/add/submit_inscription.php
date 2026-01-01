<?php
if(isset($_POST['valider_ins'])){


$annn=$_POST['annee'];
$nom=$_POST['nom'];
$prenom=$_POST['prenom'];
$date_naiss=$_POST['date_naiss'];
$lieu_naiss=$_POST['lieu_naiss'];
$sexe=$_POST['sexe'];
$tel=$_POST['tel'];
$nom_corres=$_POST['nom_corres'];
$classe=$_POST['classe'];
$mail=$_POST['mail'];
$adresee=$_POST['adresse'];
$nation=$_POST['nation'];

$error=[];

$date= date('y/m/d h:i:s');

if(empty($_POST['nom']) || empty($_POST['prenom']) || empty($_POST['date_naiss']) || empty($_POST['lieu_naiss']) || empty($_POST['sexe']) || empty($_POST['classe'])){
   $error[]="une champ est vide";
  

}
else {
  if(mb_strlen($nom) < 1 && mb_strlen($nom) >10  ){
    $error[]="Le nom de famille est invalide";
   }

   if(mb_strlen($prenom) < 2 && mb_strlen($prenom) >15  ){
    $error[]="Le prenomde l'élève est invalide";
   }

   if(mb_strlen($lieu_naiss) < 1 && mb_strlen($lieu_naiss) >10  ){
    $error[]="Lieu de Naissance";
   }

   if(mb_strlen($nom_corres) < 1 && mb_strlen($nom_corres) >10  ){
    $error[]="nom du correspondant invalide";
  }

  if(! filter_var($tel, FILTER_VALIDATE_INT)){
    $error[]="Numero invalide";
  }

  if(mb_strlen($adresee) < 1 && mb_strlen($adresee) >15  ){
    $error[]="adresse invalide";
  }





if(count($error)==0){


$req_v="SELECT effectif FROM classe where classe='".$classe."'";
$exe_v=$bdd->query($req_v);
$row_v=$exe_v->rowcount();

if($row_v<=20){

  $req_ins="SELECT matricule FROM eleve where classe='".$classe."'";
 $exe_ins=$bdd->query($req_ins);
  $row_ins=$exe_ins->rowcount();
  if($row_ins==0){
   $cpt_matricule=1;
   
  }else if($row_ins!=0){

  

  
  $cpt_matricule=$row_ins+1;


  
}
  $etat=1;
  $delettable=0;

  $requet=$bdd->prepare("Insert INTO eleve(id,matricule,nom,prenom,sexe,date_naiss,lieu_naiss,numero_corres,nom_corres,email,classe,adresse,nationnalite,etat,deletable,annee)
    
  VALUES(:id,:matricule,:nom,:prenom,:sexe,:date_naiss,:lieu_naiss,:numero_corres,:nom_corres,:email,:classe,:adresse,:nationnalite,:etat,:deletable,:annee)");

  $requet->bindValue('id','',PDO::PARAM_INT);
  $requet->bindValue('matricule',$cpt_matricule,PDO::PARAM_INT);
  $requet->bindValue('nom',$nom,PDO::PARAM_STR);
  $requet->bindValue('prenom',$prenom,PDO::PARAM_STR);
  $requet->bindValue('sexe',$sexe,PDO::PARAM_STR);
  $requet->bindValue('date_naiss',$date_naiss,PDO::PARAM_STR);
  $requet->bindValue('lieu_naiss',$lieu_naiss,PDO::PARAM_STR);
  $requet->bindValue('numero_corres',$tel,PDO::PARAM_INT);
  $requet->bindValue('nom_corres',$nom_corres,PDO::PARAM_STR); 
  $requet->bindValue('email',$mail,PDO::PARAM_STR);
  $requet->bindValue('classe',$classe,PDO::PARAM_STR);
  $requet->bindValue('adresse',$adresee,PDO::PARAM_STR);
  $requet->bindValue('nationnalite',$nation,PDO::PARAM_STR);
  $requet->bindValue('etat',$etat,PDO::PARAM_INT);
  $requet->bindValue('deletable',$delettable,PDO::PARAM_INT);
  $requet->bindValue('annee',$annn,PDO::PARAM_STR);

  $requet->execute() or die(print_r($requet->errorInfo()));
    $succes="Inscription reussi !";
   



    
              
}else{
  echo "
  <script type='text/javascript'>
  alert('non');
  window.location.href='../../?app=inscription';
  </script>
 "; die();
}
}
}

       
    
    

 }


?>