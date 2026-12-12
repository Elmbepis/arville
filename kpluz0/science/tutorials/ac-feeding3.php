<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Feeding Behavior of Animals - Tutorials - SciencePluz.com</title>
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
								Feeding Behavior</font></span><p style="margin-top: 0px; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" color="#990000" style="font-size: 20pt">
								of Animals</font></span><br/><br/>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Feeding</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the process by which animals 
											obtain food for their nourishment. 
											Animals display many different types 
											of feeding behavior, depending on 
											where they live, their body 
											structures, and what kind of food 
											they eat.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The cells of animals use the nutrients 
											derived from food for two primary 
											purposes: 1) as fuel for producing 
											energy (catabolism), and 
											2) as material for producing complex 
											molecules from simpler ones to 
											maintain or grow the body (anabolism). Because 
											an animal can not perform 
											photosynthesis and can only sustain 
											its 
											life by consuming other living 
											organisms or their remains, animals 
											are known as </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'heterotrophs'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt">&nbsp;
															</font>
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<div align="left">
												<table border="0" width="407" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/feeding.jpg" width="355" height="174"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Animals are heterotrophs 
														so they can not make 
														their own food. They 
														must eat plants or other 
														animals in order to 
														live.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											It is important to know the 
											various feeding behaviors of animals 
											in order to understand how they 
											thrive within an ecosystem with 
											other organisms.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Modes of</font></span></p>
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Animal
											Nutrition</font></span><br/><br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A good way to start understanding 
											animal feeding behaviors is to look 
											at the four modes by which animals obtain nutrition: 1) holozoic, 
											2) saprotrophic, 3) parasitic, and 
											4) symbiotic. <br>
											&nbsp;&nbsp; </font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Holozoic Nutrition</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											<br>
											Holozoic nutrition refers to the 
											process of obtaining nutrients 
											through the ingestion and digestion 
											of an organism or a liquid or solid 
											part of it.&nbsp; The organism consumed 
											may either be an animal or a plant.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Holozoic nutrition involves a series 
											of steps: </font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">ingestion</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											or the process of bringing the food 
											into its body,</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">digestion</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											or the process of breaking down the 
											ingested food into substances that 
											can be used by the body, </font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">absorption</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											or the process of taking the useful 
											substances from the digested food 
											into the circulatory system of the 
											animal for distribution to different 
											parts of the body, </font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">assimilation</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											or the process of incorporating the 
											absorbed substances into the body or 
											using them in the body's processes, and
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											5) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">egestion</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											or the process of removing the 
											digestive wastes from the body. </font>
											</p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt">&nbsp;
															</font>
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<div align="left">
												<table border="0" width="376" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
													<tr>
														<td>
														<img border="0" src="images/holozoic.jpg" width="461" height="172"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Many animals are 
														holozoic feeders.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Humans and many other animals employ 
											holozoic nutrition.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Saprotrophic Nutrition</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Saprotrophic nutrition refers to the 
											process of drawing nutrients from the 
											rotten 
											or decaying parts of 
											dead organisms.&nbsp; An organism 
											that employs saprotrophic nutrition 
											is a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'saprotroph'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Saprotrophic nutrition involves 
											extracellular digestion, wherein the 
											matter decomposes not within the 
											body of the saprotroph but in the 
											matter in which it resides. In 
											extracellular digestion, the 
											saprotroph secretes enzymes into the 
											decaying matter to break it down 
											into its composites, which are then 
											absorbed by the organism. </font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The larvae of houseflies and certain 
											insects are examples of animals that employ 
											saprotrophic nutrition.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="37%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/saprozoic.jpg"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													The larvae of houseflies and 
													certain insects 
													are saprotrophs.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Some animals feed on decaying 
											organic matter but are not 
											considered as saprotrophs.&nbsp; 
											These animals, called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'detritivores'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											have the capability to ingest and 
											internally digest decaying matter 
											and are therefore utilizing holozoic 
											nutrition. Earthworms and dung 
											beetles are examples of 
											detritivores.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Parasitic Nutrition</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Parasitic nutrition refers to the 
											process of deriving nutrients from 
											the the body of another living organism.&nbsp; 
											An organism that derives 
											food in this manner is called a
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'parasite'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											while the organism that it is 
											deriving nutrients from is referred 
											to as its 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'host'</font><font face="Arial" style="font-size: 13pt" color="#333333">. <br>
											&nbsp;
											<br>
											A parasite can either be internal or 
											external. </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Internal parasites</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are those that thrive inside the body 
											of the host while </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											external parasites</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are those that live outside the body 
											of the host.<br>
											&nbsp;
											<br>
											Worms are examples of internal 
											parasites. Fleas, ticks, and lice 
											are examples of external parasites.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt">&nbsp;
															</font>
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<div align="left">
												<table border="0" width="376" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
													<tr>
														<td>
														<img border="0" src="images/lice.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Lice are external 
														parasites that live in 
														the hair of their hosts 
														- people!</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Symbiotic Nutrition</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Symbiotic nutrition refers to the 
											type of nutrition in which two 
											organisms mutually derive nutrition 
											from each other. For example, some 
											species of lactobacilli in human 
											intestines have been shown to 
											produce vitamin B12 that the human 
											can use. The lactobacilli, on the 
											other hand, also derive nutrients 
											inside the human's intestines. 
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Modes of</font></span></p>
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Ingestion</font></span><br/><br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											For an animal to obtain nutrition 
											from living organisms or their 
											remains, it must have a way to take 
											these inside its body.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Ingestion</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is the process by which an animal 
											brings food into its body.&nbsp; 
											Animals employ five major types or 
											modes of ingestion:&nbsp; 1) filter 
											feeding, 2) deposit feeding, 3) 
											fluid feeding, 4) bulk feeding, and 
											5) phagocytosis.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Filter Feeding</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Filter feeding
											is the type of feeding that involves 
											filtering out small fish, plankton, food 
											particles, and other forms of 
											nutrients that are suspended in 
											water.&nbsp; This type of feeding is 
											displayed not just by simple animals 
											like clams and krill, but even by large 
											animals like sharks and whales. 
											Animals that utilize filter feeding 
											are called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'filter feeders'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="44%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/filter-feeders.jpg"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Basking sharks and clams, 
													both of which eat plankton, 
													are examples of filter 
													feeders.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Filter feeders that eat living 
											animals are called filter feeding 
											carnivores. Filter feeders that only 
											eat organic fragments or particles 
											(called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'detritus'</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											suspended in water are called 
											'suspension feeders'.&nbsp; 
											Suspension feeders are basically 
											aquatic </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'detritivores'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											or animals that eat detritus.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Deposit Feeding</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Deposit feeding 
											is the process of obtaining food by 
											sifting through soil, such as what 
											earthworms and millipedes do.&nbsp; It may also 
											refer to an aquatic animal's 
											consumption of small specks or 
											particles of organic matter that 
											have sunk in water and settled on 
											the bottom. Animals that utilize 
											deposit feeding are called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'deposit feeders'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="44%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/deposit-feeders.jpg" width="421" height="156"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Earthworms, crabs, and sea 
													cucumbers are examples of 
													deposit 
													feeders.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Deposit feeders eat detritus in soil 
											or at the bottom of water, so they 
											are also classified as </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'detritivores'</font><font face="Arial" style="font-size: 13pt" color="#333333">.
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Fluid Feeding</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Fluid feeding is the consumption of other organisms' fluids. 
											Hummingbirds feeding on the nectar 
											of flowers, mosquitoes consuming 
											blood, and spiders sucking out 
											the innards of other insects are 
											examples of fluid feeding.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="47%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/fluid-feeders.jpg"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Mosquitoes feed on blood and 
													hummingbirds feed on nectar.&nbsp; 
													They are 'fluid feeders'.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Bulk Feeding</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Bulk feeding is the type of feeding 
											wherein an animal eats parts 
											of other organisms or swallow them 
											whole.&nbsp; Bulk feeding is perhaps 
											the most familiar mode of ingestion 
											to us because most of the animals 
											that we know practice bulk feeding 
											by either eating plants in bulk 
											(herbivores), animals in bulk 
											(carnivores), or both (omnivores).&nbsp; 
											Humans, in fact, are also bulk 
											feeders.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											An interesting aspect of bulk 
											feeding among animals is the 
											phenomenon of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											predation</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											or the act of an animal eating 
											another animal.&nbsp; During 
											predation, an animal, called the
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											predator</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											attacks another animal, called the
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											prey</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											leading to the latter's death. The 
											prey, or a part of the prey, is 
											consumed by the predator, before or 
											after death occurs.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="61%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/predation.jpg"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Predation is practiced by 
													many carnivores familiar to 
													us.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Predation that involves swallowing a 
											whole prey by creating a powerful 
											suction of the fluid around it is 
											called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'suction feeding'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											The predator accomplishes this by 
											expanding its mouth cavity rapidly, 
											causing the fluid and the prey to 
											rush into its mouth. This is often 
											accompanied by a quick forward 
											movement called a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'ram'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											If so, the ingestion is them termed
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'ram-suction feeding'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The type of bulk feeding employed by 
											plant-eating animals, or herbivores, 
											is known as </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											herbivory</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											Herbivory is also considered as a 
											form of predation in which plants 
											are eaten.&nbsp; Herbivory may occur 
											above or below the ground, since any 
											part of the plant above the soil 
											(leaves, stems, flowers, and fruits) 
											and any part of the plant below the 
											soil (roots and tubers) may be eaten 
											by a herbivore.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="61%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/herbivores.jpg"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Many animals are herbivores, 
													i.e., they eat plants.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A&nbsp; feeding behavior in which an 
											organism, whether carnivorous or 
											herbivorous, feeds on the remains of 
											dead organisms in its habitat is 
											called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'scavenging'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											Vultures, jackals, yellow jackets, 
											and raccoons are examples of 
											scavenging animals, or </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'scavengers'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The full or partial consumption by 
											an organism of another organism of 
											the same species is referred to as
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'cannibalism'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											Cannibalism is quite common in the 
											animal kingdom. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">Sexual cannibalism 
											refers to cannibalism in which a 
											female organism kills and consumes 
											its male partner before, during, or 
											after copulation.&nbsp; Filial 
											cannibalism refers to cannibalism in 
											which adults eat their own 
											offspring.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="53%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/cannibalism.jpg"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Praying mantises and spiders 
													practice cannibalism.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Phagocytosis</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											Phagocytosis</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the type of ingestion wherein a 
											living cell, called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											'phagocyte'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											engulfs a particle or another cell. 
											Amoebas and sponges employ 
											phagocytosis as their means of 
											feeding.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Feeding Modes</font></span></p>
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											by Food Types</font></span><br/><br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The enormous diversity of existing 
											animals has also resulted in a wide 
											variety of animal feeding behaviors.&nbsp; 
											Below are some ways of describing, 
											distinguishing, and classifying 
											animal feeding behaviors.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp;
											<br>
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Polyphagy</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is the ability of an 
											animal to eat different kinds of food. 
											On the other hand, </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											monophagy</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is an animal's intolerance 
											of every food except for the specific 
											type that it eats. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In other words, </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											monophagous</font><font face="Arial" style="font-size: 13pt" color="#333333">
											animals are animals that only eat 
											one type of food. Koalas, which only 
											eat eucalyptus leaves, and giant 
											pandas, which only eat bamboo, are 
											examples of monophagous animals.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="34%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/panda.jpg" width="144" height="176"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Giant pandas only eat bamboo 
													so they are monophagous 
													animals.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Carnivory</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a form of food consumption 
											wherein the organism primarily eats 
											animals or animal tissue, either by 
											predation or scavenging. An animal 
											that practices carnivory is called a</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											'carnivore'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Types of Carvnivory</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Araneophagy - eating of spiders<br>
											Avivory - eating of birds<br>
											Durophagy - eating of hard-shelled organisms<br>
											Haematophagy - eating of blood<br>
											Insectivory - eating of insects 
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Keratophagy - eating of shed skin<br>
											Lepidophagy - eating of fish scales<br>
											Molluscivory - eating of molluscs<br>
											Mucophagy - eating of mucus<br>
											Myrmecophagy - eating of ants and/or 
											termites<br>
											Ophiophagy - eating of snakes<br>
											Piscivory - eating of fish<br>
											Spongivory - eating of sponges<br>
											Teuthophagore - eating of mainly squid 
											and other cephalopods<br>
											Vermivory - eating of worms</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="34%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/carnivory.jpg" width="327" height="169"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Piscivory (eating of fish) 
													and ophiphagy (eating of 
													snakes) are types of 
													carnivory.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Herbivory</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a form of food consumption 
											wherein the organism primarily eats 
											plants or plant tissue. An animal 
											that practices herbivory is called a 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'hervibore'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Types of Herbivory </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Exudativory - eating of plant and/or 
											insect exudates (gum, sap, lerp, 
											etc.)
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Folivory - eating of leaves<br>
											Florivory - eating of flower tissue 
											prior to seed coat formation<br>
											Frugivory - eating of fruits<br>
											Graminivory - eating of grasses<br>
											Granivory - eating of seeds<br>
											Gumivory - eating of tree gum<br>
											Nectarivory - eating of nectar<br>
											Palynivory - eating of pollen<br>
											Xylophagy - eating of wood</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="34%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/herbivory.jpg" width="295" height="179"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Frugivory (eating of fruits) 
													and graminivory (eating of 
													grasses) are types of 
													herbivory.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Omnivory</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a form of food consumption 
											wherein the organism eats both 
											plants and animals. An animal that 
											practices omnivory is called an</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											'omnivore'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Other Forms of Consumption by Food 
											Type</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Fungivore - eating of fungus<br>
											Bacterivore - eating of bacteria<br>
											Planktivore - eating of plankton<br>
											Coprophagy - eating of feces<br>
											Detritivory - eating of decomposing 
											material<br>
											Geophagy - eating of inorganic earth<br>
											Osteophagy - eating of bones</font></p>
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
        	<a href="../modules/science-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>