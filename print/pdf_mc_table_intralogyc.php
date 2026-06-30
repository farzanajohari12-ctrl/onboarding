<?php

//call main fpdf file
require('fpdf17/fpdf.php');
// include ('../database/db.php');

//create new class extending fpdf class
class PDF_MC_Table extends FPDF {

	function Header(){
		$this->SetFont('Arial','B',15);
		
		
		$this->Cell(12);
	

		//put logo
		$this->Image('intralogyc_logo.png',10,10,25);
		
		$this->Ln(25);
		
	}
	function Footer(){
		
		//Go to 1.5 cm from bottom
		$this->SetY(-15);
				
		$this->SetFont('Arial','',8);

		

		//width = 0 means the cell is extended up to the right margin
		$this->Cell(0,0,'__________________________________________________________________________________________________________________________',0,0,'C');
        $this->Cell(189	,0,'',0,1);//end of line
        $this->Cell(0,10,'Intra Logyc Sdn Bhd | Unit F-69-2, Zenith Corporate Park, Jalan SS 7/26, Kelana Jaya, 47301 Petaling Jaya, Selangor, Malaysia.',0,0,'C');
        $this->Cell(189	,5,'',0,1);//end of line
        $this->Cell(0,10,'Tel: +603 7802 8472 | Helpline: +60 12 757 6654| Email. support@intralogyc.com.my | Web. www.intralogyc.com ',0,0,'C');
    
		
		
	}
	// variable to store widths and aligns of cells, and line height
	var $widths;
	var $aligns;
	var $lineHeight;

	//Set the array of column widths
	function SetWidths($w){
		$this->widths=$w;
	}

	//Set the array of column alignments
	function SetAligns($a){
		$this->aligns=$a;
	}

	//Set line height
	function SetLineHeight($h){
		$this->lineHeight=$h;
	}

	//Calculate the height of the row
	function Row($data)
	{
		// Set the cell padding
		$cellPadding = 2; // Adjust the value as needed (in points)

		// Number of lines
		$nb = 0;

		// Loop each data to find out greatest line number in a row.
		for ($i = 0; $i < count($data); $i++) {
			// NbLines will calculate how many lines needed to display text wrapped in specified width.
			// Then max function will compare the result with current $nb. Returning the greatest one. And reassign the $nb.
			$nb = max($nb, $this->NbLines($this->widths[$i], $data[$i]));
		}

		// Multiply number of lines with line height. This will be the height of the current row
		$h = $this->lineHeight * $nb;

		// Increase the height by adding padding to the top and bottom of the cell
		$h += 2 * $cellPadding;

		// Issue a page break first if needed
		$this->CheckPageBreak($h);

		// Draw the cells of the current row
		for ($i = 0; $i < count($data); $i++) {
			// Width of the current column
			$w = $this->widths[$i];

			// Alignment of the current column. If unset, make it left.
			$a = isset($this->aligns[$i]) ? $this->aligns[$i] : 'L';

			// Save the current position
			$x = $this->GetX();
			$y = $this->GetY();

			// Draw the border with padding
			$this->Rect($x, $y, $w, $h);

			// Print the text with padding
			$this->MultiCell($w, 5, $data[$i], 0, $a, false, 1, $x, $y + $cellPadding);

			// Put the position to the right of the cell
			$this->SetXY($x + $w, $y);
		}

		// Go to the next line
		$this->Ln($h);
	}


	function CheckPageBreak($h)
	{
		//If the height h would cause an overflow, add a new page immediately
		if($this->GetY()+$h>$this->PageBreakTrigger)
			$this->AddPage($this->CurOrientation);
	}

	function NbLines($w,$txt)
	{
		//calculate the number of lines a MultiCell of width w will take
		$cw=&$this->CurrentFont['cw'];
		if($w==0)
			$w=$this->w-$this->rMargin-$this->x;
		$wmax=($w-2*$this->cMargin)*1000/$this->FontSize;
		// $s=str_replace("\r",'',$txt);
		$s = str_replace("\r", '', $txt ?? '');
		$nb=strlen($s);
		if($nb>0 and $s[$nb-1]=="\n")
			$nb--;
		$sep=-1;
		$i=0;
		$j=0;
		$l=0;
		$nl=1;
		while($i<$nb)
		{
			$c=$s[$i];
			if($c=="\n")
			{
				$i++;
				$sep=-1;
				$j=$i;
				$l=0;
				$nl++;
				continue;
			}
			if($c==' ')
				$sep=$i;
			$l+=$cw[$c];
			if($l>$wmax)
			{
				if($sep==-1)
				{
					if($i==$j)
						$i++;
				}
				else
					$i=$sep+1;
				$sep=-1;
				$j=$i;
				$l=0;
				$nl++;
			}
			else
				$i++;
		}
		return $nl;
	}
}
?>
