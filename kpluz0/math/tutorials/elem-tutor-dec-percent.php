<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Tutorial: Decimal to Percent Conversion - MathPluz.com</title>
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
										DECIMAL to PERCENT Conversion</font></span>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The term 'percent' means 'per 100' 
											so converting a decimal number into a 
											percentage is as easy as 
											multiplying the decimal number by 100 and 
											adding a percent symbol after the 
											result.</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A shortcut to multiplying any number by 
											100 is to simply move the 
											decimal point of the number two&nbsp; 
											places to the right.&nbsp; So to convert a 
											decimal number into a percentage - just move its 
											decimal point two places to the 
											right 
											and add a % symbol at the end.</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Let's try it for 0.347:</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<img border="0" src="images/dec-perc-1.jpg" width="346" height="129"></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font> </p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											See how 0.347 was converted into 
											34.7%?&nbsp; Quite easy, huh?&nbsp; 
											Now let's try it again for the 
											decimal number 23.8:</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<img border="0" src="images/dec-perc-2.jpg" width="373" height="129"></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
											</font> </p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Here are more 
											examples... </font></p>
											<p style="margin:0 80px; " align="justify">
											&nbsp;&nbsp; </p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 14pt; " color="#333333">
											1.</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">&nbsp;
											</font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#CC0066">
											0.48</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											</font>
											<font face="Arial" style="font-size: 14pt; " color="#333333">
											is equal to </font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											48%</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#333333">.
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 14pt; " color="#333333">
											2.</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">&nbsp;
											</font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#CC0066">
											0.7</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											</font>
											<font face="Arial" style="font-size: 14pt; " color="#333333">
											is equal to </font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											70%</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#333333">.
											</font>
											</p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 14pt; " color="#333333">
											3.</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">&nbsp;
											</font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#CC0066">
											3.56</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											</font>
											<font face="Arial" style="font-size: 14pt; " color="#333333">
											is equal to </font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											356%</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#333333">.
											</font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											&nbsp;</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 14pt; " color="#333333">
											4.</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">&nbsp;
											</font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#CC0066">
											1</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											</font>
											<font face="Arial" style="font-size: 14pt; " color="#333333">
											is equal to </font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											100%</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#333333">.
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" color="#333333" style="font-size: 14pt">
											5.</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">&nbsp;
											</font>
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 14pt" color="#CC0066">
											2</font></span><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#CC0066">00</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											</font>
											<font face="Arial" style="font-size: 14pt; " color="#333333">
											is equal to </font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											20,000%</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#333333">.
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" color="#333333" style="font-size: 14pt">
											6.</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">&nbsp;
											</font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#CC0066">
											0.0054</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											</font>
											<font face="Arial" style="font-size: 14pt; " color="#333333">
											is equal to </font>
											<span style="font-weight: 700">
											<font face="Arial" color="#800080" style="font-size: 14pt">
											0.54%</font></span><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#333333">.
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" color="#333333" style="font-size: 14pt">
											7.</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">&nbsp;
											</font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#CC0066">
											49.63</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											</font>
											<font face="Arial" style="font-size: 14pt; " color="#333333">
											is equal to </font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											4,963%</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#333333">.
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" color="#333333" style="font-size: 14pt">
											8.</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">&nbsp;
											</font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#CC0066">
											2.5</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											</font>
											<font face="Arial" style="font-size: 14pt; " color="#333333">
											is equal to </font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											250%</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#333333">.
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" color="#333333" style="font-size: 14pt">
											9.</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">&nbsp;
											</font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#CC0066">
											0.00001</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											</font>
											<font face="Arial" style="font-size: 14pt; " color="#333333">
											is equal to </font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											0.001%</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#333333">.
											</font>
											</p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" color="#333333" style="font-size: 14pt">
											10.</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080"> </font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#CC0066"> 
											2,500</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											</font>
											<font face="Arial" style="font-size: 14pt; " color="#333333">
											is equal to </font>
											<font face="Arial" style="font-size: 14pt; font-weight: 700" color="#800080">
											250,000%</font><font face="Arial" style="font-size: 14pt; font-weight: 700" color="#333333">.
											&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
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
											</font></font></font></p></font></p>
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