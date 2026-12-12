<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Work, Energy, and Power - Tutorials - SciencePluz.com</title>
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
								Work, Energy, and Power</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font color="#800080" face="Arial" style="font-size: 13pt"> 
											Energy</font><font color="#333333" face="Arial" style="font-size: 13pt"> 
											is the capacity of a system to do 
											work.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											That system may be a truck, 
											transporting tons of gravel to a 
											construction site. Or a basketball 
											player, shooting a ball.&nbsp; Or a 
											falling saucer that is bound to 
											break when it hits the floor. </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											All of these systems must consume 
											energy in order to do work.&nbsp; 
											The more energy they have, the more 
											work they can do.&nbsp; That is why 
											the amount of energy that one has is 
											equivalent to its capacity to do work.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline; font-weight:700" color="#800080">
											What is work?</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In physics, work does not always 
											refer to a useful job that a person 
											does to earn money.&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In physics, </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											work</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											refers to what is done when a 
											constant </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											force</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											F moves an object by a certain
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											displacement</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											d, in the direction of the force.&nbsp; 
											This is the formula for work:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 5px; margin-bottom: 8px; margin-left:80px; margin-right:80px">
											<img border="0" src="images/work-formula.jpg" width="211" height="123"></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Thus, to get the work </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											W</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											done by a force </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											F</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											to move an object in the direction 
											of the force by a distance </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											d</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											you just need to multiply F by d.&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The basic unit of work is the joule 
											(J), or newton-meter (N-m).&nbsp; 
											One </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											joule</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the amount of work done when 
											someone lifts an object weighing one 
											newton one meter above the ground.&nbsp; 
											Thus, if a 50-N force pushes a box 
											10 meters in the force's direction, 
											the work done is 500 N-m or 500 
											joules.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt">&nbsp;
															</font>
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<div align="left">
												<table border="0" width="474" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 8px">
														<img border="0" src="images/work-box.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														The work done when a 
														100-N force moves a box 
														by 1 meter is 100 
														joules.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Note that to compute for the work 
											done, the force is being multiplied 
											by the displacement, not the 
											distance.&nbsp; Recall that the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											displacement</font><font face="Arial" style="font-size: 13pt" color="#333333">
											of an object is the shortest 
											distance between its initial and 
											final location.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp;&nbsp;&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If a boy pushes a 10-N book by one 
											meter across a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											frictionless</font><font face="Arial" style="font-size: 13pt" color="#333333">
											table and then pushes it again by 
											one meter back to its original 
											location, the displacement is zero. 
											As such, the total work 
											done is zero, not 20 joules.&nbsp; 
											It's as if the boy didn't do any 
											work!</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The last important thing to point 
											out is that only the portion of the 
											force that has </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											the same direction</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											as the displacement is doing work.&nbsp;That's 
											what the dot in the formula means: 
											work is force times the displacement 
											in the direction of the force only. </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											Thus, if the displacement of an 
											object is perpendicular to the 
											force, then the work done by the 
											force on that object is zero.&nbsp; 
											For example, the work done by 
											gravity on an object that was 
											displaced horizontally is zero, 
											because gravity acts in the vertical 
											direction.</font></p><p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Relating Work,</font></span><p style="margin-top: 0px; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Energy, and Power</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The mathematical relationships 
											between work, energy, and power are 
											explained in this section. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Energy may be classified into two 
											types: kinetic energy and potential 
											energy.&nbsp; Energy can always 
											switch in form between these two 
											types of energy. </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline; font-weight:700" color="#800080">
											Work as a Change in Kinetic Energy</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Kinetic energy</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the energy possessed by a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											moving</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											body of matter.&nbsp; The kinetic 
											energy </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											KE</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											of a moving body 
											of matter with a mass </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											m</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and velocity </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											v</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is given by this formula:&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 110px; margin-right: 100px; margin-top: 5px; margin-bottom: 8px">
											<img border="0" src="images/kinetic-energy.jpg"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Thus, anything that has mass and 
											velocity has kinetic energy.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											According to Newton's second law of 
											motion, applying a force to a body 
											of matter will accelerate it.&nbsp; 
											Accelerating a body causes its 
											velocity to change.&nbsp; Changing a 
											body's velocity also changes its 
											kinetic energy.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											work done</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											when a force causes a body of matter 
											to </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											accelerate</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is equal to the change in its 
											kinetic energy. </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 5px; margin-bottom: 8px; margin-left:80px; margin-right:80px">
											<img border="0" src="images/work-formula2.jpg"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											In the formula above, </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											m</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the mass of the body,</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											v<sub>2</sub> </font>
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the final velocity of the object, 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											v<sub>1</sub></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the initial velocity of the 
											object. </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline; font-weight:700" color="#800080">
											Work as a Change in Potential Energy</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Potential energy</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the energy possessed by a body of 
											matter based on its state or 
											position.&nbsp;&nbsp; It is a form 
											of 'stored' energy, and therefore 
											has a 'potential' to do work when it 
											is released.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A common example of potential energy 
											is the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											gravitational potential energy</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is the potential energy of an 
											object that is placed at a certain 
											height 
											above the ground.&nbsp; The 
											gravitational potential energy
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											U</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											of an object with a mass </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											m</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and positioned at a height </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											h</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											above the ground is given by this 
											formula:</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 110px; margin-right: 100px; margin-top: 5px; margin-bottom: 8px">
											<img border="0" src="images/potential-energy.jpg"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The potential energy of such an 
											object can be used to do work, 
											simply by allowing it to fall.&nbsp; 
											Doing so will let the force of 
											gravity pull the object through a 
											displacement equal to the height h, 
											thereby allowing work to be done.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Another example of potential energy 
											is </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											elastic potential energy</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is the potential energy stored 
											in a stretched or compressed elastic 
											object such as a spring, a rubber 
											band, a bow, or a catapult.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											work done</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											when a force is used to oppose a 
											restoring force such as gravity or 
											spring force so that a body of 
											matter will be in a new state or 
											position is equal to the change in 
											the object's potential energy.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 5px; margin-bottom: 8px; margin-left:80px; margin-right:80px">
											<img border="0" src="images/work-formula3.jpg"></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The formula above means that the 
											work </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											W </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											done to raise an object with a mass
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											m</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											from an initial height </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											h<sub>1</sub></font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											to a final height </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											h<sub>2</sub> </font>
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											is equal to the change in its 
											gravitational potential energy.&nbsp; 
											Here, </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											g</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the acceleration due to gravity, 
											which is 9.8 m/s<sup>2</sup>.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline; font-weight:700" color="#800080">
											What is power?</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Power</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											may refer to:
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1) the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											rate of doing work</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											i.e., the amount of work done per unit 
											time, or</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											2) the
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											rate of energy consumption</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											or the amount of energy consumed per 
											unit time.
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; " color="#333333">
											If </font>
											<font face="Arial" style="font-size: 13pt; " color="#800080">
											W</font><font face="Arial" style="font-size: 13pt; " color="#333333">
											is the amount of work performed 
											during a period of time </font>
											<font face="Arial" style="font-size: 13pt; " color="#800080">
											t</font><font face="Arial" style="font-size: 13pt; " color="#333333">, 
											then its </font>
											<font face="Arial" style="font-size: 13pt; " color="#800080">
											average power P</font><font face="Arial" style="font-size: 13pt; " color="#333333"> 
											over that period is given by the 
											formula:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 5px; margin-bottom: 8px; margin-left:80px; margin-right:80px">
											<img border="0" src="images/power-formula.jpg" width="190" height="144"></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; " color="#333333">
											If </font>
											<font face="Arial" style="font-size: 13pt; " color="#800080">
											P</font><font face="Arial" style="font-size: 13pt; " color="#333333">
											is the constant power used to do 
											work during a period of time </font>
											<font face="Arial" style="font-size: 13pt; " color="#800080">
											t</font><font face="Arial" style="font-size: 13pt" color="#333333">,</font><font face="Arial" style="font-size: 13pt; " color="#333333">
											then the amount of </font>
											<font face="Arial" style="font-size: 13pt; " color="#800080">
											work</font><font face="Arial" style="font-size: 13pt; " color="#333333"> </font>
											<font face="Arial" style="font-size: 13pt; " color="#800080">
											W</font><font face="Arial" style="font-size: 13pt; " color="#333333"> 
											done 
											over that period is given by the 
											formula:</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 5px; margin-bottom: 8px; margin-left:80px; margin-right:80px">
											<img border="0" src="images/work-formula4.jpg"></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The basic unit of power is the
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											watt</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											(W), which is equal to one joule per 
											second.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font>
											<p sizset="false" sizcache04484763431941159="59 130 70" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font>
											
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											The Law of</font></span></p>
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Conservation</font></span></p>
											<p style="margin-top: 0px; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											of Energy</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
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
											of energy means.</font></p>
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