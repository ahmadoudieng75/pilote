     
<?php  

 if(isset($_POST['imprime'])){
    $class=$_POST['classe'];
 
?>
<div id="content-header">
    <div id="breadcrumb"> <a href="#" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a> <a href="#" class="current">Tables</a> </div>
    <h1>

    <?php 
      switch($class){
        case 'collèges_1': echo 'COLLEGE 1'; break;
        case 'collèges_2': echo 'COLLEGE 2'; break;
      }
    ?>
    </h1>
  </div>
  <div class="container-fluid">
    <div class="row-fluid">
      <div class="span12">



      <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-th"></i> </span>
          <button class="btn btn-success"><a href="./?app=Modules&c=Lister"  style="color: white;">lister tout les modules</a></button>
                                <button class="btn btn-warning"><a href="./?app=Modules" style="color: white;"> ajouter modules</a></button>
                 
                                
          </div>
          <div class="widget-content nopadding">
            <table class="table table-bordered table-striped">
              <thead>
              <tr>
                                    <th>Nmatricule de l'élèves</th>
                    <th>Nom Complet</th>
                    <th>Adresse</th>
                    <th>Date de naissance</th>
                    <th>Classe</th>
                    <th>Actions</th>
                                    </tr>
              </thead>
              <?php  

$req_list="SELECT * FROM eleve where  classe='".$class."'";
$exe_list=$bdd->query($req_list);
$row=$exe_list->rowCount();
if($row!=0){
  while($line_list=$exe_list->fetch(PDO::FETCH_ASSOC)){
    extract($line_list);
    $idss=$line_list['id'];
    $id=$line_list['matricule'];
    $classe=$line_list['classe'];
  

?>
              <tbody>
                <tr class="odd gradeX">
                <td class="state_id">
                <?php 
      switch($class){
        case 'collèges_1': echo 'CL1MAT41D'.$id; break;
        case 'collèges_2': echo 'CL2MAT41D'.$id; break;
      }
    ?>
                </td>
                    <td><?php echo $line_list['prenom']." ".$line_list['nom'] ?></td>
                    <td><?php echo $line_list['adresse'] ?></td>
                    <td><?php echo $line_list['date_naiss'] ?></td>
                    <td><?php echo $line_list['classe'] ?></td>
                    
                   
                    <td>
                    <td>
                  
                  <a href="./?app=eleves&c=Voir&id=<?php echo $line_list ['id'] ?>" class="btn btn-primary view_btn">Profil</a>
                </tr>
                <?php }} ?>
              </tbody>
            </table>
          </div>
        </div>
















      </div>
    </div>

  </div>




          
   
          
           
            <div id="myAlert" class="modal hide">
             
              <div class="modal-body">
                <p><center> Voulez-vouz supprimer le module</center></p>
              <form method="POST" >
                  <input type="hidden" name="id_up" id="id_up">
                  <div class="modal-footer" style="text-align:center;justify-content:center;">
										<button type="button" class="btn  btn-secondary" data-dismiss="modal">Non</button>
										<button name="valider" class="btn  btn-primary">Oui</button>
									</div>
              </form>
                
              </div>
              <?php
                if(isset($_POST['valider'])){

                    $id=$_POST['id_up'];
                    $requet="SELECT * FROM module where id='".$id."' ";
                    $exe=$bdd->query($requet);
                    $nbre=$exe->rowCount();
                    if($nbre!=0){
                
                        $req="DELETE FROM module where id='".$id."'" ;
                        $sup=$bdd->query($req);
                        echo "<script type='text/javascript'>
                       
                        window.location.href='./?app=Modules&c=Lister';
                        </script>
                        "; die();
                    }
                    else if($nbre==0){
                        echo "<script type='text/javascript'>
                        alert('Echec de la suppression');
                        window.location.href='../../?app=Modules&c=Lister';
                        </script>
                        "; die();
                    }
                }
                  
              ?>
              
            </div>
       
            <div id="myAlert1" class="modal hide">
             
             <div class="modal-body">
               <p><center> Voulez-vouz <strong style="color: red;"> activer/desactiver </strong>le module</center></p>
             <form method="POST" >
                 <input type="hidden" name="id_up1" id="id_up1">
                 <div class="modal-footer" style="text-align:center;justify-content:center;">
                                       <button type="button" class="btn  btn-secondary" data-dismiss="modal">Non</button>
                                       <button name="valider1" class="btn  btn-primary">Oui</button>
                                   </div>
             </form>
               
             </div>
             <?php
               if(isset($_POST['valider1'])){

                   $id=$_POST['id_up1'];
           
                   $sql="SELECT etat FROM module where id='".$id."' and delettable='0'";
                   $exe=$bdd->query($sql);
                   $row=$exe->rowcount();
                   if($row!=0){
                       $line=$exe->FETCH(PDO::FETCH_ASSOC);
                       extract($line);
                       $etat=$line['etat'];
                       if($etat==1){
                         $etats=0;
                         $message="module desactiver";
                       }
                       elseif($etat==0){
                         $etats=1;
                         $message="module activer";
                       
                       }
                       $up="UPDATE module set etat='".$etats."' where id='".$id."'";
                       $ex=$bdd->query($up);
                       echo "
                                 <script type='text/javascript'>
                            
                                 window.location.href='./?app=Modules&c=Lister';
                                 </script>
                                "; die();
                   }
                   elseif($row==0){
                       echo"
                       <script type='text/javascript'>
                     
                       window.location.href=./?app=Modules&c=Lister;
                       </script>
                       "; die();
                   }
               
               
            
               }
                 
             ?>
             
           </div>
      
       
        

       






  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js"></script>
  <script>
              $(document).ready(function(){
	$(document).on('click', '.delete', function(){
		var id=$(this).val();

 
		$('#myAlert').modal('show');
         

    $tr= $(this).closest('tr');

    var data= $tr.children("td").map(function() {
       return $(this).text();
    }).get();

    console.log(data);

    $('#id_up').val(data[0]);
    alert.console(data);


	});
});
            </script>


<script>
              $(document).ready(function(){
	$(document).on('click', '.state', function(){
		var id=$(this).val();

 
		$('#myAlert1').modal('show');
         

    $tr= $(this).closest('tr');

    var data= $tr.children("td").map(function() {
       return $(this).text();
    }).get();

    console.log(data);

    $('#id_up1').val(data[0]);
    alert.console(data);


	});
});
            </script>

<?php } ?>










































