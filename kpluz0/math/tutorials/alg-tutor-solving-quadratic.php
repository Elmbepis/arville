<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Solving Quadratic Equations - MathPluz.com</title>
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
								<p align="center" style="margin-top: 50px; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Solving Quadratic Equations</font></span></p>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											quadratic equation</font><font face="Arial" style="font-size: 13pt" color="#333333">
											in the variable x
											is an equation that can be written 
											as follows:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0">
											<font face="Arial" style="font-size: 22pt; font-weight:700" color="#990000">
											ax<sup>2</sup> + bx + c = 0</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">where 
											a, b, and c are real numbers and a is not equal to 
											zero.&nbsp; This form wherein the 
											right side of the equation is zero 
											is known as the standard form of the 
											quadratic equation.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp; &nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The word 'quadratic' came from the 
											word 'quadrate', which means square 
											or rectangular.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Here are examples of quadratic 
											equations in standard form:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											a<sup>2</sup> + 7a - 4 = 0</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											(a=1, b=7, c=-4)</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											5x<sup>2</sup> - 6x + 3 = 0</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											(a=5, b=-6, c=3)</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											16y<sup>2</sup> + 17y - 9 = 0</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											(a=16, b=17, c=-9)</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											7z<sup>2</sup> - 9z = 0</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											(a=7, b=-9, c=0)</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											5.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											8j<sup>2</sup> - 24 = 0</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											(a=8, b=0, c=-24)</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To solve for the roots of a 
											quadratic equation, one may use 
											whichever of the following 
											techniques applies:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1. factoring</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2. taking the square root</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3. completing the square</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4. using the quadratic formula
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Solution by Factoring</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If the quadratic equation may be 
											factored as a product of two 
											binomials, then simply equating each 
											of the binomial factors to zero will 
											yield the roots of the equation.&nbsp; 
											Here's an example:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Example # 1</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											w<sup>2</sup> + 13w + 42 = 0</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Factor the quadratic trinomial into 
											two binomials:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											(w+6)(w+7)=0</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Since the equation will only become 
											true if w+6=0 or w+7=0, equate each 
											of the binomials to 0 then solve for 
											w:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											w + 6 = 0 or w = -6</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											w + 7 = 0 or w = -7</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Thus, the roots of</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											w<sup>2</sup> + 13w + 42 = 0</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											-6</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											-7</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To check if these are correct, 
											substitute them one at a time:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											(-6)<sup>2</sup> + (13)(-6) + 42 = 
											36 - 78 + 42 = 0</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											(-7)<sup>2</sup> + (13)(-7) + 42 = 
											49 - 91 + 42 = 0</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Example # 2</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											2g<sup>2</sup> - g - 10 = 0</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Factor the quadratic trinomial into 
											two binomials:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											(2g-5)(g+2)=0</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Since the equation will only become 
											true if 2g-5=0 or g+2=0, equate each 
											of the binomials to 0 then solve for 
											g:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2g - 5 = 0 or g = 5/2</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											g + 2 = 0 or g = -2</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Thus, the roots of</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											2g<sup>2</sup> - g - 10 = 0</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											5/2</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											-2</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To check if these are correct, 
											substitute them one at a time:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2(5/2)<sup>2</sup> - 5/2 - 10 = 25/2 
											- 5/2 - 10 = 10 - 10 = 0</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2(-2)<sup>2</sup> - (-2) - 10 = 8 + 
											2 - 10 = 0</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Solution by </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Taking the Square Root</font></span></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If the quadratic equation has no 
											first degree term, the quadratic 
											equation may be written as follows:
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											x<sup>2</sup> = d.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The roots of such a quadratic 
											equation are therefore just the 
											positive and negative square roots 
											of d.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Example # 1</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											k<sup>2</sup> = 25</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The roots of this equation are 
											therefore the positive and negative 
											square roots of 25, or&nbsp; k = +5, 
											-5.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											This technique is also applicable to 
											quadratic equations that equate 
											perfect square trinomials to a 
											constant such as in the following 
											example.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Example # 2</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											p<sup>2</sup> + 4p + 4 = 36</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Factor the equation this way:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											(p + 2)<sup>2</sup> = 36</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Take the square roots of both sides:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											p + 2 = &#8730;36</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											p + 2 = +/- 6</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											p = 6-2 and p = -6-2</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Thus, the roots of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											p<sup>2</sup> + 4p + 4 = 36</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											4</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											-8</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Solution by Completing the Square</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In the last example, we solved for 
											the roots of the quadratic equation 
											simply by the taking the square 
											roots of both sides of the equation 
											because the left side of the 
											equation is a perfect square 
											trinomial. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											One can also modify a quadratic 
											equation such that the left side 
											will become a perfect square square 
											trinomial, making it easier to 
											solve.&nbsp; This technique is known 
											as 'completing the square'. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To complete the square of the 
											expression 'x<sup>2</sup> + bx', add 
											the square of 1/2 of b to the 
											expression, i.e., add (b/2)<sup>2</sup> 
											to the expression.&nbsp; The 
											resulting expression will be a 
											perfect square trinomial:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											x<sup>2</sup> + bx + (b/2)<sup>2</sup> 
											=&nbsp; (x + b/2)<sup>2</sup></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Here's an example:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Example # 1</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											h<sup>2</sup> + 16h - 17 = 0</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											First, add 17 to both sides to 
											transfer the constant to the right 
											side:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											h<sup>2</sup> + 16h = 17&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Now add the square of 1/2 the 
											coefficient of h to both sides:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											h<sup>2</sup> + 16h + (16/2)<sup>2</sup> 
											= 17 + (16/2)<sup>2</sup></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											h<sup>2</sup> + 16h + (8)<sup>2</sup> 
											= 17 + (8)<sup>2</sup></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											h<sup>2</sup> + 16h + 64 = 17 + 64</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											(h + 8)<sup>2</sup> = 81</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Take the square roots of both sides:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											h + 8 = +/- 9</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											h + 8 = 9 or h = 1</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											h + 8 = -9 or h = -17</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Thus, the roots of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											h<sup>2</sup> + 16h - 17 = 0</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											1</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											-17</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Example # 2</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											3q<sup>2</sup> - 12q + 5 = 0</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											First, divide the equation by 3 to 
											remove the coefficient of q<sup>2</sup>:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											q<sup>2</sup> - 4q + 5/3 = 0&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Add -5/3 to both sides to transfer 
											the constant to the right side:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											q<sup>2</sup> - 4q = -5/3</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Add (-4/2)<sup>2</sup> or 4 to both 
											sides to complete the square:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											q<sup>2</sup> - 4q + 4 = -5/3 + 4</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Take the square roots of both sides:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											q - 2 = +/- &#8730;(7/3)</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											q = 2 + &#8730;(7/3) and q = 2 - &#8730;(7/3)</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Thus, the roots of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											3q<sup>2</sup> - 12q + 5 = 0</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											2 + &#8730;(7/3)</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											2 - &#8730;(7/3)</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Solution </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Using the Quadratic Formula</font></span></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The last technique for solving the 
											roots of a quadratic equation is by 
											using the quadratic formula.&nbsp; 
											This technique is applicable to any 
											quadratic equation.&nbsp; To learn 
											more about this technique, click on 
											this link:
											<a href="alg-tutor-quadratic-formula.php">
											The Quadratic Formula </a></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											<a href="tutorials-algebra.php">Back to 
											Algebra Tutorials</a></font></p>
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
											</font></font></p></font></p></a></font></p>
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