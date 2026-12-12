<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Plant Reproduction - Tutorials - SciencePluz.com</title>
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
.st{line-height:1.16}body{behavior:url("/w/static-1.23wmf8/skins/vector/csshover.min.htc")}-->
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
								Plant Reproduction</font></span><br/>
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
											All plants must </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											reproduce</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											or make new plants.&nbsp; Different 
											plants reproduce in different ways.&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											For example, flowering plants use 
											their </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											flowers</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											to reproduce.&nbsp; Flowers have 
											male parts that make </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											pollen</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											They also have female parts that 
											have </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											egg cells</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											When pollen reaches the female part 
											of a flower, the egg cells become 
											seeds.&nbsp; The new plants will 
											come from these seeds.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt">&nbsp;
															</font>
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<div align="left">
												<table border="0" width="376" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/flowers1.jpg" width="562" height="152"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Flowering plants use 
														their flowers to 
														reproduce.
														Flowers come in all 
														shapes, sizes, and 
														colors.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											It is important for pollen to be 
											carried to the female parts of many 
											flowers.&nbsp; This is called
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											pollination</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											Wind and animals like birds and 
											insects help in pollination.&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Some non-flowering plants also have seeds.&nbsp;Like 
											flowering plants, they use their 
											seeds to reproduce.&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Conifers</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											cycads</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are examples of such plants.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											These plants don't have flowers, but 
											they still have pollen and egg 
											cells.&nbsp; Their pollen also turn 
											their egg cells into seeds.&nbsp; 
											The new plants can then come from 
											these seeds.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Some plants don't have seeds.&nbsp; 
											To reproduce, they have </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											spores</font><font face="Arial" style="font-size: 13pt" color="#333333">
											that they can drop to the ground.&nbsp; 
											The new plants can come from these 
											spores.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp; &nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											<img border="0" src="images/levelup2.jpg" width="144" height="105"></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp; &nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The flower is the </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															reproductive</font><font face="Arial" style="font-size: 13pt" color="#333333">
															organ of flowering 
															plants.&nbsp; It is 
															the most remarkable 
															feature that 
															distinguishes 
															flowering plants 
															from other seed 
															plants.&nbsp; </font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Flowering plants 
															reproduce by 
															pollination. </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Pollination</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															simply means that 
															pollen grains from 
															the male sex organ 
															(called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															stamen</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
															are carried by wind 
															or insects to the 
															female sex organ 
															(called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															pistil</font><font face="Arial" style="font-size: 13pt" color="#333333">).&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt">&nbsp;</font><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font>
											<div align="left">
												<table border="0" width="389" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/pollination1.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Animals such as birds 
														and insects play an 
														important role in plant 
														pollination</font><font color="#444444" face="Arial"><span style="font-size: 11pt">.</span></font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Once a pollen grain 
															touches the </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															stigma</font><font face="Arial" style="font-size: 13pt" color="#333333">
															of the pistil, a </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															pollen tube</font><font face="Arial" style="font-size: 13pt" color="#333333">
															will be sent down to 
															the </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															ovary</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
															The pollen tube 
															releases sperm cells 
															that will fertilize 
															the </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															ovules</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															or eggs in the
															ovary of the flower. 
															Once fertilized, the 
															ovules will turn 
															into
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080"> 
															seeds</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
															The new plants will 
															develop and grow 
															from these seeds.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															&nbsp;<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Non-flowering</font><font face="Arial" style="font-size: 13pt" color="#333333">
															plants that produce </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															seeds</font><font face="Arial" style="font-size: 13pt" color="#333333">
															are called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'gymnosperms</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font><font face="Arial" style="font-size: 13pt" color="#800080">' </font>
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Gymnosperms include 
															plants such as 
															conifers and cycads.&nbsp; 
															Like angiosperms, 
															gymnosperms use 
															their </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															seeds</font><font face="Arial" style="font-size: 13pt" color="#333333">
															to </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															reproduce</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The seeds of 
															gymnosperms are 
															different from the 
															seeds of angiosperms 
															(flowering plants) 
															because 
															they are not 
															enclosed in an ovary 
															or fruit.&nbsp; In 
															conifers, the seeds 
															are produced in 
															female cones, which 
															open to release the 
															seeds to the ground.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<div align="left">
												<table border="0" width="436" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/seeds2.jpg" width="395" height="143"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font color="#444444" face="Arial">
														<span style="font-size: 11pt">
														Seeds of gymnosperms 
														such as pine trees (left) 
														are hidden in cones 
														while seeds of 
														angiosperms such as the 
														avocado (right) are enclosed in an 
														ovary (or fruit).</span></font></td>
													</tr>
												</table>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Ferns</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are non-flowering plants too, but 
											they are not gymnosperms because 
											they don't produce seeds.&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Since they don't have seeds for 
											reproduction, ferns reproduce by 
											releasing </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											spores</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											from the undersides of their fronds 
											instead.&nbsp; </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<div align="left">
												<table border="0" width="341" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/spores.jpg" width="308" height="170"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font color="#444444" face="Arial">
														<span style="font-size: 11pt">
														Ferns don't have flowers 
														nor seeds, so they 
														reproduce using spores 
														found under their 
														fronds.</span></font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp; &nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/levela.jpg" width="144" height="105"></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Plants generally reproduce sexually, 
											but plants that reproduce asexually 
											are also quite common. </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Sexual reproduction</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											involves the fusion of male and 
											female gametes from the parent(s), 
											and therefore produces offsprings 
											that are genetically different from 
											the parents.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Angiosperms reproduce sexually 
											through a process called double 
											fertilization. </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Double fertilization</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											begins when a pollen grain attaches 
											to the stigma of the pistil, the 
											female reproductive organ of a 
											flower. In the presence of moisture, 
											the pollen grain germinates and 
											forms a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											pollen tube</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											that extends down the style of the 
											pistil until it reaches the ovary at 
											the base of the pistil. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The tip of the pollen tube then 
											enters the ovary and penetrates 
											through an opening in the ovule. The 
											pollen tube then releases two 
											sperms, one of which fertilizes the 
											egg cell.&nbsp; This results in the 
											formation of the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											diploid zygote</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											of the new plant.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The other sperm combines with the 
											two polar nuclei of the large 
											central cell of the embryo sac, 
											forming a triploid nucleus. This 
											causes the large cell of the embryo 
											sac to develop into the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											endosperm</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											of the seed. The endosperm is the 
											nutrient-rich tissue that will 
											nourish the developing plant embryo 
											in the seed. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 10px; margin-bottom: 10px">
											<img border="0" src="images/double-fert.jpg"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In short, this double fertilization 
											process wherein two sperm cells fuse 
											with an egg cell and the large cell 
											of the embryo sac results in the 
											formation of the plant zygote and 
											the endosperm that will nourish it.
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The ovary, surrounding the ovules, 
											then develops into a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											fruit</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											which will protect the seeds and 
											perhaps help in their dispersal.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
&nbsp;&nbsp; <br>
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Asexual reproduction</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											does not involve a fusion of gametes 
											so the offspring is genetically 
											identical to the parent.&nbsp; 
											Vegetative reproduction is a form of 
											asexual reproduction, the most 
											common example of which is 'cutting' 
											wherein a piece of the parent plant 
											is removed and 'planted' so they can 
											grow into a 'clone' of the parent.</font></p>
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