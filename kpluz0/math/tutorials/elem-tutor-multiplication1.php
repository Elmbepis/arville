<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Basic Multiplication - MathPluz.com</title>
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
										Basic Multiplication</font></span>
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 16pt" color="#333333"> 
																	You can use 
																	the 
																	following </font>
																	<font face="Arial" style="font-size: 16pt" color="#990000"> 
																	multiplication 
																	tables</font><font face="Arial" style="font-size: 16pt" color="#333333"> 
																	to quickly 
																	master the 
																	multiplication of 
																	small 
																	numbers. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 14pt" color="#333333">&nbsp;
																	</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="center" style="margin-left: 0px; margin-top: 0; margin-bottom: 0">
											<span style="font-weight: 700">
											<font face="Arial" color="#800080" style="font-size: 18pt">
											Multiplication Tables</font></span></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
																	<font face="Arial" style="font-size: 16pt">&nbsp;
																	</font>
																	<font face="Arial" style="font-size: 16pt" color="#333333">&nbsp;&nbsp;
																	</font></p>
											<div align="center">
												<table border="1" width="75%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="margin-left: 0">
													<tr>
														<td align="center">
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 18pt" color="#333333">&nbsp;
																	</font></p>
														<table border="1" width="536" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td width="178" align="center">
													<p style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#990000">
													0x</font></span></td>
													<td width="178" align="center">
													<p style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#990000">
													1x</font></span></td>
													<td width="178" align="center">
													<p style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#990000">
													2x</font></span></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													1 x 0 = 0</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													1 x 1 = </font></span></font>
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#333333">
													1</font></span></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													1 x 2 = </font></span></font>
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#333333">
													2</font></span></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													2</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 0 = 0</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													2</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 1 = 2</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													2</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 2 = 4</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													3</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 0 = 0</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													3</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 1 = 3</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													3</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 2 = 6</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													4</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 0 = 0</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													4</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 1 = 4</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													4</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 2 = 8</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													5</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 0 = 0</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													5</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 1 = 5</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													5</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 2 = 10</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													6</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 0 = 0</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													6</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 1 = 6</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													6</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 2 = 12</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													7</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 0 = 0</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													7</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 1 = 7</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													7</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 2 = 14</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													8</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 0 = 0</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													8</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 1 = 8</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													8</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 2 = 16</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													9</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 0 = 0</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													9</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 1 = 9</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													9</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 2 = 18</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													10 x 0 = 0</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													10 x 1 = 10</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													10 x 2 = 20</font></span></font></td>
												</tr>
											</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 18pt" color="#333333">&nbsp;
																	</font></p>
														<table border="1" width="536" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td width="178" align="center">
													<p style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#990000">
													3x</font></span></td>
													<td width="178" align="center">
													<p style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#990000">
													4x</font></span></td>
													<td width="178" align="center">
													<p style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#990000">
													5x</font></span></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													1 x 3 = 3</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													1 x 4 = 4</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													1 x 5 = 5</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													2</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 3 = 6</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													2</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 4 = 8</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													2</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 5 = 10</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													3</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 3 = 9</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													3</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 4 = 12</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													3</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 5 = 15</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													4</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 3 = 12</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													4</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 4 = 16</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													4</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 5 = 20</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													5</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 3 = 15</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													5</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 4 = 20</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													5</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 5 = 25</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													6</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 3 = 18</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													6</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 4 = 24</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													6</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 5 = 30</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													7</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 3 = 21</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													7</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 4 = 28</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													7</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 5 = 35</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													8</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 3 = 24</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													8</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 4 = 32</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													8</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 5 = 40</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													9</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 3 = 27</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													9</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 4 = 36</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													9</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 5 = 45</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													10 x 3 = 30</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													10 x 4 = 40</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													10 x 5 = 50</font></span></font></td>
												</tr>
											</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 18pt" color="#333333">&nbsp;
																	</font></p>
														<table border="1" width="536" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td width="178" align="center">
													<p style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#990000">
													6x</font></span></td>
													<td width="178" align="center">
													<p style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#990000">
													7x</font></span></td>
													<td width="178" align="center">
													<p style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#990000">
													8x</font></span></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													1 x 6 = </font></span></font>
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#333333">
													6</font></span></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													1 x 7 = 7</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													1 x 8 = </font></span></font>
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#333333">
													8</font></span></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													2</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 6 = 12</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													2</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 7 = 14</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													2</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 8 = 16</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													3</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 6 = 18</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													3</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 7 = 21</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													3</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 8 = 24</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													4</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 6 = 24</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													4</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 7 = 28</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													4</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 8 = 32</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													5</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 6 = 30</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													5</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 7 = 35</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													5</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 8 = 40</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													6</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 6 = 36</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													6</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 7 = 42</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													6</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 8 = 48</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													7</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 6 = 42</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													7</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 7 = 49</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													7</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 8 = 56</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													8</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 6 = 48</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													8</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 7 = 56</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													8</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 8 = 64</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													9</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 6 = 54</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													9</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 7 = 63</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													9</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 8 = 72</font></span></font></td>
												</tr>
												<tr>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													10 x 6 = 60</font></span></font></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													10 x 7 = </font></span></font>
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#333333">
													70</font></span></td>
													<td width="178">
													<p align="center" style="margin-top: 5px; margin-bottom: 5px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													10 x 8 = 80</font></span></font></td>
												</tr>
											</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 18pt" color="#333333">&nbsp;
																	</font></p>
														<table border="1" width="63%" cellspacing="0" cellpadding="0" bordercolor="#CCCCCC" style="text-align: center; margin-left: 0">
												<tr>
													<td width="192" align="center">
													<p style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#990000">
													9x</font></span></td>
													<td width="193" align="center">
													<p style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt" color="#990000">
													10x</font></span></td>
												</tr>
												<tr>
													<td width="192">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													1 x 9 = 9</font></span></font></td>
													<td width="193">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													1 x 10 = 10</font></span></font></td>
													</tr>
												<tr>
													<td width="192">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													2</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 9 = 18</font></span></font></td>
													<td width="193">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													2</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 10 = 20</font></span></font></td>
													</tr>
												<tr>
													<td width="192">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													3</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 9 = 27</font></span></font></td>
													<td width="193">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													3</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 10 = 30</font></span></font></td>
													</tr>
												<tr>
													<td width="192">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													4</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 9 = 36</font></span></font></td>
													<td width="193">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													4</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 10 = 40</font></span></font></td>
													</tr>
												<tr>
													<td width="192">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													5</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 9 = 45</font></span></font></td>
													<td width="193">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													5</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 10 = 50</font></span></font></td>
													</tr>
												<tr>
													<td width="192">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													6</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 9 = 54</font></span></font></td>
													<td width="193">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													6</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 10 = 60</font></span></font></td>
													</tr>
												<tr>
													<td width="192">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													7</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 9 = 63</font></span></font></td>
													<td width="193">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													7</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 10 = 70</font></span></font></td>
													</tr>
												<tr>
													<td width="192">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													8</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 9 = 72</font></span></font></td>
													<td width="193">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													8</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 10 = 80</font></span></font></td>
													</tr>
												<tr>
													<td width="192">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													9</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 9 = 81</font></span></font></td>
													<td width="193">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<span style="font-weight: 700">
													<font face="Arial" color="#333333" style="font-size: 20pt">
													9</font></span><font color="#333333"><span style="font-weight: 700"><font face="Arial" style="font-size: 20pt"> 
													x 10 = 90</font></span></font></td>
													</tr>
												<tr>
													<td width="192">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													10 x 9 = 90</font></span></font></td>
													<td width="193">
													<p align="center" style="margin-top: 8px; margin-bottom: 8px">
													<font color="#333333">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 20pt">
													10 x 10 = 100</font></span></font></td>
													</tr>
											</table>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
																	<font face="Arial" style="font-size: 18pt" color="#333333">&nbsp;
																	</font></p>
														</td>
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