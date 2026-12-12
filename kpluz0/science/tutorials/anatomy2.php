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
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 20pt" color="#990000">
											Parts of the Human Body</font></span><br/><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 100px; margin-right: 100px; margin-top: 10px; margin-bottom:20px">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											<img border="0" src="images/body-parts.jpg"></font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											What are the</font></span></p>
											<p style="margin-bottom: 0; margin-top:-5px" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											parts of our body?</font></span></p><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The human body is made up of trillions 
											of very tiny building blocks called
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'cells'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											Cells are so small that we can not 
											see them with our naked eyes.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											There are hundreds of different 
											kinds of cells in the body. Cells of the same 
											kind group together to form 
											a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">'tissue'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											Different tissues 
											are grouped together to form an
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">'organ'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											An organ is a body part that does a 
											certain job for the body.&nbsp; Our 
											brain, heart, and lungs are examples 
											of organs.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The body is made up of many 
											different organs.&nbsp; Let's take a 
											look at some of the major organs of 
											the body.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Our Sense</font></span><p style="margin-bottom: 0; margin-top:-5px" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Organs</font></span><br/><br/>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The organs that we use for sensing 
											are called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'sense organs'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											Sensing means knowing or being aware 
											of what goes on in our 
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
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="344" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/sensory1.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Our sense organs are the 
														eyes, ears, nose, 
														tongue, and skin. </font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<u>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Eyes</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We use our eyes for seeing.&nbsp; To 
											see an object, light must bounce off 
											that object and enter our eyes.&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Each of our eyes has an </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											iris</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											It is the colored part of the eye.&nbsp; 
											At the center of the iris is the 
											pupil.&nbsp; The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											pupil</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the hole where light enters the 
											eye.&nbsp; The light then hits the 
											lens of the eye, which focuses the 
											light on the retina.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="344" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/eye1.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Light enters our eyes 
														through the pupil.&nbsp; 
														The pupil is at the 
														center of the iris. </font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											retina</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is at the back of the eye.&nbsp; It 
											is very sensitive to light.&nbsp; It 
											uses millions of cells called 'rods' 
											and 'cones' to gather the light 
											coming from the lens.&nbsp; Rods 
											work together to tell us the shapes 
											of objects.&nbsp; Cones work 
											together to tell us the colors of 
											objects.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The rods and cones then send 
											messages to the brain that describe 
											to it the light that each of them is 
											receiving.&nbsp; These messages are 
											carried to the brain by the optic 
											nerve.&nbsp; The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											optic nerve</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is just like a telephone wire that 
											carries the messages of the retina's 
											rods and cones to the brain.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<img border="0" src="images/eye-parts.jpg" width="525" height="431"><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When the brain gets the messages 
											from the retina, it uses them to 
											form the whole 'picture' of what the 
											eyes see.&nbsp; That is how we know 
											what we see in front of us.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;<br>
											</font>
											<font face="Arial" style="font-size: 13pt; text-decoration:underline" color="#800080">
											Ears</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We use our ears to keep us steady 
											and in balance.&nbsp; Without our 
											ears, we would keep on falling.&nbsp; 
											But we also use our ears for hearing.&nbsp; 
											That is why ears are sense organs.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The ear has three main parts: the 
											outer ear, the middle ear, and the 
											inner ear. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											outer ear</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the part of the ear outside the 
											head.&nbsp; It is also called the 
											'auricle' or the 'pinna'.&nbsp; The 
											job of the outer ear is to collect 
											sounds.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											<br>
											When a sound enters the outer 
											ear, it goes into a tunnel called 
											the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'ear canal'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											The ear canal is still a part of the 
											outer ear. It produces the ear wax, 
											which keeps dirt away and helps 
											fight ear infections.&nbsp; The 
											sound travels through the ear canal 
											until it reaches the middle ear.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											&nbsp;</p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											outer ear</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the part of the ear outside the 
											head. The job of the outer ear is to 
											collect sounds.
											When a sound enters the outer 
											ear, it goes into a tunnel called 
											the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'ear canal'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											The sound travels through the ear 
											canal until it reaches the middle 
											ear.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Inside the middle ear is a thin 
											piece of skin called the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'eardrum'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											When the sound hits the ear drum, 
											the ear drum vibrates. Vibrating 
											means moving back and forth very 
											fast. Remember, sound is made up of 
											vibrations in the air, so it can 
											also make other things vibrate.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The vibrating eardrum passes the 
											sound to three very tiny bones (also 
											called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'ossicles'</font><font face="Arial" style="font-size: 13pt" color="#333333">) 
											in the middle ear.&nbsp; These three 
											ossicles of the middle ear are 
											called the 'hammer' (or 'malleus'), 
											'anvil' (or 'incus'), and 'stirrup' 
											(or 'stapes').&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											As the eardrum vibrates, it also 
											makes the hammer vibrate, since they 
											are joined together.&nbsp;&nbsp; The 
											vibrating hammer then passes the 
											vibrations to the incus, which 
											passes the vibrations to the 
											stirrup.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The stirrup is connected to the
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											oval window</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											of the inner ear.&nbsp; The 
											vibrations of the stirrup also make 
											the oval window vibrate.&nbsp; The 
											oval window passes the vibrations to 
											the cochlea.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											&nbsp;</p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The cochlea is a small, curled tube 
											in the inner ear that looks like a 
											snail shell. It is filled with 
											liquid, which moves like a wave when 
											the ossicles vibrate. The cochlea 
											also has </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'hair cells'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which are cells that are covered by 
											very tiny hairs called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'stereovilli'</font><font face="Arial" style="font-size: 13pt" color="#333333">.
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When the cochlea receives vibrations 
											from the oval window, the 
											stereovilli move and turn the 
											vibrations into nerve signals that 
											can be sent to the brain.&nbsp; 
											These signals are carried to the 
											brain by the</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											auditory nerve</font><font face="Arial" style="font-size: 13pt" color="#333333">.
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<img border="0" src="images/ear-parts.jpg"><font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When the brain gets the signals 
											from the inner ear, it uses them to 
											form a 'sound' inside our head, 
											which is the sound that the 
											ears hear. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<u>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Nose</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We use our nose for smelling.&nbsp; 
											In order to smell a thing, molecules 
											from that thing must first get in 
											the air and reach our nose. For 
											example, we smell perfume because it 
											gives off molecules that easily 
											float up in the air.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The nose has two holes, called 
											nostrils, through which air enters.&nbsp; 
											The air then passes through the 
											nasal passages to reach a space 
											behind your nose called the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'nasal cavity'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											&nbsp; <br>
											Found on the roof of the nasal 
											cavity is the olfactory epithelium.&nbsp; 
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											olfactory epithelium</font><font face="Arial" style="font-size: 13pt" color="#333333">
											contains millions of very small 
											nerve cells (neurons) that are very 
											sensitive to odors.&nbsp; These 
											nerve cells are called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'odor receptors'</font><font face="Arial" style="font-size: 13pt" color="#333333">.<br>
&nbsp;&nbsp; <br>
											There are hundreds of different 
											types of odor receptors. Each type 
											of odor receptor can only sense 
											certain molecules in the air.&nbsp; 
											This means that an odor will not be 
											sensed by all odor receptors, but 
											only by a certain combination of 
											types of odor receptors. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Every time a group of odor receptors 
											senses a molecule, it sends signals 
											to a part of the brain called the
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'olfactory bulb'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											These signals are carried to the 
											olfactory bulb by the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											olfactory nerve fibers</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											The olfactory bulb then sends all 
											these signals to the other parts of 
											the brain.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The brain is able to identify the 
											odor based on which types of odor 
											receptors were able to sense it.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> &nbsp; <br>
											</font>
											<font face="Arial" style="font-size: 13pt; text-decoration:underline" color="#800080">
											Tongue</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> 
											We use our tongue for tasting.&nbsp; 
											Our tongue has the ability to taste 
											food (and other things) because it 
											has&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3,000 to 10,000 taste buds spread 
											all over it.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Each </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											taste bud</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											contains cells called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'taste receptors'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											The different types of taste 
											receptors in the taste bud detect 
											the five known tastes: salty, sour, 
											bitter, sweet, and umami.&nbsp; All 
											parts of the tongue can detect each 
											of these tastes, so the myth that 
											tastes are assigned to different 
											areas of the tongue is not true.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When we eat, some of the food 
											dissolved by our saliva comes into 
											contact with the taste receptors. 
											The taste receptors then send 
											signals to the brain that tell it 
											which tastes are present in the 
											food.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											These taste signals are carried from 
											the taste receptors to the brain by 
											certain cranial nerves. </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Cranial nerves </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											are nerves that are attached to the 
											brain.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The brain uses the signals that it 
											gets from the taste receptors to 
											form a perception of what the food 
											as a whole tastes like.<br>
&nbsp;&nbsp;&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<u>
											<font face="Arial" style="font-size: 13pt; " color="#800080">Skin</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> 
											The skin is the largest organ 
											of our body.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											It covers the body and protects the 
											organs inside it. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> 
											The skin is covered with hair and 
											has tiny holes called </font>
											<font face="Arial" style="font-size: 13pt; " color="#800080"> 
											pores</font><font face="Arial" style="font-size: 13pt; " color="#333333">. 
											Our 
											sweat comes out of these pores. &nbsp; 
											Sweating helps the body become 
											cooler. It also removes wastes from 
											the body.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="362" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/skin3.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														The skin is also an 
														excretory organ because 
														it has sweat glands 
														through which sweat is 
														expelled.&nbsp; </font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The skin is a sense organ because it 
											gives us the sense of 'touch'.&nbsp; 
											The outer layer of the skin, called 
											the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'epidermis'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											has several types of touch 
											receptors. </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Touch receptors</font><font face="Arial" style="font-size: 13pt" color="#333333">
											are cells that can detect 'touch' 
											sensations such as pressure, pain, 
											heat, cold, and vibrations. 
											Different types of touch receptors 
											detect different types of 
											sensations.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Touch receptors that detect a 
											sensation send electrical signals to 
											nearby sensory neurons.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Sensory neurons</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are nerve cells that pass signals 
											from the sense organs to other 
											sensory neurons until the signals 
											reach their destination. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Signals from the touch receptors are 
											passed from one neuron to another 
											until they reach the spinal cord.&nbsp; 
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											spinal cord</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											then sends these touch receptor 
											signals to the brain.&nbsp; The 
											brain uses these signals to 
											determine what the skin is touching or 
											experiencing.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											
											<p style="margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Our Internal</font></span><p style="margin-bottom: 0; margin-top:-5px" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Body Organs</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; text-decoration:underline" color="#800080">Brain</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">The brain is what controls our body.&nbsp; 
											It tells the other body parts what 
											to do.&nbsp; It also knows and 
											reacts to what the eyes see, ears 
											hear, nose smells, skin feels, and 
											tongue tastes.<br>
											&nbsp;<br>
											</font>
											<u>
											<font face="Arial" style="font-size: 13pt" color="#800080">Heart</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											The heart makes our blood 
											flow around the body.&nbsp; It does 
											this by beating, which pumps the 
											blood. Our blood 
											goes to the different body parts to 
											deliver oxygen, nutrients, and many 
											other important stuff. Blood also 
											helps remove wastes from the body.&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="344" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/heart.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Our heart pumps our blood around 
														our body. </font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<u>
											<font face="Arial" style="font-size: 13pt" color="#800080">Lungs</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We use our lungs to breathe air in 
											and out.&nbsp; Breathing in air is 
											called 'inhaling'.&nbsp; Breathing 
											out air is called 'exhaling'.&nbsp; 
											We inhale air so our lungs can get 
											oxygen from it.&nbsp; Oxygen is very 
											important to the body.&nbsp; We 
											exhale air so our lungs can remove 
											the waste gas called carbon dioxide 
											from our body.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="344" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/lungs.jpg" width="196" height="187"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														We use our lungs (right) 
														for breathing.&nbsp; </font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; text-decoration:underline" color="#800080">Stomach</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> 
											The stomach is the organ 
											that turns the solid food that we 
											eat into mostly liquid matter.&nbsp; 
											It does this by bathing the food 
											with acids and squeezing the food 
											again and again.&nbsp; Once the food 
											is liquid enough, it is passed on by 
											the stomach to the small intestine.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<u>
											<font face="Arial" style="font-size: 13pt; " color="#800080">
											Small Intestine</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> 
											The small intestine 
											is the organ that receives partly 
											digested food from the stomach. It 
											digests the food even more.&nbsp; 
											Digesting food means breaking it 
											down into smaller parts. It is in 
											the small intestine where nutrients from the food 
											are taken in by the blood so it can 
											be used by the body. <br>
											&nbsp;<br>
											</font>
											<u>
											<font face="Arial" style="font-size: 13pt; " color="#800080">Large Intestine</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> The large 
											intestine is the organ that gets the 
											leftover food that was not 
											digested by the small 
											intestine. The large intestine 
											removes water from this undigested 
											food and makes it smaller in size so 
											it can be easily removed from the 
											body.<br>
											&nbsp;
											&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; text-decoration:underline" color="#800080">Liver</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> 
											The</font><font face="Arial" style="font-size: 13pt" color="#333333">
											liver is a large organ that breaks 
											down poisons and harmful substances 
											that enter the body. It also 
											produces bile, which the body uses 
											to digest fats.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<u>
											<font face="Arial" style="font-size: 13pt; " color="#800080">Kidney</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											&nbsp;</p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> 
											The kidneys are the organs that 
											clean our blood. We have two kidneys 
											in our body.&nbsp; They filter the wastes from 
											our blood. These wastes go into the 
											urine that the kidneys make.&nbsp; 
											The kidneys then pass the urine to 
											the bladder so it can be removed 
											from the body.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<u>
											<font face="Arial" style="font-size: 13pt; " color="#800080">Bladder</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> The bladder collects 
											the urine that our kidneys make. 
											When the bladder gets full, the 
											urine is passed out of the body.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> 
											&nbsp;<br>
											</font>
											<u>
											<font face="Arial" style="font-size: 13pt; " color="#800080">Bones</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> 
											Bones support and shape our body. 
											Without bones, we will not be able 
											to stand up and walk the way we do.&nbsp; 
											Our bones are joined to each other 
											to form a frame called the 
											'skeleton'. Places where moving 
											bones meet are called 'joints'. The 
											skull is the group of bones in the 
											head that protects our brain.&nbsp;
											<br>
											&nbsp;<br>
											</font>
											<font face="Arial" style="font-size: 13pt; text-decoration:underline" color="#800080">
											Muscles</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											Muscles make our body move. The 
											brain tells them how to move the 
											body and they follow the commands of 
											the brain.
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt; " color="#333333"> &nbsp;
											</font></p>
											<br/><br/>
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 20pt" color="#990000">
											Human Body Systems</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Our organs usually work with other 
											organs to perform a given function. 
											Organs that work together to do a 
											certain task form what is known as 
											an </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'organ system'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											Our body is made up of several organ 
											systems. Here are some of them: 1) 
											nervous system, 2) circulatory 
											system, 3) respiratory system, 4) 
											digestive system, 5) excretory 
											system, 6) skeletal system, and 7) 
											muscular system. <br>
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								The Nervous
								System</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											nervous system</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is made up of organs that work 
											together to let us think and move. 
											It also controls many bodily 
											functions such as the beating of the 
											heart, breathing by the lungs, and 
											digestion. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											brain</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is in charge of the nervous system. 
											It sends messages to the different 
											parts of the body to tell them what 
											to do.&nbsp; It also receives 
											messages from the sense organs to 
											know what they are seeing, hearing, 
											smelling, feeling, or tasting.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt">&nbsp;
															</font>
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<div align="left">
												<table border="0" width="273" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/brain.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														The brain controls the 
														nervous system.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The messages sent or received by the 
											brain are carried by the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											spinal cord</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											nerves </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											attached to it.&nbsp; The spinal 
											cord is a large bundle of nerves 
											inside our spine. It connects the 
											brain to the other nerves that reach 
											the rest of the body.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Nerves that carry the brain's 
											commands to other organs are called
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'motor nerves'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											Nerves that carry the sense organs' 
											messages to the brain are called
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'sensory nerves'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								The
								Circulatory
								System</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
												<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											circulatory system</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is made up of organs that work 
											together to make </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											blood</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											flow 
											around the body.&nbsp; The flowing 
											of blood around the body is called 
											'circulation'. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											The circulatory system has three 
											main parts: the heart, the blood 
											vessels, 
											and the blood.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											heart</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											pumps the blood to keep it flowing through the 
											whole body.&nbsp; 
											It does this by 'beating' 
											continuously.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Blood vessels</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are the small tubes where our blood 
											flows.&nbsp; Blood vessels that 
											carry blood toward the heart are 
											called 'veins'.&nbsp; Blood vessels 
											that carry blood away from the heart 
											are called 'arteries'.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											There are also very small blood 
											vessels called 'capillaries'. They 
											carry blood between veins and 
											arteries.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="282" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/circulatory2.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Blood vessels carry 
														blood around the 
														body.&nbsp; </font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Blood</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is the red liquid that 
											must continuously flow around our 
											body.&nbsp; Blood carries oxygen and 
											nutrients to all parts of the body.&nbsp; 
											It also helps remove wastes from our 
											body.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The liquid part of blood is called
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											plasma</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											Blood also has red and white blood 
											cells, which are all in the plasma.&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Red blood cells</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											carry the oxygen that the body 
											needs.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											White blood cells</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are important too because they fight 
											infection and protect the body from 
											diseases.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											&nbsp;</p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; &nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								The Respiratory
								System</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We all need </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											oxygen</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											to live.&nbsp; We get oxygen from 
											the air by </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											breathing</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											We use several organs in order to 
											breathe.&nbsp; These organs include 
											our nose and mouth,&nbsp; our lungs, 
											and some tubes that connect our nose 
											and mouth to our lungs. Our </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											lungs</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are our main organs for breathing.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Together, these organs form our
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'respiratory system'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											It is the body system that we use 
											for breathing.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We are </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											inhaling</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											when air is going into our nose or 
											mouth.&nbsp; We are </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											exhaling</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											when air is going out of them.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When we inhale, air enters through 
											our nose or mouth. It then travels 
											through a long tube called the 
											trachea.&nbsp; From the trachea, the 
											air goes into two tubes called 
											'bronchi', which bring the air to 
											each of our 
											lungs.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 110px; margin-right: 100px; margin-top: 20px; margin-bottom:20px">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											<img border="0" src="images/respiratory2.jpg"></font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Our </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											lungs</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											get the oxygen from this air.&nbsp; 
											Our </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											blood</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											then carries the oxygen from the 
											lungs to the other parts of our 
											body.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											As our body uses up oxygen, it is 
											also making a waste gas called
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											carbon dioxide</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											This is the gas that our lungs 
											remove from our body as we exhale.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											By breathing, our body is able to 
											continuously get oxygen and get rid 
											of carbon dioxide. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The breathing movements are done by 
											the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											diaphragm</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is a large sheet of muscle under 
											the lungs.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="346" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/diaphragm.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														The lungs and diaphragm 
														are important organs of 
														the respiratory system.&nbsp; </font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
											<span style="font-weight: 700">
											<font face="Arial" style="font-size: 16pt" color="#990000">
											The
								Digestive System</font></span><br/><br/>
											</p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											digestive system</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is made up of organs that digest the food 
											that we eat.&nbsp; Digesting food 
											means 
											breaking it down into smaller parts 
											that the body can use, like proteins, vitamins, minerals, 
											fats, and carbohydrates.&nbsp; </font>
											</p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											These smaller components are then 
											taken in by the bloodstream so they 
											can be used by the body. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The organs of the 
											digestive system are the mouth, the 
											esophagus, the stomach, the large 
											intestine, the small intestine, the rectum, 
											and the anus.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="282" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/digestive3.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														The digestive system 
														breaks down the food 
														that we eat into smaller 
														parts.&nbsp; </font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											The digestive process begins in the 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											mouth</font><font face="Arial" style="font-size: 13pt" color="#333333">, where food is broken down 
											by chewing.&nbsp; The saliva in the 
											mouth also helps in digestion.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											<br>
											When food is swallowed, it travels 
											down a tube called the
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											esophagus</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which is connected to the stomach. 
											The</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											stomach</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which looks like a large sack, makes 
											the solid food more liquid by 
											bathing it in acids and continuously 
											squeezing it.
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">From the stomach, the 
											food enters 
											the 
											small intestine where the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											nutrients</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											(proteins, vitamins, minerals, fats, 
											and carbohydrates) from the food are 
											taken in and then passed into 
											the bloodstream where they can 
											travel to reach the different cells of the 
											body.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">From the small intestine, the 
											undigested food goes into 
											the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">large intestine</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which removes the water from it. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Other organs that help in digestion 
											are the liver, gall bladder, and 
											pancreas.&nbsp; The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											liver</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											and </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											gallbladder</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											help digest fats while the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											pancreas</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											help digest carbohydrates and 
											proteins.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="344" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/liver-gbladder-pancreas.jpg" width="347" height="329"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														The stomach, liver, 
														gallbladder, and 
														pancreas are some of the 
														organs of the digestive 
														system.&nbsp; </font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								The Excretory
								System</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											excretory system</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											removes wastes from the body.&nbsp; 
											If these wastes are not removed, the 
											body will get poisoned and die.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The urinary system is a major part 
											of the excretory system.&nbsp; The 
											urinary system is a group of organs 
											that removes urine from the body.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The organs of the urinary system 
											are the kidneys, ureters, 
											bladder, and urethra.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 5px; margin-bottom: 20px">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											<img border="0" src="images/urinary.jpg" width="473" height="428"></font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											There are two kidneys in the body.&nbsp; 
											The kidneys are the main organs 
											of the urinary system. They filter the blood 
											to remove wastes from them. These 
											wastes go into the urine that the 
											kidneys make.&nbsp; The kidneys then 
											pass the urine to the bladder so it 
											can be removed from the body.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											bladder</font><font face="Arial" style="font-size: 13pt" color="#333333"> is an 
											organ that's shaped like a balloon.&nbsp; 
											The urine from the kidneys are 
											brought into the bladder by tubes 
											called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'ureters'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											There are two ureters in the human 
											body, one attached to each kidney.
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											&nbsp;</p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When the bladder 
											becomes full, the person empties it 
											through urination. The urine from 
											the bladder is removed from the body 
											by a tube called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'urethra'</font><font face="Arial" style="font-size: 13pt" color="#333333">. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											There are also a few excretory organs outside the 
											urinary system.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The solid wastes of the body are 
											removed by the large intestine, 
											rectum, and anus. Undigested food 
											from the small intestine goes into 
											the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											large intestine</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which removes the water from it. What is left 
											are mostly solid wastes that 
											collect in the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">rectum</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											The collected waste is removed from 
											the body through the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											anus </font>
											<font face="Arial" style="font-size: 13pt" color="#333333">
											during bowel movement.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt">&nbsp;
															</font>
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<div align="left">
												<table border="0" width="334" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/intestines.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														The large intestine, 
														rectum, and anus work 
														together to remove solid 
														wastes from the body.</font></td>
													</tr>
												</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											We've learned that the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">liver</font><font face="Arial" style="font-size: 13pt" color="#333333"> is an 
											organ of the digestive system.&nbsp; 
											It is also an organ of the excretory 
											system because the liver breaks down 
											poisons and harmful substances 
											that enter the body. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								The Skeletal
								System</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											skeletal system</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											consists of our bones and the 
											tissues that connect them to each 
											other and to the muscles.&nbsp; 
											Tissues that connect our bones to 
											other bones are called
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											'ligaments'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											Tissues that connect our bones to 
											our muscles are called
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											'tendons'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											Our bones are connected together to 
											form our
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'skeleton'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											A picture of a skeleton is shown 
											below.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 110px; margin-right: 100px; margin-top: 20px; margin-bottom:20px">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											<img border="0" src="images/skeletal2.jpg"></font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											The skeletal system supports and 
											shapes the body. It also protects the organs 
											inside the body and helps the 
											muscles make proper body movements.&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											&nbsp; </p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The human body starts with more than 
											300 bones at birth.&nbsp; As it 
											becomes older, some of the bones 
											join 
											together.&nbsp; By the time a person 
											becomes an adult, he or she will only have 206 bones.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								The Muscular
								System</font></span><br/><br/>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											muscular system</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is made up of organs called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080"> 
											muscles</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Muscles have the following jobs: </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1)&nbsp; to </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											make the body move</font><font face="Arial" style="font-size: 13pt" color="#333333">
											with the help of the skeletal and 
											nervous systems,</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2) to </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											move substances</font><font face="Arial" style="font-size: 13pt" color="#333333">
											in the body, such as the 
											pumping of blood by the heart 
											muscles or the movement of 
											food by the muscles of the digestive 
											organs, </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3) to </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											firmly hold</font><font face="Arial" style="font-size: 13pt" color="#333333">
											the body in proper position at all 
											times, 
											and </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4) to </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											produce heat</font><font face="Arial" style="font-size: 13pt" color="#333333">
											for the body.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt">&nbsp;
															</font>
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
															</font></p>
											<div align="left">
												<table border="0" width="319" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<img border="0" src="images/muscular-system.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														The muscular system 
														produces the movements 
														of the body.</font></td>
													</tr>
												</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Some muscles are 
											voluntary while others are involuntary. </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Voluntary muscles</font><font face="Arial" style="font-size: 13pt" color="#333333">
											are muscles that can be controlled 
											by the person. For example, the&nbsp; muscles 
											that move the arms and legs are 
											voluntary muscles.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Involuntary muscles</font><font face="Arial" style="font-size: 13pt" color="#333333">
											are those that can not be 
											controlled by the person. For 
											example, the muscles of the heart 
											are involuntary because they just 
											beat on their own. </font></p>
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