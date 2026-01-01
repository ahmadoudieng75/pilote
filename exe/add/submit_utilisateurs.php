<?php
if(isset($_POST['valider'])){

$nom=$_POST['nom'];
$prenom=$_POST['prenom'];
$mail=$_POST['mail'];
$mot_pass1=$_POST['mot_pass1'];
$mot_pass2=$_POST['mot_pass2'];
$groupe=$_POST['groupe'];
$error=[];


$date= date('y/m/d h:i:s');

if(empty($_POST['nom']) || empty($_POST['prenom']) || empty($_POST['mail']) || empty($_POST['mot_pass1']) || empty($_POST['groupe']) || empty($_POST['mot_pass2'])){

    $error[]="une champ est vide";
}
else if(!empty($_POST['nom']) || !empty($_POST['prenom']) || !empty($_POST['mail']) || !empty($_POST['mot_pass1']) || !empty($_POST['group']) || !empty($_POST['mot_pass2'])){

$sql="SELECT email FROM user where email='".$mail."' ";
$exe=$bdd->query($sql);
$nbre=$exe->rowcount();

if($nbre!=0){
 
  $error[]="utilisateurs existe deja";
}
else if($nbre==0){
 if($mot_pass1!=$mot_pass2){

$error[]="les mot de passe sont pas identique";
 }else if($mot_pass1==$mot_pass2){
  $etat=0;
  $delettable=0;
  $connect=0;
  $cle_activ=0;

  $cible='.//dist/img/photo/';
  $extensions=array('.jpg','.gif','.jpeg','.png','.JPG','.GIF','.JPEG','.PNG');
  $extension=strrchr($_FILES['photo']['name'],'.');
  $nom_file=$_FILES['photo']['name'];
  $taille=$_FILES['photo']['size'];
  $tmp=$_FILES['photo']['tmp_name'];
  if((strstr($nom_file,"."))!=""){
    if(!in_array($extension,$extensions)){
      $erreur="Extensions Non autorises";

 
    }else if(!isset($erreur)){
      //formatage du nom fichier
       if(move_uploaded_file($_FILES['photo']['tmp_name'],$cible.$nom_file)){
        
       
    
    
  
    $requet=$bdd->prepare("Insert INTO user(id_user,nom,prenom,email,password,image,date_enreg,groupe,connect,etat,cle_activation,delettable)
    
    VALUES(:id_user,:nom,:prenom,:email,:password,:image,:date_enreg,:groupe,:connect,:etat,:cle_activation,:delettable)");

    $requet->bindValue('id_user','',PDO::PARAM_INT);
    $requet->bindValue('nom',$nom,PDO::PARAM_STR);
    $requet->bindValue('prenom',$prenom,PDO::PARAM_STR);
    $requet->bindValue('email',$mail,PDO::PARAM_STR);
    $requet->bindValue('password',md5($mot_pass1),PDO::PARAM_STR);
    $requet->bindValue('image',$nom_file,PDO::PARAM_STR);
    $requet->bindValue('date_enreg',$date);
    $requet->bindValue('groupe',$groupe,PDO::PARAM_INT);
    $requet->bindValue('connect',$connect,PDO::PARAM_INT);
    $requet->bindValue('etat',$etat,PDO::PARAM_INT);
    $requet->bindValue('cle_activation',$cle_activ,PDO::PARAM_STR);
    $requet->bindValue('delettable',$delettable,PDO::PARAM_INT);

    $requet->execute() or die(print_r($requet->errorInfo()));

   $succes="Enregistrement reussi";
  }
 }
}
}
}

}
}

?>