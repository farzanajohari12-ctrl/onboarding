<?php
//HTML2PDF by Clément Lavoillotte
//ac.lavoillotte@noos.fr
//webmaster@streetpc.tk
//http://www.streetpc.tk

// require('fpdf.php');
require('fpdf17/fpdf.php');

//function hex2dec
//returns an associative array (keys: R,G,B) from
//a hex html code (e.g. #3FE5AA)
function hex2dec($couleur = "#000000"){
    $R = substr($couleur, 1, 2);
    $rouge = hexdec($R);
    $V = substr($couleur, 3, 2);
    $vert = hexdec($V);
    $B = substr($couleur, 5, 2);
    $bleu = hexdec($B);
    $tbl_couleur = array();
    $tbl_couleur['R']=$rouge;
    $tbl_couleur['V']=$vert;
    $tbl_couleur['B']=$bleu;
    return $tbl_couleur;
}

//conversion pixel -> millimeter at 72 dpi
function px2mm($px){
    return $px*25.4/72;
}

function txtentities($html){
    $trans = get_html_translation_table(HTML_ENTITIES);
    $trans = array_flip($trans);
    return strtr($html, $trans);
}
////////////////////////////////////

class PDF_HTML extends FPDF
{
   //variables of html parser
protected $B;
protected $I;
protected $U;
protected $HREF;
protected $tableborder;
protected $tdbegin;
protected $tdwidth;
protected $tdheight;
protected $tdalign;
protected $tdbgcolor;
protected $oldx;
protected $oldy;
protected $fontlist;
protected $issetfont;
protected $issetcolor;

function __construct($orientation='P', $unit='mm', $size='A4')
{
    //Call parent constructor
    parent::__construct($orientation,$unit,$size);

    //Initialization
    $this->B=0;
    $this->I=0;
    $this->U=0;
    $this->HREF='';
    $this->tableborder=0;
    $this->tdbegin=false;
    $this->tdwidth=0;
    $this->tdheight=0;
    $this->tdalign="L";
    $this->tdbgcolor=false;
    $this->oldx=0;
    $this->oldy=0;
    $this->fontlist=array("arial","times","courier","helvetica","symbol");
    $this->issetfont=false;
    $this->issetcolor=false;
}

//////////////////////////////////////
//html parser

function WriteHTML($html, &$parsed)
{
    $html = strip_tags($html, "<b><u><i><a><img><p><br><strong><em><font><tr><blockquote><hr><td><tr><table><sup>");
    $html = str_replace("\n", '', $html);
    $html = str_replace("\t", '', $html);
    $a = preg_split('/<(.*)>/U', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
    
    foreach ($a as $i => $e) {
        if ($i % 2 == 0) {
            // Text
            if ($this->HREF) {
                $this->PutLink($this->HREF, $e);
            } elseif ($this->tdbegin) {
                if (trim($e) != '' && $e != "&nbsp;") {
                    $this->MultiCell($this->tdwidth, $this->tdheight, $e, $this->tableborder, $this->tdalign, $this->tdbgcolor);
                } elseif ($e == "&nbsp;") {
                    $this->MultiCell($this->tdwidth, $this->tdheight, '', $this->tableborder, $this->tdalign, $this->tdbgcolor);
                }
            } else {
                $this->Write(5, txtentities($e));
            }
        } else {
            // Tag
            if ($e[0] == '/') {
                $this->CloseTag(strtoupper(substr($e, 1)));
            } else {
                // Extract attributes
                $a2 = explode(' ', $e);
                $tag = strtoupper(array_shift($a2));
                $attr = array();
                foreach ($a2 as $v) {
                    if (preg_match('/([^=]*)=["\']?([^"\']*)/', $v, $a3)) {
                        $attr[strtoupper($a3[1])] = $a3[2];
                    }
                }
                $this->OpenTag($tag, $attr);
            }
        }
    }
}


function OpenTag($tag, $attr)
{
    //Opening tag
    switch($tag){

        case 'SUP':
            if( !empty($attr['SUP']) ) {    
                //Set current font to 6pt     
                $this->SetFont('','',6);
                //Start 125cm plus width of cell to the right of left margin         
                //Superscript "1" 
                $this->Cell(2,2,$attr['SUP'],0,0,'L');
            }
            break;

        case 'TABLE': // TABLE-BEGIN
            if( !empty($attr['BORDER']) ) $this->tableborder=$attr['BORDER'];
            else $this->tableborder=0;
            break;
        case 'TR': //TR-BEGIN
            break;
        case 'TD': // TD-BEGIN
            if( !empty($attr['WIDTH']) ) $this->tdwidth=($attr['WIDTH']/4);
            else $this->tdwidth=40; // Set to your own width if you need bigger fixed cells
            if( !empty($attr['HEIGHT']) ) $this->tdheight=($attr['HEIGHT']/6);
            else $this->tdheight=6; // Set to your own height if you need bigger fixed cells
            if( !empty($attr['ALIGN']) ) {
                $align=$attr['ALIGN'];        
                if($align=='LEFT') $this->tdalign='L';
                if($align=='CENTER') $this->tdalign='C';
                if($align=='RIGHT') $this->tdalign='R';
            }
            else $this->tdalign='L'; // Set to your own
            if( !empty($attr['BGCOLOR']) ) {
                $coul=hex2dec($attr['BGCOLOR']);
                    $this->SetFillColor($coul['R'],$coul['G'],$coul['B']);
                    $this->tdbgcolor=true;
                }
            $this->tdbegin=true;
            break;

        case 'HR':
            if( !empty($attr['WIDTH']) )
                $Width = $attr['WIDTH'];
            else
                $Width = $this->w - $this->lMargin-$this->rMargin;
            $x = $this->GetX();
            $y = $this->GetY();
            $this->SetLineWidth(0.2);
            $this->Line($x,$y,$x+$Width,$y);
            $this->SetLineWidth(0.2);
            $this->Ln(1);
            break;
        case 'STRONG':
            $this->SetStyle('B',true);
            break;
        case 'EM':
            $this->SetStyle('I',true);
            break;
        case 'B':
        case 'I':
        case 'U':
            $this->SetStyle($tag,true);
            break;
        case 'A':
            $this->HREF=$attr['HREF'];
            break;
        case 'IMG':
            if(isset($attr['SRC']) && (isset($attr['WIDTH']) || isset($attr['HEIGHT']))) {
                if(!isset($attr['WIDTH']))
                    $attr['WIDTH'] = 0;
                if(!isset($attr['HEIGHT']))
                    $attr['HEIGHT'] = 0;
                $this->Image($attr['SRC'], $this->GetX(), $this->GetY(), px2mm($attr['WIDTH']), px2mm($attr['HEIGHT']));
            }
            break;
        case 'BLOCKQUOTE':
        case 'BR':
            $this->Ln(5);
            break;
        case 'P':
            $this->Ln(10);
            break;
        case 'FONT':
            if (isset($attr['COLOR']) && $attr['COLOR']!='') {
                $coul=hex2dec($attr['COLOR']);
                $this->SetTextColor($coul['R'],$coul['G'],$coul['B']);
                $this->issetcolor=true;
            }
            if (isset($attr['FACE']) && in_array(strtolower($attr['FACE']), $this->fontlist)) {
                $this->SetFont(strtolower($attr['FACE']));
                $this->issetfont=true;
            }
            if (isset($attr['FACE']) && in_array(strtolower($attr['FACE']), $this->fontlist) && isset($attr['SIZE']) && $attr['SIZE']!='') {
                $this->SetFont(strtolower($attr['FACE']),'',$attr['SIZE']);
                $this->issetfont=true;
            }
            break;
    }
}

function CloseTag($tag)
{
    //Closing tag
    if($tag=='SUP') {
    }

    if($tag=='TD') { // TD-END
        $this->tdbegin=false;
        $this->tdwidth=0;
        $this->tdheight=0;
        $this->tdalign="L";
        $this->tdbgcolor=false;
    }
    if($tag=='TR') { // TR-END
        $this->Ln();
    }
    if($tag=='TABLE') { // TABLE-END
        $this->tableborder=0;
    }

    if($tag=='STRONG')
        $tag='B';
    if($tag=='EM')
        $tag='I';
    if($tag=='B' || $tag=='I' || $tag=='U')
        $this->SetStyle($tag,false);
    if($tag=='A')
        $this->HREF='';
    if($tag=='FONT'){
        if ($this->issetcolor==true) {
            $this->SetTextColor(0);
        }
        if ($this->issetfont) {
            $this->SetFont('arial');
            $this->issetfont=false;
        }
    }
}

function SetStyle($tag, $enable)
{
    //Modify style and select corresponding font
    $this->$tag+=($enable ? 1 : -1);
    $style='';
    foreach(array('B','I','U') as $s) {
        if($this->$s>0)
            $style.=$s;
    }
    $this->SetFont('',$style);
}

function PutLink($URL, $txt)
{
    //Put a hyperlink
    $this->SetTextColor(0,0,255);
    $this->SetStyle('U',true);
    $this->Write(5,$txt,$URL);
    $this->SetStyle('U',false);
    $this->SetTextColor(0);
}





function Header(){
    $this->SetFont('Arial','B',15);
    
    
    $this->Cell(12);


    //put logo
    $this->Image('fronix_logo.png',10,10,25);
    
    $this->Ln(25);
    
}
function Footer(){
    
    //Go to 1.5 cm from bottom
    $this->SetY(-15);
            
    $this->SetFont('Arial','',8);

    

    //width = 0 means the cell is extended up to the right margin
    $this->Cell(0,0,'__________________________________________________________________________________________________________________________',0,0,'C');
    $this->Cell(189	,0,'',0,1);//end of line
    $this->Cell(0,10,'Fronix Sdn Bhd | Unit B-21-2, Zenith Corporate Park, Jalan SS 7/26, Kelana Jaya, 47301 Petaling Jaya, Selangor, Malaysia.',0,0,'C');
    $this->Cell(189	,5,'',0,1);//end of line
    $this->Cell(0,10,'Tel: +603 7802 8472 | Helpline: +60 12 757 6654| Email. support@fronix.com.my | Web. www.fronix.com.my ',0,0,'C');

    
    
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
    $s=str_replace("\r",'',$txt);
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




}//end of class


?>