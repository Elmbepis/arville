<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Ordinal Numbers - MathPluz.com</title>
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
										ORDINAL NUMBERS</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The numbers that we use for counting 
											are called </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											cardinal numbers</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											'One', 'two', 'three', 'four', and 
											'five' are examples of cardinal 
											numbers.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">An 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											ordinal number</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a number that tells the position 
											of something in a list.&nbsp;&nbsp; 
											'First', 'second', 'third', 
											'fourth', and 'fifth' are examples 
											of ordinal numbers.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											You may also write ordinal numbers 
											in this manner: '1st', '2nd', '3rd', 
											'4th', '5th', etc.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 100px; margin-right: 120px; margin-top: 10px; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font>
																	<img border="0" src="../images/objects/ordinal1.jpg" width="450" height="273" style="margin-left: 0"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Let's look at the order of the 
											objects below from left to right.&nbsp; 
											The truck is </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											first</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											The robot is </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											second</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											The monster is </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											third.</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											The shoe is </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											fourth</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 10px; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											<img border="0" src="../images/objects/ordinal2.jpg" width="400" height="131" style="border: 1px solid #C0C0C0; margin-top: 10"></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Now look at the order of the objects 
											below.&nbsp; Can you say the ordinal 
											number for each of them?</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 10px; margin-bottom: 0">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;
											<img border="0" src="../images/objects/ordinal3.jpg" style="border: 1px solid #C0C0C0; margin-top: 10"></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 10px; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The table below shows the equivalent 
											ordinal numbers for some cardinal 
											numbers. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 10px; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 15pt; font-weight:700" color="#990000">
											Cardinal Numbers and their
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 15pt; font-weight:700" color="#990000">
											Equivalent Ordinal Numbers</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" cellspacing="0" cellpadding="0" width="550" style="margin-left: 0">
													<tr>
														<td colspan="2" class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">
														Cardinal</font></td>
														<td colspan="2" class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5">
														<p style="margin-top: 5px; margin-bottom: 5px">
														<font face="Arial" style="font-size: 15pt; font-weight: 700" color="#800080">
														Ordinal</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														1</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														one</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														1st</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														first</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														2</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														two</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														2nd</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														second</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														3</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														three</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														3rd</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														third</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														4</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														four</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														4th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														fourth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														5</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														five</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														5th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														fifth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														6</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														six</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														6th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														sixth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														7</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														seven</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														7th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														seventh</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														8</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														eight</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														8th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														eighth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														9</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														nine</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														9th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														ninth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														10</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														ten</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														10th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														tenth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														11</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														eleven</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														11th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														eleventh</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														12</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														twelve</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														12th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														twelfth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														13</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														thirteen</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														13th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														thirteenth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														14</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														fourteen</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														14th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														fourteenth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														15</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														fifteen</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														15th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														fifteenth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														16</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														sixteen</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														16th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														sixteenth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														17</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														seventeen</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														17th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														seventeenth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														18</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														eighteen</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														18th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														eighteenth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														19</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														nineteen</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														19th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														nineteenth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														20</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														twenty</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														20th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														twentieth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														21</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														twenty-one</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														21st</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														twenty-first</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														22</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														twenty-two</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														22nd</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														twenty-second</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														23</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														twenty-three</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														23rd</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														twenty-third</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														24</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														twenty-four</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														24th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														twenty-fourth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														25</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														twenty-five</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														25th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														twenty-fifth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														30</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														thirty</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														30th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														thirtieth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														31</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														thirty-one</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														31st</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														thirty-first</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														40</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														forty</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														40th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														fortieth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														50</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														fifty</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														50th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														fiftieth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														60</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														sixty</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														60th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														sixtieth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														70</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														seventy</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														70th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														seventieth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														80</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														eighty</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														80th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														eightieth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														90</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														ninety</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														90th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														ninetieth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														100</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														one hundred</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														100th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														hundredth</font></td>
													</tr>
													<tr>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="77">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														1000</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="157">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														one thousand</font></td>
														<td class="large" align="center" style="border: 1px solid #C0C0C0; margin: 3 5" width="84">
														<p style="margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt; font-weight: 700" color="#990000">
														1000th</font></td>
														<td style="border: 1px solid #C0C0C0; margin: 3 5" width="183">
														<p style="margin-left: 10px; margin-top: 3px; margin-bottom: 3px">
														<font face="Arial" style="font-size: 16pt" color="#333333">
														thousandth</font></td>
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