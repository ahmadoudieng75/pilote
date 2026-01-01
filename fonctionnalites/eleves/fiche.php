<?php
    include('../../config/config.php');
    include('../../XPDF/fpdf.php');

    if(isset($_GET['id'])){
        $classe=$_GET['id'];
    

     class myPDF extends FPDF{
        function header(){
              $this->image('logo.jpg',10,6);
              $this->SetFont('Arial','B',14);
              $this->Cell(276,5,'LISTES DES ELEVES',0,0,'C');
              $this->Ln();
              $this->SetFont('Times','',12);
              $this->Cell(276,10,'Street Adresee of employes office',0,0,'C');
              $this->Ln(50);
        }

        function footer(){
            $this->SetY(-15);
            $this->SetFont('Arial','',8);
            $this->Cell(0,10,'Page'.$this->PageNo().'/(nb)',0,0,'C');

        }

        function headerTable(){
            $this->SetFont('Times','B',12);
            $this->Cell(20,10,'Numero',1,0,'C');
            $this->Cell(40,10,'Nom',1,0,'C');
            $this->Cell(40,10,'Prenom',1,0,'C');
            $this->Cell(60,10,'Date Naissance',1,0,'C');
            $this->Cell(60,10,'Lieu Naissance',1,0,'C');
            $this->Cell(30,10,'sexe',1,0,'C');
            $this->Ln();


      
        }

        function viewTable($bdd,$classe){
            $this->SetFont('Times','',12);
            $stm=$bdd->query("SELECT * FROM eleve where classe='".$classe."'");
            while($data=$stm->fetch(PDO::FETCH_ASSOC)){
                $this->SetFont('Times','B',12);
                $this->Cell(20,10,$data['matricule'],1,0,'C');
                $this->Cell(40,10,$data['nom'],1,0,'C');
                $this->Cell(40,10,$data['prenom'],1,0,'C');
                $this->Cell(60,10,$data['date_naiss'],1,0,'C');
                $this->Cell(60,10,$data['lieu_naiss'],1,0,'C');
                $this->Cell(30,10,$data['sexe'],1,0,'C');
                $this->Ln();
            }
             
        }
     }


    $pdf = new myPDF();
    $pdf->AliasNbPages();
     $pdf->AddPage('L','A4',0);
     $pdf->headerTable();
     $pdf->viewTable($bdd,$classe);
     $pdf->Output();






    }else{
        echo "
        <script type='text/javascript'>
        alert('non');
        window.location.href='../../?app=inscription';
        </script>
       "; die();
    }