<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Quadratic Trinomials - MathPluz.com</title>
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
								Quadratic
								Trinomials</font></span></p>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
									<p style="margin-top: 15px; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt; font-weight:700" color="#800080">
											Quadratic Trinomial</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a trinomial of the second degree.&nbsp; 
											It has the following general form:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-weight: 700; font-size: 24pt" color="#990000">
											ax<sup>2 </sup>+ bx + c</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											where a, b, and c are constants.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A quadratic trinomial is the product 
											of two binomials.&nbsp; As such, the 
											factors of a quadratic trinomial are 
											two binomials. Factoring a quadratic 
											trinomial is not so 
											straight-forward, so mastering it 
											requires practice.&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When factoring a quadratic 
											trinomial, always keep in mind the 
											following:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1.&nbsp; The product of the first 
											terms of the two binomial factors 
											must equal the first term of the 
											quadratic trinomial. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2.&nbsp; The product of the second 
											terms of the two binomial factors 
											must equal the last term of the 
											quadratic trinomial.&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3.&nbsp; The second term of the 
											trinomial must equal the algebraic 
											sum of:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											the </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											product of the first term of the 
											first binomial and the last term of 
											the second binomial</font><font face="Arial" style="font-size: 13pt" color="#333333">
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											and the </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											product of the last term of the 
											first binomial and the first term of 
											the second binomial</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Confusing?&nbsp; Now let's take a 
											very simple example:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-weight: 700; font-size: 18pt" color="#990000">
											x<sup>2 </sup>+ 5x + 6</font><font face="Arial" style="font-size: 18pt" color="#333333"> </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In this example, the numerical 
											coefficient a of the first term = 1, 
											so we know that the first term of 
											each of the binomial factors is 
											simply x.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We then need to find the factors of 
											6, since we know that the last terms 
											of the binomial factors must have a 
											product equal to 6.&nbsp; The 
											factors of 6 are:&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1 and 6</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											-1 and -6 </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2 and 3</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											-2 and -3</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Our binomial factors are therefore 
											one of the following:&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Pair 1:&nbsp; (x+1)(x+6)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Pair 2:&nbsp; (x-1)(x-6)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Pair 3:&nbsp; (x+2)(x+3)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Pair 4:&nbsp; (x-2)(x-3)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Now, let's multiply the first term 
											of the first binomial by the last 
											term of the second binomial and add 
											this to the product of the last 
											term of the first binomial and the 
											first term of the second binomial</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Pair 1:&nbsp; (x)(6) + (1)(x) = 6x + 
											x = 7x&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Pair 2:&nbsp; (x)(-6) + (-1)(x) = 
											-6x - x = -7x&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Pair 3: (x)(3) + (2)(x) = 3x + 2x = 
											5x&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Pair 4: (x)(-3) + (-2)(x) = -3x - 2x 
											= -5x&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Since the second term of the 
											quadratic trinomial is 5x, we choose 
											the third pair of binomials to be 
											the factors of the trinomial.&nbsp; 
											Thus,</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-weight: 700; font-size: 18pt" color="#990000">
											x<sup>2 </sup>+ 5x + 6 = (x+2)(x+3)</font><font face="Arial" style="font-size: 18pt" color="#333333"> </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Note that if the second term of the 
											trinomial has a negative sign, then 
											we would choose the fourth pair: </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-weight: 700; font-size: 18pt" color="#990000">
											x<sup>2 </sup>- 5x + 6 = (x-2)(x-3)</font><font face="Arial" style="font-size: 18pt" color="#333333"> </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											But what if the numerical 
											coefficient a of the first term is 
											not equal to 1?
											To illustrate the steps needed to factor 
											such a 
											quadratic trinomial, let us use as 
											example this quadratic trinomial: </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font style="font-size: 18pt; font-weight: 700" color="#990000" face="Arial">
											6x<sup>2</sup> + 25x + 14</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<span style="font-weight: 700">
											<font face="Arial" color="#990000" style="font-size: 13pt">&nbsp;
											</font></span>
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font style="font-size: 13pt; font-weight: 700" face="Arial" color="#990000">
											Step 1: </font>
											<font style="font-size: 13pt" color="#333333" face="Arial">
											Multiply the absolute values of the 
											numerical coefficients of the first 
											and last terms of the quadratic 
											trinomial.<br>
											<br>
											(6)(14) = 84<br>
											<br>
											</font>
											<font style="font-size: 13pt; font-weight: 700" face="Arial" color="#990000">
											Step 2:</font><font style="font-size: 13pt" color="#333333" face="Arial"> 
											List down all the factors of this 
											product. Thus, the factors of 84</font><font style="font-size: 13pt" color="#333333" face="Arial"> 
											are:<br>
											<br>
											84 and 1<br>
											42 and 2<br>
											28 and 3<br>
											21 and 4<br>
											14 and 6<br>
											12 and 7<br>
											<br>
											</font>
											<font style="font-size: 13pt; font-weight: 700" face="Arial" color="#990000">
											Step 3: </font>
											<font style="font-size: 13pt" color="#333333" face="Arial">
											Find the pair of factors whose sum 
											or difference is equal to the 
											absolute value of the numerical 
											coefficient of the second term of 
											the trinomial, i.e., 25.<br>
											<br>
											The factors are 21 and 4 because 21 
											+ 4 = 25<br>
											<br>
											</font>
											<font style="font-size: 13pt" face="Arial" color="#990000">
											<b>Step 4:</b></font><font style="font-size: 13pt" color="#333333" face="Arial"> 
											Substitute these factors into the 
											numerical coefficient of the second 
											term of the trinomial.<br>
											<br>
											6x<sup>2</sup> + (21 + 4)x + 14<br>
											6x<sup>2</sup> + (21x + 4x) + 14<br>
											<br>
											</font>
											<font style="font-size: 13pt; font-weight: 700" face="Arial" color="#990000">
											Step 5: </font>
											<font style="font-size: 13pt" color="#333333" face="Arial">
											Regroup the terms then factor them 
											in the following manner.<br>
											<br>
											(6x<sup>2</sup> + 21x) + (4x + 14)<br>
											3x(2x + 7) + 2(2x + 7)<br>
											<br>
											</font>
											<font style="font-size: 13pt; font-weight: 700" face="Arial" color="#990000">
											Step 6:</font><font style="font-size: 13pt" color="#333333" face="Arial"> 
											Regroup the terms to come up with 
											the binomial factors of the 
											trinomial that we're looking for:<br>
											<br>
											(3x + 2)(2x + 7)</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Thus:&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 18pt; font-weight: 700" color="#990000">
											6x<sup>2</sup> + 25x + 14 = (3x + 
											2)(2x + 7)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">Here are 
											more examples 
											of perfect square trinomials and 
											their factors:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											x<sup>2
											</sup>+ 8x + 15</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">x 
											+ 3</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">x 
											+ 5</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											y<sup>2
											</sup>- 14y + 45</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">y 
											- 5</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">y 
											- 9</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											z<sup>2
											</sup>- 3z - 18</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">z 
											- 6</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">z 
											+ 3</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											w<sup>2
											</sup>+ w -30</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">w 
											+ 6</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">w 
											- 5</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											5.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											2v<sup>2
											</sup>+ 15v + 28</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">2v 
											+ 7</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">v 
											+ 4</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											6.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											12h<sup>2
											</sup>+ 7h - 10</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= (</font><font face="Arial" style="font-size: 13pt" color="#800080">3h 
											- 2</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">4h 
											+ 5</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											To see unlimited examples of how to 
											factor perfect quadratic trinomials, 
											use this exclusive </font><b>
											<font style="font-size: 13pt" color="#0000ff" face="Arial">
											M</font><font style="font-size: 13pt" color="#ff0000" face="Arial">a</font><font style="font-size: 13pt" color="#008000" face="Arial">t</font><font style="font-size: 13pt" color="#800080" face="Arial">h</font><font style="font-size: 13pt" color="#ff0000" face="Arial">P</font><font style="font-size: 13pt" color="#008000" face="Arial">l</font><font style="font-size: 13pt" color="#0000ff" face="Arial">u</font><font style="font-size: 13pt" color="#800080" face="Arial">z™</font></b><font face="Arial" style="font-size: 13pt" color="#333333"> 
											solver:&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											<a href="../solvers/solver-trinomial-factorer.php">
											Quadratic Trinomial Factorer</a>.</font></p>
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