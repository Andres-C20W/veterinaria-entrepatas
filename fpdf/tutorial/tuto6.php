<?php
// Archivo comentado automáticamente: explicación básica de bloques y secciones.
// Incluye dependencias o archivos necesarios para el funcionamiento.
require('../fpdf.php');

class PDF extends FPDF
{
protected $B = 0;
protected $I = 0;
protected $U = 0;
protected $HREF = '';

// Función: WriteHTML. Encapsula una tarea específica.
function WriteHTML($html)
{
	// Intrprete de HTML
	$html = str_replace("\n",' ',$html);
	$a = preg_split('/<(.*)>/U',$html,-1,PREG_SPLIT_DELIM_CAPTURE);
// Itera sobre cada elemento de una colección o arreglo.
	foreach($a as $i=>$e)
	{
// Evalúa una condición para decidir qué acciones ejecutar.
		if($i%2==0)
		{
			// Text
// Evalúa una condición para decidir qué acciones ejecutar.
			if($this->HREF)
				$this->PutLink($this->HREF,$e);
// Se ejecuta cuando las condiciones anteriores no se cumplen.
			else
				$this->Write(5,$e);
		}
// Se ejecuta cuando las condiciones anteriores no se cumplen.
		else
		{
			// Etiqueta
// Evalúa una condición para decidir qué acciones ejecutar.
			if($e[0]=='/')
				$this->CloseTag(strtoupper(substr($e,1)));
// Se ejecuta cuando las condiciones anteriores no se cumplen.
			else
			{
				// Extraer atributos
				$a2 = explode(' ',$e);
				$tag = strtoupper(array_shift($a2));
				$attr = array();
// Itera sobre cada elemento de una colección o arreglo.
				foreach($a2 as $v)
				{
// Evalúa una condición para decidir qué acciones ejecutar.
					if(preg_match('/([^=]*)=["\']?([^"\']*)/',$v,$a3))
						$attr[strtoupper($a3[1])] = $a3[2];
				}
				$this->OpenTag($tag,$attr);
			}
		}
	}
}

// Función: OpenTag. Encapsula una tarea específica.
function OpenTag($tag, $attr)
{
	// Etiqueta de apertura
// Evalúa una condición para decidir qué acciones ejecutar.
	if($tag=='B' || $tag=='I' || $tag=='U')
		$this->SetStyle($tag,true);
// Evalúa una condición para decidir qué acciones ejecutar.
	if($tag=='A')
		$this->HREF = $attr['HREF'];
// Evalúa una condición para decidir qué acciones ejecutar.
	if($tag=='BR')
		$this->Ln(5);
}

// Función: CloseTag. Encapsula una tarea específica.
function CloseTag($tag)
{
	// Etiqueta de cierre
// Evalúa una condición para decidir qué acciones ejecutar.
	if($tag=='B' || $tag=='I' || $tag=='U')
		$this->SetStyle($tag,false);
// Evalúa una condición para decidir qué acciones ejecutar.
	if($tag=='A')
		$this->HREF = '';
}

// Función: SetStyle. Encapsula una tarea específica.
function SetStyle($tag, $enable)
{
	// Modificar estilo y escoger la fuente correspondiente
	$this->$tag += ($enable ? 1 : -1);
	$style = '';
// Itera sobre cada elemento de una colección o arreglo.
	foreach(array('B', 'I', 'U') as $s)
	{
// Evalúa una condición para decidir qué acciones ejecutar.
		if($this->$s>0)
			$style .= $s;
	}
	$this->SetFont('',$style);
}

// Función: PutLink. Encapsula una tarea específica.
function PutLink($URL, $txt)
{
	// Escribir un hiper-enlace
	$this->SetTextColor(0,0,255);
	$this->SetStyle('U',true);
	$this->Write(5,$txt,$URL);
	$this->SetStyle('U',false);
	$this->SetTextColor(0);
}
}

$html = 'Ahora puede imprimir fcilmente texto mezclando diferentes estilos: <b>negrita</b>, <i>itlica</i>,
<u>subrayado</u>, o  <b><i><u>todos a la vez</u></i></b>!<br><br>Tambin puede incluir enlaces en el
texto, como <a href="http://www.fpdf.org">www.fpdf.org</a>, o en una imagen: pulse en el logotipo.';

$pdf = new PDF();
// Primera pgina
$pdf->AddPage();
$pdf->SetFont('Arial','',20);
$pdf->Write(5,'Para saber qu hay de nuevo en este tutorial, pulse ');
$pdf->SetFont('','U');
$link = $pdf->AddLink();
$pdf->Write(5,'aqu',$link);
$pdf->SetFont('');
// Segunda pgina
$pdf->AddPage();
$pdf->SetLink($link);
$pdf->Image('logo.png',10,12,30,0,'','http://www.fpdf.org');
$pdf->SetLeftMargin(45);
$pdf->SetFontSize(14);
$pdf->WriteHTML($html);
$pdf->Output();
?>