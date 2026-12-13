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
<title>Growing a Colony of Bacteria on Agar - Experiments - SciencePluz.com</title>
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
														Growing a Colony</font></p>
														<p align="center" style="margin-left: 10px; margin-top: -3px; margin-bottom: 0">
														<font face="Arial" style="font-size: 18pt">
														of Bacteria on Agar</font></p></td>
													</tr>
												</table>
											</div>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp; <br>
											Some things fascinate us, and even 
											greatly affect us, even if we don't 
											see them.&nbsp; Microscopic 
											organisms, for example, are 
											invisible to the naked eye, but they 
											affect other living organisms in 
											significant ways.&nbsp; </font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Bacteria are examples of microscopic 
											organisms that people are very 
											familiar with, mainly because some 
											of them can threaten our health. 
											Biologists study bacteria all the 
											time for a variety of reasons. This 
											experiment will teach you how to 
											grow a colony of bacteria, just like 
											a real biologist!</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-top: 0; margin-bottom: 0; margin-left:80px; margin-right:80px" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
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
											How can you grow and observe a 
											colony of bacteria safely and 
											conveniently? </font>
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
											a
											Petri dish with a lid, agar, cotton buds</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800000">
											Procedure:</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800000">&nbsp;</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt; " color="#333333">
											1. Prepare a Petri dish of agar. 
											Agar is a gelatinous material that 
											is used for growing bacteria 
											cultures. Just order a small bottle 
											of nutrient agar and follow the 
											instructions on how to prepare it in 
											the Petri dish. </font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt; " color="#333333">
											2. Once you have a Petri dish of 
											agar, use a cotton bud to swab 
											frequently touched objects, such as 
											the kitchen sink, a door handle, a 
											TV remote control, a computer 
											keyboard, or&nbsp; a used toy. </font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt; " color="#333333">&nbsp;</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt; " color="#333333">
											3. Rub the swab gently over the agar. 
											Make several horizontal and vertical 
											strokes until you've covered the 
											agar's entire surface.</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt; " color="#333333">&nbsp;</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
															4. Cover the Petri 
											dish with its lid then label the 
											dish with the name of the object 
											that you swabbed. Place the Petri 
											dish inside a resealable plastic 
											bag.&nbsp; Seal the bag and never 
											open it again.&nbsp; Just observe 
											your bacteria culture through the 
											clear plastic.</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											5. Place the dish in a warm 
											area and let it sit there for 2 or 3 days.</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt; " color="#333333">&nbsp;</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											6. Monitor the growth of your bacteria 
											colony each day by sketching your 
											observations and describing the changes.</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt; " color="#333333">&nbsp;</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt; " color="#333333">
											7. After this experiment, dispose of the 
											sealed plastic bag in the trash bin.&nbsp; 
											Remember: never open the sealed bag.</font></p>
											<p style="margin:0 40px; " align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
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
															<font face="Arial" style="font-size: 13pt" color="#CC0000">
															Bacteria</font><font face="Arial" style="font-size: 13pt" color="#333333">
															are microscopic, 
															single-celled, 
															living organisms 
															that are found 
															everywhere on Earth.&nbsp;&nbsp; 
															They survive in all 
															forms of land and 
															water, including 
															those in hostile 
															environments.&nbsp; 
															They also thrive on 
															other living 
															organisms, including 
															humans, and some of 
															them can cause 
															deadly diseases.&nbsp; 
															Fortunately, our 
															immune system can 
															protect us from most 
															of the bacteria 
															around us.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															The fact that they 
															are everywhere is 
															the reason why you 
															can swab almost any 
															everyday object and 
															grow a colony of 
															bacteria from that 
															swab.&nbsp; Agar is 
															an ideal place for 
															bacteria to grow in 
															and derive nutrients 
															from.</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
															</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">
															Bacteria reproduce 
															primarily through
															</font>
															<font face="Arial" style="font-size: 13pt" color="#CC0000">
															binary fission</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
															in which a bacterial 
															cell divides to form 
															two bacterial cells 
															that are genetically 
															identical to the 
															original cell. The 
															bacteria from your 
															swab will multiply 
															in great numbers 
															within a short 
															period of time.&nbsp; 
															In just a few days, 
															you may already see 
															bacteria colonies in 
															different colors on 
															your agar plate.&nbsp;</font></p>
											<p sizset="false" sizcache04484763431941159="59 130 57" style="margin-left:80px; margin-right:80px; margin-top:0; margin-bottom:0" align="justify">
															<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;&nbsp;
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