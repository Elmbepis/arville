<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
if (($_SESSION['level'] ?? '') === '') {
    $_SESSION['level'] = 'Easy';
}
?>


<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Dissolving Sugar at Different Temperatures - Experiments - 
SciencePluz.com</title>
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
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="349" cellspacing="0" cellpadding="0" height="141">
													<tr>
														<td background="images/note-title.jpg">
														<p align="center" style="margin-left: 10px; margin-top: 8px; margin-bottom: 0">
														<font face="Arial" style="font-size: 18pt">
														Dissolving Sugar at</font></p>
														<p align="center" style="margin-left: 10px; margin-top: -3px; margin-bottom: 0">
														<font face="Arial" style="font-size: 18pt">
														Different Temperatures</font></p></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;<br>
											We know from experience that 
											sometimes sugar dissolves completely 
											in our drink and sometimes it 
											doesn't.&nbsp; What factors affect 
											whether or not sugar will dissolve 
											in a liquid, such as water?&nbsp; 
											Could the temperature of the water 
											be one of these factors? <br>
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<table border="0" width="605" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/top1.jpg" ></font></td>
												</tr>
												<tr>
													<td background="images/mid1.jpg" width="605">
											<p style="margin:0 30px; " align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											How does the temperature of water 
											affect its ability to dissolve 
											sugar? </font>
											</p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/bot1.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<table border="0" width="605" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/top2.jpg" ></font></td>
												</tr>
												<tr>
													<td background="images/mid2.jpg" width="605">
											<p style="margin:0 30px; " align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											This is where you'll put your 
											hypothesis.&nbsp; A hypothesis is 
											your best guess of what might be the 
											answer to your question above. </font>
											</p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/bot2.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<table border="0" width="605" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/top3.jpg" ></font></td>
												</tr>
												<tr>
													<td background="images/mid3.jpg" width="605">
											<p style="margin:0 30px; " align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800000">
											Materials:</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800000">&nbsp;</font></p>
											<p style="margin: 0 40px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											sugar, cold water, hot (but not too 
											hot!) water, two clear glasses, one 
											powdered milk scoop, one teaspoon for stirring</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800000">
											Procedure:</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800000">&nbsp;
											</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1. Pour some cold water into a 
											glass.</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2. Pour the same amount of hot water 
											into the other glass.&nbsp; Be very 
											careful when pouring the hot water.</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; <br>
											3. Put one scoop of sugar into the cold 
											water.</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4. Stir the mixture with a spoon 
											until the sugar dissolves 
											completely.</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											5. Making sure that you are counting 
											the number of scoops you are putting 
											into the water, repeat steps 3 to 4 
											until the sugar stops dissolving 
											completely in the solution.&nbsp; 
											This is when some of the sugar is 
											left at the bottom of the glass 
											instead of disappearing.</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											6. Repeat steps 4 to 6 on the glass 
											of hot water.</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											7. Record how many scoops you were 
											able to dissolve in the cold water 
											and how many scoops you were able to 
											dissolve in the hot water.<br>
											</font></p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/bot3.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<table border="0" width="605" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/top4.jpg" ></font></td>
												</tr>
												<tr>
													<td background="images/mid4.jpg" width="605" align="left">
											<p style="margin:0 30px; " align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											This is where you'll put the results 
											of your experiment and your analysis 
											of what they mean. </font>
											</p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/bot4.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<table border="0" width="605" cellspacing="0" cellpadding="0" style="margin-left: 0">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
													<img border="0" src="images/top5.jpg" ></font></td>
												</tr>
												<tr>
													<td background="images/mid5.jpg" width="605" align="left">
											<p style="margin:0 30px; " align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											This is where you'll put your 
											conclusions. </font>
											</p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
													</td>
												</tr>
												<tr>
													<td >
<font face="Arial" style="font-size: 13pt">
<img border="0" src="images/bot5.jpg"></font></td>
												</tr>
												</table>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<img border="0" src="images/science-behind.jpg" width="248" height="116"></p>
											<p style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															In a solution, the 
															substance that 
															dissolves is called 
															the
															</font>
															<font face="Arial" style="font-size: 13pt" color="#CC0000">
															'solvent'</font><font face="Arial" style="font-size: 13pt" color="#333333">
															while the substance 
															being dissolved is 
															called the
															</font>
															<font face="Arial" style="font-size: 13pt" color="#CC0000">
															'solute'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp;&nbsp; 
															In our experiment, 
															the solvent is the 
															water and the solute 
															is the sugar.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The </font>
															<font face="Arial" style="font-size: 13pt" color="#CC0000">
															dissolving</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															process has three 
															steps:</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;<br>
															1. The solvent 
															particles pread 
															apart to make room 
															for solute 
															particles. <br>
&nbsp; <br>
															2. The solute 
															particles break away 
															from each other.
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															<br>
															3. The solute 
															particles move 
															between the solvent 
															particles and forces 
															of attraction 
															between the solute 
															and solvent 
															particles pull them 
															together.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Hot water can 
															dissolve more water 
															than cold water 
															because the heat 
															gives the solvent 
															particles a higher
															</font>
															<font face="Arial" style="font-size: 13pt" color="#CC0000">
															kinetic energy</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															that makes them move 
															faster and spread 
															apart farther.&nbsp; 
															This allows them to 
															accommodate more 
															solute particles in 
															between them.&nbsp; 
															Heat also allows the 
															solute particles to 
															break away from each 
															other more easily.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															When&nbsp;a solution 
															already contains so 
															much solute that it 
															can no longer 
															dissolve any 
															additional solute 
															put in it, it is 
															said to be </font>
															<font face="Arial" style="font-size: 13pt" color="#CC0000">
															'saturated'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															already.&nbsp; Any 
															solute added to a 
															saturated solution 
															will just sink at 
															the bottom of the 
															container as 
															undissolved 
															crystals.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">
											<a href="experiments.php">
											<img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; </font></p>
								</div>
								</td>
							</tr>
							<tr>
								<td valign="bottom" background="tutorial-content.jpg">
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