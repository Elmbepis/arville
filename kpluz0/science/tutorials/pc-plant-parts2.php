<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Parts of a Plant - Tutorials - SciencePluz.com</title>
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
body{behavior:url("/w/static-1.23wmf8/skins/vector/csshover.min.htc")}-->
</style>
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
								<font face="Arial" color="#990000" style="font-size: 20pt">Parts of a Plant</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											<img border="0" src="images/levelr.jpg" width="144" height="105"></font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The basic parts of a plant are the 
											roots, stem, and leaves.&nbsp; Most 
											plants also have flowers. These 
											parts are all shown in the picture 
											below. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;
											</font>
											</p>
											<p style="margin: 0 100px">
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/plant-parts.jpg"></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											roots</font><font face="Arial" style="font-size: 13pt" color="#333333">
											hold the plant firmly in its place 
											on the ground.&nbsp; The roots are 
											also used for getting water and 
											nutrients from the soil.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											stem</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											supports the body parts of the plant 
											above the ground.&nbsp; It also 
											carries water and nutrients to 
											different parts of the plant.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											leaves</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are used for making food for the 
											plant through a process called 
											'photosynthesis'.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											flowers</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											produce the seeds from which new 
											plants can grow.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											<img border="0" src="images/levelup2.jpg" width="144" height="105"></font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Plant parts perform 
															different tasks for 
															the plant.<br>
&nbsp;&nbsp; <br>
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Roots</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															have four major 
															functions:&nbsp; 1) 
															to </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															absorb</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															water and nutrients 
															from the soil, 2) to
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															anchor</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															the plant to the 
															ground, 3) to </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															store</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															food and nutrients 
															for future use, and 
															4) for vegetative
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															reproduction</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															in some plants.
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Stems</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															also have four major 
															functions: 1) to
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															support</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															and </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															elevate</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															the leaves, flowers, 
															and fruits of the 
															plant, 2)&nbsp; to
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															transport</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															water and nutrients 
															from the roots and 
															the food produced in 
															the leaves to the 
															other parts of the 
															plant, 3) to </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															store</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															nutrients for future 
															use of the plant, 
															and 4) to </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															generate</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															new living tissues 
															using 
															undifferentiated 
															cells called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'meristems'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt">&nbsp;
															</font>
															<font face="Arial" style="font-size: 13pt" color="#333333">
															<br>
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Leaves</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															have five major 
															functions: 1) to 
															manufacture </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															food</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															for the plant 
															through 
															photosynthesis, 2) 
															to exchange </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															gases</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															through their 
															stomata, 3) to
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															evaporate</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															water through a 
															process called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080"> 
															'transpiration'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															4) to </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															store</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															food and water for 
															future use, and 5) 
															for vegetative
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															reproduction</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															in some plants. 
															</font>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="left">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="52%" cellspacing="0" cellpadding="0" style="text-align: left; margin-left: 80; margin-top:5; margin-bottom:5">
													<tr>
														<td>
														<p align="left">
														<img border="0" src="images/leaves1.jpg" width="555" height="140"></td>
													</tr>
													<tr>
														<td>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Leaves come in many 
														different shapes and 
														forms.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="left">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Flowers</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															have three major 
															functions: 1) to 
															provide the platform 
															in which </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															sexual reproduction</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															can take place, 2) 
															to attract 
															pollinators so that
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															pollination</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															can occur, and 3) to 
															provide the platform 
															for ovules to 
															develop into </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															seeds</font><font face="Arial" style="font-size: 13pt" color="#333333">.<br>
															<br>
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Fruits</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															serve as the carrier 
															of the seeds. Fruits 
															have two major 
															functions: 1) to
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															protect</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															the seeds from the 
															environment, and 2) 
															to facilitate the
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															dispersal</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															of the seeds.<br>
&nbsp; <br>
															A </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															seed</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is a small plant 
															embryo inside a seed 
															coat with a food 
															reservoir known as 
															'endosperm' for the 
															development of the 
															embryo.&nbsp; Seeds 
															have the following 
															functions: 1)&nbsp; 
															to </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															protect</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															and </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															nourish</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															the plant embryo, 2) 
															to facilitate the 
															movement of the 
															embryo for </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															dispersal</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															and 3) to </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															control</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															the development of 
															the embryo until it 
															is in the best 
															environmental 
															conditions for 
															growth.</font><p style="margin-top: 0; margin-bottom: 0" align="center">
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