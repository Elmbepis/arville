<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Sum and Difference Identities</title>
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
								<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Sum and Difference Identities</font></span></p>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Sum and Difference Identities</font><font face="Arial" style="font-size: 13pt" color="#333333">
											are trigonometric identities that 
											show how to find the sine, cosine, 
											and tangent of the sum or difference 
											of two given angles.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To find the sine of the sum of two 
											given angles, use this formula:</font></p>
											<font face="Arial" style="font-size: 13pt">
											<div align="center">
												<table border="0" width="454" cellspacing="0" cellpadding="0">
													<tr>
														<td>
											<table border="0" width="434" cellspacing="0" cellpadding="0" id="table110" style="margin-left: 0" align="center">
												<tr>
													<td>
													<p align="center">
													<img border="0" src="images/postulates/theorem-note-top.jpg" width="434" height="44"></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
											<font face="Arial" style="font-size: 13pt">
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 14pt" color="#990000">
											Sine of the Sum of Two Angles:</font></p>
											</font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF">
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											sin</font><font face="Arial" style="font-size: 13pt"><font face="Arial" style="font-size: 15pt" color="#0000FF">
											(x + y)</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											= sin </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											x</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											cos </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											y</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											</font>
											</font>
											<font face="Arial" style="font-size: 18pt" color="#990000">
											+</font><font face="Arial" style="font-size: 13pt"><font face="Arial" style="font-size: 15pt" color="#333333"> 
											cos </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											x</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											sin </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											y</font></p></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<p align="center">
<img border="0" src="images/postulates/theorem-note-bottom.jpg" width="434" height="44"></td>
												</tr>
												</table>
														</td>
													</tr>
												</table>
											</div>
											</font>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-size: 13pt" color="#0000FF">&nbsp;
											</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF" face="Arial" style="font-size: 13pt">Examples:</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF" face="Arial" style="font-size: 13pt">&nbsp; </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-size: 13pt">
											<font color="#333333">1.&nbsp;
											</font><font color="#990000">sin (60° 
											+ 30°)</font><font color="#333333"> =
											</font><font color="#990000">sin 
											(90°)</font><font color="#333333"> = 
											sin 60 cos 30 + cos 60 sin 30 </font>
											</font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333" face="Arial" style="font-size: 13pt">
											= (0.866)</font><font color="#333333" face="Arial" style="font-size: 13pt">(0.866)</font><font face="Arial" style="font-size: 13pt"><font color="#333333"> 
											+ (0.5)(0. 5) = </font>
											<font color="#990000">1</font></font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#990000" face="Arial" style="font-size: 13pt">&nbsp; </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-size: 13pt">
											<font color="#333333">2.&nbsp;
											</font><font color="#990000">sin (20° 
											+ 40°)</font><font color="#333333"> =
											</font><font color="#990000">sin 
											(60°)</font><font color="#333333"> = 
											sin 20 cos 40 + cos 20 sin 40 </font>
											</font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333" face="Arial" style="font-size: 13pt">
											= (0.342)(0.766)</font><font face="Arial" style="font-size: 13pt"><font color="#333333"> 
											+ (0.9397)(0. 6428) = </font>
											<font color="#990000">0.866</font></font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											&nbsp;
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;&nbsp;
											</font>
											</p></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To find the sine of the difference 
											of two given angles, use this 
											formula:</font></p>
											<font face="Arial" style="font-size: 13pt">
											<div align="center">
												<table border="0" width="454" cellspacing="0" cellpadding="0">
													<tr>
														<td>
											<table border="0" width="434" cellspacing="0" cellpadding="0" id="table110" style="margin-left: 0" align="center">
												<tr>
													<td>
													<p align="center">
													<img border="0" src="images/postulates/theorem-note-top.jpg" width="434" height="44"></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
											<font face="Arial" style="font-size: 14pt" color="#990000">
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											S</font><font face="Arial" style="font-size: 13pt"><font face="Arial" style="font-size: 14pt" color="#990000">ine of the Difference of Two 
											Angles:</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 15pt" color="#0000FF">
											sin (x - y)</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											= sin </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											x</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											cos </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											y</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											</font>
											</font>
											<font face="Arial" style="font-size: 18pt; font-weight:700" color="#990000"> 
											-</font><font face="Arial" style="font-size: 13pt"><font face="Arial" style="font-size: 15pt" color="#333333"> 
											cos </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											x</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											sin </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											y</font></p></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<p align="center">
<img border="0" src="images/postulates/theorem-note-bottom.jpg" width="434" height="44"></td>
												</tr>
												</table>
														</td>
													</tr>
												</table>
											</div>
											</font>
											<font face="Arial" style="font-size: 13pt">
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF">&nbsp; </font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF" face="Arial" style="font-size: 13pt">Examples:</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF" face="Arial" style="font-size: 13pt">&nbsp; </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">1.&nbsp;
											</font><font color="#990000">sin (60° 
											- 30°)</font><font color="#333333"> =
											</font><font color="#990000">sin 
											(30°)</font><font color="#333333"> = 
											sin 60 cos 30 - cos 60 sin 30 </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333" face="Arial" style="font-size: 13pt">
											= (0.866)(0.866)</font><font color="#333333"> 
											- (0.5)(0. 5) = </font>
											<font color="#990000">0.5</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#990000" face="Arial" style="font-size: 13pt">&nbsp; </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">2.&nbsp;
											</font><font color="#990000">sin (70° 
											- 25°)</font><font color="#333333"> =
											</font><font color="#990000">sin 
											(45°)</font><font color="#333333"> = 
											sin 70 cos 25 - cos 70 sin 25 </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333" face="Arial" style="font-size: 13pt">
											= (0.9397)(0.9063)</font><font color="#333333"> 
											- (0.342)(0. 4226) = </font>
											<font color="#990000">0.7071</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#990000" face="Arial" style="font-size: 13pt">&nbsp;&nbsp; </font>
											<font color="#333333">&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To find the cosine of the sum of two 
											given angles, use this formula:</font></p>
											<div align="center">
												<table border="0" width="454" cellspacing="0" cellpadding="0">
													<tr>
														<td>
											<font face="Arial" style="font-size: 13pt">
											<table border="0" width="434" cellspacing="0" cellpadding="0" id="table110" style="margin-left: 0" align="center">
												<tr>
													<td>
													<p align="center">
													<img border="0" src="images/postulates/theorem-note-top.jpg" width="434" height="44"></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
											<font face="Arial" style="font-size: 13pt">
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 14pt" color="#990000">
											Cosine of the Sum of Two Angles:</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 15pt" color="#0000FF">
											cos (x + y)</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											= cos </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											x</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											cos </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											y</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											</font>
											<font face="Arial" style="font-size: 18pt; font-weight:700" color="#990000"> 
											-</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											sin </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											x</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											sin </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											y</font></p></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<p align="center">
<img border="0" src="images/postulates/theorem-note-bottom.jpg" width="434" height="44"></td>
												</tr>
												</table>
											</font>
														</td>
													</tr>
												</table>
											</div>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF">&nbsp;&nbsp;
											</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF">Examples:</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF">&nbsp; </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">1.&nbsp;
											</font><font color="#990000">cos (60° 
											+ 30°)</font><font color="#333333"> =
											</font><font color="#990000">cos 
											(90°)</font><font color="#333333"> = 
											cos 60 cos 30 - sin 60 sin 30 </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">= (0.5)(0.866) 
											- (0.866)(0. 5) = </font>
											<font color="#990000">0</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#990000">&nbsp; </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">2.&nbsp;
											</font><font color="#990000">cos (25° 
											+ 45°)</font><font color="#333333"> =
											</font><font color="#990000">cos 
											(70°)</font><font color="#333333"> = 
											cos 25 cos 45 - sin 25 sin 45 </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">= 
											(0.9063)(0.7071) - (0.4226)(0. 7071) 
											= </font><font color="#990000">0.342</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#990000">&nbsp; </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#990000">&nbsp; </font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To find the cosine of the difference 
											of two given angles, use this 
											formula:</font></p>
											<div align="center">
												<table border="0" width="454" cellspacing="0" cellpadding="0">
													<tr>
														<td>
											<font face="Arial" style="font-size: 13pt">
											<table border="0" width="434" cellspacing="0" cellpadding="0" id="table110" style="margin-left: 0" align="center">
												<tr>
													<td>
													<p align="center">
													<img border="0" src="images/postulates/theorem-note-top.jpg" width="434" height="44"></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
											<font face="Arial" style="font-size: 13pt">
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 14pt" color="#990000">
											Cosine of the Difference of Two 
											Angles:</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 15pt" color="#0000FF">
											cos (x - y)</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											= cos </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											x</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											cos </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											y</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											</font>
											<font face="Arial" style="font-size: 18pt" color="#990000"> 
											+</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											sin </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											x</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											sin y</font></p></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<p align="center">
<img border="0" src="images/postulates/theorem-note-bottom.jpg" width="434" height="44"></td>
												</tr>
												</table>
											</font>
														</td>
													</tr>
												</table>
											</div>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF">&nbsp; </font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF" face="Arial" style="font-size: 13pt">Examples:</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF" face="Arial" style="font-size: 13pt">&nbsp; </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">1.&nbsp;
											</font><font color="#990000">cos (60° 
											- 30°)</font><font color="#333333"> =
											</font><font color="#990000">cos 
											(30°)</font><font color="#333333"> = 
											cos 60 cos 30 + sin 60 sin 30 </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">= (0.5)(0.866) 
											+ (0.866)(0. 5) = </font>
											<font color="#990000">0.866</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#990000" face="Arial" style="font-size: 13pt">&nbsp; </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">2.&nbsp;
											</font><font color="#990000">cos (60° 
											- 45°)</font><font color="#333333"> =
											</font><font color="#990000">cos 
											(15°)</font><font color="#333333"> = 
											cos 60 cos 45 + sin 60 sin 45 </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">= 
											(0.5)(0.7071) + (0.866)(0. 7071) 
											= </font><font color="#990000">0.9659</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#990000" face="Arial" style="font-size: 13pt">&nbsp;&nbsp; </font>&nbsp; 
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											&nbsp;&nbsp;
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To find the tangent of the sum of two 
											given angles, use this formula:</font></p>
											<div align="center">
												<table border="0" width="454" cellspacing="0" cellpadding="0">
													<tr>
														<td>
											<font face="Arial" style="font-size: 13pt">
											<table border="0" width="434" cellspacing="0" cellpadding="0" id="table110" style="margin-left: 0" align="center">
												<tr>
													<td>
													<p align="center">
													<img border="0" src="images/postulates/theorem-note-top.jpg" width="434" height="44"></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
											<font face="Arial" style="font-size: 14pt" color="#990000">
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											Tangent</font><font face="Arial" style="font-size: 13pt"><font face="Arial" style="font-size: 14pt" color="#990000">
											of the Sum of Two Angles:</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 15pt" color="#0000FF">
											tan (x + y)</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											= [tan </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											x</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											+ tan </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											y</font><font face="Arial" style="font-size: 15pt" color="#333333">] </font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											/</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											[1 - tan </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											x</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											tan </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											y</font><font face="Arial" style="font-size: 15pt" color="#333333">]</font></p></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<p align="center">
<img border="0" src="images/postulates/theorem-note-bottom.jpg" width="434" height="44"></td>
												</tr>
												</table>
											</font>
														</td>
													</tr>
												</table>
											</div>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF">&nbsp; </font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF" face="Arial" style="font-size: 13pt">Examples:</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF" face="Arial" style="font-size: 13pt">&nbsp; </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">1.&nbsp;
											</font><font color="#990000">tan (60° 
											+ 15°)</font><font color="#333333"> =
											</font><font color="#990000">tan 
											(75°)</font><font color="#333333"> = 
											(tan 60 + tan 15) / (1 - tan 60 tan 
											15) </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">= (1.732 + 0.268) 
											/[1 - (1.732)(0.268)] = 2/0.536 = </font>
											<font color="#990000">3.7313</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#990000" face="Arial" style="font-size: 13pt">&nbsp; </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">2.&nbsp;
											</font><font color="#990000">tan (20° 
											+ 35°)</font><font color="#333333"> =
											</font><font color="#990000">tan 
											(55°)</font><font color="#333333"> = 
											(tan 20 + tan 35) / (1 - tan 20 tan 
											35) </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">= (0.364 + 0.7) 
											/[1 - (0.364)(0.7)] = 1.064/0.7452 = </font>
											<font color="#990000">1.4278</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To find the tangent of the difference 
											of two given angles, use this 
											formula:</font></p>
											<div align="center">
												<table border="0" width="454" cellspacing="0" cellpadding="0">
													<tr>
														<td>
											<font face="Arial" style="font-size: 13pt">
											<table border="0" width="434" cellspacing="0" cellpadding="0" id="table110" style="margin-left: 0" align="center">
												<tr>
													<td>
													<p align="center">
													<img border="0" src="images/postulates/theorem-note-top.jpg" width="434" height="44"></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
											<font face="Arial" style="font-size: 14pt" color="#990000">
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											Tangent</font><font face="Arial" style="font-size: 13pt"><font face="Arial" style="font-size: 14pt" color="#990000">
											of the Difference of Two 
											Angles:</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 15pt" color="#0000FF">
											tan (x - y)</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											= [tan </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											x</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											- tan </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											y</font><font face="Arial" style="font-size: 15pt" color="#333333">] </font>
											<font face="Arial" style="font-size: 15pt" color="#990000"> 
											/</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											[1 + tan </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											x</font><font face="Arial" style="font-size: 15pt" color="#333333"> 
											tan </font>
											<font face="Arial" style="font-size: 15pt" color="#0000FF"> 
											y</font><font face="Arial" style="font-size: 15pt" color="#333333">]</font></p></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<p align="center">
<img border="0" src="images/postulates/theorem-note-bottom.jpg" width="434" height="44"></td>
												</tr>
												</table>
											</font>
														</td>
													</tr>
												</table>
											</div>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF" face="Arial" style="font-size: 13pt">Examples:</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#0000FF" face="Arial" style="font-size: 13pt">&nbsp; </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">1.&nbsp;
											</font><font color="#990000">tan (60° 
											- 15°)</font><font color="#333333"> =
											</font><font color="#990000">tan 
											(45°)</font><font color="#333333"> = 
											(tan 60 - tan 15) / (1 + tan 60 tan 
											15) </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">= (1.732 - 0.268) 
											/[1 + (1.732)(0.268)] = 1.464/1.464 
											= </font>
											<font color="#990000">1</font></p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#990000" face="Arial" style="font-size: 13pt">&nbsp; </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">2.&nbsp;
											</font><font color="#990000">tan (75° 
											- 25°)</font><font color="#333333"> =
											</font><font color="#990000">tan 
											(50°)</font><font color="#333333"> = 
											(tan 75 - tan 25) / (1 + tan 75 tan 
											25) </font>
											</p>
											<p align="left" style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font color="#333333">= (3.732 - 0.466) 
											/[1 + (3.732)(0.466)] = 3.266/2.739 
											= </font>
											<font color="#990000">1.1924</font></p>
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
											</font></font>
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