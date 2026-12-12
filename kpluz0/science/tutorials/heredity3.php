<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Heredity - Tutorials - SciencePluz.com</title>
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
								<span style="font-weight: 700">
								<font face="Arial" color="#990000" style="font-size: 20pt">								
								What is Heredity?</font></span>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Heredity</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is the passing of traits from 
											parents to offsprings.&nbsp;
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Traits</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											are the distinguishable qualities or characteristics 
											of an individual.&nbsp; Height and 
											eye color are examples of 
											traits.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Because of heredity, children share 
											certain traits with their parents or 
											grandparents.&nbsp; For example, a 
											child with brown eyes most likely 
											has at least one parent who also has 
											brown eyes.&nbsp; The parent passed 
											his or her trait, the brown eyes, to 
											the child.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Here are a few other examples of 
											human traits:&nbsp; hair color, skin 
											color, hair curliness, shapes of the 
											face features like the eyes, nose, 
											and lips. Taken together, an 
											individual's traits make him or her 
											different from other individuals. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="344" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/heredity5.jpg" width="455" height="261"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Narrow eyes, hands with 
														six fingers, dimples, 
														attached ear lobes, and 
														curly hair are traits 
														that parents can pass to 
														their children.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:100px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Traits that children get from their 
											parents are called</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											'inherited traits'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											All the examples of traits given 
											above are inherited traits because 
											they are traits that children inherit from their parents.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Not all traits are inherited traits.&nbsp; 
											Some traits of a person come from 
											the environment or from events that 
											have happened to the person after 
											birth.&nbsp; Such traits are called</font><font face="Arial" style="font-size: 13pt" color="#800080"> 
											'acquired traits'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											For example, a scar on a man's 
											forehead is an acquired trait. Maybe 
											he fell from his bike when he was a 
											child, cutting his forehead.&nbsp; 
											That cut is now the scar on his 
											forehead.&nbsp; It is an acquired 
											trait because he acquired it from 
											his fall, and did not inherit it 
											from his parents.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Other examples of acquired traits 
											are large muscles that one can get 
											from body-building and darker skin 
											that one can get from sunbathing. 
											Acquired traits can not be passed by 
											parents to their children.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="490" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/heredity3.jpg" width="434" height="163"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Large muscles from 
														body-building, dark skin 
														from sunbathing, and 
														scars are examples of 
														'acquired traits'. They 
														can NOT be inherited 
														from parents.</font></td>
													</tr>
												</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Heredity occurs not juts in humans, 
											but in plants, 
											animals, and other organisms as 
											well.&nbsp; 
											Because of heredity, plants and 
											animals also pass traits to their 
											offsprings.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											An </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'offspring'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a living thing that is born from 
											another living.&nbsp; The living 
											thing that produces or gives birth 
											to it is called its </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'parent'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Examples of inherited 
											traits in plants include:</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1) the height or size of the plant</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2) the color, size, and shape of flowers</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3) the color, size, and shape of pods</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4) the color, size, and shape of seeds</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Examples of inherited 
											traits in animals include:</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1) the height or size of the animal</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											2) the general structure and 
											construction of the body</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											3) the color, size, and shape of the 
											various features of the head</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											4) the structure and color of the 
											body covering, e.g., fur, feathers,  
											scales</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											5) the shape and structure of the limbs 
											and appendages</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="344" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/heredity2.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Animals also pass their 
														traits to their 
														offsprings. This is why 
														animals' offsprings also 
														look like their parents.&nbsp;&nbsp; </font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:100px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The study of heredity is called
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'genetics</font><font face="Arial" style="font-size: 13pt" color="#333333">'.&nbsp; 
											A person who studies heredity is 
											called a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'geneticist'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
											<b>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Chromosomes, DNA,</font></b></p>
											<p style="margin-top: 0; margin-bottom: 0">
											<b>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Genes, and Traits</font></b></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											How are traits passed from parents 
											to offsprings?</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt">&nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											All living things have one or more </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											cells</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp; 
											The nucleus of these cells contains 
											chromosomes, which are threadlike 
											structures that contain nucleic 
											acids and protein.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Chromosomes contain </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'DNA'</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which stands for 'deoxyribonucleic 
											acid'.&nbsp; 
											DNA is a self-replicating nucleic 
											acid that carries the genetic 
											information for the development and 
											functioning of an organism.</font><font face="Arial" style="font-size: 13pt"> 
											T</font><font face="Arial" style="font-size: 13pt" color="#333333">here are 23 pairs 
											of chromosomes in the human cell.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Most DNA molecules consist of two 
											strands coiled around each other, 
											forming a double helix. The two DNA 
											strands are known as </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'polynucleotides'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											since they consist of repeating 
											simpler units called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'nucleotides'</font><font face="Arial" style="font-size: 13pt" color="#333333">.
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="344" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/dna.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														A DNA 
														molecule looks like two 
														spirals with sticks 
														between them.</font></td>
													</tr>
												</table>
											</div>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Each nucleotide in the DNA strands 
											is composed of a nitrogen-containing
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											nucleobase</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											a monosaccharide sugar called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											deoxyribose</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											and a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											phosphate</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											group.&nbsp; The nucleobase in the 
											nucleotide can be any of the 
											following: guanine (G), adenine (A), 
											thymine (T), or cytosine (C).&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The nucleotides are connected to one 
											another in a chain by covalent bonds 
											between the sugar of one nucleotide 
											and the phosphate of the next. Each 
											strand's backbone therefore consists 
											of alternating deoxyribose and 
											phosphate units. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Each nucleobase in one strand is 
											paired with a corresponding 
											nucleobase in the other strand.&nbsp; 
											Guanine (G) can only be paired with 
											cytosine (C) while adenine (A) can 
											only be paired with thymine (T). 
											Hydrogen bonds bind the paired 
											nucleobases of the two separate 
											strands.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">DNA contains small 
											sections called </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'genes'</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											Genes are the basic heredity units 
											that determine the various traits of 
											an individual.
											Parents pass their genes to their 
											offsprings, which is how 
											parents pass their traits to their 
											offsprings. </font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="344" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/heredity1.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Different genes are just 
														different sections of the 
														DNA. The DNA is packed 
														inside the chromosome.&nbsp;
														</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Many organisms, including 
											humans, have two parents.&nbsp; One 
											parent is&nbsp; male (father) while 
											the other is female (mother).&nbsp; 
											An organism with two parents gets 
											its genes from both of them.&nbsp; 
											Half of its genes will come from its 
											father and half of its genes will 
											come from its mother.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											There are also many living things 
											that come from only one parent.&nbsp; 
											A living thing with only one parent 
											will get all its genes from that 
											parent.&nbsp; Since they have the 
											same genes, they are genetically 
											identical and will be exact copies 
											of each other. An offspring that is an exact 
											copy of its parent is said to be 
											a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'clone'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											of its parent.&nbsp; </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp; &nbsp;</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A trait that you can see in a living 
											thing is called a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'phenotype'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp;
											For example, blonde hair, blue eyes, 
											white skin, and long legs are 
											phenotypes.
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The set of genes that's responsible 
											for a certain phenotype is 
											called a
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'genotype'</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="344" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/phenotypes.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Black hair, brown eyes, 
														and brown skin are 
														common phenotypes seen 
														in Filipinos. Blonde 
														hair, blue eyes, and 
														white skin are 
														phenotypes more commonly 
														seen in Americans and 
														Europeans.</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0">
											<b>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											Mendel's Laws</font></b></p>
											<p style="margin-top: 0; margin-bottom: 0">
											<b>
											<font face="Arial" style="font-size: 16pt" color="#990000">
											of Heredity</font></b></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:100px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt; font-weight: 400; " color="#800080">
											Johann Gregor Mendel</font><font face="Arial" style="font-size: 13pt; font-weight: 400; " color="#333333">
											(1822-1884) 
											is known as the &quot;Father of Genetics&quot;.&nbsp; It was he who 
											discovered the basic laws of how 
											traits are passed from parents to 
											offsprings.</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:100px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:100px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt; font-weight: 400; " color="#333333">
											For thousands of years before Mendel 
											was born, people have already known 
											that living things pass their traits 
											to their offsprings.&nbsp; They just 
											didn't know how it happens.&nbsp; 
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:100px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:100px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt; font-weight: 400; " color="#333333">
											In the past, people would simply pair off two 
											plants or animals as parents and 
											hope that they would get the 
											offspring that they want.&nbsp; 
											Sometimes it works,&nbsp; sometimes 
											it doesn't.</font><span style="font-weight: 400"><font face="Arial" style="font-size: 13pt" color="#333333">
											Mendel's basic laws of heredity now guide us 
											in the proper breeding of plants and 
											animals so that we can derive the offsprings that we 
											want from them.&nbsp;
											</font></span></p>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Mendel studied heredity with 
											common pea plants (Pisum sativum). 
											Through the selective cross-breeding 
											of these pea plants&nbsp; over many 
											generations, Mendel discovered that 
											some traits appear in offsprings 
											without any blending of the parents' 
											traits.&nbsp;
											</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											For instance, the color of the pea 
											flowers only come out as either 
											purple or white.&nbsp; No colors in 
											between these purple and white 
											colors are ever observed in pea 
											flowers.&nbsp; This means that the 
											color of pea flowers can not be 
											blended. At that time, most 
											biologists believed that all traits 
											can be blended from generation to 
											generation.&nbsp;
											</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Mendel noticed that seven traits 
											seem to occur in only one of two 
											forms. These traits are:</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											1) flower color, which can only be 
											purple or white,<br>
											2) flower position, which can only 
											be axil or terminal,<br>
											3) stem length, which can only be 
											long or short,<br>
											4) seed shape, which can only be 
											round or wrinkled,<br>
											5) seed color, which can only be 
											yellow or green,<br>
											6) pod shape, which can only be 
											inflated or constricted, and<br>
											7) pod color, which can only be 
											yellow or green.</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The offsprings that Mendel got from 
											a parent that only produced yellow 
											seeds and a parent that only 
											produced green seeds all have yellow 
											seeds.&nbsp; None of them gave green 
											seeds. These offsprings are the 
											first filial generation offsprings, 
											or F1 offsprings.</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
											</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											If two of these F1 offsprings are 
											made to produce offsprings, the 
											offsprings that they will produce 
											are the second filial generation 
											offsprings, or F2 offsprings.&nbsp; 
											Mendel found out that F2 offsprings 
											always come out in a yellow-to-green 
											ratio of 3:1.&nbsp; This means that 
											for every four F2 offsprings 
											produced, three of them always have 
											yellow seeds and one of them always 
											has green seeds.&nbsp; </font>
											</span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											These experiments and observations 
											allowed
											Mendel to come up with three laws of 
											heredity: 1) the Law of Segregation, 
											2) the Law of Independent 
											Assortment, and 3) the Law of 
											Dominance.</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											&nbsp;
											</font></span></h2>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<u>
											<font face="Arial" style="font-size: 13pt; " color="#800080">
											The Law of Segregation</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											This law states that allele pairs 
											segregate (separate) during sex cell 
											formation, and randomly unite at 
											fertilization.</font></span></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A gene for a trait may come in two 
											or more different forms or versions. 
											Each of these alternative forms is 
											called an </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'allele'</font><font face="Arial" style="font-size: 13pt" color="#333333">.&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Each of the parents of an offspring 
											has a pair of alleles for each gene. 
											When a sex cell (egg cell or sperm 
											cell) is produced, these alleles are 
											segregated from each other such that 
											only one of them can go into the sex 
											cell. </font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When the egg cell from the female 
											parent unites with the sperm cell of 
											the male parent, fertilization takes 
											place and the zygote (which will 
											develop into the offspring) is 
											produced.&nbsp; This zygote inherits 
											a pair of alleles for each gene, one 
											from each parent.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In short, an individual always 
											inherits genes in pairs, with each 
											pair consisting of an allele from 
											each
											parent. </font></span>
											<font face="Arial" style="font-size: 13pt; " color="#333333">
											&nbsp;</font></p>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></span></h2>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<u>
											<font face="Arial" style="font-size: 13pt; " color="#800080">
											The Law of Independent Assortment</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											This law states that genes for different 
											traits are sorted separately from 
											one another so that the inheritance 
											of one trait is not dependent on the 
											inheritance of another. This means 
											that traits are passed on to 
											offsprings independently of each 
											another.</font></p>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></span></h2>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<u>
											<font face="Arial" style="font-size: 13pt; " color="#800080">
											The Law of Dominance</font></u></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											This law states that an organism 
											with different alleles of a gene will 
											express the form that is dominant.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											For a given gene, one allele is 
											always more dominant than another 
											allele.&nbsp; When two different 
											alleles are inherited by an 
											individual for a given gene, only 
											one of them can be expressed.&nbsp; 
											The allele that is expressed is 
											called the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'dominant'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											allele.&nbsp; The other allele, 
											which is hidden (not expressed), is 
											called the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											'recessive'</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											allele.&nbsp;&nbsp; A dominant 
											allele is always expressed if it is 
											present.</font></p>
											<p align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											A recessive allele that a parent has may not 
											show up in an offspring, but the 
											offspring still has that gene so it 
											can still be passed to the 
											offspring's offspring.&nbsp; It will 
											be expressed if it is eventually 
											paired with the same allele. This is 
											why some people have traits that are 
											seen in their grandparents, but not 
											seen in their parents.</font></span></h2>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<div align="left">
												<table border="0" width="433" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 10; margin-bottom: 10">
													<tr>
														<td>
														<p style="margin-bottom: 3px">
														<img border="0" src="images/heredity4.jpg"></td>
													</tr>
													<tr>
														<td>
														<p align="justify">
														<font face="Arial" style="font-size: 11pt" color="#444444">
														Albinos are animals that 
														are white with red or 
														blue eyes. Parents who 
														are not albinos can have 
														albino offsprings if 
														both of them carry the 
														genes for it.</font><font face="Arial" style="font-size: 11pt">
														</font></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:100px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; </font></p>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Although Mendel worked with plants, 
											his laws of heredity are true for 
											other kinds of living things.</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
											</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Let's go back to Mendel's 
											experiments with the yellow and 
											green pea seeds and apply his laws 
											to understand what's happening.</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											First, let's represent the allele 
											for yellow seeds as 'Y' and the 
											allele for green seeds as 'G'.&nbsp; 
											The allele pair of the parent that 
											only produced yellow seeds is 'YY'. 
											The allele pair of the parent that 
											only produced green seeds is 'GG'.</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											When these parents produce an 
											offspring, the first parent will 
											always contribute a 'Y' allele, 
											since it only has 'Y' alleles.&nbsp; 
											The second parent will always 
											contribute a 'G' allele, since it 
											only has 'G' alleles.</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											This is why all their offsprings 
											will have an allele pair of 'YG'.&nbsp; 
											Since 'Y' is the dominant allele, 
											all the F1 offsprings will have 
											yellow seeds.</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Offsprings of the F1 offsprings can 
											now inherit either a 'Y' or a 'G' 
											allele from either parent.&nbsp; 
											This means that the allele pairs 
											that they, the F2 offsprings, can 
											possibly inherit are: 'YY', 'YG', 'GY', 
											and 'GG'.</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></span></h2>
											<h2 align="justify" style="margin-left: 80px; margin-right: 80px; margin-top:0; margin-bottom:0">
											<span style="font-weight: 400">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Since 'Y' is the dominant allele, 
											the allele pairs 'YY', 'YG', and 'GY' 
											will result in yellow seeds. Only 
											the allele pair 'GG' will result in 
											green seeds.&nbsp; This is where the 
											yellow-to-green ratio of 3:1 came 
											from.</font></span></h2>
								<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
								</div>
											<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
								</div>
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