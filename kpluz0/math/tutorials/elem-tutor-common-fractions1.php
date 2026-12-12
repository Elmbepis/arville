<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Common Fractions - MathPluz.com</title>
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
				<a href="../modules/math-menu.php">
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
		<table border="0" width="900"cellspacing="0" cellpadding="0" id="table7">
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
								<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Common Fractions</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											fraction</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
											is a part of something whole.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											You can use a shape that's divided 
											into several equal parts to show a 
											fraction.&nbsp;&nbsp; For example, 
											to show the fraction </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											2/5</font><font face="Arial" style="font-size: 16pt" color="#333333">, 
											you can use a circle that's divided 
											into five equal slices.&nbsp; You 
											can then shade 2 of these slices, as 
											you can see below.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="30%" cellspacing="0" cellpadding="0">
													<tr>
														<td align="center">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														<img border="0" src="../images/objects/fractions/25-1.jpg" width="132" height="122" style="border: 1px solid #C0C0C0"></font></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 5px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
														2/5</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											The shaded part is 2/5 of the whole 
											circle.&nbsp; The denominator of the 
											fraction is the total number of 
											slices (5).&nbsp; The numerator is 
											the number of shaded slices (2).
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											Looking at pictures of different 
											fractions like the one above will 
											help you understand fractions 
											better.&nbsp; You can use the table 
											of common fractions below to 
											practice identifying common 
											fractions.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
														<p align="center" style="margin-top: 5px; margin-bottom: 15px; margin-left:20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#990000">
														Pictures of Common 
														Fractions</font></span><table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0; margin-top:0; margin-bottom:0">
												<tr>
													<td>
													<p align="center">
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top3.jpg"></font></td>
												</tr>
												<tr>
													<td background="../images/note-mid3.jpg" width="493">
											<div align="center">
												<table border="1" width="80%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-bottom: 5; margin-top:5">
													<tr>
														<td>
														<div align="center">
															<table border="0" width="415" cellspacing="0" cellpadding="0">
																<tr>
																	<td width="138">&nbsp;</td>
																	<td width="138">&nbsp;</td>
																	<td width="139">&nbsp;</td>
																</tr>
																<tr>
																	<td align="center" width="138">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/12-1.jpg" width="132" height="122"></span></font></td>
																	<td align="center" width="138">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/12-2.jpg" width="132" height="122"></span></font></td>
																	<td align="center" width="139">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/22-2.jpg" width="132" height="122"></span></font></td>
																</tr>
																<tr>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	1/2</font></td>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	1/2</font></td>
																	<td width="139" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 20pt" color="#800080">
																	2</font></span><font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">/2 
																	= 1</font></td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td align="center" width="138">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/13-1.jpg" width="132" height="122"></span></font></td>
																	<td align="center" width="138">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/13-2.jpg" width="132" height="122"></span></font></td>
																	<td align="center" width="139">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/23-2.jpg" width="132" height="122"></span></font></td>
																</tr>
																<tr>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	1/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">3</font></span></td>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	1/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">3</font></span></td>
																	<td width="139" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	2/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">3</font></span></td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td align="center" width="138">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/23-1.jpg" width="132" height="122"></span></font></td>
																	<td align="center" width="138">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/33-1.jpg" width="132" height="122"></span></font></td>
																	<td align="center" width="139">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/14-1.jpg" width="132" height="122"></span></font></td>
																</tr>
																<tr>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	2/3</font></td>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	3/3 = 1</font></td>
																	<td width="139" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 20pt" color="#800080">
																	1</font></span><font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">/4</font></td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td align="center" width="138">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/14-3.jpg" width="132" height="122"></span></font></td>
																	<td align="center" width="138">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/24-3.jpg" width="132" height="122"></span></font></td>
																	<td align="center" width="139">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/34-1.jpg" width="132" height="122"></span></font></td>
																</tr>
																<tr>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	1/4</font></td>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 20pt" color="#800080">
																	2</font></span><font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">4</font></span></td>
																	<td width="139" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	3/4</font></td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td align="center" width="138">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/44-1.jpg" width="132" height="122"></span></font></td>
																	<td align="center" width="138">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/15-1.jpg" width="132" height="122"></span></font></td>
																	<td align="center" width="139">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/25-2.jpg" width="132" height="122"></span></font></td>
																</tr>
																<tr>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 20pt" color="#800080">
																	4</font></span><font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">4 
																	= 1</font></span></td>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	1/5</font></td>
																	<td width="139" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 20pt" color="#800080">
																	2</font></span><font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">5</font></span></td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td align="center" width="138">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/35-1.jpg" width="132" height="122"></span></font></td>
																	<td align="center" width="138">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/45-2.jpg" width="132" height="122"></span></font></td>
																	<td align="center" width="139">
																	<font face="Arial">
																	<span style="font-size: 20pt">
																	<img border="0" src="../images/objects/fractions/55-1.jpg" width="132" height="122"></span></font></td>
																</tr>
																<tr>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	3/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">5</font></span></td>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	4/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">5</font></span></td>
																	<td width="139" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	5/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">5 
																	= 1</font></span></td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td align="center" width="138">
																	<img border="0" src="../images/objects/fractions/16-1.jpg" width="132" height="122"></td>
																	<td align="center" width="138">
																	<img border="0" src="../images/objects/fractions/26-1.jpg" width="132" height="122"></td>
																	<td align="center" width="139">
																	<img border="0" src="../images/objects/fractions/36-2.jpg" width="132" height="122"></td>
																</tr>
																<tr>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	1/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">6</font></span></td>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	2/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">6</font></span></td>
																	<td width="139" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	3/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">6</font></span></td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td align="center" width="138">
																	<img border="0" src="../images/objects/fractions/46-2.jpg" width="132" height="122"></td>
																	<td align="center" width="138">
																	<img border="0" src="../images/objects/fractions/56-1.jpg" width="132" height="122"></td>
																	<td align="center" width="139">
																	<img border="0" src="../images/objects/fractions/66-1.jpg" width="132" height="122"></td>
																</tr>
																<tr>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	4/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">6</font></span></td>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	5/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">6</font></span></td>
																	<td width="139" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 20pt" color="#800080">
																	6/6 = 1</font></span></td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td align="center" width="138">
																	<img border="0" src="../images/objects/fractions/17-1.jpg" width="132" height="122"></td>
																	<td align="center" width="138">
																	<img border="0" src="../images/objects/fractions/27-1.jpg" width="132" height="122"></td>
																	<td align="center" width="139">
																	<img border="0" src="../images/objects/fractions/37-1.jpg" width="132" height="122"></td>
																</tr>
																<tr>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	1/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">7</font></span></td>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#800080">
																	2/</font><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt" color="#800080">7</font></span></td>
																	<td width="139" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 20pt" color="#800080">
																	3/7</font></span></td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td align="center" width="138">
																	<img border="0" src="../images/objects/fractions/47-1.jpg" width="132" height="122"></td>
																	<td align="center" width="138">
																	<img border="0" src="../images/objects/fractions/57-1.jpg" width="132" height="122"></td>
																	<td align="center" width="139">
																	<img border="0" src="../images/objects/fractions/67-1.jpg" width="132" height="122"></td>
																</tr>
																<tr>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 20pt" color="#800080">
																	4/7</font></span></td>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 20pt" color="#800080">
																	5/7</font></span></td>
																	<td width="139" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 20pt" color="#800080">
																	6/7</font></span></td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																<tr>
																	<td align="center" width="138">
																	<img border="0" src="../images/objects/fractions/77-1.jpg" width="132" height="122"></td>
																	<td align="center" width="138">
																	<img border="0" src="../images/objects/fractions/18-1.jpg" width="132" height="122"></td>
																	<td align="center" width="139">
																	<img border="0" src="../images/objects/fractions/19-1.jpg" width="132" height="122"></td>
																</tr>
																<tr>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 20pt" color="#800080">
																	7/7 = 1</font></span></td>
																	<td width="138" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 20pt" color="#800080">
																	1/8</font></span></td>
																	<td width="139" align="center">
																	<p style="margin-top: 5px; margin-bottom: 10px">
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 20pt" color="#800080">
																	1/9</font></span></td>
																</tr>
																<tr>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="138" align="center">&nbsp;</td>
																	<td width="139" align="center">&nbsp;</td>
																</tr>
																</table>
														</div>
														</td>
													</tr>
													</table>
											</div>
													</td>
												</tr>
												<tr>
													<td >
<p align="center">
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom3.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt"><a href="home-tutorials.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></font></p>
										</div>
								</td>
							</tr>							<tr>
								<td height="22" valign="bottom">
								<img border="0" src="../../images/lessons-gen-bottom.jpg"></td>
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
        	<a href="../modules/math-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>