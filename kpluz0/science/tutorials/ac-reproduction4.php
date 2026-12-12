<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Animal Reproduction - Tutorials - SciencePluz.com</title>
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
								Animal Reproduction</font></span><p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Animal reproduction</font><font face="Arial" style="font-size: 13pt" color="#333333">
											is the creation of one or more new 
											animals from existing animals. It is 
											very important. Without 
											reproduction, animals that die will 
											not be replaced by new animals, 
											causing animal populations to die 
											out. </font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											There are two 
											major types of animal reproduction: 
											asexual reproduction and sexual 
											reproduction. </font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Asexual reproduction</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a form of reproduction in which 
											the offspring come from only one 
											parent.&nbsp; Because there is only 
											one parent, the genes of the 
											offspring will all come from that 
											parent.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Sexual reproduction</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											on the other hand, is a form of 
											reproduction in which the offspring 
											is created by combining the genes of 
											two parents. Offspring arising from 
											sexual reproduction will inherit 
											genes from both parents.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="61%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/animal-reproduction1.jpg" width="445" height="154"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Every animal species must 
													reproduce or it will die 
													out.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Asexual</font></span><p style="margin-top: 0px; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Reproduction</font></span><br/><br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In asexual reproduction, only one 
											individual produces the offspring.&nbsp; 
											The offspring will inherit all its 
											genes from that single parent, and 
											will therefore be genetically 
											identical to the parent. Many 
											invertebrates reproduce asexually.
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Asexual reproduction may happen by: 
											1) budding, 2) gemmules, 3) 
											fragmentation, 4) regeneration, and 
											5) parthenogenesis.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Budding</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Budding is a form of asexual 
											reproduction in which the offspring 
											grows out of the parent's body. 
											Hydras reproduce by budding.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="30%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/hydra.jpg" width="147" height="183"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Hydras reproduce by growing 
													buds that become new 
													offsprings.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Gemmules</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Gemmules are internal buds released 
											by the parent so that these will 
											grow into its offspring. Sponges 
											reproduce by gemmules.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="42%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/sponge.jpg"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Sponges (left) release 
													gemmules (right) in order to 
													reproduce.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Fragmentation</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Fragmentation is a form of asexual 
											reproduction in which the body of 
											the parent breaks into pieces that 
											can each produce an offspring.
											Planarians 
											reproduce by fragmentation.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Regeneration</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Regeneration refers to asexual 
											reproduction wherein a piece of the 
											parent's body gets detached and 
											develops into the offspring. 
											Regeneration is common among 
											echinoderms such as starfish and sea 
											cucumbers.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="43%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/starfish.jpg" width="137" height="187"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Starfish can reproduce 
													through regeneration. New 
													arms and a new body grow 
													from a single arm shed by an 
													individual, producing a new 
													starfish.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt; text-decoration: underline" color="#800080">
											Parthenogenesis</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Parthenogenesis is asexual 
											reproduction in which the parent 
											produces eggs that can grow into 
											offspring even if the eggs are not 
											fertilized. Bees, wasps, and ants 
											are examples of animals that 
											reproduce by parthenogenesis.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="41%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/bonnethead.jpg" width="250" height="147"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Parthenogenesis was 
													confirmed in bonnethead sharks 
													when one female gave birth 
													to a pup in a zoo in 
													Nebraska. There were no 
													males in the tank.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Asexual reproduction is common in 
											animals that can not move or need to 
											stay in just one place. With asexual 
											reproduction, such animals don't 
											need to find mates.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											One disadvantage of asexual 
											reproduction is that it creates 
											individuals with identical traits.&nbsp; 
											This means that they share the same 
											weaknesses.&nbsp; A change in the 
											environment that makes a shared 
											weakness of a species fatal will 
											wipe out all members of that 
											species.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											
											<p style="margin-top: 0; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Sexual</font></span><p style="margin-top: 0px; margin-bottom: 0" align="center">
								<span style="font-weight: 700">
								<font face="Arial" style="font-size: 16pt" color="#990000">
								Reproduction</font></span><br/><br/>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											In 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											sexual reproduction</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											two parent individuals produce 
											offspring which inherit genes from 
											both parents. As such, sexual 
											reproduction produces offspring that 
											resemble their parents, but are not 
											identical to them.
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Sexual reproduction in animals 
											involves the </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											fusion</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											(joining) of two </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											gametes</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											(sex cells), one coming from the 
											male parent and the other coming 
											from the female parent.&nbsp; The 
											male gamete is generally called
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											sperm cell</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											while the female gamete is called
											an
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											egg cell</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											or </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											ovum</font><font face="Arial" style="font-size: 13pt" color="#333333">.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333"> 
											&nbsp;&nbsp; </font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">Usually, the sperm 
											cell is
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											motile</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											possessing a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											flagellum</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											that it uses to move about and find 
											the ovum. The ovum, on the other 
											hand, is 
											non-motile but larger in size than the male gamete.<br>
											&nbsp;&nbsp; </font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											The fusion of the gametes, called
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											fertilization</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											forms a </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											zygote</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											Through many cell divisions, this 
											zygote will eventually develop and 
											grow into the offspring. </font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="39%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/fertilization.jpg"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Fertilization is the process 
													wherein the sperm cell fuses 
													with the egg cell.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">
											Fertilization can either be external 
											or internal.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											External fertilization</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a process wherein the eggs are 
											fertilized outside the body of the 
											female parent.&nbsp; </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											Internal fertilization</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											is a process in which the eggs are 
											fertilized within the female 
											parent's reproductive tract.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											</font>
											</p>
											<div align="left">
											<table border="0" width="41%" cellspacing="0" cellpadding="0" style="margin-left: 80; margin-top: 5; margin-bottom: 5">
												<tr>
													<td>
													<font face="Arial" style="font-size: 13pt">
											<img border="0" src="images/angelfish.jpg" width="214" height="175"></font></td>
												</tr>
												<tr>
													<td>
													<font face="Arial" style="font-size: 11pt" color="#444444">
													Female angelfish lay their 
													eggs on plants first before 
													the eggs are fertilized 
													externally by the male 
													angelfish.</font></td>
												</tr>
											</table>
											</div>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;
											</font>
											</p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">The genetic information inherited by 
											the zygote from the gametes is 
											contained in what are known as
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											genes</font><font face="Arial" style="font-size: 13pt" color="#333333">. 
											These genes are carried by </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											chromosomes</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											which are in the nuclei of the 
											gametes. The gametes are </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											haploid</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											(containing only one set of 
											chromosomes) while the resulting 
											zygote is </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											diploid</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											(containing two sets of 
											chromosomes).<br>
											&nbsp;&nbsp;
											<br>
											Sexual reproduction 
											introduces new combinations of genes 
											within a group or population of 
											animals.&nbsp; The larger </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											variety</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											of traits of individual animals 
											arising from this phenomenon results 
											in a population that is less 
											vulnerable to changes in 
											environmental factors. This is one
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											advantage</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											that sexual reproduction has over 
											asexual reproduction.</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">&nbsp;&nbsp;
											&nbsp;&nbsp;
											&nbsp;&nbsp;
											</font></p>
											<p style="margin-left: 80px; margin-right: 80px; margin-top: 0; margin-bottom: 0" align="justify">
											<font face="Arial" style="font-size: 13pt" color="#333333">In many animals, sexual reproduction is not a continuous 
											activity that can happen anytime. It is subject to certain 
											patterns and cycles that are often 
											linked to environmental conditions 
											that will allow effective 
											reproduction of the organisms.<br>
											&nbsp;&nbsp;&nbsp;
											<br>
											For example, many mammals have 
											</font>
											<font face="Arial" style="font-size: 13pt" color="#800080">estrous cycles</font><font face="Arial" style="font-size: 13pt" color="#333333">, 
											or recurring reproductive cycles.&nbsp; 
											Estrous cycles are marked by 
											physiologic changes induced by 
											reproductive hormones, and determine 
											when an animal becomes sexually 
											receptive. They start after sexual 
											maturity in females and are 
											interrupted by </font>
											<font face="Arial" style="font-size: 13pt" color="#800080">
											anestrous phases</font><font face="Arial" style="font-size: 13pt" color="#333333"> 
											(intervals of reproductive 
											inactivity) or pregnancies. </font>
											</p>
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
								<img border="0" src="../../images/lessons-gen-bottom.jpg" width="900"></td>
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