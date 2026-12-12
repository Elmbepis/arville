<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Tutorial: Ratio and Proportion - MathPluz.com</title>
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
<style>
<!--
div.Section1
	{page:Section1;}
-->
</style>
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
						<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table92">
							<tr>
								<td height="45" valign="bottom">
								<img border="0" src="../../images/lessons-gen-top.jpg"></td>
							</tr>
							<tr>
								<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										RATIO and PROPORTION</font></span>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 14pt; font-weight:700" color="#800080">
											ratio</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a comparison of two numbers that 
											shows how many times one number is 
											of the other number.&nbsp; The most 
											common way of writing a ratio is to 
											write the numbers separated by a 
											colon like this:&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											4<b>:</b>9</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											In this example, we are saying that 
											the ratio is </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											4 is to 9</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Ratios are important in expressing 
											relationships between quantities.&nbsp; 
											For example, if we say that the 
											ratio of cupcakes to children in a 
											party is </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											3 is to 1</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											or&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											3:1</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											we are actually saying that each 
											child in the party will get 3 
											cupcakes.&nbsp; So if there are 20 
											children, there are 60 cupcakes.&nbsp; 
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">Here's another example:</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:76px; margin-right:80px" align="justify">
											<img border="0" src="images/ratio-1.jpg" width="344" height="184"></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Here are other examples of ratios:</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1)&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											1:5 </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											ratio of monkeys to bananas&nbsp; 
											- </font>
											<font face="Arial" style="font-size: 13pt" color="#0033CC">
											each</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											monkey has </font>
											<font face="Arial" style="font-size: 13pt" color="#0033CC">
											5</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											bananas</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2)&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											5:12</font><font face="Arial" style="font-size: 13pt">
											</font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											ratio of computers to students 
											- </font>
											<font face="Arial" style="font-size: 13pt" color="#0033CC">
											5</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											computers will be shared among
											</font>
											<font face="Arial" style="font-size: 13pt" color="#0033CC">
											12</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											students</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3)&nbsp; 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											2:65</font><font face="Arial" style="font-size: 13pt" color="#333333">
											ratio of buses to people 
											- there are </font>
											<font face="Arial" style="font-size: 13pt" color="#0033CC">
											2</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											buses to carry </font>
											<font face="Arial" style="font-size: 13pt" color="#0033CC">
											65</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											people.</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 14pt; font-weight:700" color="#800080">
											proportion</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a statement showing two equal 
											ratios.&nbsp; It is written with the 
											two ratios separated by the 'equals' 
											sign, or '='.&nbsp; Here's an 
											example of how a proportion is 
											written: </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											3:1 = 6:2.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											This means that </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											'3 is to 1'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is equal to </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											'6 is to 2'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#CC0066">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The value of a ratio doesn't change 
											as long as both numbers on opposite 
											sides are multiplied or divided by 
											the same number.&nbsp; This is why </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											6:2</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the same as </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											3:1</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											- because its numbers are just those 
											of </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											3:1</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											multiplied by </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											2</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											In fact, if the multiplier is </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											3</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											the ratio would be </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											9:3</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which would still be equal to both </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											6:2</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											3:1</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Ratios don't always have to involve 
											just whole numbers.&nbsp; For 
											example, the ratio </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											5<b>:</b>48</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											may be written as </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											1<b>:</b>9.6</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which we got after dividing both 
											sides by 5.&nbsp; Thus, the 
											proportion for this example is:&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											5:48 = 1:9.6</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Ratios can be expressed in fraction 
											form, with the first number as the 
											numerator and the second number as 
											the denominator.&nbsp; Thus, the 
											ratio </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											75<b>:</b>136</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											may be written as the fraction
											</font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											75/136</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Proportions can be written as 
											fractions too.&nbsp; The proportion
											</font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											9:16 = 45:80 </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											may be written as </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0066">
											9/16 = 45/80</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											Indeed, the fraction 45/80, when 
											reduced in lowest terms, will become 
											9/16.</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
											</font></p>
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
											</font></p></font></p>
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