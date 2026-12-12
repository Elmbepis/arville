<?php
session_name('KPLUZ_SESSION');
session_start();

// Determine the KPluz root URL
$base = rtrim(dirname(dirname(dirname(dirname(
    $_SERVER['SCRIPT_NAME']
)))), '/');

// Require modern user authentication
if (!isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true) {
    header("Location: $base/login.php");
    exit();
}

// Get the user's grade level
$grd = (int)($_SESSION['user_grade'] ?? -1);

// Restrict access to Grade 3 users
if ($grd !== 3) {
    header("Location: $base/English/modules/english-menu.php");
    exit();
}
?>


<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">

<?php
echo "<title>Table of Contents - Grade ".$grd." AP by KPluz</title>";
$format=0;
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

<body bgcolor="#FFFFFF" onload="FP_preloadImgs(/*url*/'../../../images/3c.jpg',/*url*/'../../../images/3b.jpg',/*url*/'../../../images/42c.jpg',/*url*/'../../../images/42b.jpg',/*url*/'../../../images/52c.jpg',/*url*/'../../../images/52b.jpg',/*url*/'../../../images/6c.jpg',/*url*/'../../../images/6b.jpg',/*url*/'../../../images/kpluz-books-tocc.jpg',/*url*/'../../../images/kpluz-books-tocb.jpg',/*url*/'../../../images/kpluz-books-homec.jpg',/*url*/'../../../images/kpluz-books-homeb.jpg',/*url*/'../../../images/kpluz-books-logoutc.jpg',/*url*/'../../../images/kpluz-books-logoutb.jpg')">

<div align="center">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0" id="table7">
			<tr>
				<td height="33">

										
<table border="0" width="100%" cellspacing="0" cellpadding="0">
	<tr>
		<td>
		<img border="0" src="../../../images/kpluz-books-logo.jpg" width="900" height="154"></td>
	</tr>
	<tr>
		<td>
		<table border="0" width="100%" cellspacing="0" cellpadding="0">
			<tr>
				<td>
										<?php
											$toc=$grd."toc.php"; echo "<a href='$toc'>";
										?><img border="0" id="img1" src="../../../images/kpluz-books-toca.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../../images/kpluz-books-tocb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../../images/kpluz-books-toca.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../../images/kpluz-books-tocc.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../../images/kpluz-books-tocb.jpg')"></a></td>
				<td>
										<a href="<?= $base ?>/AP/modules/ap-menu.php">
										<img border="0" id="img2" src="../../../images/kpluz-books-homea.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../../images/kpluz-books-homeb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../../images/kpluz-books-homea.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../../images/kpluz-books-homec.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../../images/kpluz-books-homeb.jpg')"></a></td>
				<td width="49">
										<a href="../../../logout.php">
										<img border="0" id="img3" src="../../../images/kpluz-books-logouta.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../../images/kpluz-books-logoutb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../../images/kpluz-books-logouta.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../../images/kpluz-books-logoutc.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../../images/kpluz-books-logoutb.jpg')"></a></td>
			</tr>
		</table>
		</td>
	</tr>
</table>

				</td>
			</tr>
			<tr>
				<td>

										
			<img border="0" src="../../../images/divider-books.jpg"></td>
			</tr>
			<tr>
				<td height="33" align="center">

<?php
$redbig="font-size:42pt;color:#C00000";
$redmid="font-size:34pt;color:#C00000";
$redsmall="font-size:28pt;color:#C00000";
$bluebig="font-size:42pt;color:#0000BB";
$bluemid="font-size:34pt;color:#0000BB";
$bluesmall="font-size:28pt;color:#0000BB";
$viobig="font-size:42pt;color:#800080";
$viomid="font-size:34pt;color:#800080";
$viosmall="font-size:28pt;color:#800080";
$blackbig="font-size:42pt;color:#222222";
$blackmid="font-size:32pt;color:#222222";
$blackmid2="font-size:30pt;color:#222222";
$blacksmall="font-size:28pt;color:#222222";
$blacksmall2="font-size:26pt;color:#222222";
?>
										
<?php 
if ($format!=1){echo "<font face='Arial' style='font-size:44pt;color:#C00000'><b>";}
else{echo "<font face='Arial' style='font-size:34pt;color:#C00000'><b>";}
echo "<br/><br/><br/>Araling Panlipunan <br/>para sa Ikatlong Baitang<br/><br/><br/></b></font>";
?>

<?php 

if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<br/><b>Chapter 1. Ang Aking Komunidad<br/>sa Paglipas ng Panahon</b>";
echo "<br/><br/>";
$ref="../page-display.php?file=3kasaysayan-ncr&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Bahagi ng Kasaysayan ng NCR</a>";
echo "<br/>";
$ref="../page-display.php?file=3kasaysayan-calabarzon&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Bahagi ng Kasaysayan ng Calabarzon</a>";
echo "<br/>";
$ref="../page-display.php?file=3komunidad-pagbabago&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Pagbabago sa Ating Komunidad</a>";
echo "<br/>";

if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<br/><br/><b>Chapter 2. Likas na Yaman<br/>ng Pilipinas</b>";
echo "<br/><br/>";
$ref="../page-display.php?file=3anyo-lupa&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Iba't Ibang Anyo ng Lupa</a>";
echo "<br/>";
$ref="../page-display.php?file=3anyo-tubig&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Iba't Ibang Anyo ng Tubig</a>";
echo "<br/>";
$ref="../page-display.php?file=3tanyag-anyong-lupa&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Tanyag na Anyong Lupa sa Pilipinas</a>";
echo "<br/>";
$ref="../page-display.php?file=3tanyag-anyong-tubig&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Tanyag na Anyong Tubig sa Pilipinas</a>";
echo "<br/>";
$ref="../page-display.php?file=3tanawin-pook-pasyalan&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Tanawin at Pook-Pasyalan sa Pilipinas</a>";
echo "<br/>";
$ref="../page-display.php?file=3uri-likas-yaman&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Uri ng Likas na Yaman</a>";
echo "<br/>";
$ref="../page-display.php?file=3pangangalaga-likas-yaman&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Pangangalaga sa mga Likas na Yaman</a>";
echo "<br/>";
$ref="../page-display.php?file=3panganib-kalamidad&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Pagtugon sa Panganib ng mga Kalamidad</a>";
echo "<br/>";

if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<br/><br/><b>Chapter 3. Mga Lalawigan<br/>sa Aking Rehiyon</b>";
echo "<br/><br/>";
$ref="../page-display.php?file=3pagkilala-punong-rehiyon&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Pagkilala sa Pambansang Punong Rehiyon</a>";
echo "<br/>";
$ref="../page-display.php?file=3lalawigan-rehiyon3&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Lalawigan ng Rehiyon III</a>";
echo "<br/>";
$ref="../page-display.php?file=3lalawigan-rehiyon4a&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Lalawigan ng Rehiyon IV-A</a>";
echo "<br/>";
$ref="../page-display.php?file=3lalawigan-rehiyon4b&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Lalawigan ng Rehiyon IV-B</a>";
echo "<br/>";
$ref="../page-display.php?file=3likasyaman-rehiyon34a4b&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Likas na Yaman ng Rehiyon III, IV-A, IV-B</a>";
echo "<br/>";

if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<br/><br/><b>Chapter 4. Mga Kwento ng mga<br/>Lalawigan sa Aking Rehiyon</b>";
echo "<br/><br/>";
$ref="../page-display.php?file=3pisikal-rehiyon3&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Katangiang Pisikal ng Rehiyon III</a>";
echo "<br/>";
$ref="../page-display.php?file=3pisikal-rehiyon4a&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Katangiang Pisikal ng Rehiyon IV-A</a>";
echo "<br/>";
$ref="../page-display.php?file=3pisikal-rehiyon4b&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Katangiang Pisikal ng Rehiyon IV-B</a>";
echo "<br/>";

if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<br/><br/><b>Chapter 5. Pagkakakilanlang<br/>Kultura ng Aking Rehiyon</b>";
echo "<br/><br/>";
$ref="../page-display.php?file=3kapaligiran-kultura&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Ugnayan ng Kapaligiran at Kultura</a>";
echo "<br/>";
$ref="../page-display.php?file=3kultura-pagkakakilanlan&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Ugnayan ng Kultura at Pagkakakilanlan</a>";
echo "<br/>";
$ref="../page-display.php?file=3pagdiriwang-pilipinas&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Pagdiriwang sa Pilipinas</a>";
echo "<br/>";
$ref="../page-display.php?file=3sayaw-musika-pilipinas&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Sayaw at Musika sa Pilipinas</a>";
echo "<br/>";
$ref="../page-display.php?file=3pagkaing-pilipino&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Pagkaing Pilipino</a>";
echo "<br/>";
$ref="../page-display.php?file=3larangan-pilipino&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Natatanging Pilipino</a>";
echo "<br/>";
$ref="../page-display.php?file=3pangkat-etniko&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Pangkat Etniko ng Pilipinas</a>";
echo "<br/>";
$ref="../page-display.php?file=3kultura-pagpapahalaga&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Pagpapahalaga sa Sining at Kultura</a>";
echo "<br/>";

if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<br/><br/><b>Chapter 6. Ekonomiya at<br/>Pamamahala sa Aking Rehiyon</b>";
echo "<br/><br/>";
$ref="../page-display.php?file=3produkto-lupa&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Produkto ng Likas na Yamang Lupa</a>";
echo "<br/>";
$ref="../page-display.php?file=3produkto-tubig&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Produkto ng Likas na Yamang Tubig</a>";
echo "<br/>";
$ref="../page-display.php?file=3produkto-gubat&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Produkto ng Likas na Yamang Gubat</a>";
echo "<br/>";
$ref="../page-display.php?file=3produkto-mineral&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Produkto ng Likas na Yamang Mineral</a>";
echo "<br/>";
$ref="../page-display.php?file=3produkto-rehiyon34a4b&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Produkto ng Rehiyon III, IV-A, IV-B</a>";
echo "<br/>";

if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<br/><br/><b>Chapter 7. Mga Iba pang Paksa</b>";
echo "<br/><br/>";
$ref="../page-display.php?file=3pagkapilipino&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Ang Ating Pagiging Pilipino</a>";
echo "<br/>";
$ref="../page-display.php?file=3mapa-simbolo&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Simbolong Ginagamit sa Mapa</a>";
echo "<br/>";
$ref="../page-display.php?file=3relatibong-lokasyon&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Relatibong Lokasyon ng mga Lugar</a>";
echo "<br/>";
$ref="../page-display.php?file=3lipunan-institusyon&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Institusyon ng Lipunan</a>";
echo "<br/>";
$ref="../page-display.php?file=3susi-pagunlad&format=".$format;
if ($format!=1){echo "<font face='Arial' style='$blackmid'>";}
else{echo "<font face='Arial' style='$blacksmall'>";}
echo "<a href='$ref'>Mga Gawaing Susi sa ating Pagunlad</a>";
echo "<br/>";

?>

<br/><br/>
			</tr>
			<tr>
				<td height="33">
			<p align="center" style="margin-top: 5px; margin-bottom: 5px">
            <font style="font-size: 10pt"><span style="mso-spacerun: yes">
			<font face="Arial" color="#444444">
            Copyright 2017
        </font><a href="<?= $base ?>/AP/modules/ap-menu.php"><b>
			<font face="Arial" color="#444444">K</font></b></a><b><font face="Arial" color="#365669"><a href="<?= $base ?>/AP/modules/ap-menu.php"><font color="#444444">Pluz.com</font></a></font></b><font face="Arial" color="#444444">. 
			All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>