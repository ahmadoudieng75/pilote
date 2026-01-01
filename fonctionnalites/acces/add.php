


   <?php include('./exe/add/submit_acces.php'); ?>
<div id="content-header">
				<div id="breadcrumb">
				<a href="index.html" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
				<a href="#">Form elements</a>
				<a href="#" class="current">Validation</a>
				</div>
                <h1>Ajouter Un Module</h1>
			</div>

            <div class="container-fluid">
				<div class="row-fluid">
					<div class="span12">

                    <div class="widget-title">
								<span class="icon">
									<i class="icon-info-sign"></i>									
								</span>
								<button class="btn btn-success"><a href="./?app=acces&c=Lister"  style="color: white;"> lister tout les modules</a></button>
                                <button class="btn btn-warning">ajouter modules</button>
                                <button class="btn btn-danger"><a href="./?app=Modules&c=Lister"  style="color: white;">supprimer modules</a></button>
                             
                              
                             
							</div>
							<div class="widget-content nopadding">
                                <p>
                                <?php
                              if(isset($error) && count($error)!=0){
                                
                                echo" <div class='alert alert-error alert-block'> <a class='close' data-dismiss='alert' href='#'>×</a>
                              
                                ";
                                foreach($error as $errors){
                                    echo ' <p>'.$errors.'</p><br>  ';
                                  
                                }
                                
                                echo"</div>";
                               

                              }else if(isset($succes) && $succes!=""){
                                  echo "<div class='alert alert-success'> <a class='close' data-dismiss='alert' href='#'>×</a>
                        
                                  $succes</div>";
                              }
                        ?>
                                </p>
								<form class="form-horizontal" method="post">
                                <div class="control-group">
                <label class="control-label">Modules</label>
                <div class="controls">
                  <select name="module">
                  <?php
                  $req="SELECT * FROM module where etat=1 order by nom_module asc";
                  $exe=$bdd->query($req);
                  $row=$exe->rowcount();
                   if($row!=0){
                     while($line=$exe->fetch(PDO::FETCH_ASSOC)){
                       extract($line);
                       $ids=$line['id'];
                       $nom=$line['nom_module'];
                       echo"
                         <option value='$ids'>
                         $nom
                         </option>
                         
                       ";
                     }
                   }
                  ?>

                  </select>
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Groupe</label>
                <div class="controls">
                  <select name="nom_gr">
                   
<?php
                  $req_gr="SELECT * FROM groupe where etat=1 order by nom_group asc";
                  $exe_gr=$bdd->query($req_gr);
                  $row_gr=$exe_gr->rowcount();
                   if($row_gr!=0){
                     while($line_gr=$exe_gr->fetch(PDO::FETCH_ASSOC)){
                       extract($line_gr);
                       $ids=$line_gr['id_group'];
                       $nom=$line_gr['nom_group'];
                       echo"
                         <option value='$ids'>
                         $nom
                         </option>
                         
                       ";
                     }
                   }
                  ?>
                  </select>
                </div>
              </div>
                                   
                                   
                                   
                                    <div class="form-actions">
                                        <input type="submit" name="valider" value="Validate" class="btn btn-success">
                                        <input type="reset"  class="btn btn-danger">
                                    </div>
                                </form>
							</div>
						</div>			
					</div>
				</div>
            </div>
























