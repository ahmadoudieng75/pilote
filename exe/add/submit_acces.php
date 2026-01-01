<?php

if(isset($_POST['valider'])){
$nom_gr=$_POST['nom_gr'];
$nom_module=$_POST['module'];
$date= date('y/m/d h:i:s');
$error=[];

if(empty($_POST['nom_gr']) || empty($_POST['module'])){
  $error[]="Veuillez remplir toutes les champs svp";
}
else if(!empty($_POST['nom_gr']) || !empty($_POST['module'])){


 if(count($error)==0){

 
    
    $etat=0;
               $delettable=0;

                 $requet=$bdd->prepare("Insert INTO acces(id_ac,groupe,module,date_enreg,etat,delettable)
                 
                 VALUES(:id_ac,:groupe,:module,:date_enreg,:etat,:delettable)");

                 $requet->bindValue('id_ac','',PDO::PARAM_INT);
                 $requet->bindValue('groupe',$nom_gr,PDO::PARAM_INT);
                 $requet->bindValue('module',$nom_module,PDO::PARAM_INT);
                 $requet->bindValue('date_enreg',$date);
                 $requet->bindValue('etat',$etat,PDO::PARAM_INT);
          
                 $requet->bindValue('delettable',$delettable,PDO::PARAM_INT);

                 $requet->execute() or die(print_r($requet->errorInfo()));
                 $succes="Enregistrement reussi !";
}


}
}

?>