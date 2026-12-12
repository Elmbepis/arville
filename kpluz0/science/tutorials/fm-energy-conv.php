<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Conservation and Conversion of Energy - Tutorials - SciencePluz.com</title>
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
											<div align="center">
<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:100px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
								<span style="font-weight: 700">
								<font face="Arial" color="#990000" style="font-size: 20pt">
											Conversion of Energy</font></span><br/>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Energy may be classified into two 
											major types: kinetic energy and 
											potential energy.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Kinetic energy</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											refers to the energy possessed by a 
											body in motion.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Potential energy</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											refers to the energy stored in a 
											body as a result of its state or 
											position.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Energy may also be classified 
											according to its basic nature or 
											origin. Under such a classification 
											system, the common types of energy 
											are: </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											mechanical energy</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											- the total energy possessed by a 
											mechanical system,</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											electrical energy</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											- the energy associated with the 
											flow of electrons through a 
											conductor,</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											thermal energy</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											- the energy associated with heat 
											and temperature,</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											chemical energy</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											- the energy stored in the chemical 
											structure of an atom or molecule,</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											5) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											radiant energy</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											- the energy that's transmitted by 
											electromagnetic waves (visible light 
											is a kind of electromagnetic wave),</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											6) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											nuclear energy </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											- the energy released by nuclear 
											reactions, </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											7) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											acoustic energy</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											- the energy carried by sound waves,</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											8) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											magnetic energy</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											- the energy associated with 
											magnetic fields, and</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											9) </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											gravitational energy</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											- the energy from gravity.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											The Law of
											Conservation</font></span></p>
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											of Energy</font></span><br/><br/>
											</p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											law of conservation of energy</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											states that energy can neither be 
											created nor destroyed.&nbsp; It can 
											only be changed from one form of 
											energy into another.&nbsp; Within a 
											closed system, therefore, the sum of 
											all energies remains constant.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Consider a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											swinging pendulum</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											At its highest point, just before it 
											goes down, its velocity is zero so 
											it has no kinetic energy.&nbsp; All 
											of its energy is in the form of 
											potential energy.&nbsp; Once it 
											starts going down, it gains speed, 
											which means that its kinetic energy 
											is increasing.&nbsp; </font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											This kinetic energy is coming from 
											its potential energy, which is now 
											being&nbsp; used up for conversion 
											into kinetic energy.&nbsp; Its 
											potential energy becomes zero while 
											its kinetic energy reaches its 
											maximum in the middle of its swing 
											(when it is pointing to the ground).&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 5px; margin-bottom: 8px; margin-left:80px; margin-right:80px">
											<img border="0" src="images/pendulum.jpg"></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											From there, it will start rising to 
											the other end, converting its 
											kinetic energy into potential 
											energy.&nbsp; It will slow down as 
											its kinetic energy is depleted and 
											its potential energy builds up.&nbsp; 
											It comes to a rest when it reaches 
											the highest point, where its 
											potential energy is maximum once 
											again and its kinetic energy is 
											zero.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											At any point in time during its 
											swinging, the total mechanical 
											energy of the pendulum, which is the 
											sum of its kinetic and potential 
											energy, is the same.&nbsp; The ratio 
											of its kinetic energy to its 
											potential energy is changing, but 
											its total energy is </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											conserved</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											This is what the law of conservation 
											of energy means.</font></p><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Examples of</font></span></p>
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Energy Conversion </font></span><br/><br/>
											</p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Electricity from a Diesel Generator</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When a diesel </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											generator</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is operated to produce electricity, 
											it first uses its diesel fuel to 
											make its engine run. This is an 
											example of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											chemical</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy being converted into </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											mechanical</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy.&nbsp; The running engine 
											then drives an alternator, or a 
											device that generates electricity as 
											it rotates.&nbsp; This is an example 
											of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											mechanical</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy being converted into </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											electrical </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											energy.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<img border="0" src="images/energy-conv-generator.jpg" width="409" height="297"></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Electricity from a Nuclear Power 
											Plant</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											nuclear power plant</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is operated to produce electricity, 
											it first initiates a nuclear 
											reaction that produces a tremendous 
											amount of heat.&nbsp; This is an 
											example of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											nuclear</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy being converted into </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											thermal</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy.&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											The heat is then used 
											to produce pressurized steam, which 
											rotates a steam turbine.&nbsp; This 
											is an example of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											thermal</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy being converted into </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											mechanical </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											energy. </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The rotating steam turbine 
											then drives an alternator that 
											produces the electricity.&nbsp; This 
											is an example of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											mechanical</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy being converted into </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											electrical </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											energy.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Light from a Flashlight</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When you turn on a flashlight, 
											the chemical reactions within the 
											batteries produce an electric 
											current that flows through the 
											circuit. This is an example of
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											chemical</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy being converted into </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											electrical</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy.&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											The electricity is 
											then used to heat the filament of 
											the bulb.&nbsp; This is an example 
											of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											electrical</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy being converted into </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											thermal </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											energy. </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											As the filament heats up, it 
											begins to glow, producing the light 
											emitted by the bulb. This is an 
											example of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											thermal</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy being converted into </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											radiant </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											energy in the form of light.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 5px; margin-bottom: 8px; margin-left:80px; margin-right:80px" align="justify">
											<img border="0" src="images/energy-conv-bulb.jpg"></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Talking on the Phone</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">When you 
											talk on the phone, your 
											voice vibrates the moving part of 
											its microphone. This is an example 
											of
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											acoustic</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy being converted into </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											mechanical</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy.&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											The microphone's vibrations create 
											electric currents that correspond to 
											your voice. This is an example of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											mechanical</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy being converted into </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											electrical</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy. The electrical signals are 
											sent over the telephone wires until 
											they reach the receiving phone. </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											The electrical signals produce 
											magnetic fields in the speaker of 
											the receiving phone.&nbsp; This is 
											an example of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											electrical</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy being converted into </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											magnetic</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy. </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											The magnetic fields are used to 
											vibrate the moving part of the 
											speaker. This is an example of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											magnetic</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy being converted into </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											mechanical</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy.&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											Finally, the vibrating part of the 
											speaker creates the sound waves that 
											the other person hears. This is an 
											example of </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											mechanical</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy being converted into </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											acoustic</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											energy.</font></p>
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