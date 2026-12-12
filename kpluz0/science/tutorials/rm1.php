<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Rocks and Minerals - Tutorials - SciencePluz.com</title>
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
								<font face="Arial" color="#990000" style="font-size: 20pt">What are 
								Rocks</font></span><p style="margin-top: 0px; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 20pt" color="#990000">
								and Minerals?</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We all know what rocks are.&nbsp; We 
											see them everywhere.&nbsp; 
											Rocks are hard objects that 
											we usually find on the 
											ground.&nbsp; They are natural 
											objects.&nbsp; That means that they 
											were not made by man.&nbsp; </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/rocks.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														We all know what rocks 
														are.</font></td>
													</tr>
												</table>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											All rocks are made up of minerals. A&nbsp;</font><font face="Arial" style="font-size: 13pt" color="#800080">mineral</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is a solid material found in nature 
											that did not come 
											from plants or animals that were 
											once living.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Rocks can melt when they become too 
											hot inside the earth.&nbsp; Molten rock that's under the 
											ground is called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'magma.'</font><font face="Arial" style="font-size: 13pt" color="#333333">
											Molten rock that's above the 
											ground is called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'lava.'</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="447" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/lava.jpg" width="205" height="150"></td>
													</tr>
													<tr>
														<td>
														<p align="justify" style="margin-top: 4px">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Lava coming out of a 
														volcano's crater</font></td>
													</tr>
												</table>
												<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											</div>
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Types of Rocks</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Different rocks are formed in 
											different ways.&nbsp; Below are the 
											names and pictures of some rocks.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt">&nbsp;
															</font>
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															&nbsp;
															</font></p>
											<div align="center">
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#800080">
														Examples of ROCKS</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:30px; margin-bottom:5px">
														<img border="0" src="images/other-pics/granite.jpg" width="227" height="173"></td>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:30px; margin-bottom:5px">
														<img border="0" src="images/other-pics/basalt.jpg"></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<font face="Arial" style="font-size: 12pt" color="#800080">
															<span style="font-weight: 700">
															Granite</span></font></td>
														<td align="center" width="50%">
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 12pt">
														Basalt</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														&nbsp;</td>
														<td align="center" width="50%">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:30px; margin-bottom:5px">
														<img border="0" src="images/other-pics/marble.jpg" width="221" height="171"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:30px; margin-bottom:5px">
														<img border="0" src="images/other-pics/quartzite.jpg" width="223" height="173"></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 12pt">
														Marble</font></span></td>
														<td align="center" width="50%">
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 12pt">
														Quartzite</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														&nbsp;</td>
														<td align="center" width="50%">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-top: 30px; margin-bottom: 5px">
														<img border="0" src="images/other-pics/sandstone.jpg" width="219" height="172"></td>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-top: 30px; margin-bottom: 5px">
														<img border="0" src="images/other-pics/limestone.jpg" width="212" height="171"></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 12pt">
														Sandstone</font></span></td>
														<td align="center" width="50%">
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 12pt">
														Limestone</font></span></td>
													</tr>
													</table>
											</div>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											What are gems?</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Gems are rare and 
															precious minerals.&nbsp; 
															Because of their 
															beauty, gems are 
															used to make 
															expensive jewelry.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt">&nbsp;
															</font>
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															&nbsp;
															</font></p>
											<div align="center">
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#800080">
														Examples of GEMS</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:30px; margin-bottom:5px">
														<img border="0" src="images/diamond2.jpg"></td>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:30px; margin-bottom:5px">
														<img border="0" src="images/emerald.jpg"></td>
													</tr>
													<tr>
														<td align="center" width="50%">
															<font face="Arial" style="font-size: 12pt" color="#800080">
															<span style="font-weight: 700">
															Diamond</span></font></td>
														<td align="center" width="50%">
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 12pt">
														Emerald</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														&nbsp;</td>
														<td align="center" width="50%">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:30px; margin-bottom:5px">
														<img border="0" src="images/ruby.jpg"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:30px; margin-bottom:5px">
														<img border="0" src="images/opal.jpg"></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 12pt">
														Ruby</font></span></td>
														<td align="center" width="50%">
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 12pt">
														Opal</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														&nbsp;</td>
														<td align="center" width="50%">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-top: 30px; margin-bottom: 5px">
														<img border="0" src="images/sapphire.jpg"></td>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-top: 30px; margin-bottom: 5px">
														<img border="0" src="images/topaz.jpg"></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 12pt">
														Sapphire</font></span></td>
														<td align="center" width="50%">
														<span style="font-weight: 700">
														<font face="Arial" color="#800080" style="font-size: 12pt">
														Topaz</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														&nbsp;</td>
														<td align="center" width="50%">
														&nbsp;</td>
													</tr>
													<tr>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-top: 30px; margin-bottom: 5px">
														<img border="0" src="images/garnet.jpg"></td>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-top: 30px; margin-bottom: 5px">
														<img border="0" src="images/amethyst.jpg"></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<font face="Arial" style="font-size: 12pt" color="#800080">
															<span style="font-weight: 700">
															Garnet</span></font></td>
														<td align="center" width="50%">
														<font face="Arial" style="font-size: 12pt; font-weight:700" color="#800080">
															Amethyst</font></td>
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