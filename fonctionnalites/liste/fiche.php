<?php
    include('../../config/config.php');
    include('../../XPDF/fpdf.php');

    if(isset($_GET['id'])){
        $classe=$_GET['id'];

        $req_pd="SELECT * FROM eleve where  id='".$classe."'";
        $exe_pd=$bdd->query($req_pd);
        $row_pd=$exe_pd->rowCount();
        if($row_pd!=0){
            $line_pd=$exe_pd->fetch(PDO::FETCH_ASSOC);
            extract($line_pd);
        }
    

     class myPDF extends FPDF{
        function header(){
            
        
           
        }

        function footer(){
            $this->SetY(-15);
            $this->SetFont('Arial','',8);
            $this->Cell(0,10,'Page'.$this->PageNo().'/(nb)',0,0,'C');

        }

     

     }


    $pdf = new myPDF();

    
    $pdf->AddPage('L','A4',0);
    $pdf->SetFont('Arial','B',24);
    $pdf->Cell(96,65,'INFORMATION GENERALE',0,0,'C');
    $pdf->Ln();
    $pdf->SetFont('Times','',12);


    $pdf->image('../../profile/eleve/'.$line_pd['photo'],150,16);
          
    $pdf->Ln(20);

    $pdf->SetFont('Times','',25);
  
      $pdf->Cell(30,6,'Nom :',0,0,'');
      $pdf->cell(120,6,$line_pd['nom'],0,0,'');
      $pdf->Ln(10);
      
      $pdf->Cell(35,6,'Prenom :',0,0,'');
      $pdf->cell(120,6,$line_pd['prenom'],0,0,'');
    $pdf->Ln(10);
    $pdf->Cell(30,6,'Sexe :',0,0,'');
    $pdf->cell(120,6,$line_pd['sexe'],0,0,'');
    $pdf->Ln(10);

    $pdf->Cell(70,6,'Date de Naissance :',0,0,'');
    $pdf->cell(120,6,$line_pd['date_naiss'],0,0,'');
    $pdf->Ln(10);

    $pdf->Cell(70,6,'Matricule :',0,0,'');
    $pdf->cell(20,6,$line_pd['matricule'],0,0,'');
    $pdf->Ln(10);

    $pdf->Cell(70,6,'Classe :',0,0,'');
    $pdf->cell(90,6,$line_pd['classe'],0,0,'');
    $pdf->Ln(10);

    $pdf->Cell(70,6,'Nationnalite',0,0,'');
    $pdf->cell(120,6,$line_pd['nom'],0,0,'');
    $pdf->Ln(10);
    $pdf->Cell(396,20,'Année Scolaire : 2020-2021',0,0,'C');
    $pdf->Ln(-60);


















   
   
 
     $pdf->Output();






    }else{
        echo "
        <script type='text/javascript'>
        alert('non');
        window.location.href='../../?app=inscription';
        </script>
       "; die();
    }