<?php
session_name('KPLUZ_SESSION');
session_start();

$base = rtrim(dirname($_SERVER['SCRIPT_NAME'], 3), '/');
if (($_SESSION['logged_in'] ?? false) !== true) {
    header('Location: ' . $base . '/login.php');
    exit;
}

$grade = $_SESSION['user_grade'] ?? null;
if ((!is_int($grade) && !is_string($grade)) ||
    !preg_match('/\A(?:[0-9]|1[0-2])\z/', (string) $grade)) {
    header('Location: ' . $base . '/app/menu.php');
    exit;
}

$grd = (int) $grade;

if (!isset($_SESSION['level']) || $_SESSION['level'] === '') {
    $_SESSION['level'] = 'Easy';
}

// Resolve the requested lesson within the signed-in student's grade folder.
$file = $_GET['file'] ?? '';
if (!is_string($file) || !preg_match('/\A[a-zA-Z0-9_-]+\z/', $file)) {
    http_response_code(404);
    exit('Schoolbook lesson not found.');
}

$gradeFolder = 'g' . $grd;
$gradeDirectory = __DIR__ . DIRECTORY_SEPARATOR . $gradeFolder;
$content = $gradeFolder . '/' . $file . '.php';
$lessonPath = realpath(__DIR__ . '/' . $content);
if (realpath($gradeDirectory) !== $gradeDirectory ||
    $lessonPath === false || dirname($lessonPath) !== $gradeDirectory || !is_file($lessonPath)) {
    http_response_code(404);
    exit('Schoolbook lesson not found.');
}

// The grade directory also contains standalone pages such as the table of contents.
$lessonSource = file_get_contents($lessonPath);
if ($lessonSource === false ||
    !preg_match('/\$title\s*=(?!=)/', $lessonSource) ||
    !preg_match('/\$article\s*=(?!=)/', $lessonSource)) {
    http_response_code(404);
    exit('Schoolbook lesson not found.');
}
unset($lessonSource);
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">

<?php
$format = ($_GET['format'] ?? null) === '1' ? '1' : '0';
require $lessonPath;
if (isset($title)){$title0=str_replace("<br/>"," ",$title);} 
echo "<title>".$title0." - Grade ".$grd." English by KPluz</title>";
?>

<script language="JavaScript">
<!--
function FP_preloadImgs() {//v1.0
 var d=document,a=arguments; if(!d.FP_imgs) d.FP_imgs=new Array();
 for(var i=0; i<a.length; i++) { d.FP_imgs[i]=new Image; d.FP_imgs[i].src=a[i]; }
}

function FP_swapImg() {//v1.0
 var doc=document,args=arguments,elm,n; doc.$imgSwaps=new Array(); for(n=2; n<args.length;
 n+=2) { elm=FP_getObjectByID(args[n]); if(elm) { doc.$imgSwaps[doc.$imgSwaps.length]=elm;
 elm.$src=elm.src; elm.src=args[n+1]; } }
}

function FP_getObjectByID(id,o) {//v1.0
 var c,el,els,f,m,n; if(!o)o=document; if(o.getElementById) el=o.getElementById(id);
 else if(o.layers) c=o.layers; else if(o.all) el=o.all[id]; if(el) return el;
 if(o.id==id || o.name==id) return o; if(o.childNodes) c=o.childNodes; if(c)
 for(n=0; n<c.length; n++) { el=FP_getObjectByID(id,c[n]); if(el) return el; }
 f=o.forms; if(f) for(n=0; n<f.length; n++) { els=f[n].elements;
 for(m=0; m<els.length; m++){ el=FP_getObjectByID(id,els[n]); if(el) return el; } }
 return null;
}
// -->
</script>
</head>

<body bgcolor="#FFFFFF" onload="FP_preloadImgs(/*url*/'../../images/3c.jpg',/*url*/'../../images/3b.jpg',/*url*/'../../images/42c.jpg',/*url*/'../../images/42b.jpg',/*url*/'../../images/52c.jpg',/*url*/'../../images/52b.jpg',/*url*/'../../images/6c.jpg',/*url*/'../../images/6b.jpg',/*url*/'../../images/kpluz-books-tocc.jpg',/*url*/'../../images/kpluz-books-tocb.jpg',/*url*/'../../images/kpluz-books-homec.jpg',/*url*/'../../images/kpluz-books-homeb.jpg',/*url*/'../../images/kpluz-books-logoutc.jpg',/*url*/'../../images/kpluz-books-logoutb.jpg')">

<div align="center">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0" id="table7">
			<tr>
				<td height="33">

										
<table border="0" width="100%" cellspacing="0" cellpadding="0">
	<tr>
		<td>
		<img border="0" src="../../images/kpluz-books-logo.jpg" width="900" height="154"></td>
	</tr>
	<tr>
		<td>
		<table border="0" width="100%" cellspacing="0" cellpadding="0">
			<tr>
				<td>
										<?php
											$toc="g".$grd."/".$grd."toc.php"; 
											if ($grd>=11 and isset($_SESSION['booknum'])){$toc=$_SESSION['booknum'];}
											echo "<a href='$toc'>";
										?><img border="0" id="img1" src="../../images/kpluz-books-toca.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/kpluz-books-tocb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/kpluz-books-toca.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/kpluz-books-tocc.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/kpluz-books-tocb.jpg')"></a></td>
				<td>
										<a href="../modules/english-menu.php">
										<img border="0" id="img2" src="../../images/kpluz-books-homea.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/kpluz-books-homeb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/kpluz-books-homea.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/kpluz-books-homec.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/kpluz-books-homeb.jpg')"></a></td>
				<td width="49">
										<a href="<?= htmlspecialchars($base, ENT_QUOTES, 'Windows-1252') ?>/logout.php">
										<img border="0" id="img3" src="../../images/kpluz-books-logouta.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/kpluz-books-logoutb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/kpluz-books-logouta.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/kpluz-books-logoutc.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/kpluz-books-logoutb.jpg')"></a></td>
			</tr>
		</table>
		</td>
	</tr>
</table>

				</td>
			</tr>
			<tr>
				<td>

										
			<img border="0" src="../../images/divider-books.jpg"></td>
			</tr>
			<tr>
				<td height="33">

										
<p class="MsoNormal" align="center" style="text-align: center; margin: 0 25px">
<font face="Arial"><b>


<?php 

if ($format==1){echo "<span lang='EN-US' style='font-size:24pt;color:#C00000'>";}
else{echo "<span lang='EN-US' style='font-size:42pt;color:#C00000'>";}
echo "<br/><br/><br/>";
echo $title; 
echo "<br/><br/><br/>";
?>

</span></b></font></p>
<p class="MsoNormal" style="text-align: justify; margin: 0 0px">
<font face="Arial">

<?php
$article=str_replace("@vio","<font color='#800080'>",$article); 
$article=str_replace("@nvio","<font color='#000000'>",$article); 
if ($format==1){
	echo "<span lang='EN-US' style='font-size: 18pt'>";
	$article=str_replace("@blue","<p style='text-align: center'><span lang='EN-US' style='font-size: 20pt'><font color='#0000CC'><b>",$article); 
	$article=str_replace("@nblue","</b><font color='#000000'></p><p style='text-align: justify'><span lang='EN-US' style='font-size: 18pt'>",$article); 
	$article=str_replace("@red","<p style='text-align: center'><span lang='EN-US' style='font-size: 18pt'><font color='#BB0000'>",$article); 
	$article=str_replace("@nred","<font color='#000000'></p><p style='text-align: justify'><span lang='EN-US' style='font-size: 20pt'>",$article); 
	}
else
	{echo "<span lang='EN-US' style='font-size: 36pt'>";
	$article=str_replace("@blue","<table align='center'><tr><td align='center'><span lang='EN-US' style='font-size: 38pt'><font color='#0000CC'><b>",$article); 
	$article=str_replace("@nblue","</b></td></tr></table><font color='#000000'><style='text-align: justify'><span lang='EN-US' style='font-size: 36pt'>",$article); 
	$article=str_replace("@red","<table align='center'><tr><td align='center'><span lang='EN-US' style='font-size: 36pt'><font color='#BB0000'>",$article); 
	$article=str_replace("@nred","</td></tr></table><font color='#000000'><p style='text-align: justify'><span lang='EN-US' style='font-size: 36pt'>",$article); 
	}

$pos1=strpos($article,"@php1");
$pos2=strpos($article,"@php2");
$pos3=strpos($article,"@php3");
if ($pos1>1 and $pos2<1){
	$pos2=strpos($article,"@",($pos1+1));
	$reqstr=substr($article,($pos1),($pos2-$pos1+1));
	$article1=substr($article,0,$pos1); 
	$article2=substr($article,($pos2+1)); 
	echo $article1;
	if (strpos($reqstr,"1list-adj")>0){require 'php/list-adj.php';}
	if (strpos($reqstr,"1table-adj-deg")>0){require 'php/table-adj-deg.php';}
	if (strpos($reqstr,"1list-adv-manner")>0){require 'php/list-adv-manner.php';}
	if (strpos($reqstr,"1list-adv-place")>0){require 'php/list-adv-place.php';}
	if (strpos($reqstr,"1list-adv-time")>0){require 'php/list-adv-time.php';}
	if (strpos($reqstr,"1list-adv-freq")>0){require 'php/list-adv-frequency.php';}
	if (strpos($reqstr,"1list-adv-intensity")>0){require 'php/list-adv-intensity.php';}
	echo $article2;
	}
else{
if ($format==1){
	echo "<span lang='EN-US' style='font-size: 18pt'>";
	}
else
	{echo "<span lang='EN-US' style='font-size: 36pt'>";
	}
	echo $article;
	} 
	
?>

<br/><br/><br/>

				</td>
			</tr>
			<tr>
				<td height="33">
			<p align="center" style="margin-top: 5px; margin-bottom: 5px">
            <font style="font-size: 10pt"><span style="mso-spacerun: yes">
			<font face="Arial" color="#444444">
            Copyright 2017
        </font><a href="../modules/english-menu.php"><b>
			<font face="Arial" color="#444444">K</font></b></a><b><font face="Arial" color="#365669"><a href="../modules/english-menu.php"><font color="#444444">Pluz.com</font></a></font></b><font face="Arial" color="#444444">. 
			All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>