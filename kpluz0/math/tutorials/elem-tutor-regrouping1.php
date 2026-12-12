<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Regrouping - MathPluz.com</title>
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
										Regrouping</font></span>
										<div align="center">
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	In math, regrouping 
																	means 
																	combining 
																	ones into 
																	groups of 
																	ten.&nbsp;&nbsp; 
																	It may also 
																	mean 
																	breaking 
																	apart groups 
																	of ten into 
																	ones.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	If you have 
																	10 sticks, 
																	you can tie 
																	them 
																	together 
																	into one 
																	bundle.&nbsp; 
																	This is just 
																	one bundle, 
																	but it still 
																	has 10 
																	sticks in 
																	it.&nbsp; 
																	This is the 
																	idea of 
																	regrouping.&nbsp; 
																	You can turn 
																	10 ones into 
																	one group of 
																	10.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
																	</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<p align="center">
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-blue.jpg"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-blue.jpg" width="500">
											<div align="center">
												<table border="1" width="80%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-left: 40px; margin-right: 35px; margin-top: 10px; margin-bottom: 10px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#990000">
														Regrouping Ones into 
														Ten</font></span></td>
													</tr>
													<tr>
														<td align="center" width="485" colspan="2">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="206">
														<p style="margin-top: 10px; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font></td>
														<td align="center" width="207">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/sticks.jpg" width="40" height="71"></font></p>
														</td>
													</tr>
													<tr>
														<td align="center" width="206">
														<p style="margin-top: 0; margin-bottom: 0">
														<font color="#CC0066" face="Arial" style="font-size: 16pt; font-weight:700">10</font><font color="#800080" face="Arial" style="font-size: 16pt; font-weight:700"> 
														ones
														</font></td>
														<td align="center" width="207">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#CC0066">
														1</font></span><font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080"> ten</font></td>
													</tr>
													</table>
											</div>
													</td>
												</tr>
												<tr>
													<td >
<p align="center">
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-blue.jpg"></font></td>
												</tr>
												</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">
																	You can 
																	untie the 
																	bundle again 
																	to get ten 
																	individual 
																	sticks.&nbsp; 
																	In the same 
																	way, you can 
																	turn a group 
																	of 10 into 
																	10 ones.
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<p align="center">
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-blue.jpg"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-blue.jpg" width="500">
											<div align="center">
												<table border="1" width="80%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-left: 40px; margin-right: 35px; margin-top: 10px; margin-bottom: 10px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#990000">
														Regrouping Ten into Ones</font></span></td>
													</tr>
													<tr>
														<td align="center" width="485" colspan="2">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="206">
														<p style="margin-top: 10px; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/sticks.jpg" width="40" height="71"> </font></td>
														<td align="center" width="207">
														<p style="margin-top: 10px; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"></font></p>
														</td>
													</tr>
													<tr>
														<td align="center" width="206">
														<p style="margin-top: 0; margin-bottom: 0">
														<font color="#CC0066" face="Arial" style="font-size: 16pt; font-weight:700">1</font><font color="#800080" face="Arial" style="font-size: 16pt; font-weight:700"> 
														ten</font></td>
														<td align="center" width="207">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#CC0066">
														10</font></span><font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080"> 
														ones</font></td>
													</tr>
													</table>
											</div>
													</td>
												</tr>
												<tr>
													<td >
<p align="center">
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-blue.jpg"></font></td>
												</tr>
												</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											Below are more examples of 
											regrouping ones into groups of ten.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<p align="center">
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-blue.jpg"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-blue.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<div align="center">
												<table border="1" width="80%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-left: 40px; margin-right: 35px; margin-top: 10px; margin-bottom: 10px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#990000">
														Regrouping Ones into 
														Tens</font></span></td>
													</tr>
													<tr>
														<td align="center" width="485" colspan="2">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="206">
														<p style="margin-top: 10px; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font>
														</p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font></td>
														<td align="center" width="207">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/sticks.jpg" width="40" height="71"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font></p></td>
													</tr>
													<tr>
														<td align="center" width="206">
														<p style="margin-top: 0; margin-bottom: 0">
														<font color="#CC0066" face="Arial" style="font-size: 16pt; font-weight:700">15</font><font color="#800080" face="Arial" style="font-size: 16pt; font-weight:700"> 
														ones
														</font></td>
														<td align="center" width="207">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#CC0066">
														1</font><font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080"> 
														ten and </font>
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#CC0066">
														5</font><font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080"> 
														ones</font></td>
													</tr>
													<tr>
														<td align="center" width="206">
														<p style="margin-top: 10px; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font>
														</p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font></td>
														<td align="center" width="207">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/sticks.jpg" width="40" height="71"><img border="0" src="../images/objects/sticks.jpg" width="40" height="71"> </font></p></td>
													</tr>
													<tr>
														<td align="center" width="206">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#CC0066">
														20</font></span><font color="#800080" face="Arial" style="font-size: 16pt; font-weight:700"> 
														ones
														</font></td>
														<td align="center" width="207">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#CC0066">
														2</font><font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080"> tens</font></td>
													</tr>
													<tr>
														<td align="center" width="485" colspan="2">
														&nbsp;</td>
														</tr>
													<tr>
														<td align="center" width="206">
														<p style="margin-top: 10px; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font>
														</p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font>
														</p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font></td>
														<td align="center" width="207">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/sticks.jpg" width="40" height="71"><img border="0" src="../images/objects/sticks.jpg" width="40" height="71"></font></p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font></td>
													</tr>
													<tr>
														<td align="center" width="206">
														<p style="margin-top: 0; margin-bottom: 0">
														<font color="#CC0066" face="Arial" style="font-size: 16pt; font-weight:700">
														27</font><font color="#800080" face="Arial" style="font-size: 16pt; font-weight:700"> 
														ones
														</font></td>
														<td align="center" width="207">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#CC0066">
														2</font></span><font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080"> tens 
														and </font>
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#CC0066">
														7</font><font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080"> 
														ones</font></td>
													</tr>
													</table>
											</div>
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
													</td>
												</tr>
												<tr>
													<td >
<p align="center">
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-blue.jpg"></font></td>
												</tr>
												</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											Below are more examples of 
											regrouping groups of ten into ones.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt">&nbsp;
																	</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<p align="center">
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-blue.jpg"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-blue.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<div align="center">
												<table border="1" width="80%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-left: 40px; margin-right: 35px; margin-top: 10px; margin-bottom: 10px" align="center">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#990000">
														Regrouping Tens into 
														Ones</font></span></td>
													</tr>
													<tr>
														<td align="center" width="485" colspan="2">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="206">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/sticks.jpg" width="40" height="71"><img border="0" src="../images/objects/sticks.jpg" width="40" height="71"></font></td>
														<td align="center" width="207">
														<p style="margin-top: 10px; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font>
														</p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font></td>
													</tr>
													<tr>
														<td align="center" width="206">
														<p style="margin-top: 0; margin-bottom: 0">
														<font color="#CC0066" face="Arial" style="font-size: 16pt; font-weight:700">
														2</font><font color="#800080" face="Arial" style="font-size: 16pt; font-weight:700"> 
														tens
														</font></td>
														<td align="center" width="207">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#CC0066">
														20</font><font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080"> 
														ones</font></td>
													</tr>
													<tr>
														<td align="center" width="206">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/sticks.jpg" width="40" height="71"><img border="0" src="../images/objects/sticks.jpg" width="40" height="71"><img border="0" src="../images/objects/sticks.jpg" width="40" height="71"></font></td>
														<td align="center" width="207">
														<p style="margin-top: 10px; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font>
														</p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font>
														</p>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 20pt">
														<img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"><img border="0" src="../images/objects/stick.jpg" width="17" height="69"> </font></td>
													</tr>
													<tr>
														<td align="center" width="206">
														<p style="margin-top: 0; margin-bottom: 0">
														<font color="#CC0066" face="Arial" style="font-size: 16pt; font-weight:700">
														3</font><font color="#800080" face="Arial" style="font-size: 16pt; font-weight:700"> 
														tens
														</font></td>
														<td align="center" width="207">
														<p style="margin-top: 0; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#CC0066">
														3</font></span><font face="Arial" style="font-size: 16pt; font-weight: 700" color="#CC0066">0</font><font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080"> 
														ones</font></td>
													</tr>
													</table>
											</div>
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
													</td>
												</tr>
												<tr>
													<td >
<p align="center">
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-blue.jpg"></font></td>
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