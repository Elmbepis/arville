<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Stars - Tutorials - SciencePluz.com</title>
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
											<p style="margin-top: 0; margin-bottom: 0">
											<span style="font-weight: 700">
											<font face="Arial" color="#990000" style="font-size: 20pt">								
											Stars</font></span> </p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											star</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a massive, luminous sphere of 
											plasma held together by its own
											gravity.&nbsp;&nbsp; Stars are very 
											familiar to people, being visible 
											from Earth at night as twinkling 
											points of light.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: -5px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Parts of a Star</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The major parts of a typical star 
											are the:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											core</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is the star's innermost, 
											densest, and hottest part,</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											radiative zone</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is the region surrounding the 
											core where energy is transported by 
											radiation,</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											convection zone</font><font face="Arial" style="font-size: 13pt" color="#333333">,&nbsp; 
											which is the layer surrounding the 
											radiative zone, and the region where 
											energy is transported primarily by 
											convection,</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4)</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											photosphere</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is the star's perceived 
											surface,</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											5) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											chromosphere</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is the innermost layer of the 
											star's atmosphere, located just 
											above the photosphere, and</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											6) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											corona</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is the outermost part of the 
											star's atmosphere.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 20px; margin-top: 0; margin-bottom: 0">
											<img border="0" src="images/star-parts.jpg"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											
											<p style="margin-top: -5px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Life Stages
											of a Star</font></span></p><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A typical star undergoes several 
											distinct stages during its lifetime.&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Birth and Early Life Stages</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A typical star starts its life as a
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											nebula</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											A nebula is a cloud of hydrogen 
											molecules and 
											dust in space.&nbsp; This cloud 
											grows by pulling in other materials 
											from its surroundings.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="315" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/nebula.jpg" width="265" height="157"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														An infrared image of the 
														Orion nebula taken by 
														NASA's Spitzer Space 
														Telescope </font>
														<p align="justify" style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														source: 
														www.spitzer.caltech.edu</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:100px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">As the cloud 
											grows, its gravity increases, and 
											eventually collapses gravitationally 
											into a ball composed primarily of 
											hydrogen gas. The nebula has now 
											turned into a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											protostar</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											A protostar derives its heat from 
											gravitational energy. This means 
											that as the protostar continues to 
											collapse due to its increasing 
											gravity, the collisions between its 
											molecules are continuously 
											generating heat.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The protostar then goes into its
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											T Tauri </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											phase.&nbsp; This is the phase 
											before it becomes a main sequence 
											star.&nbsp; It is not yet able to 
											generate energy from nuclear 
											reactions, but it still gives off 
											heat and light from its 
											gravitational energy.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Eventually the temperatures and 
											pressures in the core of the T Tauri 
											star become sufficient enough to 
											start nuclear fusion of hydrogen 
											into helium.&nbsp; This means that 
											hydrogen atoms in the star's core 
											are fusing with each other to become 
											helium atoms. This nuclear reaction 
											release enormous amounts of energy. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Now that nuclear fusion has started, 
											the T Tauri star has become a
											main sequence star. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Main Sequence Stage</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											main sequence star</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a star that produces energy 
											through nuclear fusion of its 
											hydrogen atoms into helium atoms, 
											emitting heat and light of its own 
											in the process.&nbsp; The nuclear fusion 
											takes place in the core of the star.&nbsp; 
											A typical star spends 90% of its 
											lifetime as a main sequence star. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											As it goes through its existence as 
											a main sequence star, the proportion 
											of helium in its core will continue 
											to increase relative to hydrogen. 
											The rate of nuclear fusion will also 
											steadily increase, as well as the 
											star's luminosity and temperature. 
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A medium-sized star like the sun will 
											stay as a main sequence star for a 
											few billion&nbsp; years. The 
											smallest </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											red dwarf</font><font face="Arial" style="font-size: 13pt" color="#333333">
											stars will stay in the main sequence 
											phase for several trillion years. 
											The largest </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											supergiant</font><font face="Arial" style="font-size: 13pt" color="#333333">
											stars will only be main sequence 
											stars for a few million years. Thus, 
											the more massive a star is, the 
											shorter is its life.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="333" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/sun1.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Our sun, which produces 
														its own energy by 
														nuclear fusion, is a 
														main sequence star.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:100px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Once the hydrogen fuel at the star's 
											core is depleted, the star leaves 
											its main sequence phase.&nbsp; What 
											it turns into after this depends on 
											the mass of the star.&nbsp; 
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Final Life Stages</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When a star has exhausted the 
											hydrogen fuel in its core, it can no 
											longer produce energy through 
											nuclear fusion.&nbsp; After existing 
											as a main sequence star for a long 
											time, it now enters the final stages 
											of its life. The final life stage(s) 
											of a star depends on how much mass 
											it has.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Scientists believe that the smallest 
											red dwarf stars will turn into </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											white dwarf</font><font face="Arial" style="font-size: 13pt" color="#333333">
											stars.&nbsp; More massive stars will 
											first turn into a</font><font face="Arial" style="font-size: 13pt" color="#800080"> red 
											giant</font><font face="Arial" style="font-size: 13pt" color="#333333">
											star, which is a large bright star 
											with a cool surface, before 
											eventually collapsing into a white 
											dwarf star. The most massive stars 
											will end their lives with a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											supernova</font><font face="Arial" style="font-size: 13pt" color="#333333">
											explosion.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Supernovas</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											supernova</font><font face="Arial" style="font-size: 13pt" color="#333333">
											refers to an explosion of a star 
											that causes it to become very bright 
											for a brief moment.&nbsp; During 
											such an explosion, the star can 
											exhibit the brightness of 100 
											million suns. Most, if not all, of 
											the star's mass is blown away at a 
											velocity of 10% the speed of light, 
											producing a massive shockwave that 
											reaches other stars. A supernova may 
											leave behind an extremely dense 
											core. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											There are two types of supernova.&nbsp; 
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											type I supernova</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											refers to a supernova caused by the 
											sudden reignition of nuclear fusion 
											in a white dwarf star that is part 
											of a binary system.&nbsp; This 
											happens when it obtains additional 
											mass from its companion star in some 
											way, which causes its temperature to 
											rise and trigger a runaway nuclear 
											reaction.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											type II supernova</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											refers to a supernova that involves 
											a star that is at least ten times as 
											massive as the sun.&nbsp; Such a 
											massive star suffers runaway 
											internal nuclear reaction when its 
											life ends, leading to an explosion 
											that leaves behind a neutron star or 
											a black hole.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="401" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/supernova.jpg" width="207" height="169"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														A supernova explosion as 
														depicted by NASA</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:100px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											neutron star</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a remnant of a massive star's 
											supernova.&nbsp; A neutron star, 
											which is NOT a star, is composed 
											mainly of neutrons.&nbsp; It is very 
											dense, with a mass roughly 1.5 times 
											that of the sun compressed into an 
											object that's only 20 kilometers in 
											diameter (just the size of a city).</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											A
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											pulsar</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a type of neutron star that is 
											rapidly rotating. Their name comes 
											from the fact that they emit energy 
											in pulses.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											black hole</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is another type of remnant of a 
											star, created by the gravitational 
											collapse of a very massive star at 
											the end of its life.&nbsp; A black 
											hole is not a star, but a feature in 
											space wherein gravity is so strong 
											that not even light can escape from 
											it.&nbsp; In fact, its gravity even 
											distorts the space around it and 
											sucks in any matter that falls 
											within its vicinity.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											
											<p style="margin-top: -5px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Types
											of Stars</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Red Dwarfs</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Red dwarf stars</font><font face="Arial" style="font-size: 13pt" color="#333333"> are cool, faint, 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											small main sequence</font><font face="Arial" style="font-size: 13pt" color="#333333"> stars, 
											with masses that are just around one 
												tenth that of 
												the sun. They consume their fuel very slowly 
												and have estimated lifetimes of 
												100 billion years or more. Proxima 
												Centauri and Barnard's Star are 
											examples of 
												red dwarf stars.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Brown Dwarfs</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Brown dwarf stars</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are also known as </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'failed stars'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											They start their lives in the same 
											way as normal stars, but they are 
											not able to accumulate enough mass 
											to trigger and sustain nuclear 
											fusion in their cores.&nbsp; They 
											are stars, therefore, that never 
											make it to the main sequence phase. 
											Brown dwarfs are smaller than the 
											normal stars.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Yellow Dwarfs</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Yellow dwarf stars</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											main sequence</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											stars with masses comparable to that 
											of the sun. Their mass is about 0.8 
											to 1.2 the sun's mass while their 
											surface temperature is between 5,500 
											and 6,300 degrees Celsius. The sun 
											is a typical yellow dwarf star.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											White Dwarfs</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When red dwarfs or red giant stars 
											use up all their fuel, they will 
											collapse inward because of their 
											gravity, creating very small but 
											very dense stars called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											white dwarf stars</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											White dwarfs are so dense that one 
											with a mass similar to that of 
											the sun will just be as big as 
											Earth.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="401" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/white-dwarf.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														This depiction of a 
														white dwarf by a NASA 
														artist shows how its 
														enormous gravity bends 
														the light from a small 
														red star.<br>
														Image credit: 
														NASA/JPL-Caltech</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:100px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											White dwarfs are faint stars that 
											eventually fade away as black 
											dwarfs.&nbsp; However, as discussed 
											above, a white dwarf that is in a 
											binary system may get additional 
											mass from its companion that is 
											sufficient enough to trigger a 
											runaway nuclear reaction that can 
											lead to its supernova explosion.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Black Dwarfs</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Black dwarf stars</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are white dwarfs that have already 
											cooled down to the point that they 
											are no longer emitting significant 
											heat or light.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Red Giants</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When stars with low or intermediate 
											mass (roughly 0.3–8 solar masses) 
											have exhausted their hydrogen fuel, 
											they exit the main sequence phase 
											and expand into red giant stars.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Red giant stars are large bright 
											stars with a cool surface in the 
											late phase of a star's life.&nbsp; A 
											red giant will eventually collapse 
											into a white dwarf star.&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="357" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/red-giant.jpg" width="280" height="199"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														Composite image of our 
														sun and a red giant star<br>
														Image credit: 
														NASA/kepler.nasa.gov</font><font face="Arial" style="font-size: 11pt" color="#444444">
														</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:100px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Blue Giants</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Blue giant stars</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are huge and extremely bright stars 
											that are past their main sequence 
											stage, and are already burning 
											helium instead of hydrogen. Being 
											blue stars, they are also extremely 
											hot.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Super Giants</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Super giant stars</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are the biggest stars in the entire 
											universe. They consume hydrogen at 
											an enormous rate, so their lives are 
											very short compared to other stars. 
											They undergo </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											supernova explosion</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											at the end of their lives.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Binary Stars</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A binary star is a star system 
											consisting of two stars that are 
											orbiting around their common center 
											of mass. The brighter star in such a 
											system is called the 'primary star' 
											while the other is the 'secondary 
											star'. The latter is also referred 
											to as the primary star's 'companion 
											star'.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
								<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: -5px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Nearest Stars</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" cellpadding="0" cellspacing="0" style="border-collapse: collapse; width: 480px; text-align: center; margin-left: 80; margin-right: 100; margin-top: 15">
													<colgroup>
														<col width="64" style="width:48pt">
														<col width="119" style="width: 89pt">
														<col width="253" style="width: 190pt">
													</colgroup>
													<tr height="20" style="height:15.0pt">
														<td height="20" style="height: 15.0pt; width: 133px; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: middle; white-space: nowrap; border: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#DDEEFF">
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 13pt" color="#990000">
														Rank</font></td>
														<td style="width: 157px; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: middle; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: .5pt solid #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#DDEEFF">
														<p style="text-align: center; margin-top:0; margin-bottom:0">
														<font face="Arial" style="font-size: 13pt" color="#990000">
														Name of Star</font></td>
														<td style="width: 180px; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: general; vertical-align: middle; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: .5pt solid #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#DDEEFF">
														<p style="text-align: center; margin-top:2px; margin-bottom:0">
														<font face="Arial" style="font-size: 13pt" color="#990000">
														Distance from Earth</font><p style="text-align: center; margin-top:-2px; margin-bottom:5px">
														<font face="Arial" style="font-size: 13pt" color="#990000">
														(light-years)</font></td>
													</tr>
													<tr height="20" style="height:15.0pt">
														<td height="20" style="height: 15.0pt; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: .5pt solid #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="133">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														1 (nearest)</font></td>
														<td style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="157">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Sun</font></td>
														<td align="center" style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: general; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="180">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														0.0000158</font></td>
													</tr>
													<tr height="20" style="height:15.0pt">
														<td height="20" style="height: 15.0pt; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: .5pt solid #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="133">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														2</font></td>
														<td style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="157">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Proxima Centauri</font></td>
														<td align="center" style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: general; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="180">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														4.2421</font></td>
													</tr>
													<tr height="20" style="height:15.0pt">
														<td height="20" style="height: 15.0pt; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: .5pt solid #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="133">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														3</font></td>
														<td style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="157">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Alpha Centauri</font></td>
														<td align="center" style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: general; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="180">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														4.365</font></td>
													</tr>
													<tr height="20" style="height:15.0pt">
														<td height="20" style="height: 15.0pt; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: .5pt solid #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="133">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														4</font></td>
														<td style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="157">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Barnard's Star</font></td>
														<td align="center" style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: general; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="180">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														5.963</font></td>
													</tr>
													<tr>
														<td height="20" style="height: 15.0pt; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: .5pt solid #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="133">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														5</font></td>
														<td style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="157">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Luhman 16</font></td>
														<td align="center" style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: general; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="180">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														6.59</font></td>
													</tr>
													<tr height="20" style="height:15.0pt">
														<td height="20" style="height: 15.0pt; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: .5pt solid #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="133">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														6</font></td>
														<td style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="157">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Wolf 359</font></td>
														<td align="center" style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: general; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="180">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														7.7825</font></td>
													</tr>
													<tr height="20" style="height:15.0pt">
														<td height="20" style="height: 15.0pt; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: .5pt solid #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="133">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														7</font></td>
														<td style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="157">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Lalande 21185</font></td>
														<td align="center" style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: general; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="180">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														8.2905</font></td>
													</tr>
													<tr height="20" style="height:15.0pt">
														<td height="20" style="height: 15.0pt; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: .5pt solid #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="133">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														8</font></td>
														<td style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="157">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Sirius&nbsp;</font></td>
														<td align="center" style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: general; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="180">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														8.5828</font></td>
													</tr>
													<tr height="20" style="height:15.0pt">
														<td height="20" style="height: 15.0pt; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: .5pt solid #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="133">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														9</font></td>
														<td style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="157">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Luyten 726-8</font></td>
														<td align="center" style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: general; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="180">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														8.728</font></td>
													</tr>
													<tr height="20" style="height:15.0pt">
														<td height="20" style="height: 15.0pt; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: .5pt solid #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="133">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														10</font></td>
														<td style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="157">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Ross 154</font></td>
														<td align="center" style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: general; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="180">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														9.6813</font></td>
													</tr>
													<tr>
														<td height="20" style="height: 15.0pt; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: .5pt solid #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="133">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														11</font></td>
														<td style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="157">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Ross 248</font></td>
														<td align="center" style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: general; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="180">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														10.322</font></td>
													</tr>
													<tr height="20" style="height:15.0pt">
														<td height="20" style="height: 15.0pt; color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: .5pt solid #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="133">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														12</font></td>
														<td style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: center; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="157">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Epsilon Eridani</font></td>
														<td align="center" style="color: black; font-size: 11.0pt; font-weight: 400; font-style: normal; text-decoration: none; font-family: Calibri, sans-serif; text-align: general; vertical-align: bottom; white-space: nowrap; border-left: medium none #CCCCCC; border-right: .5pt solid #CCCCCC; border-top: medium none #CCCCCC; border-bottom: .5pt solid #CCCCCC; padding-left: 1px; padding-right: 1px; padding-top: 1px" bgcolor="#FEF5E2" width="180">
														<p style="margin-top: 2px; margin-bottom: 2px">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														10.522</font></td>
													</tr>
												</table>
											</div>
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