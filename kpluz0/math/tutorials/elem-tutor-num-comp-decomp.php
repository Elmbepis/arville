<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Composing and Decomposing Numbers - MathPluz.com</title>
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
										Composing and Decomposing Numbers</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333"> 
																	We can come 
																	up with a 
																	number by 
																	putting 
																	together 
																	other 
																	numbers.&nbsp; 
																	This is 
																	called </font>
																	<font face="Arial" style="font-size: 13pt" color="#990000"> 
																	composing</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
																	a number.&nbsp; 
																	For example, 
																	we can 
																	compose the 
																	number 12 by 
																	adding the 
																	numbers 10 
																	and 2.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 14pt" color="#333333">&nbsp;
																	</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top.jpg" width="370" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle.jpg" width="370">
											<p style="margin-left: 55px; margin-right: 50px; margin-top: 5px; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 30pt; font-weight: 700" color="#800080">
											10 + 2 = 12</font></td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	We can also 
																	break a 
																	number apart 
																	into other 
																	numbers.&nbsp; 
																	This is 
																	called
																	</font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	decomposing</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
																	a number.&nbsp; 
																	For example, 
																	the number 
																	12 can be 
																	broken apart 
																	into its 
																	addends 7 
																	and 5.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 14pt" color="#333333">&nbsp;
																	</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top.jpg" width="370" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle.jpg" width="370">
											<p style="margin-left: 55px; margin-right: 50px; margin-top: 5px; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 30pt; font-weight: 700" color="#800080">
											12 = </font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 30pt" color="#800080">
											7 + 5</font></span></td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
																	</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 13pt" color="#333333">
																	We can 
											compose or decompose a number in 
											different ways.&nbsp; However,&nbsp; 
											we often compose or decompose a 
											number by
																	</font>
																	<font face="Arial" style="font-size: 13pt" color="#990000">
																	place values</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="center" style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 18pt; font-weight: 700" color="#800080">
																	Composing 
																	and </font>
																	<span style="font-weight: 700">
																	<font face="Arial" style="font-size: 18pt" color="#800080">
																	Decomposing</font></span></p>
											<p align="center" style="margin-top: 0; margin-bottom: 0">
																	<font face="Arial" style="font-size: 18pt; font-weight: 700" color="#800080">
																	Numbers by 
																	Place Values</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt">&nbsp;
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<div align="center">
												<table border="1" width="70%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="margin-left: 0">
													<tr>
														<td align="center">
														&nbsp;<table border="1" width="90%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td width="159" align="center">&nbsp;</td>
													<td width="160" align="center">
													<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
													Tens</font></td>
													<td width="160" align="center">
													<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
													Ones</font></td>
												</tr>
												<tr>
													<td width="159">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													47</font></span><font face="Arial" style="font-size: 20pt; font-weight:700"> </font></td>
													<td width="160">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													4</font></span></td>
													<td width="160">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													7</font></span></td>
												</tr>
												<tr>
													<td width="639" colspan="3">
													<p style="margin: 10px">
													<font face="Arial" style="font-size: 14pt" color="#333333">
													The number 47 is composed 
													of 4 tens and 7 
													ones.</font><p style="margin-left: 10px; margin-right: 10px; margin-top: 10px; margin-bottom: 0">
													<font face="Arial" color="#333333" style="font-size: 14pt">
													10 + 10 + 10 + 10 + 7 = 47 </font>
													<font face="Arial" color="#990000" style="font-size: 14pt">
													or</font></p>
													<p style="margin-left: 10px; margin-right: 10px; margin-top: 0; margin-bottom: 10px">
													<font face="Arial" style="font-size: 14pt" color="#333333">
													40 + 7 = 47</font></p></td>
												</tr>
												<tr>
													<td width="639" colspan="3">
													<p style="margin: 10px">
													<font face="Arial" style="font-size: 14pt" color="#333333">
													The number 47 may be 
													decomposed into 4 tens and 7 
													ones.</font><p style="margin-left: 10px; margin-right: 10px; margin-top: 10px; margin-bottom: 0">
													<font face="Arial" color="#333333" style="font-size: 14pt">
													47 = 10 + 10 + 10 + 10 + 7 </font>
													<font face="Arial" color="#990000" style="font-size: 14pt">
													or</font></p>
													<p style="margin-left: 10px; margin-right: 10px; margin-top: 0; margin-bottom: 10px">
													<font face="Arial" style="font-size: 14pt" color="#333333">
													47 = 40 + 7</font></p></td>
												</tr>
											</table>
														<p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<table border="1" width="80%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td width="159" align="center">&nbsp;</td>
													<td width="160" align="center">
													<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
													Hundreds</font></td>
													<td width="160" align="center">
													<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
													Tens</font></td>
													<td width="160" align="center">
													<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
													Ones</font></td>
												</tr>
												<tr>
													<td width="159">
													<p align="center">
													<font face="Arial" style="font-size: 20pt; font-weight:700">
													125 </font></td>
													<td width="160">
													<p align="center">
													<font face="Arial" style="font-size: 20pt; font-weight:700">
													1</font></td>
													<td width="160">
													<p align="center">
													<font face="Arial" style="font-size: 20pt; font-weight:700">
													2</font></td>
													<td width="160">
													<p align="center">
													<font face="Arial" style="font-size: 20pt; font-weight:700">
													5</font></td>
												</tr>
												<tr>
													<td width="639" colspan="4">
													<p style="margin: 10px">
													<font face="Arial" style="font-size: 14pt" color="#333333">
													The number 125 is composed 
													of 1 hundred, 2 tens, and 5 
													ones.</font><p style="margin:10px; ">
													<font face="Arial" color="#333333" style="font-size: 14pt">
													100 + 20 + 5 = 125</font></p>
													</td>
												</tr>
												<tr>
													<td width="639" colspan="4">
													<p style="margin: 10px">
													<font face="Arial" style="font-size: 14pt" color="#333333">
													The number 125 may be 
													decomposed into 1 hundred, 2 
													tens, and 5 ones.</font><p style="margin:10px; ">
													<font face="Arial" color="#333333" style="font-size: 14pt">
													125 = 100 + 20 + 5</font></p></td>
												</tr>
											</table>
														<p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<table border="1" width="80%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td width="159" align="center">&nbsp;</td>
													<td width="160" align="center">
													<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
													Hundreds</font></td>
													<td width="160" align="center">
													<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
													Tens</font></td>
													<td width="160" align="center">
													<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
													Ones</font></td>
												</tr>
												<tr>
													<td width="159">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													238</font></span><font face="Arial" style="font-size: 20pt; font-weight:700"> </font></td>
													<td width="160">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													2</font></span></td>
													<td width="160">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													3</font></span></td>
													<td width="160">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													8</font></span></td>
												</tr>
												<tr>
													<td width="639" colspan="4">
													<p style="margin: 10px">
													<font face="Arial" style="font-size: 14pt" color="#333333">
													The number 238 is composed 
													of 2 hundreds, 3 tens, and 8 
													ones.</font><p style="margin:10px; ">
													<font face="Arial" style="font-size: 14pt" color="#333333">
													200 + 30 + 8 = 238</font></p>
													</td>
												</tr>
												<tr>
													<td width="639" colspan="4">
													<p style="margin: 10px">
													<font face="Arial" style="font-size: 14pt" color="#333333">
													The number 238 may be 
													decomposed into 2 hundreds, 
													3 tens, and 8 
													ones.</font><p style="margin:10px; ">
													<font face="Arial" color="#333333" style="font-size: 14pt">
													238 = 200 + 30 + 8</font></p></td>
												</tr>
											</table>
														<p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														&nbsp;<table border="1" width="473" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td width="94" align="center">&nbsp;</td>
													<td width="94" align="center">
													<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
													Thousands</font></td>
													<td width="94" align="center">
													<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
													Hundreds</font></td>
													<td width="94" align="center">
													<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
													Tens</font></td>
													<td width="95" align="center">
													<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
													Ones</font></td>
												</tr>
												<tr>
													<td width="94">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													3,759</font></span><font face="Arial" style="font-size: 20pt; font-weight:700"> </font></td>
													<td width="94">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													3</font></span></td>
													<td width="94">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													7</font></span></td>
													<td width="94">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													5</font></span></td>
													<td width="95">
													<p align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													9</font></span></td>
												</tr>
												<tr>
													<td width="650" colspan="5">
													<p style="margin: 10px">
													<font face="Arial" style="font-size: 14pt" color="#333333">
													The number 3,759 is composed 
													of 3 thousands, 7 hundreds, 
													5 tens, and 9 
													ones.</font><p style="margin:10px; ">
													<font face="Arial" style="font-size: 14pt" color="#333333">
													3000 + 700 + 50 + 9 = 3,759</font></p>
													</td>
												</tr>
												<tr>
													<td width="650" colspan="5">
													<p style="margin: 10px">
													<font face="Arial" style="font-size: 14pt" color="#333333">
													The number 3,759 may be 
													decomposed into 3 thousands, 
													7 hundreds, 5 tens, and 9 
													ones.</font><p style="margin:10px; ">
													<font face="Arial" style="font-size: 14pt" color="#333333">
													3,759 = 3000 + 700 + 50 + 9
													</font></p>
													</td>
												</tr>
											</table>
														<p style="margin-top: 0; margin-bottom: 0">
														&nbsp;</td>
													</tr>
													</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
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
											</font></p>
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