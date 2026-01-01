<div id="content-header">
    <div id="breadcrumb"> <a href="#" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a> <a href="#" class="current">Tables</a> </div>
    <h1>Lister Les Groupes</h1>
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
                 <th>#ID</th>
                    <th>Nom Complet</th>
                    <th>Email</th>
                    <th>Groupe</th>
            
                    <th>Actions</th>
                </tr>
              </thead>
              <?php  

$req_list="SELECT * FROM user where delettable='0'";
$exe_list=$bdd->query($req_list);
$row=$exe_list->rowCount();
if($row!=0){
  while($line_list=$exe_list->fetch(PDO::FETCH_ASSOC)){
    extract($line_list);
   
  

?>
              <tbody>
                <tr class="odd gradeX">
              
                <td><?php if($image!=" "){ ?>
                            <img src="./dist/img/photo/<?php echo $line_list['image']; ?>" width="50px;" height="50px;">
                            <?php }else if($line_list['image']==""){ ?>
                              <img src='../dist/img/photo/default.jpg' width='50px;' height='50px;'>
                              <?php } ?>
                        </td>
                <td><?php echo $line_list['prenom']." ".$line_list['nom'] ?></td>
                <td><?php echo $line_list['email'] ?></td>
       
                <td><?php echo $line_list['groupe'] ?></td>
                <td>
            
                    <a href="./?app=Modules&c=modifier&id=<?php echo $id ?>" class="btn btn-warning edit"><icon class="icon-pencil"></icon></a>
                    <button  type="button" class="btn btn-danger delete"><icon class="icon-trash"></icon></button>
                    <button  type="button" class="<?php if($etat==0){echo 'btn btn-danger';}else{echo'btn btn-success';} ?> state">
                           <?php 
                           if($etat==0){
                              echo"
                                desactiver
                              ";
                           }
                           elseif($etat==1){
                             echo"
                             activer
                             ";
                           }
                           ?>
                         </button>
                        
 
                        
                        </td> 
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
                    $requet="SELECT * FROM groupe where id_group='".$id."' ";
                    $exe=$bdd->query($requet);
                    $nbre=$exe->rowCount();
                    if($nbre!=0){
                
                        $req="DELETE FROM groupe where id_group='".$id."'" ;
                        $sup=$bdd->query($req);
                        echo "<script type='text/javascript'>
                       
                        window.location.href='./?app=groupe&c=Lister';
                        </script>
                        "; die();
                    }
                    else if($nbre==0){
                        echo "<script type='text/javascript'>
                        alert('Echec de la suppression');
                        window.location.href='../../?app=groupe&c=Lister';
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
           
                   $sql="SELECT etat FROM groupe where id_group='".$id."' and delettable='0'";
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
                       $up="UPDATE groupe set etat='".$etats."' where id_group='".$id."'";
                       $ex=$bdd->query($up);
                       echo "
                                 <script type='text/javascript'>
                            
                                 window.location.href='./?app=groupe&c=Lister';
                                 </script>
                                "; die();
                   }
                   elseif($row==0){
                       echo"
                       <script type='text/javascript'>
                     
                       window.location.href=./?app=groupe&c=Lister;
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




