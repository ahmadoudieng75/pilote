<div id="content-header">
    <div id="breadcrumb"> <a href="index.html" title="Go to Home" class="tip-bottom"><i class="icon-home"></i> Home</a></div>
  </div>
  <div class="container-fluid">
   	<div class="quick-actions_homepage">
    <ul class="quick-actions">
   
          <li>
          <?php 
                            $req_el="SELECT * FROM eleve where annee='".$ann."' ";
                            $exe_el=$bdd->query($req_el);
                            $row_el=$exe_el->rowCount();

                            ?>  
          <a href="#"> <i class="icon-shopping-bag"></i>  <h3>Elève inscrit<br><?php echo $row_el ?><h5></h5> </a> 
        </li>
          <li> 
          <?php 
                            $req_mal="SELECT * FROM eleve where sexe='masculin' and annee='".$ann."' ";
                            $exe_mal=$bdd->query($req_mal);
                            $row_mal=$exe_mal->rowCount();

                            ?>  
          <a href="#"> <i class="icon-shopping-bag"></i><h3>Garçon inscrit<br><?php echo $row_mal ?><h5></h5></a>
         </li>
          <li>
          <?php 
                            $req_fin="SELECT * FROM eleve where sexe='feminin' and annee='".$ann."' ";
                            $exe_fin=$bdd->query($req_fin);
                            $row_fin=$exe_fin->rowCount();

                            ?>  
          <a href="#"> <i class="icon-web"></i>   <h3>Filles inscrit<br><?php echo $row_fin ?><h5></h5></a>
         </li>
          <li>
          <?php 
                            $req_cl="SELECT * FROM classe where annee='".$ann."' ";
                            $exe_cl=$bdd->query($req_cl);
                            $row_cl=$exe_cl->rowCount();

                            ?>
          <a href="#"> <i class="icon-people"></i>  <h3>Classe au Total<br><?php echo $row_cl ?><h5></h5> </a> 
        
        </li>
       
        </ul>
   </div>
   

  </div>