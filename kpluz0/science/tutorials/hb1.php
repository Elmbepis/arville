<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Stars - Tutorials - SciencePluz.com</title>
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

<body style="background-repeat: repeat-x; background-position: top left;" background="../../images/bluetop-bg.jpg" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg')">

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
											<p style="margin-top: 0; margin-bottom: 0">
											<span style="font-weight: 700">
											<font face="Arial" color="#990000" style="font-size: 20pt">								
											The Sun, Stars, and</font></span></p>
											<p style="margin-top: 0; margin-bottom: 0">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 20pt" color="#990000">
											Other Heavenly Bodies</font></span>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Have you gazed at the stars in the 
											night sky before?&nbsp; Stars are 
											very beautiful to look at. They look 
											like tiny twinkling points of light 
											at night.&nbsp; But what are stars?</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Stars</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are large, glowing balls of gas. 
											They glow because they produce lots 
											of energy and give it off as light 
											and heat.&nbsp; Although they are 
											large in size, they look small in 
											the sky because they are very far 
											away.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="401" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/stars-at-night.jpg" width="230" height="155"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Twinkling stars are 
														beautiful to look at.</font> </td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											There is, however, one star that's 
											special to us.&nbsp; It is the only 
											star that we don't see at night.&nbsp; 
											Instead, we see it, and even feel 
											it, during the day.&nbsp; We are of 
											course talking about the sun.&nbsp; 
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											sun</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the closest star to Earth.&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											The Sun</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											sun </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											is the star at the center of the 
											solar system.&nbsp; That means that 
											Earth and the seven other planets 
											near it are all moving around the 
											sun. The solar system is made up of 
											the sun, the eight planets, the 
											planets' moons, and everything else 
											that moves around the sun.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Like other 
											stars, the sun is a huge ball of 
											gas that gives off lots of 
											energy. Its heat and light reach planets and other heavenly 
											bodies around it.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The sun is already 4.5 billions 
											years old but it will continue to 
											shine for another 4.5 billion years.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="401" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/sun2.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														The sun is at the center 
														of our solar system. 
														Earth is the third 
														closest planet to the 
														sun.</font> </td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The center of the sun is called its
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'core'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											The core of the sun is very hot.&nbsp; 
											In fact, it is the hottest part of 
											the sun. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
												<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
												<font face="Arial" style="font-size: 13pt" color="#333333">
												The sun is 
												very far away. It is about 150 million 
												kilometers </font>
												<font face="Arial" style="font-size: 13pt; ">
												<font color="#333333">away from
												</font>
												<a href="http://www.enchantedlearning.com/subjects/astronomy/planets/earth/" style="text-decoration: none">
												<font color="#333333">Earth</font></a><font color="#333333">.&nbsp; 
												You need to make about 1,500 
												steps to walk just one 
												kilometer.</font></font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Since light travels very fast, it takes sunlight 
											only 8 minutes to reach Earth even 
											if the sun is very far away. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span class="maincontent">
											<strong style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></strong></span></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span class="maincontent">
											<strong style="font-weight: 400; ">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											solar eclipse</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is an eclipse of the sun. It happens when 
											the moon comes in between the sun 
											and Earth.&nbsp; Because the moon is 
											blocking the sun, it becomes dark 
											for a while during a solar eclipse.</font></strong></span></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 14pt" color="#800080">
														Pictures of the SUN</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/other-pics/sun1.jpg" width="249" height="190"></td>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/other-pics/sun2.jpg"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														The sun is our main 
														source of energy.&nbsp; 
														Living things need the 
														light and heat from the 
														sun.</font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														The sun is a hot, 
														glowing ball of gas.
														&nbsp;</font><p style="margin:0 25px; " align="center">
														<font face="Arial" style="font-size: 10pt" color="#333333">
														Image Courtesy of NASA</font></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/sun-earth.jpg" width="255" height="197"></td>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/solar-system.jpg" width="233" height="181"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The sun is much larger than Earth.&nbsp; </font>
														<p style="margin:0 25px; " align="center">
														<font face="Arial" style="font-size: 10pt" color="#333333">
														Image Courtesy of NASA</font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Planets circle the sun.</font><p style="margin:0 25px; " align="center">
														<font face="Arial" style="font-size: 10pt" color="#333333">
														Image Courtesy of NASA</font><p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														&nbsp;</td>
													</tr>
													</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Stars</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Stars are heavenly bodies that 
											produce 
											and give off their own heat and light.&nbsp;They come in many different sizes 
											and ages.&nbsp; The sun is a 
											medium-sized and middle-aged&nbsp; 
											star.&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Other 
											stars are very, very far away.&nbsp; 
											That's why they look much smaller 
											than the sun and are only seen at 
											night.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 14pt" color="#800080">
														Pictures of STARS</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/other-pics/star-sirius.jpg"></td>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/other-pics/star-rigel.jpg"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Sirius</font><p style="margin:0 25px; " align="center">
														<font face="Arial" style="font-size: 10pt" color="#333333">
														Image Courtesy of NASA</font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Rigel</font><p style="margin:0 25px; " align="center">
														<font face="Arial" style="font-size: 10pt" color="#333333">
														Image Courtesy of NASA</font></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/star-betelgeuse.jpg" width="191" height="211"></td>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/star-antares.jpg" width="191" height="211"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Betelgeuse</font><p style="margin:0 25px; " align="center">
														<font face="Arial" style="font-size: 10pt" color="#333333">
														Image Courtesy of NASA</font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Antares</font><p style="margin:0 25px; " align="center">
														<font face="Arial" style="font-size: 10pt" color="#333333">
														Image Courtesy of NASA</font></td>
													</tr>
													</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A group of stars that makes a shape 
											in the night sky is called a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'constellation'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											Constellations are usually named 
											after animals, objects, and 
											characters of myths.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
								<div align="center">
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;
											</font></p>
								<div align="center">
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Meteors</font></span>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A 
											piece of rock 
											or metal from outer space that is 
											falling to Earth is called a 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'meteor.'</font><font face="Arial" style="font-size: 13pt" color="#333333">
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">As 
											a meteor falls to Earth, it becomes 
											very hot.&nbsp; This makes it glow 
											and burn as it continues falling.&nbsp;&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 14pt" color="#800080">
														Pictures of METEORS</font></span></td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/meteor3.jpg" width="231" height="164"></td>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/meteor4.jpg" width="223" height="153"></td>
													</tr>
													<tr>
														<td align="justify" valign="top" colspan="2">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Photos of a real meteor 
														that fell in Russia in 
														2013</font></td>
														</tr>
													</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Most meteors burn up before they 
											reach the ground. A meteor that 
											reaches the ground&nbsp; is called a
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'meteorite'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											</font></p>
								<div align="center">
											<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											</div>
											</div>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 14pt" color="#800080">
														Pictures of METEORITES</font></span><p style="margin-right: 0px; margin-top: 0; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 14pt" color="#800080">
														(meteors that reached 
														the ground)</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/other-pics/meteorite7.jpg" width="234" height="180"></td>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/other-pics/meteorite2.jpg"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														a
														meteorite found in 
														Russia </font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														a meteorite found in 
														Antarctica</font></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/meteorite3.jpg" width="219" height="186"></td>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/meteorite5.jpg" width="237" height="182"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 30px; margin-right: 30px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														a meteorite found in 
														Morocco</font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 30px; margin-right: 30px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														a meteorite found in 
														China</font></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/meteorite6.jpg" width="221" height="186"></td>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/meteorite1.jpg" width="225" height="165"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														a meteorite found in 
														Argentina</font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														part of a meteorite 
														found in Arizona, U.S.A.</font></td>
													</tr>
													</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;
											</font></p>
											<div align="center">
											<p style="margin-top: 0; margin-bottom: 0; margin-left:100px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											</div>
											</div>
								<div align="center">
											<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">
											When a large meteorite hits the 
											ground, it creates a hole. A hole 
											made by a meteorite on the ground is called a
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'crater'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 14pt" color="#800080">
														Pictures of METEORITE CRATERS</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/other-pics/crater1.jpg"></td>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/other-pics/crater2.jpg"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														a meteorite crater in 
														Arizona, U.S.A.</font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														a meteorite crater in 
														Australia</font></td>
													</tr>
													</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;
											</font></p>
											</div>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;
											</font></p>
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Comets</font></span>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">A
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											comet</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a small heavenly body that 
											shows a
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											'tail'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											as it comes close to the sun.&nbsp; 
											Comets are made of ice, 
											gas, and dust.&nbsp; 
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											The
											tail of a comet always points away from the 
											sun.&nbsp; This tail forms because 
											the sun's solar wind is blowing away 
											small ice and dust particles from 
											the comet.&nbsp; 
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Comets are just circling the sun so 
											they always come back for people to 
											see.&nbsp; Some comets come back 
											after just twenty years. Others 
											travel very far and only come back 
											after millions of years.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 14pt" color="#800080">
														Pictures of COMETS</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/other-pics/comet-hale-bopp.jpg"></td>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/other-pics/comet-halley.jpg" width="223" height="169"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Comet Hale-Bopp</font><p style="margin:0 25px; " align="center">
														<font face="Arial" style="font-size: 10pt" color="#333333">
														Image Courtesy of NASA</font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Halley's Comet</font><p style="margin:0 25px; " align="center">
														<font face="Arial" style="font-size: 10pt" color="#333333">
														Image Courtesy of NASA</font></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/comet-swift-tuttle.jpg" width="223" height="164"></td>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/comet-lovejoy.jpg"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Comet Swift-Tuttle</font><p style="margin:0 25px; " align="center">
														<font face="Arial" style="font-size: 10pt" color="#333333">
														Image Courtesy of NASA</font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Comet Lovejoy</font><p style="margin:0 25px; " align="center">
														<font face="Arial" style="font-size: 10pt" color="#333333">
														Image Courtesy of NASA</font></td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/comet-mcnaught.jpg" width="227" height="156"></td>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/other-pics/comet-hyakutake.jpg" width="225" height="163"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Comet McNaught</font><p style="margin:0 25px; " align="center">
														<font face="Arial" style="font-size: 10pt" color="#333333">
														Image Courtesy of NASA</font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														Comet Hyakutake</font><p style="margin:0 25px; " align="center">
														<font face="Arial" style="font-size: 10pt" color="#333333">
														Image Courtesy of NASA</font></td>
													</tr>
													</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
								<div align="center">
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Asteroids</font></span>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">An </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											asteroid</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a rocky object that orbits the 
											sun.&nbsp; It is smaller than a 
											planet but larger than a meteoroid. </font>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Its path of orbit is usually between 
											Mars and Jupiter.&nbsp; This region 
											between Mars and Jupiter where most 
											asteroids are found is called the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'asteroid belt'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;&nbsp;</font><font face="Arial" style="font-size: 13pt"><a href="home-tutorials.php"><img border="0" id="img8" src="images/backa.jpg" alt="Button Text" onmouseover="FP_swapImg(1,0,/*id*/'img8',/*url*/'images/backb.jpg')" onmouseout="FP_swapImg(0,0,/*id*/'img8',/*url*/'images/backa.jpg')"  fp-style="fp-btn: Border Bottom 1; fp-orig: 0" fp-title="Button Text"></a></font></p>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											&nbsp;</p>
											<p style="margin-top: 10px; margin-bottom: 0" align="center">
											&nbsp;</p>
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