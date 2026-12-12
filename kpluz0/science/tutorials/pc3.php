<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>


<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Plants and their Characteristics - Tutorials - SciencePluz.com</title>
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
		<table border="0" width="800" cellspacing="0" cellpadding="0" id="table7">
			<tr>
				<td>
				<table border="0" width="100%" cellspacing="0" cellpadding="0" id="table61">
					<tr>
						<td colspan="3">
						<img border="0" src="../images/tutorials-top.jpg"></td>
					</tr>
					<tr>
						<td background="../images/tutorials-left.jpg" valign="top" width="94">
						&nbsp;</td>
						<td background="../images/tutorials-middle.jpg" height="645" valign="top" width="613">
						<div align="center">
							<table border="0" width="613" cellspacing="0" cellpadding="0" id="table97">
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 50px; margin-bottom: 55px">
									<img border="0" src="../tutorials/images/note-pc.jpg"></td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:40px">
											<a href="pc-what-are-plants3.php">
											<img border="0" id="plants-home25"  src="../tutorials/images/plantsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'plants-home25', /*url*/'images/plantsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'plants-home25', /*url*/'images/plantsa.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 40px">
											<a href="pc-plant-types3.php">
											<img border="0" id="plants-types-home26"  src="../tutorials/images/plants-typesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'plants-types-home26', /*url*/'images/plants-typesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'plants-types-home26', /*url*/'images/plants-typesa.jpg')"></a><?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 40px">
											<a href="pc-angiosperms2.php">
											<img border="0" id="angiosperms-home27"  src="../tutorials/images/angiospermsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'angiosperms-home27', /*url*/'images/angiospermsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'angiosperms-home27', /*url*/'images/angiospermsa.jpg')"></a><?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:40px">
											<a href="pc-non-flowering1.php">
											<img border="0" id="gymnosperms-home29"  src="../tutorials/images/gymnospermsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'gymnosperms-home29', /*url*/'images/gymnospermsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'gymnosperms-home29', /*url*/'images/gymnospermsa.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 40px">
																						<a href="pc-mdcots1.php">
											<img border="0" id="mono-dicots-home30"  src="../tutorials/images/mono-dicotsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'mono-dicots-home30', /*url*/'images/mono-dicotsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'mono-dicots-home30', /*url*/'images/mono-dicotsa.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 40px">
											<?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<a href="pc-plant-parts3.php">
											<img border="0" id="plants-parts-home31"  src="../tutorials/images/plants-partsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'plants-parts-home31', /*url*/'images/plants-partsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'plants-parts-home31', /*url*/'images/plants-partsa.jpg')"></a></td>
								</tr>
								</table>
							<table border="0" width="613" cellspacing="0" cellpadding="0" id="table116">
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:40px">
											<a href="pc-leaves2.php">
											<img border="0" id="leaf-parts-home31"  src="../tutorials/images/leaf-partsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'leaf-parts-home31', /*url*/'images/leaf-partsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'leaf-parts-home31', /*url*/'images/leaf-partsa.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 40px">
											<a href="pc-flowers2.php">
											<img border="0" id="flower-parts-home30"  src="../tutorials/images/flower-partsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'flower-parts-home30', /*url*/'images/flower-partsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'flower-parts-home30', /*url*/'images/flower-partsa.jpg')"></a>											</td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 40px">
											<a href="pc-plant-reproduction2.php"><img border="0" id="plant-reproduction-home32"  src="../tutorials/images/plant-reproductiona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'plant-reproduction-home32', /*url*/'images/plant-reproductionb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'plant-reproduction-home32', /*url*/'images/plant-reproductiona.jpg')"></a>  
											</a>
											</td>
								</tr>
								</table>
							<table border="0" width="613" cellspacing="0" cellpadding="0" id="table118">
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:40px">
											<a href="pc-photosynthesis2.php">
											<img border="0" id="photosynthesis-home32"  src="../tutorials/images/photosynthesisa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'photosynthesis-home32', /*url*/'images/photosynthesisb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'photosynthesis-home32', /*url*/'images/photosynthesisa.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 40px">
																						</td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 40px">
											<?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											</td>
								</tr>
								</table>
							<table border="0" width="613" cellspacing="0" cellpadding="0" id="table117">
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											&nbsp;</td>
									<td width="204" align="center">
									<p style="margin-top: 15px; margin-bottom: 60px">
											<a href="home-tutorials.php">
											<img border="0" id="backt-home32"  src="../tutorials/images/backta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'backt-home32', /*url*/'images/backtb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'backt-home32', /*url*/'images/backta.jpg')"></a>											</td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-div.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											</td>
								</tr>
								</table>
						</div>
						</td>
						<td background="../images/tutorials-right.jpg" height="645" valign="top" width="93">
						&nbsp;</td>
					</tr>
					<tr>
						<td colspan="3">
						<img border="0" src="../images/tutorials-bottom.jpg"></td>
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
		<p align="center" style="margin-top: 5px; margin-bottom: 5px">
		<font face="Arial" size="2">&nbsp;</font></div>
</div>

</body>

</html>