<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Fractional Exponents and Radical Expressions - MathPluz.com</title>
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
								Fractional Exponents and</font></span><p align="center" style="margin-top: 0; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Radical Expressions</font></span>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
									<p style="margin-top: 15px; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If n is a positive integer greater 
											than 1, and a and b are real 
											numbers, then b is the nth root of a 
											if:&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											b<sup>n </sup>= a</font><font face="Arial" style="font-size: 13pt" color="#333333">. </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Another way of representing nth 
											roots is with the use of rational or fractional 
											exponents.&nbsp; If </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											b<sup>n </sup>= a</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											then </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											b = a<sup>1/n </sup></font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											<sup>n</sup>&#8730;a</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											For example, the square root of x is 
											equal to x<sup>1/2</sup> while its 
											cube root is equal to x<sup>1/3</sup>.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The expression </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											<sup>n</sup>&#8730;a </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											is known as a </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											radical</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											The symbol </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											&#8730; </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											is called the </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											radical sign</font><font face="Arial" style="font-size: 13pt" color="#333333">,
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											a</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is called the </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											radicand</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											n</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is called the </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											index</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If m and n are positive integers and 
											a is a real number, then:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											a<sup>m/n</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											(<sup>n</sup>&#8730;a)<sup>m</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											(a<sup>1/n</sup>)<sup>m</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											(a<sup>m</sup>)</font><sup><font face="Arial" style="font-size: 13pt" color="#990000">1/n</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											<sup>n</sup>&#8730;(a<sup>m</sup>)</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Thus, raising a real number to the 
											power of m/n means raising it to the 
											power of m after getting its nth 
											root.&nbsp; This is the same as 
											getting its nth root after raising 
											it to the power of m.&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											&nbsp;</p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											For example, 2 raised to the power 
											of 2/3 means raising it to the 
											second power then getting its cube 
											root, or 2<sup>2/3</sup> =&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											<sup>3</sup>&#8730;(2<sup>2</sup>)</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											<sup>3</sup>&#8730;4</font><font face="Arial" style="font-size: 13pt" color="#333333">.
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Here are more examples:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(w<sup>2</sup>)<sup>1/5</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">w<sup>2/5</sup> </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											=&nbsp; </font><sup>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											5</font></sup><font face="Arial" style="font-size: 13pt" color="#800080">&#8730;(w<sup>2</sup>)</font><font face="Arial" style="font-size: 13pt" color="#333333">
											= the
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											fifth root</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											of&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">w<sup>2</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(x<sup>8</sup>)<sup>1/4</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											x<sup>8/4</sup> </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											=&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											x<sup>2</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											: the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											fourth root</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											of&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											x<sup>8</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											x<sup>2</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(8j<sup>9</sup>k<sup>6</sup>)<sup>1/3</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											2j<sup>3</sup>k<sup>2</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(27p<sup>12</sup>q<sup>15</sup>)<sup>4/3</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											((27p<sup>12</sup>q<sup>15</sup>)<sup>1/3</sup>)<sup>4</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(3p<sup>4</sup>q<sup>5</sup>)</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">4</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											81p<sup>16</sup>q<sup>20</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											5.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(256m<sup>5</sup>n<sup>7</sup>)<sup>3/4</sup></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											((256m<sup>5</sup>n<sup>7</sup>)<sup>1/4</sup>)</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">3</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(4m<sup>5/4</sup>n<sup>7/4</sup>)</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">3</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											64m<sup>15/4</sup>n<sup>21/4</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp; &nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="left">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											See also:&nbsp;
											<a href="alg-tutor-exp-mono.php">
											Exponentiating Monomials</a></font></p>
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