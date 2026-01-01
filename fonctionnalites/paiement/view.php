
<?php  
if(isset($_POST['valider_paie'])){
  $classes=$_POST['classe'];
  $num_eleve=$_POST['numero'];
    
    $res_d="SELECT * FROM eleve where classe='".$classes."' and matricule='".$num_eleve."'";
    $exe_d=$bdd->query($res_d);
    $row_d=$exe_d->rowCount();
    if($row_d==0){
      echo"
      <script src='./js/sweetalert.min.js'></script>
      <script>
        swal({
        title: 'Inscription reussi !',
        text: 'enregistrement reussi',
        icon: 'success',
        button: 'Ok',
      });
     
      
      </script>
      <center><button class='btn btn-success' style='margin-top:10%;width:320px;height:55px;'>Retour</button></center>
      ";
      

}else if($row_d!=0){
     $line_d=$exe_d->fetch(PDO::FETCH_ASSOC);
     extract($line_d);

   ?>
 <form  method="post" action="./exe/add/submit_paiement.php">
<div id="content-header">

  <input type="hidden" name="id_el" value="<?php echo $line_d['id'] ?>">
  <input type="hidden" name="annee" value="<?php echo $ann ?>">
    <div id="breadcrumb"> <a href="index.html" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
  </div>
 
  <div class="container-fluid">
  <div class="quick-actions_homepage">
  
    <ul class="quick-actions">
    <?php  

$req_mo="SELECT * FROM mois where ouv='1'";
$exe_mo=$bdd->query($req_mo);

$row_mo=$exe_mo->rowCount();
if($row_mo!=0)
{

 $line_mo=$exe_mo->fetch(PDO::FETCH_ASSOC);
 extract($line_mo);
 $cpt_m=$line_mo['id'];
$cpt=0;
  
  do{
    $req_mm="SELECT * FROM mois where id='".$cpt_m."'";
    $exe_mm=$bdd->query($req_mm);
     $line_mm=$exe_mm->fetch(PDO::FETCH_ASSOC);
     extract($line_mm);
     $cpt++;
     $cpt_m=$line_mm['id']+1;
     $nom_mm=$line_mm['mois'];
     if($cpt_m>12){
        $cpt_m=1;
     }
      
  

?>
<style>

.cal{
align-items: center;
font-size: 30px;
background:green;
width: 200px;
}
.ca{
font-size: 40px;
}
</style>
<?php
       $req_p="SELECT * FROM paiement where id_eleve='".$line_d['id']."' and  mois_paie='".$line_mm['mois']."'";
       $exe_p=$bdd->query($req_p);
       $row_p=$exe_p->rowCount();
       if($row_p==0){
        echo"
     
        <li style='background:#808080'><label>
                
        </label>
        <input type='checkbox'  name='go[]' value='".$line_mm['mois']."' />
       
        <label class='cal'><h5 style='color:white'>".$line_mm['mois']." <icon class='icon-calendar ca'></icon></h5>
       
        </li>
        ";
       }else{
        echo "
        <li style='background:green;color:white;'><label>
             <p><u>deja payer</u></p>
        </label>



        <label><h5>".$line_mm['mois']." </h5></li>
        ";
       }
?>


<?php 
  }while($cpt<9);
 
}


?>














    
  



                
                 
            
          
        </ul>
   </div>
  <div class="row-fluid">
      <div class="widget-box">
    
        <div class="widget-content">
          <div class="row-fluid">
           
            <div class="span4">
            <h3 class="mb-2">Information de l'élèves</h3>
                        <p class="mb-1" style="font-size: 15px;"><strong >Nom :</strong> <?php echo $line_d['nom'] ?></p>
                        <p class="mb-1"  style="font-size: 15px;"><strong>Prénom :</strong> <?php echo $line_d['prenom'] ?></p>
                        <p class="mb-1"  style="font-size: 15px;"><strong>Sexe :</strong> <?php echo $line_d['sexe'] ?></p>
                       
                        
                        <p class="mb-1"  style="font-size: 15px;"><strong>N° Matricule  :</strong>
                        <?php 
                           switch($line_d['classe']){
                            case 'collèges_1': echo 'EDUCC1N'.$line_d['matricule']; break;
                            case 'collèges_2': echo 'EDUCC2N'.$line_d['matricule']; break;
                           }
                           
                        ?>
                    </p>
                        <p class="mb-1" style="font-size: 15px;" ><strong>Classe :</strong> <?php echo $line_d['classe'] ?></p>


                  
                      
            </div>

            <div class="span4">

            <div class="" style="justify-content:center;align-items:center;text-align:center;">
            <div class="profile-cover bg-dark position-relative mb-4">
                    <div class="user-profile-avatar shadow position-absolute top-50 start-0 translate-middle-x">
                               <input type="number" name="prix" value="<?php
                                    switch($classe){
                                      case 'collèges_1': echo '12 000' ; break;
                                      case 'collèges_2': echo '14 000' ; break;
                                    }
                                 ?>
                               " placeholder="  
                               <?php
                                    switch($classe){
                                      case 'collèges_1': echo '12 000 MRU ' ; break;
                                      case 'collèges_2': echo '14 000 MRU' ; break;
                                    }
                                 ?>
                               " style="height:45px;width:350px;">
                
                    </div>
                  </div>
              
                       <input type="submit"  name="payer"   value="Effectuer le paiement" class="btn btn-success edit">
                       </form>  
                         <p style="text-align: center;"><strong>Année Scolaires: 2020-2021</strong></p>
                     
                      </div>
            </div>
               
          </div>
        </div>
      </div>
    </div>
  </div>

<?php }} ?>



