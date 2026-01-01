<?php
if(isset($_POST['payer'])){
    $prix_paie=$_POST['paie'];
    
    $error=[];
    if(empty($_POST['paie'])){
        $error[]="Prix Non acceptable";
        echo "<script type=text/javascript>
        alert ('une champ est vide');
        window.location.href='../../?app=paiement&page=Voir';
      </script>"; exit(1);
    }


    if($classe=='collèges_1'){
        if($prix_paie!=10000){
          
        }
    }



}

?>