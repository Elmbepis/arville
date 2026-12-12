<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Tutorial: Associative Property of Addition and Multiplication - 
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
										Associative Property of</font></span><p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Addition and Multiplication</font></span>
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
											commutative</a>, associative, and
											<?php $tutorials = "../tutorials/elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorials'>"; ?>
distributive</a> properties.&nbsp; 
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
											associative property is.</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#3333CC">
											associative property </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											of an arithmetic operation means 
											that the end result will be the same 
											no matter how the numbers are 
											grouped when the operation is 
											performed.&nbsp; Since this property 
											pertains to grouping of numbers, it 
											only applies to arithmetic 
											operations on three or more numbers.
											</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Let's take a look at each arithmetic 
										operation and see which of them are 
										associative and which aren't.</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#CC0000">
										Addition is associative</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
										because the sum will be the same no 
										matter how the numbers being added are 
										grouped.&nbsp; Look at the example 
										below:</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 25pt" color="#800080">
										(3</font></span><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										+ 5) + 7 </font>
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#CC0000">
										=</font><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										8 + 7 = 15</font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 25pt" color="#800080">
										3</font></span><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										+ (5 + 7) </font>
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#CC0000">
										=</font><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										3 + 12 = 15</font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 13pt" color="#800080">&nbsp;&nbsp;&nbsp;
										</font></span></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										In this example, the numbers being added 
										are 3, 5, and 7.&nbsp; The sum is 15 
										whether: </font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										3 and 5 are grouped for addition to 7, 
										or&nbsp; </font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										3 is added to the grouping of 5 and 7.</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
										</font><span style="font-weight: 700">
										<font face="Arial" style="font-size: 13pt" color="#800080">&nbsp;&nbsp;
										</font></span></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#CC0000">
										Subtraction is NOT associative</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
										because the difference will change if 
										the the grouping of the numbers for 
										subtraction is changed.&nbsp; Look at 
										the example below:</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 25pt" color="#800080">
										(8</font></span><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										- 2) - 1 </font>
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#CC0000">
										=</font><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										6 - 1 = 5</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080">
										8 - (2 - 1) </font>
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#CC0000">
										=</font><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										8 - 1 = 7</font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 13pt" color="#800080">&nbsp;&nbsp;&nbsp;
										</font></span></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										In this example, the basic operation is 
										subtracting the number 2 and then the 
										number 1 from 8, or 8-2-1 = 5.&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										&nbsp;</p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										In the first grouping of our example, 2 
										is first subtracted from 8, then 1 is 
										subtracted from their difference. The 
										result is 5, which is correct.</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										In the second grouping of our example, 1 
										is first subtracted from 2, then the 
										difference is subtracted from 8. The 
										result is 7, which is different from the 
										result of the first grouping.</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										This confirms that subtraction is NOT 
										associative.&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										Multiplication</font></span><font face="Arial" style="font-size: 13pt; font-weight: 700" color="#CC0000"> 
										is associative</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
										because the product will be the same no 
										matter how the numbers being multiplied 
										are grouped.&nbsp; Look at the example 
										below:</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 25pt" color="#800080">
										(4</font></span><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										x 3) x 6 </font>
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#CC0000">
										=</font><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										12 x 6 = 72</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080">
										4 x (3 x 6) </font>
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#CC0000">
										=</font><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										4 x 18 = 72</font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 13pt" color="#800080">&nbsp;&nbsp;&nbsp;
										</font></span></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										In this example, the numbers being 
										multiplied are 4, 3, and 6.&nbsp; The 
										product is 72 whether: </font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										4 and 3 are multiplied together first 
										before being multiplied by 7, or&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										4 is multiplied by the product of 3 and 
										6.</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
										</font><span style="font-weight: 700">
										<font face="Arial" style="font-size: 13pt" color="#800080">&nbsp;&nbsp;
										</font></span></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										Division</font></span><font face="Arial" style="font-size: 13pt; font-weight: 700" color="#CC0000"> 
										is NOT associative</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
										because the quotient will change if the 
										the grouping of the numbers for division 
										is changed.&nbsp; Look at the example 
										below:</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 25pt" color="#800080">
										(18</font></span><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080">
										<img border="0" src="images/div-sign.jpg" width="25" height="27"> 
										9) 
										<img border="0" src="images/div-sign.jpg" width="25" height="27"> 
										3 
										</font>
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#CC0000">
										=</font><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										2 
										<img border="0" src="images/div-sign.jpg" width="25" height="27"> 
										3 = 2/3</font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 25pt" color="#800080">
										18</font></span><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080">
										<img border="0" src="images/div-sign.jpg" width="25" height="27"> 
										(9 
										<img border="0" src="images/div-sign.jpg" width="25" height="27"> 
										3) 
										</font>
										<font face="Arial" style="font-size: 25pt; font-weight: 700" color="#CC0000">
										=</font><font face="Arial" style="font-size: 25pt; font-weight: 700" color="#800080"> 
										18 
										<img border="0" src="images/div-sign.jpg" width="25" height="27"> 
										3 = 6</font></p>
											<p style="margin:0 80px; ">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 13pt" color="#800080">&nbsp;&nbsp;&nbsp;
										</font></span></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										In this example, the basic operation is 
										dividing the number 18 by 9 and then 
										dividing their quotient by 3, or 18/9/3 
										= 2/3.&nbsp; </font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										In the first grouping of our example, 18 
										is first divided by 9, then the quotient 
										is divided by 3. The result is 2/3, 
										which is correct.</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										In the second grouping of our example, 
										18 is divided by the quotient when 9 is 
										divided by 3. The result is 6, which is 
										different from the result of the first 
										grouping.</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										This confirms that division is NOT 
										associative.&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										To summarize,&nbsp; </font>
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										only addition</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
										and </font>
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										multiplication</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
										exhibit the </font>
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										associative</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
										property.</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										See also:&nbsp;
										</font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										<?php $tutorials = "../tutorials/elem-tutor-commutative.php?grade=".$grd; echo "<a href='$tutorials'>"; ?><a href="elem-tutor-commutative.php">Commutative Property</a></a></font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										<?php $tutorials = "../tutorials/elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorials'>"; ?><a href="elem-tutor-distributive-mult.php">Distributive Property of Multiplication</a></a></font></p>
											<p style="margin:0 80px; ">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										<?php $tutorials = "../tutorials/elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorials'>"; ?><a href="elem-tutor-distributive-div.php">Distributive Property of 
										Division</a></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
											</font></font></p>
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