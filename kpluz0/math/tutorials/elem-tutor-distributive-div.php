<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Tutorial: Distributive Property of Division - MathPluz.com</title>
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
										Distributive Property of Division</font></span>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Different arithmetic operations have 
											different properties. Some of these 
											basic properties are the 
								<?php $tutorials = "../tutorials/elem-tutor-commutative.php?grade=".$grd; echo "<a href='$tutorials'>"; ?>
											commutative</a>,
								<?php $tutorials = "../tutorials/elem-tutor-associative.php?grade=".$grd; echo "<a href='$tutorials'>"; ?>
											associative</a>, and 
											distributive properties.&nbsp; 
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Not all operations have all of these 
											properties, so it is important for 
											every kid in school to understand 
											these properties.&nbsp; In this 
											tutorial, we will learn what the 
											distributive property is.</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#3333CC">
											distributive property </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											of </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0000">
											division over addition</font><font face="Arial" style="font-size: 13pt" color="#333333">
											means 
											that dividing a sum 
											of numbers by a number is the same as 
											dividing each 
											addend of the sum by that number and then adding 
											the individual quotients together. 
											It's like 'distributing' the number 
											as a divisor for each of the 
											addends.&nbsp; </font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Look at the example 
										below wherein the sum of 24 and 16 is being 
											divided by 
											4.&nbsp; One way to 
											solve this is to add 24 and 16 
											together to get the sum of 40.&nbsp; 
											This sum is then divided by 4 to get 
											10.&nbsp; </font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The other way is to use the 
											distributive property so that 
											addends 24 and 16 are individually 
											divided by 4.&nbsp; Their 
											individual quotients of 6 and 4, 
											respectively, are then added 
											to get the final answer of 10.&nbsp; 
											Here's how it was done:</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080">
										(24 + 16) 
										<img border="0" src="images/div-sign.jpg" width="25" height="27">
										4</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#CC0000">
										=</font><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										(24 
										<img border="0" src="images/div-sign.jpg" width="25" height="27"> 
										4) + (16 
										<img border="0" src="images/div-sign.jpg" width="25" height="27"> 
										4)</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#CC0000">
										=</font><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										6 + 4</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#CC0000">
										=</font><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										10</font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 13pt" color="#800080">&nbsp;&nbsp;
										</font></span></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#3333CC">
											distributive property </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											of </font>
											<font face="Arial" style="font-size: 13pt" color="#CC0000">
											division over subtraction</font><font face="Arial" style="font-size: 13pt" color="#333333">
											ALSO works, as long as the order in 
											which the numbers are being 
											subtracted is NOT changed.&nbsp; </font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Let's see one example of this, 
											wherein the 
											difference between 72 and 27 is to 
											be divided by 9. Since 72 
											- 27 equals 45, the expected answer is 
											45 divided by 9, or 5.&nbsp; Now, let's use 
											the distributive property of 
											division over subtraction to 
											see if we'll get the same answer.</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080">
										(72 - 27) 
										<img border="0" src="images/div-sign.jpg" width="25" height="27">
										9</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#CC0000">
										=</font><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										(72 
										<img border="0" src="images/div-sign.jpg" width="25" height="27"> 
										9) - (27 
										<img border="0" src="images/div-sign.jpg" width="25" height="27"> 
										9)</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#CC0000">
										=</font><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										8 - 3</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#CC0000">
										=</font><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										5</font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 13pt" color="#800080">&nbsp;&nbsp;
										</font></span></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										The answer is the same, so it worked !</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										A very important thing to remember about 
										the distributive property of division is 
										that you can only distribute the divisor 
										among the addends of the dividend, and 
										not the dividend among the addends of 
										the divisor. Thus, the following is 
										wrong:</font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 13pt" color="#800080">&nbsp;&nbsp;
										</font></span>
											</p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 18pt" color="#CC0000">
										WRONG:</font></span></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080">
										45 
										<img border="0" src="images/div-sign.jpg" width="25" height="27"> </font><span style="font-weight: 700">
										<font face="Arial" style="font-size: 25pt" color="#800080">
										(3 + 2) </font>
										<font face="Arial" style="font-size: 25pt" color="#CC0000">
										=</font></span><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										(45 
										<img border="0" src="images/div-sign.jpg" width="25" height="27"> 
										3) + (45 
										<img border="0" src="images/div-sign.jpg" width="25" height="27"> 
										2)</font></p>
											<p style="margin:0 80px; ">
										&nbsp;</p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										If you encounter such a question, DON'T 
										distribute the divisor.&nbsp; Instead, 
										simplify the divisor first before 
										dividing the dividend.&nbsp; Thus, 45 
										divided by '3 plus 2' equals 45 divided 
										by 5, or 9.</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										The distributive property of 
										division over addition and 
										subtraction is commonly used in 
										simplifying mathematical operations. </font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 13pt" color="#800080">&nbsp;&nbsp;&nbsp;
										</font></span></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										See also:&nbsp;
								<?php $tutorials = "../tutorials/elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorials'>"; ?>
										<a href="elem-tutor-distributive-mult.php">Distributive Property of Multiplication</a></a></font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Other Links:&nbsp;
								<?php $tutorials = "../tutorials/elem-tutor-commutative.php?grade=".$grd; echo "<a href='$tutorials'>"; ?>
										<a href="elem-tutor-commutative.php">Commutative Property</a></a>,&nbsp;
								<?php $tutorials = "../tutorials/elem-tutor-associative.php?grade=".$grd; echo "<a href='$tutorials'>"; ?>
										<a href="elem-tutor-associative.php">Associative Property</a></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
											</font></font></p></font></p>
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
		<p align="center" style="margin-top: 5px; margin-bottom: 5px">
		<font face="Arial" size="2">`</font></div>
</div>

</body>

</html>