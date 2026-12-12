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
										<p align="center" style="margin-top: 50px; margin-bottom: 0; margin-left:80px; margin-right:80px">
										<span style="font-weight: 700">
										<font face="Arial" style="font-size: 22pt" color="#990000">
										Types of Prepositions </font></span></p>
										
										<div align="center">
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp; &nbsp;&nbsp;
											</font></p>
<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											<strong>Simple Prepositions - </strong>
											</font></p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ These prepositions are constructed by only one word like -</font></p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ <strong>On</strong>, <strong>at</strong>, <strong>about</strong>, <strong>with</strong>, <strong>after</strong>, <strong>for,</strong> etc. </font> </p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ <em>He found the book </em><strong>about</strong><em> dogs </em><strong>on</strong><em> the table, </em><strong>in</strong><em> the bedroom. </em></font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px"><font face="Arial" style="font-size: 13pt" color="#333333"><strong>Double Prepositions- </strong></font></p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ These prepositions are formed by combining two words or two Simple Prepositions-</font></p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ <strong>Into</strong>, <strong>within</strong>, <strong>upon</strong>, <strong>onto, </strong>etc.</font></p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ <em>The dog jumped </em><strong>onto</strong><em> the bed and left marks </em><strong>upon</strong><em> the sheets. </em></font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px"><font face="Arial" style="font-size: 13pt" color="#333333"><strong>Compound Prepositions- </strong></font></p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ These prepositions are formed by attaching a preposition as a prefix to a word. In the words that begin with ‘a’ like <strong>above </strong>or ‘be’ in <strong>beside</strong> or ‘in’ in <strong>within</strong> ‘a’, ‘be’ and ‘in’ act as prepositions.</font></p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ <strong>About</strong>, <strong>above</strong>, <strong>behind</strong>, <strong>within</strong>, <strong>inside</strong>, <strong>between,</strong> etc.</font></p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ <em>He was angry <strong>to</strong> see the dog </em><strong>inside</strong><em> the room and mud </em><strong>between</strong><em> the sheets. </em></font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px"><font face="Arial" style="font-size: 13pt" color="#333333"><strong>Participle Prepositions- </strong></font></p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ Participles are actually verbs that end with ‘-en’ or ‘-ing’. As these verbs were commonly and very popularly used as prepositions by the people, these verbs have been given a special status as prepositions. </font> </p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ <strong>Considering</strong>, <strong>during</strong>, <strong>given</strong>, <strong>including</strong> etc.</font></p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ <strong><em>Considering</em></strong><em> what he had <strong>to</strong> work with, he did a pretty good job. </em></font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px"><font face="Arial" style="font-size: 13pt" color="#333333"><strong>Phrase Prepositions- </strong></font></p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ These prepositions are a combination of <strong>the preposition </strong>+ <strong><em>a modifier (optional) </em></strong>+ <strong><em>the object</em></strong><em>.</em> They are used to modify the nouns, verbs or sentences and also complete clauses.</font></p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ <strong>At home</strong>,<strong> in time</strong>,<strong> with me</strong>,<strong> from my father</strong>,<strong> under the blanket, </strong>etc.</font></p>
																							<p style="margin-left: 120px;margin-right:100px" align="justify"><font face="Arial" style="font-size: 13pt" color="#333333">§ <em>The clothes left </em><strong>on the bed</strong><em> have been ironed and kept back. </em>In this sentence, ‘on the bed’ is acting as an adjective.</font></p>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px"><font face="Arial" style="font-size: 13pt" color="#333333">These classifications are based on the construction of the prepositions themselves. Apart from this, prepositions are also categorized based on their use in a sentence as -</font></p>
																							<ul>
																								<li>
																								<p align="justify" style="margin-left: 80px; margin-right: 80px"><font face="Arial" style="font-size: 13pt"><a href="http://www.englishleap.com/grammar/prepositions-of-place"><strong><font color="#333333">Prepositions of Place</font></strong></a></font></li>
																								<li>
																								<p align="justify" style="margin-left: 80px; margin-right: 80px"><font face="Arial" style="font-size: 13pt"><a href="http://www.englishleap.com/grammar/prepositions-of-time"><strong><font color="#333333">Prepositions of Time</font></strong></a></font></li>
																								<li>
																								<p align="justify" style="margin-left: 80px; margin-right: 80px"><font face="Arial" style="font-size: 13pt"><a href="http://www.englishleap.com/grammar/prepositions-of-movement"><strong><font color="#333333">Prepositions of Movement</font></strong></a></font></li>
																							</ul>
																							<p align="justify" style="margin-left: 80px; margin-right: 80px">&nbsp;<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											&nbsp;&nbsp; </p>
											<div class="wrapper">
												<div id="static-pages">
													<div class="page-width">
														<div id="free-resources" class="page-right-side">
															<div class="page-chunk adjectives">
																<div class="page-chunk-pad">
																	<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">&nbsp;</p>
																	<p style="margin-left: 108pt;">&nbsp;</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0">
											<font face="Arial" style="font-size: 13pt">&nbsp;&nbsp;
											</font></p>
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