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
										<p align="center" style="margin-top: 50px; margin-bottom: 10px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										The Point-Plotting Theorem </font>
										</span></p>
										<p align="center" style="margin-top: 0; margin-bottom: 0">
										&nbsp;
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Using the
											<a href="geom-postulate-04.php">Ruler Placement Postulate</a>, 
											let's set up our coordinate system for 
											the line
											<img border="0" src="images/postulates/line-ab.jpg" width="30" height="20"> 
											in such a way that 
											point A will have a coordinate of 0 
											while point B will have a coordinate 
											equal to a positive number 
											r.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;&nbsp; </p>
											<div class="wrapper">
												<div id="static-pages">
													<div class="page-width">
														<div id="free-resources" class="page-right-side">
															<div class="page-chunk adjectives">
																<div class="page-chunk-pad">
																	<div class="wrapper">
																		<div id="static-pages2">
																			<div class="page-width">
																				<div id="free-resources2" class="page-right-side">
																					<div class="page-chunk prepositions">
																						<div class="page-chunk-pad">
																							<div class="wrapper">
																								<div id="static-pages3">
																									<div class="page-width">
																										<div id="free-resources3" class="page-right-side">
																											<div class="page-chunk default">
																												<div class="page-chunk-pad">
																													<div class="wrapper">
																														<div id="static-pages4">
																															<div class="page-width">
																																<div id="free-resources4" class="page-right-side">
																																	<div class="page-chunk default">
																																		<div class="page-chunk-pad">
																																			<div class="wrapper">
																																				<div id="static-pages5">
																																					<div class="page-width">
																																						<div id="free-resources5" class="page-right-side">
																																							<div class="page-chunk default">
																																								<div class="page-chunk-pad">
																																									<h1>Prepositions of Movement</h1>
																																									<p>&nbsp;</p>
																																									<p>There are 9 prepositions that pertain to movement:</p>
																																									<p>&nbsp;</p>
																																									<p><strong>To</strong></p>
																																									<p>‘To’ is used when there is a specific destination in mind. The destination can be a number of things:</p>
																																									<p>&nbsp;</p>
																																									<p>A place:</p>
																																									<p style="margin-left: 108pt;">I’m going to the doctor’s.</p>
																																									<p style="margin-left: 108pt;">Can you direct me to the nearest post office?</p>
																																									<p style="margin-left: 108pt;">&nbsp;</p>
																																									<p>An event:</p>
																																									<p style="margin-left: 108pt;">Are you going to the party?</p>
																																									<p style="margin-left: 108pt;">I have never been to a concert.</p>
																																									<p>&nbsp;</p>
																																									<p>A person:</p>
																																									<p>She came up to me.</p>
																																									<p>I go to my father for advice.</p>
																																									<p>&nbsp;</p>
																																									<p>A position:</p>
																																									<p>The bathroom is to your left.</p>
																																									<p>Keep to the left.</p>
																																									<p>&nbsp;</p>
																																									<p><strong>Towards</strong></p>
																																									<p>‘Towards’ is used in the following instances:</p>
																																									<p>When one has movement in a particular direction in mind, rather than simply a destination:</p>
																																									<p style="margin-left: 117pt;">He was walking menacingly towards me.</p>
																																									<p>&nbsp;</p>
																																									<p>Or to refer to a position, in relation to a direction from the point of view of the speaker:</p>
																																									<p style="margin-left: 117pt;">He was sitting with his back towards me.</p>
																																									<p style="margin-left: 117pt;">&nbsp;</p>
																																									<p>&nbsp;</p>
																																									<p><strong>Through</strong></p>
																																									<p>‘Through’ refers to the following types of movement:</p>
																																									<p>&nbsp;</p>
																																									<p>Within a space, which can be thought of as surrounding, enclosing or around the object:</p>
																																									<p style="margin-left: 108pt;">The train went through the tunnel.</p>
																																									<p>&nbsp;</p>
																																									<p>Movement across something, i.e. from one side of it to the other:</p>
																																									<p style="margin-left: 108pt;">He cut through the gauze.</p>
																																									<p>&nbsp;</p>
																																									<p><strong>Into</strong></p>
																																									<p>‘Into’ refers to the following types of movement:</p>
																																									<p>Movement from the outside to the inside of something that can be imagined as surrounding, enclosing or around the object:</p>
																																									<p style="margin-left: 117pt;">He got into the car.</p>
																																									<p style="margin-left: 117pt;">&nbsp;</p>
																																									<p>Movement causing something to hit something else:</p>
																																									<p style="margin-left: 108pt;">He swerved into the tree.</p>
																																									<p>&nbsp;</p>
																																									<p><strong>Across</strong></p>
																																									<p>‘Across’ is used to describe:</p>
																																									<p>&nbsp;</p>
																																									<p>Movement from one end of something to the other:</p>
																																									<p>He walked across the road.</p>
																																									<p>He strode across the bridge.</p>
																																									<p>&nbsp;</p>
																																									<p>Something’s position when it stretches over the surface it is on:</p>
																																									<p>There was a barricade across the road.</p>
																																									<p>&nbsp;</p>
																																									<p>To describe something’s position when it is at the opposite end from one’s position:</p>
																																									<p>We went to the restaurant across the road.</p>
																																									<p>&nbsp;</p>
																																									<p><strong>Over</strong></p>
																																									<p>‘Over’ is used in the following instances:</p>
																																									<p>&nbsp;</p>
																																									<p>To describe something’s position when it is above something else:</p>
																																									<p style="margin-left: 117pt;">The bottle is in the cabinet over the sink in the kitchen.</p>
																																									<p style="margin-left: 117pt;">&nbsp;</p>
																																									<p>To describe something’s position when it covers a surface:</p>
																																									<p style="margin-left: 117pt;">A white cloth had been spread over the corpse.</p>
																																									<p>&nbsp;</p>
																																									<p><strong>Along</strong></p>
																																									<p>‘Along’ is used to describe:</p>
																																									<p>&nbsp;</p>
																																									<p>Movement in a line:</p>
																																									<p style="margin-left: 108pt;">We walked along the river.</p>
																																									<p style="margin-left: 108pt;">&nbsp;</p>
																																									<p>The collective position of a group of things that are in a line:</p>
																																									<p style="margin-left: 117pt;">He lived in one of the houses along the river.</p>
																																									<p>&nbsp;</p>
																																									<p><strong>In</strong></p>
																																									<p>‘In’ is used in the following instances:</p>
																																									<p>&nbsp;</p>
																																									<p>Something’s position in relation to the area or space or place surrounding it:</p>
																																									<p style="margin-left: 72pt;">We are going to have our picnic in the park.</p>
																																									<p style="margin-left: 72pt;">I left my car in the garage.</p>
																																									<p style="margin-left: 72pt;">&nbsp;</p>
																																									<p>To express towards the inside of something:</p>
																																									<p style="margin-left: 72pt;">Put the pickle in the cabinet.</p>
																																									<p>&nbsp;</p>
																																									<p><strong>On</strong></p>
																																									<p>‘On’ is used in the following instances:</p>
																																									<p>&nbsp;</p>
																																									<p>To describe something’s position in relation to a surface:</p>
																																									<p style="margin-left: 108pt;">There was an array of food on the table.</p>
																																									<p>&nbsp;</p>
																																									<p>To describe movement in the direction of a surface:</p>
																																									<p style="margin-left: 117pt;">The rain falling on the roof kept me from sleeping.</p>
																																									</div>
																																							</div>
																																						</div>
																																					</div>
																																				</div>
																																			</div></div>
																																	</div>
																																</div>
																															</div>
																														</div>
																													</div>
																												</div>
																											</div>
																										</div>
																									</div>
																								</div>
																							</div>
																						</div>
																					</div>
																				</div>
																			</div>
																		</div>
																	</div></div>
															</div>
														</div>
													</div>
												</div>
											</div>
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