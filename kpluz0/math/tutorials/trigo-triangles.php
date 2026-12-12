<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Triangles</title>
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
								Triangles</font></span>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											triangle</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a polygon with three sides.&nbsp; 
											It also has three corners or 
											vertices. A triangle is denoted by a 
											small triangle sign followed by the 
											names of its vertices written in 
											sequence. For example, the triangle 
											below which has vertices A, B, and C&nbsp; 
											may be denoted by
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">ABC.&nbsp; 
											It may also be denoted by the names
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">BCA,
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">CAB,
											<img border="0" src="images/postulates/triangle-sign.jpg" width="16" height="17">ACB, 
											etc.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<img border="0" src="images/trigo/triangle.jpg" width="327" height="182">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-left: 120">
													<tr>
														<td colspan="2" bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0">
														<p align="center" style="margin-top: 5px; margin-bottom: 5px">
											<font face="Arial" style="font-size: 14pt" color="#0000FF">
														Types of Triangles</font></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="21%">
														<p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Right</font><p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/trigo/tri-right.jpg" width="107" height="92"></font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="79%">
											<p style="margin:8px 5px; ">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A triangle that has a right angle</font></p>
														</td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="21%">
														<p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Equiangular</font><p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/trigo/tri-equia.jpg" width="104" height="95"></font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="79%">
											<p style="margin:8px 5px; ">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A triangle in which all angles are 
											equal, i.e., they all measure 60 
											degrees</font></p></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="21%">
														<p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Equilateral</font><p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/trigo/tri-equi.jpg" width="104" height="95"></font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="79%">
											<p style="margin:8px 5px; ">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A triangle in which all three sides 
											are of the same length</font></p>
														</td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="21%">
														<p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Isosceles</font><p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/trigo/tri-isosceles.jpg" width="73" height="94"></font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="79%">
											<p style="margin:8px 5px; ">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A triangle with two sides that are 
											equal</font></p>
														</td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="21%">
														<p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Oblique</font><p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/trigo/tri-oblique.jpg"></font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="79%">
														<p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt" color="#333333">
														Any triangle that is NOT 
														a right triangle</font></td>
													</tr>
																										<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="21%">
														<p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Scalene</font><p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/trigo/tri-scalene.jpg" width="104" height="75"></font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="79%">
														<p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt" color="#333333">
														A triangle with sides 
											that are all of different lengths</font></td>
													</tr>

																									<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="21%">
														<p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Acute</font><p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/trigo/tri-acute.jpg" width="123" height="72"></font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="79%">
														<p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt" color="#333333">
														A triangle in which all 
											the angles are acute, i.e., less 
											than 90 degrees</font></td>
													</tr>
													</tr>

																									<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="21%">
														<p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Obtuse</font><p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/trigo/tri-obtuse.jpg" width="144" height="47"></font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="79%">
														<p style="margin: 8px 5px">
											<font face="Arial" style="font-size: 13pt" color="#333333">
														A triangle with one 
											angle that is obtuse, i.e., greater 
											than 90 degrees</font></td>
													</tr>
</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											An equilateral triangle is also an 
											equiangular triangle and vice versa.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The angles opposite to the two equal 
											sides&nbsp;of an </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											isosceles triangle</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are also equal.&nbsp; The two equal 
											sides are called </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											legs</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											while the third side is called the
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											base</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											The angle included by the two legs 
											is called the</font><font face="Arial" style="font-size: 13pt" color="#990000"> 
											vertex angle</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											The two equal angles are called
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											base angles</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In a right triangle, the side opposite the right angle is 
											called the </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											hypotenuse</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is also always the longest 
											leg.&nbsp; If the hypotenuse of a 
											right triangle is </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											c</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and the two shorter sides are </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											a</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											b</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											the <a href="trigo-pythagorean.php">
											Pythagorean Theorem</a> states that:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											a<sup>2</sup> + b<sup>2</sup> = c<sup>2</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The sum of the interior angles of a 
											triangle is always </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											180 degrees</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											As such, it can never have more than 
											one interior angle that's greater 
											than 90 degrees. <br>
&nbsp;&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Trigonometry is based primarily on 
											the mathematics of triangles, 
											particularly right triangles.&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Here are some tutorials that you 
											need to visit to know more basic 
											facts about triangles:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											<a href="trigo-triangle-congruences.php">
											Triangle Congruences</a><br>
											</font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<a href="trigo-pythagorean.php">The 
											Pythagorean Theorem</a></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											<a href="trigo-functions.php">
											Trigonometric Functions</a></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<a href="trigo-solving-right-tri.php">
											Solving Right Triangles</a></font></p>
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
											</font></font></p></a></font></p>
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