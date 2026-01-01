<?php

if(isset($_POST['valider'])){
$nom_grp=$_POST['nom_groupe'];
$caption=$_POST['diminutif_group'];
$detail=trim(htmlentities($_POST['detail']));
$date= date('y/m/d h:i:s');
$error=[];

if(empty($_POST['nom_groupe']) || empty($_POST['diminutif_group'])){
  $error[]="Veuillez remplir toutes les champs svp";
}
else if(!empty($_POST['nom_groupe']) || !empty($_POST['diminutif_group'])){

$sql="SELECT * FROM groupe where nom_group='".$nom_grp."' or caption_group='".$caption."'";
$exe=$bdd->query($sql);
$nbre=$exe->rowcount();

if($nbre!=0){
  $error[]="Groupe ou caption existe deja";
}
else if($nbre==0){
 
    
    $etat=0;
               $delettable=0;

                 $requet=$bdd->prepare("Insert INTO groupe(id_group,nom_group,caption_group,detail,etat,date_enreg,delettable)
                 
                 VALUES(:id_group,:nom_group,:caption_group,:detail,:etat,:date_enreg,:delettable)");

                 $requet->bindValue('id_group','',PDO::PARAM_INT);
                 $requet->bindValue('nom_group',$nom_grp,PDO::PARAM_STR);
                 $requet->bindValue('caption_group',$caption,PDO::PARAM_STR);
                 $requet->bindValue('detail',$detail,PDO::PARAM_STR);
                 $requet->bindValue('etat',$etat,PDO::PARAM_INT);
                 $requet->bindValue('date_enreg',$date);
                 $requet->bindValue('delettable',$delettable,PDO::PARAM_INT);

                 $requet->execute() or die(print_r($requet->errorInfo()));
                 $succes="Enregistrement reussi !";
}

}
}

?>