<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Gravitational Force - Tutorials - SciencePluz.com</title>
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
<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
								<span style="font-weight: 700">
								<font face="Arial" color="#990000" style="font-size: 20pt">Gravitational Force</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															When an object is 
															falling freely, it 
															is moving under the 
															influence of gravity 
															alone.&nbsp; Gravity 
															is the attraction 
															between any two 
															bodies of matter.&nbsp; 
															In the case of a 
															freely falling 
															object, the 
															attraction is 
															between the object 
															and Earth itself.&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															An object that is 
															being acted upon 
															solely by the force 
															of gravity is said 
															to be in a state of
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															'free fall'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
															Since an object in 
															free fall is being 
															acted upon by a 
															force (the 
															gravitational 
															force), it is 
															accelerating.&nbsp; 
															The acceleration due 
															to gravity,</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
															g</font><font face="Arial" style="font-size: 13pt" color="#333333">,&nbsp; is 9.8 
															meters per second 
															per second (9.8 m/s<sup>2</sup>),&nbsp; 
															or 32 feet/s<sup>2</sup>.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:10px; margin-bottom:0">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															<img border="0" src="images/free-fall.jpg" width="376" height="271"></font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															This means that the 
															velocity of any 
															object in free fall 
															increases by 9.8 
															meters per second for 
															every second that it 
															is in free fall.&nbsp;&nbsp; 
															In other words, a 
															body in free fall is 
															speeding up by 9.8 
															meters per second as 
															it falls.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Let's say that a 
															body of matter fell 
															from the roof of a 
															high building.&nbsp; 
															After one second of 
															falling, it would 
															have a velocity of 
															9.8 meters per 
															second.&nbsp; After 
															2 seconds of falling 
															from the roof, its 
															velocity would be 
															19.6 meters per 
															second.&nbsp; After 
															3 seconds, it would 
															be 29.4 meters per 
															second, and so on.&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Because a body in 
															free fall is 
															accelerating, the 
															distance it travels 
															per passing second 
															is increasing. 
															Here's a table 
															tracking the motion 
															of an object in free 
															fall:</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<div align="left">
												<table border="0" width="560" cellspacing="0" cellpadding="0" style="margin-left: 80">
													<tr>
														<td style="border: 1px solid #CCCCCC" width="135" align="center">
														<font face="Arial" style="font-size: 10pt; font-weight: 700" color="#000080">
														Time (sec)</font></td>
														<td style="border: 1px solid #CCCCCC" width="70" align="center">
														<b>
														<font face="Arial" color="#CC0066" style="font-size: 11pt">
														1</font></b></td>
														<td style="border: 1px solid #CCCCCC" width="70" align="center">
														<b>
														<font face="Arial" color="#CC0066" style="font-size: 11pt">
														2</font></b></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<b>
														<font face="Arial" color="#CC0066" style="font-size: 11pt">
														3</font></b></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<b>
														<font face="Arial" color="#CC0066" style="font-size: 11pt">
														4</font></b></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<b>
														<font face="Arial" color="#CC0066" style="font-size: 11pt">
														5</font></b></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<b>
														<font face="Arial" color="#CC0066" style="font-size: 11pt">
														6</font></b></td>
													</tr>
													<tr>
														<td style="border: 1px solid #CCCCCC" width="135" align="center">
														<font face="Arial" style="font-size: 10pt; font-weight: 700" color="#000080">
														Acceleration (m/s/s)</font></td>
														<td style="border: 1px solid #CCCCCC" width="70" align="center">
														<font face="Arial" style="font-size: 11pt">
														9.8</font></td>
														<td style="border: 1px solid #CCCCCC" width="70" align="center">
														<font face="Arial" style="font-size: 11pt">
														9.8</font></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<font face="Arial" style="font-size: 11pt">
														9.8</font></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<font face="Arial" style="font-size: 11pt">
														9.8</font></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<font face="Arial" style="font-size: 11pt">
														9.8</font></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<font face="Arial" style="font-size: 11pt">
														9.8</font></td>
													</tr>
													<tr>
														<td style="border: 1px solid #CCCCCC" width="135" align="center">
														<font face="Arial" style="font-size: 10pt; font-weight: 700" color="#000080">
														Velocity (m/s)</font></td>
														<td style="border: 1px solid #CCCCCC" width="70" align="center">
														<font face="Arial" style="font-size: 11pt">
														9.8</font></td>
														<td style="border: 1px solid #CCCCCC" width="70" align="center">
														<font face="Arial" style="font-size: 11pt">
														19.6</font></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<font face="Arial" style="font-size: 11pt">
														29.4</font></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<font face="Arial" style="font-size: 11pt">
														39.2</font></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<font face="Arial" style="font-size: 11pt">
														49</font></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<font face="Arial" style="font-size: 11pt">
														58.8</font></td>
													</tr>
													<tr>
														<td style="border: 1px solid #CCCCCC" width="135" align="center">
														<font face="Arial" style="font-size: 10pt; font-weight: 700" color="#000080">
														Distance (m)</font></td>
														<td style="border: 1px solid #CCCCCC" width="70" align="center">
														<font face="Arial" style="font-size: 11pt">
														4.9</font></td>
														<td style="border: 1px solid #CCCCCC" width="70" align="center">
														<font face="Arial" style="font-size: 11pt">
														19.6</font></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<font face="Arial" style="font-size: 11pt">
														44.1</font></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<font face="Arial" style="font-size: 11pt">
														78.4</font></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<font face="Arial" style="font-size: 11pt">
														122.5</font></td>
														<td style="border: 1px solid #CCCCCC" width="71" align="center">
														<font face="Arial" style="font-size: 11pt">
														176.4</font></td>
													</tr>
												</table>
											</div>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
															Properties of 
															Gravitational Force</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The force due to 
															gravity exhibits the 
															following 
															properties:</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															1) it is always 
															attractive,</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															2) it is the weakest 
															force in nature,</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															3) it is directly 
															proportional to the 
															product of the 
															masses of the two 
															bodies,</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															4) it obeys the 
															inverse square law, 
															i.e., its strength 
															is inversely 
															proportional to the 
															square of the 
															distance between the 
															two objects,</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															5) it is a central 
															force, i.e., it acts 
															along an imaginary 
															line connecting the 
															centers of the two 
															bodies,</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															6) it is 
															conservative, which 
															means that the 
															amount of work it 
															does when it moves a 
															body between two 
															points is 
															independent of the 
															path it takes, and</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															7) it can operate 
															over very long 
															distances.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
															<img border="0" src="images/law-gravitation.jpg"><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The Universal Law of 
															Gravitation simply 
															means that you can 
															pick any two objects 
															in the universe and 
															you can be sure that 
															there is 
															gravitational 
															attraction between 
															them. In fact, you 
															can compute for the 
															gravitational force 
															of attraction 
															between them based 
															on their masses and 
															the distance between 
															them, using the 
															formula below.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<span style="text-decoration: underline">
															<font face="Arial" style="font-size: 13pt" color="#800080">
															G</font></span><font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">ravitational 
															Force Formula</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The gravitational 
															force </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															F<sub>g</sub></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															between any two bodies 
															is given by this 
															formula:</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:5px">
															<img border="0" src="images/formula-gravitation.jpg"><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															In this formula,
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															m<sub>1</sub></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															and </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															m<sub>2</sub></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															are the masses of 
															the two bodies,
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															r</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is the distance 
															between two bodies 
															and </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															G</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is the universal 
															gravitational 
															constant. The value 
															of G is </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															6.67384 x 10<sup>-11</sup> 
															m<sup>3</sup> kg<sup>-1</sup> 
															s<sup>-2</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; </font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:5px">
															<img border="0" src="images/law-gravitation2.jpg" style="margin-top: 10; margin-bottom: 10"><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Note that for an 
															object under </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															free fall</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															this formula may be 
															simplified into:</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:5px">
															<img border="0" src="images/formula-gravitation2.jpg"><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															In this formula,
															</font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															m</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is the mass of the 
															object under free 
															fall and </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															g</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
															is the acceleration 
															due to gravity.</font><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Thus, the 
															gravitational force 
															experienced by an 
															object under free 
															fall is simply equal 
															to its mass 
															multiplied by the 
															acceleration due to 
															gravity, or </font>
															<font face="Arial" style="font-size: 13pt" color="#800080">
															9.8 m/sec<sup>2</sup></font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp;
															</font>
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