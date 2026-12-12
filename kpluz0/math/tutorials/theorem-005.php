<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>The Angle Bisector Theorem - MathPluz.com</title>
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
								<td valign="bottom" background="tutorial-content.jpg">
								<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table110">
									<tr>
										<td height="64" valign="bottom" background="../tutorials/../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										The Angle Bisector Theorem</font></span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0">
										&nbsp;
										<div align="center">
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 14pt">&nbsp;
											</font></p>
											<table border="0" width="434" cellspacing="0" cellpadding="0" id="table111">
												<tr>
													<td>
													<img border="0" src="images/postulates/theorem-note-top.jpg" width="434" height="44"></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
													<p style="margin: 0 35px" align="center">
													<font face="Arial" style="font-size: 13pt" color="#333333">
													Every angle has one and only one 
													bisector.</font></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<img border="0" src="images/postulates/theorem-note-bottom.jpg" width="434" height="44"></td>
												</tr>
												</table>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 14pt">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 14pt" color="#CC0000">
											Proof</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp; 
											</font> </p>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Referring to the figure below, 
											let's choose B and C on the sides of 
											angle
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">BAC 
											so that AB = AC. Let us then find the 
											midpoint of
											<img border="0" src="images/postulates/segment-bc.jpg" width="27" height="20"> 
											and call it point D. </font></p>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Now note that ADB<img border="0" src="images/postulates/corr-sign.jpg" width="31" height="14">ADC is an SSS correspondence, 
											since the corresponding segments are 
											congruent. By the SSS Postulate, 
											triangles ADB and ADC are congruent, 
											or
											<img border="0" src="images/postulates/triangle-sign.jpg">ADB
											<img border="0" src="images/postulates/congruency-sign.jpg"> 
											<img border="0" src="images/postulates/triangle-sign.jpg">ADC. 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">BAD 
											is congruent to
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">DAC. Hence, 
											angle 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">BAC has a bisector, 
											i.e., ray&nbsp;
											<img border="0" src="images/postulates/ray-ad.jpg" width="28" height="23">.</font></p>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<table border="0" width="60%" cellspacing="0" cellpadding="0" id="table112">
												<tr>
													<td align="center">
											<p style="margin-top: 10px">
											<img border="0" src="images/theorems/th-005-1.jpg" align="center"></td>
												</tr>
												</table>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">&nbsp; </p>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0">
											</p>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											But is this bisector of 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">BAC 
											unique as this theorem states? To 
											test this, let's suppose that
											<img border="0" src="images/postulates/ray-ad.jpg" width="28" height="23"> 
											bisects
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">BAC, as shown in the figure 
											below. Let r = m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">DAC. 
											It then follows that 
											m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">DAB 
											= r 
											because <img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">DAC
											<img border="0" src="images/postulates/congruency-sign.jpg"> 
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">DAB. 
											</font></p>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											By the
											<a href="geom-postulate-13.php">
											Angle Addition Postulate</a>, r + r = m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">BAC, 
											and so r = 1/2 m<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">BAC. 
											But we also know that D is on the 
											same side of
											<img border="0" src="images/postulates/line-ac.jpg" width="27" height="20"> as 
											point B. 
											</font></p>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial">
											<span style="font-size: 13pt">&nbsp;</span></font></p>
											<table border="0" width="60%" cellspacing="0" cellpadding="0" id="table113">
												<tr>
													<td align="center">
													<p style="margin-top: 10px">
											<font face="Arial">
											<span style="font-size: 13pt">
											<img border="0" src="images/theorems/th-005-2.jpg"></span></font></td>
												</tr>
											</table>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0">
											</p>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											By the 
											<a href="geom-postulate-12.php">Angle Construction Postulate</a>, 
											only one ray lies on 
											this side of
											<img border="0" src="images/postulates/line-ac.jpg" width="27" height="20"> giving 
											an angle equal to r. This means that 
											ray
											<img border="0" src="images/postulates/ray-ad.jpg" width="28" height="23"> 
											is the one and only angle bisector 
											of
											<img border="0" src="images/postulates/angle-sign.jpg" width="19" height="17">BAC.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											<a href="tutorials-geom.php">Back to 
											Geometry Tutorials</a></font></p>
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
											</font></font></a></font></p></font></p></a></font></p>
										</div>
										</td>
									</tr>
								</table>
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