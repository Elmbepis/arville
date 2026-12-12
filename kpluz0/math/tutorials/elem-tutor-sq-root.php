<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Tutorial: How to Get the Square Root of a Number - MathPluz.com</title>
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
								<div align="center">
								<div align="center">
						<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table90">
							<tr>
								<td height="45" valign="bottom">
								<img border="0" src="../../images/lessons-gen-top.jpg"></td>
							</tr>
							<tr>
								<td height="128" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-left: 80px; margin-right: 80px; margin-top: 50px; margin-bottom: 0">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Extracting Square Roots</font></span><div align="center">
									<table border="0" width="80%" cellspacing="0" cellpadding="0" id="table91" style="margin-left: 0">
										<tr>
											<td>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
										<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Do you want to learn a neat trick?&nbsp; 
										Sure you do!&nbsp;
										This tutorial explains the 
										&quot;long hand&quot; method for extracting the 
										square root of a number.&nbsp; This procedure is somewhat similar to 
										long-hand division.</font></p>
										<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Let's say that you want to find the 
										square root of 54,756.&nbsp;&nbsp; 
										Prepare for the extraction by placing 
										the number under a square root symbol.&nbsp; 
										Starting from the right, separate the 
										digits in pairs.&nbsp; You'll end up 
										with something like this:</font></p>
										<p style="margin: 0 25px">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<div align="left">
											<table border="0" width="27%" cellspacing="0" cellpadding="0" id="table96" style="margin-left: 0">
												<tr>
													<td background="images/sqrt-symbol.jpg" width="175" height="55" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													5 47 56</font></td>
												</tr>
											</table>
										</div>
										<p style="margin: 0 25px">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Now, take the leftmost digit ('5' in 
										this example) and find the largest 
										number whose square is less than or 
										equal to it.&nbsp; The answer is 2 
										because 2 squared is 4, so write '2' 
										above the digit '5' and the square of this 
										number (or '4') under it.&nbsp; Just 
										like in long division, subtract 4 
										from 5, write down the result, then bring 
										down the next pair of digits ('4' and 
										'7') beside it.&nbsp; You 
										should now have something like this:</font></p>
										<p style="margin: 0 25px">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<div align="left">
											<table border="0" width="180" cellspacing="0" cellpadding="0" id="table97" style="margin-left: 0">
												<tr>
													<td width="209" height="55" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													2 </font>
													<font face="Arial" style="font-size: 28pt" color="#FAFAFA">
													47 56</font></td>
												</tr>
												<tr>
													<td background="images/sqrt-symbol.jpg" width="209" height="55" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													5 47 56</font></td>
												</tr>
												<tr>
													<td width="209" height="52" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													4 </font>
													<font face="Arial" style="font-size: 28pt" color="#FAFAFA">
													47 56</font></td>
												</tr>
												<tr>
													<td height="11" align="left" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<img border="0" src="images/bar.jpg" width="110" height="11"></td>
												</tr>
												<tr>
													<td width="209" height="50" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													1 </font>
													<font face="Arial" style="font-size: 28pt" color="#800080">
													47 </font>
													<font face="Arial" style="font-size: 28pt" color="#FAFAFA">
													56</font></td>
												</tr>
											</table>
										</div>
										<p style="margin: 0 25px">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Now, multiply the number above the 
										square root symbol by 20.&nbsp; Thus, 2 
										x 20 = 40.&nbsp; Then add a number to 
										it, such that when the same number is 
										multiplied to their sum, the result 
										would be less than or equal to 147.&nbsp; 
										Find the largest number that will 
										satisfy this.</font></p>
										<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Let's choose the number</font><font face="Arial" style="font-size: 13pt" color="#000000">
										</font>
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										4 </font>
										<font face="Arial" style="font-size: 13pt" color="#333333">
										and see what happens: (40+</font><font face="Arial" style="font-size: 13pt" color="#CC0000">4</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
										x </font>
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										4</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
										= 44 x 4 = 176.&nbsp; This is greater 
										than 147, so 4 is too big.&nbsp; Let's 
										choose</font><font face="Arial" style="font-size: 13pt" color="#000000"> 
										</font>
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										3</font><font face="Arial" style="font-size: 13pt" color="#000000">.</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; 
										Thus,</font></p>
										<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										(40+</font><font face="Arial" style="font-size: 13pt" color="#CC0000">3</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
										x </font>
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										3</font><font face="Arial" style="font-size: 13pt" color="#000000"> 
										</font>
										<font face="Arial" style="font-size: 13pt" color="#333333"> 
										= 43 x 3 = 129.&nbsp; This is less than 
										147 so 3 is our number.&nbsp; </font>
										</p>
										<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
										</font></p>
										<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										This is the next digit of our square 
										root so write it down beside the '2'.&nbsp; 
										Subtract 129 from 147 and bring down the 
										next pair of digits. We now have 
										something like this:</font></p>
										<p style="margin: 0 25px">
										<font face="Arial" style="font-size: 13pt" color="#000000">&nbsp;&nbsp;
										</font></p>
										<div align="left">
											<table border="0" width="180" cellspacing="0" cellpadding="0" id="table98" style="margin-left: 0">
												<tr>
													<td width="209" height="55" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													2 </font>
													<font face="Arial" style="font-size: 28pt" color="#FAFAFA">
													4</font><font face="Arial" style="font-size: 28pt" color="#800080">3 </font>
													<font face="Arial" style="font-size: 28pt" color="#FAFAFA">
													56</font></td>
												</tr>
												<tr>
													<td background="images/sqrt-symbol.jpg" width="209" height="55" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													5 47 56</font></td>
												</tr>
												<tr>
													<td width="209" height="52" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													4 </font>
													<font face="Arial" style="font-size: 28pt" color="#FAFAFA">
													47 56</font></td>
												</tr>
												<tr>
													<td height="11" align="left" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<img border="0" src="images/bar.jpg" width="110" height="11"></td>
												</tr>
												<tr>
													<td width="209" height="50" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													1 </font>
													<font face="Arial" style="font-size: 28pt" color="#800080">
													47 </font>
													<font face="Arial" style="font-size: 28pt" color="#FAFAFA">
													56</font></td>
												</tr>
												<tr>
													<td width="209" height="50" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													1 </font>
													<font face="Arial" style="font-size: 28pt" color="#800080">
													29 </font>
													<font face="Arial" style="font-size: 28pt" color="#FAFAFA">
													56</font></td>
												</tr>
												<tr>
													<td height="11" align="left" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px; margin-left:25px">
													<img border="0" src="images/bar.jpg" width="110" height="11"></td>
												</tr>
												<tr>
													<td width="209" height="50" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#FAFAFA">
													1</font><font face="Arial" style="font-size: 28pt" color="#000000">
													</font>
													<font face="Arial" style="font-size: 28pt" color="#800080">
													18
													56</font></td>
												</tr>
											</table>
										</div>
										<pre style="margin: 0 25px"><font face="Arial" style="font-size: 13pt" color="#333333">   </font></pre>
										<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#333333">
										Repeat the process.&nbsp; Thus, 23 x 20 
										= 460.&nbsp; Now let's choose the number
										</font>
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										5 </font>
										<font face="Arial" style="font-size: 13pt" color="#333333">
										and see what happens: (460+</font><font face="Arial" style="font-size: 13pt" color="#CC0000">5</font><font face="Arial" style="font-size: 13pt" color="#000000">) 
										x </font>
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										5</font><font face="Arial" style="font-size: 13pt" color="#000000"> 
										= 465 x 5 = 2325.&nbsp; This is greater 
										than 1856, so 5 is too big.&nbsp; </font>
										</p>
										<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#000000">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#000000">
										Let's choose </font>
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										4</font><font face="Arial" style="font-size: 13pt" color="#000000">.&nbsp; 
										(460+</font><font face="Arial" style="font-size: 13pt" color="#CC0000">4</font><font face="Arial" style="font-size: 13pt" color="#000000">) 
										x </font>
										<font face="Arial" style="font-size: 13pt" color="#CC0000">
										4</font><font face="Arial" style="font-size: 13pt" color="#000000"> 
										= 464 x 4 = 1856.&nbsp; This is exactly 
										what we're looking for!&nbsp; Finish the 
										computation and you'll have something 
										like this:</font></p>
										<p style="margin: 0 25px">
										<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
										</font></p>
										<div align="left">
											<table border="0" width="180" cellspacing="0" cellpadding="0" id="table99" style="margin-left: 0">
												<tr>
													<td width="209" height="55" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													2 </font>
													<font face="Arial" style="font-size: 28pt">
													<font color="#FAFAFA">4</font>3
													<font color="#FAFAFA">5</font>4</font></td>
												</tr>
												<tr>
													<td background="images/sqrt-symbol.jpg" width="209" height="55" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													5 47 56</font></td>
												</tr>
												<tr>
													<td width="209" height="50" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													4 </font>
													<font face="Arial" style="font-size: 28pt" color="#FAFAFA">
													47 56</font></td>
												</tr>
												<tr>
													<td height="11" align="left" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<img border="0" src="images/bar.jpg" width="110" height="11"></td>
												</tr>
												<tr>
													<td width="209" height="50" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													1 </font>
													<font face="Arial" style="font-size: 28pt">
													47</font><font face="Arial" style="font-size: 28pt" color="#FAFAFA">
													56</font></td>
												</tr>
												<tr>
													<td width="209" height="50" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#000000">
													1 </font>
													<font face="Arial" style="font-size: 28pt">
													29</font><font face="Arial" style="font-size: 28pt" color="#FAFAFA">
													56</font></td>
												</tr>
												<tr>
													<td height="11" align="left" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px; margin-left:25px">
													<img border="0" src="images/bar.jpg" width="110" height="11"></td>
												</tr>
												<tr>
													<td width="209" height="50" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#FAFAFA">
													1 </font>
													<font face="Arial" style="font-size: 28pt">
													18
													56</font></td>
												</tr>
												<tr>
													<td width="209" height="50" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt" color="#FAFAFA">
													1 </font>
													<font face="Arial" style="font-size: 28pt">
													18 56</font></td>
												</tr>
												<tr>
													<td height="11" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px; margin-left:25px">
													<img border="0" src="images/bar.jpg" width="110" height="11"></td>
												</tr>
												<tr>
													<td width="209" height="50" align="right" style="margin-left: 0" valign="bottom">
													<p style="margin-right: 5px">
													<font face="Arial" style="font-size: 28pt">
													1</font><font face="Arial" style="font-size: 28pt" color="#000000">
													0</font></td>
												</tr>
											</table>
										</div>
										<p style="margin: 0 25px">
										<font face="Arial" style="font-size: 13pt" color="#000000">&nbsp;&nbsp;
										</font></p>
										<p style="margin: 0 25px" align="left">
										<font face="Arial" style="font-size: 18pt" color="#000080">
										Thus, the square root of </font>
										<font face="Arial" style="font-size: 18pt" color="#CC0066">
										<b>54,756</b></font><font face="Arial" style="font-size: 18pt" color="#000080"> 
										is </font>
										<font face="Arial" style="font-size: 18pt" color="#CC0066">
										<b>2</b></font><b><font face="Arial" size="5" color="#CC0066">34</font></b><font face="Arial" style="font-size: 18pt" color="#000080"> 
										!</font></p>
										<p style="margin: 0 25px">
										&nbsp;</p>
											<p style="margin: 0 25px" align="justify">
										<font face="Arial" style="font-size: 13pt" color="#000000">
										After practicing, go out there and impress your 
										friends with your new trick! &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin: 0 25px">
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
											</font></font></p>
											</td>
										</tr>
									</table>
								</div>
								</td>
							</tr>
							<tr>
								<td height="22" valign="bottom">
								<img border="0" src="../../images/lessons-gen-bottom.jpg"></td>
							</tr>
</table>
								</div>
								</div>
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