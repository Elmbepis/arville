<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Multiplying a Monomial by Another Monomial - MathPluz.com</title>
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
								Multiplying a Monomial</font></span></p>
								<p align="center" style="margin-top: 0; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								by Another Monomial</font></span>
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
											the multiplication of a monomial by 
											another monomial is to enclose them 
											in separate parentheses placed side 
											by side. For example, </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(3m)(7n)</font><font face="Arial" style="font-size: 13pt" color="#333333">
											means '</font><font face="Arial" style="font-size: 13pt" color="#800080">3m times 7n</font><font face="Arial" style="font-size: 13pt" color="#333333">'.&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The rules for multiplying a monomial 
											by another monomial are very simple.&nbsp; 
											Basically, you are performing the 
											multiplication in two steps:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1) multiply the numerical 
											coefficients of the monomials; and</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2) multiply the variables of the 
											monomials.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The numerical coefficient of a 
											monomial is the number preceding the 
											variable, such as the number </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'3'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											in the monomial </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'3xy'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											A monomial that only contains variables (such as </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'm'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											or </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'xyz'</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											has a numerical coefficient equal to 
											'1'.&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Multiplying the numerical 
											coefficients of two monomials is 
											just the same as multiplying any two 
											ordinary numbers. For example, (</font><font face="Arial" style="font-size: 13pt" color="#800080">3x</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">4y</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											12xy</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											because the numerical coefficient of 
											the product (</font><font face="Arial" style="font-size: 13pt" color="#800080">12</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											is simply the product of the 
											numerical coefficients of the 
											monomials (</font><font face="Arial" style="font-size: 13pt" color="#800080">3
											</font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											and</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											4</font><font face="Arial" style="font-size: 13pt" color="#333333">).</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Multiplying different variables is 
											just like combining them together in 
											a single term.&nbsp;&nbsp;&nbsp; For 
											example, (</font><font face="Arial" style="font-size: 13pt" color="#800080">v</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">w</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											vw</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											and&nbsp; (</font><font face="Arial" style="font-size: 13pt" color="#800080">a</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">b</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">c</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">d</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											abcd</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Multiplying a variable by the same 
											variable is done by adding their 
											exponents.&nbsp; Here are examples:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1. (</font><font face="Arial" style="font-size: 13pt" color="#800080">v</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">v</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											v<sup>2</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2. (</font><font face="Arial" style="font-size: 13pt" color="#800080">p</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">p<sup>4</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											p<sup>5</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3. (</font><font face="Arial" style="font-size: 13pt" color="#800080">x<sup>8</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">x<sup>3</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											x<sup>11</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Just apply these rules to multiply 
											two monomials with common and 
											uncommon variables.&nbsp; Here are 
											examples:&nbsp;&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1. (</font><font face="Arial" style="font-size: 13pt" color="#800080">ab</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">bc</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											ab<sup>2</sup>c</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2. (</font><font face="Arial" style="font-size: 13pt" color="#800080">r<sup>2</sup>s</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">8</font></sup><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">rs<sup>4</sup>t<sup>3</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											r<sup>3</sup>s<sup>12</sup>t</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">3</font></sup></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3. (</font><font face="Arial" style="font-size: 13pt" color="#800080">5x</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">2</font></sup><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">9rx<sup>5</sup>w<sup>3</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											45x<sup>7</sup>rw<sup>3</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											45rx<sup>7</sup>w<sup>3</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The third example illustrates that 
											the order in which the variables 
											appear in the product doesn't 
											matter, as long as the exponent of 
											each variable is correct.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To see unlimited examples of 
											monomial multiplication, use this 
											exclusive </font><b>
											<font style="font-size: 13pt" color="#0000ff" face="Arial">
											M</font><font style="font-size: 13pt" color="#ff0000" face="Arial">a</font><font style="font-size: 13pt" color="#008000" face="Arial">t</font><font style="font-size: 13pt" color="#800080" face="Arial">h</font><font style="font-size: 13pt" color="#ff0000" face="Arial">P</font><font style="font-size: 13pt" color="#008000" face="Arial">l</font><font style="font-size: 13pt" color="#0000ff" face="Arial">u</font><font style="font-size: 13pt" color="#800080" face="Arial">z™</font></b><font face="Arial" style="font-size: 13pt" color="#333333"> 
											solver:&nbsp;
											<a href="../solvers/solver-monomial-multiplier.php">
											Monomial Multiplier</a>.</font></p>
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