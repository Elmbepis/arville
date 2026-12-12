<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Solving Oblique Triangles</title>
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
								Solving Oblique Triangles</font></span>
								<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp; <br>
											&nbsp; <br>
											Solving an oblique triangle means 
											being able to calculate the unknown 
											measures of its angles and sides 
											based on the known information about 
											its other angles and sides. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											You can always solve an oblique 
											triangle using either the
											<a href="trigo-sine-law.php">Law of 
											Sines</a> or the
											<a href="trigo-cosine-law.php">Law 
											of Cosines</a> if you know the 
											measurements of:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1)&nbsp; one side and two angles (ASA 
											or AAS), </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											or
											2) two sides and an angle opposite 
											to any of these sides (SSA),</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											or
											3) two sides and their included angle 
											(SAS),
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											or
											4) all its three sides (SSS).</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp; 
											</font> </p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Review of the Law of Sines</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp; 
											</font> </p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											For any triangle ABC,&nbsp; wherein
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">A,
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">B, 
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">C 
											are the angles opposite to the sides 
											a, b, and c:&nbsp;&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#003399">
											a/sin A = b/sin B = c/sin C</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Review of the Law of Cosines</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp; 
											</font> </p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											For any triangle ABC,&nbsp; wherein
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">A,
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">B, 
											and
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">C 
											are the angles opposite to the sides 
											a, b, and c:&nbsp;&nbsp; </font>
											</p>
											<p align="left" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#003399">
											a<sup>2</sup> = b<sup>2</sup> + c<sup>2</sup> - 2bc cos A<br>
											b<sup>2</sup> = a<sup>2</sup> + c<sup>2</sup> - 2ac cos B<br>
											c<sup>2</sup> = a<sup>2</sup> + b<sup>2</sup> - 2ab cos C</font></p>
											<p align="left" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#003399">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<img border="0" src="images/trigo/cosine-law-1.jpg"></p>
											<p align="left" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#0000FF">&nbsp;&nbsp;
											</font></p>
											<p align="left" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											Examples of how to solve oblique 
											triangles:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											For all of the following examples, refer to 
											the figure above.&nbsp;</font></p>
											<font face="Arial" style="font-size: 13pt">
											</font>
											</font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">&nbsp;&nbsp; </p>
											</font>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											Case 1<font face="Arial" style="font-size: 13pt" color="#333333">:&nbsp; 
											1 side and 2 angles are given: </font></p></font>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											a = 64;&nbsp;
											m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">B 
											=&nbsp; 
											85 degrees;&nbsp; 
											m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">C 
											=&nbsp; 
											52 degrees&nbsp; </p> </font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Solution: <br>
											m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">A 
											= 180 - 85 - 52 =
											</font>
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											43
											degrees</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Apply the Law of Sines:</font><font face="Arial" style="font-size: 13pt" color="#0000FF"><font face="Arial" style="font-size: 13pt" color="#333333"><br>
											c = 64/sin(43) x sin(52) = 64/0.682 
											x 0.788 = </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											73.9</font><font face="Arial" style="font-size: 13pt" color="#333333"><br>
											b = 64/sin(43) x sin(85) = 64/0.682 
											x 0.9962 = </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											93.48</font><font face="Arial" style="font-size: 13pt" color="#333333"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											</font>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											Case 2</font><font face="Arial" style="font-size: 13pt" color="#333333">:&nbsp; 
											2 sides and an angle opposite to one 
											of them are given</font></p>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">C 
											=&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											52</font><font face="Arial" style="font-size: 13pt" color="#333333"><font face="Arial" style="font-size: 13pt" color="#990000">
											degrees</font>;&nbsp; 
											a = 
											<font face="Arial" style="font-size: 13pt" color="#990000">
											64</font>;&nbsp; c = </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											73.9</p></font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											Solution: </p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											Apply the Law of Sines:</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											73.9/sin(52) = 64/sin A</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											sin A = (64/73.9) x sin(52) = 0.682</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">A 
											= sin<sup>-1 </sup>(0.682) = </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											43 degrees</p></font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">B 
											= 180 - 52 - 43 = </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											85 degrees</p></font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											b = 73.9/sin(52) x sin(85) = </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											93.42</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;&nbsp;&nbsp;
											</font></p>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">Case 
											3:</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											2 sides and their included angle are 
											given</font></p>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">A 
											=&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											43</font><font face="Arial" style="font-size: 13pt" color="#333333"><font face="Arial" style="font-size: 13pt" color="#990000">
											degrees</font>;&nbsp; 
											b = </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											93.4</font><font face="Arial" style="font-size: 13pt" color="#333333">;&nbsp; 
											c = </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											73.9</font><font face="Arial" style="font-size: 13pt" color="#333333">;&nbsp; </font></p>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											Solution: </p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											Apply the Law of Cosines:</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											a<sup>2</sup> = b<sup>2</sup> + c<sup>2</sup> - 2bc cos A<br>
											a<sup>2</sup> = (93.4)<sup>2</sup> + 
											(73.9)<sup>2</sup> - 2(93.4)(73.9) cos(43)<br>
											a<sup>2</sup> = 8723.56 + 5461.21 - 
											(13804.52)(0.73135) = 4088.834<br>
											a = sqrt(4088.834) = </font></font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											63.94</font></p>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											Apply the Law of Sines:<br>
											63.94/sin 43 = 93.4/sinB</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											sin B = (93.4/63.94) x sin(43) = 
											0.9962</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">B 
											= sin<sup>-1</sup>(0.9962) = </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											85 degrees</p>
											</font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">C 
											= 180 - 43 - 85 = </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											52
											degrees</p></font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;&nbsp;&nbsp;
											</font></p>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">Case 
											4:</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											all 3 sides are given</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											a 
											=&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											64</font><font face="Arial" style="font-size: 13pt" color="#333333">;&nbsp; 
											b =
											<font face="Arial" style="font-size: 13pt" color="#990000">
											93.4</font>;&nbsp; c =
											<font face="Arial" style="font-size: 13pt" color="#990000">
											73.9</font>;&nbsp; </p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											Solution: </p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											Apply the Law of Cosines:</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											cos A = (b<sup>2</sup> + c<sup>2</sup> 
											- a<sup>2</sup>)/2bc </p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											cos A =
											<font face="Arial" style="font-size: 13pt">
											((93.4)<sup>2</sup> + (73.9)<sup>2</sup> 
											- </font>(64)<sup>2</sup>)/[(2)(93.4)(73.9)]</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											cos A = 10088.77 / 13804.52</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											cos A = 0.7308</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">A 
											= cos<sup> -1</sup>(0.7308) = </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											43 degrees</font></p>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											Apply the Law of Sines:<br>
											sin B = (93.4/64) x sin(43) = 0.9953<br>
											m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">B 
											= sin<sup>-1</sup>(0.9953) = </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											84.4 degrees</font><font face="Arial" style="font-size: 13pt" color="#333333"><br>
											m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">C 
											= 180 - 43 - 84.4 = </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											52.6 degrees</p>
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
											</font></p>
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