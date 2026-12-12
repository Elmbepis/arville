<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Weather and Climate - Tutorials - SciencePluz.com</title>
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
								What is Weather?</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Weather is what's happening in the sky.&nbsp;&nbsp; 
											Is it sunny outside or are there 
											clouds in the sky?&nbsp; What kind 
											of clouds are they?&nbsp; Is it 
											raining because of them?&nbsp; Are 
											there lightning and thunder in the 
											sky? Are the winds blowing hard?&nbsp; 
											All of these things tell us the kind 
											of weather in a place.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Weather greatly affects the lives of 
											people.&nbsp; People wear light 
											clothes on sunny days, and they wear 
											thick and heavy clothes on cold 
											days.&nbsp; People bring umbrellas 
											when it is raining. And if there's a 
											storm or tornado coming, they just 
											stay home and even do things to make 
											their houses stronger.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="401" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/weather1.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														People wear light 
														clothes on sunny days 
														(left) and bring 
														umbrellas on rainy days 
														(right).</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											People choose different foods to eat 
											under different types of weather. We 
											love to have ice cream and cold 
											drinks on hot days, but we prefer 
											hot soup and hot chocolate on cold 
											and rainy days.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Different places around the world 
											have different types of weather at 
											any given time.&nbsp; In fact, the 
											weather in a certain place can 
											change within a few hours.&nbsp; It 
											can be sunny in the morning but 
											rainy in the afternoon.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Types of</font></span></p>
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Weather</font></span></p>
													<br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											There are several types of weather. 
											The weather in your place at a 
											given day and time can be sunny, 
											rainy, cloudy, windy, foggy, or 
											stormy.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We don't see snow in the 
											Philippines. But in other countries, 
											the weather can also be snowy.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#800080">
														Pictures Showing 
														Different</font></span><p style="margin-right: 0px; margin-top: 0; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#800080">
														Types of Weather</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/sunny1.jpg"></td>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/rainy1.jpg" width="264" height="239"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														the sun is shining 
														bright outside</font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														it is continuously 
														raining</font></td>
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
														<img border="0" src="images/cloudy1.jpg"></td>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/windy1.jpg"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														the sky is full of 
														clouds</font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														strong winds are blowing</font></td>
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
														<img border="0" src="images/foggy1.jpg"></td>
														<td align="center" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/snowy1.jpg"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														there are clouds on the 
														ground, making it hard 
														for people to see</font></td>
														<td align="justify" valign="top">
														<p style="margin-left: 25px; margin-right: 25px; margin-bottom: 0; margin-top:5px" align="center">
														<font face="Arial" style="font-size: 13pt" color="#333333">
														snow is continuously 
														falling from the sky</font></td>
													</tr>
													</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Bad Weather</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The weather can turn bad anytime. 
											During bad weather, it becomes too 
											rainy or too windy.&nbsp; If there 
											is a storm, the rains can be very 
											heavy and the winds can be very 
											strong.&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Bad weather can hurt people and 
											destroy their belongings.&nbsp; When 
											the weather is bad, people must be 
											very careful. It is best for them to 
											stay inside the house when there is 
											a storm.&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#800080">
														Examples of Bad Weather</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/typhoon1.jpg" width="263" height="235"></td>
														<td align="center" width="50%" valign="bottom">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/thunderstorm1.jpg"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Typhoon</font><font face="Arial" style="font-size: 13pt" color="#333333">
											- a tropical storm that occurs in 
											places in the Pacific Ocean, 
											like the Philippines </font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Thunderstorm</font><font face="Arial" style="font-size: 13pt" color="#333333">
											- a storm with rain, lightning, and 
											thunder</font></p>
														</td>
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
														<img border="0" src="images/tornado1.jpg" width="252" height="237"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:0">
														<img border="0" src="images/hailstorm1.jpg" width="254" height="238"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Tornado</font><font face="Arial" style="font-size: 13pt" color="#333333">
											- a strong rotating wind with a 
											funnel shape that goes from the 
											sky to the ground</font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Hailstorm</font><font face="Arial" style="font-size: 13pt" color="#333333">
											-&nbsp; a storm with pieces of ice 
											falling from the sky</font></p>
														<p style="margin-top: 5px">&nbsp;</td>
													</tr>
													</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
								<span style="font-weight: 700">
								<font face="Arial" color="#990000" style="font-size: 20pt">
								What is Climate?</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Climate is how the weather behaves 
											in a place over a long period of 
											time.&nbsp; For example, our climate 
											in the Philippines has two seasons 
											every year: a wet and a dry season.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											During the dry season, the days are 
											very warm and sunny. There is almost 
											no rain during the dry season.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											During the wet season, most of the 
											days are rainy.&nbsp; It is also 
											cooler during the wet season.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The climate in the Philippines is an 
											example of a 'tropical climate.'</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#800080">
														Dry and Wet Seasons</font></span><p style="margin-right: 0px; margin-top: 0; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#800080">
														of a Tropical Climate</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/dry-season1.jpg" width="260" height="227"></td>
														<td align="center" width="50%">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:0">
														<img border="0" src="images/wet-season1.jpg" width="261" height="227"></td>
													</tr>
													<tr>
														<td align="center" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											has warm and sunny days </font></p>
														</td>
														<td align="center" valign="top">
											<p style="margin-left:25px; margin-right:25px; margin-top:5px; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											has cool and rainy days</font></p>
														</td>
													</tr>
													</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Some countries like the United 
											States have a 'temperate climate.'&nbsp; 
											It is cooler than a tropical 
											climate. It also has four 
											seasons: spring, summer, fall, and 
											winter.&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<div align="center">
												<table border="0" width="75%" cellspacing="0" cellpadding="0" style="margin-left: 20">
													<tr>
														<td align="center" colspan="2">
														<p style="margin-right: 0px; margin-top: 20px; margin-bottom: 0">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#800080">
														The Four Seasons</font></span><p style="margin-right: 0px; margin-top: 0; margin-bottom: 20px">
														<span style="font-weight: 700">
														<font face="Arial" style="font-size: 16pt" color="#800080">
														of a Temperate Climate</font></span></td>
													</tr>
													<tr>
														<td align="center" width="50%">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:5px">
														<img border="0" src="images/spring1.jpg"></td>
														<td align="center" width="50%">
														<p style="margin-left:5px; margin-right:5px; margin-top:20px; margin-bottom:5px">
														<img border="0" src="images/summer1.jpg"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin:0 25px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Spring</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is when it is just beginning to warm 
											up after winter.&nbsp; Plants begin 
											to grow in spring.</font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin:0 25px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Summer </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											follows spring and is the hottest 
											among the four seasons.</font></p>
														</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
														<td align="center">
														<p style="margin-bottom: 5px">&nbsp;</td>
													</tr>
													<tr>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:5px">
														<img border="0" src="images/autumn1.jpg"></td>
														<td align="center">
														<p style="margin-left:5px; margin-right:5px; margin-top:10px; margin-bottom:5px">
														<img border="0" src="images/winter1.jpg"></td>
													</tr>
													<tr>
														<td align="justify" valign="top">
											<p style="margin:0 25px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Fall</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											or autumn, follows summer. It is 
											when it starts to become colder and 
											less sunny.</font></p>
														</td>
														<td align="justify" valign="top">
											<p style="margin:0 25px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Winter</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is the coldest of the four seasons.&nbsp; 
											Many places get snow during winter.</font></p>
														</td>
													</tr>
													</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Many scientists say that the world 
											is 
											becoming warmer over the last few 
											years.&nbsp; This is called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'global warming'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											Global warming is now being blamed 
											for the change in climate in many 
											places.&nbsp; This means that 
											climates can also change if a major 
											change on Earth like global warming 
											happens.</font></p>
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