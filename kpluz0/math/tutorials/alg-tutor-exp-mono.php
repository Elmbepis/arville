<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Raising a Monomial to a Power - MathPluz.com</title>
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
								<p align="center" style="margin-top: 40px; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Raising a Monomial</font></span></p>
								<p align="center" style="margin-top: 0; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								to a Power</font></span></p>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
									<p style="margin-top: 15px; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											monomial</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a single term that can either be 
											a number, a variable, or a product 
											of a number and one or more 
											variables.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A common way of denoting 
											that a monomial is being raised to a 
											power is 
											to enclose it 
											in a parenthesis with an exponent. For example, 
											raising the 
											monomial </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											3pq</font><font face="Arial" style="font-size: 13pt" color="#333333">
											to the power of 5
											is written as follows:&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(3pq)<sup>5</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To raise a monomial to a power 
											follow these simple steps:&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:180px; margin-right:170px">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Step 1:</font><font face="Arial" style="font-size: 13pt" color="#333333">
											Raise the numerical coefficient to 
											the power.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:180px; margin-right:170px">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:180px; margin-right:170px">
											<font face="Arial" style="font-size: 13pt; font-weight: 700" color="#990000">
											Step 2:</font><font face="Arial" style="font-size: 13pt" color="#333333">
											Multiply the exponent of each of the 
											variables by the power</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:180px; margin-right:170px">
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;&nbsp; </font>
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">Here are examples:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1. (</font><font face="Arial" style="font-size: 13pt" color="#800080">4x</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><font face="Arial" style="font-size: 13pt" color="#800080"><sup>2</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">4<sup>2</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">x<sup>(1)(2)</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											16x<sup>2</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2. (</font><font face="Arial" style="font-size: 13pt" color="#800080">7x<sup>3</sup>y<sup>5</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">4</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">7<sup>2</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">x<sup>(3)(4)</sup>x<sup>(5)(4)</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											49x<sup>12</sup>x</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">20</font></sup></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3. (</font><font face="Arial" style="font-size: 13pt" color="#800080">12m<sup>7</sup>pn<sup>5</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><font face="Arial" style="font-size: 13pt" color="#800080"><sup>2</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">12<sup>2</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">m<sup>(7)(2)</sup>p<sup>(1)(2)</sup>n<sup>(5)(2)</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											144m<sup>14</sup>p<sup>2</sup>n</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">10</font></sup></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp; &nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; font-weight:700" color="#990000">
											Negative Exponents</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A monomial can also be raised to a 
											negative power. Raising a monomial 
											to a negative exponent is the same 
											as getting the reciprocal of the 
											monomial raised to an equal but 
											positive exponent.&nbsp; For 
											example,</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											x<sup>-2</sup> = 1/x<sup>2</sup> 
											while (3z)<sup>-4</sup> = 1/(3z)<sup>4</sup> 
											= 1/(3<sup>4</sup>z<sup>4</sup>) = 
											1/81z<sup>4</sup>.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">Here are 
											more examples:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1. (</font><font face="Arial" style="font-size: 13pt" color="#800080">w<sup>4</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">-5</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= 1/(</font><font face="Arial" style="font-size: 13pt" color="#800080">w<sup>4</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><font face="Arial" style="font-size: 13pt" color="#800080"><sup>5</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											1/w<sup>20</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2. (</font><font face="Arial" style="font-size: 13pt" color="#800080">2g<sup>6</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">-4</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= 1/(</font><font face="Arial" style="font-size: 13pt" color="#800080">2g<sup>6</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><font face="Arial" style="font-size: 13pt" color="#800080"><sup>4</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
											= 1/(</font><font face="Arial" style="font-size: 13pt" color="#800080">2<sup>4</sup>g<sup>(6)(4)</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											1/16g<sup>24</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3. (</font><font face="Arial" style="font-size: 13pt" color="#800080">4j<sup>7</sup>k<sup>5</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">-3</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= 1/(</font><font face="Arial" style="font-size: 13pt" color="#800080">4j<sup>7</sup>k<sup>5</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">3</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= 1/(</font><font face="Arial" style="font-size: 13pt" color="#800080">4<sup>3</sup>j<sup>(7)(3)</sup>k<sup>(5)(3)</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											1/64j<sup>21</sup>k<sup>15</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp; &nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; font-weight:700" color="#990000">
											Fractional Exponents</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A monomial can also be raised to a 
											fractional power. Raising a monomial 
											to the power of </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											1/n</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the same as getting the </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											nth root</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											of the monomial. For example, the 
											cube root of x is equal to&nbsp; x<sup>1/3</sup>.
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Raising a monomial to the power of
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											m/n</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the same as getting the </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											nth root</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											of the monomial then raising it to 
											the </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											mth power</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">Here are examples 
											of raising a monomial to fractional 
											power:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1. (</font><font face="Arial" style="font-size: 13pt" color="#800080">81d<sup>4</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">1/4</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											81<sup>(1/4)</sup>d<sup>(4)(1/4)</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											3d</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2. (</font><font face="Arial" style="font-size: 13pt" color="#800080">64h<sup>7</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">2/3</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											64<sup>(2/3)</sup>h<sup>(7)(2/3)</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											4<sup>2</sup>h<sup>14/3</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											16h<sup>14/3</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp; &nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="left">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											See also:
											<a href="alg-tutor-radicals.php">
											Rational Exponents and Radical 
											Expressions</a></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="left">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Raising a monomial to a power is 
											also known as 'monomial 
											exponentiation'.
											To see unlimited examples of 
											monomial exponentiation, use these 
											exclusive </font><b>
											<font style="font-size: 13pt" color="#0000ff" face="Arial">
											M</font><font style="font-size: 13pt" color="#ff0000" face="Arial">a</font><font style="font-size: 13pt" color="#008000" face="Arial">t</font><font style="font-size: 13pt" color="#800080" face="Arial">h</font><font style="font-size: 13pt" color="#ff0000" face="Arial">P</font><font style="font-size: 13pt" color="#008000" face="Arial">l</font><font style="font-size: 13pt" color="#0000ff" face="Arial">u</font><font style="font-size: 13pt" color="#800080" face="Arial">z™</font></b><font face="Arial" style="font-size: 13pt" color="#333333"> 
											solvers:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<a href="../solvers/solver-monomial-exponentiator.php">
											Monomial Exponentiator</a> - for 
											positive integer powers</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<a href="../solvers/solver-monomial-exponentiator2.php">
											Monomial Exponentiator 2</a> - for 
											negative and fractional powers</font></p>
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
											</font></font></p></font></p></a></font></p>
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