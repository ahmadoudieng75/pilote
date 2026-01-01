<?php


if(isset($_POST['valider'])){


$nom_module=$_POST['nom_module'];
$caption=$_POST['diminutif'];
$detail=trim(htmlentities($_POST['detail']));
$date= date('y/m/d h:i:s');
$error=[];

if(empty($_POST['nom_module']) || empty($_POST['diminutif'])){
   $error[]="Veuillez remplir toutes les champs svp";
}
else if(!empty($_POST['nom_module']) || !empty($_POST['diminutif'])){
    $req="SELECT nom_module,diminutif FROM module where nom_module='".$nom_module."' or diminutif='".$caption."'";
    $exe=$bdd->query($req);
    $nbre=$exe->rowCount();

    if($nbre!=0){
       $error[]="module ou caption existe deja";
    }
    else if($nbre==0){
        if(count($error)==0){

        
        $dossier='./fonctionnalites/'.$nom_module;

        if(!is_dir($dossier)){
            mkdir($dossier);
            
            $fp=fopen($dossier.'/add.php',"a+");
            $fp=fopen($dossier.'/edit.php',"a+"); 
            $fp=fopen($dossier.'/list.php',"a+"); 
            $fp=fopen($dossier.'/view.php',"a+"); 
            $fp=fopen($dossier.'/index.php',"a+");
            
            
            
           
            $dosadd='./exe/add/';
            if(!is_dir($dosadd)){
                mkdir($dosadd);
            }
            $fp=fopen($dosadd.'submit_'.$nom_module.'.php','a+');
           
            $dosedit='./exe/edit/';
            if(!is_dir($dosedit)){
                mkdir($dosedit);
            }
            $fp=fopen($dosedit.'edit_'.$nom_module.'.php','a+');
           
            $dosstate='./exe/state/';
            if(!is_dir($dosstate)){
                mkdir($dosstate);
            }
            $fp=fopen($dosstate.'state_'.$nom_module.'.php','a+');
          
            $dosdelete='./exe/delete/';
            if(!is_dir($dosdelete)){
                mkdir($dosdelete);
            }
            $fp=fopen($dosdelete.'delete_'.$nom_module.'.php','a+');



            $texte='
                   <?php 
                   $p=isset($_GET["c"])? $_GET["c"]: "Ajouter";
                   switch($p){
                       case "Ajouter": include("'.$dossier.'/add.php"); break;
                       case "Modifier": include("'.$dossier.'/edit.php"); break;
                       case "Lister": include("'.$dossier.'/list.php"); break;
                       case "Voir": include("'.$dossier.'/view.php"); break;
                       default :
                         include(./fonctionnalites/module/404.php);
                       
                   }
                   ?>
                 ';

                 $fichier=fopen($dossier.'/index.php',"w+");
                 fwrite($fichier,$texte);
                 fclose($fichier);



                 $url="./?app=".$nom_module;
             
                 $etat=0;
                 $delettable=0;
  
                   $requet=$bdd->prepare("Insert INTO module(id,nom_module,diminutif,detail,nom_dossier,url,etat,date_enreg,delettable)
                   
                   VALUES(:id,:nom_module,:diminutif,:detail,:nom_dossier,:url,:etat,:date_enreg,:delettable)");
  
                   $requet->bindValue('id','',PDO::PARAM_INT);
                   $requet->bindValue('nom_module',$nom_module,PDO::PARAM_STR);
                   $requet->bindValue('diminutif',$caption,PDO::PARAM_STR);
                   $requet->bindValue('detail',$detail,PDO::PARAM_STR);
                   $requet->bindValue('url',$url,PDO::PARAM_STR);
                   $requet->bindValue('nom_dossier',$dossier,PDO::PARAM_STR);
                   $requet->bindValue('etat',$etat,PDO::PARAM_INT);
                   $requet->bindValue('date_enreg',$date);
                   $requet->bindValue('delettable',$delettable,PDO::PARAM_INT);
  
                   $requet->execute() or die(print_r($requet->errorInfo()));
                  $succes="Enregistrement reussi !";
                }
            }

    }
   
}
}


?>