<?php
if(isset($_POST['valider2'])){



$anne=$_POST['anne'];

if(empty($_POST['anne'])){
    echo "<script type=text/javascript>
      alert ('une champ est vide') 
      window.location.href='../../?app=scolaires';
    </script>"; exit(1);
}
else{

$sql="SELECT annee FROM configuration where annee='".$anne."' ";
$exe=$bdd->query($sql);
$nbre=$exe->rowcount();

if($nbre!=0){
    echo "<script type=text/javascript>
    alert ('annér existe deja') 
    window.location.href='../../?app=scolaires';
  </script>"; exit(1);
}
else if($nbre==0){
 
    $ouv='null';
    $etat=0;
            

                 $requet=$bdd->prepare("Insert INTO configuration(id,annee,ouv,etat)
                 
                 VALUES(:id,:annee,:ouv,:etat)");

                 $requet->bindValue('id','',PDO::PARAM_INT);
                 $requet->bindValue('annee',$anne,PDO::PARAM_STR);
                 $requet->bindValue('ouv',$ouv,PDO::PARAM_STR);  
                 $requet->bindValue('etat',$etat,PDO::PARAM_INT);
         

                 $requet->execute() or die(print_r($requet->errorInfo()));
                 echo "
                 <script type='text/javascript'>
                 alert('Enregistrement reussi');
                 window.location.href='../../?app=scolaires';
                 </script>
                "; die();
}

}

}
?>