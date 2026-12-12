<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Scientists and Inventors - Tutorials - SciencePluz.com</title>
<script language="JavaScript">
<!--
function FP_swapImg() {//v1.0
 var doc=document,args=arguments,elm,n; doc.$imgSwaps=new Array(); for(n=2; n<args.length;
 n+=2) { elm=FP_getObjectByID(args[n]); if(elm) { doc.$imgSwaps[doc.$imgSwaps.length]=elm;
 elm.$src=elm.src; elm.src=args[n+1]; } }
}

function FP_preloadImgs() {//v1.0
 var d=document,a=arguments; if(!d.FP_imgs) d.FP_imgs=new Array();
 for(var i=0; i<a.length; i++) { d.FP_imgs[i]=new Image; d.FP_imgs[i].src=a[i]; }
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

<body style="background-repeat: repeat-x; background-position: top left;" background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/backb.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="../modules/science-menu.php">
				<img border="0" src="../../images/header-logo.jpg"></a></td>
				<td width="133" valign="top">
										<a href="../../how-to-use-kpluz.php">
										<img border="0" id="img1" src="../../images/header1a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="../../bluebars_student.php">
										<img border="0" id="img2" src="../../images/header2a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="../../programs.php">
										<img border="0" id="img3" src="../../images/header3a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../community.php">
										<img border="0" id="img4" src="../../images/header4a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../contact.php">
										<img border="0" id="img5" src="../../images/header5a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img5',/*url*/'../../images/header5c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img5',/*url*/'../../images/header5b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="../../logout.php">
										<img border="0" id="img6" src="../../images/header6a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img6',/*url*/'../../images/header6b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img6',/*url*/'../../images/header6a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img6',/*url*/'../../images/header6c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img6',/*url*/'../../images/header6b.jpg')"></a></td>
			</tr>
		</table>
	</div>
	</td></tr></table>

</div>

	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0" id="table7">
			<tr>
				<td>
				<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table32">
					<tr>
						<td>
						<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table51">
							<tr>
								<td height="45" valign="bottom">
								<img border="0" src="../../images/lessons-gen-top.jpg"></td>
							</tr>
							<tr>
								<td  valign="top" background="../../images/lessons-gen-content.jpg">
								<div align="center">
											<div align="center">
<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
								<span style="font-weight: 700">
								<font face="Arial" color="#990000" style="font-size: 20pt">
								Scientists and Inventors</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											
											<div align="center">
												<table border="0" width="600" cellspacing="0" cellpadding="0" style="margin-left: 0px; margin-right: 0px">
													<tr>
														<td style="border: 0px solid #CCCCCC; ">
														<table border="0" width="100%" cellspacing="0" cellpadding="0">
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/sci-einstein.jpg"></td>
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
																of relativity. 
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
																<img border="0" src="images/sci-newton.jpg"></td>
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
																who developed 
																the laws of 
																motion and the 
																theory of 
																universal 
																gravitation. 
																Newton also made 
																contributions to 
																optics and 
																co-invented 
																calculus. <br>
																</font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/sci-galileo.jpg"></td>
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
																falling bodies. He 
																constructed a 
																telescope with 
																which he discovered 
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
																<img border="0" src="images/sci-tesla.jpg"></td>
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
																inventor and engineer best 
																known for his 
																contributions to 
																the design of 
																the modern 
																alternating 
																current (AC) 
																electricity 
																supply system. <br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 25px; margin-bottom: 25px">
																<img border="0" src="images/sci-pasteur.jpg"></td>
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
																<img border="0" src="images/sci-curie.jpg"></td>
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
																did 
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
																<img border="0" src="images/sci-edison.jpg"></td>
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
																devices, including 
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
														</td>
													</tr>
													<tr>
														<td style="border: 0px solid #CCCCCC; ">
														<table border="0" width="100%" cellspacing="0" cellpadding="0">
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/sci-archimedes.jpg"></td>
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
																designed 
																many useful machines 
																and made great 
																contributions to 
																mathematics. 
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
																<img border="0" src="images/sci-bell.jpg" width="113" height="154"></td>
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
																Bell was a great 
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
																<img border="0" src="images/sci-bohr.jpg"></td>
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
																who contributed 
																greatly to the 
																understanding 
																the structure of 
																atoms.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/sci-copernicus.jpg" width="115" height="155"></td>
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
																mathematician 
																and astronomer 
																who&nbsp; was 
																the 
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
																<img border="0" src="images/sci-darwin.jpg"></td>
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
																<img border="0" src="images/sci-faraday.jpg"></td>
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
																He 
																also invented 
																the dynamo.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/sci-maxwell.jpg"></td>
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
																He came up with equations 
																that relates 
																electricity, 
																magnetism, and 
																optics to the 
																electromagnetic 
																field.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/sci-mendel.jpg"></td>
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
																Mendel is 
																considered as 
																the founder of 
																the modern 
																science of 
																genetics. Mendel's 
																pea plant 
																experiments 
																established many 
																of the rules of 
																heredity.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="142" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/sci-mendeleev.jpg"></td>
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
																created his own 
																version of the 
																periodic table 
																of elements and 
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
																<img border="0" src="images/sci-planck.jpg"></td>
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
																1918. </font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">&nbsp;
																</font></p></td>
															</tr>
														</table>
														<table border="0" width="600" cellspacing="0" cellpadding="0">
															<tr>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																<b>John Dalton</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1766-1844</span>)</span></font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																John Dalton was 
																an English 
																chemist, 
																meteorologist, 
																and physicist. 
																He is best known 
																for his 
																work 
																in developing 
																the 
																modern atomic 
																theory and his 
																research into 
																color blindness. <br>
&nbsp;&nbsp; </font></p></td>
															</tr>
															<tr>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																<b>Paul Dirac</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1902-1984</span>)</span></font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Paul Adrien 
																Maurice Dirac was an 
																English 
																theoretical 
																physicist who 
																made great 
																contributions to 
																both quantum 
																mechanics and 
																quantum 
																electrodynamics. 
																He received a 
																Nobel prize in 
																1933 for the 
																work on 
																anti-particles. <br>
&nbsp;&nbsp; </font></p></td>
															</tr>
															<tr>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																<b>William 
																Harvey</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1578-1657</span>)</span></font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																William Harvey 
																was an English 
																physician. He 
																was the first to 
																describe 
																completely and 
																in detail the 
																circulation and 
																properties of 
																blood being 
																pumped to the 
																brain and body 
																by the heart.<br>
&nbsp;&nbsp; </font></p></td>
															</tr>
															<tr>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																<b>Heinrich 
																Hertz</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1857-1894</span>)</span></font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Heinrich Rudolf 
																Hertz was a 
																German physicist 
																who was the 
																first to really 
																prove the 
																existence of 
																electromagnetic 
																waves. <br>
&nbsp;&nbsp; </font></p></td>
															</tr>
															<tr>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																<b>Robert Hooke</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1635-1703</span>)</span></font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Robert Hooke was 
																an English 
																physicist, 
																inventor, and 
																architect. He 
																discovered the 
																law of 
																elasticity. 
																Hooke developed 
																the balance 
																spring, 
																which for the 
																first time 
																enabled a 
																portable 
																timepiece - a 
																watch - to keep 
																time accurately.<br>
&nbsp;&nbsp; </font></p></td>
															</tr>
															<tr>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																<b>Johannes 
																Kepler</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1571-1630</span>)</span></font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Johannes Kepler 
																was a German 
																mathematician, 
																astronomer, and 
																astrologer. He 
																is best known 
																for his laws of 
																planetary 
																motion. He 
																proved that the 
																planets orbit 
																the sun in 
																elliptical 
																paths. <br>
&nbsp;&nbsp; </font></p></td>
															</tr>
															<tr>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																<b>Antonie van 
																Leeuwenhoek</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1632-1723</span>)</span></font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Antonie van 
																Leeuwenhoek was 
																a Dutch 
																tradesman and 
																scientist. He is 
																commonly known 
																as &quot;the Father 
																of 
																Microbiology&quot;, 
																and was the first to 
																observe and 
																describe&nbsp; microorganisms. <br>
&nbsp;&nbsp; </font></p></td>
															</tr>
															<tr>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																<b>Joseph Lister</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1827-1912</span>)</span></font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Joseph Lister 
																was a British 
																surgeon and a 
																pioneer of 
																antiseptic 
																surgery. Lister 
																found a way to 
																sterilize 
																surgical 
																instruments and 
																to clean wounds, 
																reducing 
																infections after 
																operations. He 
																therefore 
																made surgery 
																safer for 
																patients.<br>
&nbsp;&nbsp; </font></p></td>
															</tr>
															<tr>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																<b>Guglielmo 
																Marconi</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1874-1937</span>)</span></font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Guglielmo 
																Marconi was an 
																Italian inventor 
																and electrical 
																engineer, known 
																for his 
																work 
																on long-distance 
																radio 
																transmission and 
																for his 
																development of 
																Marconi's law 
																and a radio 
																telegraph 
																system.<br>
&nbsp;&nbsp; </font></p></td>
															</tr>
															<tr>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 12pt">
																<b>Blaise Pascal</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1623-1662</span>)</span></font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Blaise Pascal 
																was a French 
																mathematician, 
																physicist, 
																inventor, and 
																philosopher. He 
																developed a 
																table for 
																presenting 
																binomial 
																coefficients, 
																now called 
																Pascal's 
																triangle. He 
																also made great 
																contributions to 
																the science of 
																hydraulics. <br>
&nbsp;&nbsp; </font></p></td>
															</tr>
															<tr>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font size="3" color="#800080" face="Arial">
																<b>Alessandro 
																Volta</b></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1745-1827</span>)</span></font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 11pt" color="#333333">
																Alessandro Volta 
																was an Italian 
																physicist known 
																for the 
																invention of the 
																battery in the 
																1800s.<br>
&nbsp;&nbsp; </font></p></td>
															</tr>
															<tr>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 11pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font size="3" color="#800080" face="Arial">
																<b>James Watt</b></font><font face="Arial" color="#BB0000"><span style="font-size: 11pt"> 
																(<span class="st">1736-1819</span>)</span></font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#333333" style="font-size: 11pt">
																James Watt was a 
																Scottish 
																inventor and 
																mechanical 
																engineer who is 
																regarded as the 
																inventor of the 
																modern steam 
																engine.<br>
&nbsp;&nbsp; 
																</font></p></td>
															</tr>
														</table>
														</td>
													</tr>
													</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt"><a href="home-tutorials.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
								</div>
								</td>
							</tr>
							
							
							<tr>
								<td valign="bottom" >
								<img border="0" src="../../images/lessons-gen-bottom.jpg" width="900" ></td>
							</tr>
							</table>
						</td>
					</tr>
					</table>
				</td>
			</tr>
			<tr>
				<td bgcolor="#0086CE">
			<p align="center" style="margin-top: 5px; margin-bottom: 5px">
            <font style="font-size: 10pt"><span style="mso-spacerun: yes">
			<font face="Arial" color="#FFFFFF">
            Copyright&nbsp; 2010
        </font><b><font face="Arial" color="#365669">
        	<a href="../modules/science-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>