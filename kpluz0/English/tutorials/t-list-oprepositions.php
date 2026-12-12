<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>




<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>The Point Plotting Theorem - EnglishPluz.com</title>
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

<body background="../../images/bluetop-bg.jpg" style="background-repeat: repeat-x; background-position: top left;" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg', /*url*/'images/backb.jpg')">

<div align="center">

<table width="900"><tr><td height="100">
	<div align="center">
		<table border="0" width="900" cellspacing="0" cellpadding="0">
			<tr>
				<td width="193" height="100" valign="top">
				<a href="../modules/english-menu.php">
				<img border="0" src="../../images/header-logo.jpg"></a></td>
				<td width="133" valign="top">
										<a href="/how-to-use-kpluz.php">
										<img border="0" id="img1" src="../../images/header1a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img1',/*url*/'../../images/header1c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img1',/*url*/'../../images/header1b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="/bluebars_student.php">
										<img border="0" id="img2" src="../../images/header2a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img2',/*url*/'../../images/header2c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img2',/*url*/'../../images/header2b.jpg')"></a></td>
				<td width="133" valign="top">
										<a href="/programs.php">
										<img border="0" id="img3" src="../../images/header3a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img3',/*url*/'../../images/header3c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img3',/*url*/'../../images/header3b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/community.php">
										<img border="0" id="img4" src="../../images/header4a.jpg" alt="Button Text" fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4a.jpg')" onmousedown="FP_swapImg(1,0,/*id*/'img4',/*url*/'../../images/header4c.jpg')" onmouseup="FP_swapImg(0,0,/*id*/'img4',/*url*/'../../images/header4b.jpg')"></a></td>
				<td width="134" valign="top">
										<a href="/contact.php">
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
								<td valign="bottom" >
								<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table110">
									<tr>
										<td height="64" valign="bottom" background="../../images/lessons-gen-content.jpg">
										<p align="center" style="margin-top: 50px; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										List of Preposition </font></span></p>
										
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; &nbsp;&nbsp;
											</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Prepositions can only be learnt by memory; unfortunately there is no method or particular way to recognize and learn them. To help you with memorizing the different prepositions, here is a list of common prepositions.</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333"><strong>Simple Prepositions </strong></font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<strong>&nbsp; </strong></font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">For</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">By</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">At</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">On</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Of</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Off</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">To</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">&nbsp;</p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333"><strong>Double Prepositions </strong></font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<strong>&nbsp; </strong></font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Into</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Onto</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Upto</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">From Behind</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">From Beneath</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Out Of </font> </p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Upon</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">&nbsp;</p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333"><strong>Compound Prepositions </strong></font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<strong>&nbsp; </strong></font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Across</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Along</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Beside</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Behind</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Before</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Without</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Inside </font> </p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">&nbsp;</p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333"><strong>Participle Prepositions </strong></font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<strong>&nbsp; </strong></font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Concerning</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Notwithstanding</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Pending</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">During</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Given</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Failing</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Excluding</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">&nbsp;</p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333"><strong>Phrase Prepositions </strong></font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<strong>&nbsp; </strong></font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">At high speed</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">By all means</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">For a change</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">In accordance with</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">On a journey</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">Out of curiosity</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0"><font face="Arial" style="font-size: 13pt" color="#333333">To the best of </font>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt">
											<a href="home-tutorials.php">
											<img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></a></font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<p style="margin: 0 80px">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font>
										</div>
										</td>
									</tr>
								</table>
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
        	<a href="../modules/english-menu.php"><font color="#FFFFFF">KPluz.com</font></a></font></b><font face="Arial" color="#FFFFFF">. All Rights Reserved.</font></span></font></p>
				</td>
			</tr>
			</table>
	</div>
</div>

</body>

</html>