<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Tutorial: Roman Numerals - MathPluz.com</title>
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
						<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table88">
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
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Ancient Romans used some letters of the 
										alphabet to represent their numbers, 
										which are now known as Roman numerals.&nbsp; 
										This tutorial explains how to convert a 
										number into a Roman numeral and vice 
										versa.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										The&nbsp; Roman numeral system uses 
										seven (7) letters to represent numbers:
										</font></p>
										<p style="margin: 0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="center">
										<img border="0" src="images/roman.jpg" width="478" height="235"><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										These letters are combined to represent a number. 
										The value of the Roman numeral depends 
										on the total of the values of the 
										letters combined.&nbsp; Thus, the 
										combination of <font color="#0000FF">X</font>
										and <font color="#0000FF">I</font>, 
										or <font color="#0000FF">XI</font>, 
										represents the number 11 (because 10 + 1 
										= 11).&nbsp; </font>
											</p>
										<p style="margin: 0 80px; " align="justify">
										&nbsp;</p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Combining these letters to form a Roman 
										numeral is not difficult.&nbsp; However, there are rules to follow when 
										combining these letters to form a Roman 
										numeral.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										<font color="#CC0000">Rule # 1.&nbsp;</font> 
										Letters can be repeated, the value of 
										each being additive.&nbsp; Thus,
										<font color="#0000FF">I</font> 
										means 1, <font color="#0000FF">II</font> 
										means 2, and <font color="#0000FF">III</font> 
										means 3.&nbsp; There was a time when 
										repeating a letter 4 times is allowed, 
										but now repeating a letter up to 3 times 
										only is the accepted rule.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Other examples:&nbsp; 30 is 
										<font color="#0000FF">XXX</font>, 
										300 is <font color="#0000FF">CCC</font>, 
										3000 is <font color="#0000FF">MMM</font></font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										<font color="#CC0000">Rule # 2.</font>&nbsp; 
										Larger letters must be placed to the 
										left of smaller ones to be additive.&nbsp; 
										Thus, 6 is represented by
										<font color="#0000FF">VI</font> 
										(not IV).&nbsp; This is because 6 is 5 
										plus 1, or <font color="#0000FF">V</font> plus 
										<font color="#0000FF">I</font>, or simply
										<font color="#0000FF">VI</font>.&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Other examples:&nbsp; 12 is 
										<font color="#0000FF">XII</font>, 
										15 is <font color="#0000FF">XV</font>, 
										80 is <font color="#0000FF">LXXX</font></font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										<font color="#CC0000">Rule # 3.&nbsp;</font> 
										A letter with a smaller value may be 
										placed to the left of a letter but this 
										would mean that the smaller letter is 
										being subtracted from the larger letter.&nbsp; 
										This rule is important because a letter 
										can only repeated 3 times. This is why 4 
										is <font color="#0000FF">IV</font> 
										(not IIII).</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Other examples:&nbsp; 9 is 
										<font color="#0000FF">IX</font>, 
										90 is <font color="#0000FF">XC</font>, 
										900 is <font color="#0000FF">CM</font></font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										<font color="#CC0000">Rule # 4.</font>&nbsp; 
										Putting a line above a letter multiples 
										is value by 1000.&nbsp; Thus
										<font color="#0000FF">
										<span style="text-decoration: overline">
										C</span></font> means 100,000 while
										<font color="#0000FF">
										<span style="text-decoration: overline">
										M</span></font> means 1 million.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Other examples:&nbsp; 9000 is<font color="#0000FF">
										</font> </font>
										<font face="Arial" style="font-size: 13pt; text-decoration: overline" color="#0000FF">
										IX</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
										80,000 thousand is </font>
										<font face="Arial" style="font-size: 13pt; text-decoration: overline" color="#0000FF">
										LXXX</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
										400,000 is </font>
										<font face="Arial" style="font-size: 13pt; text-decoration: overline" color="#0000FF">
										CD</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										By combining these different letters 
										using the rules above, one can come up 
										with the Roman numeral equivalent of 
										just about any number (well, except for 
										the very big ones).</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Examples:&nbsp; 3,459 is 
										<font color="#0000FF">MMMCDLIX</font>, 
										1947 is <font color="#0000FF">MCMXLVII</font>, 
										444 is <font color="#0000FF">CDXLIV</font></font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										To convert a Roman numeral into a 
										number, simply add the values of the 
										letters from left to right.&nbsp; </font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										For example, <font color="#0000FF">DLXVII
										</font>= 500 (for D) + 60 (for LX) + 7 (for 
										VII) = 567.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										However, don't forget that if you 
										encounter a letter that is smaller than 
										the one on its right, you have to 
										subtract that letter from the one on its 
										right first before adding their 
										difference to the total.&nbsp; Be on the 
										look-out for these numbers:&nbsp; 
										<font color="#0000FF">IV</font>
										means 4,&nbsp; 
										IX
										means 9, <font color="#0000FF">XL</font>
										means 40, <font color="#0000FF">XC</font>
										means 90, 
										CD
										means 400, <font color="#0000FF">CM</font>
										means 900.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										For example, <font color="#0000FF">CMXCIX</font> 
										= 900 (for CM) + 90 (for XC) + 9 (for 
										IX) = 999.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										So now that you know what Roman numerals 
										are,&nbsp; can you find and read some of 
										the Roman numerals around you?&nbsp;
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
											</font></font></font></p>
								</td>
							</tr>							<tr>
								<td height="22" valign="bottom">
								<img border="0" src="../../images/lessons-gen-bottom.jpg"></td>
							</tr>
</table>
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