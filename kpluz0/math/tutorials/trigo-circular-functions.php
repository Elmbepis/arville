<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>
<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>The Unit Circle and Circular Functions</title>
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
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
								<p align="center" style="margin-top: 0; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								The Unit Circle and</font></span><p align="center" style="margin-top: 0; margin-bottom: 0">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 22pt" color="#990000">
								Circular Functions</font></span>
								<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp; &nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp; &nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											unit circle</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a circle with a 
											radius equal to 1.&nbsp; In this 
											tutorial, we will use a unit circle 
											to explain why
											<a href="trigo-functions.php">
											trigonometric functions</a> are also 
											known as 'circular functions'.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Consider the unit circle shown in 
											the figure below whose center is 
											also the point of origin of an x-y 
											coordinate system.&nbsp;&nbsp; Any 
											point on the circle can therefore be 
											identified by its x and y 
											coordinates.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Any point on the circle also forms a 
											right triangle wherein the 
											hypotenuse is the radius itself, one 
											side is a vertical segment with 
											height </font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											y</font><font face="Arial" style="font-size: 13pt" color="#333333">
											passing 
											through the point, and the third side is a 
											segment on the x-axis that starts at 
											the origin and ends at the x 
											coordinate of the point (and 
											therefore has a length </font>
											<font face="Arial" style="font-size: 13pt" color="#0000FF">
											x</font><font face="Arial" style="font-size: 13pt" color="#333333">).</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<img border="0" src="images/trigo/circ-func.jpg" width="336" height="327"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Recalling our definitions of the 
											various trigonometric functions, we 
											then have the following 
											relationships, which we are known as 
											circular functions:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="left">
												<div align="center">
												<table border="0" width="55%" cellspacing="0" cellpadding="0" style="margin-left: 0">
													<tr>
														<td colspan="3">
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 14pt; font-weight:700" color="#0000FF">
											THE CIRCULAR FUNCTIONS:</font></p>
														</td>
													</tr>
													<tr>
														<td width="28%">
											&nbsp;</td>
														<td width="18%">
														&nbsp;</td>
														<td width="44%">
														&nbsp;</td>
													</tr>
													<tr>
														<td width="28%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Sine of &#952;</font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt">
														=&nbsp; sin &#952;</font></td>
														<td width="44%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; 
														y/1&nbsp; =</font><font face="Arial" style="font-size: 13pt" color="#990000">&nbsp; 
														y</font></td>
													</tr>
													<tr>
														<td width="28%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Cosine of &#952;</font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt">
														=&nbsp; cos &#952;</font></td>
														<td width="44%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; 
														x/1&nbsp; =</font><font face="Arial" style="font-size: 13pt" color="#990000">&nbsp; 
														x</font></td>
													</tr>
													<tr>
														<td width="28%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Tangent of &#952;</font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt">
														=&nbsp; tan &#952;</font></td>
														<td width="44%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														y/x</font><font face="Arial" style="font-size: 13pt" color="#333333">
														(x not equal to 0)</font></td>
													</tr>
													<tr>
														<td width="28%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Cosecant of &#952;</font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt">
														=&nbsp; csc &#952;</font></td>
														<td width="44%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														1/y</font><font face="Arial" style="font-size: 13pt" color="#333333">
														(y not equal to 0)</font></td>
													</tr>
													<tr>
														<td width="28%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
														Secant of &#952;</font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt">
														=&nbsp; sec &#952;</font></td>
														<td width="44%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														1/x</font><font face="Arial" style="font-size: 13pt" color="#333333">
														(x not equal to 0)</font></td>
													</tr>
													<tr>
														<td width="28%">
											<font face="Arial" style="font-size: 13pt" color="#990000">
											Cotangent of &#952;</font></td>
														<td width="18%">
														<font face="Arial" style="font-size: 13pt">
														=&nbsp; cot &#952;</font></td>
														<td width="44%">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														=&nbsp; </font>
														<font face="Arial" style="font-size: 13pt" color="#990000">
														x/y</font><font face="Arial" style="font-size: 13pt" color="#333333">
														(y not equal to 0)</font></td>
													</tr>
												</table>
												</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Note that the following 
											relationship will always true 
											for any angle, based 
											the <a href="trigo-pythagorean.php">Pythagorean Theorem</a>:</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<font face="Arial" style="font-size: 13pt">
												<div align="center">
													<table border="0" width="454" cellspacing="0" cellpadding="0">
														<tr>
															<td>
											<table border="0" width="434" cellspacing="0" cellpadding="0" id="table110" style="margin-left: 0" align="center">
												<tr>
													<td>
													<p align="center">
													<img border="0" src="images/postulates/theorem-note-top.jpg" width="434" height="44"></td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
											<font face="Arial" style="font-size: 13pt">
												<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 18pt" color="#0000FF">
											sin<sup>2</sup>&#952;</font><font face="Arial" style="font-size: 18pt" color="#990000"> </font>
											<font face="Arial" style="font-size: 18pt">
											+</font><font face="Arial" style="font-size: 18pt" color="#990000"> </font>
											<font face="Arial" style="font-size: 18pt" color="#0000FF">
											cos<sup>2</sup>&#952;</font><font face="Arial" style="font-size: 18pt" color="#990000"> </font>
											<font face="Arial" style="font-size: 18pt">
											= </font>
											<font face="Arial" style="font-size: 18pt; font-weight:700" color="#990000">
											1</font></p>
													</td>
												</tr>
												<tr>
													<td background="images/postulates/theorem-note-mid.jpg">
<p align="center">
<img border="0" src="images/postulates/theorem-note-bottom.jpg" width="434" height="44"></td>
												</tr>
												</table>
															</td>
														</tr>
													</table>
												</div>
												</font>
												<font face="Arial" style="font-size: 13pt">
												<p align="center" style="margin-top: 0; margin-bottom: 0">&nbsp;&nbsp;&nbsp;
												</p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font color="#333333">See also:
											</font>
											<a href="trigo-func-common-angles.php">
											Circular Functions of Common Angles</a></p>
											<font face="Arial" style="font-size: 13pt" color="#990000">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; ">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin:0 80px; " align="center">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											<a href="tutorials-trigo.php">Back to 
											Trigonometry Tutorials</a></font></p>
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
											</font></font></a></font></font>
											</font></font></font></p>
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