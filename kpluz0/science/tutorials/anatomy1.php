<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>The Human Body - Tutorials - SciencePluz.com</title>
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
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<br/><br/>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 20pt" color="#990000">
											Parts of the Human Body</font></span><br/><br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 110px; margin-right: 100px; margin-top: 25px; margin-bottom:20px">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											<img border="0" src="images/body-parts.jpg"></font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Our Sense
											Organs</font></span><br/>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'Sense organs'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are the organs that we use for sensing.&nbsp; 
											Sensing means being aware 
											of what is going on in our 
											surroundings.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We have five senses: sight (for 
											seeing), hearing, smell, touch, and 
											taste.&nbsp;Our sense organs for 
											these senses are our eyes, ears, 
											nose, tongue, and skin.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Being able to sense our surroundings 
											lets us learn a lot about it. We can then move 
											around and do things properly and 
											safely.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/eyes2.jpg" width="261" height="166"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
														We use our eyes for 
														seeing.&nbsp; They are 
											our sense organs for the sense of 
											sight. Our eyes 
														need light to see, so it 
											is hard to see 
														things when it is dark.</font></td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/ear1.jpg" width="232" height="213"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											We use our ears for hearing.&nbsp; 
											Our ears also keep us steady.&nbsp; Without our 
											ears, we would keep on falling down.&nbsp; </font></td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/nose1.jpg" width="195" height="217"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
														We use our nose for 
											smelling things. What we smell in 
											something is called its 'odor.' We 
											can tell many different things apart 
											by smelling their different odors. </font></td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/tongue1.jpg" width="217" height="234"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt; " color="#333333"> 
														We use our tongue for 
														tasting.&nbsp; Our 
														tongue can taste things because it has&nbsp; 
											many, many taste 
														buds on it.&nbsp; 
														Our tongue can recognize 
														five tastes: 
														salty, sour, bitter, 
														sweet, and umami. </font>
														</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/skin4.jpg" width="218" height="241"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt; " color="#333333"> 
											Our skin gives us our sense of 
											'touch.'&nbsp; It is also the largest organ 
											of our body.&nbsp;
											It covers the body and protects the 
											organs inside it. &nbsp;&nbsp; </font></td>
													</tr>
												</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											&nbsp;</p>
											
											<p style="margin-bottom: 0; margin-top:0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Our
											Outer (External) Body Parts</font></span><p style="margin-bottom: 0; margin-top:0" align="center">
											<b>
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;</font></b><p style="margin-bottom: 0; margin-top:0" align="center">
											<b>
											<font face="Arial" style="font-size: 13pt" color="#990000">&nbsp;</font></b><p style="margin:0 80px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Our outer body parts, called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'external organs'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											are special parts found outside our 
											bodies that we can see and touch, 
											like our skin, hair, chest, hands, 
											feet, legs, and arms. These body 
											parts protect us from harm, help us 
											interact with the world around us, 
											and make each of us unique.</font><p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/hands1.jpg" width="232" height="265"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
														We use our hands for 
											holding things.&nbsp; Each of our 
											hands has five fingers.&nbsp; The 
											first finger, called a 'thumb', is 
											short and thick. We can hold things 
											because the thumb opposes the other 
											four fingers.</font></td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/feet1.jpg" width="216" height="287"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											Our feet are the body parts on which 
											we stand, walk, and run.&nbsp; They 
											are the ones touching the ground 
											when we are doing any of those 
											actions.&nbsp; Each of our feet has 
											five toes.</font></td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/arm1.jpg" width="235" height="242"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
														Our arms are our two 
											upper limbs. They connect our 
											shoulders to our hands.
														We use our arms for 
											carrying things.</font></td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/legs1.jpg" width="167" height="279"></td>
														<td align="center">
											<p style="margin: 20px 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
														Our legs are our two 
											lower limbs. They connect the trunk 
											of our body to our feet. We use our 
											legs for standing, walking, running, 
											jumping, and many other movements.</font></td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/neck1.jpg"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											Our neck connects our head to the 
											trunk of our body.&nbsp; It allows 
											our head to turn and look in 
											different directions. The food that 
											we eat and the air that we breathe 
											also pass through tubes inside our 
											neck.</font></td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/mouth1.jpg" width="173" height="236"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt; " color="#333333"> 
														Our mouth is the opening 
											in the lower part of our face. We 
											use our mouth to take in food during 
											eating. The digestion of food also 
											starts in the mouth.&nbsp; We also 
											use our mouths to speak and make 
											other sounds.&nbsp; </font>
														<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											The small, white, hard parts in the 
											jaws of our mouth are our teeth. We 
											use our teeth for biting and chewing 
											our food</font><font face="Arial" style="font-size: 14pt; " color="#333333">. &nbsp;Most 
											grown-up people have 32 teeth.&nbsp; </font>
														</td>
													</tr>
													</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											&nbsp;</p>
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Our Inner (Internal) Body Parts</font></span><br/>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Our inner body parts, called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'internal organs'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											are special parts found inside our 
											bodies. They work quietly all the 
											time doing important jobs, such as 
											helping us breathe, eat, think, and 
											stay healthy.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/heart1.jpg"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											We use our heart to pump blood and 
											make it flow to 
											all parts of our body. Our blood 
											carries 
											oxygen and nutrients that our body 
											needs to stay healthy and strong.</font></td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/lungs1.jpg"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											&nbsp;We use our lungs to breathe 
											and get oxygen from the air into our 
											body. </font>
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											Lungs are like big balloons in our 
											chest. When we breathe in, they fill 
											up with air. Then, when we breathe 
											out, they let the air back out.</font></td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/liver1.jpg" width="232" height="375"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
														Our liver is like a 
											cleaning factory in our body. It 
											helps clean our blood and gets rid 
											of things that our body doesn't 
											need. It also stores energy that 
											your body can use when you need it.</font></td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/kidneys1.jpg" width="244" height="389"></td>
														<td align="center">
											<p style="margin: 20px 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
														Our kidneys are like 
											filters in our body. They help clean 
											our blood by taking out waste and 
											extra water, making pee (urine). </font>
											<p style="margin: 20px 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
														Kidneys also help keep 
											the right balance of things in our 
											blood, like salt and water.</font></td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/stomach1.jpg" width="244" height="389"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											Our stomach is like a bag where food 
											goes after we eat. It helps digest 
											the food or break it down into 
											smaller pieces so our body can use 
											the nutrients from it to grow and 
											stay healthy.</font></td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/intestines1.jpg" width="244" height="459"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt; " color="#333333"> 
														Our intestines are like 
											long tubes in our body. They help 
											digest food and take in nutrients 
											from it. </font>
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt; " color="#333333"> 
														There are two types of 
											intestines: small intestines and 
											large intestines. Small intestines 
											get nutrients from food while large 
											intestines take in water and help 
											pass waste out of our body.&nbsp; </font>
														</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/brain1.jpg" width="244" height="459"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											Our brain helps us think, learn, and 
											remember things. It also tells our 
											body how to move, feel, and sense 
											our surroundings. Imagine it like 
											the boss of your body, making sure 
											everything works the way it should!</font><font face="Arial" style="font-size: 14pt; " color="#333333">&nbsp; </font></td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">&nbsp;</td>
														<td align="center">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-top: 20px; margin-bottom: 20px">
														<img border="0" src="images/bones1.jpg" width="244" height="407"></td>
														<td align="center">
											<p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">
											Our bones give our body its shape 
											and help us stand up tall. Bones 
											protect our internal organs, like 
											our heart and lungs. The bone in our 
											head that protects our brain from 
											bumps and knocks is called the 
											skull. Bones also help us move by 
											working with our muscles.</font><p style="margin-left: 25px; margin-right: 25px">
											<font face="Arial" style="font-size: 14pt" color="#333333">&nbsp;Together, 
											our bones make up our skeleton. 
											Without a skeleton, we would be like 
											wobbly blobs! So, think of the 
											skeleton as the strong frame that 
											keeps our body strong and safe.</font><font face="Arial" style="font-size: 14pt; " color="#333333"> </font></td>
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
							
							<?php
							/*
							FUN FACTS ABOUT BONES FOR KIDS
The smallest bone are in the ear.
Although your bones stop growing when you are around 20, they do constantly rebuild new bone cells. 
The spine is made up of 33 bones.
Red bone marrow can produce around 5 billion red blood cells each day.
You have over 230 moveable and semi-movable joints in your body.
You have 14 bones in your face.
The smallest bone in your body is the stirrup bone in the ear, which measures 1/10 of an inch.
The longest bone in your body is the femur (thigh bone), which is about 1/4 of your height.

							*/
							?>
							
							
							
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