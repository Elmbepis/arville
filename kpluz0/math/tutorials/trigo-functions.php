<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Trigonometric Functions - MathPluz.com</title>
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
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="center" style="margin-top: 0; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Trigonometric Functions</font></span>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											Trigonometric functions are 
											functions of an angle. That means 
											that for every angle, there exists a 
											real number for each of its 
											trigonometric functions.&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											The six trigonometric functions are 
											the sine, cosine, tangent, cosecant, 
											secant, and cotangent.&nbsp; The 
											cosecant, secant, and cotangent are 
											also referred to as 'reciprocal 
											functions' because they are 
											reciprocals of the three most 
											familiar functions, i.e., sine, 
											cosine, tangent, respectively.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											They are most commonly used in 
											relating the angles of a triangle to 
											the lengths of its sides.&nbsp; 
											Since many real-world problems can 
											be modeled using triangles, 
											trigonometric functions are very 
											important in solving such problems.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											The definition of each trigonometric 
											function is best understood using a 
											right triangle, such as
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">ABC 
											in the figure below.&nbsp;&nbsp; The 
											six trigonometric functions of
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">A 
											of
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">ABC 
											are shown in the table below the 
											figure.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<img border="0" src="images/trigo/trigo-functions-1.jpg" width="338" height="197"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<div align="center">
												<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td colspan="4">
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 14pt; font-weight:700" color="#0000FF">
											THE SIX TRIGONOMETRIC FUNCTIONS:</font></p>
														</td>
													</tr>
													<tr>
														<td width="26%">
											&nbsp;</td>
														<td width="16%">
														&nbsp;</td>
														<td width="46%">
														&nbsp;</td>
														<td width="12%">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="26%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Sine of A</font></td>
														<td width="16%">
														<font face="Arial" style="font-size: 13pt">
														=&nbsp;sin A</font></td>
														<td width="46%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; opposite side 
														/hypotenuse</font></td>
														<td width="12%">
														<font face="Arial" style="font-size: 13pt" color="#990000">
														= a/c</font></td>
													</tr>
													<tr>
														<td width="26%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Cosine of A</font></td>
														<td width="16%">
														<font face="Arial" style="font-size: 13pt">
														= cos A</font></td>
														<td width="46%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; 
														adjacent side/hypotenuse</font></td>
														<td width="12%">
														<font face="Arial" style="font-size: 13pt" color="#990000">
														= b/c</font></td>
													</tr>
													<tr>
														<td width="26%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Tangent of A</font></td>
														<td width="16%">
														<font face="Arial" style="font-size: 13pt">
														= tan A</font></td>
														<td width="46%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= opposite side/adjacent 
														side</font></td>
														<td width="12%">
														<font face="Arial" style="font-size: 13pt" color="#990000">
														= a/b</font></td>
													</tr>
													<tr>
														<td width="26%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Cosecant of A</font></td>
														<td width="16%">
														<font face="Arial" style="font-size: 13pt">
														= csc A</font></td>
														<td width="46%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; hypotenuse/opposite 
														side</font></td>
														<td width="12%">
														<font face="Arial" style="font-size: 13pt" color="#990000">
														= c/a</font></td>
													</tr>
													<tr>
														<td width="26%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Secant of A</font></td>
														<td width="16%">
														<font face="Arial" style="font-size: 13pt">
														= sec A</font></td>
														<td width="46%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; hypotenuse/adjacent 
														side</font></td>
														<td width="12%">
														<font face="Arial" style="font-size: 13pt" color="#990000">
														= c/b</font></td>
													</tr>
													<tr>
														<td width="26%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Cotangent of A</font></td>
														<td width="16%">
														<font face="Arial" style="font-size: 13pt">
														= cot A</font></td>
														<td width="46%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= adjacent side/opposite 
														side</font></td>
														<td width="12%">
														<font face="Arial" style="font-size: 13pt" color="#990000">
														= b/a</font></td>
													</tr>
												</table>
												</div>
												<p>&nbsp;</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Now, let's look at some examples 
											using </font>
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17"></font><font face="Arial" style="font-size: 13pt" color="#333333">XYZ below. 
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">&nbsp;</p>
											<p style="margin-top: 0; margin-bottom: 0">
											<img border="0" src="images/trigo/trigo-functions-2.jpg"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											First, let's solve for the 
											trigonometric functions of
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">X.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td width="13%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											sin X</font></td>
														<td width="48%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; opposite side 
														/hypotenuse</font></td>
														<td width="21%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														65/80.8</font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= 0.804</font></td>
													</tr>
													<tr>
														<td width="13%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											cos X</font></td>
														<td width="48%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; 
														adjacent side/hypotenuse</font></td>
														<td width="21%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														48/80.8</font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= 0.594</font></td>
													</tr>
													<tr>
														<td width="13%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											tan X</font></td>
														<td width="48%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= opposite side/adjacent 
														side</font></td>
														<td width="21%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														65/48</font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= 1.354</font></td>
													</tr>
													<tr>
														<td width="13%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											csc X</font></td>
														<td width="48%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; hypotenuse/opposite 
														side</font></td>
														<td width="21%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														80.8/65</font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= 1.243</font></td>
													</tr>
													<tr>
														<td width="13%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											sec X</font></td>
														<td width="48%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; hypotenuse/adjacent 
														side</font></td>
														<td width="21%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														80.8/48</font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= 1.683</font></td>
													</tr>
													<tr>
														<td width="13%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											cot X</font></td>
														<td width="48%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= adjacent side/opposite 
														side</font></td>
														<td width="21%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														48/65</font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= .738</font></td>
													</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We can do the same for angle
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">Y:<br>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td width="13%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											sin Y</font></td>
														<td width="48%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; opposite side 
														/hypotenuse</font></td>
														<td width="21%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= </font>
														<font color="#990000">
														<span style="font-size: 13pt">
														48</span></font><font face="Arial" style="font-size: 13pt" color="#990000">/80.8</font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= 0.594</font></td>
													</tr>
													<tr>
														<td width="13%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											cos Y</font></td>
														<td width="48%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; 
														adjacent side/hypotenuse</font></td>
														<td width="21%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														65/80.8</font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= 0.804</font></td>
													</tr>
													<tr>
														<td width="13%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											tan Y</font></td>
														<td width="48%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= opposite side/adjacent 
														side</font></td>
														<td width="21%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														48/</font><font color="#990000"><span style="font-size: 13pt">65</span></font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= .738</font></td>
													</tr>
													<tr>
														<td width="13%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											csc Y</font></td>
														<td width="48%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; hypotenuse/opposite 
														side</font></td>
														<td width="21%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														80.8/</font><font color="#990000"><span style="font-size: 13pt">48</span></font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= 1.683</font></td>
													</tr>
													<tr>
														<td width="13%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											sec Y</font></td>
														<td width="48%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; hypotenuse/adjacent 
														side</font></td>
														<td width="21%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														80.8/</font><font color="#990000"><span style="font-size: 13pt">65</span></font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= 1.243</font></td>
													</tr>
													<tr>
														<td width="13%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											cot Y</font></td>
														<td width="48%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= adjacent side/opposite 
														side</font></td>
														<td width="21%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														65/</font><font color="#990000"><span style="font-size: 13pt">48</span></font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														= 1.354</font></td>
													</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											Do you see how the trigonometric 
											functions of
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">X 
											and those of
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">Y 
											are related?&nbsp;&nbsp;
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">X 
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">Y 
											are complementary angles, so their 
											sine and cosine functions are simply 
											interchanged.&nbsp; The same is true 
											for their tangent and cotangent 
											functions, as well as their secant 
											and cosecant functions.</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;&nbsp; </p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											Trigonometric functions are also 
											called circular functions, since 
											they can be derived in terms of the 
											triangle formed by the radius of a 
											circle and the x- and y- coordinates 
											of the point where the radius 
											intersects the circle.</p>
											<font face="Arial" style="font-size: 13pt">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											<a href="tutorials-trigo.php">Back to 
											Trigonometry Tutorials</a></font></p>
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
											</font></font></a></font></font></font>
											</font></font></font></font></font></p></a></font></p></a></font></p>
								</div>
								</td>
							</tr>
							<tr>
								<td valign="bottom" background="tutorial-content.jpg">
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