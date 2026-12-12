<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>What is matter? - Tutorials - SciencePluz.com</title>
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
				<a href="../modules/science-menu.php">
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
		<table border="0" width="900" cellspacing="0" cellpadding="0" id="table7">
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
								<td  valign="top" background="../../images/lessons-gen-content.jpg">
								<div align="center">
<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
								<span style="font-weight: 700">
								<font face="Arial" color="#990000" style="font-size: 20pt">What is 
								Matter?</font></span><br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															All objects 
															are made 
															up of matter.&nbsp;&nbsp;Objects 
															take up space. They 
															also have weight.&nbsp; 
															If something takes 
															up space and has 
															weight, it is 
															matter.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Anything that you 
															can touch or squeeze 
															is matter.&nbsp; 
															Anything that can 
															fill up empty space 
															is matter.&nbsp; We 
															can't see air, but 
															it can fill up a 
															balloon. Air is 
															matter.&nbsp;
															</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 12pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 12pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Properties of
											Matter</font></span><br/><br/>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Matter has 
															properties that we 
															can sense. Size, 
															color, shape, smell, 
															and taste are 
															examples of 
															properties of matter.&nbsp;&nbsp;</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Different objects 
															are made up of 
															different kinds of 
															matter. This is why 
															different objects 
															have different 
															properties. But 
															different objects 
															can have similar 
															properties too.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															We can group objects 
															based on their 
															similar properties.&nbsp; 
															For example, we can 
															group objects with 
															the same color, 
															size, or shape.
															</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="center">
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 0; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#800080">
														Examples of Objects 
														Grouped by COLOR</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/blue-objects.jpg" width="231" height="220"></td>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/green-objects.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/orange-objects.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/purple-objects.jpg" width="217" height="208"></td>
													</tr>
													</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											</div>
											<div align="center">
											<div align="center">
												<table border="0" width="72%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#990000">
														Examples of Objects 
														Grouped by Shape</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/circles.jpg"></td>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/squares.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/triangles.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/rectangles.jpg" width="181" height="215"></td>
													</tr>
													</table>
											</div>
											<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">Look at the objects around you.&nbsp; 
											Which of them have similar colors? 
											Which of them have similar shapes?&nbsp; 
											Can you find a way to group them 
											based on their sizes?</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											You can also group objects by the 
											kind of material that they are made 
											of.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="center">
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#800080">
														Objects that are MADE OF 
														WOOD</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/wood-toys.jpg" width="222" height="216"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/wood-stool.jpg" width="195" height="231"></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/wood-birdhouse.jpg" width="193" height="236"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/wood-bowl.jpg"></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														&nbsp;</td>
														<td align="center">
														&nbsp;</td>
													</tr>
													</table>
											</div>
											</div>
											<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											</div>
											<div align="center">
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#990000">
														Objects that are MADE OF 
														METAL</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/metal-coins.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/metal-keys.jpg" width="216" height="220"></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/metal-cans.jpg" width="235" height="219"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/metal-pan.jpg" width="227" height="218"></td>
													</tr>
													</table>
											</div>
											<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											</div>
											<div align="center">
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#800080">
														Objects that are MADE OF 
														PLASTIC</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/plastic-toys.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/plastic-pail.jpg" width="172" height="240"></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/plastic-chair.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/plastic-bags.jpg" width="240" height="217"></td>
													</tr>
													</table>
											</div>
											</div>
											</div>
											<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											</div>
											<div align="center">
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#800080">
														Objects that are MADE OF 
														CLOTH</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/towels.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/shirt.jpg" width="194" height="241"></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/curtains.jpg" width="178" height="239"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/other-pics/apron.jpg"></td>
													</tr>
													</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">Look at the objects around you.&nbsp; 
											Can you tell what they are made of?</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt"><a href="home-tutorials.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											</div>
								</div>
								</td>
							</tr>
							<tr>
								<td valign="bottom" >
								<img border="0" src="../../images/lessons-gen-bottom.jpg" width="900" ></td>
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
        	<a href="../modules/science-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>