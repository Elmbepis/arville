<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>The Isosceles Triangle Theorem - MathPluz.com</title>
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
								<td valign="bottom" background="tutorial-content.jpg">
								<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table110">
									<tr>
										<td height="64" valign="bottom" background="../tutorials/../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										The Isosceles Triangle Theorem</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0">
										&nbsp;
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp;&nbsp;&nbsp; </font></p>
											<table border="0" width="434" cellspacing="0" cellpadding="0" id="table111">
												<tr>
													<td>
													<img border="0" src="images/postulates/theorem-note-top.jpg" width="434" height="44"></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
													<p style="margin: 0 35px" align="center">
													<font face="Arial" style="font-size: 13pt" color="#333333">
													If two sides of a triangle 
													are congruent, then the 
													angles opposite these sides 
													are congruent.</font></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<img border="0" src="images/postulates/theorem-note-bottom.jpg" width="434" height="44"></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Let's refer to triangle ABC below.&nbsp; 
											According to this theorem, if
											<img border="0" src="images/postulates/segment-ab.jpg" width="30" height="20">
											<img border="0" src="images/postulates/congruency-sign.jpg"><img border="0" src="images/postulates/segment-ac.jpg" width="27" height="20">, then 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">B
											<img border="0" src="images/postulates/congruency-sign.jpg"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">C. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<img border="0" src="images/theorems/th-006-1.jpg"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 14pt" color="#CC0000">
											Proof</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp; </p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Let's look at the correspondence 
											between triangle ABC and triangle ACB, which is also itself:&nbsp;
											ABC<img border="0" src="images/postulates/arrows-opposite.jpg" width="31" height="20">ACB.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											From this, we observe the following:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/segment-ab.jpg" width="30" height="20"><img border="0" src="images/postulates/arrows-opposite.jpg" width="31" height="20"><img border="0" src="images/postulates/segment-ac.jpg" width="27" height="20"></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/segment-ac.jpg" width="27" height="20"><img border="0" src="images/postulates/arrows-opposite.jpg" width="31" height="20"></font><font face="Arial" style="font-size: 13pt"><img border="0" src="images/postulates/segment-ab.jpg" width="30" height="20"></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17"></font><font face="Arial" style="font-size: 13pt" color="#333333">A<img border="0" src="images/postulates/arrows-opposite.jpg" width="31" height="20"><img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">A.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Note that these constitute an SAS correspondence. 
											Thus, based on the SAS Postulate,
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17"> ABC
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">ACB.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Because of the congruence between 
											these two triangles, we conclude 
											that 
											all pairs of their corresponding parts are 
											also congruent. As such,
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">B
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">C.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 14pt" color="#CC0000">
											Summary of Proof Statements and 
											Reasons</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<div align="left">
												<table border="0" width="73%" cellspacing="0" cellpadding="0" id="table112" style="margin-left: 120">
													<tr>
														<td align="left">
											<p style="margin-right: 15px; margin-top: 5px; margin-bottom: 5px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1. Given:</font></p>
														<p style="margin-right: 15px; margin-top: 5px; margin-bottom: 5px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/segment-ab.jpg" width="30" height="20">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/segment-ac.jpg" width="27" height="20">. </font></p>
											<p style="margin-right: 15px; margin-top: 5px; margin-bottom: 5px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/segment-ac.jpg" width="27" height="20">
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/segment-ab.jpg" width="30" height="20">.</font></p>
														<p style="margin-right: 15px; margin-top: 5px; margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="left">
											<p style="margin-right: 15px; margin-top: 5px; margin-bottom: 5px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2. By Reflexive Property:</font></p>
														<p style="margin-right: 15px; margin-top: 5px; margin-bottom: 5px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">A
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">A. </font></p>
														<p style="margin-right: 15px; margin-top: 5px; margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="left">
											<p style="margin-right: 15px; margin-top: 5px; margin-bottom: 5px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3. By applying the SAS Postulate on 
											Statements 1 and 2:</font></p>
														<p style="margin-right: 15px; margin-top: 5px; margin-bottom: 5px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">ABC
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">ACB. </font></p>
														<p style="margin-right: 15px; margin-top: 5px; margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="left" valign="top">
											<p style="margin-right: 15px; margin-top: 5px; margin-bottom: 5px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4. By the definition of triangle 
											congruence:</font></p>
														<p style="margin-right: 15px; margin-top: 5px; margin-bottom: 5px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">B
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">C.</font></p>
														</td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 14pt" color="#CC0000">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 14pt" color="#CC0000">
											Definitions</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											An </font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											isosceles triangle</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a triangle with two congruent sides. The remaining 
											side is the base. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The two angles 
											that include the base are called 'base 
											angles'. The base 
											angles of an isosceles triangle are 
											congruent.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The angle opposite the base is 
											called the 'vertex angle'. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											scalene triangle</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a triangle whose three sides are 
											all non-congruent. Thus, no two 
											sides of a scalene triangle are 
											congruent.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											equilateral triangle </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											is a triangle whose three sides are 
											congruent.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											An </font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											equiangular triangle</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a triangle whose angles are all congruent.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 14pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 14pt" color="#CC0000">
											Corollary:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp;&nbsp;&nbsp; </font></p>
											<table border="0" width="434" cellspacing="0" cellpadding="0" id="table113">
												<tr>
													<td>
													<img border="0" src="images/postulates/theorem-note-top.jpg" width="434" height="44"></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
											<p style="margin:0 35px; " align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Every equilateral triangle is 
											equiangular.</font></p>
													</td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<img border="0" src="images/postulates/theorem-note-bottom.jpg" width="434" height="44"></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 14pt" color="#CC0000">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In any equilateral triangle ABC, BC = AC = AB, 
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">A
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">B
											<img border="0" src="images/postulates/congruency-sign.jpg" width="23" height="19"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">C.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											<a href="tutorials-geom.php">Back to 
											Geometry Tutorials</a></font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
											</font></font></a></font></p></font></p></a></font></p>
										</div>
										</td>
									</tr>
								</table>
								<img border="0" src="../../images/lessons-gen-bottom.jpg" width="900"></td>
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