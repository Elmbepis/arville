<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Laboratory Equipment - Tutorials - SciencePluz.com</title>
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
											<div align="center">
<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
								<span style="font-weight: 700">
								<font face="Arial" color="#990000" style="font-size: 20pt">
								Laboratory Equipment</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#0000CC">
											Laboratory
											Containers</font></span></p>&nbsp;<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<div align="center">
												<table border="0" width="600" cellspacing="0" cellpadding="0" style="margin-left: 0px; margin-right: 0px">
													<tr>
														<td style="border: 0px solid #CCCCCC; ">
														<table border="0" width="100%" cellspacing="0" cellpadding="0">
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/test-tube.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Test Tube</font></b><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A test tube is a 
																long, thin 
																container with 
																an opening at 
																the top and a 
																U-shaped bottom. 
																It is often used 
																in handling 
																small amounts or 
																samples of 
																liquids.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/beaker.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 13pt">
																<b>Beaker</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 12pt" color="#333333">
																A beaker is a 
																glass or plastic 
																container 
																for stirring, 
																mixing, and 
																heating liquids. 
																Beakers are 
																usually 
																cylindrical in 
																shape with a 
																flat bottom. 
																Most also have a 
																small spout to 
																aid pouring.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/petri-dish.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 13pt">
																<b>Petri Dish</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 12pt" color="#333333">
																A Petri dish is a 
																shallow glass or plastic 
																dish with a 
																loose cover. It 
																is often used by 
																biologists to 
																culture 
																microorganisms 
																such as 
																bacteria.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/erlenmeyer-flask.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 13pt">
																<b>Erlenmeyer 
																Flask</b></span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																An Erlenmeyer 
																flask or conical 
																flask is a type 
																of laboratory 
																flask with a flat, 
																broad 
																bottom, a 
																conical body, 
																and a 
																cylindrical 
																neck. It is 
																used for 
																storing, 
																heating, mixing, 
																or even 
																measuring 
																liquids.<br>
																</font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/florence-flask.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Florence Flask</font></b><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A Florence flask 
																or boiling flask 
																is a type of 
																laboratory 
																glassware which 
																has a round body 
																with a flat 
																bottom and a 
																single long 
																neck. It 
																is designed to 
																boil liquids.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/volumetric-flask.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Volumetric Flask</font></b><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A volumetric 
																flask is a piece 
																of laboratory 
																glassware that's 
																calibrated to 
																contain a 
																precise volume 
																at a certain 
																temperature. 
																Volumetric 
																flasks are used 
																for precise 
																preparation of 
																solutions.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/filter-flask.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Filtering Flask</font></b></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A filtering 
																flask is a 
																thick-walled 
																Erlenmeyer flask 
																with a short 
																glass tube and 
																hose barb 
																protruding from 
																its neck. The 
																short tube and 
																hose barb are 
																used to connect 
																the flask to a 
																source of vacuum 
																with a hose. <br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/graduated-cylinder.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 13pt">
																<b>Graduated 
																Cylinder</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A graduated 
																cylinder, also 
																known as a 
																measuring 
																cylinder or 
																mixing cylinder, 
																is a piece of 
																laboratory 
																glassware used 
																to measure the 
																volume of a 
																liquid. <br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/crucible.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 13pt">
																<b>Crucible</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A crucible is a 
																container that 
																can withstand 
																very high 
																temperatures. It 
																is used for 
																metal and glass 
																production. <br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 25px; margin-bottom: 25px">
																<img border="0" src="images/evap-dish.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 13pt">
																<b>Evaporating 
																Dish</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																An evaporating 
																dish is a 
																shallow, usually 
																lipped vessel 
																used for the 
																evaporation of 
																liquids.<br>
&nbsp; </font></td>
															</tr>
															</table>
														</td>
													</tr>
													<tr>
														<td style="border: 0px solid #CCCCCC; ">
														&nbsp;</td>
													</tr>
													</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#0000CC">
											Laboratory
											Accessories</font></span></p>
													<br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<div align="center">
												<table border="0" width="600" cellspacing="0" cellpadding="0" style="margin-left: 0px; margin-right: 0px">
													<tr>
														<td style="border: 0px solid #CCCCCC; ">
														<table border="0" width="100%" cellspacing="0" cellpadding="0">
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/dropper.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 13pt">
																<b>Dropper</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A dropper is a 
																glass tube with 
																a hollow rubber 
																bulb at one end 
																and a small 
																opening at the 
																other. It is 
																used for 
																dropping liquids.<br>
&nbsp;&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/funnel.jpg" width="150" height="165"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Funnel</font></b></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 12pt" color="#333333">
																A funnel is a 
																pipe with a 
																wide mouth 
																and a narrow 
																stem. It is used 
																to place 
																liquids or grains into 
																containers with 
																a small opening. 
																Without a 
																funnel, spillage 
																would occur.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/mortar-pestle.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Mortar and 
																Pestle</font></b></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 12pt" color="#333333">
																A mortar and 
																pestle set is 
																used to grind 
																and mix 
																substances, 
																including 
																chemicals, in a 
																laboratory.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/pipette.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Pipette</font></b><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A pipette is a 
																slender tube 
																with a 
																bulb for 
																measuring or 
																moving small 
																amounts of 
																liquid. <br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/stirring-rod.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Stirring Rod</font></b><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A stirring rod 
																or stir rod is a 
																piece of 
																laboratory 
																equipment used 
																to mix chemicals 
																and liquids for 
																laboratory 
																purposes. They 
																are usually made 
																of solid glass, 
																about the 
																thickness and 
																slightly longer 
																than a drinking 
																straw, with 
																rounded ends.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/bunsen-burner.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Bunsen Burner</font></b></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A Bunsen burner 
																is a piece of 
																laboratory 
																equipment that 
																produces a 
																single open gas 
																flame. It is 
																used for 
																heating and 
																burning.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 30px; margin-bottom: 30px">
																<img border="0" src="images/clay-triangle.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Clay Triangle</font></b><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A clay triangle 
																is a piece of 
																laboratory 
																apparatus that 
																is used to 
																support 
																containers or 
																items being 
																heated by a 
																Bunsen burner.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/ring-stand.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Ring Stand</font></b></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A ring stand is 
																a metal stand 
																consisting of a 
																long upright rod 
																attached to a 
																heavy 
																rectangular base 
																that is used 
																with rings and 
																clamps for 
																supporting 
																laboratory 
																apparatus.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 40px; margin-bottom: 40px">
																<img border="0" src="images/test-tube-holder.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Test Tube Holder</font></b></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A test tube 
																holder is 
																a laboratory 
																accessory used 
																for holding a 
																test tube.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/test-tube-rack.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Test Tube Rack</font></b></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A test tube rack is 
																a piece of 
																laboratory 
																equipment that 
																is used to hold 
																many test tubes 
																at the same time 
																while keeping 
																them upright and 
																easy to observe.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/beaker-tong.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Beaker Tong</font></b></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A beaker tong is 
																a grasping 
																device 
																consisting of 
																two arms that 
																are joined at a 
																center pivot. It 
																is used for 
																holding a 
																beaker, as well 
																as other similar 
																containers.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/crucible-tong.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Crucible Tong</font></b></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A crucible tong 
																is a tool used 
																for lifting and 
																moving a hot 
																crucible or 
																container. <br>
&nbsp; </font></td>
															</tr>
															</table>
														</td>
													</tr>
													<tr>
														<td style="border: 0px solid #CCCCCC; ">
														&nbsp;</td>
													</tr>
													</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#0000CC">
											Measuring
											Equipment</font></span></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<div align="center">
												<table border="0" width="600" cellspacing="0" cellpadding="0" style="margin-left: 0px; margin-right: 0px">
													<tr>
														<td style="border: 0px solid #CCCCCC; ">
														<table border="0" width="100%" cellspacing="0" cellpadding="0">
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/thermometer.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 13pt">
																<b>Thermometer</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A thermometer is 
																an instrument 
																for measuring 
																and indicating 
																temperature. <br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 40px; margin-bottom: 40px">
																<img border="0" src="images/triple-beam-balance.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Triple Beam 
																Balance</font></b></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 12pt" color="#333333">
																A&nbsp; triple 
																beam balance is 
																a weighing 
																balance with a 
																pan on one side 
																and three 
																parallel beams 
																on the other 
																side. It is 
																used to obtain 
																precise 
																measurements of 
																masses.<br>
&nbsp; </font></td>
															</tr>
															</table>
														</td>
													</tr>
													<tr>
														<td style="border: 0px solid #CCCCCC; ">
														&nbsp;</td>
													</tr>
													</table>
											</div>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></span></h2>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#0000CC">
											Microscopy
											Equipment</font></span></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<div align="center">
												<table border="0" width="600" cellspacing="0" cellpadding="0" style="margin-left: 0px; margin-right: 0px">
													<tr>
														<td style="border: 0px solid #CCCCCC; ">
														<table border="0" width="100%" cellspacing="0" cellpadding="0">
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/microscope2.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<font face="Arial" color="#800080">
																<span style="font-size: 13pt">
																<b>Microscope</b></span></font><font face="Arial" color="#BB0000"><span style="font-size: 12pt"> 
																</span></font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																A microscope is 
																an optical 
																instrument that 
																uses a lens 
																system to 
																produce 
																magnified images 
																of small 
																objects. It can 
																magnify an 
																object several 
																hundreds or even 
																thousands of 
																times.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 40px; margin-bottom: 40px">
																<img border="0" src="images/microscope-slides.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" color="#800080" style="font-size: 12pt">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Glass Slides</font></b></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" style="font-size: 12pt" color="#333333">
																Microscopy glass 
																slides are thin 
																flat pieces of 
																glass, each 
																typically 
																measuring 75 mm 
																by 25 mm by 1 mm 
																thick, used to 
																hold objects for 
																examination 
																under a 
																microscope.<br>
&nbsp; </font></td>
															</tr>
															<tr>
																<td width="170" align="center">
																<p style="margin-top: 20px; margin-bottom: 20px">
																<img border="0" src="images/microscope-cover-slips.jpg"></td>
																<td>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">&nbsp;
																</font></b></p>
																<p style="margin: 0 15px">
																<b>
																<font face="Arial" style="font-size: 13pt" color="#800080">
																Cover Slips</font></b></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">&nbsp;
																</font></p>
																<p style="margin: 0 15px" align="justify">
																<font face="Arial" color="#333333" style="font-size: 12pt">
																Cover slips are 
																very thin flat 
																pieces of 
																transparent 
																material, 
																usually square 
																or rectangular, 
																that are placed 
																over objects on 
																a glass slide 
																being viewed 
																with a 
																microscope.<br>
																</font></td>
															</tr>
															</table>
														</td>
													</tr>
													</table>
											</div>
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