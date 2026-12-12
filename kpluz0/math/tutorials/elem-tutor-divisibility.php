<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Tutorial: Divisibility Tests for Dividing a Number by 2 to 12 - 
MathPluz.com</title>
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
						<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table110">
							<tr>
								<td height="45" valign="bottom">
								<img border="0" src="../../images/lessons-gen-top.jpg"></td>
							</tr>
							<tr>
								<td height="128" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Divisibility Tests for Numbers</font></span><div align="center">
									<table border="0" width="83%" cellspacing="0" cellpadding="0" id="table111" style="margin-left: 0">
										<tr>
											<td>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin:0 25px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											How do you check if a large number 
											is divisible by another number 
											without actually doing the division?&nbsp; 
											If your answer is to use 
											divisibility tests or divisibility 
											rules, then you are correct</font><font face="Arial" style="font-size: 13pt"><b>!</b>
											</font></p>
											<p style="margin:0 25px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp;</font></p>
											<p style="margin:0 25px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Here are the divisibility tests or 
											rules for dividing a number by 
											another number from 2 to 12.
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table112" height="248">
												<tr>
													<td height="210" valign="top">
													<div align="left">
													<table border="0" width="90%" cellspacing="0" cellpadding="0" id="table113" style="margin-left: 10">
														<tr>
															<td background="images/divtest.jpg" height="113" align="right">
															<p style="margin-left:165px; margin-top:10px" align="left">
															<span style="font-weight: 700">
															<font face="Arial" style="font-size: 44pt" color="#CC0066">
															2</font></span></td>
															</tr>
														<tr>
															<td>
															<div align="center">
																<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table114">
																	<tr>
																		<td>
													<table border="0" width="664" cellspacing="0" cellpadding="0" id="table115" height="100%">
														<tr>
															<td width="664">
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
															</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 14pt" color="#333333">
															A number is 
															divisible by 2 if it 
															is even, i.e., it 
															ends in 0, 2, 4, 6, 
															or 8.</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 10pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:15px" align="left">
															<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
															Examples:</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:5px" align="left">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															24</font><font face="Arial" style="font-size: 13pt" color="#CC0066">6</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is divisible by 2 
															because it ends in </font>
															<font face="Arial" style="font-size: 13pt" color="#CC0066">
															6</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															an even number.</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															46</font><font face="Arial" style="font-size: 13pt" color="#CC0066">7</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is not divisible by 
															2 because it ends in </font>
															<font face="Arial" style="font-size: 13pt" color="#CC0066">
															7</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															an odd number.</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">&nbsp;&nbsp;&nbsp; </p>
															</td>
														</tr>
														<tr>
															<td width="664">
															&nbsp;</td>
														</tr>
														<tr>
															<td background="images/divtest.jpg" height="113" align="right">
															<p style="margin-left:165px; margin-top:10px" align="left">
															<span style="font-weight: 700">
															<font face="Arial" style="font-size: 44pt" color="#CC0066">
															3</font></span></td>
															</tr>
														<tr>
															<td width="664">
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
															</font></p>
															<p style="margin: 0 25px; " align="left">
															<font face="Arial" style="font-size: 14pt" color="#333333">
															A number is 
															divisible by 3 if 
															the sum of its 
															digits is divisible 
															by 3.</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<span style="font-weight: 700">
															<font face="Arial" color="#800080" style="font-size: 10pt">&nbsp;&nbsp;&nbsp;&nbsp;
															</font></span></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:15px" align="left">
															<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
															Examples:</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" color="#333333" style="font-size: 13pt">
															927 is divisible by 
															3 because 9+2+7 = 18 
															and 18 is divisible 
															by 3.</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" color="#333333" style="font-size: 13pt">
															235 is not divisible 
															by 3 because 2+3+5 = 
															10 and 10 is not 
															divisible by 3.</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">&nbsp;&nbsp;&nbsp; </p>
															</td>
														</tr>
														<tr>
															<td width="664">
															&nbsp;</td>
														</tr>
														<tr>
															<td background="images/divtest.jpg" height="113" align="right">
															<p style="margin-left:165px; margin-top:10px" align="left">
															<span style="font-weight: 700">
															<font face="Arial" style="font-size: 44pt" color="#CC0066">
															4</font></span></td>
															</tr>
														<tr>
															<td width="664">
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 14pt" color="#333333">
															A number is 
															divisible by 4 if 
															its last two digits 
															are divisible by 4.</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<span style="font-weight: 700">
															<font face="Arial" color="#800080" style="font-size: 10pt">&nbsp;&nbsp;&nbsp;&nbsp;
															</font></span></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:15px" align="left">
															<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
															Examples:</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" color="#333333">
															<span style="font-size: 13pt">
															5</span></font><font face="Arial" color="#CC0066"><span style="font-size: 13pt">12</span></font><font face="Arial" style="font-size: 13pt" color="#333333">
															is divisible by 4 
															because 12 is 
															divisible by 4.</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" color="#333333">
															<span style="font-size: 13pt">
															8</span></font><font face="Arial" color="#CC0066"><span style="font-size: 13pt">21</span></font><font face="Arial" style="font-size: 13pt" color="#333333">
															is NOT divisible by 
															4 because 21 is not 
															divisible by 4.</font></p>&nbsp;&nbsp;&nbsp; </td>
														</tr>
														<tr>
															<td width="664">
															&nbsp;</td>
														</tr>
														<tr>
															<td background="images/divtest.jpg" height="113" align="right">
															<p style="margin-left:165px; margin-top:10px" align="left">
															<span style="font-weight: 700">
															<font face="Arial" style="font-size: 44pt" color="#CC0066">
															5</font></span></td>
															</tr>
														<tr>
															<td width="664">
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 14pt" color="#333333">
															A number is 
															divisible by 5 if 
															its last digit is 
															'5' or '0'.</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<span style="font-weight: 700">
															<font face="Arial" color="#800080" style="font-size: 10pt">&nbsp;&nbsp;&nbsp;&nbsp;
															</font></span></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:15px" align="left">
															<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
															Examples:</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" color="#333333">
															<span style="font-size: 13pt">
															76</span></font><span style="font-size: 13pt"><font face="Arial" color="#CC0066">5</font><font face="Arial" color="#333333"> 
															</font></span>
															<font face="Arial" color="#333333">
															<span style="font-size: 13pt"> 
															is divisible </span></font>
															<font face="Arial" color="#333333" style="font-size: 13pt">
															by 5 because it ends 
															in '5'.</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<span style="font-size: 13pt">
															<font face="Arial" color="#333333"> 
															98</font><font face="Arial" color="#CC0066">0</font></span><font face="Arial" color="#333333"><span style="font-size: 13pt"> 
															is divisible </span></font>
															<font face="Arial" color="#333333" style="font-size: 13pt">
															by 5 because it ends 
															in '0'.</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" color="#333333">
															<span style="font-size: 13pt">
															57</span></font><span style="font-size: 13pt"><font face="Arial" color="#CC0066">9</font><font face="Arial" color="#333333"> 
															and 85</font><font face="Arial" color="#CC0066">2</font></span><font face="Arial" color="#333333"><span style="font-size: 13pt"> 
															are NOT</span></font><font face="Arial" color="#333333" style="font-size: 13pt">divisible 
															by 5 because they 
															don't end in '5' or 
															'0'.</font></p>&nbsp;</td>
														</tr>
														<tr>
															<td width="664">
															&nbsp;</td>
														</tr>
														<tr>
															<td background="images/divtest.jpg" height="113" align="right">
															<p style="margin-left:165px; margin-top:10px" align="left">
															<span style="font-weight: 700">
															<font face="Arial" style="font-size: 44pt" color="#CC0066">
															6</font></span></td>
															</tr>
														<tr>
															<td width="664">
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 14pt" color="#333333">
															A number is 
															divisible by 6 if it 
															is divisible by both 
															2 and 3.&nbsp; In 
															short, apply the 
															divisibility tests 
															for both 2 and 3.</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<span style="font-weight: 700">
															<font face="Arial" color="#800080" style="font-size: 10pt">&nbsp;&nbsp;&nbsp;&nbsp;
															</font></span></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:15px" align="left">
															<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
															Examples:</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															31</font><font face="Arial" style="font-size: 13pt" color="#CC0066">2</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is divisible by 6 
															because it ends in 
															an even number, </font>
															<font face="Arial" style="font-size: 13pt" color="#CC0066">
															2</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															and 3+1+2 = 6, which 
															is divisible by 3.</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" color="#333333" style="font-size: 13pt">
															45</font><font face="Arial" color="#CC0066" style="font-size: 13pt">6</font><font face="Arial" color="#333333" style="font-size: 13pt"> 
															is divisible by 6 
															because it ends in 
															an even number,</font><font face="Arial" color="#CC0066" style="font-size: 13pt"> 
															6</font><font face="Arial" color="#333333" style="font-size: 13pt">, 
															and 4+5+6 = 15, 
															which is divisible 
															by 3.</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" color="#333333">&nbsp;&nbsp;&nbsp;
															</font></p></td>
														</tr>
														<tr>
															<td width="664">
															&nbsp;</td>
														</tr>
														<tr>
															<td background="images/divtest.jpg" height="113" align="right">
															<p style="margin-left:165px; margin-top:10px" align="left">
															<span style="font-weight: 700">
															<font face="Arial" style="font-size: 44pt" color="#CC0066">
															7</font></span></td>
															</tr>
														<tr>
															<td width="664">
															<p style="margin: 0 30px" align="left">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font></p>
															<p style="margin: 0 25px; " align="left">
															<font face="Arial" style="font-size: 14pt" color="#333333">
															A number is 
															divisible by 7 if, 
															after you double the 
															last digit and 
															subtract it from the 
															rest of the digits, 
															your answer is '0' 
															or a number that's 
															divisible by '7' .</font></p>
															<p style="margin:0 25px; " align="left">
															<span style="font-weight: 700">
															<font face="Arial" color="#800080" style="font-size: 10pt">&nbsp;&nbsp;&nbsp;&nbsp;
															</font></span></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:15px" align="left">
															<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
															Examples:</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" style="font-size: 13pt" color="#0000FF">
															36</font><font face="Arial" style="font-size: 13pt" color="#CC0066">4</font><font face="Arial" style="font-size: 13pt" color="#333333">
															is divisible by 7 
															because </font>
															<font face="Arial" style="font-size: 13pt" color="#CC0066">
															4</font><font face="Arial" style="font-size: 13pt" color="#333333">x2 
															= </font>
															<font face="Arial" style="font-size: 13pt" color="#006600">
															8</font><font face="Arial" style="font-size: 13pt" color="#333333">
															and </font>
															<font face="Arial" style="font-size: 13pt" color="#0000FF">
															36</font><font face="Arial" style="font-size: 13pt" color="#333333">-</font><font face="Arial" style="font-size: 13pt" color="#006600">8</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															= 28, which is 
															divisible by 7.</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" style="font-size: 13pt" color="#0000FF">
															67</font><font face="Arial" style="font-size: 13pt" color="#CC0066">2</font><font face="Arial" style="font-size: 13pt" color="#333333">
															is divisible by 7 
															because</font><font face="Arial" color="#333333"><span style="font-size: 13pt">
															</span></font>
															<span style="font-size: 13pt">
															<font face="Arial" color="#CC0066">
															2</font><font face="Arial" color="#333333">x2 
															=</font><font face="Arial" color="#006600"> 
															4</font><font face="Arial" color="#333333">
															and </font>
															<font face="Arial" color="#0000FF">
															67</font><font face="Arial" color="#333333">-</font><font face="Arial" color="#006600">4</font><font face="Arial" color="#333333"> 
															= 63, </font>
															</span>
															<font face="Arial" style="font-size: 13pt" color="#333333">
															which is divisible 
															by 7.</font></p>&nbsp;&nbsp;&nbsp; </td>
														</tr>
														<tr>
															<td width="664">
															&nbsp;</td>
														</tr>
														<tr>
															<td width="664">
															&nbsp;</td>
														</tr>
														<tr>
															<td background="images/divtest.jpg" height="113" align="right">
															<p style="margin-left:165px; margin-top:10px" align="left">
															<span style="font-weight: 700">
															<font face="Arial" style="font-size: 44pt" color="#CC0066">
															8</font></span></td>
															</tr>
														<tr>
															<td width="664">
															<p style="margin: 0 30px" align="left">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font></p>
															<p style="margin: 0 25px; " align="left">
															<font face="Arial" style="font-size: 14pt" color="#333333">
															A number is 
															divisible by 8 if 
															its last 3 digits 
															are divisible by 8.</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<span style="font-weight: 700">
															<font face="Arial" color="#800080" style="font-size: 10pt">&nbsp;&nbsp;&nbsp;&nbsp;
															</font></span></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:15px" align="left">
															<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
															Examples:</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" color="#333333">
															<span style="font-size: 13pt">
															3</span></font><span style="font-size: 13pt"><font face="Arial" color="#CC0066">824</font></span><font face="Arial" color="#333333"><span style="font-size: 13pt"> 
															is divisible by 8 
															because </span></font>
															<font face="Arial" color="#CC0066">
															<span style="font-size: 13pt">
															824</span></font><font face="Arial" color="#333333"><span style="font-size: 13pt"> 
															is divisible by 8.</span></font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<span style="font-size: 13pt">
															<font face="Arial" color="#333333">
															9</font><font face="Arial" color="#CC0066">120</font><font face="Arial" color="#333333">
															is divisible by 8 
															because </font>
															<font face="Arial" color="#CC0066">
															120</font></span><font face="Arial" color="#333333"><span style="font-size: 13pt"> 
															is divisible by 8.</span></font></p>&nbsp;</td>
														</tr>
														<tr>
															<td width="664">
															&nbsp;</td>
														</tr>
														<tr>
															<td background="images/divtest.jpg" height="113" align="right">
															<p style="margin-left:165px; margin-top:10px" align="left">
															<span style="font-weight: 700">
															<font face="Arial" style="font-size: 44pt" color="#CC0066">
															9</font></span></td>
															</tr>
														<tr>
															<td width="664">
															<p style="margin: 0 30px" align="left">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font></p>
															<p style="margin: 0 25px; " align="left">
															<font face="Arial" style="font-size: 14pt" color="#333333">
															A number is 
															divisible by 9 if 
															the sum of its 
															digits is divisible 
															by 9.</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<span style="font-weight: 700">
															<font face="Arial" color="#800080" style="font-size: 10pt">&nbsp;&nbsp;&nbsp;&nbsp;
															</font></span></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:15px" align="left">
															<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
															Examples:</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															486 is divisible by 
															9 because 4+8+6 = 18 
															and 18 is divisible 
															by 9.</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															731 is not divisible 
															by 9 because 7+3+1 = 
															11 and 11 is not 
															divisible by 9.</font></p>&nbsp;&nbsp;&nbsp; </td>
														</tr>
														<tr>
															<td width="664">
															&nbsp;</td>
														</tr>
														<tr>
															<td background="images/divtest.jpg" height="113" align="right">
															<p style="margin-left:145px; margin-top:10px" align="left">
															<span style="font-weight: 700">
															<font face="Arial" style="font-size: 44pt" color="#CC0066">
															10</font></span></td>
															</tr>
														<tr>
															<td width="664">
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 14pt" color="#333333">
															A number is 
															divisible by 10 if 
															its last digit is 
															'0'.</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<span style="font-weight: 700">
															<font face="Arial" color="#800080" style="font-size: 10pt">&nbsp;&nbsp;&nbsp;&nbsp;
															</font></span></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:15px" align="left">
															<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
															Examples:</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" color="#333333">
															<span style="font-size: 13pt">
															57</span></font><span style="font-size: 13pt"><font face="Arial" color="#CC0066">0</font><font face="Arial" color="#333333">, 
															68</font><font face="Arial" color="#CC0066">0</font><font face="Arial" color="#333333">, 
															and 49</font><font face="Arial" color="#CC0066">0</font></span><font face="Arial" color="#333333"><span style="font-size: 13pt"> 
															all end in </span></font>
															<font face="Arial" color="#333333" style="font-size: 13pt">
															'0' so they are all 
															divisible by 10.</font></p>&nbsp;</td>
														</tr>
														<tr>
															<td width="664">
															&nbsp;</td>
														</tr>
														<tr>
															<td background="images/divtest.jpg" height="113" align="right">
															<p style="margin-left:145px; margin-top:10px" align="left">
															<span style="font-weight: 700">
															<font face="Arial" style="font-size: 44pt" color="#CC0066">
															11</font></span></td>
															</tr>
														<tr>
															<td width="664">
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 14pt" color="#333333">
															A number is 
															divisible by 11 if 
															you sum every second 
															digit and subtract 
															all other digits 
															from the sum and the 
															answer is either '0' 
															or a number that's 
															divisible by 11.</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<span style="font-weight: 700">
															<font face="Arial" color="#800080" style="font-size: 10pt">&nbsp;&nbsp;&nbsp;&nbsp;
															</font></span></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:15px" align="left">
															<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
															Examples:</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" color="#0000FF">
															<span style="font-size: 13pt">
															1</span></font><font face="Arial" color="#CC0066"><span style="font-size: 13pt">5</span></font><font face="Arial" color="#0000FF" style="font-size: 13pt">6</font><font face="Arial" style="font-size: 13pt" color="#CC0066">2</font><font face="Arial" color="#333333" style="font-size: 13pt"> 
															is divisible by 11 
															because </font>
															<font face="Arial" color="#CC0066" style="font-size: 13pt">
															5</font><font face="Arial" style="font-size: 13pt" color="#333333">+</font><font face="Arial" style="font-size: 13pt" color="#CC0066">2</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															= 7 and 7-</font><font face="Arial" style="font-size: 13pt" color="#0000FF">1</font><font face="Arial" style="font-size: 13pt" color="#333333">-</font><font face="Arial" style="font-size: 13pt" color="#0000FF">6</font><font face="Arial" style="font-size: 13pt" color="#333333">
															= 0.</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" color="#0000FF">
															<span style="font-size: 13pt">
															3</span></font><font face="Arial" color="#CC0066"><span style="font-size: 13pt">5</span></font><font face="Arial" style="font-size: 13pt" color="#0000FF">3</font><font face="Arial" color="#CC0066" style="font-size: 13pt">1</font><font face="Arial" color="#333333" style="font-size: 13pt"> 
															is divisible by 11 
															because </font>
															<font face="Arial" color="#CC0066" style="font-size: 13pt">
															5</font><font face="Arial" style="font-size: 13pt" color="#333333">+</font><font face="Arial" style="font-size: 13pt" color="#CC0066">1 </font>
															<font face="Arial" style="font-size: 13pt" color="#333333">
															= 6 and 6-</font><font face="Arial" style="font-size: 13pt" color="#0000FF">3</font><font face="Arial" style="font-size: 13pt" color="#333333">-</font><font face="Arial" style="font-size: 13pt" color="#0000FF">3</font><font face="Arial" style="font-size: 13pt" color="#333333">
															= 0.</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															&nbsp;</p></td>
														</tr>
														<tr>
															<td width="664">
															&nbsp;</td>
														</tr>
														<tr>
															<td background="images/divtest.jpg" height="113" align="right">
															<p align="left" style="margin-left: 145px; margin-top: 10px">
															<span style="font-weight: 700">
															<font face="Arial" style="font-size: 44pt" color="#CC0066">
															12</font></span></td>
															</tr>
														<tr>
															<td width="664">
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<font face="Arial" style="font-size: 14pt" color="#333333">
															A number is 
															divisible by 12 if 
															it is divisible by 
															both 3 and 4.&nbsp; 
															In short, apply the 
															divisibility tests 
															for both 3 and 4.</font></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:0" align="left">
															<span style="font-weight: 700">
															<font face="Arial" color="#800080" style="font-size: 10pt">&nbsp;&nbsp;&nbsp;&nbsp;
															</font></span></p>
															<p style="margin-left:25px; margin-top:0; margin-bottom:15px" align="left">
															<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
															Examples:</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" color="#333333">
															<span style="font-size: 13pt">
															5</span></font><font face="Arial" color="#CC0066"><span style="font-size: 13pt">76</span></font><font face="Arial" color="#333333" style="font-size: 13pt"> 
															is divisible by 12 
															because 5+7+6 = 18 
															(which is divisible 
															by 3)</font></p>
															<p align="left" style="margin-top: 0; margin-bottom: 5px; margin-left:25px">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															and </font>
															<font face="Arial" style="font-size: 13pt" color="#CC0066">
															76</font><font face="Arial" style="font-size: 13pt" color="#333333">
															is divisible by 4.</font></p>&nbsp;</td>
														</tr>
														</table>
																		</td>
																	</tr>
																</table>
															</div>
															</td>
														</tr>
														</table>
													</div>
													</td>
												</tr>
												</table>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin:0 25px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											You can combine these basic 
											divisibility rules to come up with 
											divisibility tests for higher 
											numbers.&nbsp; For example, since 14 
											= 7 x 2, then a number is divisible 
											by 14 if it is divisible by 2 </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											AND</font><font face="Arial" style="font-size: 13pt" color="#333333">
											by 7.</font></p>
											<p style="margin:0 25px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 25px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Knowing how to test for divisibility 
											will be an advantage when doing 
											other math stuff such as factoring a 
											large number or reducing a fraction 
											in lowest terms.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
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
											</font></p></font></p></font></p>
											</td>
										</tr>
									</table>
								</div>
								</td>
							</tr>
							<tr>
								<td height="22" valign="bottom">
								<img border="0" src="../../images/lessons-gen-bottom.jpg"></td>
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