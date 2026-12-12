<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>All About Leaves - MathPluz.com</title>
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
								<font face="Arial" color="#990000" style="font-size: 20pt">All About Leaves</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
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
											Leaves are very important parts of 
											plants. Plants use their leaves to 
											make their own food.&nbsp; Some 
											plants also use their leaves to 
											reproduce, or make new plants.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Different plants have leaves of 
											different shapes and sizes.&nbsp; 
											Some plants have small leaves while 
											others have big leaves. Some leaves 
											have simple shapes while others look 
											really strange.&nbsp; Some leaves 
											even look like feathers, fans, or 
											hands! </font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="left">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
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
														Leaves have many 
														different shapes and 
														sizes.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Leaves come in 
											many different shapes and sizes, but 
											they have the same basic parts.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The basic parts of a leaf are:&nbsp; 
											blade, veins, midrib, tip, and 
											petiole.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<img border="0" src="images/leaf-parts.jpg"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											blade</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is the main flat part of the leaf. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											veins</font><font face="Arial" style="font-size: 13pt" color="#333333">
											are small tubes in the leaf.&nbsp; 
											Some of them carry water and 
											minerals to the different parts of 
											the leaf.&nbsp; Other veins carry 
											food made by the leaf to the stem so 
											they can go to other parts of the 
											plant.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											midrib</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is the largest vein of the leaf. It 
											runs through the middle of the 
											blade. It usually continues to the 
											petiole.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											tip</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is the end part of the leaf. </font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											petiole</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is the part that connects the leaf 
											to the stem of the plant.&nbsp; It 
											is also called a 'leafstalk'. </font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											<img border="0" src="images/levelup2.jpg" width="144" height="105"></font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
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
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															A </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															complete leaf</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															has four large 
															parts: the leaf 
															base, the petiole 
															(leafstalk), the 
															lamina (leaf blade), 
															and the stipules.&nbsp; 
															Not all plants have 
															complete leaves.&nbsp; 
															Some don't have 
															petioles while 
															others don't have 
															stipules.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															leaf base</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is the slightly 
															expanded portion 
															where the petiole is 
															attached to the stem 
															of the plant. </font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															petiole</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is the stalk that 
															attaches the leaf to 
															the leaf base. It 
															also provides the 
															path for water, 
															minerals, and food 
															to go to and from 
															the leaf. </font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															lamina</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															also known as the 
															blade, is the main 
															body of the leaf 
															where most of the 
															photosynthesis 
															happens.&nbsp; A 
															leaf blade is flat 
															and broad so more 
															plant cells will be 
															directly exposed to 
															sunlight, and the 
															light rays can 
															easily penetrate the 
															tissues.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
													The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
													stipules</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											if present, are the small structures 
											located on each side of the leaf 
											base. They may look like small 
											leaves, scales, glands, hairs or 
											spines.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The tip of the 
															lamina is called its
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															apex</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
															The lamina also has 
															vascular tissues 
															called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															veins</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															which transport 
															water, minerals, and 
															food to and from 
															various parts of the 
															leaf.&nbsp; The 
															veins also makes the 
															lamina sturdier.&nbsp; 
															The largest and 
															strongest vein 
															running in the 
															middle of the lamina 
															is called the </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															midrib</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The appearance or 
															structure of the 
															edges of the leaf is 
															called its </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															margin</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
															A leaf with a smooth 
															edge along its 
															entire outline has a 
															margin that's called
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'entire margin'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
															A leaf with an edge 
															that has 
															indentations or 
															dents has a </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'dented margin'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Dented margins of 
															leaves also have 
															special names. A 
															leaf whose edge has 
															dents that look like 
															small sharp 'teeth' 
															has a </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'serrate margin'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
															If the dents are 
															rounded, then the 
															leaf has a </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'crenate margin'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
															A leaf has a </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'spiny margin'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															if the dents are 
															long and pointed. A 
															leaf whose edge has 
															rounded projections 
															(lobes) has a </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'lobed margin'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
															There are many other 
															types of leaf 
															margins.</font><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="left">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="52%" cellspacing="0" cellpadding="0" style="text-align: left; margin-left: 80; margin-top:5; margin-bottom:5">
													<tr>
														<td>
														<p align="left">
														<img border="0" src="images/margins.jpg"></td>
													</tr>
													<tr>
														<td>
														<p style="margin-top: 0; margin-bottom: 0">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Different types of leaf 
														margins</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="left">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
														A leaf may be simple or 
											compound. A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
													simple</font><font face="Arial" style="font-size: 13pt" color="#333333">
													leaf is 
														a leaf with just one 
											lamina. 
														The margin of a simple 
											leaf may be dented, but the dent 
											must not be deep enough to reach the 
											midrib.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
														A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
													compound</font><font face="Arial" style="font-size: 13pt" color="#333333">
													leaf 
														is a leaf with a lamina 
											that looks 
														like many small leaves, called 
														leaflets.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											<img border="0" src="images/levela.jpg" width="144" height="105"></font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The major tissue 
											systems present in a leaf are: the 
											epidermis, the mesophyll, and the 
											vascular system.<br>
											&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											epidermis</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which covers the upper and lower 
											surfaces of the leaf, is a waxy outer 
											layer of cells.&nbsp; It 
											serves as the boundary between the 
											leaf's inner cells and the 
											external world. </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The epidermis performs 
											several functions: 1) it protects 
											the leaf against water loss from 
											transpiration, 2) it regulates gas 
											exchange through small pores called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											stomata</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											and 3) it regulates the secretion of metabolic 
											compounds.&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The epidermis is usually transparent 
											because its cells don't have chloroplasts.&nbsp; 
											Its outer surface is coated with a 
											waxy cuticle which prevents water 
											loss. </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											mesophyll</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the inner tissue of the 
											leaf, so it is in between the upper 
											and lower layers of the epidermis. 
											Rich in chloroplasts, it is the 
											primary location of photosynthesis.&nbsp; 
											It is also referred to as </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'chlorenchyma'</font><font face="Arial" style="font-size: 13pt" color="#333333">.<br>
											&nbsp;&nbsp;&nbsp;
											<br>
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											vascular system</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											of the leaf consists of veins, which 
											act as tubes through which water, 
											mineral, and food are transported. The 
											over-all pattern of the veins in a 
											leaf is called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											venation</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp;&nbsp;
											<br>
											A vein consists of a bundle of 
											vascular tissues. Each bundle 
											has clusters of two distinct types 
											of ducts: the xylem and the phloem.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; <br>
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Xylem</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											transports water and 
											minerals (which originated from the 
											roots) into the 
											leaf. On the other hand, </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											phloem</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											transports food (manufactured 
											through photosynthesis) out of 
											the leaf for distribution to other 
											parts of the plant.</font></p>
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