<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Cubing a Binomial - MathPluz.com</title>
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
								<p align="center" style="margin-bottom: 0; margin-top:50px">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Cubing a Binomial</font></span>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
									<p style="margin-top: 15px; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In this tutorial, we will discuss 
											how to cube a binomial.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Cubing a binomial simply means 
											multiplying a binomial by its 
											square.&nbsp; Let's take a basic 
											binomial, x + y, and multiply it by 
											its square, x<sup>2</sup> + 2xy + y<sup>2</sup>.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Thus, applying the distributive 
											property of multiplication:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											(x + y)<sup>3</sup> = (x + y)(x<sup>2</sup> 
											+ 2xy + y<sup>2</sup>) = x<sup>3</sup> 
											+ 2x<sup>2</sup>y + y<sup>2</sup>x + 
											yx<sup>2</sup> + 2xy<sup>2</sup> + y</font><sup><font face="Arial" style="font-size: 13pt" color="#333333">3</font></sup></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											= x<sup>3</sup> + 3x<sup>2</sup>y + 
											3xy<sup>2</sup> + y</font><sup><font face="Arial" style="font-size: 13pt" color="#333333">3</font></sup></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<sup>
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></sup></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px">
											<b>
											<font face="Arial" style="font-size: 22pt" color="#990000">
											(x+y)<sup>3</sup> = x<sup>3</sup> + 
											3x<sup>2</sup>y + 3xy<sup>2</sup> + 
											y</font><sup><font face="Arial" style="font-size: 22pt" color="#990000">3</font></sup></b></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Based on this,&nbsp;the steps 
											for cubing a binomial are: </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step
											1.</font><font face="Arial" style="font-size: 13pt" color="#333333">
											Cube the first term</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step
											2.</font><font face="Arial" style="font-size: 13pt" color="#333333">
											Multiply the square of the first term by 
											thrice the 
											second term</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 3.</font><font face="Arial" style="font-size: 13pt" color="#333333"> Multiply the 
											square of the second term by thrice the 
											first term</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 4.</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											Cube the second term</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 5.</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											Add all the terms resulting from 
											steps 1 to 4</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Here are some examples:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Example # 1</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(w - 4)<sup>3</sup>&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 1: </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;Cube 
											the first term:&nbsp; (</font><font face="Arial" style="font-size: 13pt" color="#800080">w</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">3</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											w</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">3</font></sup></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 2: </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;Multiply the 
											square of the first term by thrice the 
											second term</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											(</font><font face="Arial" style="font-size: 13pt" color="#800080">3</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">w</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">2</font></sup><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">-4</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											-12w<sup>2</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 3.</font><font face="Arial" style="font-size: 13pt" color="#333333"> Multiply the 
											square of the second term by thrice the 
											first term</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											(</font><font face="Arial" style="font-size: 13pt" color="#800080">3</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">16</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">w</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											48w</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 4.</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											Cube the second term: (</font><font face="Arial" style="font-size: 13pt" color="#800080">-4</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">3</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											-64</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 5.</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											Add all the terms resulting from 
											steps 1 to 4</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(w - 4)<sup>3</sup> = w</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">3
											</font></sup>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											- 12w<sup>2</sup> + 48w - 64</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Example # 2</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(2z + 5y)<sup>3</sup>&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 1: </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;Cube 
											the first term:&nbsp; (</font><font face="Arial" style="font-size: 13pt" color="#800080">2z</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">3</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											8z</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">3</font></sup></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 2: </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;Multiply the 
											square of the first term by thrice the 
											second term</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											(</font><font face="Arial" style="font-size: 13pt" color="#800080">3</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">4z</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">2</font></sup><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">5y</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											60z<sup>2</sup>y</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 3.</font><font face="Arial" style="font-size: 13pt" color="#333333"> Multiply the 
											square of the second term by thrice the 
											first term</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											(</font><font face="Arial" style="font-size: 13pt" color="#800080">3</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">2z</font><font face="Arial" style="font-size: 13pt" color="#333333">)(</font><font face="Arial" style="font-size: 13pt" color="#800080">25y<sup>2</font></sup><font face="Arial" style="font-size: 13pt" color="#333333">) 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											150y<sup>2</sup>z</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 4.</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											Cube the second term: (</font><font face="Arial" style="font-size: 13pt" color="#800080">5y</font><font face="Arial" style="font-size: 13pt" color="#333333">)</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">3</font></sup><font face="Arial" style="font-size: 13pt" color="#333333"> 
											= </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											125y<sup>3</sup></font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Step 5.</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											Add all the terms resulting from 
											steps 1 to 4</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-bottom: 0; margin-top:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											(2z + 5y)<sup>3</sup> = 8z</font><sup><font face="Arial" style="font-size: 13pt" color="#800080">3
											</font></sup>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											+ 60z<sup>2</sup>y + 150y<sup>2</sup>z 
											+ 125y<sup>3</sup></font></p>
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