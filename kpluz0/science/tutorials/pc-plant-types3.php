<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Types of Plants - Tutorials - SciencePluz.com</title>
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
								<font face="Arial" color="#990000" style="font-size: 20pt">Different
								Types of Plants</font></span><br/><br/>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											There are several ways of 
											classifying plants. 
											One way is to classify them based on 
											their general structure.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											tree</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is defined as a woody perennial 
											plant that typically has a single 
											main stem called the 'trunk'.&nbsp; 
											The trunk grows to a significant 
											height and supports numerous 
											branches at some distance from the 
											ground. Trees can have very long 
											lifespans, with some specimens 
											living for several thousands of 
											years.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Examples of
								Trees</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/elm.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/mango2.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/cherry.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/apple.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/orange.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/acacia.jpg"></td>
													</tr>
													</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											shrub </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											is a woody plant that is much 
											smaller than a tree, typically never 
											reaching a height of 6 meters. It 
											lacks a primary stem or trunk and 
											instead has many permanent stems 
											arising from or branching near the 
											ground.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Shrubs are intermediate in size and 
											form between trees and herbs.&nbsp; 
											The term 'bush' is often used to 
											refer to a small, low shrub that is 
											less than 2 meters tall.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Examples of</font></span><p style="margin-top: 0px; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Shrubs</font></span><br/><br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/rose2.jpg" width="257" height="234"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/broom.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/jasmine.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/lilac.jpg" width="244" height="247"></td>
													</tr>
													</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											herb</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a flowering plant whose stem does 
											not produce persistent woody tissue. 
											Usually not growing several feet off 
											the ground, herbs are generally 
											smaller in size than shrubs. Herbs 
											have been extensively cultivated by 
											humans for their culinary, 
											medicinal, and cosmetic value.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Examples of Herbs</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/garlic.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/mint.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/basil.jpg" width="236" height="224"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/onion.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/oregano.jpg" width="197" height="279"></td>
														<td align="center">
														<img border="0" src="images/plants/cauliflower.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/cabbage.jpg" width="248" height="250"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/thyme.jpg"></td>
													</tr>
													</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A plant with weak stems that are not 
											capable of 
											supporting its growth is a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											vine</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											Vines can not stay upright, so they 
											need to climb sticks and walls or 
											crawl on the ground in order to 
											grow and propagate.&nbsp; Vines that climb 
											for support 
											are called 'climbers' while vines 
											that crawl on the ground are called 
											'creepers'.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Most vines exhibit adaptations that 
											enable them to anchor themselves 
											onto a solid surface for support. 
											For example, many vines grow </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											tendrils</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which are curled structures that can 
											twirl around objects. Some vines 
											also develop thorns on their ventral 
											side, which allow them to cling onto 
											rocks and other objects with uneven 
											textures.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Examples of Vines</font></span><br/><br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/pumpkin.jpg" width="259" height="233"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/string-beans.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/ampalaya.jpg" width="192" height="286"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/cucumber.jpg"></td>
													</tr>
													</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Aquatic plants</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are plants that grow partly or 
											wholly in water, whether rooted in 
											the mud or floating freely on the 
											water's surface. They are also 
											referred to as 'hydrophytes'. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Aquatic plants have special 
											adaptations for living in water 
											habitats. For example, their stems 
											are very supple and bend easily with 
											flowing water. Many aquatic plants 
											also have leaves with a thick waxy 
											coating to prevent the accumulation 
											of water. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Examples of</font></span><p style="margin-top: 0px; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Aquatic Plants</font></span><br/><br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/water-hyacinth.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/water-lily.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/cabomba.jpg" width="251" height="231"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/water-lotus.jpg" width="249" height="235"></td>
													</tr>
													</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
															Flowering and 
															Non-flowering Plants</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Another way to 
															classify plants is 
															whether they are 
															flowering or 
															non-flowering.&nbsp;
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Flowering plants</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															as their name 
															implies, are 
															plants that bear 
															flowers.&nbsp; 
															Flowering plants 
															have a special name 
															- they are called
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'angiosperms'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Examples of</font></span><p style="margin-top: 0px; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Flowering Plants</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/okra.jpg"></td>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/tulip.jpg" width="181" height="258"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/rose.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/cucumber.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/cherry.jpg"></td>
														<td align="center">
														<img border="0" src="images/plants/gumamela.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/ampalaya.jpg" width="192" height="286"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/sampaguita.jpg"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/daisy.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/strawberry.jpg"></td>
													</tr>
													</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Non-flowering plants</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															are those that, 
															well, don't bear 
															flowers.&nbsp; 
															Non-flowering plants 
															that produce seeds 
															are called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'gymnosperms'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
															Unlike the seeds of 
															angiosperms, the 
															seeds of gymnosperms 
															are not enclosed in 
															an ovary.&nbsp; 
															Conifers, cycads, 
															and ginkgo trees 
															are examples of 
															gymnosperms.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<div align="left">
												<table border="0" width="376" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/seeds1.jpg" width="367" height="152"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font color="#444444" face="Arial">
														<span style="font-size: 11pt">
														Seeds of gymnosperms 
														such as conifers (left) 
														are not enclosed in an 
														ovary (or fruit) like 
														seeds of angiosperms 
														such as the papaya 
														(right).</span></font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Not all 
															non-flowering plants 
															are gymnosperms.&nbsp; 
															Some plants don't 
															have flowers and 
															also don't have 
															seeds, so they are 
															not gymnosperms.&nbsp; 
															Ferns and mosses are 
															examples of such 
															plants.</font><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Examples of Non-</font></span><p style="margin-top: 0px; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Flowering Plants</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/fern.jpg" width="242" height="227"></td>
														<td align="center" width="50%">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/conifer.jpg" width="189" height="271"></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/cycad.jpg"></td>
														<td align="center">
														<p style="margin: 20px 5px">
														<img border="0" src="images/plants/moss.jpg" width="249" height="228"></td>
													</tr>
													</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Flowering plants or 
															angiosperms may be 
															further classified 
															into either a 
															monocot or a dicot.&nbsp; 
															A </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															monocot</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is a plant whose 
															seeds have only one
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															cotyledon</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															or seed leaf. A
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															dicot</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is a plant whose 
															seeds have two
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															cotyledons</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															or seed leaves.</font><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; 
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
															Vascular and 
															Non-Vascular Plants</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Plants may also be 
															classified as either 
															vascular or 
															non-vascular. </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Vascular plants</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															are those that have 
															tissues that, just 
															like small tubes, 
															can carry water, 
															minerals, and food 
															through them.&nbsp; 
															Such tissues are 
															called vascular 
															tissues.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															&nbsp;<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Vascular tissues 
															that carry water and 
															minerals from the 
															roots are called
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															xylem</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															while vascular 
															tissues that carry 
															food from the&nbsp; 
															leaves are called
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															phloem</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Non-vascular plants
															</font>
															<font face="Arial" style="font-size: 13pt" color="#333333">
															are those that don't 
															have xylem and 
															phloem.</font><p style="margin-top: 0; margin-bottom: 0" align="center">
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