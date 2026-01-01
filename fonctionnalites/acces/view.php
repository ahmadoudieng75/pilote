
<?php   
if(isset($_GET['id'])){
$ids=$_GET['id'];


?>




<div class="content-wrapper"> 

<div class="content">
<div class="row">
        <div class="col-lg-12">
          <div class="card card-outline">
            <div class="card-header bg-blue">
              <h5 class="text-white m-b-0">Formulaire d'ajout<a href="./?app=Modules&c=Lister" class="btn btn-success" >Ajouter</a></h5>
            </div>
            <div class="card-body">
    <!-- Content Header (Page header) -->
 
    
    <!-- Main content -->
    <div class="content">

      
      <div class="info-box">
      <h4 class="text-black">Data Table</h4>
      <p>Data Table With Full Features</p>
  
                 
      <div class="table-responsive">
                  <table id="example1" class="table table-bordered table-striped">
                  <tbody>
                <thead>
                     <?php 
                     $sql="SELECT * FROM module where id='".$ids."'";
                     $exe=$bdd->query($sql);
                     $row=$exe->rowcount();
                     if($row!=0){
                    $line=$exe->FETCH(PDO::FETCH_ASSOC);
                    extract($line);
                    $nom=$line['nom_module'];
                    $captions=$line['diminutif'];
                    $detail=$line['detail'];
                    $url=$line['url'];
                    $date=$line['date_enreg'];
                

                    
                    


                     }
                     else if($row==0){
                        echo "
                        <script type='text/javascript'>
                         alert('Pas D'enregistrement');
                        window.location.href='../../?app=Modules';
                        </script>
                        "; die();
                     }
                     ?>
                     <tr><td><strong> Nom: </strong><?php echo $nom ?></td></tr>
                     <tr><td><strong> Captions: </strong><?php echo $captions ?></td></tr>
                     <tr><td><strong> Details: </strong><?php echo $detail ?></td></tr>
                     <tr><td><strong> Url: </strong><?php echo $url ?></td></tr>
                     <tr><td><strong> Date: </strong><?php echo $date ?></td></tr>
            
                     </tbody>
              </table>
                  </div>

    

    </div>
</div>
                            </div>
                            </div>

                            </div>
                            </div>
                            </div>
                            </div>
                            </div>
                          
                            

<?php
}elseif(!isset($_GET['id'])){
    echo "
        <script type='text/javascript'>
         alert('Enregistrement reussi');
        window.location.href='../../?app=Modules';
        </script>
        "; die();
}

?>

