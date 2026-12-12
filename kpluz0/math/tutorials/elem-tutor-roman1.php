<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Roman Numerals - MathPluz.com</title>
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
										ROMAN NUMERALS</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											A long time ago, Romans used seven 
											letters of the alphabet to express 
											their numbers (called Roman 
											numerals).&nbsp; The seven letters 
											used for Roman numerals are I, V, X, 
											L, C, D, and M.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-2-long.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-2-long.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<div align="center">
												<table border="1" width="400" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
													<tr>
														<td colspan="2" align="center">
														<p align="center" style="margin-top: 15px; margin-bottom: 15px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#990000">
														Basic Roman Numerals</font></span></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<p style="margin-top: 10px; margin-bottom: 10px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#800080">
														Roman Numeral</font></td>
														<td width="199" align="center">
														<p style="margin-top: 10px; margin-bottom: 10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#800080">
														Value</font></span></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Times New Roman" style="font-size: 40pt" color="#0C0CAF">
														I</font></span></td>
														<td width="199" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														1</font></span></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 40pt" color="#0C0CAF">
														V</font></b></td>
														<td width="199" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														5</font></b></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 40pt" color="#0C0CAF">
														X</font></b></td>
														<td width="199" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														10</font></b></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 40pt" color="#0C0CAF">
														L</font></b></td>
														<td width="199" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														50</font></b></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 40pt" color="#0C0CAF">
														C</font></b></td>
														<td width="199" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														100</font></b></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 40pt" color="#0C0CAF">
														D</font></b></td>
														<td width="199" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														500</font></b></td>
													</tr>
													<tr>
														<td width="199" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 40pt" color="#0C0CAF">
														M</font></b></td>
														<td width="199" align="center">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 40pt" color="#0C0CAF">
														1000</font></b></td>
													</tr>
													</table>
												</div>
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-2-long.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											You can combine these basic Roman 
											numerals to make up other Roman 
											numerals.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-2-long.jpg" width="500" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-2-long.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<div align="center">
												<table border="0" width="450" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC">
													<tr>
														<td align="center">
														<p align="center" style="margin-top: 15px; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#990000">
														Examples of</font></span><p align="center" style="margin-top: 0; margin-bottom: 15px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#990000">
														Roman Numerals</font></span></td>
													</tr>
													<tr>
														<td align="center" valign="top">
														<table border="0" width="446" cellspacing="0" cellpadding="0">
															<tr>
																<td align="center" width="223">
																<div align="center">
																	<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-top: 20; margin-bottom: 20">
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														1</font></span></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														I</font></span></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														2</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														II</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														3</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														III</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														4</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														IV</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														5</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														V</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														6</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														VI</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														7</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														VII</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														8</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														VIII</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														9</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														IX</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														10</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														X</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														11</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														XI</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														12</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														XII</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														13</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														XIII</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														14</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														XIV</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														15</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														XV</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														16</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														XVI</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														17</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														XVII</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														18</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														XVIII</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														19</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														XIX</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														20</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														XX</font></b></td>
																		</tr>
																	</table>
																</div>
																</td>
																<td align="center" width="223" valign="top">
																<div align="center">
																	<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-top: 20; margin-bottom: 20">
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														30</font></span></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<span style="font-weight: 700">
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														XXX</font></span></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														40</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														XL</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														50</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														L</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														60</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														LX</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														70</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														LXX</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														80</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														LXXX</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														90</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														XC</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														100</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														C</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														150</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														CL</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														200</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														CC</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														300</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														CCC</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														400</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														CD</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														500</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														D</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														600</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														DC</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														700</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														DCC</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														800</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														DCCC</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														900</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														CM</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														1000</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														M</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														1600</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														MDC</font></b></td>
																		</tr>
																		<tr>
														<td width="40%" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#0C0CAF">
														1900</font></b></td>
														<td width="120" align="center" style="border: 1px solid #C0C0C0">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<b>
														<font face="Times New Roman" style="font-size: 20pt" color="#0C0CAF">
														MCM</font></b></td>
																		</tr>
																	</table>
																</div>
																</td>
															</tr>
														</table>
														</td>
													</tr>
													</table>
												</div>
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom-2-long.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
											</font></p></font></p>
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