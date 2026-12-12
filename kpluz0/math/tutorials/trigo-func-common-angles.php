<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Circular Functions of Common Angles</title>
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
								Circular Functions of</font></span><p align="center" style="margin-top: 0; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Common Angles</font></span>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp; &nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp; &nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The figure below shows a unit circle 
											and its points that correspond to 
											the most common angles formed by the 
											radius with respect to the positive 
											x-axis.&nbsp; The x and y 
											coordinates of each point, which are 
											also the cosine and sine values of 
											its corresponding angle, are also 
											shown. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If 
											you need to know more about circular 
											functions, please visit this 
											tutorial first: </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<a href="trigo-circular-functions.php">
											The Unit Circle and Circular 
											Functions</a></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<img border="0" src="images/trigo/trigo-func-common.jpg" width="395" height="360"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Below is a table showing the cosine, 
											sine, and tangent values
											for these common angles.&nbsp; Note 
											that the tangent values are just the 
											sine values divided by the cosine 
											values. The secant, cosecant, and 
											cotangent values are just the 
											reciprocals of the cosine, sine, and 
											tangent values, respectively.</font></p>
											<div align="left">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 5px">
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											Cosine, Sine, and Tangent Values of 
											Common Angles</font></p>
												<table border="0" width="530" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-right:80">
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 11pt; font-weight: 700" color="#990000">Angle (deg)</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<b>
														<font face="Arial" style="font-size: 11pt" color="#990000">Angle (rad)</font></b></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<b>
														<font face="Arial" style="font-size: 11pt" color="#990000">cos</font></b></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<b>
														<font face="Arial" style="font-size: 11pt" color="#990000">sin</font></b></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<b>
														<font face="Arial" style="font-size: 11pt" color="#990000">tan</font></b></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight:700">0</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">0</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">1</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">0</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">0</font></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight:700">30</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">&#960;/6</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-s32.jpg" width="23" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-12.jpg"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-1s3.jpg"></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight:700">45</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">&#960;/</font><font face="Arial" size="2">4</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-s22.jpg" width="23" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-s22.jpg" width="23" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">1</font></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight:700">60</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">&#960;/</font><font face="Arial" size="2">3</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-12.jpg"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-s32.jpg" width="23" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-s3.jpg" width="27" height="29"></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight:700">90</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">&#960;/</font><font face="Arial" size="2">2</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">0</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">1</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">undefined</font></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight:700">120</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">2&#960;/</font><font face="Arial" size="2">3</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-n12.jpg" width="23" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-s32.jpg" width="23" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-ns3.jpg" width="27" height="29"></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight: 700">135</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">3&#960;/</font><font face="Arial" size="2">4</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-ns22.jpg" width="27" height="29"><font face="Arial" size="2">
														</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">&nbsp;</font><img border="0" src="images/trigo/func-s22.jpg" width="23" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">-1 
														</font></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight:700">150</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">5&#960;/</font><font face="Arial" size="2">6</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-ns32.jpg" width="27" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-12.jpg"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-n1s3.jpg" width="27" height="29"></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight: 700">180</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">&#960;</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">-1</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">0</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">0</font></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight: 700">210</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">7</font><font face="Arial" style="font-size: 10pt">&#960;/6</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-ns32.jpg" width="27" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-n12.jpg" width="23" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-1s3.jpg"></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight: 700">225</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">5</font><font face="Arial" style="font-size: 10pt">&#960;/4</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-ns22.jpg" width="27" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-ns22.jpg" width="27" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">1</td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight: 700">240</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">4</font><font face="Arial" style="font-size: 10pt">&#960;/</font><font face="Arial" size="2">3</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-n12.jpg" width="23" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-ns32.jpg" width="27" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-s3.jpg" width="27" height="29"></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight: 700">270</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">3</font><font face="Arial" style="font-size: 10pt">&#960;/2</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">0</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">-1</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">undefined</font></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight: 700">300</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">5&#960;/</font><font face="Arial" size="2">3</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-12.jpg"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-ns32.jpg" width="27" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-ns3.jpg" width="27" height="29"></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight: 700">315</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">7&#960;/4</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-s22.jpg" width="23" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-ns22.jpg" width="27" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">-1</td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight: 700">330</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">11</font><font face="Arial" style="font-size: 10pt">&#960;/6</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-s32.jpg" width="23" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-n12.jpg" width="23" height="29"></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<img border="0" src="images/trigo/func-n1s3.jpg" width="27" height="29"></td>
													</tr>
													<tr>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt; font-weight: 700">360</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 10pt">2&#960;</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">1</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">0</font></td>
														<td bordercolor="#C0C0C0" style="border: 1px solid #C0C0C0" width="106" align="center">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" size="2">0</font></td>
													</tr>
											</table>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<font face="Arial" style="font-size: 13pt">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="center">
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
											</font></font></font></font></p></a></font></p>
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