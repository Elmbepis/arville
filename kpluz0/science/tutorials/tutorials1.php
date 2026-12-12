<?php
require_once __DIR__ . '/../../auth-tutorial.php';
$grd = kpluzRequireTutorialSession('../../login.php');
?>

<html>

<head>
<meta http-equiv="Content-Language" content="en-us">
<meta http-equiv="Content-Type" content="text/html; charset=windows-1252">
<title>Science Tutorials - SciencePluz.com</title>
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

<body background="../../images/bluetop-bg.jpg" style="background-repeat: repeat-x; background-position: top left;" onload="FP_preloadImgs(/*url*/'../../images/header1c.jpg', /*url*/'../../images/header1b.jpg', /*url*/'../../images/header2c.jpg', /*url*/'../../images/header2b.jpg', /*url*/'../../images/header3c.jpg', /*url*/'../../images/header3b.jpg', /*url*/'../../images/header4c.jpg', /*url*/'../../images/header4b.jpg', /*url*/'../../images/header5c.jpg', /*url*/'../../images/header5b.jpg', /*url*/'../../images/header6c.jpg', /*url*/'../../images/header6b.jpg')">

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
						<td background="../images/tutorials-middle.jpg" height="886" valign="top" width="613">
						<div align="center">
							<table border="0" width="613" cellspacing="0" cellpadding="0" id="table97">
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 30px; margin-bottom: 40px">
									<img border="0" src="../images/note-life-living.jpg" width="247" height="119"></td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="pc1.php">
											<img border="0" id="tmenu-plants-home24"  src="../images/tmenu-plantsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-plants-home24', /*url*/'../images/tmenu-plantsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-plants-home24', /*url*/'../images/tmenu-plantsa.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="ac1.php">
											<img border="0" id="tmenu-animal-traits-home26"  src="../images/tmenu-animal-traitsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-animal-traits-home26', /*url*/'../images/tmenu-animal-traitsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-animal-traits-home26', /*url*/'../images/tmenu-animal-traitsa.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="anatomy1.php">
											<img border="0" id="tmenu-anatomy-home26"  src="../images/tmenu-anatomya.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-anatomy-home26', /*url*/'../images/tmenu-anatomyb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-anatomy-home26', /*url*/'../images/tmenu-anatomya.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="microbes1.php">
											<img border="0" id="tmenu-microbes-home25"  src="../images/tmenu-microbesa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-microbes-home25', /*url*/'../images/tmenu-microbesb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-microbes-home25', /*url*/'../images/tmenu-microbesa.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a>
											<a href="heredity1.php">
											<img border="0" id="tmenu-heredity-home25"  src="../images/tmenu-hereditya.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-heredity-home25', /*url*/'../images/tmenu-heredityb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-heredity-home25', /*url*/'../images/tmenu-hereditya.jpg')"></a></td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											&nbsp;</td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 15px; margin-bottom: 40px">
									<img border="0" src="../images/note-fme.jpg" width="247" height="119"></td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="matter1.php">
											<img border="0" id="tmenu-matter-home27"  src="../images/tmenu-mattera.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-matter-home27', /*url*/'../images/tmenu-matterb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-matter-home27', /*url*/'../images/tmenu-mattera.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="fm1.php">
											<img border="0" id="tmenu-force-home28"  src="../images/tmenu-forcea.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-force-home28', /*url*/'../images/tmenu-forceb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-force-home28', /*url*/'../images/tmenu-forcea.jpg')"></a><?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="lhs1.php">
											<img border="0" id="tmenu-light-home29"  src="../images/tmenu-lighta.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-light-home29', /*url*/'../images/tmenu-lightb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-light-home29', /*url*/'../images/tmenu-lighta.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="em1.php">
											<img border="0" id="tmenu-em-home26"  src="../images/tmenu-ema.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-em-home26', /*url*/'../images/tmenu-emb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-em-home26', /*url*/'../images/tmenu-ema.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											</td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 15px; margin-bottom: 40px">
									<img border="0" src="../images/note-earth-space.jpg" width="247" height="119"></td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="ea1.php">
											<img border="0" id="tmenu-earth-home26"  src="../images/tmenu-eartha.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-earth-home26', /*url*/'../images/tmenu-earthb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-earth-home26', /*url*/'../images/tmenu-eartha.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="wc1.php">
											<img border="0" id="tmenu-weather-home27"  src="../images/tmenu-weathera.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-weather-home27', /*url*/'../images/tmenu-weatherb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-weather-home27', /*url*/'../images/tmenu-weathera.jpg')"></a><?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="rm1.php">
											<img border="0" id="tmenu-rocks-home28"  src="../images/tmenu-rocksa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-rocks-home28', /*url*/'../images/tmenu-rocksb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-rocks-home28', /*url*/'../images/tmenu-rocksa.jpg')"></a></td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="pla2.php">
											<img border="0" id="tmenu-planets-home29"  src="../images/tmenu-planetsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-planets-home29', /*url*/'../images/tmenu-planetsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-planets-home29', /*url*/'../images/tmenu-planetsa.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="hb1.php">
											<img border="0" id="tmenu-stars-home30"  src="../images/tmenu-starsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-stars-home30', /*url*/'../images/tmenu-starsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-stars-home30', /*url*/'../images/tmenu-starsa.jpg')"></a><?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											</td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 15px; margin-bottom: 40px">
									<img border="0" src="../images/note-environment.jpg" width="247" height="119"></td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="green1.php">
											<img border="0" id="tmenu-green-home27"  src="../images/tmenu-greena.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-green-home27', /*url*/'../images/tmenu-greenb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-green-home27', /*url*/'../images/tmenu-greena.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="pollution1.php">
											<img border="0" id="tmenu-pollution-home28"  src="../images/tmenu-pollutiona.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-pollution-home28', /*url*/'../images/tmenu-pollutionb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-pollution-home28', /*url*/'../images/tmenu-pollutiona.jpg')"></a><?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											</td>
								</tr>
								<tr>
									<td width="1027" align="center" colspan="3">
									<p style="margin-top: 15px; margin-bottom: 40px">
									<img border="0" src="../images/note-others.jpg" width="247" height="119"></td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:30px">
											<a href="scientists1.php">
											<img border="0" id="tmenu-scientists-home28"  src="../images/tmenu-scientistsa.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-scientists-home28', /*url*/'../images/tmenu-scientistsb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-scientists-home28', /*url*/'../images/tmenu-scientistsa.jpg')"></a></td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											<a href="lab1.php">
											<img border="0" id="tmenu-lab-home29"  src="../images/tmenu-laba.jpg"  onmouseover="FP_swapImg(1,0,/*id*/'tmenu-lab-home29', /*url*/'../images/tmenu-labb.jpg')"   onmouseout="FP_swapImg(0,0,/*id*/'tmenu-lab-home29', /*url*/'../images/tmenu-laba.jpg')"></a><?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 30px">
											</td>
								</tr>
								<tr>
									<td width="204" align="center">
									<p style="margin-top:0; margin-bottom:0">
											&nbsp;</td>
									<td width="204" align="center">
									<p style="margin-top: 0; margin-bottom: 0">
											<?php $tutorlink="elem-tutor-distributive-mult.php?grade=".$grd; echo "<a href='$tutorlink'>"; ?>  
											</a></td>
									<td width="205" align="center">
									<p style="margin-top: 0; margin-bottom: 0">
											</td>
								</tr>
								</table>
						</div>
						</td>
						<td background="../images/tutorials-right.jpg" height="886" valign="top" width="93">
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
	</div>
</div>

</body>

</html>