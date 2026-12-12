<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Place Values - MathPluz.com</title>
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
										PLACE VALUES</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											The numerals that make up a number 
											are called&nbsp; </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											'digits'</font><font face="Arial" style="font-size: 16pt" color="#333333">.&nbsp;&nbsp; 
											For example, the digits of the 
											number 657 are </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											'6'</font><font face="Arial" style="font-size: 16pt" color="#333333">,
											</font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											'5'</font><font face="Arial" style="font-size: 16pt" color="#333333">, 
											and </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											'7'</font><font face="Arial" style="font-size: 16pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											The position of each digit in a 
											number tells us its value. The value 
											of each digit in a number is called 
											its </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											place value</font><font face="Arial" style="font-size: 16pt" color="#333333">.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											The digit in the rightmost position 
											has a place value of </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											ones</font><font face="Arial" style="font-size: 16pt" color="#333333">.&nbsp; 
											The digit to its left has a place 
											value of </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											tens</font><font face="Arial" style="font-size: 16pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											For example, the digit </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											'7' </font>
											<font face="Arial" style="font-size: 16pt" color="#333333">
											of </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											72</font><font face="Arial" style="font-size: 16pt" color="#333333">
											is in the tens place, so its value 
											is </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											70</font><font face="Arial" style="font-size: 16pt" color="#333333">. 
											The digit </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											'2'</font><font face="Arial" style="font-size: 16pt" color="#333333">
											is in the ones place so its value is </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											2</font><font face="Arial" style="font-size: 16pt" color="#333333">.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											The sum of the place values of the 
											digits is the number itself: </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											70 + 2 = 72</font><font face="Arial" style="font-size: 16pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											The digit </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											'2'</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
											of </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											248</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
											is in the </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											hundreds</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
											place. The digit '4' is in the tens 
											place. The digit '8' is in the ones 
											place.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											The digit </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											'5'</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
											of </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											5,716</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
											is in the </font>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											thousands</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
											place. The digit '7' is in the 
											hundreds place. The digit '1' is in 
											the tens place. The digit '6' is in 
											the ones place.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											The next 6 place values that we see 
											in numbers are:&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											- ten thousands</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											- hundred thousands</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											- millions</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											- ten millions</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											- hundred millions</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">
											- billions </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 15px">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Place Values</font></span><font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000"> 
											of Numbers with up to 3 Digits</font></p>
											<div align="center">
												<table border="0" width="500" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">&nbsp;</td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
														Hundreds</font></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
														Tens</font></td>
														<td align="center" width="132" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
														Ones</font></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#000080">
														8</font></span></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">&nbsp;</td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">&nbsp;</td>
														<td align="center" width="132" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														8</font></span></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#000080">
														25</font></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">&nbsp;</td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														2</font></td>
														<td align="center" width="132" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														5</font></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#000080">
														40</font></span></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">&nbsp;</td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														4</font></span></td>
														<td align="center" width="132" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														0</font></span></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#000080">
														63</font></span></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">&nbsp;</td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														6</font></span></td>
														<td align="center" width="132" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														3</font></span></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#000080">
														98</font></span></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">&nbsp;</td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														9</font></span></td>
														<td align="center" width="132" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														8</font></span></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#000080">
														187</font></b></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														1</font></b></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														8</font></b></td>
														<td align="center" width="132" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														7</font></b></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#000080">
														342</font></b></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														3</font></b></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														4</font></b></td>
														<td align="center" width="132" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														2</font></b></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#000080">
														500</font></b></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														5</font></b></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														0</font></b></td>
														<td align="center" width="132" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														0</font></b></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#000080">
														781</font></b></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														7</font></b></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														8</font></b></td>
														<td align="center" width="132" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														1</font></b></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#000080">
														999</font></b></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														9</font></b></td>
														<td align="center" width="131" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														9</font></b></td>
														<td align="center" width="132" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														9</font></b></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 15px">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Place Values</font></span><font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000"> 
											of Numbers with up to 4 Digits</font></p>
											<div align="center">
												<table border="0" width="575" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">&nbsp;</td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
														Thousands</font></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
														Hundreds</font></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
														Tens</font></td>
														<td align="center" width="120" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
														Ones</font></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 19pt" color="#000080">
														1,000</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														1</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														0</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														0</font></b></td>
														<td align="center" width="120" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														0</font></b></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 19pt" color="#000080">
														2,593</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														2</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														5</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														9</font></b></td>
														<td align="center" width="120" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														3</font></b></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 19pt" color="#000080">
														3,081</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														3</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														0</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														8</font></b></td>
														<td align="center" width="120" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														1</font></b></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 19pt" color="#000080">
														5,462</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														5</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														4</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														6</font></b></td>
														<td align="center" width="120" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														2</font></b></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 19pt" color="#000080">
														7,380</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														7</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														3</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														8</font></b></td>
														<td align="center" width="120" style="border: 1px solid #C0C0C0" bgcolor="#EEEEEE">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														0</font></b></td>
													</tr>
													<tr>
														<td align="center" width="97" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 19pt" color="#000080">
														9,167</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														9</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														1</font></b></td>
														<td align="center" width="119" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														6</font></b></td>
														<td align="center" width="120" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														7</font></b></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 15px">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Place Values</font></span><font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000"> 
											of Numbers with up to 8 Digits</font></p>
											<div align="center">
												<table border="0" width="600" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td align="center" width="174" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 5px">&nbsp;</td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 2px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 14pt" color="#800080">
														24,716</font></span></td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 2px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 14pt" color="#800080">
														523,809</font></span></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 2px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 14pt" color="#800080">
														1,764,359</font></span></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 3px 2px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 14pt" color="#800080">
														45,273,816</font></span></td>
													</tr>
													<tr>
														<td align="center" width="174" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 2px">
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 13pt">
														Ones</font></span></td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														6</font></td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														9</font></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														9</font></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														6</font></span></td>
													</tr>
													<tr>
														<td align="center" width="174" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 2px">
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 13pt">
														Tens</font></span></td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														1</font></td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														0</font></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														5</font></span></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														1</font></span></td>
													</tr>
													<tr>
														<td align="center" width="174" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 2px">
														<span style="font-weight: 700">
														<font face="Arial" color="#000080" style="font-size: 13pt">
														Hundreds</font></span></td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														7</font></td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														8</font></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														3</font></span></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 20pt" color="#333333">
														8</font></span></td>
													</tr>
													<tr>
														<td align="center" width="174" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 2px">
														<b>
														<font face="Arial" color="#000080" style="font-size: 13pt">
														Thousands</font></b></td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														4</font></td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														3</font></b></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														4</font></b></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														3</font></b></td>
													</tr>
													<tr>
														<td align="center" width="174" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 2px">
														<b>
														<font face="Arial" color="#000080" style="font-size: 13pt">
														Ten Thousands</font></b></td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<font face="Arial" style="font-size: 20pt; font-weight: 700" color="#333333">
														2</font></td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														2</font></b></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														6</font></b></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														7</font></b></td>
													</tr>
													<tr>
														<td align="center" width="174" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 2px">
														<b>
														<font face="Arial" color="#000080" style="font-size: 13pt">
														Hundred Thousands</font></b></td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">&nbsp;</td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														5</font></b></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														7</font></b></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														2</font></b></td>
													</tr>
													<tr>
														<td align="center" width="174" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 2px">
														<b>
														<font face="Arial" color="#000080" style="font-size: 13pt">
														Millions</font></b></td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">&nbsp;</td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">&nbsp;</td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														1</font></b></td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														5</font></b></td>
													</tr>
													<tr>
														<td align="center" width="174" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 2px">
														<b>
														<font face="Arial" color="#000080" style="font-size: 13pt">
														Ten Millions</font></b></td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">&nbsp;</td>
														<td align="center" width="105" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">&nbsp;</td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">&nbsp;</td>
														<td align="center" width="106" style="border: 1px solid #C0C0C0">
														<p style="margin: 8px 5px">
														<b>
														<font face="Arial" style="font-size: 20pt" color="#333333">
														4</font></b></td>
													</tr>
												</table>
											</div>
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