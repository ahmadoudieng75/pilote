

<?php   
if(isset($_GET['id'])){
$ids=$_GET['id'];


?>


<div class="content-wrapper">
<div class="row">
<div class="col-lg-12 stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title"><a href="./?app=Modules&c=Lister" class="btn btn-success" >Ajouter</a></h4>
                   
                    <div class="table-responsive">
                      <table class="table table-bordered">
                       
                    
                        <tbody>
                        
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


<?php
}elseif(!isset($_GET['id'])){
    echo "
        <script type='text/javascript'>
         alert('Enregistrement reussi');
        window.location.href='../../?app=Modules';
        </script>
        "; die();
}