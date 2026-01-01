<!--top-Header-menu-->
<div id="user-nav" class="navbar navbar-inverse">
  <ul class="nav">
  <?php 
						 $req_an="SELECT annee,ouv FROM configuration where etat='1'";
						 $exe_an=$bdd->query($req_an);
						 $row_an=$exe_an->rowCount();
						 if($row_an!=0){
							$line_an=$exe_an->fetch(PDO::FETCH_ASSOC);
							extract($line_an);
							$ann=$line_an['annee'];
						 }
						?>
  <li class="" ><a title="" href="#"><strong style="color:white;"> Operation de saisie : années scolaire </strong><span class="text" style="background: green;padding:5px;color:white;"><?php echo $ann ?></span></a></li>
   
    <li class="" ><a title="" href="#"><i class="icon icon-user"></i> <span class="text"><?php echo $prenom." ".$nom ?></span></a></li>
   
    <li class=" dropdown" id="menu-messages"><a href="#" data-toggle="dropdown" data-target="#menu-messages" class="dropdown-toggle"><i class="icon icon-cog"></i><span class="text">Parametres</span>  <b class="caret"></b></a>
      <ul class="dropdown-menu">
      <?php
          $ac="SELECT * FROM acces where groupe='".$groupe."' and etat='1' order by module";
          $ex=$bdd->query($ac);
          $row=$exe->rowcount();
          if($row!=0){
            while($line2=$ex->fetch(PDO::FETCH_ASSOC)){
              extract($line2);
              $mod=$line2['module'];

              $ab="SELECT nom_module, url FROM module where id='".$mod."'";
              $ax=$bdd->query($ab);
              $ra=$ax->rowcount();
              if($ra!=0){
                $lx=$ax->fetch(PDO::FETCH_ASSOC);
                extract($lx);
                $nom_mod=$lx['nom_module'];
                $url=$lx['url'];
          
                  ?>

        <li><a class="sAdd" title="" href="<?php echo $url ?>"><?php echo $nom_mod ?></a></li>
        <?php }}} ?>
      </ul>
    </li>

    
    <li class="" ><a title="" href="./?app=interface"><i class="icon icon-cog"></i> <span class="text">Details D'escolarites</span></a></li>
    <li class=""><a title="" href="./deconnexion.php"><i class="icon icon-share-alt"></i> <span class="text">Deconnnexion</span></a></li>
  </ul>
</div>
<div id="search">
  <input type="text" placeholder="Search here..."/>
  <button type="submit" class="tip-left" title="Search"><i class="icon-search icon-white"></i></button>
</div>
<!--close-top-Header-menu-->