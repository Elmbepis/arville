<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Removing the Greatest Common Monomial from a Polynomial - MathPluz.com</title>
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
.goog_qs-tidbit {
	DISPLAY: inline !important; TEXT-DECORATION: inherit
}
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
								<img border="0" src="../../images/lessons-gen-top.jpg"></td>
							</tr>
							<tr>
								<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
								<p align="center" style="margin-top: 40px; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Removing the Greatest Common</font></span></p>
								<p align="center" style="margin-top: 0; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Monomial from a Polynomial</font></span>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
									<p style="margin-top: 15px; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We've discussed how to distribute a </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											monomial</font><font face="Arial" style="font-size: 13pt" color="#333333">
											over a polynomial in order to get 
											their product in the tutorial, 
											<a href="alg-tutor-dist-mult.php">'Distributive Property of 
											Multiplication'</a>.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In this tutorial, we will discuss 
											the reverse process, i.e., 
											extracting the greatest common 
											monomial from the terms of a 
											polynomial such that the polynomial 
											can be rewritten as a product of the 
											common monomial and a simpler 
											polynomial.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Extracting the greatest common 
											monomial from a polynomial is an 
											important technique to simplify 
											algebraic expressions and facilitate 
											problem solving in algebra.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											For example, we now know how to 
											apply the distributive property of 
											multiplication to get the product of
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(8x<sup>2</sup>y<sup>3</sup>) </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(3x<sup>3</sup> + 4xy + 5yz)</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											24x<sup>5</sup>y<sup>3</sup> + 32x<sup>3</sup>y<sup>4</sup> 
											+ 40x<sup>2</sup>y<sup>4</sup>z</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											But what if we are given the 
											polynomial 24x<sup>5</sup>y<sup>3</sup> 
											+ 32x<sup>3</sup>y<sup>4</sup> + 40x<sup>2</sup>y<sup>4</sup>z 
											and asked to look for its factors?</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp; &nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Use this as example, here's how to 
											remove the greatest common monomial 
											factor from any polynomial:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Step 1:</font><font face="Arial" style="font-size: 13pt" color="#333333">
											Find the greatest common factor of 
											the numerical coefficients of all 
											the terms in the polynomial.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											&nbsp;</p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Factors of 24:&nbsp; 1, 2, 3, 4, 6,
											</font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											8</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											12, 24</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Factors of 32:&nbsp; 1, 2, 4, </font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											8</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											16, 32</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Factors of 40:&nbsp; 1, 2, 4, 5,
											</font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											8</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											10, 20</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Greatest Common Numerical Factor:
											</font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											8</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Step 2:</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											Take this numerical factor out of 
											the polynomial by dividing all the 
											terms by this number.&nbsp; Enclose 
											the polynomial in a parenthesis and 
											place the common factor out of this 
											parenthesis.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											8</font><font face="Arial" style="font-size: 13pt" color="#990000">(3x<sup>5</sup>y<sup>3</sup> 
											+ 4x<sup>3</sup>y<sup>4</sup> + 5x<sup>2</sup>y<sup>4</sup>z)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Step 3:</font><font face="Arial" style="font-size: 13pt" color="#333333">
											Identify all the variables that are 
											present in ALL the terms</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Only </font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											'x'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											'y'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are present in all the terms.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Step 4:</font><font face="Arial" style="font-size: 13pt" color="#333333">
											For each of these variables, find 
											the lowest degree (lowest exponent) 
											in the polynomial.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											For x, the lowest degree is 2, i.e.,
											</font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											x</font><sup><font face="Arial" style="font-size: 13pt" color="#0000FF">2</font><font face="Arial" style="font-size: 13pt" color="#333333">
											</font></sup>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											in the third term.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											For y, the lowest degree is 3, i.e.,
											</font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											y</font><sup><font face="Arial" style="font-size: 13pt" color="#0000FF">3</font><font face="Arial" style="font-size: 13pt" color="#333333">
											</font></sup>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											in the first term.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Step 5:</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											Multiply the </font><font face="Arial" style="font-size: 13pt">
											variables in their lowest degrees 
											together.&nbsp; This is the greatest 
											common literal factor.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt">
											(</font><font face="Arial" style="font-size: 13pt" color="#0000FF">x</font><sup><font face="Arial" style="font-size: 13pt" color="#0000FF">2</font></sup><font face="Arial" style="font-size: 13pt">)(</font><font face="Arial" style="font-size: 13pt" color="#0000FF">y</font><font face="Arial" style="font-size: 13pt"><sup><font color="#0000FF">3</font></sup>) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											x<sup>2</sup>y<sup>3</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Step 6:</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											Take this literal factor out of the 
											remaining polynomial by dividing all 
											the terms by this monomial.&nbsp; 
											You now have the factors of the 
											polynomial.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:130px; margin-right:120px">
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											(8x<sup>2</sup>y<sup>3</sup>)</font><font face="Arial" style="font-size: 13pt" color="#990000">(3x<sup>3</sup> 
											+ 4xy + 5yz)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">Here are 
											more examples:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1. </font><font face="Arial" style="font-size: 13pt" color="#800080">
											8x<sup>10 </sup>+ 16x<sup>2</sup> - 
											56x</font><font face="Arial" style="font-size: 13pt" color="#333333">
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">8x</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">x<sup>9</sup> 
											+ 2x - 7</font><font face="Arial" style="font-size: 13pt" color="#333333">) </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2. </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											28a<sup>2</sup>b<sup>7</sup>d<sup>3</sup> 
											- 42a<sup>8</sup>b<sup>5</sup>c</font><font face="Arial" style="font-size: 13pt" color="#333333">
											=&nbsp; (</font><font face="Arial" style="font-size: 13pt" color="#800080">7a<sup>2</sup>b<sup>5</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">4d<sup>3</sup>b<sup>2</sup> 
											- 6a<sup>6</sup>c</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3. </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											40v<sup>4</sup>w<sup>5</sup>z<sup>2 
											</sup>- 64v<sup>7</sup>w<sup>7</sup>x 
											- 56v<sup>5</sup>w<sup>3</sup>z</font><font face="Arial" style="font-size: 13pt" color="#333333">
											=&nbsp; (</font><font face="Arial" style="font-size: 13pt" color="#800080">8v<sup>4</sup>w<sup>3</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">5z<sup>2</sup>w<sup>2</sup> 
											- 8v<sup>3</sup>w<sup>4</sup>x - 7vz</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											<a href="tutorials-algebra.php">Back to 
											Algebra Tutorials</a></font></p>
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
											</font></font></p></a></font></p>
								</div>
								</td>
							</tr>
							<tr>
								<td valign="bottom" background="tutorial-content.jpg">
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