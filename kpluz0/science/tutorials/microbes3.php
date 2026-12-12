<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Microscopic Organisms - Tutorials - SciencePluz.com</title>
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
								<font face="Arial" color="#990000" style="font-size: 20pt">								What are Microscopic Organisms?</font></span>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Microorganisms</font><font face="Arial" style="font-size: 13pt" color="#333333">
															are microscopic 
															organisms, or 
															organisms that are 
															too small to be 
															visible to the naked 
															eye. </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Most microorganisms 
															are </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'unicellular'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															or consisting of 
															just a single cell. 
															Microorganisms that 
															are composed of many 
															cells are referred 
															to as </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'multicellular'</font><font face="Arial" style="font-size: 13pt" color="#333333">
															microorganisms.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Because of their 
															small size, 
															microorganisms are 
															studied or observed 
															using a </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															microscope</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															which is an optical 
															instrument that uses 
															a system of lenses 
															to produce magnified 
															images of small 
															objects.&nbsp; 
															A microscope can 
															magnify objects to hundreds or even  
															thousands of times 
															their actual size. </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="352" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/microscope.jpg" width="164" height="241"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														A microscope produce 
														magnified images of 
														objects. It is used in 
														the study 
														of microorganisms.</font></td>
													</tr>
												</table>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Microorganisms, 
															although very small, 
															exist in incredibly 
															large numbers. They 
															are also very 
															diverse, coming in 
															many different forms 
															and shapes. </font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Microorganisms 
															include all bacteria 
															and archaea, as well 
															as almost all 
															protozoa.&nbsp; They 
															also include some 
															groups of fungi, 
															algae, and even 
															animals such as 
															rotifers. Many 
															non-microscopic 
															plants and animals 
															also have 
															microscopic juvenile 
															stages.</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Microorganisms are 
															so ubiquitous that 
															they are practically 
															found in every 
															corner of the earth.&nbsp; 
															Microorganisms are 
															found not just in 
															all forms of land 
															and water, but in 
															the harshest 
															environments as 
															well.</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															There are 
															microorganisms in 
															very hot springs, on 
															the deep ocean 
															floor, in the 
															atmosphere at high 
															altitudes, and even 
															deep within Earth's 
															crust.</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Microorganisms are 
															regarded by many 
															people as just 
															harmful 
															disease-causing 
															organisms.&nbsp; In 
															reality, 
															microorganisms are 
															an important part of 
															the ecosystem.</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Microorganisms serve 
															as 'decomposers', or 
															organisms that break 
															down organic wastes 
															into substances that 
															can be naturally 
															assimilated back 
															into soil. Many 
															microorganisms also 
															help support life on 
															Earth by retrieving 
															nitrogen from the 
															air and making it 
															available for use by 
															other organisms.&nbsp; 
															This process is 
															called</font><font face="Arial" style="font-size: 13pt; " color="#800080"> 
											'nitrogen fixing'</font><font face="Arial" style="font-size: 13pt; " color="#333333">. &nbsp;Microorganisms are also used in the 
											production of different kinds of food 
											and beverages and play an important 
															role in scientific 
															research.</font></p>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt; " color="#333333">
															Microorganisms are also 
															called </font>
															<font face="Arial" style="font-size: 13pt; " color="#800080">
															'microbes'</font><font face="Arial" style="font-size: 13pt; " color="#333333"> 
															or </font>
															<font face="Arial" style="font-size: 13pt; " color="#800080">
															'germs'</font><font face="Arial" style="font-size: 13pt; " color="#333333">, 
															although these terms 
															are often associated 
															with the 
															disease-causing 
															microorganisms.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<div align="left">
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">
															The study of 
												microorganisms is called </font>
												<font face="Arial" style="font-size: 13pt" color="#800080">
															'microbiology'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
												so scientists who specialize in 
												the study of microorganisms are 
												called </font><font face="Arial" style="font-size: 13pt" color="#800080">
															'microbiologists'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
												Microbiology was ushered in by 
												Antonie van Leeuwenhoek's 
												discovery of microorganisms in 
												1675 using a microscope that he 
												designed and built on his own.</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 20pt" color="#990000">
											Types of Microorganisms</font></span></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Most people can only 
															think of bacteria 
															and viruses if asked 
															for examples of 
															microorganisms. 
															There are, in fact, 
															many other 
															kinds of 
															microorganisms.&nbsp;&nbsp; </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Although some 
															microbiologists 
															consider </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															viruses</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															as microorganisms, 
															many scientists 
															disagree with this 
															notion, citing the 
															fact that viruses 
															can not be 
															considered as living 
															organisms.&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															For a thing to be 
															considered as 
															'alive', it must be 
															able to reproduce on 
															its own.&nbsp; 
															Viruses can not do 
															this without using 
															the cells of their 
															host. As such, many 
															scientists 
															disqualify viruses 
															from being 
															microorganisms.
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Most microorganisms 
															are </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'prokaryotes'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
															Prokaryotes are very 
															simple organisms 
															whose cells don't 
															have a defined 
															nucleus that's 
															enclosed by a 
															membrane.&nbsp; 
															Organisms that are 
															not prokaryotic are 
															called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'eukaryotes'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
															Plants and animals 
															have cells that 
															possess a 
															membrane-bound 
															nucleus, so they are 
															examples of 
															eukaryotes.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Discussed below are 
															the common kinds of 
															microorganisms.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<b>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Bacteria</font>
											</b>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Bacteria</font><font face="Arial" style="font-size: 13pt" color="#333333">
															are prokaryotic 
															unicellular 
															microorganisms that 
															practically exist 
															everywhere. Bacteria 
															are so diverse that 
															they constitute a 
															large domain in 
															biology's taxonomy 
															system, i.e., Domain 
															Bacteria.&nbsp; </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The 
															study of bacteria is 
															known as 
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'bacteriology'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
															Most bacteria have 
															not yet been 
															characterized by 
															bacteriologists. </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															A typical bacterium 
															just measures a few 
															microns in length.&nbsp; 
															One micron is the 
															same as one 
															micrometer, or one 
															millionth of a 
															meter.&nbsp; It has 
															been estimated that 
															a gram of soil can 
															contain 40 million 
															bacterial cells 
															while a milliliter 
															of fresh water can 
															have a million 
															bacterial cells.&nbsp; </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Bacteria are very 
															abundant on Earth.&nbsp; 
															In fact, they are so 
															numerous that, 
															despite their very 
															small size, their 
															total biomass 
															exceeds the combined 
															biomass of plants 
															and animals.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Bacteria have 
															adapted to almost 
															all kinds of 
															environment here on 
															Earth. They thrive 
															in inhospitable 
															places such as 
															hydrothermal vents, 
															cold seeps on the 
															ocean floor, and 
															even the Mariana 
															Trench (the deepest 
															part of the ocean). 
															They have also been 
															found in rocks that 
															are thousands of 
															feet under land or 
															water.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Many people have an 
															aversion to bacteria 
															because several 
															species of bacteria 
															are pathogenic, 
															i.e., they cause 
															infectious diseases 
															including cholera, 
															syphilis, anthrax, 
															and leprosy. </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Certain bacteria are 
															beneficial to man. In 
															industry, for 
															example, bacteria 
															are important in 
															sewage treatment and 
															in breaking down oil 
															spills. Bacteria are 
															also used in the 
															production of cheese 
															and yogurt through 
															fermentation, as 
															well as the recovery 
															of gold, palladium, 
															copper, and other 
															metals in the mining 
															sector. </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">There are three 
															main groups of bacteria 
															based on their 
															shapes: cocci, bacilli, and 
															spirilla.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Cocci</font><font face="Arial" style="font-size: 13pt" color="#333333">
															are bacteria 
															that are spherical 
															in shape.&nbsp;&nbsp; </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Bacilli</font><font face="Arial" style="font-size: 13pt" color="#333333">
															are bacteria that 
															are shaped like a 
															rod or a stick.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Spirilla </font>
															<font face="Arial" style="font-size: 13pt" color="#333333">
															are 
															bacteria that are 
															spiral in shape.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/bacteria.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Cocci (left) look like 
														spheres; Bacilli (center) 
														look like rods; Spirilla 
														(right) are 
														spiral-shaped.</font></td>
													</tr>
												</table>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Bacteria differ from each other in 
											many other ways aside from their 
											shapes. For example, some types of 
											bacteria thrive in colonies while 
											others live in a solitary manner.</font></p>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">Some bacteria just 
											remain in one place 
											while others are mobile.&nbsp; For 
											example, some bacteria use a 
											whip-like tail 
											called a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'flagellum'</font><font face="Arial" style="font-size: 13pt" color="#333333">
											to help them 
											swim.&nbsp; Other bacteria secrete 
											slimy substances that let them glide 
											along a surface in order to move 
											from place to place.<br>
&nbsp;
&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Some bacteria require oxygen in 
											order to live. 
											They are called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'aerobic'</font><font face="Arial" style="font-size: 13pt" color="#333333">
											bacteria. Other bacteria live in 
											places with no oxygen.&nbsp; They 
											are called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'anaerobic'</font><font face="Arial" style="font-size: 13pt" color="#333333">
											bacteria.&nbsp; There are also 
											bacteria that can live with or 
											without oxygen.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Different bacteria get nourished in 
											different ways. Some bacteria can 
											produce their own food and are 
											classified as </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'autotrophs'</font><font face="Arial" style="font-size: 13pt" color="#333333">. Other bacteria 
											just consume the parts or wastes of 
											other organisms and are classified 
											as </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'heterotrophs'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp;&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											One type of autotrophic bacteria are called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'cyanobacteria'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											They are different from other 
											bacteria because they manufacture their 
											food through </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'photosynthesis'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											This is also how plants make their 
											own food.&nbsp; Cyanobacteria are 
											blue-green in color.&nbsp; This is 
											the reason why they used to be 
											called 'blue-green algae'.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/cyanobac.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Cyanobacteria or 
														blue-green algae</font></td>
													</tr>
												</table>
											</div>
											<div align="left">
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">Archaea</font></span><br/></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Archaea are prokaryotic unicellular microorganisms that are 
											very similar to bacteria.&nbsp; In 
											fact, scientists once thought that 
											they are a type of bacteria. They 
											are now, however, grouped under 
											their own domain in biology's 
											taxonomy system, i.e., Domain 
											Archaea.&nbsp; <br>
											&nbsp;&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Archaea are similar to bacteria in 
											shape and size.&nbsp; Like bacteria, 
											an individual archaeon consists of 
											just one very simple cell that 
											doesn't have a nucleus.&nbsp; However, some parts of 
											the cells of archaea differ from 
											those of bacteria.&nbsp; Also, 
											archaea don't exhibit the ability of 
											certain bacteria to form spores and 
											remain dormant for years.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Archaea live in extreme environments where other 
											organisms will not survive. They 
											are found in hot geysers, volcano 
											craters, very salty lakes, and on 
											the ocean floor. Archaea are able to survive these extreme 
											conditions due to their special physiology, 
											i.e., they synthesize different enzymes 
											that keep their cells from being 
											destroyed by high temperatures or by 
											salty or acidic water.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">Archaea 
											may be divided into four groups 
											based on their habitats:<br>
											1) methanogens - archaea that live 
											in anoxic environments (environments 
											with little or no oxygen) and 
											produce methane<br>
											2) halophiles - archaea that live in 
											very salty environments<br>
											3) thermophiles - archaea that live 
											in extremely high temperatures<br>
											4) cryophiles - archaea that live in 
											extremely low temperatures</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Different types of archaea derive 
											energy for their metabolism from 
											different sources of energy 
											including hydrogen gas, carbon 
											dioxide, and sulphur. Some archaea 
											absorb sunlight and use it to 
											produce adenosine triphosphate 
											(ATP), which they use as a source of 
											energy.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/archaea.jpg" width="235" height="162"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														An example of archaea</font></td>
													</tr>
												</table>
											</div>
											<div align="left">
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="center">
												<span style="font-weight: 700">
												<font face="Arial" style="font-size: 16pt" color="#990000">Algae</font></span><br/>
												</p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p></div>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#800080">
												Algae</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
												are a large group of simple, 
												aquatic, and eukaryotic 
												organisms. Some of them may be 
												considered as real plants, but 
												most of them are just plant-like organisms.&nbsp; Many 
												of them are not microscopic and 
												are therefore not considered as 
												'microorganisms'.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Microscopic algae are called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'phytoplankton'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											Phytoplankton are single-celled 
											or unicellular organisms.&nbsp; They are like 
											plants because they are green in 
											color and&nbsp; can manufacture their own 
											food through photosynthesis.&nbsp; 
											However, phytoplankton differ from 
											real plants in the sense that they don't have 
											true roots, stems, and leaves.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Some phytoplankton 
															live in bodies of 
															saltwater like seas 
															and oceans. Others 
															live in bodies of 
															freshwater like 
															lakes and ponds. 
															They all live in the 
															upper parts of the 
															water where sunlight 
															can reach them 
															because they need 
															sunlight to conduct 
															photosynthesis.<br>
&nbsp;
&nbsp; </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Even if 
															phytoplankton are 
															very small, there 
															are lots and lots of 
															them on Earth.&nbsp; 
															In fact, much of the 
															oxygen in the air 
															that we breathe come 
															from them.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">Fungi</font></span><br/>
											</p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Fungi</font><font face="Arial" style="font-size: 13pt" color="#333333">
											are eukaryotic organisms that look like plants, 
											but they are not plants.&nbsp; 
											Unlike plants, fungi are not 
											autotrophs because they can not 
											manufacture their own food.&nbsp; To live, they 
											must feed on the decaying remains of dead 
											plants and animals. Fungi are 
											therefore examples of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'saprotrophs'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which are organisms that live on 
											dead organic matter.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Like algae, not all fungi are 
											microscopic.&nbsp; For example, 
											mushrooms are fungi, but they are 
											not microscopic.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Yeasts and molds are examples of 
											fungi that are microscopic.&nbsp; 
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Yeasts</font><font face="Arial" style="font-size: 13pt" color="#333333">
											are single-celled microorganisms 
											whose oval cell reproduces by 
											fission or budding. Yeasts are 
											capable of converting sugar into 
											alcohol and carbon dioxide, which is 
											why they are used in the production 
											of certain foods and alcoholic 
											beverages.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Molds</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											grow in the form of thin branches or 
											filaments 
											called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'hyphae'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp;The 
											vegetative part of molds, called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'mycelium'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											consists of a mass of hyphae. 
											Molds are therefore multicellular 
											microorganisms.&nbsp; That means 
											they are made up of more than one 
											cell.
											As molds grow in large numbers, they 
											become visible.&nbsp; The green-and-white 
											stuff that we see on old bread are 
											actually molds.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/fungi2.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Yeast (left) and mold 
														(right) are microscopic 
														fungi.</font></td>
													</tr>
												</table>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Some types of fungi are parasites 
											that attack other 
											organisms in order to live.&nbsp; 
											Such fungi can cause diseases in 
											humans, animals, or plants. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">Protozoa</font></span><br/>
											</p>
											<font . They 
											make up the largest group of 
											organisms in the world. Some types 
											of protozoa can make their own food, 
											while others need to feed on other 
											organisms. Some live in colonies 
											while some live alone.</font>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p></font>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Protozoa</font><font face="Arial" style="font-size: 13pt" color="#333333">
											are unicellular eukaryotic microorganisms 
											that are usually aerobic, i.e., most 
											of them need oxygen in order to 
											live.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Protozoa, which are neither plants nor 
											animals, are sometimes referred to 
											as </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'protists'</font><font face="Arial" style="font-size: 13pt" color="#333333">. They 
											make up the largest group of 
											organisms in the world. Some 
											protozoa live in colonies 
											while others live solitarily.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Some types 
											of protozoa are autotrophic, i.e., 
											they can produce their own food. Other 
											types are heterotrophic, and 
											therefore need to feed on other 
											organisms. Heterotrophic protozoa 
											consume bacteria, so they play an 
											important role in controlling 
											biomass. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Presented below are 
											some common protozoa.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
												Amoebas</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Amoebas are 
															unicellular protozoa 
															that don't have a 
															definite shape. An 
															amoeba's cell has 
															organelles and 
															cytoplasm that are 
															enclosed by a cell 
															membrane. </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															&nbsp;</p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Amoebas are 
															heterotrophs that 
															consume their food 
															through </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'phagocytosis'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															i.e., by engulfing it with 
															their body and then 
															ingesting or 
															swallowing it.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Amoebas move using
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'pseudopodia'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															or 'false feet'. 
															Pseudopodia are 
															formed by the amoeba 
															by throwing out its 
															cytoplasm, followed 
															by its endoplasm 
															flowing inward.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Amoebas, like other 
															unicellular 
															eukaryotic 
															organisms, reproduce 
															asexually via </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															mitosis</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															wherein the cell 
															splits into two 
															genetically 
															identical daughter 
															cells.&nbsp; Note 
															that mitosis 
															involves nuclear 
															division, so it is 
															different from 
															binary fission which 
															is how unicellular 
															prokaryotes (those 
															without a nucleus) 
															reproduce.&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/amoeba.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Amoebas have no definite 
														shapes.</font></td>
													</tr>
												</table>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											</div>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
												Flagellates</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Flagellates are protozoa 
															that have one or 
															more flagella.&nbsp; 
															A</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
															'flagellum'</font><font face="Arial" style="font-size: 13pt" color="#333333"> is a 
															hair-like tail 
															that can move like a whip.&nbsp; 
															Flagellates use 
															their flagella for 
															swimming and for 
															sensing their 
															surroundings.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Euglena</font><font face="Arial" style="font-size: 13pt" color="#333333"> are 
															microscopic protozoa 
															that have a 
															flagellum.&nbsp; It 
															is therefore an 
															example of a 
															flagellate. Euglena are 
															different from other 
															protozoa because 
															they have plant-like 
															characteristics.&nbsp;
															For example, they 
															also have 
															chlorophyll.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
												Ciliates</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Ciliates are protozoa 
															that have numerous cilia. 
															Cilia are 'hairs'&nbsp; 
															that ciliates use 
															for swimming.&nbsp; 
															Ciliates are 
															therefore good 
															swimmers.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/protozoa1.jpg" width="327" height="205"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														A flagellate (left) has 
														a whip-like tail while a 
														ciliate 
														(right) has tiny 
														hair-like 'cilia'.</font></td>
													</tr>
												</table>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">Sporozoa</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															&nbsp;</p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Sporozoa are 
															single-celled 
															protozoa that can 
															not move.&nbsp; They 
															are also parasites.&nbsp; 
															For example, the 
															parasite that causes 
															malaria is a 
															sporozoan.</font></p>
											<div align="left">
												<font . They 
											make up the largest group of 
											organisms in the world. Some types 
											of protozoa can make their own food, 
											while others need to feed on other 
											organisms. Some live in colonies 
											while some live alone.</font>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="center">
												<span style="font-weight: 700">
												<font face="Arial" style="font-size: 16pt" color="#990000">Other</font></span></p>
												<p style="margin-bottom: 0; margin-top:-5px" align="center">
												<span style="font-weight: 700">
												<font face="Arial" style="font-size: 16pt" color="#990000">Microorganisms</font></span><br/>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p></font>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Rotifers</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Rotifers</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															are very tiny 
															multicellular 
															aquatic animals 
															whose heads have a 
															crown of cilia 
															called the</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
															'corona'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															which they 
															use for 
															swimming. When a 
															crown of cilia is 
															moving, it looks like 
															a spinning 
															wheel. They also 
															use this crown to 
															put food into their 
															mouth. </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Most rotifers are 
															around 0.1-0.5 
															millimeters long. 
															Because they are 
															very small, most 
															people are not 
															familiar with 
															them, but they are 
															some of the most 
															interesting 
															microorganisms to 
															observe. </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The bodies of 
															rotifers, which come 
															in many different 
															shapes, are 
															transparent so one 
															can easily watch all 
															their organs.&nbsp; 
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/rotifers.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 0">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Examples of rotifers</font></td>
													</tr>
												</table>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Flatworms</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Flatworms are simple 
															animals with soft, 
															flat bodies. Their 
															bodies are covered 
															with tiny cilia. 
															They swim by beating 
															these cilia.<br>
&nbsp;<br>
															Flatworms have a 
															head with one or 
															more pairs of simple 
															eyes.&nbsp; They are 
															found in bodies of 
															water like ponds. 
															Some flatworms like 
															the flukes and 
															tapeworms are 
															parasites that live 
															inside other 
															animals.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/flatworms.jpg" width="274" height="214"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Examples of microscopic 
														flatworms</font></td>
													</tr>
												</table>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Roundworms</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Roundworms are made 
															up of a 
															very large number of 
															colorless 
															worm-like animals.&nbsp; 
															Their bodies are not 
															flat but cylindrical. 
															They are also shaped 
															like the letter 'S'.&nbsp;&nbsp; </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Roundworms are found 
															almost everywhere. 
															They live not only 
															in bodies of water 
															but also in soil. 
															Some of them are 
															parasites that live 
															inside other 
															organisms. </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Roundworms are 
															active animals. They 
															are useful in 
															breaking down wastes 
															in the soil and at 
															the bottom of bodies 
															of water. </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/roundworms.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Microscopic roundworms</font></td>
													</tr>
												</table>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Microscopic Crustaceans</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Crustaceans are 
															animals with 
															appendages that are 
															segmented, i.e., divided into 
															sections. They also 
															have an exoskeleton. Crabs 
															and lobsters are 
															examples of 
															crustaceans. </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Many crustaceans are 
															microscopic.&nbsp; 
															Most of them live in 
															bodies of water.&nbsp; 
															An example of a 
															'microscopic' 
															crustacean is the 
															water flea.&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Water fleas are not 
															really microscopic 
															because you can see 
															them in the water 
															with your naked 
															eyes.&nbsp; However, 
															you'll need a 
															microscope if you 
															want to inspect the 
															different parts of 
															its body closely.&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/daphnia.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Daphnia or water flea</font></td>
													</tr>
												</table>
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