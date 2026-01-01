
<div id="content-header">
				<div id="breadcrumb">
				<a href="index.html" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
				<a href="#">Form elements</a>
				<a href="#" class="current">Validation</a>
				</div>
                <h1>GESTION DE PAIEMENT</h1>
			</div>

            <div class="container-fluid">
				<div class="row-fluid">
					<div class="span12">

                    <div class="widget-title">
								<span class="icon">
									<i class="icon-info-sign"></i>									
								</span>
								<button class="btn btn-success"><a href="./?app=Modules&c=Lister"  style="color: white;"> lister tout les modules</a></button>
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
								<form class="form-horizontal" method="post" action="./?app=paiement&c=Voir">
                                  
                                <div class="control-group">
                <label class="control-label">Classes</label>
                <div class="controls">
                  <select name="classe">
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

              <div class="control-group">
                                        <label class="control-label">Veuillez saisir le matricule</label>
                                        <div class="controls">
                                            <input type="text" name="numero" id="required">
                                        </div>
                                    </div>
                                   
                                   
                                    <div class="form-actions">
                                        <input type="submit" name="valider_paie" value="Validate" class="btn btn-success">
                                        <input type="reset"  class="btn btn-danger">
                                    </div>
                                </form>
							</div>
						</div>			
					</div>
				</div>
            </div>
            

   


  






















