 
 
   <?php include('./exe/add/submit_utilisateurs.php'); ?>
<div id="content-header">
				<div id="breadcrumb">
				<a href="index.html" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a>
				<a href="#">Form elements</a>
				<a href="#" class="current">Validation</a>
				</div>
               
			</div>

            <div class="container-fluid">
				<div class="row-fluid">
                <div class="span8">
                    
        <div class="widget-box">
          <div class="widget-title"> <span class="icon"> <i class="icon-align-justify"></i> </span>
            <h5>Personal-info</h5>
            <div class="widget-title">
								<span class="icon">
									<i class="icon-info-sign"></i>									
								</span>
								<button class="btn btn-success"><a href="./?app=utilisateurs&c=Lister"  style="color: white;"> lister tout les modules</a></button>
                                <button class="btn btn-warning">ajouter modules</button>
                                <button class="btn btn-danger"><a href="./?app=Modules&c=Lister"  style="color: white;">supprimer modules</a></button>
                             
                              
                             
							</div>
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
            <form  method="POST" class="form-horizontal" enctype="multipart/form-data">
              <div class="control-group">
                <label class="control-label">Nom :</label>
                <div class="controls">
                  <input type="text" class="span11" name="nom" placeholder="First name" />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Prènom :</label>
                <div class="controls">
                  <input type="text" class="span11" name="prenom" placeholder="Last name" />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Email</label>
                <div class="controls">
                  <input type="text" name="mail" class="span11" placeholder="Enter Password"  />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Mot de passe :</label>
                <div class="controls">
                  <input type="password" name="mot_pass1" class="span11" placeholder="Company name" />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Confirmation Mot de passe :</label>
                <div class="controls">
                  <input type="password" name="mot_pass2" class="span11" />
             </div>
              </div>
              <div class="control-group">
                <label class="control-label">Image</label>
                <div class="controls">
                  <input type="file" name="photo" />
                </div>
              </div>
              <div class="control-group">
                <label class="control-label">Groupe</label>
                <div class="controls">
                  <select name="groupe">
                  <?php
                  $req="SELECT * FROM groupe where etat=1 order by nom_group asc";
                  $exe=$bdd->query($req);
                  $row=$exe->rowcount();
                   if($row!=0){
                     while($line=$exe->fetch(PDO::FETCH_ASSOC)){
                       extract($line);
                       $ids=$line['id_group'];
                       $nom=$line['nom_group'];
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
				</div>
            </div>


 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 
 