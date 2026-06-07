<?php
// Archivo comentado automáticamente: explicación básica de bloques y secciones.
/*******************************************************************************
* Utility to generate font definition files                                    *
*                                                                              *
* Version: 1.31                                                                *
* Date:    2019-12-07                                                          *
* Author:  Olivier PLATHEY                                                     *
*******************************************************************************/

// Incluye dependencias o archivos necesarios para el funcionamiento.
require('ttfparser.php');

// Función: Message. Encapsula una tarea específica.
function Message($txt, $severity='')
{
// Evalúa una condición para decidir qué acciones ejecutar.
	if(PHP_SAPI=='cli')
	{
// Evalúa una condición para decidir qué acciones ejecutar.
		if($severity)
			echo "$severity: ";
		echo "$txt\n";
	}
// Se ejecuta cuando las condiciones anteriores no se cumplen.
	else
	{
// Evalúa una condición para decidir qué acciones ejecutar.
		if($severity)
			echo "<b>$severity</b>: ";
		echo "$txt<br>";
	}
}

// Función: Notice. Encapsula una tarea específica.
function Notice($txt)
{
	Message($txt, 'Notice');
}

// Función: Warning. Encapsula una tarea específica.
function Warning($txt)
{
	Message($txt, 'Warning');
}

// Función: Error. Encapsula una tarea específica.
function Error($txt)
{
	Message($txt, 'Error');
	exit;
}

// Función: LoadMap. Encapsula una tarea específica.
function LoadMap($enc)
{
	$file = dirname(__FILE__).'/'.strtolower($enc).'.map';
	$a = file($file);
// Evalúa una condición para decidir qué acciones ejecutar.
	if(empty($a))
		Error('Encoding not found: '.$enc);
	$map = array_fill(0, 256, array('uv'=>-1, 'name'=>'.notdef'));
// Itera sobre cada elemento de una colección o arreglo.
	foreach($a as $line)
	{
		$e = explode(' ', rtrim($line));
		$c = hexdec(substr($e[0],1));
		$uv = hexdec(substr($e[1],2));
		$name = $e[2];
		$map[$c] = array('uv'=>$uv, 'name'=>$name);
	}
	return $map;
}

// Función: GetInfoFromTrueType. Encapsula una tarea específica.
function GetInfoFromTrueType($file, $embed, $subset, $map)
{
	// Return information from a TrueType font
	try
	{
		$ttf = new TTFParser($file);
		$ttf->Parse();
	}
	catch(Exception $e)
	{
		Error($e->getMessage());
	}
// Evalúa una condición para decidir qué acciones ejecutar.
	if($embed)
	{
// Evalúa una condición para decidir qué acciones ejecutar.
		if(!$ttf->embeddable)
			Error('Font license does not allow embedding');
// Evalúa una condición para decidir qué acciones ejecutar.
		if($subset)
		{
			$chars = array();
// Itera sobre cada elemento de una colección o arreglo.
			foreach($map as $v)
			{
// Evalúa una condición para decidir qué acciones ejecutar.
				if($v['name']!='.notdef')
					$chars[] = $v['uv'];
			}
			$ttf->Subset($chars);
			$info['Data'] = $ttf->Build();
		}
// Se ejecuta cuando las condiciones anteriores no se cumplen.
		else
			$info['Data'] = file_get_contents($file);
		$info['OriginalSize'] = strlen($info['Data']);
	}
	$k = 1000/$ttf->unitsPerEm;
	$info['FontName'] = $ttf->postScriptName;
	$info['Bold'] = $ttf->bold;
	$info['ItalicAngle'] = $ttf->italicAngle;
	$info['IsFixedPitch'] = $ttf->isFixedPitch;
	$info['Ascender'] = round($k*$ttf->typoAscender);
	$info['Descender'] = round($k*$ttf->typoDescender);
	$info['UnderlineThickness'] = round($k*$ttf->underlineThickness);
	$info['UnderlinePosition'] = round($k*$ttf->underlinePosition);
	$info['FontBBox'] = array(round($k*$ttf->xMin), round($k*$ttf->yMin), round($k*$ttf->xMax), round($k*$ttf->yMax));
	$info['CapHeight'] = round($k*$ttf->capHeight);
	$info['MissingWidth'] = round($k*$ttf->glyphs[0]['w']);
	$widths = array_fill(0, 256, $info['MissingWidth']);
// Itera sobre cada elemento de una colección o arreglo.
	foreach($map as $c=>$v)
	{
// Evalúa una condición para decidir qué acciones ejecutar.
		if($v['name']!='.notdef')
		{
// Evalúa una condición para decidir qué acciones ejecutar.
			if(isset($ttf->chars[$v['uv']]))
			{
				$id = $ttf->chars[$v['uv']];
				$w = $ttf->glyphs[$id]['w'];
				$widths[$c] = round($k*$w);
			}
// Se ejecuta cuando las condiciones anteriores no se cumplen.
			else
				Warning('Character '.$v['name'].' is missing');
		}
	}
	$info['Widths'] = $widths;
	return $info;
}

// Función: GetInfoFromType1. Encapsula una tarea específica.
function GetInfoFromType1($file, $embed, $map)
{
	// Return information from a Type1 font
// Evalúa una condición para decidir qué acciones ejecutar.
	if($embed)
	{
		$f = fopen($file, 'rb');
// Evalúa una condición para decidir qué acciones ejecutar.
		if(!$f)
			Error('Can\'t open font file');
		// Read first segment
		$a = unpack('Cmarker/Ctype/Vsize', fread($f,6));
// Evalúa una condición para decidir qué acciones ejecutar.
		if($a['marker']!=128)
			Error('Font file is not a valid binary Type1');
		$size1 = $a['size'];
		$data = fread($f, $size1);
		// Read second segment
		$a = unpack('Cmarker/Ctype/Vsize', fread($f,6));
// Evalúa una condición para decidir qué acciones ejecutar.
		if($a['marker']!=128)
			Error('Font file is not a valid binary Type1');
		$size2 = $a['size'];
		$data .= fread($f, $size2);
		fclose($f);
		$info['Data'] = $data;
		$info['Size1'] = $size1;
		$info['Size2'] = $size2;
	}

	$afm = substr($file, 0, -3).'afm';
// Evalúa una condición para decidir qué acciones ejecutar.
	if(!file_exists($afm))
		Error('AFM font file not found: '.$afm);
	$a = file($afm);
// Evalúa una condición para decidir qué acciones ejecutar.
	if(empty($a))
		Error('AFM file empty or not readable');
// Itera sobre cada elemento de una colección o arreglo.
	foreach($a as $line)
	{
		$e = explode(' ', rtrim($line));
// Evalúa una condición para decidir qué acciones ejecutar.
		if(count($e)<2)
			continue;
		$entry = $e[0];
// Evalúa una condición para decidir qué acciones ejecutar.
		if($entry=='C')
		{
			$w = $e[4];
			$name = $e[7];
			$cw[$name] = $w;
		}
// Evalúa una condición alternativa.
		elseif($entry=='FontName')
			$info['FontName'] = $e[1];
// Evalúa una condición alternativa.
		elseif($entry=='Weight')
			$info['Weight'] = $e[1];
// Evalúa una condición alternativa.
		elseif($entry=='ItalicAngle')
			$info['ItalicAngle'] = (int)$e[1];
// Evalúa una condición alternativa.
		elseif($entry=='Ascender')
			$info['Ascender'] = (int)$e[1];
// Evalúa una condición alternativa.
		elseif($entry=='Descender')
			$info['Descender'] = (int)$e[1];
// Evalúa una condición alternativa.
		elseif($entry=='UnderlineThickness')
			$info['UnderlineThickness'] = (int)$e[1];
// Evalúa una condición alternativa.
		elseif($entry=='UnderlinePosition')
			$info['UnderlinePosition'] = (int)$e[1];
// Evalúa una condición alternativa.
		elseif($entry=='IsFixedPitch')
			$info['IsFixedPitch'] = ($e[1]=='true');
// Evalúa una condición alternativa.
		elseif($entry=='FontBBox')
			$info['FontBBox'] = array((int)$e[1], (int)$e[2], (int)$e[3], (int)$e[4]);
// Evalúa una condición alternativa.
		elseif($entry=='CapHeight')
			$info['CapHeight'] = (int)$e[1];
// Evalúa una condición alternativa.
		elseif($entry=='StdVW')
			$info['StdVW'] = (int)$e[1];
	}

// Evalúa una condición para decidir qué acciones ejecutar.
	if(!isset($info['FontName']))
		Error('FontName missing in AFM file');
// Evalúa una condición para decidir qué acciones ejecutar.
	if(!isset($info['Ascender']))
		$info['Ascender'] = $info['FontBBox'][3];
// Evalúa una condición para decidir qué acciones ejecutar.
	if(!isset($info['Descender']))
		$info['Descender'] = $info['FontBBox'][1];
	$info['Bold'] = isset($info['Weight']) && preg_match('/bold|black/i', $info['Weight']);
// Evalúa una condición para decidir qué acciones ejecutar.
	if(isset($cw['.notdef']))
		$info['MissingWidth'] = $cw['.notdef'];
// Se ejecuta cuando las condiciones anteriores no se cumplen.
	else
		$info['MissingWidth'] = 0;
	$widths = array_fill(0, 256, $info['MissingWidth']);
// Itera sobre cada elemento de una colección o arreglo.
	foreach($map as $c=>$v)
	{
// Evalúa una condición para decidir qué acciones ejecutar.
		if($v['name']!='.notdef')
		{
// Evalúa una condición para decidir qué acciones ejecutar.
			if(isset($cw[$v['name']]))
				$widths[$c] = $cw[$v['name']];
// Se ejecuta cuando las condiciones anteriores no se cumplen.
			else
				Warning('Character '.$v['name'].' is missing');
		}
	}
	$info['Widths'] = $widths;
	return $info;
}

// Función: MakeFontDescriptor. Encapsula una tarea específica.
function MakeFontDescriptor($info)
{
	// Ascent
	$fd = "array('Ascent'=>".$info['Ascender'];
	// Descent
	$fd .= ",'Descent'=>".$info['Descender'];
	// CapHeight
// Evalúa una condición para decidir qué acciones ejecutar.
	if(!empty($info['CapHeight']))
		$fd .= ",'CapHeight'=>".$info['CapHeight'];
// Se ejecuta cuando las condiciones anteriores no se cumplen.
	else
		$fd .= ",'CapHeight'=>".$info['Ascender'];
	// Flags
	$flags = 0;
// Evalúa una condición para decidir qué acciones ejecutar.
	if($info['IsFixedPitch'])
		$flags += 1<<0;
	$flags += 1<<5;
// Evalúa una condición para decidir qué acciones ejecutar.
	if($info['ItalicAngle']!=0)
		$flags += 1<<6;
	$fd .= ",'Flags'=>".$flags;
	// FontBBox
	$fbb = $info['FontBBox'];
	$fd .= ",'FontBBox'=>'[".$fbb[0].' '.$fbb[1].' '.$fbb[2].' '.$fbb[3]."]'";
	// ItalicAngle
	$fd .= ",'ItalicAngle'=>".$info['ItalicAngle'];
	// StemV
// Evalúa una condición para decidir qué acciones ejecutar.
	if(isset($info['StdVW']))
		$stemv = $info['StdVW'];
// Evalúa una condición alternativa.
	elseif($info['Bold'])
		$stemv = 120;
// Se ejecuta cuando las condiciones anteriores no se cumplen.
	else
		$stemv = 70;
	$fd .= ",'StemV'=>".$stemv;
	// MissingWidth
	$fd .= ",'MissingWidth'=>".$info['MissingWidth'].')';
	return $fd;
}

// Función: MakeWidthArray. Encapsula una tarea específica.
function MakeWidthArray($widths)
{
	$s = "array(\n\t";
	for($c=0;$c<=255;$c++)
	{
// Evalúa una condición para decidir qué acciones ejecutar.
		if(chr($c)=="'")
			$s .= "'\\''";
// Evalúa una condición alternativa.
		elseif(chr($c)=="\\")
			$s .= "'\\\\'";
// Evalúa una condición alternativa.
		elseif($c>=32 && $c<=126)
			$s .= "'".chr($c)."'";
// Se ejecuta cuando las condiciones anteriores no se cumplen.
		else
			$s .= "chr($c)";
		$s .= '=>'.$widths[$c];
// Evalúa una condición para decidir qué acciones ejecutar.
		if($c<255)
			$s .= ',';
// Evalúa una condición para decidir qué acciones ejecutar.
		if(($c+1)%22==0)
			$s .= "\n\t";
	}
	$s .= ')';
	return $s;
}

// Función: MakeFontEncoding. Encapsula una tarea específica.
function MakeFontEncoding($map)
{
	// Build differences from reference encoding
	$ref = LoadMap('cp1252');
	$s = '';
	$last = 0;
	for($c=32;$c<=255;$c++)
	{
// Evalúa una condición para decidir qué acciones ejecutar.
		if($map[$c]['name']!=$ref[$c]['name'])
		{
// Evalúa una condición para decidir qué acciones ejecutar.
			if($c!=$last+1)
				$s .= $c.' ';
			$last = $c;
			$s .= '/'.$map[$c]['name'].' ';
		}
	}
	return rtrim($s);
}

// Función: MakeUnicodeArray. Encapsula una tarea específica.
function MakeUnicodeArray($map)
{
	// Build mapping to Unicode values
	$ranges = array();
// Itera sobre cada elemento de una colección o arreglo.
	foreach($map as $c=>$v)
	{
		$uv = $v['uv'];
// Evalúa una condición para decidir qué acciones ejecutar.
		if($uv!=-1)
		{
// Evalúa una condición para decidir qué acciones ejecutar.
			if(isset($range))
			{
// Evalúa una condición para decidir qué acciones ejecutar.
				if($c==$range[1]+1 && $uv==$range[3]+1)
				{
					$range[1]++;
					$range[3]++;
				}
// Se ejecuta cuando las condiciones anteriores no se cumplen.
				else
				{
					$ranges[] = $range;
					$range = array($c, $c, $uv, $uv);
				}
			}
// Se ejecuta cuando las condiciones anteriores no se cumplen.
			else
				$range = array($c, $c, $uv, $uv);
		}
	}
	$ranges[] = $range;

// Itera sobre cada elemento de una colección o arreglo.
	foreach($ranges as $range)
	{
// Evalúa una condición para decidir qué acciones ejecutar.
		if(isset($s))
			$s .= ',';
// Se ejecuta cuando las condiciones anteriores no se cumplen.
		else
			$s = 'array(';
		$s .= $range[0].'=>';
		$nb = $range[1]-$range[0]+1;
// Evalúa una condición para decidir qué acciones ejecutar.
		if($nb>1)
			$s .= 'array('.$range[2].','.$nb.')';
// Se ejecuta cuando las condiciones anteriores no se cumplen.
		else
			$s .= $range[2];
	}
	$s .= ')';
	return $s;
}

// Función: SaveToFile. Encapsula una tarea específica.
function SaveToFile($file, $s, $mode)
{
	$f = fopen($file, 'w'.$mode);
// Evalúa una condición para decidir qué acciones ejecutar.
	if(!$f)
		Error('Can\'t write to file '.$file);
	fwrite($f, $s);
	fclose($f);
}

// Función: MakeDefinitionFile. Encapsula una tarea específica.
function MakeDefinitionFile($file, $type, $enc, $embed, $subset, $map, $info)
{
	$s = "<?php\n";
	$s .= '$type = \''.$type."';\n";
	$s .= '$name = \''.$info['FontName']."';\n";
	$s .= '$desc = '.MakeFontDescriptor($info).";\n";
	$s .= '$up = '.$info['UnderlinePosition'].";\n";
	$s .= '$ut = '.$info['UnderlineThickness'].";\n";
	$s .= '$cw = '.MakeWidthArray($info['Widths']).";\n";
	$s .= '$enc = \''.$enc."';\n";
	$diff = MakeFontEncoding($map);
// Evalúa una condición para decidir qué acciones ejecutar.
	if($diff)
		$s .= '$diff = \''.$diff."';\n";
	$s .= '$uv = '.MakeUnicodeArray($map).";\n";
// Evalúa una condición para decidir qué acciones ejecutar.
	if($embed)
	{
		$s .= '$file = \''.$info['File']."';\n";
// Evalúa una condición para decidir qué acciones ejecutar.
		if($type=='Type1')
		{
			$s .= '$size1 = '.$info['Size1'].";\n";
			$s .= '$size2 = '.$info['Size2'].";\n";
		}
// Se ejecuta cuando las condiciones anteriores no se cumplen.
		else
		{
			$s .= '$originalsize = '.$info['OriginalSize'].";\n";
// Evalúa una condición para decidir qué acciones ejecutar.
			if($subset)
				$s .= "\$subsetted = true;\n";
		}
	}
	$s .= "?>\n";
	SaveToFile($file, $s, 't');
}

// Función: MakeFont. Encapsula una tarea específica.
function MakeFont($fontfile, $enc='cp1252', $embed=true, $subset=true)
{
	// Generate a font definition file
// Evalúa una condición para decidir qué acciones ejecutar.
	if(!file_exists($fontfile))
		Error('Font file not found: '.$fontfile);
	$ext = strtolower(substr($fontfile,-3));
// Evalúa una condición para decidir qué acciones ejecutar.
	if($ext=='ttf' || $ext=='otf')
		$type = 'TrueType';
// Evalúa una condición alternativa.
	elseif($ext=='pfb')
		$type = 'Type1';
// Se ejecuta cuando las condiciones anteriores no se cumplen.
	else
		Error('Unrecognized font file extension: '.$ext);

	$map = LoadMap($enc);

// Evalúa una condición para decidir qué acciones ejecutar.
	if($type=='TrueType')
		$info = GetInfoFromTrueType($fontfile, $embed, $subset, $map);
// Se ejecuta cuando las condiciones anteriores no se cumplen.
	else
		$info = GetInfoFromType1($fontfile, $embed, $map);

	$basename = substr(basename($fontfile), 0, -4);
// Evalúa una condición para decidir qué acciones ejecutar.
	if($embed)
	{
// Evalúa una condición para decidir qué acciones ejecutar.
		if(function_exists('gzcompress'))
		{
			$file = $basename.'.z';
			SaveToFile($file, gzcompress($info['Data']), 'b');
			$info['File'] = $file;
			Message('Font file compressed: '.$file);
		}
// Se ejecuta cuando las condiciones anteriores no se cumplen.
		else
		{
			$info['File'] = basename($fontfile);
			$subset = false;
			Notice('Font file could not be compressed (zlib extension not available)');
		}
	}

	MakeDefinitionFile($basename.'.php', $type, $enc, $embed, $subset, $map, $info);
	Message('Font definition file generated: '.$basename.'.php');
}

// Evalúa una condición para decidir qué acciones ejecutar.
if(PHP_SAPI=='cli')
{
	// Command-line interface
	ini_set('log_errors', '0');
// Evalúa una condición para decidir qué acciones ejecutar.
	if($argc==1)
		die("Usage: php makefont.php fontfile [encoding] [embed] [subset]\n");
	$fontfile = $argv[1];
// Evalúa una condición para decidir qué acciones ejecutar.
	if($argc>=3)
		$enc = $argv[2];
// Se ejecuta cuando las condiciones anteriores no se cumplen.
	else
		$enc = 'cp1252';
// Evalúa una condición para decidir qué acciones ejecutar.
	if($argc>=4)
		$embed = ($argv[3]=='true' || $argv[3]=='1');
// Se ejecuta cuando las condiciones anteriores no se cumplen.
	else
		$embed = true;
// Evalúa una condición para decidir qué acciones ejecutar.
	if($argc>=5)
		$subset = ($argv[4]=='true' || $argv[4]=='1');
// Se ejecuta cuando las condiciones anteriores no se cumplen.
	else
		$subset = true;
	MakeFont($fontfile, $enc, $embed, $subset);
}
?>