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
								<font face="Arial" color="#990000" style="font-size: 20pt">								
								What are Microscopic Organisms?</font></span>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Microscopic 
															organisms</font><font face="Arial" style="font-size: 13pt" color="#333333">
															are living things 
															that are so small 
															that we can not see 
															them with our own 
															eyes.&nbsp; People 
															can only see them 
															using a special 
															instrument called a 
															'microscope'.&nbsp; 
															This is why they are 
															called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'microscopic'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															A </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															microscope</font><font face="Arial" style="font-size: 13pt" color="#333333">
															is an instrument 
															that makes things 
															look much, much 
															bigger than they 
															really are.&nbsp; 
															Making very small 
															things look much 
															bigger is called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'magnifying'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
															A microscope can 
															magnify small things 
															a hundred or even a 
															thousand times. </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Microscopic 
															organisms are also 
															called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'microorganisms'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															or </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'microbes'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
															Microorganisms that 
															cause diseases are 
															usually called
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'germs'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="318" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/microscope.jpg" width="164" height="241"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														A microscope makes 
														things look bigger so 
														you can use it to study 
														microorganisms.</font></td>
													</tr>
												</table>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Most microorganisms 
															have only one cell.&nbsp;
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															Cells </font>
															<font face="Arial" style="font-size: 13pt" color="#333333">
															are the building 
															blocks of living 
															things.&nbsp; Larger 
															animals like people 
															are made up of 
															trillions of cells.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Microorganisms that 
															have only one cell 
															are called </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'single-celled'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															or </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'unicellular'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
															Those that are made 
															up of more than one 
															cell are called
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'multicellular'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp;&nbsp;
											<br>
											Microorganisms can be found almost 
											everywhere on 
											the planet.&nbsp; They are found in 
											all kinds of soil and bodies of 
											water. They are in hot 
											springs, the deepest parts of the 
											ocean, and even high up in the sky 
											and deep inside Earth's crust.&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Microorganisms are 
											important and useful.&nbsp; They 
											help keep the environment clean by 
											breaking down the remains of dead 
											plants and animals.&nbsp; They also 
											help support life on Earth by 
											getting nitrogen from the air and 
											making it more available to the 
											living things that use it.&nbsp; 
											This is called</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											'nitrogen fixing'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Microorganisms are also used in the 
											production of different kinds of food 
											and drinks. They are also important 
											in scientific experiments.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The study of 
															microorganisms is 
															called
											</font><font face="Arial" style="font-size: 13pt" color="#800080">
															'microbiology'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
															Scientists who study 
															microorganisms are 
															called
											</font><font face="Arial" style="font-size: 13pt" color="#800080">
															'microbiologists'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
															The first 
															microbiologist is Antonie 
															van Leeuwenhoek. He 
															was the first to 
											discover microorganisms in 1675 
											using a microscope that he built.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<b>
											<font face="Arial" style="font-size: 20pt" color="#990000">
											Types of Microorganisms</font><font face="Arial" style="font-size: 20pt">
											</font>
											</b>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															There are many, many 
															kinds of 
															microorganisms.&nbsp;&nbsp; 
															Bacteria are 
															microorganisms that 
															we often hear about 
															because they can 
															make people sick.&nbsp; 
															But not all bacteria 
															are harmful.&nbsp; 
															Some bacteria are 
															useful to people.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															We also often hear 
															about </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'viruses'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
															They are also 
															microscopic things 
															that make people 
															sick.&nbsp; But 
															viruses are very 
															different from 
															bacteria.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Scientists say that 
															viruses are not 
															alive because they 
															can not multiply by 
															themselves.&nbsp; 
															Because they are not 
															alive, they are not 
															really considered as 
															microorganisms.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Let's look at some 
															of the many kinds of 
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
															are very simple 
															microorganisms.&nbsp; 
															They only have one 
															cell.&nbsp; Their 
															single cell is also 
															very simple. Unlike 
															the cells of plants 
															and animals, the 
															cell of a bacterium 
															does not have a 
															nucleus. </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															There are three 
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
															that are shaped like 
															a sphere or a ball.&nbsp;&nbsp; </font></p>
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
															bacteria that have a 
															spiral shape.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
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
														balls; Bacilli (center) 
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
											shapes.</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Some types of bacteria live in 
											colonies while others live alone.
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Some bacteria just stay in one place 
											while others can move.&nbsp; For 
											example, some bacteria use a tail 
											called a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'flagellum'</font><font face="Arial" style="font-size: 13pt" color="#333333">
											to help them 
											swim.&nbsp; Other bacteria secrete 
											slimy substances that let them glide 
											along a surface.<br>
&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Some bacteria need oxygen to live. 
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
											make their own food. Other bacteria 
											just eat the parts or wastes of 
											other organisms. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											One type of bacteria that can make 
											their own food are called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'cyanobacteria'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											They are different from other 
											bacteria because they make their 
											food through </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'photosynthesis'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											This is also how plants make their 
											own food.&nbsp; Cyanobacteria are 
											blue-green in color.&nbsp; This is 
											the reason why they used to be 
											called 'blue-green algae'.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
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
												<font face="Arial" style="font-size: 13pt" color="#333333">Archaea are microorganisms that are 
											very similar to bacteria.&nbsp; In 
											fact, people once thought that they 
											are a 
											type of bacteria. Many scientists 
											now believe that they are different 
											from bacteria. <br>&nbsp;&nbsp;&nbsp;&nbsp; 
												</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">Archaea are similar to bacteria in 
											shape and size.&nbsp; Like bacteria, 
											archaea are also single-celled.&nbsp; 
											They also have simple cells with no 
											nuclei.&nbsp; However, some parts of 
											the cells of archaea differ from 
											those of bacteria.&nbsp; </font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
												</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">Archaea live in places where other 
											living things will not survive. They 
											are found in hot geysers, volcano 
											craters, very salty lakes, and on 
											the ocean floor. </font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
												<div align="left">
													<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
														<tr>
															<td>
															<img border="0" src="images/archaea.jpg" width="235" height="162"></td>
														</tr>
														<tr>
															<td>
															<p align="justify" style="margin-top: 4px">
															<font face="Arial" style="font-size: 11pt" color="#444444">An example of archaea</font></td>
														</tr>
													</table>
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
												<font face="Arial" style="font-size: 13pt" color="#800080">Algae</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
												are a large group of plant-like organisms 
												that live in water.&nbsp; Some 
												algae are so plant-like that 
												biologists consider them as real 
												plants. Many 
												types of algae are not microscopic 
												though. These, therefore, 
												are not considered as 
												'microorganisms'.</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
												</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">Microscopic algae are called 
												</font>
												<font face="Arial" style="font-size: 13pt" color="#800080">'phytoplankton'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											Phytoplankton are single-celled 
											organisms.&nbsp; They are like 
											plants because they are green in 
											color and&nbsp; can make their own 
											food through photosynthesis.&nbsp; 
											However, phytoplankton differ from 
											real plants because they don't have 
											true </font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">roots, stems, and leaves.</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
												</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">Some phytoplankton 
															live in bodies of 
															saltwater like seas 
															and oceans. Others 
															live in bodies of 
															freshwater like 
															lakes and ponds. 
															They all live in the 
															upper parts of the 
															water where sunlight 
															can reach them.&nbsp; 
															They need sunlight 
															for making their own 
															food.<br>&nbsp; 
												</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">Even if 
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
												<font face="Arial" style="font-size: 13pt" color="#800080">Fungi</font><font face="Arial" style="font-size: 13pt" color="#333333">
											are organisms that look like plants, 
											but they are not plants.&nbsp; 
											Unlike plants, fungi can not make 
											their own food.&nbsp; To live, they 
											must feed on the remains of dead 
											plants and animals.</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">Like algae, not all fungi are 
											microscopic.&nbsp; For example, 
											mushrooms are fungi, but they are 
											not microscopic.</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">Yeasts and molds are examples of 
											fungi that are microscopic.&nbsp; 
											Yeasts are single-celled 
											microorganisms.&nbsp; </font>
												<font face="Arial" style="font-size: 13pt" color="#800080">Molds</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											grow in the form of thin branches 
											called </font>
												<font face="Arial" style="font-size: 13pt" color="#800080">'hyphae'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											Molds are therefore multicellular 
											microorganisms.&nbsp; That means 
											they are made up of more than one 
											cell.</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">As molds grow in large numbers, they 
											become visible.&nbsp; The greenish 
											stuff that we see on old bread are 
											molds.</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
												<div align="left">
													<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
														<tr>
															<td>
															<img border="0" src="images/fungi2.jpg"></td>
														</tr>
														<tr>
															<td>
															<p align="justify" style="margin-top: 4px">
															<font face="Arial" style="font-size: 11pt" color="#444444">Yeast (left) and mold 
														(right) are microscopic 
														fungi.</font></td>
														</tr>
													</table>
													<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
													<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
													</font></p></div>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">Some types of fungi are parasites. 
											That means they need to harm other 
											organisms in order to live.&nbsp; 
											Such fungi can cause diseases in 
											humans, animals, or plants. </font>
												</p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">Some fungi are useful.&nbsp; They 
											can be used to produce certain foods 
											and medicines.</font></p>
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
												</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font style="font-size: 13pt" color="#800080" face="Arial">
												Protozoa</font><font style="font-size: 13pt" color="#333333" face="Arial"> 
												are single-celled 
												microorganisms.&nbsp; Unlike bacteria 
												and archaea, the cells of 
												protozoa have a nucleus.</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font style="font-size: 13pt" color="#333333" face="Arial">
												&nbsp; </font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font style="font-size: 13pt" color="#333333" face="Arial">
												Protozoa are neither plants nor 
												animals. They make up the 
												largest group of organisms in 
												the world. Some types of 
												protozoa can make their own 
												food, while others need to feed 
												on other organisms. Some live in 
												colonies while some live alone.</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font style="font-size: 13pt" color="#333333" face="Arial">
												&nbsp; </font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font style="font-size: 13pt" color="#333333" face="Arial">
												There are many, many kinds of 
												protozoa.&nbsp; Let's take a look at 
												some of them.</font></p>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">Amoebas</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">Amoebas are protozoa 
															that can change 
															their shape. They 
															eat their food by 
															surrounding it with 
															their body and then 
															swallowing it.</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
												<div align="left">
													<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
														<tr>
															<td>
															<img border="0" src="images/amoeba.jpg"></td>
														</tr>
														<tr>
															<td>
															<p align="justify" style="margin-top: 4px">
															<font face="Arial" style="font-size: 11pt" color="#444444">Amoebas have no definite 
														shapes.</font></td>
														</tr>
													</table>
													<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
													<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
													</font></p></div>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">Flagellates</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">Flagellates are protozoa 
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
												<font face="Arial" style="font-size: 13pt" color="#800080">Euglena</font><font face="Arial" style="font-size: 13pt" color="#333333"> are 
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
												<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">Ciliates</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
												</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">Ciliates are protozoa 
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
															<font face="Arial" style="font-size: 11pt" color="#444444">A flagellate (left) has 
														a whip-like tail while a 
														ciliate 
														(right) has tiny 
														hair-like 'cilia'.</font></td>
														</tr>
													</table>
													<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
													<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
													</font></p></div>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
												<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">Sporozoa</font></p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">&nbsp;</p>
												<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
												<font face="Arial" style="font-size: 13pt" color="#333333">Sporozoa are 
															single-celled 
															protozoa that can 
															not move.&nbsp; They 
															are also parasites.&nbsp; 
															For example, the 
															parasite that causes 
															malaria is a 
															sporozoan.</font></p>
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
												</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Rotifers</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Rotifers 
															are very tiny animals 
															that live in water 
															and whose heads have a 
															crown of cilia. They 
															use their cilia to 
															swim. When they are 
															moving, this crown 
															of cilia looks like 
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
															Rotifers are made up 
															of many cells. 
															Because they are 
															very small, most 
															people don't know 
															them. They are about 
															the same size as 
															some single-celled 
															microorganisms.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The bodies of 
															rotifers are 
															transparent so one 
															can easily watch all 
															their organs.&nbsp; 
															Rotifers have many 
															different body 
															shapes.&nbsp;</font></p>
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
															flat but rounded. 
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
															animals with arms 
															and legs that are 
															divided into 
															sections. They also 
															have a skeleton on 
															the outside. Crabs 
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
															eyes.&nbsp; But 
															you'll need a 
															microscope if you 
															want to see the 
															different parts of 
															its body.&nbsp;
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