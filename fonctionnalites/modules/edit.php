
<?php

if(isset($_GET['id'])){
    $ids=$_GET['id'];
   $nom_1="";
   $captions_1="";
   $detail_1="";
    $sql="SELECT * FROM module where id='".$ids."' and delettable=0 ";
    $exe=$bdd->query($sql);
    $row=$exe->rowCount();

    if($row!=0){
        $line=$exe->fetch(PDO::FETCH_ASSOC);
        extract($line);

        $nom_1=$line['nom_module'];
        $captions_1=$line['diminutif'];
        $detail_1=$line['detail'];
    

    }

    include('./exe/edit/edit_module.php'); 
?>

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
								<button class="btn btn-success"><a href="./?app=Modules&c=Lister"  style="color: white;"> lister tout les modules</a></button>
                                <button class="btn btn-warning">ajouter modules</button>
                              
                             
                              
                             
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
                               

                              }else if(isset($success) && $success!=""){
                                  echo "<div class='alert alert-success'> <a class='close' data-dismiss='alert' href='#'>×</a>
                        
                                  $success</div>";
                              }
                        ?>
                                </p>
								<form class="form-horizontal" method="post">
                                    <div class="control-group">
                                        <label class="control-label">Nom Module</label>
                                        <div class="controls">
                                            <input type="text"  value="<?php echo $nom_1 ?>" name="nom_module" id="required">
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label class="control-label">Diminutifs</label>
                                        <div class="controls">
                                            <input type="text" value="<?php echo $captions_1 ?>" name="diminutif" >
                                            
                                        </div>
                                    </div>
                                    <div class="control-group">
                                        <label class="control-label">Details</label>
                                        <div class="controls">
                                            <input type="text" name="detail" >
                                            
                                        </div>
                                    </div>
                                   
                                    <div class="form-actions">
                                        <input type="submit" name="valider2" value="Validate" class="btn btn-success">
                                        <input type="reset"  class="btn btn-danger">
                                    </div>
                                </form>
							</div>
						</div>			
					</div>
				</div>
            </div>

            <?php
}else{

}
?>