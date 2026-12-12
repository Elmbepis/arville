<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Tutorial: Adding Decimal Numbers - MathPluz.com</title>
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
								<td height="149" valign="bottom">
								<div align="center">
								<div align="center">
						<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table90">
							<tr>
								<td height="45" valign="bottom">
								<img border="0" src="../../images/lessons-gen-top.jpg"></td>
							</tr>
							<tr>
								<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Adding Decimal Numbers</font></span>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Adding decimal numbers is the same as 
										adding whole numbers, except that you 
										need to align their decimal points under 
										one straight column before adding them.&nbsp; 
										The answer's decimal point should also 
										be aligned with the addends' decimal 
										points.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										For example, if you want to add 9.463 
										and 18.2723, you need to align  
										them this way for proper addition:</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<div align="center">
											<table border="0" width="277" cellspacing="0" cellpadding="0" id="table94" style="margin-right: 50">
												<tr>
													<td align="right" width="174">
													<font face="Courier New" style="font-size: 32pt; font-weight: 700" color="#800080">
													9</font><font face="Courier New" style="font-size: 32pt; font-weight: 700" color="#CC0000">.</font></td>
													<td align="left" width="103">
													<span style="font-weight: 700">
													<font face="Courier New" style="font-size: 32pt" color="#800080">
													463</font></span></td>
												</tr>
												<tr>
													<td align="right" width="174">
													<b>
													<font face="Courier New" style="font-size: 32pt" color="#000000">
													+ </font>
													<font face="Courier New" style="font-size: 32pt" color="#800080">
													18</font><font face="Courier New" style="font-size: 32pt" color="#CC0000">.</font></b></td>
													<td align="left" width="103">
													<b>
													<font face="Courier New" style="font-size: 32pt" color="#800080">
													2723</font></b></td>
												</tr>
												<tr>
													<td align="right" width="277" colspan="2">
													<span style="font-weight: 700">
													<font face="Courier New" style="font-size: 14pt">
													-</font></span><font face="Courier New" style="font-size: 14pt; font-weight: 700" color="#000000">----------------</font></td>
												</tr>
												<tr>
													<td align="right" width="277" colspan="2">
													<span style="font-weight: 700">
													<font face="Courier New" style="font-size: 32pt" color="#800080">
													27</font><font face="Courier New" style="font-size: 32pt" color="#CC0000">.</font><font face="Courier New" style="font-size: 32pt" color="#800080">7353</font></span></td>
												</tr>
												<tr>
													<td align="right" width="277" colspan="2">
													<img border="0" src="images/dec-add-arrow.jpg"></td>
												</tr>
											</table>
										</div>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Did you notice how we aligned the 
										decimal points in this example? </font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										By the way, in case you're wondering, 
										all empty decimal places at the end of a 
										number are considered as zeros.&nbsp; 
										Thus, 9.463 in this example is the same 
										as 9.4630. </font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										You can add as many decimal numbers as 
										you want as long as their decimal points 
										are aligned, as shown in this example:</font></p>
										<p style="margin: 0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<div align="center">
											<table border="0" width="277" cellspacing="0" cellpadding="0" id="table95" style="margin-right: 25">
												<tr>
													<td align="right" width="174">
													<font face="Courier New" style="font-size: 32pt; font-weight: 700" color="#800080">
													81</font><font face="Courier New" style="font-size: 32pt; font-weight: 700" color="#CC0000">.</font></td>
													<td align="left" width="103">
													<span style="font-weight: 700">
													<font face="Courier New" style="font-size: 32pt" color="#800080">
													3</font></span></td>
												</tr>
												<tr>
													<td align="right" width="174">
													<b>
													<font face="Courier New" style="font-size: 32pt">
													+</font><font face="Courier New" style="font-size: 32pt" color="#000000">&nbsp;&nbsp; </font>
													<font face="Courier New" style="font-size: 32pt" color="#800080">
													7</font><font face="Courier New" style="font-size: 32pt" color="#CC0000">.</font></b></td>
													<td align="left" width="103">
													<b>
													<font face="Courier New" style="font-size: 32pt" color="#800080">
													482</font></b></td>
												</tr>
												<tr>
													<td align="right" width="174">
													<b>
													<font face="Courier New" style="font-size: 32pt">
													+</font><font face="Courier New" style="font-size: 32pt" color="#000000">
													</font>
													<font face="Courier New" style="font-size: 32pt" color="#800080">
													274</font><font face="Courier New" style="font-size: 32pt" color="#CC0000">.</font></b></td>
													<td align="left" width="103">
													<b>
													<font face="Courier New" style="font-size: 32pt" color="#800080">
													59</font></b></td>
												</tr>
												<tr>
													<td align="right" width="174">
													<b>
													<font face="Courier New" style="font-size: 32pt">
													+</font><font face="Courier New" style="font-size: 32pt" color="#000000">&nbsp;&nbsp; </font>
													<font face="Courier New" style="font-size: 32pt" color="#800080">
													0</font><font face="Courier New" style="font-size: 32pt" color="#CC0000">.</font></b></td>
													<td align="left" width="103">
													<b>
													<font face="Courier New" style="font-size: 32pt" color="#800080">
													0086</font></b></td>
												</tr>
												<tr>
													<td align="right" width="277" colspan="2">
													<font face="Courier New" style="font-size: 14pt; font-weight: 700" color="#000000">
													-------------------</font></td>
												</tr>
												<tr>
													<td align="right" width="277" colspan="2">
													<span style="font-weight: 700">
													<font face="Courier New" style="font-size: 32pt" color="#800080">
													363</font><font face="Courier New" style="font-size: 32pt" color="#CC0000">.</font><font face="Courier New" style="font-size: 32pt" color="#800080">3806</font></span></td>
												</tr>
											</table>
										</div>
										<p style="margin: 0 25px">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Now, isn't adding decimal numbers easy?
										&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
											</font></font></font></p></font></p>
								</td>
							</tr>							<tr>
								<td height="22" valign="bottom">
								<img border="0" src="../../images/lessons-gen-bottom.jpg"></td>
							</tr>
</table>
								</div>
								</div>
								</td>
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