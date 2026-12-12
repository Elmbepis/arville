<?php 
//Checks if there is a login cookie
if(isset($_COOKIE['KPluzID_my_site']) and isset($_COOKIE['KPluzKey_my_site']) )
//if there is a cookie, require a log-in if the password is invalid
{ 
	$username = $_COOKIE['KPluzID_my_site']; 
	$pass = $_COOKIE['KPluzKey_my_site'];
 	require '../../../offset.php';
 	$kpluzbase = $offset+9876+ord(substr($username,0,1))*ord(substr($username,2,1))*318+ord(substr($username,1,1))*ord(substr($username,3,1))*1113+substr($username,4,1)*substr($username,5,1)*825+substr($username,6,1)*substr($username,7,1)*115+ord(substr($username,0,1))*substr($username,6,1)*712+substr($username,7,1)*substr($username,7,1)*16*1989;
	$validpass0=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1234+234;
	$validpass1=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1345+345;
	$validpass2=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1456+456;
	$validpass3=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1567+567;
	$validpass4=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1678+678;
	$validpass5=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*1789+789;
	$validpass6=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2123+987;
	$validpass7=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2234+876;
	$validpass8=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2345+765;
	$validpass9=$kpluzbase+ord(substr($username,0,1))*(substr($username,4,1)+1)*(substr($username,5,1)+1)*2456+654;
	$validpass10=$kpluzbase+ord(substr($username,0,1))*ord(substr($username,4,1))*(substr($username,5,1)+1)*2567+543;
	
	if ($pass==$validpass0){$grd=0;}			
	if ($pass==$validpass1){$grd=1;}			
	if ($pass==$validpass2){$grd=2;}			
	if ($pass==$validpass3){$grd=3;}			
	if ($pass==$validpass4){$grd=4;}			
	if ($pass==$validpass5){$grd=5;}			
	if ($pass==$validpass6){$grd=6;}			
	if ($pass==$validpass7){$grd=7;}			
	if ($pass==$validpass8){$grd=8;}			
	if ($pass==$validpass9){$grd=9;}			
	if ($pass==$validpass10){$grd=10;}			
	
	if (
		$pass != $validpass4
		) 
	{
	header("Location: /logout.php"); 
	}

	}
//if there is no cookie, require a log-in
else
	{
	header("Location: /login.php"); 
	}

?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">

<?php
echo "<title>Scientists and Inventors - Grade ".$grd." Science by KPluz</title>";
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
											$toc=$grd."toc.php"; 
											if ($grd>=11 and isset($_SESSION['booknum'])){$toc=$_SESSION['booknum'];}
											echo "<a href='$toc'>";
										?><img border="0" id="img1" src="../../../images/kpluz-books-toca.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../../images/kpluz-books-tocb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../../images/kpluz-books-toca.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../../images/kpluz-books-tocc.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../../images/kpluz-books-tocb.jpg')"></a></td>
				<td>
										<a href="/home-science.php">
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
				<td height="33">

										
<img border="0" src="../../../images/divider-books.jpg"></td>
			</tr>
			<tr>
				<td height="33">

										
<p class="MsoNormal" align="center" style="text-align: center; margin: 0 25px">
<font face="Arial"><b>


</span></b></font></p>
<p class="MsoNormal" style="text-align: center; margin-left:0px; margin-right:0px; margin-top:100px; margin-bottom:0">
<font face="Arial">

<?php 

?>

<br/><br/><b>
<span style="font-size: 36pt; letter-spacing: normal; color: #C00000; background-color: #FFFFFF">
Foreign
Scientists</span></b></font><p class="MsoNormal" style="text-align: center; margin-left:0px; margin-right:0px; margin-top:0; margin-bottom:60px">
<font face="Arial">

<b>
<span style="font-size: 36pt; letter-spacing: normal; color: #C00000; background-color: #FFFFFF">
and Inventors</span></b></font><div align="center">
														<table border="0" width="800" cellspacing="0" cellpadding="0">
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-einstein.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 13pt">
																Albert Einstein</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																(<span class="st">1879-1955</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 12pt" color="#333333">
																Albert Einstein 
																was a 
																German-born 
																theoretical 
																physicist. He 
																developed the 
																general theory 
																of relativity, 
																one of the two 
																pillars of 
																modern physics. 
																He is best known 
																for his 
																mass-energy 
																equivalence 
																formula:</font><p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 12pt" color="#333333">
																E = mc<sup>2</sup>.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-newton.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 13pt">
																Isaac Newton</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																(<span class="st">1643-1727</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 12pt" color="#333333">
																Sir Isaac Newton 
																was an English 
																physicist and 
																mathematician 
																who laid the 
																foundations for 
																classical 
																mechanics. He developed 
																the laws of 
																motion and the theory of 
																universal 
																gravitation. 
																Newton also made 
																contributions to 
																optics and 
																shares credit 
																with Gottfried 
																Leibniz for the 
																invention of 
																infinitesimal 
																calculus. He 
																is widely 
																recognized as 
																one of the most 
																influential 
																scientists of 
																all time. <br>
																</font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-galileo.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Galileo Galilei</font></b><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																(<span class="st">1564-1642</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 12pt" color="#333333">
																Galileo Galilei, 
																or simply 
																Galileo, was an 
																Italian 
																physicist, 
																mathematician, 
																engineer, 
																astronomer, and 
																philosopher. He 
																formulated the 
																basic law of 
																falling bodies, 
																which he 
																verified by 
																careful 
																measurements. He 
																constructed a 
																telescope with 
																which he studied 
																lunar craters, 
																and discovered 
																four moons 
																revolving around 
																Jupiter. He was 
																also the first 
																person to use a 
																telescope to 
																prove that 
																Copernicus was 
																right about the 
																earth moving 
																around the sun.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-tesla.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Nikola Tesla</font></b><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																(<span class="st">1856-1943</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 12pt" color="#333333">
																Nikola Tesla was 
																a Serbian 
																American 
																inventor, 
																electrical 
																engineer, 
																mechanical 
																engineer, and 
																futurist best 
																known for his 
																contributions to 
																the design of 
																the modern 
																alternating 
																current 
																electricity 
																supply system. <br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 25px; margin-bottom: 25px">
																<img border="0" src="../../tutorials/images/sci-pasteur.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 13pt">
																Louis Pasteur</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																(<span class="st">1822-1895</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 12pt" color="#333333">
																Louis Pasteur 
																was a French 
																chemist and 
																microbiologist 
																renowned for his 
																discoveries of 
																the principles 
																of vaccination, 
																microbial 
																fermentation, 
																and 
																pasteurization.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-curie.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 13pt">
																Marie Curie</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																(<span class="st">1867-1934</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 12pt" color="#333333">
																Marie Curie was 
																a Polish and 
																naturalized-French 
																physicist and 
																chemist who 
																conducted 
																pioneering 
																research on 
																radioactivity 
																and helped to 
																apply it on the 
																study of x-rays. 
																She and Pierre 
																Curie discovered 
																the radioactive 
																element radium.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 25px; margin-bottom: 25px">
																<img border="0" src="../../tutorials/images/sci-edison.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Thomas Alva 
																Ediso</font><font face="Arial" color="#800080"><span style="font-size: 13pt">n</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																(<span class="st">1847-1931</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 12pt" color="#333333">
																Thomas Alva 
																Edison was an 
																American 
																inventor and 
																businessman. He 
																developed many 
																devices that 
																greatly 
																influenced life 
																around the 
																world, including 
																the phonograph, 
																the motion 
																picture camera, 
																and a 
																long-lasting, 
																practical 
																electric light 
																bulb. <br>
&nbsp; </font></td>
															</tr>
														</table>
														<table border="0" width="800" cellspacing="0" cellpadding="0">
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-archimedes.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font size="3" color="#800080" face="Arial">
																<b>Archimedes</b></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">287 
																BC-212 BC</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Archimedes of 
																Syracuse was an 
																ancient Greek 
																mathematician, 
																physicist, 
																engineer, 
																inventor, and 
																astronomer. He 
																is one of the 
																leading 
																scientists in 
																classical 
																antiquity. Among 
																his 
																contributions 
																are the 
																foundations of 
																geometry, 
																hydrostatics, 
																statics, and an 
																explanation of 
																the principle of 
																the lever. He 
																designed 
																innovative 
																machines, 
																including siege 
																engines and the 
																screw pump that 
																bears his name. 
																The Archimedes' 
																Principle 
																explains why 
																objects float in 
																fluids.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-bell.jpg" width="113" height="154"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font size="3" color="#800080" face="Arial">
																<b>Alexander 
																Graham Bell</b></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1847-1922</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Alexander Graham 
																Bell was an 
																eminent 
																scientist, 
																inventor, 
																engineer and 
																innovator who is 
																credited with 
																inventing the 
																first practical 
																telephone.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-bohr.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																Niels Bohr</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1885-1962</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Niels Henrik 
																David Bohr was a 
																Danish physicist 
																who made 
																foundational 
																contributions to 
																understanding 
																atomic structure 
																and quantum 
																theory, for 
																which he 
																received the 
																Nobel Prize in 
																Physics in 1922.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-copernicus.jpg" width="115" height="155"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																Nicolaus 
																Copernicus</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1473-1543</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Nicolaus 
																Copernicus was a 
																Renaissance 
																mathematician 
																and astronomer 
																who formulated a 
																heliocentric 
																model of the 
																universe which 
																placed the Sun, 
																rather than the 
																Earth, at the 
																center. He was 
																therefore the 
																first person to 
																say that Earth 
																revolves around 
																the sun, and not 
																the other way 
																around.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-darwin.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																Charles Darwin</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1809-1882</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Charles Darwin 
																was an English 
																naturalist and 
																geologist. He is 
																best known for 
																his 
																contributions to 
																the theory of 
																evolution.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-faraday.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																Michael Faraday</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1791-1867</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Michael Faraday 
																was an English 
																scientist who 
																contributed to 
																the fields of 
																electromagnetism 
																and 
																electrochemistry. 
																His main 
																discoveries 
																include those of 
																electromagnetic 
																induction, 
																diamagnetism and 
																electrolysis. He 
																also invented 
																the dynamo.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-maxwell.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																James Clerk 
																Maxwell</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1831-1879</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																James Clerk 
																Maxwell was a 
																Scottish 
																mathematician 
																and physicist. 
																He formulated a 
																set of equations 
																that describe 
																electricity, 
																magnetism, and 
																optics as 
																manifestations 
																of the same 
																phenomenon, 
																namely the 
																electromagnetic 
																field.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-mendel.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																Gregor Mendel</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1822-1884</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Gregor Johann 
																Mendel was a 
																German-speaking 
																Silesian 
																scientist and 
																Augustinian 
																friar who is 
																considered as 
																the founder of 
																the modern 
																science of 
																genetics. Though 
																farmers had 
																known for 
																centuries that 
																crossbreeding of 
																animals and 
																plants could 
																favor certain 
																desirable 
																traits, Mendel's 
																pea plant 
																experiments 
																conducted 
																between 1856 and 
																1863 established 
																many of the 
																rules of 
																heredity, now 
																referred to as 
																the laws of 
																Mendelian 
																inheritance.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-mendeleev.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																<b>Dmitri 
																Mendeleev</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1834-1907</span>)</span></font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Dmitri Mendeleev 
																was a Russian 
																chemist and 
																inventor. He 
																formulated the 
																Periodic Law, 
																created his own 
																version of the 
																periodic table 
																of elements, and 
																used it to 
																correct the 
																properties of 
																some already 
																discovered 
																elements and 
																also to predict 
																the properties 
																of elements yet 
																to be 
																discovered.</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../../tutorials/images/sci-planck.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																<b>Max Planck</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1858-1947</span>)</span></font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Max Planck was a 
																German 
																theoretical 
																physicist who 
																originated 
																quantum theory, 
																which won him 
																the Nobel Prize 
																in Physics in 
																1918. This 
																theory 
																revolutionized 
																human 
																understanding of 
																atomic and 
																subatomic 
																processes, just 
																as Albert 
																Einstein's 
																theory of 
																relativity 
																revolutionized 
																the 
																understanding of 
																space and time. 
																Together they 
																constitute the 
																fundamental 
																theories of 
																20th-century 
																physics.</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">&nbsp;
																</font></p></td>
															</tr>
														</table>
														<p style="margin: 0 15px" align="justify">&nbsp;</p>
														<p style="margin: 0 15px" align="justify">&nbsp;</p>
														<p style="margin: 0 15px" align="justify">&nbsp;</p>
														<p style="margin-left: 15px; margin-right: 15px; margin-top: 40px; margin-bottom: 0">
<font face="Arial">

														<b>
<span style="font-size: 36pt; letter-spacing: normal; color: #C00000; background-color: #FFFFFF">
														Filipino
Scientists</span></b></font></p>
														<p style="margin-left: 15px; margin-right: 15px; margin-top: 0; margin-bottom: 60px">
														<font face="Arial">

														<b>
														<span style="font-size: 36pt; letter-spacing: normal; color: #C00000; background-color: #FFFFFF">
														and Inventors</span></b></font></p>
														<p style="margin: 0 15px" align="justify">&nbsp;</p>
														<table border="0" width="800" cellspacing="0" cellpadding="0">
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../images/sci-delmundo.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font size="3" color="#800080" face="Arial">
																<b>Dr. Fe del Mundo</b></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1911-2011</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Dr. Fe del Mundo invented a bamboo incubator to address the shortage of incubators in rural areas. Her design was practical, cost-effective, and widely recognized.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../images/sci-zara.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font size="3" color="#800080" face="Arial">
																<b>Gregorio Y. Zara</b></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1902-1978</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Gregorio Zara invented the first two-way videophone, known as the "Photo-Phone Signal Separator Network," and held numerous patents for his innovations.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../images/sci-delros.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																Roberto del Rosario</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1919-2003</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Roberto del Rosario patented the "Sing-Along System" in 1975, which evolved into the karaoke machine. His invention became a global entertainment phenomenon.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../images/sci-barba.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																Dr. Ramon C. Barba</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1939-2021</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Dr. Ramon Barba developed a method to induce flowering in mango trees year-round, significantly increasing mango production and benefiting the agricultural industry.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../images/sci-aguilar.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																Dr. Abelardo Aguilar</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1917-1993</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Dr. Abelardo Aguilar discovered erythromycin, an antibiotic used to treat bacterial infections, which led to the development of the drug Ilosone. His work has been acknowledged in the medical community.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../images/sci-banzon.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																Julian Banzon</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1908-1988</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Julian Banzon pioneered the extraction of ethyl esters from coconut and sugarcane as alternative fuels, contributing to the development of renewable energy sources.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="../images/sci-banatao.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																Dado Banatao</span></font></b><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1946-</span>)</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Dado Banatao invented the first single-chip graphical user interface accelerator, laying the foundation for modern GPUs. He also developed the first Windows Graphics Accelerator chip and the Ethernet controller chip, both of which significantly advanced personal computing and networking technologies.<br>
&nbsp; </font></td>
															</tr>
															</table>
														</div>
<p class="MsoNormal" style="text-align: center; margin: 0 0px">
<font face="Arial">

<br/>

				</td>
			</tr>
			<tr>
				<td height="33">
			<p align="center" style="margin-top: 5px; margin-bottom: 5px">
            <font style="font-size: 10pt"><span style="mso-spacerun: yes">
			<font face="Arial" color="#444444">
            Copyright 2017
        </font><a href="/home-science.php"><b>
			<font face="Arial" color="#444444">K</font></b></a><b><font face="Arial" color="#365669"><a href="/home-science.php"><font color="#444444">Pluz.com</font></a></font></b><font face="Arial" color="#444444">. 
			All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>