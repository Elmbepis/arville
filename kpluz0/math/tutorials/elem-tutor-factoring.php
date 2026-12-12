<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Tutorial: Factoring Numbers - MathPluz.com</title>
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
										FACTORING Numbers</font></span>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Factors are numbers that are multiplied 
										together to get another number.&nbsp; 
										For example <font color="#CC0066">5</font> 
										and <font color="#CC0066">7</font> are 
										factors of 35 because
										<font color="#CC0066">5</font> x
										<font color="#CC0066">7</font> = 35.&nbsp; 
										A number is always divisible by its 
										factors.&nbsp; Also, a number is always 
										a</font><font face="Arial" style="font-size: 13pt" color="#EEEEEE"> 
										</font>
										<font face="Arial" style="font-size: 13pt" color="#990000"> 
										multiple</font></a> 
										</font>
										<font face="Arial" style="font-size: 13pt" color="#333333">
										of its factors.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#EEEEEE">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Factoring a number, or factorization, is 
										the process of getting all the factors 
										of a number, or finding all the numbers 
										that the original number is divisible 
										by.&nbsp; For example, you can use 
										factorization to know that the factors 
										of 12 are as follows:&nbsp;
										<font color="#CC0066">1, 2, 3, 4, 6,
										</font>and <font color="#CC0066">12,</font> 
										because <font color="#CC0066">12</font> 
										is divisible by all of these numbers.</font></p>
										<p style="margin: 0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Here are other examples of numbers and 
										their factors:</font></p>
										<p style="margin: 0 80px; ">
										<font face="Arial" style="font-size: 15pt">
										<font color="#800080">15</font> -
										<font color="#CC0066">1, 3, 5, 15</font></font></p>
										<p style="margin: 0 80px; ">
										<font face="Arial" style="font-size: 15pt">
										<font color="#800080">18</font> -
										<font color="#CC0066">1, 2, 3, 6, 9, 18</font></font></p>
										<p style="margin: 0 80px; ">
										<font face="Arial" style="font-size: 15pt">
										<font color="#800080">24</font> -
										<font color="#CC0066">1, 2, 3, 4, 6, 8, 
										12, 24</font></font></p>
										<p style="margin: 0 80px; ">
										<font face="Arial" style="font-size: 15pt">
										<font color="#800080">100</font> -
										<font color="#CC0066">1, 2, 4, 5, 10, 
										20, 25, 50, 100</font></font></p>
										<p style="margin: 0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#FFFF99">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Another way to list down factors is to 
										show them in pairs so that you'll know 
										which of them are being multiplied 
										together to get the number being 
										factored.&nbsp; Let's do this using 100 
										again as an example:</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 15pt" color="#800080">
										100</font><font face="Arial" style="font-size: 15pt" color="#EEEEEE"> 
										</font>
										<font face="Arial" style="font-size: 15pt"> 
										-</font><font face="Arial" style="font-size: 15pt" color="#EEEEEE"> 
										</font>
										<font face="Arial" style="font-size: 15pt" color="#CC0066">
										1 x 100, 2 x 50, 4 x 25, 5 x 20, 10 x 10</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#EEEEEE">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#EEEEEE">
										'</font><font face="Arial" style="font-size: 13pt" color="#333333">Prime 
										factorization' is a type of 
										factorization wherein only the prime 
										factors of a number are obtained.&nbsp; 
										A </font>
										<font face="Arial" style="font-size: 13pt" color="#EEEEEE">
										<?php $tutorials = "../tutorials/elem-tutor-prime.php?grade=".$grd; echo "<a href='$tutorials'>"; ?>
										prime number</font></a></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
										is a number that can not be divided by 
										any number other than 1 and itself.&nbsp; 
										Examples of prime numbers are 2, 3, 5, 
										7, and 9.&nbsp; Prime factorization is 
										useful in doing math stuff such as 
										reducing fractions in </font>
										<font face="Arial" style="font-size: 13pt" color="#EEEEEE">
										<?php $tutorials = "../tutorials/elem-tutor-frac-lowest.php?grade=".$grd; echo "<a href='$tutorials'>"; ?>
										</font>
										<font face="Arial" style="font-size: 13pt" color="#990000">
										lowest terms</font></a></font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										To do prime factorization, you need to 
										continuously divide it by each prime 
										number, starting from 2 and going 
										upwards, until it can no longer be 
										divided.&nbsp; Remember that for some 
										numbers, the same prime number will be a 
										prime factor for more than once, so you 
										will need to list down that number for 
										as many times.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										For example, let's do the prime 
										factorization of 12.&nbsp; Let's start 
										with the smallest prime number: 2.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 15pt">
										<font color="#800080">12</font> </font>
										<font color="#333333" style="font-size: 13pt" face="Arial">divided 
										by</font><font face="Arial" style="font-size: 15pt">
										<font color="#CC0066">2</font> 
										<font color="#333333">= 6.</font></font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 15pt">
										<font color="#800080">6</font> </font>
										<font color="#333333" style="font-size: 13pt" face="Arial">divided 
										by</font><font face="Arial" style="font-size: 15pt">
										<font color="#CC0066">2</font> 
										<font color="#333333">= 3.</font></font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										3 can't be divided by 2, so let's go to 
										the next highest prime number: 3.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 15pt">
										<font color="#800080">3</font> </font>
										<font color="#333333" style="font-size: 13pt" face="Arial">divided 
										by</font><font face="Arial" style="font-size: 15pt">
										<font color="#CC0066">3</font> 
										<font color="#333333">= 1.</font></font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Thus, the prime factorization of
										<font color="#800080">12</font> is:
										<font color="#CC0066">2</font> x
										<font color="#CC0066">2</font> x
										<font color="#CC0066">3</font>.&nbsp; 
										Note that 2 was listed twice.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										A convenient way of doing prime 
										factorization is with the use of a 
										'division ladder' which allows you to 
										continuously do the division while 
										listing down the factors.&nbsp; Here's 
										an example of this for the prime 
										factorization of 90:</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<img border="0" src="images/factoring-1.jpg" width="165" height="256"></p>
										<p style="margin: 0 80px; " align="justify">
										&nbsp;</p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										The pink numbers on the right are the 
										dividends, starting with the original 
										number being factored at the top, 90. 
										Every time it is divided by the yellow 
										prime factor on its left, the quotient 
										is written as the next dividend below 
										the last one.&nbsp; The process ends 
										when the dividend becomes 1.&nbsp; In 
										this example, the prime factorization of
										<font color="#800080">90</font> is:
										<font color="#CC0066">2</font> x
										<font color="#CC0066">3</font> x
										<font color="#CC0066">3</font> x
										<font color="#CC0066">5</font>.</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Here's another example, this time for 
										the prime factorization of 84. </font>
											</p>
										<p style="margin: 0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#EEEEEE">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 80px; ">
										<img border="0" src="images/factoring-2.jpg" width="165" height="256"></p>
										<p style="margin: 0 80px; ">
										&nbsp;</p>
										<p style="margin: 0 80px; " align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										In this example, the prime factorization 
										of<font color="#800080"> 84</font> is:
										<font color="#CC0066">2 </font>x<font color="#CC0066"> 
										2</font> x<font color="#CC0066"> 3</font> 
										x <font color="#CC0066">7</font>.&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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