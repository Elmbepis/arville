<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Comparing Fractions - MathPluz.com</title>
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
										COMPARING FRACTIONS</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Comparing fractions is just like 
											comparing whole numbers.&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Comparing fractions means 
											checking if they are equal or not.&nbsp; 
											It may also mean trying to see which of 
											them is higher or lower.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We use the </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											'equals' sign (=) </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											to show 
											that the values of two fractions are 
											equal.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top.jpg" width="370" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle.jpg" width="370">
											<div align="center">
												<table border="0" width="60%" cellspacing="0" cellpadding="0" style="margin-top: 15; margin-bottom: 15; margin-right:5">
													<tr>
														<td align="center" width="25%" valign="bottom">
														<font face="Arial" style="font-size: 35pt; font-weight: 700" color="#800080">
														1</font></td>
														<td align="center" width="12%" valign="bottom">&nbsp;</td>
														<td align="center" width="25%" valign="bottom">
														<font face="Arial" style="font-size: 35pt; font-weight: 700" color="#800080">
														2</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
														<td align="center" width="12%" height="5">
														<p style="margin-top: -5px; margin-bottom: -10px">
														<span style="font-weight: 700">
														<font face="Arial" color="#990000" style="font-size: 35pt">
														=</font></span></td>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														2</font></span></td>
														<td align="center" width="12%" valign="top">&nbsp;</td>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														4</font></span></td>
													</tr>
												</table>
											</div>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To show that the values of two 
											fractions are not 
											equal, we would use the </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											'not equal 
											to' sign (&ne;)</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											When we use this sign, we are not 
											showing which value is higher or 
											lower.&nbsp; We are just showing 
											that they are not equal.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top.jpg" width="370" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle.jpg" width="370">
											<div align="center">
												<table border="0" width="60%" cellspacing="0" cellpadding="0" style="margin-top: 15; margin-bottom: 15; margin-right:5">
													<tr>
														<td align="center" width="25%" valign="bottom">
														<font face="Arial" style="font-size: 35pt; font-weight: 700" color="#800080">
														1</font></td>
														<td align="center" width="12%" valign="bottom">&nbsp;</td>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														1</font></span></td>
													</tr>
													<tr>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
														<td align="center" width="12%" height="5">
														<p style="margin-top: -5px; margin-bottom: -10px">
											<font face="Arial" style="font-size: 30pt; font-weight:700" color="#990000">
											&#8800;</font></td>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														3</font></span></td>
														<td align="center" width="12%" valign="top">&nbsp;</td>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														4</font></span></td>
													</tr>
												</table>
											</div>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">If we want to show that 
											the value of one fraction is 
											higher than the value of another 
											fraction, we 
											should use the </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											'greater than' sign (&gt;)</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If two fractions have the same 
											denominator, the fraction with the 
											higher numerator has a higher value.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top.jpg" width="370" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle.jpg" width="370">
											<div align="center">
												<table border="0" width="60%" cellspacing="0" cellpadding="0" style="margin-top: 15; margin-bottom: 15; margin-right:5">
													<tr>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														5</font></span></td>
														<td align="center" width="12%" valign="bottom">&nbsp;</td>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														3</font></span></td>
													</tr>
													<tr>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
														<td align="center" width="12%" height="5">
														<p style="margin-top: -5px; margin-bottom: -10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#990000">
														&gt;</font></span></td>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														8</font></span></td>
														<td align="center" width="12%" valign="top">&nbsp;</td>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														8</font></span></td>
													</tr>
												</table>
											</div>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If two fractions have the same 
											numerator, the fraction with the 
											lower denominator has a higher 
											value.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top.jpg" width="370" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle.jpg" width="370">
											<div align="center">
												<table border="0" width="60%" cellspacing="0" cellpadding="0" style="margin-top: 15; margin-bottom: 15; margin-right:5">
													<tr>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														2</font></span></td>
														<td align="center" width="12%" valign="bottom">&nbsp;</td>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														2</font></span></td>
													</tr>
													<tr>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
														<td align="center" width="12%" height="5">
														<p style="margin-top: -5px; margin-bottom: -10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#990000">
														&gt;</font></span></td>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														3</font></span></td>
														<td align="center" width="12%" valign="top">&nbsp;</td>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														9</font></span></td>
													</tr>
												</table>
											</div>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To show that the value of a fraction is lower than 
											the value of another fraction, we should use the </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											'less than' sign (&lt;)</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If two fractions have the same 
											denominator, the fraction with the 
											lower numerator has a lower value.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top.jpg" width="370" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle.jpg" width="370">
											<div align="center">
												<table border="0" width="60%" cellspacing="0" cellpadding="0" style="margin-top: 15; margin-bottom: 15; margin-right:5">
													<tr>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														4</font></span></td>
														<td align="center" width="12%" valign="bottom">&nbsp;</td>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														6</font></span></td>
													</tr>
													<tr>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
														<td align="center" width="12%" height="5">
														<p style="margin-top: -5px; margin-bottom: -10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#990000">
														&lt;</font></span></td>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														7</font></span></td>
														<td align="center" width="12%" valign="top">&nbsp;</td>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														7</font></span></td>
													</tr>
												</table>
											</div>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If two fractions have the same 
											numerator, the fraction with the 
											higher denominator has a lower 
											value.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top.jpg" width="370" height="44"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle.jpg" width="370">
											<div align="center">
												<table border="0" width="60%" cellspacing="0" cellpadding="0" style="margin-top: 15; margin-bottom: 15; margin-right:5">
													<tr>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														2</font></span></td>
														<td align="center" width="12%" valign="bottom">&nbsp;</td>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														2</font></span></td>
													</tr>
													<tr>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
														<td align="center" width="12%" height="5">
														<p style="margin-top: -5px; margin-bottom: -10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#990000">
														&lt;</font></span></td>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														11</font></span></td>
														<td align="center" width="12%" valign="top">&nbsp;</td>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 35pt" color="#800080">
														5</font></span></td>
													</tr>
												</table>
											</div>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="../images/note-bottom.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Whether we're using the 'greater 
											than' or 'less than' sign, the 
											'open' or wider end of the sign 
											should be pointing to the larger 
											value.&nbsp; This means that the 
											closed or pointed end of the sign 
											should be pointing to the smaller 
											value.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<table border="0" width="370" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="../images/note-top-blue.jpg"></font></td>
												</tr>
												<tr>
													<td background="../images/note-middle-blue.jpg" width="500">
											<p style="margin-left: 40px; margin-right: 35px; margin-top: 0; margin-bottom: 0" align="center">
																	&nbsp;</p>
											<div align="center">
												<table border="0" width="419" cellspacing="0" cellpadding="0">
													<tr>
														<td align="center" width="209" style="border: 1px solid #C0C0C0">
											<div align="center">
												<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-top: 30; margin-bottom: 30; margin-right:0">
													<tr>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														5</font></span></td>
														<td align="center" width="12%" valign="bottom">&nbsp;</td>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														3</font></span></td>
													</tr>
													<tr>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
														<td align="center" width="12%" height="5">
														<p style="margin-top: -5px; margin-bottom: -10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#990000">
														&gt;</font></span></td>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														7</font></span></td>
														<td align="center" width="12%" valign="top">&nbsp;</td>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														7</font></span></td>
													</tr>
												</table>
											</div>
														</td>
														<td align="center" width="210" style="border: 1px solid #C0C0C0">
											<div align="center">
												<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-top: 30; margin-bottom: 30; margin-right:0">
													<tr>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														2</font></span></td>
														<td align="center" width="12%" valign="bottom">&nbsp;</td>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														7</font></span></td>
													</tr>
													<tr>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
														<td align="center" width="12%" height="5">
														<p style="margin-top: -5px; margin-bottom: -10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#990000">
														&lt;</font></span></td>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														9</font></span></td>
														<td align="center" width="12%" valign="top">&nbsp;</td>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														9</font></span></td>
													</tr>
												</table>
											</div>
														</td>
														</tr>
													<tr>
														<td align="center" width="209" style="border: 1px solid #C0C0C0">
											<div align="center">
												<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-top: 30; margin-bottom: 30; margin-right:0">
													<tr>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														5</font></span></td>
														<td align="center" width="12%" valign="bottom">&nbsp;</td>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														5</font></span></td>
													</tr>
													<tr>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
														<td align="center" width="12%" height="5">
														<p style="margin-top: -5px; margin-bottom: -10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#990000">
														&lt;</font></span></td>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														9</font></span></td>
														<td align="center" width="12%" valign="top">&nbsp;</td>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														7</font></span></td>
													</tr>
												</table>
											</div>
														</td>
														<td align="center" width="210" style="border: 1px solid #C0C0C0">
											<div align="center">
												<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-top: 30; margin-bottom: 30; margin-right:0">
													<tr>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														4</font></span></td>
														<td align="center" width="12%" valign="bottom">&nbsp;</td>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														4</font></span></td>
													</tr>
													<tr>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
														<td align="center" width="12%" height="5">
														<p style="margin-top: -5px; margin-bottom: -10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#990000">
														&gt;</font></span></td>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														5</font></span></td>
														<td align="center" width="12%" valign="top">&nbsp;</td>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														7</font></span></td>
													</tr>
												</table>
											</div>
														</td>
														</tr>
													<tr>
														<td align="center" width="209" style="border: 1px solid #C0C0C0">
											<div align="center">
												<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-top: 30; margin-bottom: 30; margin-right:0">
													<tr>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														8</font></span></td>
														<td align="center" width="12%" valign="bottom">&nbsp;</td>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														6</font></span></td>
													</tr>
													<tr>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
														<td align="center" width="12%" height="5">
														<p style="margin-top: -5px; margin-bottom: -10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#990000">
														&gt;</font></span></td>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														11</font></span></td>
														<td align="center" width="12%" valign="top">&nbsp;</td>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														11</font></span></td>
													</tr>
												</table>
											</div>
														</td>
														<td align="center" width="210" style="border: 1px solid #C0C0C0">
											<div align="center">
												<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-top: 30; margin-bottom: 30; margin-right:0">
													<tr>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														4</font></span></td>
														<td align="center" width="12%" valign="bottom">&nbsp;</td>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														7</font></span></td>
													</tr>
													<tr>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
														<td align="center" width="12%" height="5">
														<p style="margin-top: -5px; margin-bottom: -10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#990000">
														&lt;</font></span></td>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														15</font></span></td>
														<td align="center" width="12%" valign="top">&nbsp;</td>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														15</font></span></td>
													</tr>
												</table>
											</div>
														</td>
														</tr>
													<tr>
														<td align="center" width="209" style="border: 1px solid #C0C0C0">
											<div align="center">
												<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-top: 30; margin-bottom: 30; margin-right:0">
													<tr>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														12</font></span></td>
														<td align="center" width="12%" valign="bottom">&nbsp;</td>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														12</font></span></td>
													</tr>
													<tr>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
														<td align="center" width="12%" height="5">
														<p style="margin-top: -5px; margin-bottom: -10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#990000">
														&lt;</font></span></td>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														17</font></span></td>
														<td align="center" width="12%" valign="top">&nbsp;</td>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														15</font></span></td>
													</tr>
												</table>
											</div>
														</td>
														<td align="center" width="210" style="border: 1px solid #C0C0C0">
											<div align="center">
												<table border="0" width="80%" cellspacing="0" cellpadding="0" style="margin-top: 30; margin-bottom: 30; margin-right:0">
													<tr>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														19</font></span></td>
														<td align="center" width="12%" valign="bottom">&nbsp;</td>
														<td align="center" width="25%" valign="bottom">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														19</font></span></td>
													</tr>
													<tr>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
														<td align="center" width="12%" height="5">
														<p style="margin-top: -5px; margin-bottom: -10px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#990000">
														&gt;</font></span></td>
														<td align="center" width="25%" height="5">
														<p style="margin-top: -10px; margin-bottom: -10px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														----</font></td>
													</tr>
													<tr>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														25</font></span></td>
														<td align="center" width="12%" valign="top">&nbsp;</td>
														<td align="center" width="25%" valign="top">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 30pt" color="#800080">
														27</font></span></td>
													</tr>
												</table>
											</div>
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
<img border="0" src="../images/note-bottom-blue.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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