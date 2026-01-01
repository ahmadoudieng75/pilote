 <!-- [ breadcrumb ] start -->
 <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">Form Elements</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.html"><i class="feather icon-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#!">Form Components</a></li>
                            <li class="breadcrumb-item"><a href="#!">Form Elements</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ breadcrumb ] end -->













                <!-- [ Main Content ] start -->
                <div class="row">
            <div class="col-sm-12">
                <div class="card">
                
                    <div class="card-body">
                        <form method="POST" >
                            <div class="row">
                            <div class="col-sm-4">
                                    <div class="form-group">
                                    <select class="form-control" name="classe">
                                        <option value="null">Selectionnez votre classe</option>
                  <?php
                  $req_c="SELECT * FROM classe where etat=1 order by classe asc";
                  $exe_c=$bdd->query($req_c);
                  $row_c=$exe_c->rowcount();
                   if($row_c!=0){
                     while($line_c=$exe_c->fetch(PDO::FETCH_ASSOC)){
                       extract($line_c);
                       $ids_c=$line_c['id'];
                       $nom_c=$line_c['classe'];
                       echo"
                         <option>
                         $nom_c
                         </option>
                         
                       ";
                     }
                   }
                  ?>
                </select>
                                    </div>
                                </div>
                               
                              
                            
                            </div>
                            <button type="submit" name="valider" class="btn  btn-primary" >Imprimer</button>
                        </form>
                    </div>
                </div>
















	
	

                  
					

		






<?php 

if(isset($_POST['valider'])){
$classe=$_POST['classe'];
?>
                      <!-- [ stiped-table ] start -->

                      <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                    <div class="d-flex align-items-center">
            
                    <form class="ms-auto position-relative">
                      <div class="position-absolute top-50 translate-middle-y search-icon px-3"><ion-icon name="search-sharp"></ion-icon></div>
                      <input class="form-control ps-5" type="text" placeholder="Rechercher">
                    </form>
                </div>
                    </div>
                    <div class="card-body table-border-style">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                    <th>NOM</th>
                    <th>PRENOM</th>
                    <th>SEXE</th>
                    <th>DATE NAIS.</th>
                    <th>LIEU NAIS.</th>
                    <th>MATRICULE</th>
                    <th>CLASSE</th>
                    <th>ACTION</th>
                                    </tr>
                                </thead>
                                <?php  

$req_list="SELECT * FROM eleve where classe='".$classe."'";
$exe_list=$bdd->query($req_list);
$row=$exe_list->rowCount();
if($row!=0){
  while($line_list=$exe_list->fetch(PDO::FETCH_ASSOC)){
    extract($line_list);
    $id=$line_list['id'];
  

?>
                                <tbody>
                                    <tr>
                            
                    <td><?php echo $line_list['nom'] ?></td>
                    <td><?php echo $line_list['prenom'] ?></td>
                    <td><?php echo $line_list['sexe'] ?></td>
                    <td><?php echo $line_list['date_naiss'] ?></td>
                    <td><?php echo $line_list['lieu_naiss'] ?></td>
                    <td><?php 
                          switch($classe){
                            case 'collèges_1': echo '41CO1L'.$line_list['matricule']; break;
                            case 'collèges_2': echo '41CO2L'.$line_list['matricule']; break;
                          }
                    ?></td>
                         <td><?php echo $line_list['classe'] ?></td>
                    <td><a  href="./?app=eleves&page=Voir&id=<?php echo $id ?>"  class="btn btn-primary edit" >Details</button>
              
 
                        
                        </td> 
                                    </tr>
                                    <?php }} ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
       
<?php } ?>


            </div>


