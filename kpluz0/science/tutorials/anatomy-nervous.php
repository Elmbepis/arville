<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>The Nervous System - Tutorials - SciencePluz.com</title>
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
body{behavior:url("/w/static-1.23wmf10/skins/vector/csshover.min.htc")}-->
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
								<font face="Arial" color="#990000" style="font-size: 20pt">
								The Nervous System</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											nervous system</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											consists of organs and tissues that work 
											together to control all our thought 
											processes 
											and movements.&nbsp; It is also 
											responsible for transmitting 
											messages between the different parts 
											of the body.&nbsp; It also regulates 
											the involuntary actions of the body. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The nervous system consists of two 
											smaller nervous systems: the 
											central nervous system, and the 
											peripheral nervous system.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											central nervous system</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											(CNS) consists of the brain and the 
											spinal cord.&nbsp; It is the main 
											'processing center' of the whole 
											nervous system. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											peripheral nervous system</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											(PNS) is made up of nerves that 
											branch off from the spinal cord and 
											extend to all parts of the body, 
											including the neck, chest, arms, 
											legs, skeletal muscles, and internal 
											organs.&nbsp; Its primary function 
											is to connect the central nervous 
											system to these other body parts.
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The PNS consists of the somatic 
											nervous system and the autonomic 
											nervous system.
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											somatic nervous system</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											controls the movements of voluntary 
											muscles.
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											autonomic nervous system</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											regulates involuntary actions of the 
											body, such as the beating of the 
											heart and food digestion.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											How the CNS and the P</font><span style="text-decoration: underline"><font face="Arial" style="font-size: 13pt" color="#800080">NS
											</font></span>
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Work Together</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											There are two types of nerves in the 
											peripheral nervous system: the motor 
											nerves and the sensory nerves.
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Motor nerves</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											carry messages or signals from the 
											brain to organs, muscles, and 
											glands. Thus, when the brain wants 
											to tell a muscle to move, its 
											commands will go through the motor 
											nerves to reach that muscle. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Sensory nerves</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											carry messages or signals from the 
											sense organs of the body to the 
											brain.&nbsp; Information about what 
											we see, hear, smell, taste, and feel 
											all go through sensory nerves to 
											reach the brain. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The brain sends commands to other 
											body parts by sending these to the 
											peripheral nervous system through 
											the spinal cord.&nbsp; These 
											commands are then delivered by the 
											peripheral nervous system to the 
											different parts of the body using 
											motor nerves.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Sensory information are obtained by 
											the peripheral nervous system from 
											the sense organs using sensory 
											nerves. The peripheral nervous 
											system then sends these sensory 
											information to the brain through the 
											spinal cord.&nbsp; The brain 
											processes these sensory information 
											so it can respond properly to what 
											the body is sensing around it.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								The Brain</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											brain </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											is the command and information 
											center of the human body. Made up of 
											billions of neurons, the brain 
											receives information from the rest 
											of the body, interprets the 
											information, and then guides the 
											body's response to it. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The brain has three major parts:&nbsp; 
											1) the cerebrum, 2) the cerebellum, 
											and 3) the brain stem.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Cerebrum</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											cerebrum</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the largest part of the brain, 
											constituting about 2/3 of the 
											brain's mass.&nbsp; It lies over and 
											surrounds most of the other 
											structures of the brain. Its outer 
											surface is covered by a thin layer 
											of gray tissue called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											cerebral cortex</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The cerebrum is involved in many 
											functions of the human body 
											including thinking, perceiving, 
											using and understanding language, 
											interpretation of sensory signals, 
											and even the development of 
											personality. It also works with the 
											cerebellum to control voluntary 
											muscle movements.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The cerebrum is divided into two
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											hemispheres</font><font face="Arial" style="font-size: 13pt" color="#333333">: 
											the left and right hemispheres.&nbsp; 
											Between these hemispheres is a thick 
											band of nerve fibers called the
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											corpus callosum</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt">&nbsp;
															</font>
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<div align="left">
												<table border="0" width="223" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/brain-hemispheres.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														The cerebrum is divided 
														into the right and left 
														hemispheres.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Each hemisphere of the cerebrum has four lobes, 
											each of which handles a certain set 
											of functions: </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1) the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											frontal lobe</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is involved in reasoning, 
											planning, speech, movement, 
											emotions, and problem-solving,</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2) the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											parietal lobe</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is involved in touch and 
											visual perception, as well as the 
											integration of various sensory 
											signals into a single concept,&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3) the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											temporal lobe</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is concerned with memory, 
											speech, emotional response, and 
											hearing, </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											and 4) the 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											occipital lobe</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is primarily concerned with 
											visual processing.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<img border="0" src="images/brain-lobes.jpg"></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Cerebellum</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											cerebellum</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the region of the brain that 
											deals primarily with motor control.&nbsp; 
											It is located under the cerebrum and 
											behind the pons, a part of the brain 
											stem.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Although it does not initiate the 
											body movements, it plays an 
											important role in the coordination 
											of the movements, as well as their 
											precision and timing.&nbsp; The 
											cerebellum receives inputs from 
											other parts of the brain and the 
											spinal cord, and integrates all of 
											these inputs into a response that 
											leads to the required motor 
											activity.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											The Brain Stem</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											brain stem</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the part of the brain that 
											connects the cerebrum to the spinal 
											cord.&nbsp; It contains the 
											following parts: the midbrain, 
											medulla oblongata, and the pons.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The brain stem has cranial nerves 
											that relay sensory and motor signals 
											between the brain and the face and 
											neck.&nbsp; It also has the nerve 
											connections through which all motor 
											and sensory signals between the 
											brain and the rest of the body pass. 
											The brainstem also controls 
											autonomic functions of the 
											peripheral nervous system, such as 
											the regulation of cardiac and 
											respiratory activities.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											
													<p style="margin-top: 0; margin-bottom: 0" align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 16pt" color="#990000">The Spinal Cord</font></span><p style="margin-top: 0px; margin-bottom: 0" align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 16pt" color="#990000">and Neurons</font></span><br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											The Spinal Cord</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											spinal cord</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a long tubular bundle of nerves 
											that is connected to the medulla 
											oblongata of the brain.&nbsp; Its 
											primary function is to transmit 
											neural signals between the brain and 
											the rest of the body. The central 
											nervous system consists of the brain 
											and the spinal cord.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The spinal cord is enclosed and 
											protected by the spine or </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											vertebral column</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which consists of individual bones 
											called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											vertebrae</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											However, the spinal cord is shorter 
											than the spine, so it does not 
											extend all the way to the end of the 
											column.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Aside from serving as the main 
											conduit for motor and sensory 
											signals between the brain and the 
											rest of the body, the spinal cord is 
											also responsible for coordinating 
											certain reflexes.&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<span style="text-decoration: underline">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Neurons</font></span></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Neurons</font><font face="Arial" style="font-size: 13pt" color="#333333">
											are cells that serve as the basic 
											working units of the&nbsp; nervous 
											system.&nbsp; They are scattered all 
											over the body, passing messages to 
											one another. The human brain alone 
											has about 100 billion neurons. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A typical neuron consists of a cell 
											body, called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											soma</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											an axon, and 
											several dendrites. The nucleus of 
											the neuron is in the soma.
											Neurons communicate with each other 
											using axons and dendrites.&nbsp; 
											Neurons transmit signals to other 
											neurons using their axons, and 
											receive signals from other neurons 
											using their dendrites.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											axon</font><font face="Arial" style="font-size: 13pt" color="#333333">
											of a neuron is a very long, slender 
											part that: 1) receives and conducts 
											electrical impulses away from the 
											soma, 2) converts these electrical 
											impulses into electrochemical 
											signals called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											neurotransmitters</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											and 3) releases these 
											neurotransmitters so that other 
											neurons may receive them.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The neurotransmitters are released 
											by small structures called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											synapses</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which are at the ends of the axon's 
											branches.&nbsp; The 
											neurotransmitters travel across a 
											small gap before reaching the 
											dendrites of the target neurons.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											dendrites</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											of a&nbsp; neuron are thin 
											structures that also have numerous 
											branches. Their branches receive 
											neurotransmitters from axons of 
											other neurons using special 
											receptors. They then convert these 
											chemical signals into electrical 
											impulses and pass these impulses to 
											the soma of their neuron.&nbsp; The 
											soma passes these impulses to the 
											axon, which transmits these impulses 
											to the next neuron.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											
													<p style="margin-top: 0; margin-bottom: 0" align="center">
													<span style="font-weight: 700">
													<font face="Arial" style="font-size: 16pt" color="#990000">The Sensory 
													System</font></span><font face="Arial" style="font-size: 16pt"><br/>
													</font>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">The 
											sensory system is the part of the 
											nervous system that handles how we 
											sense and perceive the world around 
											us.&nbsp; It includes all organs 
											responsible for our five basic 
											senses: sight, hearing, taste, 
											smell, and touch.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<u>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Eyes</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The sensory organ for the sense of 
											sight is the eye. To 
											see an object, light must bounce off 
											that object and enter our eyes.&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Each of our eyes has an </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											iris</font><font face="Arial" style="font-size: 13pt" color="#333333">, the colored part of the eye.&nbsp; 
											At the center of the iris is the 
											pupil, which is the hole where light enters the 
											eye.&nbsp; Light entering the pupil hits the 
											lens of the eye, which then focuses the 
											light on the retina.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="344" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/eye1.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Light enters our eyes 
														through the pupil.&nbsp; 
														The pupil is at the 
														center of the iris. </font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											retina</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is at the back of the eye and 
											is very sensitive to light.&nbsp; It 
											uses millions of light-sensitive cells called 'rods' 
											and 'cones' to gather the light 
											coming from the lens. Rod cells can 
											function with less light than cone 
											cells, so rods are responsible for 
											our vision when it is dark. Since 
											they contrast brightness and 
											darkness better, they also let us 
											perceive the shapes of objects. 
											Cones, on the other hand, work 
											better in bright light and are 
											responsible for our perception of 
											colors.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<img border="0" src="images/eye-parts.jpg" width="525" height="431"><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The rods and cones send 
											messages to the brain that describe 
											to it the light that each of them is 
											receiving.&nbsp; These messages are 
											carried to the brain by the optic 
											nerve.&nbsp; The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											optic nerve</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is just like a telephone wire that 
											carries the messages of the retina's 
											rods and cones to the brain.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When the brain gets the messages 
											from the retina, it uses them to 
											form the whole 'picture' of what the 
											eyes see.&nbsp; That is how we know 
											what we see in front of us.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="344" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/how-we-see.jpg" style="border: 1px solid #CCCCCC"></td>
													</tr>
													</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; text-decoration:underline" color="#800080">
											Ears</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Our auditory organ, or sensory organ 
											for the sense of hearing, is the 
											ear.&nbsp;&nbsp; Aside from letting 
											us hear, our ears also play a 
											central role in giving us a sense of 
											balance and keeping us steady. 
											Without our ears, we would have a 
											hard time keeping ourselves in an 
											upright, stable position.&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The ear has three main parts: the 
											outer ear, the middle ear, and the 
											inner ear. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											outer ear</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the part of the ear outside the 
											head.&nbsp; Also called the 
											'auricle' or the 'pinna', the 
											job of the outer ear is to collect 
											sounds.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<div align="left">
												<table border="0" width="416" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/sound1.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt; font-weight: 700" color="#990000">
														How a Sound is Heard.</font><font face="Arial" style="font-size: 11pt; font-weight: 700" color="#800080">
														</font>
														<font face="Arial" style="font-size: 11pt" color="#444444">
														The source of the sound 
														produces sound waves, 
														which travel through the 
														air until they reach a 
														person's ear.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">When a sound enters the outer 
											ear, it goes into a tunnel called 
											the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'ear canal'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											The ear canal is still a part of the 
											outer ear. It produces the ear wax, 
											which keeps dirt away and helps 
											fight ear infections.&nbsp; The 
											sound travels through the ear canal 
											until it reaches the middle ear.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											&nbsp;</p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											outer ear</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the part of the ear outside the 
											head. The job of the outer ear is to 
											collect sounds.
											When a sound enters the outer 
											ear, it goes into a tunnel called 
											the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'ear canal'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											The sound travels through the ear 
											canal until it reaches the middle 
											ear.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Inside the middle ear is a thin 
											piece of skin called the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'eardrum'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											When the sound hits the ear drum, 
											the ear drum vibrates. Vibrating 
											means moving back and forth very 
											fast. Remember, sound is made up of 
											vibrations in the air, so it can 
											also make other things vibrate.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The vibrating eardrum passes the 
											sound to three very tiny bones (also 
											called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'ossicles'</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											in the middle ear.&nbsp; These three 
											ossicles of the middle ear are 
											called the 'hammer' (or 'malleus'), 
											'anvil' (or 'incus'), and 'stirrup' 
											(or 'stapes').&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											As the eardrum vibrates, it also 
											makes the hammer vibrate, since they 
											are joined together.&nbsp;&nbsp; The 
											vibrating hammer then passes the 
											vibrations to the incus, which 
											passes the vibrations to the 
											stirrup.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The stirrup is connected to the
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											oval window</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											of the inner ear.&nbsp; The 
											vibrations of the stirrup also make 
											the oval window vibrate.&nbsp; The 
											oval window passes the vibrations to 
											the cochlea.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											&nbsp;</p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The cochlea is a small, curled tube 
											in the inner ear that looks like a 
											snail shell. It is filled with 
											liquid, which moves like a wave when 
											the ossicles vibrate. The cochlea 
											also has </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'hair cells'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which are cells that are covered by 
											very tiny hairs called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'stereovilli'</font><font face="Arial" style="font-size: 13pt" color="#333333">.
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When the cochlea receives vibrations 
											from the oval window, the 
											stereovilli move and turn the 
											vibrations into nerve signals that 
											can be sent to the brain.&nbsp; 
											These signals are carried to the 
											brain by the</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											auditory nerve</font><font face="Arial" style="font-size: 13pt" color="#333333">.
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<img border="0" src="images/ear-parts.jpg"><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When the brain gets the signals 
											from the inner ear, it uses them to 
											form a 'sound' inside our head, 
											which is the sound that the 
											ears hear. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<u>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Nose</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Our olfactory organ, or sensory 
											organ for the sense of smell, is the 
											nose.&nbsp; 
											In order to smell something, molecules 
											from that thing must first get in 
											the air and reach our nose. For 
											example, we smell perfume because it 
											gives off molecules that easily 
											float up in the air.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The nose has two holes, called 
											nostrils, through which air enters.&nbsp; 
											The air then passes through the 
											nasal passages to reach a space 
											behind your nose called the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'nasal cavity'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp; <br>
											Found on the roof of the nasal 
											cavity is the olfactory epithelium.&nbsp; 
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											olfactory epithelium</font><font face="Arial" style="font-size: 13pt" color="#333333">
											contains millions of very small 
											nerve cells (neurons) that are very 
											sensitive to odors.&nbsp; These 
											nerve cells are called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'odor receptors'</font><font face="Arial" style="font-size: 13pt" color="#333333">.<br>
&nbsp;&nbsp; <br>
											There are hundreds of different 
											types of odor receptors. Each type 
											of odor receptor can only sense 
											certain molecules in the air.&nbsp; 
											This means that an odor will not be 
											sensed by all odor receptors, but 
											only by a certain combination of 
											types of odor receptors. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Every time a group of odor receptors 
											senses a molecule, it sends signals 
											to a part of the brain called the
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'olfactory bulb'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											These signals are carried to the 
											olfactory bulb by the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											olfactory nerve fibers</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											The olfactory bulb then sends all 
											these signals to the other parts of 
											the brain.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The brain is able to identify the 
											odor based on which types of odor 
											receptors were able to sense it.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> &nbsp; <br>
											</font>
											<font face="Arial" style="font-size: 13pt; text-decoration:underline" color="#800080">
											Tongue</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Our sensory organ for the sense of 
											taste is the tongue</font><font face="Arial" style="font-size: 13pt; " color="#333333">.&nbsp; 
											Our tongue has the ability to taste 
											food (and other things) because it 
											has&nbsp;</font><font face="Arial" style="font-size: 13pt" color="#333333">3,000 to 10,000 taste buds spread 
											all over it.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Each </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											taste bud</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											contains cells called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'taste receptors'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											The different types of taste 
											receptors in the taste bud detect 
											the five known tastes: salty, sour, 
											bitter, sweet, and umami.&nbsp; All 
											parts of the tongue can detect each 
											of these tastes, so the myth that 
											tastes are assigned to different 
											areas of the tongue is not true.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When we eat, some of the food 
											dissolved by our saliva comes into 
											contact with the taste receptors. 
											The taste receptors then send 
											signals to the brain that tell it 
											which tastes are present in the 
											food.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											These taste signals are carried from 
											the taste receptors to the brain by 
											certain cranial nerves. </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Cranial nerves </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											are nerves that are attached to the 
											brain.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The brain uses the signals that it 
											gets from the taste receptors to 
											form a perception of what the food 
											as a whole tastes like.<br>
&nbsp;&nbsp;&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<u>
											<font face="Arial" style="font-size: 13pt; " color="#800080">Skin</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> 
											The skin, which is the largest organ 
											of the body, is the sensory organ 
											for the sense of touch.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											It also covers and protects our 
											internal organs. </font>
											<font face="Arial" style="font-size: 13pt; " color="#333333"> 
											The skin is covered with hair and 
											has tiny holes called </font>
											<font face="Arial" style="font-size: 13pt; " color="#800080"> 
											pores</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											from which our sweat comes out</font><font face="Arial" style="font-size: 13pt; " color="#333333">. &nbsp;Sweating helps the body 
											cool down itself and also removes 
											certain wastes from 
											the body.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="362" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/skin3.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														The skin is also an 
														excretory organ because 
														it has sweat glands 
														through which sweat is 
														expelled.&nbsp; </font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The outer layer of the skin, called 
											the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'epidermis'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											has several types of touch 
											receptors. </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Touch receptors</font><font face="Arial" style="font-size: 13pt" color="#333333">
											are cells that can detect 'touch' 
											sensations such as pressure, pain, 
											heat, cold, and vibrations. 
											Different types of touch receptors 
											detect different types of 
											sensations.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Touch receptors that detect a 
											sensation send electrical signals to 
											nearby sensory neurons.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Sensory neurons</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are nerve cells that pass signals 
											from the sense organs to other 
											sensory neurons until the signals 
											reach their destination. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Signals from the touch receptors are 
											passed from one neuron to another 
											until they reach the spinal cord.&nbsp; 
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											spinal cord</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											then sends these touch receptor 
											signals to the brain.&nbsp; The 
											brain uses these signals to 
											determine what the skin is touching or 
											experiencing.</font></p>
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
							
							<?php
							/*
							FUN FACTS ABOUT BONES FOR KIDS
The smallest bone are in the ear.
Although your bones stop growing when you are around 20, they do constantly rebuild new bone cells. 
The spine is made up of 33 bones.
Red bone marrow can produce around 5 billion red blood cells each day.
You have over 230 moveable and semi-movable joints in your body.
You have 14 bones in your face.
The smallest bone in your body is the stirrup bone in the ear, which measures 1/10 of an inch.
The longest bone in your body is the femur (thigh bone), which is about 1/4 of your height.

							*/
							?>
							
							
							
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