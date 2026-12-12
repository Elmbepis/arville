<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Monocots and Dicots - Tutorials - SciencePluz.com</title>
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
								<font face="Arial" color="#990000" style="font-size: 20pt">Monocots and Dicots</font></span><br/><br/>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															There are two major 
															groups of 
															angiosperms or 
															flowering plants: 
															monocotyledons and 
															dicotyledons.&nbsp; 
															Monocotyledons are 
															also called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															monocots</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															while dicotyledons 
															are also called
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															dicots</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The plant 
															embryo inside a seed has 
															one or two leaves 
															before it comes out 
															of the seed.&nbsp; 
															These leaves are 
															called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'seed leaves'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															or cotyledons.
															Monocots are plants 
															whose seedlings have 
															only one cotyledon. Dicots' 
															seedlings, on the 
															other hand, have two 
															cotyledons. </font></p><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<div align="left">
												<table border="0" width="436" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td width="237">
														<p style="margin-right: 15px">
														<img border="0" src="images/monocot1.jpg" width="227" height="256"></td>
														<td>
														<img border="0" src="images/dicot.jpg" width="228" height="252"></td>
													</tr>
													<tr>
														<td colspan="2">
														<p align="left">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Monocots have only one 
														cotyledon while dicots 
														have two cotyledons</font><font color="#444444" face="Arial"><span style="font-size: 11pt">.</span></font></td>
													</tr>
												</table>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															About one-fourth of 
															all flowering plants 
															are monocots.&nbsp; 
															Many of the crops 
															grown in farms and 
															fields are monocot 
															plants. Examples of&nbsp; 
															monocot food crops 
															are: sugar cane, 
															rice, wheat, corn, 
															garlic, ginger, 
															onion, asparagus, 
															sorghum, oats, rye, 
															and millet. Fruits 
															like banana and 
															pineapple also come 
															from monocots. </font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Other examples of 
															monocot plants are: 
															grasses, lilies, 
															orchids,&nbsp; 
															duckweeds, bamboos, 
															and palms.&nbsp; As 
															you can see, monocot 
															plants come in many 
															forms and sizes.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<div align="left">
												<table border="0" width="436" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/monocots2.jpg" width="503" height="147"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Pineapple</font><font color="#444444" face="Arial"><span style="font-size: 11pt">, 
														banana, coconut, and 
														bamboo are all monocots.</span></font></td>
													</tr>
												</table>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															There are more dicot 
															plants than monocot 
															plants.&nbsp; 
															Many plants with beautiful flowers 
											like rose, daisy, sampaguita, and 
											sunflower are dicots. Many fruits 
											like apples, pears, peaches, mangoes,  
															plums, and 
											papayas come from dicot trees.&nbsp; 
											Peppers, tomatoes, potatoes, cabbages, 
															broccoli, cauliflower, celery, 
															carrots, turnips, beans, 
															peas, soybeans, 
															clovers, parsley, and lettuce are 
											also dicot plants.&nbsp;&nbsp; </font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<div align="left">
												<table border="0" width="436" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/dicots2.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font color="#444444" face="Arial">
														<span style="font-size: 11pt">
														Onion, garlic, and 
														ginger, as well as rose 
														and beans, are all 
														dicots.</span></font></td>
													</tr>
												</table>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
															Morphological 
															Differences</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Monocots and dicots 
															don't just differ in 
															the number of 
															cotyledons in their 
															plant embryos.&nbsp; 
															They have other 
															differences in 
															morphology as shown 
															in the table below.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font><div align="left">
												<table width="580" border="0" cellspacing="0" cellpadding="0" style="border: 1px solid #C0C0C0; margin-left: 80">
													<tr>
														<td width="289" align="center" style="border: 1px solid #C0C0C0" bgcolor="#E6FFE6">
														<p style="margin: 3px">
														<font face="Arial" style="font-size: 12pt" color="#990000">
														<b>MONOCOTS</b> </font>
														</td>
														<td width="289" align="center" style="border: 1px solid #C0C0C0" bgcolor="#E6FFE6">
														<p style="margin: 3px">
														<font face="Arial" style="font-size: 12pt" color="#990000">
														<b>DICOTS</b> </font>
														</td>
													</tr>
													<tr>
														<td align="left" style="border: 1px solid #C0C0C0" bgcolor="#FFFFEA">
														<p style="margin: 3px 8px">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														One cotyledon in embryo</font></td>
														<td align="left" style="border: 1px solid #C0C0C0" bgcolor="#FFFFEA">
														<p style="margin: 3px 8px">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														Two cotyledons in embryo</font></td>
													</tr>
													<tr>
														<td align="left" style="border: 1px solid #C0C0C0" bgcolor="#FFFFEA">
														<p style="margin: 3px 8px">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														Pollen with single 
														furrow or pore </font>
														</td>
														<td align="left" style="border: 1px solid #C0C0C0" bgcolor="#FFFFEA">
														<p style="margin: 3px 8px">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														Pollen with three 
														furrows or pores </font>
														</td>
													</tr>
													<tr>
														<td align="left" style="border: 1px solid #C0C0C0" bgcolor="#FFFFEA">
														<p style="margin: 3px 8px">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														Flower parts come in 
														multiples of 3 </font>
														</td>
														<td align="left" style="border: 1px solid #C0C0C0" bgcolor="#FFFFEA">
														<p style="margin: 3px 8px">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														Flower parts come in 
														multiples of 4 or 5
														</font></td>
													</tr>
													<tr>
														<td align="left" style="border: 1px solid #C0C0C0" bgcolor="#FFFFEA">
														<p style="margin: 3px 8px">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														Major leaf veins are 
														parallel </font></td>
														<td align="left" style="border: 1px solid #C0C0C0" bgcolor="#FFFFEA">
														<p style="margin: 3px 8px">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														Major leaf veins are 
														reticulated </font></td>
													</tr>
													<tr>
														<td align="left" style="border: 1px solid #C0C0C0" bgcolor="#FFFFEA">
														<p style="margin: 3px 8px">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														Stem vascular bundles 
														are scattered </font>
														</td>
														<td align="left" style="border: 1px solid #C0C0C0" bgcolor="#FFFFEA">
														<p style="margin: 3px 8px">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														Stem vascular bundles 
														arranged in a ring </font></td>
													</tr>
													<tr>
														<td align="left" style="border: 1px solid #C0C0C0" bgcolor="#FFFFEA">
														<p style="margin: 3px 8px">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														Fibrous root system</font></td>
														<td align="left" style="border: 1px solid #C0C0C0" bgcolor="#FFFFEA">
														<p style="margin: 3px 8px">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														Taproot system</font></td>
													</tr>
													<tr>
														<td align="left" style="border: 1px solid #C0C0C0" bgcolor="#FFFFEA">
														<p style="margin: 3px 8px">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														Secondary growth absent
														</font></td>
														<td align="left" style="border: 1px solid #C0C0C0" bgcolor="#FFFFEA">
														<p style="margin: 3px 8px">
														<font face="Arial" style="font-size: 11pt" color="#333333">
														Secondary growth often 
														present </font></td>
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